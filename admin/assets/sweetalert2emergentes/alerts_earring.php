<script>
function confirmAction(reservationId, action) {
    let actionText = action === 'confirmar' ? 'confirmar' : 'cancelar';
    let actionColor = action === 'confirmar' ? '#28a745' : '#dc3545';

    Swal.fire({
        title: '¿Estás seguro?',
        text: `Deseas ${actionText} esta reserva?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: actionColor,
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí',
        cancelButtonText: 'No'
    }).then((result) => {
        if(result.isConfirmed) {
            // Crear un formulario dinámico y enviarlo
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'confirmed_back/confirmed_process.php';

            const inputAction = document.createElement('input');
            inputAction.type = 'hidden';
            inputAction.name = 'action';
            inputAction.value = action;
            form.appendChild(inputAction);

            const inputId = document.createElement('input');
            inputId.type = 'hidden';
            inputId.name = 'reservation_id';
            inputId.value = reservationId;
            form.appendChild(inputId);

            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
