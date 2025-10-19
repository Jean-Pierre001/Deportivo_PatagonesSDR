<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const collapseBtn = document.getElementById('collapse-btn');
    const sidebarTitle = document.querySelector('.sidebar-title');
    const sidebarCollapsedTitle = document.querySelector('.sidebar-title-collapsed');

    if(!sidebar || !overlay || !mobileBtn || !collapseBtn) return;

    // Funciones móviles
    function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
    }
    function closeSidebar() {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
    }
    mobileBtn.addEventListener('click', () => {
        sidebar.classList.contains('-translate-x-full') ? openSidebar() : closeSidebar();
    });
    overlay.addEventListener('click', closeSidebar);

    // Colapsar sidebar (solo escritorio)
    collapseBtn.addEventListener('click', () => {
        const isCollapsed = sidebar.classList.contains('w-16');
        if(isCollapsed){
            sidebar.classList.remove('w-16');
            sidebar.classList.add('w-60');
            collapseBtn.innerHTML = '<i class="fas fa-angle-double-left"></i>';
            document.querySelectorAll('.sidebar-text').forEach(el => el.classList.remove('hidden'));
            document.querySelectorAll('.accordion-icon').forEach(icon => icon.classList.remove('hidden'));
            sidebarTitle.classList.remove('hidden');
            sidebarCollapsedTitle.classList.add('hidden');
        } else {
            sidebar.classList.remove('w-60');
            sidebar.classList.add('w-16');
            collapseBtn.innerHTML = '<i class="fas fa-angle-double-right"></i>';
            document.querySelectorAll('.sidebar-text').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.accordion-icon').forEach(icon => icon.classList.add('hidden'));
            sidebarTitle.classList.add('hidden');
            sidebarCollapsedTitle.classList.remove('hidden');
        }
    });

    // Acordeón secciones con transición suave
    const accordions = document.querySelectorAll('.accordion-btn');
    accordions.forEach(btn => {
        const content = btn.parentElement.nextElementSibling;
        content.classList.add('open'); // abierto por defecto
        btn.addEventListener('click', () => {
            content.classList.toggle('open');
            const icon = btn.querySelector('.accordion-icon');
            icon.classList.toggle('fa-chevron-down');
            icon.classList.toggle('fa-chevron-up');
        });
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const profileBtn = document.getElementById('profileMenuBtn');
    const dropdown = document.getElementById('profileDropdown');

    profileBtn.addEventListener('click', () => dropdown.classList.toggle('hidden'));
    document.addEventListener('click', (e) => {
        if (!profileBtn.contains(e.target) && !dropdown.contains(e.target)) dropdown.classList.add('hidden');
    });
});

function openEditProfileModal() {
    document.getElementById('editProfileModal').classList.remove('hidden');
    document.getElementById('profileDropdown').classList.add('hidden');
}
function closeEditProfileModal() {
    document.getElementById('editProfileModal').classList.add('hidden');
}

</script>