// [INICIO DEL CÓDIGO SCRIPT PARA historial.html - VERSIÓN FINAL CON NAV/MOBILE MENU]

// --- DATOS DE SIMULACIÓN REALES ---
const USER_RESERVATIONS = [
    { 
        id: 1001, date: '2025-11-10', facility: 'Cancha de Fútbol 7', 
        timeBlock: '20:00 - 21:00 (1h)', amount: 6500, 
        status: 'upcoming', details: 'Incluye alquiler de pechera.', 
        paymentStatus: 'Pending' 
    },
    { 
        id: 1002, date: '2025-10-05', facility: 'Salón de Eventos', 
        timeBlock: '14:00 - 18:00 (4h)', amount: 32000, 
        status: 'completed', details: 'Catering Premium contratado.', 
        paymentStatus: 'Paid' 
    },
    { 
        id: 1003, date: '2025-10-25', facility: 'Albergue Deportivo', 
        timeBlock: '2 Días / 1 Noche', amount: 70000, 
        status: 'upcoming', details: 'Uso de cocina y quincho incluido.', 
        paymentStatus: 'Deposit Paid' 
    },
    { 
        id: 1004, date: '2025-09-15', facility: 'Cancha de Pádel', 
        timeBlock: '18:00 - 19:00 (1h)', amount: 4500, 
        status: 'cancelled', details: 'Cancelada por el usuario.', 
        paymentStatus: 'Refunded' 
    },
];

// --- FUNCIONES CORE ---

function renderReservations(reservations) {
    const listEl = document.getElementById('reservation-list');
    listEl.innerHTML = ''; 
    
    if (reservations.length === 0) {
        document.getElementById('empty-state').classList.remove('hidden');
        return;
    }
    document.getElementById('empty-state').classList.add('hidden');

    reservations.forEach(res => {
        let statusClass = '';
        let buttonText = '';
        let buttonAction = '';
        let statusDisplay = '';

        switch (res.status) {
            case 'upcoming':
                statusClass = 'bg-primary/20 text-primary';
                statusDisplay = 'PENDIENTE';
                buttonText = 'Cancelar';
                buttonAction = `cancelReservation(${res.id})`;
                break;
            case 'completed':
                statusClass = 'bg-gray-200 text-gray-700';
                statusDisplay = 'COMPLETADA';
                buttonText = 'Ver Detalle';
                buttonAction = `viewDetail(${res.id})`;
                break;
            case 'cancelled':
                statusClass = 'bg-red-200 text-red-600';
                statusDisplay = 'CANCELADA';
                buttonText = 'Re-Reservar';
                buttonAction = `rebookReservation('${res.facility}')`;
                break;
            default:
                statusClass = 'bg-yellow-200 text-yellow-800';
                statusDisplay = 'ERROR';
                buttonText = 'Contacto';
                buttonAction = `contactSupport(${res.id})`;
        }

        const row = `
            <tr class="hover:bg-gray-50 transition">
                <td class="px-3 md:px-6 py-4 text-sm font-medium text-gray-900">${res.id}</td>
                <td class="px-3 md:px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${res.date}</td>
                <td class="px-3 md:px-6 py-4 whitespace-nowrap text-sm text-gray-700">${res.facility}</td>
                <td class="px-3 md:px-6 py-4 whitespace-nowrap text-sm text-gray-700">${res.timeBlock}</td>
                <td class="px-3 md:px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">$${res.amount.toLocaleString('es-ES')}</td>
                <td class="px-3 md:px-6 py-4 whitespace-nowrap">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${statusClass}">
                        ${statusDisplay}
                    </span>
                </td>
                <td class="px-3 md:px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <button onclick="${buttonAction}" class="text-secondary hover:text-blue-700 transition font-medium text-xs md:text-sm">
                        ${buttonText}
                    </button>
                </td>
            </tr>
        `;
        listEl.innerHTML += row;
    });
}

