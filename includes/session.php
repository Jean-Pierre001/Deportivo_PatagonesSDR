<?php
// includes/session.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Regenerar ID de sesión cada 5 minutos
if (!isset($_SESSION['last_regen'])) {
    $_SESSION['last_regen'] = time();
} elseif (time() - $_SESSION['last_regen'] > 300) {
    session_regenerate_id(true);
    $_SESSION['last_regen'] = time();
}

// 🔒 Verificar sesión activa (solo si la página lo requiere)
if (!isset($_SESSION['customer_id'])) {
    // Si la sesión no está iniciada, no redirige — solo impide acceso a contenido protegido
    $session_active = false;
} else {
    $session_active = true;
    $customer_id   = $_SESSION['customer_id'];
    $customer_name = $_SESSION['customer_name'] ?? '';
    $customer_phone  = $_SESSION['customer_phone'] ?? '';
    $customer_email = $_SESSION['customer_email'] ?? '';
    $is_member = $_SESSION['is_member'] ?? 0;
}

// Validar IP (protección básica)
if (isset($_SESSION['ip_address'])) {
    if ($_SESSION['ip_address'] !== $_SERVER['REMOTE_ADDR']) {
        session_unset();
        session_destroy();
        $session_active = false;
    }
} else {
    $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'];
}

// Validar navegador (protección básica)
if (isset($_SESSION['user_agent'])) {
    if ($_SESSION['user_agent'] !== $_SERVER['HTTP_USER_AGENT']) {
        session_unset();
        session_destroy();
        $session_active = false;
    }
} else {
    $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
}
?>
