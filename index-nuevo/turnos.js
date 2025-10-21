// [INICIO DEL CÓDIGO SCRIPT PARA turnos.html - VERSIÓN CORREGIDA Y FUNCIONAL]

// --- DATOS DE LAS INSTALACIONES ---
const FACILITIES_DATA = {
    'futbol': {
        id: 'futbol',
        name: 'Canchas de Fútbol',
        price: 5000, // Precio base por hora
        type: 'futbol',
        step_indicator_id: 'futbol-albergue-extras'
    },
    'salon': {
        id: 'salon',
        name: 'Salón de Eventos',
        price: 8000, // Precio base por hora (por bloque de 3h)
        type: 'salon',
        step_indicator_id: 'salon-extras'
    },
    'albergue': {
        id: 'albergue',
        name: 'Albergue Deportivo',
        price: 35000, // Precio fijo por día
        type: 'albergue',
        step_indicator_id: 'futbol-albergue-extras'
    }
};

// Variables globales
let activeDateKey = null; // La fecha activa (string YYYY-MM-DD) para mostrar sus slots
let selectedFacility = null;
let currentMonth = new Date().getMonth();
let currentYear = new Date().getFullYear();
let lastScrollPosition = 0;

// --- ESTRUCTURA CENTRAL DE DATOS MULTI-DIA ---
// Almacena las selecciones por día: { 'YYYY-MM-DD': { slots: ['HH:MM', 'HH:MM', ...], extras: {} }, ... }
let reservationData = {};

// --- HELPERS ---

/**
 * Obtiene el objeto de reserva para la fecha dada, inicializándolo si no existe.
 * @param {string} dateKey - 'YYYY-MM-DD'
 * @returns {object}
 */
function getOrCreateReservation(dateKey) {
    if (!reservationData[dateKey]) {
        reservationData[dateKey] = {
            slots: [],
            extras: {
                quinchoHours: 0,
                kitchenUse: false,
                catering: false,
                allergyText: ''
            }
        };
    }
    return reservationData[dateKey];
}

function getDayName(date) {
    return date.toLocaleDateString('es-ES', { weekday: 'long' });
}

function formatDate(date) {
    return date.toLocaleDateString('es-ES', { day: 'numeric', month: 'long', year: 'numeric' });
}

function getDateKey(date) {
    const y = date.getFullYear();
    const m = String(date.getMonth() + 1).padStart(2, '0');
    const d = String(date.getDate()).padStart(2, '0');
    return `${y}-${m}-${d}`;
}

// --- LÓGICA DEL NAVBAR (Scroll) ---

function handleScroll() {
    const mainNav = document.getElementById('mainNav');
    const heroHeader = document.querySelector('.hero-image-background');
    // Define el umbral de scroll para que el navbar aparezca (después de pasar la cabecera)
    const scrollThreshold = heroHeader ? heroHeader.offsetHeight - 50 : 150; 

    if (window.scrollY > scrollThreshold) {
        mainNav.classList.remove('nav-hidden');
        mainNav.classList.add('nav-visible');
    } else {
        mainNav.classList.remove('nav-visible');
        mainNav.classList.add('nav-hidden');
    }
}

// --- LÓGICA DEL CALENDARIO ---

function toggleCalendar() {
    const calendar = document.querySelector('.calendar-container');
    calendar?.classList.toggle('open');
}

/**
 * Renderiza los días del calendario para el mes y año actual.
 */
function renderCalendar(month, year) {
    const daysContainer = document.getElementById('calendar-days');
    const monthYearDisplay = document.getElementById('current-month-year');
    daysContainer.innerHTML = '';

    const date = new Date(year, month);
    monthYearDisplay.textContent = date.toLocaleDateString('es-ES', { month: 'long', year: 'numeric' });

    const firstDayOfMonth = new Date(year, month, 1).getDay(); // 0 (Dom) - 6 (Sáb)
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const today = new Date();
    const todayKey = getDateKey(today);

    // Días de relleno
    for (let i = 0; i < firstDayOfMonth; i++) {
        daysContainer.innerHTML += '<span class="day text-gray-400"></span>';
    }

    // Días del mes
    for (let i = 1; i <= daysInMonth; i++) {
        const dayDate = new Date(year, month, i);
        const dayKey = getDateKey(dayDate);
        
        let classes = 'day p-1 cursor-pointer rounded-lg hover:bg-gray-200 transition';
        
        // 1. Marcar el día actual
        if (dayKey === todayKey) {
            classes += ' selected-day';
        }

        // 2. Marcar los días con slots seleccionados
        if (reservationData[dayKey] && reservationData[dayKey].slots.length > 0) {
            classes += ' active-day';
        }

        // 3. Marcar el día activo para la selección de slots
        if (dayKey === activeDateKey) {
            classes = classes.replace('selected-day', '').replace('active-day', '') + ' selected-day border-2 border-primary';
        }
        
        const dayElement = document.createElement('span');
        dayElement.className = classes;
        dayElement.textContent = i;
        dayElement.dataset.dateKey = dayKey;
        
        // Asignar el listener para seleccionar el día
        dayElement.addEventListener('click', (e) => {
            setActiveDay(e.target.dataset.dateKey);
            // Cierra el calendario después de seleccionar
            document.querySelector('.calendar-container')?.classList.remove('open');
        });

        daysContainer.appendChild(dayElement);
    }
}

