<?php 
$page_title = "Calendario de Reservas";
include 'includes/header.php'; 
include 'includes/session.php';
include 'includes/conn.php';
?>

<div class="flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main content -->
    <main class="flex-1 overflow-y-auto bg-gray-100">

        <!-- Navbar -->
        <?php include 'includes/navbar.php'; ?>

        <!-- Contenedor principal -->
        <div class="p-6 m-0 h-full flex flex-col">
            <h2 class="text-3xl font-bold text-patagones-text-dark mb-4">Calendario de Reservas</h2>
            <p class="text-sm text-gray-600 mb-6">Los días en <span class="font-bold text-red-500">rojo</span> tienen reservas confirmadas y en <span class="font-bold text-yellow-400">amarillo</span> las pendientes.</p>

            <!-- Calendario -->
            <div id="calendar" class="flex-1 rounded-lg shadow-lg bg-white p-6 -m-2"></div>
        </div>

    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: '100%',
        locale: 'es',
        themeSystem: 'standard',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        buttonText: {
            today: 'Hoy',
            month: 'Mes',      
            week: 'Semana',    
            day: 'Día',        
            prev: 'Anterior',  
            next: 'Siguiente'
        }, // <--- COMA AÑADIDA
        navLinks: true,
        dayMaxEvents: true,
        events: [
            <?php
            try {
                $stmt = $conn->query("
                    SELECT start_date, end_date, status 
                    FROM reservations
                    WHERE status IN ('pendiente','confirmada')
                ");
                while($row = $stmt->fetch()) {
                    $color = ($row['status'] == 'confirmada') ? '#38d14dff' : '#cf1919ff'; // rojo o amarillo
                    echo "{ title: '".ucfirst($row['status'])."', start: '".$row['start_date']."', end: '".$row['end_date']."', color: '$color', display: 'block' },";
                }
            } catch(PDOException $e) {
                echo "console.error('Error al cargar eventos: ".addslashes($e->getMessage())."');";
            }
            ?>
        ],
        dayCellClassNames: function(arg) {
            return "hover:bg-gray-100 transition-colors cursor-pointer rounded-md";
        }
    });

    calendar.render();
});
</script>

<?php include 'includes/footer.php'; ?>