function filterReservations(filter) {
    console.log(`[Filtro] Aplicando filtro de estado: ${filter}`);
    
    const filtered = USER_RESERVATIONS.filter(res => {
        return filter === 'all' || res.status === filter;
    });
    
    renderReservations(filtered);
}

// --- LÓGICA DE ACCIONES ---

function logOut() {
    console.log("[Auth] Intentando cerrar sesión...");
    alert("✅ Sesión cerrada con éxito. Redirigiendo al inicio de sesión.");
    // window.location.href = 'login.html'; 
}

function cancelReservation(id) {
    const reservation = USER_RESERVATIONS.find(res => res.id === id);
    if (reservation.status !== 'upcoming') {
        alert("❌ Error: Solo puedes cancelar reservas con estado PENDIENTE.");
        return;
    }
    
    console.log(`[API Call] Solicitando cancelación de reserva #${id}`);
    
    const confirmation = confirm(`¿Estás seguro de que deseas cancelar la reserva #${id} (${reservation.facility} el ${reservation.date})?`);
    
    if (confirmation) {
        // Simulación: Cambiar estado a 'cancelled' y refrescar.
        const index = USER_RESERVATIONS.findIndex(res => res.id === id);
        if (index !== -1) {
            USER_RESERVATIONS[index].status = 'cancelled';
        }
        alert(`✅ Reserva #${id} cancelada. Se procesará un reembolso de $${reservation.amount.toLocaleString('es-ES')} si aplica.`);
        
        // Refrescar la tabla con el filtro activo actualmente
        filterReservations(document.getElementById('status-filter').value); 
    }
}

function viewDetail(id) {
    const reservation = USER_RESERVATIONS.find(res => res.id === id);
    
    console.log(`[Detalle] Solicitando detalles completos de reserva #${id}`);
    
    alert(
        `Detalles de Reserva #${id}:\n\n` +
        `Instalación: ${reservation.facility}\n` +
        `Fecha y Hora: ${reservation.date} / ${reservation.timeBlock}\n` +
        `Monto Total: $${reservation.amount.toLocaleString('es-ES')}\n` +
        `Estado Pago: ${reservation.paymentStatus}\n` +
        `Notas: ${reservation.details || 'Ninguna'}`
    );
}

function rebookReservation(facilityName) {
    console.log(`[Redirección] Intentando re-reservar ${facilityName}.`);
    alert(`👍 Redirigiendo a la sección de reservas para ${facilityName}.`);
}

function contactSupport(id) {
    console.log(`[Soporte] Solicitando contacto para reserva #${id}`);
    alert(`📢 Por favor, comunícate con soporte indicando el ID de reserva #${id} para resolver el estado.`);
}

// --- MANEJO DE EVENTOS Y MOBILE MENU ---

function toggleMobileMenu() {
    const mobileMenu = document.getElementById('mobileMenu');
    const hamburgerIcon = document.getElementById('hamburgerIcon');
    
    mobileMenu.classList.toggle('open');
    hamburgerIcon.classList.toggle('active');
}


function addEventListeners() {
    // Botones de deslogueo
    document.getElementById('logoutBtnDesktop')?.addEventListener('click', logOut);
    document.getElementById('logoutBtnMobile')?.addEventListener('click', logOut);

    // Toggle del Menú Móvil
    document.getElementById('mobileMenuButton')?.addEventListener('click', toggleMobileMenu);

    // Filtro de estado
    document.getElementById('status-filter')?.addEventListener('change', (e) => {
        filterReservations(e.target.value);
    });
    
    // Simulación de nombre de usuario
    document.getElementById('userName').textContent = 'Martín G.';
    document.getElementById('welcomeUser').textContent = 'Bienvenido, Martín G.';
}

// --- INICIALIZACIÓN ---

function init() {
    addEventListeners();
    
    // FIX: Cargar el historial completo al inicio (valor 'all' por defecto)
    filterReservations('all'); 
}

document.addEventListener('DOMContentLoaded', init);