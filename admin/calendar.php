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
            // Mantenemos la estructura original para simplicidad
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
        },
        
        // *******************************************************************
        // Solución 1: Estilizar el Día de Hoy con Tailwind
        // FullCalendar aplica la clase 'fc-day-today' al día actual.
        // Aquí se inyectan clases adicionales para estilizar ese día.
        // *******************************************************************
        dayCellClassNames: function(arg) {
            let classes = "hover:bg-gray-100 transition-colors cursor-pointer rounded-md";
            
            // Si es el día de hoy, añadimos clases de Tailwind para resaltarlo
            if (arg.isToday) {
                // Puedes ajustar estos colores de Tailwind a tu gusto
                classes += " !bg-blue-100 !border-blue-300 border-2 shadow-inner"; 
            }
            
            return classes;
        },
        // *******************************************************************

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
                    // Los eventos de día completo no necesitan end_date si es el mismo día.
                    // Los colores deben coincidir con la descripción de tu HTML:
                    // Confirmada (rojo/red-500) y Pendiente (amarillo/yellow-400)
                    $color = ($row['status'] == 'confirmada') ? '#09ac1eff' : '#facc15'; 
                    $title = ucfirst($row['status']);
                    $start = $row['start_date'];
                    $end = $row['end_date'];
                    
                    // *******************************************************************
                    // Solución 2: Rellenar el bloque completo (Full-Day Events)
                    // Hacemos que el evento sea de 'todo el día' (allDay: true).
                    // También eliminamos los campos start_time y end_time en la salida JS
                    // para asegurarnos de que FullCalendar lo trate como un evento de día completo.
                    // *******************************************************************
                    echo "{ title: '$title', start: '$start', end: '$end', color: '$color', display: 'background', allDay: true },";
                }
            } catch(PDOException $e) {
                echo "console.error('Error al cargar eventos: ".addslashes($e->getMessage())."');";
            }
            ?>
        ],
        
    });

    calendar.render();
});
</script>

<?php include 'includes/footer.php'; ?>
