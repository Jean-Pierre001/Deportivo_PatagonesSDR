<!-- Confirmación solo para Editar -->
<script>
    const editAvailabityForm = document.getElementById('editAvailabityForm');
    if (editAvailabityForm) {
    editAvailabityForm.addEventListener('submit', e => {
        e.preventDefault();
        Swal.fire({
        title: '¿Confirmar acción?',
        text: 'Se aplicarán los cambios a la categoría.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Sí, continuar',
        cancelButtonText: 'Cancelar'
        }).then(result => {
        if (result.isConfirmed) editAvailabityForm.submit();
        });
    });
}
</script>

<!-- Mostrar mensajes desde space_availability_back.php -->
<?php if(isset($_GET['status']) && isset($_GET['message'])): ?>
<script>
Swal.fire({
    icon: '<?= $_GET['status'] === "success" ? "success" : "error"; ?>',
    title: '<?= $_GET['status'] === "success" ? "Éxito" : "Error"; ?>',
    text: '<?= htmlspecialchars($_GET["message"]); ?>',
    confirmButtonColor: '#3085d6'
});
</script>
<?php endif; ?>