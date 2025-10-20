<!-- Confirmación eliminar -->
<script>
function confirmDelete(spaceId) {
  Swal.fire({
    title: '¿Eliminar espacio?',
    text: "Esta acción no se puede deshacer.",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Sí, eliminar',
    cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = `spaces_back/spaces_process.php?action=delete&id=${spaceId}`;
    }
  });
}

function confirmToggle(spaceId, actionText) {
  Swal.fire({
    title: `¿${actionText} espacio?`,
    icon: 'question',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#aaa',
    confirmButtonText: `Sí, ${actionText}`,
    cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = `spaces_back/spaces_process.php?action=toggle&id=${spaceId}`;
    }
  });
}
</script>

<!-- Confirmación solo para Editar -->
<script>
const editForm = document.getElementById('editSpaceForm');
if (editForm) {
  editForm.addEventListener('submit', e => {
    e.preventDefault();
    Swal.fire({
      title: '¿Confirmar acción?',
      text: 'Se aplicarán los cambios al espacio.',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Sí, continuar',
      cancelButtonText: 'Cancelar'
    }).then(result => {
      if (result.isConfirmed) editForm.submit();
    });
  });
}
</script>

<!-- Mostrar mensajes desde spaces_process.php -->
<?php if (isset($_GET['status']) && isset($_GET['message'])): ?>
<script>
Swal.fire({
  icon: '<?= $_GET['status'] === "success" ? "success" : "error" ?>',
  title: '<?= $_GET['status'] === "success" ? "Éxito" : "Error" ?>',
  text: '<?= htmlspecialchars($_GET["message"]); ?>',
  confirmButtonColor: '#3085d6'
});
</script>
<?php endif; ?>