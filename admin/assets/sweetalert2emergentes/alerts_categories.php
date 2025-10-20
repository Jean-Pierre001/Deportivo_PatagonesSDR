<!-- Confirmación eliminar -->
<script>
function confirmDelete(categoryId) {
  Swal.fire({
    title: '¿Eliminar categoría?',
    text: "Esta acción no se puede deshacer.",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Sí, eliminar',
    cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = `categories_back/categories_process.php?action=delete&id=${categoryId}`;
    }
  });
}
</script>

<!-- Confirmación solo para Editar -->
<script>
const editCategoryForm = document.getElementById('editCategoryForm');
if (editCategoryForm) {
  editCategoryForm.addEventListener('submit', e => {
    e.preventDefault();
    Swal.fire({
      title: '¿Confirmar acción?',
      text: 'Se aplicarán los cambios a la categoría.',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Sí, continuar',
      cancelButtonText: 'Cancelar'
    }).then(result => {
      if (result.isConfirmed) editCategoryForm.submit();
    });
  });
}
</script>

<!-- Mostrar mensajes desde categories_process.php -->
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