function changeMonth(delta) {
    currentMonth += delta;
    if (currentMonth < 0) {
        currentMonth = 11;
        currentYear--;
    } else if (currentMonth > 11) {
        currentMonth = 0;
        currentYear++;
    }
    renderCalendar(currentMonth, currentYear);
}

/**
 * Establece el día activo para mostrar los slots y actualiza el display.
 * @param {string} dateKey - 'YYYY-MM-DD'
 */
function setActiveDay(dateKey) {
    if (!dateKey) return;

    activeDateKey = dateKey;
    const dateParts = dateKey.split('-');
    const displayDate = new Date(dateParts[0], dateParts[1] - 1, dateParts[2]);
    
    document.getElementById('selected-date-display').textContent = formatDate(displayDate);
    document.getElementById('time-selection-area').style.display = 'block';
    document.getElementById('clear-selection-btn').disabled = false;
    
    // Ocultar todos los paneles de extras y mostrar solo el que corresponde
    document.getElementById('futbol-albergue-extras').style.display = 'none';
    document.getElementById('salon-extras').style.display = 'none';

    if (selectedFacility?.step_indicator_id) {
        document.getElementById(selectedFacility.step_indicator_id).style.display = 'block';
    }

    renderTimeSlots(dateKey);
    renderCalendar(currentMonth, currentYear); // Renderiza de nuevo para marcar el día activo
    loadExtrasData(dateKey);
}

// --- LÓGICA DE SLOTS Y EXTRAS ---

function renderTimeSlots(dateKey) {
    const slotsContainer = document.getElementById('time-slots');
    slotsContainer.innerHTML = '';
    const reservation = getOrCreateReservation(dateKey);
    
    // Generar slots de 8:00 a 23:00 cada 60 minutos
    for (let h = 8; h <= 23; h++) {
        const time = `${String(h).padStart(2, '0')}:00`;
        const isSelected = reservation.slots.includes(time);
        
        // Simulación: Inhabilitar un turno fijo para demostración
        const isUnavailable = (dateKey === getDateKey(new Date()) && h === 19);

        let classes = 'time-slot border border-gray-300 p-3 rounded-lg text-center font-semibold cursor-pointer';
        classes += isSelected ? ' selected' : ' hover:bg-gray-100';
        classes += isUnavailable ? ' unavailable' : '';

        const slotElement = document.createElement('div');
        slotElement.className = classes;
        slotElement.textContent = time;
        slotElement.dataset.time = time;
        
        if (!isUnavailable) {
            slotElement.addEventListener('click', (e) => {
                toggleTimeSlot(e.target.dataset.time, dateKey);
            });
        } else {
            // Ejemplo: Abrir modal de lista de espera para turnos no disponibles
            slotElement.addEventListener('click', () => {
                document.getElementById('waitlist-hour').textContent = time;
                document.getElementById('waitlist-modal').classList.remove('hidden');
            });
        }

        slotsContainer.appendChild(slotElement);
    }
}

function toggleTimeSlot(time, dateKey) {
    const reservation = getOrCreateReservation(dateKey);
    const index = reservation.slots.indexOf(time);
    
    if (index > -1) {
        // Deseleccionar
        reservation.slots.splice(index, 1);
    } else {
        // Seleccionar
        reservation.slots.push(time);
        reservation.slots.sort(); // Mantener ordenado
    }

    renderTimeSlots(dateKey);
    renderCalendar(currentMonth, currentYear);
    updateSummary();
}

function clearSelectedSlotsForActiveDay() {
    if (activeDateKey && reservationData[activeDateKey]) {
        reservationData[activeDateKey].slots = [];
        // Si no quedan slots, oculta el panel de selección de hora
        if (Object.values(reservationData).every(r => r.slots.length === 0)) {
            document.getElementById('time-selection-area').style.display = 'none';
        }
        
        activeDateKey = null;
        document.getElementById('selected-date-display').textContent = 'Fecha';
        
        // Ocultar paneles de extras al limpiar la selección
        document.getElementById('futbol-albergue-extras').style.display = 'none';
        document.getElementById('salon-extras').style.display = 'none';
        
        renderCalendar(currentMonth, currentYear);
        updateSummary();
    }
}

