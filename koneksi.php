<?php
/**
 * FILE KONEKSI DATABASE
 * Pisahkan dari api.php agar mudah dikelola
 */

// --- KONEKSI DATABASE ---
$host = "localhost:3306";
$user = "vubgjrku_barang";
$pass = "rcO2VL~)_j6j?i8M";
$db = "vubgjrku_barang";


try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die(json_encode(["status" => "error", "msg" => "Koneksi Database Gagal: " . $e->getMessage()]));
}
// --- KONFIGURASI AI GEMINI ---
$aiEnvPath = __DIR__ . '/ai.env';
$aiEnv = file_exists($aiEnvPath) ? parse_ini_file($aiEnvPath, false, INI_SCANNER_RAW) : [];
define('GEMINI_API_KEY', trim($aiEnv['GEMINI_API_KEY'] ?? '', "\"'"));
define('GEMINI_MODEL', trim($aiEnv['GEMINI_MODEL'] ?? 'gemini-3-flash-preview', "\"'"));
define('TELEGRAM_BOT_TOKEN', trim($aiEnv['TELEGRAM_BOT_TOKEN'] ?? '', "\"'"));
define('TELEGRAM_CHAT_ID', trim($aiEnv['TELEGRAM_CHAT_ID'] ?? '', "\"'"));

?>