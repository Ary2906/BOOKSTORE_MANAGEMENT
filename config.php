<?php

// Database settings come from environment variables (set them in Vercel).
// The fallbacks match a default local install such as XAMPP.
function env_or($key, $default){
   $value = getenv($key);
   return $value === false ? $default : $value;
}

mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_init();
$db_flags = 0;

// Set DB_SSL=true if your database provider requires an encrypted connection.
if(env_or('DB_SSL', '') === 'true'){
   $ca_file = env_or('DB_SSL_CA', '/etc/ssl/certs/ca-certificates.crt');
   mysqli_ssl_set($conn, null, null, $ca_file, null, null);
   $db_flags = MYSQLI_CLIENT_SSL;
}

if(!@mysqli_real_connect(
   $conn,
   env_or('DB_HOST', 'localhost'),
   env_or('DB_USER', 'root'),
   env_or('DB_PASS', ''),
   env_or('DB_NAME', 'shop_db'),
   (int)env_or('DB_PORT', '3306'),
   null,
   $db_flags
)){
   error_log('database connection failed: '.mysqli_connect_error());
   die('connection failed');
}

mysqli_set_charset($conn, 'utf8mb4');

require_once __DIR__.'/security.php';
require_once __DIR__.'/session_handler.php';

// Pages call session_start() after including this file.
if(session_status() === PHP_SESSION_NONE){
   session_set_save_handler(new DbSessionHandler($conn), true);
   ini_set('session.use_strict_mode', '1');
   $is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
      || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
   session_set_cookie_params([
      'path' => '/',
      'httponly' => true,
      'secure' => $is_https,
      'samesite' => 'Strict',   // blocks cross-site requests from using the login
   ]);
}