function loadExtrasData(dateKey) {
    const reservation = getOrCreateReservation(dateKey);
    // Lógica para cargar y sincronizar los estados de los inputs de extras
    // ...
}

// --- LÓGICA DEL RESUMEN Y CÁLCULO DE PRECIOS ---

function calculateTotal() {
    let total = 0;
    let totalHours = 0;
    let totalDays = 0;
    let extrasDetails = {};
    
    const facilityPrice = selectedFacility ? selectedFacility.price : 0;

    for (const dateKey in reservationData) {
        const reservation = reservationData[dateKey];
        if (reservation.slots.length > 0) {
            totalDays++;
            
            // 1. Costo base por slots/horas
            const dayHours = reservation.slots.length;
            totalHours += dayHours;
            total += dayHours * facilityPrice;

            // 2. Costos por extras (Ej: Quincho/Catering) - Solo se suman una vez por reserva, no por día
            // Esto es una simplificación; en realidad, los extras deberían sumarse por día o ser un cargo único
            // Aquí sumamos los extras solo si hay slots para el día
            
            // Ejemplo de extras:
            if (reservation.extras.quinchoHours > 0) {
                const quinchoCost = reservation.extras.quinchoHours * 2000; // Precio de ejemplo
                total += quinchoCost;
                extrasDetails['Quincho'] = (extrasDetails['Quincho'] || 0) + quinchoCost;
            }
            if (reservation.extras.kitchenUse) {
                const kitchenCost = 3000; // Precio de ejemplo
                total += kitchenCost;
                extrasDetails['Uso de Cocina'] = (extrasDetails['Uso de Cocina'] || 0) + kitchenCost;
            }
            if (reservation.extras.catering) {
                const cateringCost = 15000; // Precio de ejemplo
                total += cateringCost;
                extrasDetails['Servicio de Catering'] = (extrasDetails['Servicio de Catering'] || 0) + cateringCost;
            }
        }
    }

    return { total, totalHours, totalDays, extrasDetails };
}

function updateSummary() {
    const { total, totalHours, totalDays, extrasDetails } = calculateTotal();
    const deposit = total * 0.3; // 30% de seña

    // 1. Actualizar el panel de resumen
    document.getElementById('total-reservation-days').textContent = totalDays;
    document.getElementById('total-hours').textContent = `${totalHours} horas`;
    document.getElementById('total-reservation-price').textContent = `$${total.toLocaleString('es-ES')}`;
    document.getElementById('deposit-price').textContent = `$${deposit.toLocaleString('es-ES', { minimumFractionDigits: 0 })}`;
    
    // 2. Actualizar detalle de costos
    const extrasSummaryEl = document.getElementById('extras-summary');
    extrasSummaryEl.innerHTML = '';
    
    if (totalDays === 0) {
        extrasSummaryEl.innerHTML = '<div class="text-gray-500">Aún no has seleccionado turnos.</div>';
        document.getElementById('go-to-checkout-btn').disabled = true;
    } else {
        // Base
        extrasSummaryEl.innerHTML += `
            <div class="flex justify-between text-gray-700">
                <span>Turnos (${totalHours} horas @ $${selectedFacility.price.toLocaleString('es-ES')})</span>
                <span>$${(totalHours * selectedFacility.price).toLocaleString('es-ES')}</span>
            </div>
        `;
        
        // Extras
        for (const detail in extrasDetails) {
            extrasSummaryEl.innerHTML += `
                <div class="flex justify-between text-gray-500 text-sm italic">
                    <span>${detail}</span>
                    <span>$${extrasDetails[detail].toLocaleString('es-ES')}</span>
                </div>
            `;
        }
        
        document.getElementById('go-to-checkout-btn').disabled = false;
    }
}

// --- INICIALIZACIÓN Y EVENT LISTENERS ---

function loadFacilityData() {
    // Simulación de carga de datos desde la URL (Ej: turnos.html?facility=futbol)
    const urlParams = new URLSearchParams(window.location.search);
    const facilityId = urlParams.get('facility') || 'futbol'; // Por defecto, fútbol
    
    selectedFacility = FACILITIES_DATA[facilityId];

    if (selectedFacility) {
        document.getElementById('facility-name-header').textContent = selectedFacility.name;
        document.getElementById('selected-facility').textContent = selectedFacility.name;
        document.getElementById('facility-type-display').textContent = `Reserva por Bloques de 1 hora. Precio: $${selectedFacility.price.toLocaleString('es-ES')} / hora`;
    }
    // Inicializar el select de horas de quincho (ejemplo)
    const quinchoSelect = document.getElementById('quincho-hours-select');
    if (quinchoSelect) {
        for (let i = 0; i <= 5; i++) {
            quinchoSelect.innerHTML += `<option value="${i}">${i} hora(s)</option>`;
        }
    }
}


