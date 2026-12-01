<?php
/**
 * Export MySQL Data ke JSON untuk migrasi ke Firebase
 * 
 * Cara pakai:
 * 1. Taruh file ini di folder barangwind
 * 2. Buka di browser: http://localhost/barangwind/export_data.php
 * 3. File JSON akan di-generate di folder netlify/data/
 */

require_once 'koneksi.php';

$exportDir = __DIR__ . '/netlify/data';
if (!is_dir($exportDir)) mkdir($exportDir, 0777, true);

$tables = [
    'users' => 'SELECT id, username, password, fullname, role FROM users',
    'categories' => 'SELECT id, code, name FROM categories',
    'procurements' => 'SELECT id, date, category_id, item_name, qty, unit, price, note FROM procurements',
    'transactions' => 'SELECT id, procurement_id, date, qty, note FROM transactions',
    'requests' => 'SELECT id, user_name, request_date, status, admin_note FROM requests',
    'request_items' => 'SELECT id, request_id, procurement_id, qty_req, qty_approved, status, note FROM request_items',
];

echo "<h1>Export Data MySQL → JSON</h1>";
echo "<pre>";

foreach ($tables as $name => $query) {
    $result = $conn->query($query);
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    
    $filePath = $exportDir . '/' . $name . '.json';
    file_put_contents($filePath, json_encode($data, JSON_PRETTY_PRINT));
    echo "✅ {$name}: " . count($data) . " records → {$filePath}\n";
}

echo "\n🎉 Export selesai! Sekarang jalankan: cd netlify && node migrate.js\n";
echo "</pre>";
?>
