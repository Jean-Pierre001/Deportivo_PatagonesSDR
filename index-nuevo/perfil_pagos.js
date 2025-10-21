// [INICIO DEL CÓDIGO SCRIPT PARA perfil_pagos.html]

// --- DATOS DE SIMULACIÓN DE PAGOS ---
const USER_PAYMENTS = [
    { id: 5001, date: '2025-11-01', concept: 'Reserva Cancha Fútbol 7', amount: 6500, status: 'completed' },
    { id: 5002, date: '2025-10-20', concept: 'Cuota Social Octubre', amount: 15000, status: 'completed' },
    { id: 5003, date: '2025-10-05', concept: 'Reserva Salón de Eventos', amount: 32000, status: 'completed' },
    { id: 5004, date: '2025-09-15', concept: 'Cancelación Reserva Pádel', amount: -4500, status: 'refunded' }, // Reembolso
    { id: 5005, date: '2025-12-01', concept: 'Cuota Social Diciembre', amount: 15000, status: 'pending' },
];

// --- FUNCIONES CORE ---

function renderPayments(payments) {
    const listEl = document.getElementById('payments-list');
    listEl.innerHTML = ''; 

    payments.forEach(pay => {
        let statusClass = '';
        let statusDisplay = '';
        let buttonText = 'Recibo';
        let buttonAction = `viewReceipt(${pay.id})`;
        let amountText = `$${Math.abs(pay.amount).toLocaleString('es-ES')}`;
        let amountClass = 'text-gray-900';

        switch (pay.status) {
            case 'completed':
                statusClass = 'bg-primary/20 text-primary';
                statusDisplay = 'COMPLETADO';
                amountClass = (pay.amount < 0) ? 'text-red-600 font-semibold' : 'text-green-600 font-semibold';
                break;
            case 'pending':
                statusClass = 'bg-yellow-200 text-yellow-800';
                statusDisplay = 'PENDIENTE';
                buttonText = 'Pagar';
                buttonAction = `processPayment(${pay.id})`;
                break;
            case 'refunded':
                statusClass = 'bg-red-200 text-red-600';
                statusDisplay = 'REEMBOLSO';
                buttonText = 'Ver Detalle';
                amountText = `-$${Math.abs(pay.amount).toLocaleString('es-ES')}`;
                amountClass = 'text-red-600 font-semibold';
                break;
            default:
                statusClass = 'bg-gray-200 text-gray-700';
                statusDisplay = 'ERROR';
        }

        const row = `
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 text-sm font-medium text-gray-900">${pay.id}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${pay.date}</td>
                <td class="px-6 py-4 text-sm text-gray-700">${pay.concept}</td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm ${amountClass}">${amountText}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${statusClass}">
                        ${statusDisplay}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <button onclick="${buttonAction}" class="text-secondary hover:text-blue-700 transition font-medium text-xs md:text-sm">
                        ${buttonText}
                    </button>
                </td>
            </tr>
        `;
        listEl.innerHTML += row;
    });
}

// --- LÓGICA DE ACCIONES ---

function logOut() {
    console.log("[Auth] Intentando cerrar sesión...");
    alert("✅ Sesión cerrada con éxito. Redirigiendo al inicio de sesión.");
    // window.location.href = 'login.html'; 
}

function saveProfile(event) {
    event.preventDefault(); 
    console.log("[API Call] Intentando guardar el perfil...");
    
    const fullName = document.getElementById('fullName').value;
    const phone = document.getElementById('phone').value;
    
    // Simulación: Actualizar el nombre en el navbar de bienvenida
    document.getElementById('welcomeUser').textContent = `Bienvenido, ${fullName.split(' ')[0]}!`;
    
    alert(`✅ Perfil actualizado con éxito!\nNuevo Nombre: ${fullName}\nNuevo Teléfono: ${phone}`);
    console.log(`[Update] Nombre: ${fullName}, Teléfono: ${phone}`);
    return false;
}

function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            document.getElementById('profileImagePreview').src = e.target.result;
        }
        reader.readAsDataURL(file);
        console.log(`[Image] Nueva imagen de perfil seleccionada: ${file.name}`);
    }
}

function viewReceipt(id) {
    const payment = USER_PAYMENTS.find(pay => pay.id === id);
    console.log(`[Detalle] Solicitando recibo para pago #${id}`);
    alert(`
        Recibo #${id}
        Concepto: ${payment.concept}
        Monto: $${Math.abs(payment.amount).toLocaleString('es-ES')}
        Estado: ${payment.status.toUpperCase()}
        Fecha: ${payment.date}
        ---
        (Simulando descarga o vista de PDF de recibo.)
    `);
}

function processPayment(id) {
     const payment = USER_PAYMENTS.find(pay => pay.id === id);
    console.log(`[API Call] Iniciando proceso de pago para #${id} (${payment.concept})`);
    
    const confirmation = confirm(`Proceder al pago de $${payment.amount.toLocaleString('es-ES')} por ${payment.concept}?`);
    
    if (confirmation) {
         // Simulación: Cambiar estado a 'completed' y refrescar.
        const index = USER_PAYMENTS.findIndex(pay => pay.id === id);
        if (index !== -1) {
            USER_PAYMENTS[index].status = 'completed';
        }
        alert(`🎉 Pago de $${payment.amount.toLocaleString('es-ES')} realizado con éxito!`);
        renderPayments(USER_PAYMENTS); // Refrescar la tabla
    }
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

    // Simulación de nombre de usuario inicial
    document.getElementById('welcomeUser').textContent = 'Bienvenido, Martín G.';
}

// --- INICIALIZACIÓN ---

function init() {
    addEventListeners();
    
    // Cargar el historial de pagos al inicio
    renderPayments(USER_PAYMENTS); 
}

document.addEventListener('DOMContentLoaded', init);