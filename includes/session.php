<?php
// includes/session.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Regenerar ID de sesión cada 5 minutos (seguridad)
if (!isset($_SESSION['last_regen'])) {
    $_SESSION['last_regen'] = time();
} elseif (time() - $_SESSION['last_regen'] > 300) {
    session_regenerate_id(true);
    $_SESSION['last_regen'] = time();
}

// ----------------------
// 🧠 Verificación de sesión
// ----------------------
$session_active = false;

if (isset($_SESSION['customer_id'])) {
    $session_active = true;

    // Variables locales útiles
    $customer_id    = $_SESSION['customer_id'];
    $customer_name  = $_SESSION['customer_name'] ?? '';
    $customer_phone = $_SESSION['customer_phone'] ?? '';
    $customer_email = $_SESSION['customer_email'] ?? '';
    $is_member      = $_SESSION['is_member'] ?? 0;
}

// ----------------------
// 🔒 Protección por IP
// ----------------------
if (isset($_SESSION['ip_address'])) {
    if ($_SESSION['ip_address'] !== $_SERVER['REMOTE_ADDR']) {
        session_unset();
        session_destroy();
        $session_active = false;
    }
} else {
    $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'];
}

// ----------------------
// 🔒 Protección por navegador
// ----------------------
if (isset($_SESSION['user_agent'])) {
    if ($_SESSION['user_agent'] !== $_SERVER['HTTP_USER_AGENT']) {
        session_unset();
        session_destroy();
        $session_active = false;
    }
} else {
    $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
}

// ----------------------
// ⚡ Función auxiliar para actualizar sesión en vivo
// ----------------------
function updateCustomerSession($id, $conn) {
    try {
        $stmt = $conn->prepare("SELECT id, full_name, email, phone, is_member FROM customers WHERE id = ?");
        $stmt->execute([$id]);
        $customer = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($customer) {
            $_SESSION['customer_id']    = $customer['id'];
            $_SESSION['customer_name']  = $customer['full_name'];
            $_SESSION['customer_email'] = $customer['email'];
            $_SESSION['customer_phone'] = $customer['phone'];
            $_SESSION['is_member']      = $customer['is_member'] ?? 0;
        }
    } catch (Exception $e) {
        // No romper la sesión si falla la actualización
        error_log("Error al actualizar sesión del cliente: " . $e->getMessage());
    }
}
?>
