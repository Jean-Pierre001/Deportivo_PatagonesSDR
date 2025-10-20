<!-- Confirmación eliminar -->
<script>
function confirmDelete(serviceId) {
    Swal.fire({
        title: '¿Eliminar servicio?',
        text: "Esta acción no se puede deshacer.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `space_services_back/space_services_back.php?action=delete&id=${serviceId}&space_id=<?= $space_id ?>`;
        }
    });
}
</script>

<!-- Confirmación solo para Editar -->
<script>
    const editServicesForm = document.getElementById('editServicesForm');
    if (editServicesForm) {
    editServicesForm.addEventListener('submit', e => {
        e.preventDefault();
        Swal.fire({
        title: '¿Confirmar acción?',
        text: 'Se aplicarán los cambios a la categoría.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Sí, continuar',
        cancelButtonText: 'Cancelar'
        }).then(result => {
        if (result.isConfirmed) editServicesForm.submit();
        });
    });
}
</script>

<!-- Mostrar mensajes desde space_services_back.php -->
<?php if (isset($_GET['status']) && isset($_GET['message'])): ?>
<script>
Swal.fire({
    icon: '<?= $_GET['status'] === "success" ? "success" : "error"; ?>',
    title: '<?= $_GET['status'] === "success" ? "Éxito" : "Error"; ?>',
    text: '<?= htmlspecialchars($_GET["message"]); ?>',
    confirmButtonColor: '#3085d6'
});
</script>
<?php endif; ?>