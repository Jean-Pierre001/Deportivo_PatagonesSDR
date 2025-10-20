<!-- Confirmación eliminar -->
<script>
function confirmDelete(subId) {
  Swal.fire({
    title: '¿Eliminar subcategoría?',
    text: "Esta acción no se puede deshacer.",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Sí, eliminar',
    cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = `subcategories_back/subcategories_process.php?action=delete&id=${subId}`;
    }
  });
}
</script>

<!-- Confirmación solo para Editar -->
<script>
const editForm = document.getElementById('editSubcategoryForm');
if (editForm) {
  editForm.addEventListener('submit', e => {
    e.preventDefault();
    Swal.fire({
      title: '¿Confirmar acción?',
      text: 'Se aplicarán los cambios a la subcategoría.',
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

<!-- Mostrar mensajes desde subcategories_process.php -->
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