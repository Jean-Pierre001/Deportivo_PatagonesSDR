<?php
// includes/session.php
session_start();

// Regenerar ID cada 5 minutos
if (!isset($_SESSION['last_regen'])) {
    $_SESSION['last_regen'] = time();
} elseif (time() - $_SESSION['last_regen'] > 300) { // 300 segundos = 5 minutos
    session_regenerate_id(true);
    $_SESSION['last_regen'] = time();
}

// Verificar sesión activa
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Variables globales de sesión
$user_id   = $_SESSION['user_id'];
$username  = $_SESSION['username'];
$user_role = $_SESSION['role'];

// Validar IP
if (!isset($_SESSION['ip_address'])) {
    $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'];
} elseif ($_SESSION['ip_address'] !== $_SERVER['REMOTE_ADDR']) {
    session_unset();
    session_destroy();
    header("Location: ../login.php");
    exit();
}

// Validar navegador
if (!isset($_SESSION['user_agent'])) {
    $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
} elseif ($_SESSION['user_agent'] !== $_SERVER['HTTP_USER_AGENT']) {
    session_unset();
    session_destroy();
    header("Location: ../login.php");
    exit();
}

// ✅ Verificar rol de administrador
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
    // Si el usuario no es administrador, destruir la sesión y redirigir
    session_unset();
    session_destroy();
    header("Location: ../login.php?error=permiso denegado");
    exit();
}
?>
