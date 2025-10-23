<!-- Modal de Datos del Cliente -->
<div id="customerModal" class="fixed inset-0 hidden bg-black bg-opacity-50 items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl w-96 p-6 relative">
        <h2 class="text-2xl font-bold text-gray-800 mb-4 text-center">Datos del Cliente</h2>
        <p class="text-gray-600 text-sm mb-6 text-center">
            Por favor, ingresá tu nombre y teléfono para confirmar la reserva.
        </p>

        <div class="space-y-4">
            <div>
                <label class="block text-gray-700 font-semibold mb-1 text-left">Nombre y Apellido</label>
                <input type="text" id="modal_name" placeholder="Ej: Juan Pérez"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-600 outline-none">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-1 text-left">Teléfono</label>
                <input type="text" id="modal_phone" placeholder="Ej: 2920 541084"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-600 outline-none">
            </div>
        </div>

        <div class="flex justify-between mt-6">
            <button id="closeModal" 
                class="bg-gray-300 hover:bg-gray-400 text-gray-700 font-semibold py-2 px-4 rounded-lg transition">
                Cancelar
            </button>
            <button id="confirmData" 
                class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                Continuar
            </button>
        </div>
    </div>
</div>

<script>
// Elementos del modal
const modal = document.getElementById('customerModal');
const openBtn = document.getElementById('go-to-checkout-btn');
const closeBtn = document.getElementById('closeModal');
const confirmBtn = document.getElementById('confirmData');

// Campos del modal
const modalName = document.getElementById('modal_name');
const modalPhone = document.getElementById('modal_phone');

// Campos ocultos del formulario
const formName = document.getElementById('customer_name');
const formPhone = document.getElementById('customer_phone');
const form = document.getElementById('reservation-form');

// Mostrar modal al hacer clic en "Continuar al Pago"
openBtn.addEventListener('click', () => {
    modal.classList.remove('hidden');
    modal.classList.add('flex');
});

// Cerrar modal al hacer clic en "Cancelar"
closeBtn.addEventListener('click', () => {
    modal.classList.add('hidden');
    modal.classList.remove('flex'); // 👈 Esto faltaba
});

// Cerrar modal haciendo clic fuera del contenido
modal.addEventListener('click', (e) => {
    if (e.target === modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
});

// Confirmar datos y enviar formulario
confirmBtn.addEventListener('click', () => {
    const name = modalName.value.trim();
    const phone = modalPhone.value.trim();

    if (name === '' || phone === '') {
        alert('Por favor completá ambos campos antes de continuar.');
        return;
    }

    // Pasar datos al formulario
    formName.value = name;
    formPhone.value = phone;

    // Enviar el formulario
    form.submit();

    // Cerrar modal
    modal.classList.add('hidden');
    modal.classList.remove('flex');
});
</script>
