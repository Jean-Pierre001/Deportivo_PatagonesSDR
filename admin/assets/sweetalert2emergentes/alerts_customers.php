<!-- SweetAlert2 para clientes -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmDeleteCustomer(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "¡No podrás revertir esto!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "customers_back/customers_process.php?action=delete&id=" + id;
        }
    });
}

function toggleMemberCustomer(id, is_member) {
    let actionText = is_member == 1 ? 'quitar como socio' : 'marcar como socio';
    Swal.fire({
        title: '¿Estás seguro?',
        text: "Vas a " + actionText + " a este cliente.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10B981',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "customers_back/customers_process.php?action=toggle_member&id=" + id + "&is_member=" + (is_member == 1 ? 0 : 1);
        }
    });
}

// Mensajes de éxito/errores opcionales después de redirección
<?php if(isset($_GET['success'])): ?>
Swal.fire({
    icon: 'success',
    title: '¡Éxito!',
    text: '<?= addslashes($_GET['success']) ?>',
    timer: 2000,
    showConfirmButton: false
});
<?php endif; ?>

<?php if(isset($_GET['error'])): ?>
Swal.fire({
    icon: 'error',
    title: 'Error',
    text: '<?= addslashes($_GET['error']) ?>',
});
<?php endif; ?>
</script>