function addEventListeners() {
    // Listeners para navegación del calendario (prev/next month)
    document.getElementById('prev-month-btn')?.addEventListener('click', () => {
        changeMonth(-1);
    });
    document.getElementById('next-month-btn')?.addEventListener('click', () => {
        changeMonth(1);
    });

    // Listener para mostrar/ocultar el calendario
    document.getElementById('show-calendar-btn')?.addEventListener('click', toggleCalendar);

    // Listener para el botón de limpiar selección del día
    document.getElementById('clear-selection-btn')?.addEventListener('click', clearSelectedSlotsForActiveDay);
    
    // Listener del botón para avanzar al checkout
    document.getElementById('go-to-checkout-btn')?.addEventListener('click', () => {
        alert('Procesando pago... Total: ' + document.getElementById('total-reservation-price').textContent);
    });
    
    // Listeners del modal de lista de espera
    document.getElementById('cancel-waitlist')?.addEventListener('click', () => {
        document.getElementById('waitlist-modal').classList.add('hidden');
    });
    document.getElementById('cancel-waitlist-btn')?.addEventListener('click', () => {
        document.getElementById('waitlist-modal').classList.add('hidden');
    });
    document.getElementById('join-waitlist-btn')?.addEventListener('click', () => {
        alert('Unido a la lista de espera para ' + document.getElementById('waitlist-hour').textContent);
        document.getElementById('waitlist-modal').classList.add('hidden');
    });

    // --- LÓGICA DEL NAVBAR AL SCROLL ---
    window.addEventListener('scroll', handleScroll);

    // --- LÓGICA DEL MENÚ DE HAMBURGUESA (El código que faltaba) ---
    const mobileMenuButton = document.getElementById('mobileMenuButton');
    const mobileMenu = document.getElementById('mobileMenu');

    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', () => {
            // Muestra/oculta el menú (CSS: max-height: 0 -> max-height: 500px)
            mobileMenu.classList.toggle('open');
            // Activa/desactiva la animación de la 'X' en el icono (CSS: .hamburger.active)
            mobileMenuButton.querySelector('.hamburger').classList.toggle('active');
        });
    }
    // -----------------------------------------------------------

    // Listener para cerrar el calendario al hacer clic fuera
    document.addEventListener('click', (e) => {
        const calendarBtn = document.getElementById('show-calendar-btn');
        const calendar = document.querySelector('.calendar-container');
        // Verifica si el clic fue dentro del botón o del calendario
        const isClickInside = (calendarBtn && calendarBtn.contains(e.target)) || (calendar && calendar.contains(e.target));
        
        if (calendar && calendar.classList.contains('open') && !isClickInside) {
            calendar.classList.remove('open');
        }
    });

    // Listeners para inputs de Extras (ejemplo)
    document.getElementById('quincho-hours-select')?.addEventListener('change', (e) => {
        if (activeDateKey) {
            getOrCreateReservation(activeDateKey).extras.quinchoHours = parseInt(e.target.value);
            updateSummary();
        }
    });
    
    document.getElementById('kitchen-use-checkbox')?.addEventListener('change', (e) => {
        if (activeDateKey) {
            getOrCreateReservation(activeDateKey).extras.kitchenUse = e.target.checked;
            updateSummary();
        }
    });
    
    document.getElementById('catering-checkbox')?.addEventListener('change', (e) => {
        if (activeDateKey) {
            getOrCreateReservation(activeDateKey).extras.catering = e.target.checked;
            document.getElementById('allergy-section').style.display = e.target.checked ? 'block' : 'none';
            updateSummary();
        }
    });
    
    document.getElementById('allergy-text')?.addEventListener('input', (e) => {
        if (activeDateKey) {
            getOrCreateReservation(activeDateKey).extras.allergyText = e.target.value;
        }
    });
}


function init() {
    // 1. Cargar datos de la instalación (incluye lectura de URL)
    loadFacilityData();

    // 2. Inicializar Calendario
    renderCalendar(currentMonth, currentYear);
    
    // 3. Añadir listeners a los elementos DOM
    addEventListeners(); 

    // 4. Llamada INICIAL para establecer el estado del Navbar (oculto al inicio)
    handleScroll(); 

    // 5. Actualizar resumen (al inicio debería ser $0)
    updateSummary();
}


document.addEventListener('DOMContentLoaded', () => {
    // feather.replace(); // No necesario si ya está en turnos.html, pero no molesta
    init(); // Ejecutar la función principal de inicialización
});