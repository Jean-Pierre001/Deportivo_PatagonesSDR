<?php include 'includes/header.php'; ?>
<?php include 'includes/session.php'; ?>
<div class="flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main content -->
    <main class="flex-1 overflow-y-auto bg-gray-100">

        <!-- Navbar -->
        <?php include 'includes/navbar.php'; ?>

        <!-- Dashboard Content -->
        <div class="p-6 rounded-lg shadow bg-white border border-gray-300 m-4">
            <h2 class="text-2xl font-semibold text-patagones-text-dark mb-1">Panel de Control</h2>
            <p class="text-sm text-patagones-text-light mb-6">
                Bienvenido al panel de administración del Patagones Club.
            </p>

            <!-- Estadísticas / Widgets -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="p-4 bg-green-100 rounded-lg shadow">
                    <h3 class="text-lg font-semibold">Reservas Hoy</h3>
                    <p class="text-2xl font-bold mt-2">12</p>
                </div>
                <div class="p-4 bg-blue-100 rounded-lg shadow">
                    <h3 class="text-lg font-semibold">Ingresos</h3>
                    <p class="text-2xl font-bold mt-2">$25.000</p>
                </div>
                <div class="p-4 bg-yellow-100 rounded-lg shadow">
                    <h3 class="text-lg font-semibold">Usuarios Activos</h3>
                    <p class="text-2xl font-bold mt-2">8</p>
                </div>
            </div>

        </div>

    </main>
</div>
</body>
</html>

<!-- Footer -->
<?php include 'includes/footer.php'; ?>
