<?php
$host = "localhost";
$dbname = "sdr_system";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
    echo "<script>
      Swal.fire({
        icon: 'error',
        title: 'Error de conexión',
        text: '".addslashes($e->getMessage())."',
        confirmButtonColor: '#3085d6'
      }).then(() => {
        window.location.href = '../index.php';
      });
    </script>";
    exit;
}
?>
