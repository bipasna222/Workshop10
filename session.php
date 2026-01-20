<?php
// Secure session configuration
$cookieParams = session_get_cookie_params();
session_set_cookie_params([
    'lifetime' => $cookieParams['lifetime'],
    'path' => $cookieParams['path'],
    'domain' => $cookieParams['domain'],
    'secure' => isset($_SERVER['HTTPS']), // Only send cookie over HTTPS
    'httponly' => true,                   // Prevent JS access
    'samesite' => 'Lax'                   // Mitigate CSRF
]);

session_start();
