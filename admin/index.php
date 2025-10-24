<?php 
$page_title = "Panel de Control";
include 'includes/header.php'; 
include 'includes/session.php';
include 'includes/conn.php';
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="flex h-screen overflow-hidden">
    <?php include 'includes/sidebar.php'; ?>
    <main class="flex-1 overflow-y-auto bg-gray-100">
        <?php include 'includes/navbar.php'; ?>

        <div class="p-6 rounded-lg shadow bg-white border border-gray-300 m-4">
            <h2 class="text-2xl font-semibold text-patagones-text-dark mb-1">Panel de Control</h2>
            <p class="text-sm text-patagones-text-light mb-6">
                Bienvenido al panel de administración del Deportivo Patagones.
            </p>

            <?php
            // Reservas hoy (sin canceladas)
            $stmt = $conn->prepare("
                SELECT COUNT(*) 
                FROM reservations 
                WHERE start_date = CURDATE() 
                  AND status IN ('confirmada','completada')
            ");
            $stmt->execute();
            $reservasHoy = $stmt->fetchColumn();

            // Ingresos mes
            $stmt = $conn->prepare("
                SELECT SUM(total_price) 
                FROM reservations 
                WHERE MONTH(start_date) = MONTH(CURDATE()) 
                  AND YEAR(start_date) = YEAR(CURDATE())
                  AND status IN ('confirmada','completada')
            ");
            $stmt->execute();
            $ingresosMes = $stmt->fetchColumn();

            // Datos diarios del mes para gráfica (sin canceladas)
            $stmt = $conn->prepare("
                SELECT DAY(start_date) as dia, SUM(total_price) as total
                FROM reservations
                WHERE MONTH(start_date) = MONTH(CURDATE())
                  AND YEAR(start_date) = YEAR(CURDATE())
                  AND status IN ('confirmada','completada')
                GROUP BY DAY(start_date)
            ");
            $stmt->execute();
            $ingresosDiarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $labelsDias = [];
            $dataDias = [];
            foreach($ingresosDiarios as $d){
                $labelsDias[] = $d['dia'];
                $dataDias[] = $d['total'];
            }

            // Top 5 canchas semanales (sin canceladas)
            $stmt = $conn->prepare("
                SELECT s.name, COUNT(r.id) as total_reservas
                FROM reservations r
                JOIN spaces s ON r.space_id = s.id
                WHERE YEARWEEK(r.start_date, 1) = YEARWEEK(CURDATE(), 1)
                  AND r.status IN ('confirmada','completada')
                GROUP BY r.space_id
                ORDER BY total_reservas DESC
                LIMIT 5
            ");
            $stmt->execute();
            $topCanchas = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $labelsCanchas = [];
            $dataCanchas = [];
            foreach($topCanchas as $c) {
                $labelsCanchas[] = $c['name'];
                $dataCanchas[] = $c['total_reservas'];
            }

            // Espacios con mayor rentabilidad (sin canceladas)
            $stmt = $conn->prepare("
                SELECT s.name, SUM(r.total_price) as total_ingresos
                FROM reservations r
                JOIN spaces s ON r.space_id = s.id
                WHERE r.status IN ('confirmada','completada')
                GROUP BY r.space_id
                ORDER BY total_ingresos DESC
                LIMIT 5
            ");
            $stmt->execute();
            $espaciosRentables = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $labelsRentables = [];
            $dataRentables = [];
            foreach($espaciosRentables as $e) {
                $labelsRentables[] = $e['name'];
                $dataRentables[] = $e['total_ingresos'];
            }
            ?>

            <!-- Widgets -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="p-4 bg-green-100 rounded-lg shadow">
                    <h3 class="text-lg font-semibold">Reservas hoy</h3>
                    <p class="text-2xl font-bold mt-2"><?= $reservasHoy ?></p>
                </div>
                <div class="p-4 bg-blue-100 rounded-lg shadow">
                    <h3 class="text-lg font-semibold">Ingresos este mes</h3>
                    <p class="text-2xl font-bold mt-2">$<?= number_format($ingresosMes,2) ?></p>
                </div>
            </div>

            <!-- Gráficas -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-4 bg-white rounded-lg shadow border border-gray-300">
                    <h3 class="text-lg font-semibold mb-4">Ingresos diarios del mes</h3>
                    <canvas id="chartIngresos"></canvas>
                </div>
                <div class="p-4 bg-white rounded-lg shadow border border-gray-300">
                    <h3 class="text-lg font-semibold mb-4">Top 5 espacios más alquilados (semana)</h3>
                    <canvas id="chartCanchas"></canvas>
                </div>
                <div class="p-4 bg-white rounded-lg shadow border border-gray-300 md:col-span-2">
                    <h3 class="text-lg font-semibold mb-4">Espacios con mayor rentabilidad</h3>
                    <canvas id="chartRentabilidad"></canvas>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
// Gráfica ingresos diarios
const ctxIngresos = document.getElementById('chartIngresos').getContext('2d');
new Chart(ctxIngresos, {
    type: 'line',
    data: {
        labels: <?= json_encode($labelsDias) ?>,
        datasets: [{
            label: 'Ingresos ($)',
            data: <?= json_encode($dataDias) ?>,
            backgroundColor: 'rgba(59,130,246,0.2)',
            borderColor: 'rgba(59,130,246,1)',
            borderWidth: 2,
            tension: 0.3,
            fill: true,
            pointRadius: 5,
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});

// Top 5 canchas semanales
const ctxCanchas = document.getElementById('chartCanchas').getContext('2d');
new Chart(ctxCanchas, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labelsCanchas) ?>,
        datasets: [{
            label: 'Reservas',
            data: <?= json_encode($dataCanchas) ?>,
            backgroundColor: 'rgba(34,197,94,0.7)',
            borderColor: 'rgba(34,197,94,1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});

// Espacios con mayor rentabilidad
const ctxRentables = document.getElementById('chartRentabilidad').getContext('2d');
new Chart(ctxRentables, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labelsRentables) ?>,
        datasets: [{
            label: 'Ingresos ($)',
            data: <?= json_encode($dataRentables) ?>,
            backgroundColor: 'rgba(249,115,22,0.7)',
            borderColor: 'rgba(249,115,22,1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: { y: { beginAtZero: true } }
    }
});
</script>

<?php include 'includes/footer.php'; ?>
