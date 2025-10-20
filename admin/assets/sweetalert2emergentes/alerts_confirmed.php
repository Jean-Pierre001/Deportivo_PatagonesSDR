<script>
function confirmAction(reservationId, action) {
    let actionText = '';
    let actionColor = '';

    if(action === 'cancelar') {
        actionText = '¿Estás seguro de cancelar esta reserva?';
        actionColor = '#e3342f'; // Rojo
    } else if(action === 'pendiente') {
        actionText = '¿Deseas devolver esta reserva a pendientes?';
        actionColor = '#f59e0b'; // Amarillo
    }

    Swal.fire({
        title: 'Confirmación',
        text: actionText,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: actionColor,
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Sí, proceder',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Crear formulario dinámico para enviar POST
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'confirmed_back/confirmed_process.php';

            const inputId = document.createElement('input');
            inputId.type = 'hidden';
            inputId.name = 'reservation_id';
            inputId.value = reservationId;
            form.appendChild(inputId);

            const inputAction = document.createElement('input');
            inputAction.type = 'hidden';
            inputAction.name = 'action';
            inputAction.value = action;
            form.appendChild(inputAction);

            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
