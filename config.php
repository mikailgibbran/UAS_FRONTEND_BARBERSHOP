<?php
// Pastikan URL API benar
define('API_BASE_URL', 'http://192.168.18.94:5002'); 
define('SITE_NAME', 'Barbershop Management');

// Aktifkan error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Tambahkan header CORS untuk development
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");
?>