<script>
document.addEventListener('DOMContentLoaded', async function() {
    const calendarEl = document.getElementById('calendar');
    const timeSlotsEl = document.getElementById('time-slots');
    const timeSelectionArea = document.getElementById('time-selection-area');
    const selectedDateDisplay = document.getElementById('selected-date-display');
    const clearSelectionBtn = document.getElementById('clear-selection-btn');
    const slotsInput = document.getElementById('slots-data');
    const pricePerHour = parseFloat(<?= $space['base_price'] ?? 100 ?>);
    const totalDaysElem = document.getElementById('total-reservation-days');
    const totalHoursElem = document.getElementById('total-hours');
    const extrasSummaryElem = document.getElementById('extras-summary');
    const totalPriceElem = document.getElementById('total-reservation-price');
    const depositPriceElem = document.getElementById('deposit-price');
    const goToCheckoutBtn = document.getElementById('go-to-checkout-btn');

    let selectedSlots = {}; // { 'YYYY-MM-DD': ['08:00','09:00'] }
    let activeDate = null;

    // Inicializar calendario
    let calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        height: 'auto',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            buttonText: {
                today: 'Hoy',
                month: 'Mes',
                week: 'Semana',
                day: 'Día'
            },        

        dayCellClassNames: function(arg) {
            let classes = "hover:bg-gray-100 transition-colors cursor-pointer rounded-md";
            if (arg.isToday) classes += " !bg-blue-100 !border-blue-300 border-2 shadow-inner";
            return classes;
        },
        events: await fetchEvents(),
        dateClick: function(info) {
            // 🔹 Comprobar si el día tiene evento de día completo (full_day)
            const events = calendar.getEvents();
            const fullDayBlocked = events.some(ev =>
                ev.startStr === info.dateStr && ev.title === 'Ocupado todo el día'
            );
            if (fullDayBlocked) {
                Swal.fire({
                    icon: 'error',
                    title: 'Día ocupado',
                    text: 'Este espacio está reservado por todo el día.',
                    confirmButtonColor: '#d33'
                });
                return;
            }

            activeDate = info.dateStr;
            selectedDateDisplay.textContent = info.dateStr;
            renderTimeSlots(activeDate);

            // 🔹 Scroll más suave (animación personalizada)
            setTimeout(() => {
                const target = document.getElementById('time-selection-area');
                if (!target) return;

                const start = window.scrollY;
                const end = target.getBoundingClientRect().top + window.scrollY - 80; // deja espacio arriba
                const duration = 1000; // duración en ms (1 seg)
                const startTime = performance.now();

                function smoothStep(x) {
                    // función de easing (suave al inicio y final)
                    return x < 0 ? 0 : x > 1 ? 1 : x * x * (3 - 2 * x);
                }

                function animateScroll(currentTime) {
                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    const ease = smoothStep(progress);
                    window.scrollTo(0, start + (end - start) * ease);

                    if (progress < 1) {
                        requestAnimationFrame(animateScroll);
                    }
                }

                requestAnimationFrame(animateScroll);
            }, 300);
}


    });

    calendar.render();

    async function fetchEvents() {
        const res = await fetch(`admin/api/get_space.php?cancha_id=<?= $space_id ?>`);
        const data = await res.json();
        return data;
    }

    async function renderTimeSlots(date) {
        timeSlotsEl.innerHTML = '';
        timeSelectionArea.classList.remove('hidden');

        try {
            const res = await fetch(`admin/api/get_schedules.php?cancha_id=<?= $space_id ?>&fecha=${date}`);
            const horarios = await res.json();

            if (!horarios.length) {
                timeSlotsEl.innerHTML = '<div class="col-span-4 text-center text-gray-500">No hay horas disponibles para este día</div>';
                return;
            }

            horarios.forEach(h => {
                const div = document.createElement('div');
                div.className = 'time-slot p-3 text-center rounded font-semibold cursor-pointer';

                // Forzar bloque de 1 hora exacta
                const [hour, minute] = h.hora_inicio.split(':');
                const startHour = `${hour.padStart(2,'0')}:00`;
                const endHour = `${String(parseInt(hour,10)+1).padStart(2,'0')}:00`;
                div.textContent = `${startHour} - ${endHour}`;

                let color = 'bg-green-100 text-green-700 hover:bg-green-200';
                if (h.status === 'pendiente') color = 'bg-yellow-200 text-yellow-800';
                else if (h.status === 'confirmada') color = 'bg-red-200 text-red-800';
                else if (h.status === 'mixto') color = 'bg-orange-200 text-orange-800';

                div.className += ' ' + color;

                div.addEventListener('click', () => {
                    if (h.status !== 'libre') return;

                    if (!selectedSlots[date]) selectedSlots[date] = [];
                    const idx = selectedSlots[date].indexOf(startHour);

                    if (idx >= 0) {
                        selectedSlots[date].splice(idx, 1);
                        div.classList.remove('bg-green-500','text-white');
                    } else {
                        selectedSlots[date].push(startHour);
                        div.classList.add('bg-green-500','text-white');
                    }

                    if (!selectedSlots[date].length) delete selectedSlots[date];
                    updateSummary();
                });

                if (selectedSlots[date] && selectedSlots[date].includes(startHour)) {
                    div.classList.add('bg-green-500','text-white');
                }

                timeSlotsEl.appendChild(div);
            });

        } catch(e) {
            timeSlotsEl.innerHTML = '<div class="col-span-4 text-center text-red-500">Error al cargar horarios</div>';
            console.error(e);
        }
    }

// Bloque: botón "Eliminar días y horas seleccionados" — versión final con scroll al calendario
clearSelectionBtn.textContent = "Eliminar días y horas seleccionados";
clearSelectionBtn.disabled = true; // inicio deshabilitado

// Función para habilitar/deshabilitar el botón según si hay selecciones
const updateClearBtnState = () => {
    const hasSelection = Object.keys(selectedSlots).length > 0;
    clearSelectionBtn.disabled = !hasSelection;
};

// Chequeo continuo del estado del botón (sin tocar el resto del flujo)
const selectionCheckerInterval = setInterval(updateClearBtnState, 200);

// Click: limpiar selección y volver al calendario
clearSelectionBtn.addEventListener('click', () => {
    // 🔹 Vaciar la estructura de datos
    selectedSlots = {};
    activeDate = null;

    // 🔹 Limpiar la interfaz de horarios
    timeSlotsEl.innerHTML = '';
    timeSelectionArea.classList.add('hidden');

    // 🔹 Quitar los estilos visuales de selección de horarios
    document.querySelectorAll('.time-slot.bg-green-500').forEach(slot => {
        slot.classList.remove('bg-green-500', 'text-white');
    });

    // 🔹 Quitar selección visual en el calendario
    document.querySelectorAll('.fc-daygrid-day.selected, .fc-daygrid-day.fc-day-selected').forEach(dayEl => {
        dayEl.classList.remove('selected', 'fc-day-selected');
        dayEl.style.backgroundColor = '';
    });

    // 🔹 Quitar selección interna del FullCalendar
    if (calendar) {
        calendar.unselect();
    }

    // 🔹 Actualizar resumen y estado del botón
    updateSummary();
    updateClearBtnState();

    // 🔹 Scroll suave hacia el calendario
    calendarEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
});

// Limpieza del intervalo al salir de la página
window.addEventListener('beforeunload', () => clearInterval(selectionCheckerInterval));


    function updateSummary() {
        let totalHours = 0;
        let summaryHTML = '';

        for (const date in selectedSlots) {
            const slots = selectedSlots[date].map(s => s); // slots = ["09:00", "10:00", "15:00", ...]
            slots.sort((a,b) => {
                const [hA, mA] = a.split(':').map(Number);
                const [hB, mB] = b.split(':').map(Number);
                return hA*60 + mA - (hB*60 + mB);
            });

            totalHours += slots.length;

            // Construir rangos reales
            let ranges = [];
            let tempRange = [slots[0]];

            for (let i = 1; i < slots.length; i++) {
                const prevEndHour = parseInt(tempRange[tempRange.length - 1].split(':')[0], 10) + 1;
                const currentStartHour = parseInt(slots[i].split(':')[0], 10);
                if (currentStartHour === prevEndHour) {
                    tempRange.push(slots[i]);
                } else {
                    ranges.push([...tempRange]);
                    tempRange = [slots[i]];
                }
            }
            ranges.push([...tempRange]);

            // Generar texto de resumen
            let line = '';
            ranges.forEach(r => {
                if (r.length === 1) {
                    const start = r[0];
                    const end = String(parseInt(start.split(':')[0],10)+1).padStart(2,'0') + ':00';
                    line += `${start} - ${end} `;
                } else {
                    const start = r[0];
                    const end = String(parseInt(r[r.length-1].split(':')[0],10)+1).padStart(2,'0') + ':00';
                    line += `${start} - ${end} `;
                }
            });

            summaryHTML += `<div>${date}: ${line}(${slots.length} h)</div>`;
        }

        totalDaysElem.textContent = Object.keys(selectedSlots).length;
        totalHoursElem.textContent = `${totalHours} horas`;
        extrasSummaryElem.innerHTML = summaryHTML || '<div class="text-gray-500">Aún no has seleccionado turnos.</div>';

        const totalPrice = totalHours * pricePerHour;
        totalPriceElem.textContent = `$${totalPrice}`;
        depositPriceElem.textContent = `$${Math.round(totalPrice*0.3)}`;

        slotsInput.value = JSON.stringify(selectedSlots);
        goToCheckoutBtn.disabled = totalHours===0;
    }


});
</script>