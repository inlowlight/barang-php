<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// --- KONEKSI DATABASE ---
require_once 'koneksi.php';
require_once 'telegram_helper.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';
$method = $_SERVER['REQUEST_METHOD'];

// ==========================================
// 1. PUBLIC ENDPOINTS (TANPA LOGIN)
// ==========================================

// --- TAMBAHAN BARU: SEARCH USERNAME AUTOCOMPLETE ---
if ($action == 'search_username' && $method == 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $q = isset($input['query']) ? $conn->real_escape_string($input['query']) : '';

    if (strlen($q) >= 4) { // Minimal 4 karakter baru cari
        // Cari berdasarkan username ATAU fullname
        $stmt = $conn->prepare("SELECT username, fullname FROM users WHERE username LIKE CONCAT('%', ?, '%') OR fullname LIKE CONCAT('%', ?, '%') LIMIT 5");
        $stmt->bind_param("ss", $q, $q);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        echo json_encode(["status" => "success", "data" => $res]);
    } else {
        echo json_encode(["status" => "success", "data" => []]);
    }
    exit;
}
// ---------------------------------------------------

// Cek Username untuk Request Public
if ($action == 'check_username' && $method == 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $u = $input['username'];

    $stmt = $conn->prepare("SELECT id, fullname, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $u);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($user = $res->fetch_assoc()) {
        echo json_encode(["status" => "success", "user" => $user]);
    } else {
        echo json_encode(["status" => "error", "msg" => "Username tidak ditemukan"]);
    }
    exit;
}

// Data Katalog untuk Public (Tanpa Login)
if ($action == 'get_public_data') {
    $data = [];
    try {
        // Ambil Procurements
        $data['procurements'] = $conn->query("SELECT id, category_id, item_name, qty, unit, price FROM procurements ORDER BY category_id ASC, item_name ASC")->fetch_all(MYSQLI_ASSOC);
        // Ambil Transactions untuk hitung stok
        $data['transactions'] = $conn->query("SELECT procurement_id, qty FROM transactions")->fetch_all(MYSQLI_ASSOC);
        echo json_encode($data);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "msg" => $e->getMessage()]);
    }
    exit;
}

// Create Request Public (Tanpa Login Session)
if ($action == 'create_public_request' && $method == 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $username = $input['username'];

    // Verifikasi username lagi
    $checkUser = $conn->prepare("SELECT fullname FROM users WHERE username = ?");
    $checkUser->bind_param("s", $username);
    $checkUser->execute();
    $res = $checkUser->get_result();

    if ($res->num_rows > 0) {
        $userData = $res->fetch_assoc();
        $realName = $userData['fullname'];

        $conn->begin_transaction();
        try {
            // Header
            $stmt = $conn->prepare("INSERT INTO requests (user_name, request_date, status) VALUES (?, ?, 'pending')");
            $stmt->bind_param("ss", $realName, $input['request_date']);
            $stmt->execute();
            $reqId = $stmt->insert_id;

            // Items
            $stmtItem = $conn->prepare("INSERT INTO request_items (request_id, procurement_id, qty_req, status, note) VALUES (?, ?, ?, 'pending', ?)");
            foreach ($input['items'] as $item) {
                $itemNote = isset($item['note']) ? $item['note'] : '';
                $stmtItem->bind_param("iids", $reqId, $item['procurement_id'], $item['qty'], $itemNote);
                $stmtItem->execute();
            }

            $conn->commit();

            // --- TELEGRAM NOTIFICATION ---
            try {
                $telegramItems = [];
                foreach ($input['items'] as $item) {
                    $stmtDetail = $conn->prepare("SELECT item_name, unit FROM procurements WHERE id = ?");
                    $stmtDetail->bind_param("i", $item['procurement_id']);
                    $stmtDetail->execute();
                    $detail = $stmtDetail->get_result()->fetch_assoc();
                    
                    $telegramItems[] = [
                        'item_name' => $detail ? $detail['item_name'] : 'Unknown',
                        'unit'      => $detail ? $detail['unit'] : '',
                        'qty'       => $item['qty'],
                        'note'      => isset($item['note']) ? $item['note'] : ''
                    ];
                }

                $message = formatRequestNotification(
                    $realName,
                    $input['request_date'],
                    $telegramItems,
                    $reqId,
                    'Self-Order'
                );
                sendTelegramNotification($message);
            } catch (Exception $tgErr) {
                error_log("[Telegram] Gagal kirim notifikasi: " . $tgErr->getMessage());
            }

            echo json_encode(["status" => "success", "id" => $reqId]);
        } catch (Exception $e) {
            $conn->rollback();
            echo json_encode(["status" => "error", "msg" => $e->getMessage()]);
        }
    } else {
        echo json_encode(["status" => "error", "msg" => "User invalid"]);
    }
    exit;
}

// --- AI PROCESS NOTE ---
if ($action == 'ai_process_note' && $method == 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $note = $input['note'] ?? '';
    $inputName = $input['username'] ?? '';

    if (empty($note) || empty($inputName)) {
        die(json_encode(["status" => "error", "msg" => "Nama dan Catatan wajib diisi!"]));
    }

    $procurements = $conn->query("SELECT id, item_name, unit FROM procurements")->fetch_all(MYSQLI_ASSOC);
    $inventoryList = "";
    foreach ($procurements as $p) {
        $inventoryList .= "- ID: {$p['id']}, Name: {$p['item_name']}, Unit: {$p['unit']}\n";
    }

    $users = $conn->query("SELECT username, fullname FROM users")->fetch_all(MYSQLI_ASSOC);
    $userList = "";
    foreach ($users as $u) {
        $userList .= "- Username: {$u['username']}, Full Name: {$u['fullname']}\n";
    }

    $prompt = "You are a logistics assistant for 'Asetku' system. 
    A user typed a name and a note. Your task is to:
    1. Identify the 'identified_username' by matching the provided 'Requester Name' with our 'User List'. 
    2. Parse the 'User Note' and match items to our 'Inventory List'.

    User List:
    $userList

    Inventory List:
    $inventoryList

    Requester Name Input: \"$inputName\"
    User Note: \"$note\"

    Output ONLY a JSON object with this format:
    {
      \"status\": \"success\",
      \"identified_username\": \"the_matched_username\",
      \"items\": [
        {\"procurement_id\": 1, \"qty\": 2}
      ]
    }
    If the name doesn't match anyone in the list, leave 'identified_username' as null.
    If an item is not found in inventory, skip it.";

    $api_key = GEMINI_API_KEY;
    $url = "https://generativelanguage.googleapis.com/v1beta/models/" . GEMINI_MODEL . ":generateContent?key=" . $api_key;

    $payload = [
        "contents" => [
            ["parts" => [["text" => $prompt]]]
        ]
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200) {
        die(json_encode(["status" => "error", "msg" => "AI Error: " . ($response ?: "HTTP $httpCode")]));
    }

    $result = json_decode($response, true);
    $aiText = $result['candidates'][0]['content']['parts'][0]['text'] ?? '';

    $aiText = trim(preg_replace('/^```json\s*|\s*```$/i', '', $aiText));

    echo $aiText;
    exit;
}

// Login System
if ($action == 'login' && $method == 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $u = $input['username'];
    $p = $input['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $u);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($user = $res->fetch_assoc()) {
        if (password_verify($p, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];

            $redirect = ($user['role'] == 'admin') ? 'index.php' : 'request_user.php';
            echo json_encode(["status" => "success", "redirect" => $redirect]);
        } else {
            echo json_encode(["status" => "error", "msg" => "Password salah"]);
        }
    } else {
        echo json_encode(["status" => "error", "msg" => "Username tidak ditemukan"]);
    }
    exit;
}

// ==========================================
// 2. MIDDLEWARE (CEK SESI LOGIN)
// ==========================================
if ($action == 'logout') {
    session_destroy();
    header("Location: login.php");
    exit;
}

// Jika bukan login/public action, WAJIB ada session
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "msg" => "Unauthorized"]);
    exit;
}


// ==========================================
// 3. PROTECTED GET ENDPOINTS
// ==========================================

// Get All Data (Core function for dashboard/reports)
if ($action == 'get_all') {
    $data = [];
    try {
        $data['categories'] = $conn->query("SELECT * FROM categories ORDER BY code ASC")->fetch_all(MYSQLI_ASSOC);
        $data['procurements'] = $conn->query("SELECT * FROM procurements ORDER BY date DESC, id DESC")->fetch_all(MYSQLI_ASSOC);
        $data['transactions'] = $conn->query("SELECT * FROM transactions ORDER BY date DESC, id DESC")->fetch_all(MYSQLI_ASSOC);
        $data['requests'] = $conn->query("SELECT * FROM requests ORDER BY request_date DESC, id DESC")->fetch_all(MYSQLI_ASSOC);
        $data['request_items'] = $conn->query("SELECT * FROM request_items")->fetch_all(MYSQLI_ASSOC);

        $data['current_user'] = [
            'id' => $_SESSION['user_id'],
            'fullname' => $_SESSION['fullname'],
            'role' => $_SESSION['role']
        ];

        echo json_encode($data);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "msg" => $e->getMessage()]);
    }
    exit;
}

// Get Procurements in Batches (for Laporan Pengadaan)
if ($action == 'get_procurements_batch') {
    try {
        $offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
        $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 200;
        if ($limit > 500) $limit = 500; // safety cap

        // First request: also return total count + categories
        $result = [];
        if ($offset === 0) {
            $countRow = $conn->query("SELECT COUNT(*) as total FROM procurements")->fetch_assoc();
            $result['total'] = intval($countRow['total']);
            $result['categories'] = $conn->query("SELECT * FROM categories ORDER BY code ASC")->fetch_all(MYSQLI_ASSOC);
        }

        $stmt = $conn->prepare("SELECT * FROM procurements ORDER BY date DESC, id DESC LIMIT ? OFFSET ?");
        $stmt->bind_param("ii", $limit, $offset);
        $stmt->execute();
        $result['procurements'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $result['count'] = count($result['procurements']);

        echo json_encode($result);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "msg" => $e->getMessage()]);
    }
    exit;
}

// Get Data by Created Date (for Hapus Harian)
if ($action == 'get_data_by_created_date') {
    if ($_SESSION['role'] !== 'admin')
        die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

    $type = isset($_GET['type']) ? $_GET['type'] : '';
    $date = isset($_GET['date']) ? $_GET['date'] : '';

    if (!in_array($type, ['procurements', 'transactions']) || empty($date)) {
        die(json_encode(["status" => "error", "msg" => "Parameter tidak valid"]));
    }

    try {
        if ($type === 'procurements') {
            $stmt = $conn->prepare("
                SELECT p.*, c.code as category_code, c.name as category_name 
                FROM procurements p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE DATE(p.created_at) = ? 
                ORDER BY p.id ASC
            ");
        } else {
            $stmt = $conn->prepare("
                SELECT t.*, p.item_name 
                FROM transactions t 
                LEFT JOIN procurements p ON t.procurement_id = p.id 
                WHERE DATE(t.created_at) = ? 
                ORDER BY t.id ASC
            ");
        }
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        echo json_encode(["status" => "success", "data" => $data]);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "msg" => $e->getMessage()]);
    }
    exit;
}

// Get Profile User Login
if ($action == 'get_profile') {
    $id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT id, username, fullname, role FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    echo json_encode($stmt->get_result()->fetch_assoc());
    exit;
}

// Dashboard Stats (Admin Only)
if ($action == 'get_dashboard_stats') {
    if ($_SESSION['role'] !== 'admin')
        die(json_encode([]));

    $stats = [];
    $stats['pending_req'] = $conn->query("SELECT COUNT(*) as c FROM requests WHERE status='pending'")->fetch_assoc()['c'];
    $stats['total_items'] = $conn->query("SELECT COUNT(*) as c FROM procurements")->fetch_assoc()['c'];

    $year = isset($_GET['year']) ? intval($_GET['year']) : intval(date('Y'));
    $chartQuery = $conn->query("
        SELECT MONTH(date) as m, COUNT(*) as count, SUM(qty) as total_qty 
        FROM transactions 
        WHERE YEAR(date) = '$year' 
        GROUP BY m ORDER BY m ASC
    ");
    $stats['chart'] = $chartQuery->fetch_all(MYSQLI_ASSOC);

    echo json_encode($stats);
    exit;
}

// AI Stock Match Recommendations (Admin Only)
if ($action == 'get_stock_ai_matches') {
    if ($_SESSION['role'] !== 'admin')
        die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

    $threshold = isset($_GET['threshold']) ? max(1, intval($_GET['threshold'])) : 5;

    $normalizeName = function ($name) {
        $name = strtolower(trim((string)$name));
        $name = preg_replace('/\s+/', ' ', $name);
        $name = preg_replace('/[^a-z0-9\s]/', '', $name);
        return $name;
    };

    try {
        $categories = $conn->query("SELECT * FROM categories")->fetch_all(MYSQLI_ASSOC);
        $procurements = $conn->query("SELECT * FROM procurements ORDER BY date DESC, id DESC")->fetch_all(MYSQLI_ASSOC);
        $transactions = $conn->query("SELECT procurement_id, qty FROM transactions")->fetch_all(MYSQLI_ASSOC);

        $catMap = [];
        foreach ($categories as $cat) {
            $catMap[$cat['id']] = $cat['name'];
        }

        $outMap = [];
        foreach ($transactions as $t) {
            $pid = (string)$t['procurement_id'];
            $outMap[$pid] = ($outMap[$pid] ?? 0) + floatval($t['qty']);
        }

        $groups = [];
        foreach ($procurements as $p) {
            $id = (string)$p['id'];
            $remain = floatval($p['qty']) - ($outMap[$id] ?? 0);
            $key = $normalizeName($p['item_name']);
            if ($key === '') continue;

            if (!isset($groups[$key])) {
                $groups[$key] = [
                    "name" => $p['item_name'],
                    "unit" => $p['unit'],
                    "total_stock" => 0,
                    "critical_batches" => [],
                    "available_batches" => []
                ];
            }

            $batch = [
                "id" => intval($p['id']),
                "item_name" => $p['item_name'],
                "category" => $catMap[$p['category_id']] ?? "Tanpa kategori",
                "date" => $p['date'],
                "unit" => $p['unit'],
                "remain" => $remain,
                "price" => floatval($p['price']),
                "note" => $p['note'] ?? ''
            ];

            $groups[$key]["total_stock"] += $remain;
            if ($remain <= 0 || ($remain > 0 && $remain < $threshold)) {
                $groups[$key]["critical_batches"][] = $batch;
            }
            if ($remain > 0) {
                $groups[$key]["available_batches"][] = $batch;
            }
        }

        $matches = [];
        $unmatched = [];
        foreach ($groups as $group) {
            if (empty($group["critical_batches"])) continue;

            usort($group["critical_batches"], fn($a, $b) => $a["remain"] <=> $b["remain"]);
            usort($group["available_batches"], fn($a, $b) => $b["remain"] <=> $a["remain"]);

            $alternatives = array_values(array_filter($group["available_batches"], fn($b) => $b["remain"] >= $threshold));
            if (empty($alternatives)) {
                $alternatives = $group["available_batches"];
            }

            $row = [
                "item_name" => $group["name"],
                "unit" => $group["unit"],
                "total_stock" => $group["total_stock"],
                "critical_batches" => $group["critical_batches"],
                "alternatives" => array_slice($alternatives, 0, 5)
            ];

            if (!empty($row["alternatives"])) $matches[] = $row;
            else $unmatched[] = $row;
        }

        usort($matches, fn($a, $b) => count($b["alternatives"]) <=> count($a["alternatives"]));
        usort($unmatched, fn($a, $b) => $a["total_stock"] <=> $b["total_stock"]);

        echo json_encode([
            "status" => "success",
            "ai_config" => [
                "model" => GEMINI_MODEL,
                "configured" => GEMINI_API_KEY !== ''
            ],
            "threshold" => $threshold,
            "matches" => $matches,
            "unmatched" => $unmatched,
            "summary" => [
                "matched" => count($matches),
                "unmatched" => count($unmatched)
            ]
        ]);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "msg" => $e->getMessage()]);
    }
    exit;
}

// Request History (Specific User)
if ($action == 'get_user_history') {
    $name = $_SESSION['fullname'];
    $stmt = $conn->prepare("SELECT * FROM requests WHERE user_name = ? ORDER BY request_date DESC, id DESC");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    echo json_encode($stmt->get_result()->fetch_all(MYSQLI_ASSOC));
    exit;
}

// Detail Request Items
if ($action == 'get_request_detail') {
    $reqId = $_GET['id'];
    try {
        $sql = "SELECT ri.*, p.item_name, p.unit, p.price, c.name as category_name 
                FROM request_items ri 
                JOIN procurements p ON ri.procurement_id = p.id 
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE ri.request_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $reqId);
        $stmt->execute();
        echo json_encode($stmt->get_result()->fetch_all(MYSQLI_ASSOC));
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "msg" => $e->getMessage()]);
    }
    exit;
}

// Get List Users (Admin Only)
if ($action == 'get_users') {
    if ($_SESSION['role'] !== 'admin')
        die(json_encode([]));
    $data = $conn->query("SELECT id, username, fullname, role, created_at FROM users ORDER BY fullname ASC")->fetch_all(MYSQLI_ASSOC);
    echo json_encode($data);
    exit;
}

// ==========================================
// 4. PROTECTED POST ENDPOINTS (CRUD)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    try {
        // --- PROFIL USER ---
        if ($action == 'update_profile') {
            $id = $_SESSION['user_id'];
            $username = $input['username'];
            $fullname = $input['fullname'];
            $password = isset($input['password']) && !empty($input['password']) ? $input['password'] : null;

            // Cek Username unik
            $stmtCheck = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
            $stmtCheck->bind_param("si", $username, $id);
            $stmtCheck->execute();
            if ($stmtCheck->get_result()->num_rows > 0) {
                die(json_encode(["status" => "error", "msg" => "Username sudah digunakan!"]));
            }

            if ($password) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET username=?, fullname=?, password=? WHERE id=?");
                $stmt->bind_param("sssi", $username, $fullname, $hash, $id);
            } else {
                $stmt = $conn->prepare("UPDATE users SET username=?, fullname=? WHERE id=?");
                $stmt->bind_param("ssi", $username, $fullname, $id);
            }

            $stmt->execute();
            $_SESSION['fullname'] = $fullname;
            echo json_encode(["status" => "success"]);
        }

        // --- MANAJEMEN USER (ADMIN) ---
        elseif ($action == 'save_user') {
            if ($_SESSION['role'] !== 'admin')
                die(json_encode(["status" => "error"]));

            $user = $input['username'];
            $name = $input['fullname'];
            $role = $input['role'];
            $pass = $input['password'] ? password_hash($input['password'], PASSWORD_DEFAULT) : null;

            if (isset($input['id']) && $input['id']) {
                if ($pass) {
                    $stmt = $conn->prepare("UPDATE users SET username=?, password=?, fullname=?, role=? WHERE id=?");
                    $stmt->bind_param("ssssi", $user, $pass, $name, $role, $input['id']);
                } else {
                    $stmt = $conn->prepare("UPDATE users SET username=?, fullname=?, role=? WHERE id=?");
                    $stmt->bind_param("sssi", $user, $name, $role, $input['id']);
                }
            } else {
                if (!$pass)
                    die(json_encode(["status" => "error", "msg" => "Password wajib"]));
                $stmt = $conn->prepare("INSERT INTO users (username, password, fullname, role) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $user, $pass, $name, $role);
            }
            $stmt->execute();
            echo json_encode(["status" => "success"]);
        } elseif ($action == 'delete_user') {
            if ($_SESSION['role'] !== 'admin')
                die(json_encode(["status" => "error"]));
            if ($input['id'] == $_SESSION['user_id'])
                die(json_encode(["status" => "error", "msg" => "Tidak bisa hapus diri sendiri"]));
            $conn->query("DELETE FROM users WHERE id = " . intval($input['id']));
            echo json_encode(["status" => "success"]);
        }

        // --- PROCUREMENT (BARANG MASUK) ---
        elseif ($action == 'add_procurement') {
            $stmt = $conn->prepare("INSERT INTO procurements (date, category_id, item_name, qty, unit, price, note) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sisdsds", $input['date'], $input['category_id'], $input['item_name'], $input['qty'], $input['unit'], $input['price'], $input['note']);
            $stmt->execute();
            echo json_encode(["status" => "success", "id" => $stmt->insert_id]);
        } elseif ($action == 'update_procurement') {
            $stmt = $conn->prepare("UPDATE procurements SET date=?, category_id=?, item_name=?, qty=?, unit=?, price=?, note=? WHERE id=?");
            $stmt->bind_param("sisdsdsi", $input['date'], $input['category_id'], $input['item_name'], $input['qty'], $input['unit'], $input['price'], $input['note'], $input['id']);
            $stmt->execute();
            echo json_encode(["status" => "success"]);
        } elseif ($action == 'delete_procurement') {
            if ($_SESSION['role'] !== 'admin')
                die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

            // Check if there are related transactions
            $checkStmt = $conn->prepare("SELECT COUNT(*) as count FROM transactions WHERE procurement_id = ?");
            $checkStmt->bind_param("i", $input['id']);
            $checkStmt->execute();
            $result = $checkStmt->get_result();
            $count = $result->fetch_assoc()['count'];

            if ($count > 0) {
                echo json_encode(["status" => "error", "msg" => "Tidak bisa hapus barang yang sudah memiliki transaksi keluar"]);
            } else {
                $stmt = $conn->prepare("DELETE FROM procurements WHERE id = ?");
                $stmt->bind_param("i", $input['id']);
                $stmt->execute();
                echo json_encode(["status" => "success"]);
            }
        }

        // --- FORCE DELETE PROCUREMENT (cascade delete transactions) ---
        elseif ($action == 'delete_procurement_force') {
            if ($_SESSION['role'] !== 'admin')
                die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

            $conn->begin_transaction();
            try {
                // First delete related transactions
                $stmtTrans = $conn->prepare("DELETE FROM transactions WHERE procurement_id = ?");
                $stmtTrans->bind_param("i", $input['id']);
                $stmtTrans->execute();
                $relatedDeleted = $conn->affected_rows;

                // Then delete the procurement itself
                $stmt = $conn->prepare("DELETE FROM procurements WHERE id = ?");
                $stmt->bind_param("i", $input['id']);
                $stmt->execute();

                $conn->commit();
                echo json_encode(["status" => "success", "related" => $relatedDeleted]);
            } catch (Exception $e) {
                $conn->rollback();
                echo json_encode(["status" => "error", "msg" => $e->getMessage()]);
            }
        }

        // --- TRANSACTION (BARANG KELUAR) ---
        elseif ($action == 'add_transaction') {
            $stmt = $conn->prepare("INSERT INTO transactions (procurement_id, date, qty, note) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isds", $input['procurement_id'], $input['date'], $input['qty'], $input['note']);
            $stmt->execute();
            echo json_encode(["status" => "success", "id" => $stmt->insert_id]);
        } elseif ($action == 'update_transaction') {
            $stmt = $conn->prepare("UPDATE transactions SET date=?, qty=?, note=? WHERE id=?");
            $stmt->bind_param("sdsi", $input['date'], $input['qty'], $input['note'], $input['id']);
            $stmt->execute();
            echo json_encode(["status" => "success"]);
        } elseif ($action == 'delete_transaction') {
            if ($_SESSION['role'] !== 'admin')
                die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

            $stmt = $conn->prepare("DELETE FROM transactions WHERE id = ?");
            $stmt->bind_param("i", $input['id']);
            $stmt->execute();
            echo json_encode(["status" => "success"]);
        }

        // --- CATEGORIES ---
        elseif ($action == 'add_category') {
            $code = trim($input['code']);
            if (!empty($code)) {
                $chk = $conn->prepare("SELECT id FROM categories WHERE code = ?");
                $chk->bind_param("s", $code);
                $chk->execute();
                if ($chk->get_result()->num_rows > 0) {
                    echo json_encode(["status" => "error", "msg" => "Kode rekening sudah digunakan!"]);
                    exit;
                }
            }
            $stmt = $conn->prepare("INSERT INTO categories (name, code) VALUES (?, ?)");
            $stmt->bind_param("ss", $input['name'], $input['code']);
            $stmt->execute();
            echo json_encode(["status" => "success", "id" => $stmt->insert_id]);
        } elseif ($action == 'update_category') {
            $code = trim($input['code']);
            $id = $input['id'];
            if (!empty($code)) {
                $chk = $conn->prepare("SELECT id FROM categories WHERE code = ? AND id != ?");
                $chk->bind_param("si", $code, $id);
                $chk->execute();
                if ($chk->get_result()->num_rows > 0) {
                    echo json_encode(["status" => "error", "msg" => "Kode rekening sudah digunakan!"]);
                    exit;
                }
            }
            $stmt = $conn->prepare("UPDATE categories SET code = ?, name = ? WHERE id = ?");
            $stmt->bind_param("ssi", $input['code'], $input['name'], $id);
            $stmt->execute();
            echo json_encode(["status" => "success"]);
        } elseif ($action == 'delete_category') {
            if ($_SESSION['role'] !== 'admin')
                die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

            $id = intval($input['id']);
            // Cek apakah ada procurement yang menggunakan kategori ini
            $chk = $conn->prepare("SELECT COUNT(*) as cnt FROM procurements WHERE category_id = ?");
            $chk->bind_param("i", $id);
            $chk->execute();
            $count = $chk->get_result()->fetch_assoc()['cnt'];

            if ($count > 0) {
                echo json_encode(["status" => "error", "msg" => "Tidak bisa hapus kategori yang masih memiliki $count barang terkait."]);
            } else {
                $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                echo json_encode(["status" => "success"]);
            }
        }

        // --- REQUESTS (LOGGED IN) ---
        elseif ($action == 'create_request') {
            $conn->begin_transaction();
            try {
                $userName = $_SESSION['fullname'];
                $stmt = $conn->prepare("INSERT INTO requests (user_name, request_date, status) VALUES (?, ?, 'pending')");
                $stmt->bind_param("ss", $userName, $input['request_date']);
                $stmt->execute();
                $reqId = $stmt->insert_id;

                $stmtItem = $conn->prepare("INSERT INTO request_items (request_id, procurement_id, qty_req, status, note) VALUES (?, ?, ?, 'pending', ?)");
                foreach ($input['items'] as $item) {
                    $itemNote = isset($item['note']) ? $item['note'] : '';
                    $stmtItem->bind_param("iids", $reqId, $item['procurement_id'], $item['qty'], $itemNote);
                    $stmtItem->execute();
                }

                $conn->commit();
                echo json_encode(["status" => "success", "id" => $reqId]);
            } catch (Exception $e) {
                $conn->rollback();
                throw $e;
            }
        }

        // --- PROCESS REQUEST (ADMIN) ---
        elseif ($action == 'process_request') {
            if ($_SESSION['role'] !== 'admin')
                die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

            $conn->begin_transaction();
            try {
                $reqId = $input['request_id'];
                $items = $input['items'];
                $adminNote = $input['admin_note'];

                // Ambil info pemohon & tanggal request
                $reqQuery = $conn->query("SELECT user_name, request_date FROM requests WHERE id = " . intval($reqId));
                $reqData = $reqQuery->fetch_assoc();
                $pemohon = $reqData['user_name'];
                $requestDate = $reqData['request_date'];

                // Update Header Note
                $stmtHead = $conn->prepare("UPDATE requests SET admin_note = ? WHERE id = ?");
                $stmtHead->bind_param("si", $adminNote, $reqId);
                $stmtHead->execute();

                $rejectedCount = 0;
                $approvedCount = 0;

                $stmtUpdItem = $conn->prepare("UPDATE request_items SET status = ?, qty_approved = ? WHERE id = ?");
                $stmtTrans = $conn->prepare("INSERT INTO transactions (procurement_id, date, qty, note) VALUES (?, ?, ?, ?)");

                foreach ($items as $item) {
                    // Update Item Status
                    $stmtUpdItem->bind_param("sdi", $item['status'], $item['qty_approved'], $item['id']);
                    $stmtUpdItem->execute();

                    if ($item['status'] === 'approved') {
                        $approvedCount++;
                        // Ambil catatan item dari request_items
                        $noteQuery = $conn->prepare("SELECT note FROM request_items WHERE id = ?");
                        $noteQuery->bind_param("i", $item['id']);
                        $noteQuery->execute();
                        $noteResult = $noteQuery->get_result()->fetch_assoc();
                        $itemNote = ($noteResult && !empty($noteResult['note'])) ? $noteResult['note'] : '';

                        // Format: NAMA (catatan) atau NAMA saja
                        $transNote = $itemNote ? $pemohon . ' (' . $itemNote . ')' : $pemohon;

                        // Buat Transaksi Keluar
                        $stmtTrans->bind_param("isds", $item['procurement_id'], $requestDate, $item['qty_approved'], $transNote);
                        $stmtTrans->execute();
                    } else {
                        $rejectedCount++;
                    }
                }

                $finalStatus = ($approvedCount == 0 && $rejectedCount > 0) ? 'rejected' : (($rejectedCount > 0 && $approvedCount > 0) ? 'partial' : 'approved');

                $stmtFinal = $conn->prepare("UPDATE requests SET status = ? WHERE id = ?");
                $stmtFinal->bind_param("si", $finalStatus, $reqId);
                $stmtFinal->execute();

                $conn->commit();
                echo json_encode(["status" => "success"]);
            } catch (Exception $e) {
                $conn->rollback();
                throw $e;
            }
        }

    } catch (Exception $e) {
        echo json_encode(["status" => "error", "msg" => $e->getMessage()]);
    }
}

// ==========================================
// 5. MAINTENANCE ENDPOINTS (ADMIN ONLY)
// ==========================================

// --- GET: System Info (Enhanced) ---
if ($action == 'get_system_info') {
    if ($_SESSION['role'] !== 'admin')
        die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

    $tables = ['users', 'categories', 'procurements', 'transactions', 'requests', 'request_items'];
    $tableStats = [];
    $tableSizes = [];
    foreach ($tables as $t) {
        $row = $conn->query("SELECT COUNT(*) as cnt FROM $t")->fetch_assoc();
        $tableStats[$t] = intval($row['cnt']);
        $sizeRow = $conn->query("SELECT (data_length + index_length) as sz FROM information_schema.tables WHERE table_schema = '$db' AND table_name = '$t'")->fetch_assoc();
        $tableSizes[$t] = intval($sizeRow['sz'] ?? 0);
    }

    // Database size
    $dbSize = $conn->query("SELECT SUM(data_length + index_length) as size FROM information_schema.tables WHERE table_schema = '$db'")->fetch_assoc();

    // Backup folder stats
    $backupDir = __DIR__ . '/backups';
    $backupFiles = is_dir($backupDir) ? glob($backupDir . '/*.sql') : [];
    $backupTotalSize = 0;
    foreach ($backupFiles as $bf)
        $backupTotalSize += filesize($bf);

    echo json_encode([
        "php_version" => phpversion(),
        "mysql_version" => $conn->server_info,
        "server_software" => $_SERVER['SERVER_SOFTWARE'] ?? 'N/A',
        "db_name" => $db,
        "db_size_bytes" => intval($dbSize['size'] ?? 0),
        "table_stats" => $tableStats,
        "table_sizes" => $tableSizes,
        "disk_free" => disk_free_space(__DIR__),
        "disk_total" => disk_total_space(__DIR__),
        "upload_max" => ini_get('upload_max_filesize'),
        "post_max" => ini_get('post_max_size'),
        "max_execution" => ini_get('max_execution_time'),
        "server_time" => date('Y-m-d H:i:s'),
        "backup_count" => count($backupFiles),
        "backup_total_size" => $backupTotalSize,
    ]);
    exit;
}

// --- GET: Backup List ---
if ($action == 'get_backup_list') {
    if ($_SESSION['role'] !== 'admin')
        die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

    $backupDir = __DIR__ . '/backups';
    if (!is_dir($backupDir))
        mkdir($backupDir, 0777, true);

    $files = glob($backupDir . '/*.sql');
    $list = [];
    foreach ($files as $f) {
        $list[] = [
            'name' => basename($f),
            'size' => filesize($f),
            'date' => date('Y-m-d H:i:s', filemtime($f)),
        ];
    }
    // Sort newest first
    usort($list, function ($a, $b) {
        return strtotime($b['date']) - strtotime($a['date']); });
    echo json_encode($list);
    exit;
}

// --- POST: Backup MySQL ---
if ($action == 'backup_mysql' && $method == 'POST') {
    if ($_SESSION['role'] !== 'admin')
        die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

    $backupDir = __DIR__ . '/backups';
    if (!is_dir($backupDir))
        mkdir($backupDir, 0777, true);

    $filename = 'backup_' . date('Y-m-d_His') . '.sql';
    $filepath = $backupDir . '/' . $filename;

    $tables = ['categories', 'users', 'procurements', 'transactions', 'requests', 'request_items'];
    $sql = "-- Backup Database: $db\n-- Date: " . date('Y-m-d H:i:s') . "\n-- Generated by Barangwind Maintenance\n\nSET FOREIGN_KEY_CHECKS=0;\n\n";

    foreach ($tables as $table) {
        // DROP & CREATE
        $createResult = $conn->query("SHOW CREATE TABLE `$table`");
        $createRow = $createResult->fetch_assoc();
        $sql .= "DROP TABLE IF EXISTS `$table`;\n";
        $sql .= $createRow['Create Table'] . ";\n\n";

        // INSERT DATA
        $rows = $conn->query("SELECT * FROM `$table`");
        if ($rows->num_rows > 0) {
            while ($row = $rows->fetch_assoc()) {
                $vals = array_map(function ($v) use ($conn) {
                    return $v === null ? 'NULL' : "'" . $conn->real_escape_string($v) . "'";
                }, array_values($row));
                $sql .= "INSERT INTO `$table` VALUES (" . implode(',', $vals) . ");\n";
            }
            $sql .= "\n";
        }
    }

    $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

    if (file_put_contents($filepath, $sql)) {
        echo json_encode(["status" => "success", "filename" => $filename, "size" => filesize($filepath)]);
    } else {
        echo json_encode(["status" => "error", "msg" => "Gagal menulis file backup"]);
    }
    exit;
}

// --- POST: Restore MySQL from Upload ---
if ($action == 'restore_mysql' && $method == 'POST') {
    if ($_SESSION['role'] !== 'admin')
        die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

    // Handle file upload OR existing backup name
    $sqlContent = '';

    if (isset($_FILES['backup_file'])) {
        $sqlContent = file_get_contents($_FILES['backup_file']['tmp_name']);
    } elseif (isset($_POST['backup_name'])) {
        $filepath = __DIR__ . '/backups/' . basename($_POST['backup_name']);
        if (!file_exists($filepath))
            die(json_encode(["status" => "error", "msg" => "File tidak ditemukan"]));
        $sqlContent = file_get_contents($filepath);
    } else {
        die(json_encode(["status" => "error", "msg" => "Tidak ada file backup"]));
    }

    if (empty($sqlContent))
        die(json_encode(["status" => "error", "msg" => "File backup kosong"]));

    // Execute SQL statements
    $conn->multi_query($sqlContent);
    do {
        if ($result = $conn->store_result())
            $result->free();
    } while ($conn->more_results() && $conn->next_result());

    if ($conn->error) {
        echo json_encode(["status" => "error", "msg" => "Error restore: " . $conn->error]);
    } else {
        echo json_encode(["status" => "success", "msg" => "Database berhasil di-restore!"]);
    }
    exit;
}

// --- POST: Delete Backup ---
if ($action == 'delete_backup' && $method == 'POST') {
    if ($_SESSION['role'] !== 'admin')
        die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

    $input = json_decode(file_get_contents('php://input'), true);
    $filepath = __DIR__ . '/backups/' . basename($input['filename']);

    if (file_exists($filepath) && unlink($filepath)) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "msg" => "Gagal menghapus file"]);
    }
    exit;
}

// --- GET: Download Backup ---
if ($action == 'download_backup') {
    if ($_SESSION['role'] !== 'admin')
        die("Unauthorized");

    $filename = basename($_GET['file'] ?? '');
    $filepath = __DIR__ . '/backups/' . $filename;

    if (file_exists($filepath)) {
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
    } else {
        http_response_code(404);
        echo "File not found";
    }
    exit;
}

// --- POST: Clear Old Data ---
if ($action == 'clear_old_data' && $method == 'POST') {
    if ($_SESSION['role'] !== 'admin')
        die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

    $input = json_decode(file_get_contents('php://input'), true);
    $months = intval($input['months'] ?? 12);
    $cutoff = date('Y-m-d', strtotime("-$months months"));

    $conn->begin_transaction();
    try {
        // Delete old request_items linked to old requests
        $conn->query("DELETE ri FROM request_items ri JOIN requests r ON ri.request_id = r.id WHERE r.request_date < '$cutoff' AND r.status != 'pending'");
        $delReqItems = $conn->affected_rows;

        // Delete old requests
        $conn->query("DELETE FROM requests WHERE request_date < '$cutoff' AND status != 'pending'");
        $delReqs = $conn->affected_rows;

        // Delete old transactions
        $conn->query("DELETE FROM transactions WHERE date < '$cutoff'");
        $delTrans = $conn->affected_rows;

        $conn->commit();
        echo json_encode([
            "status" => "success",
            "deleted" => [
                "transactions" => $delTrans,
                "requests" => $delReqs,
                "request_items" => $delReqItems,
            ],
            "cutoff_date" => $cutoff
        ]);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(["status" => "error", "msg" => $e->getMessage()]);
    }
    exit;
}

// --- POST: Check, repair, and optimize application tables ---
if ($action == 'optimize_database' && $method == 'POST') {
    if ($_SESSION['role'] !== 'admin')
        die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

    $tables = ['categories', 'users', 'procurements', 'transactions', 'requests', 'request_items'];
    $steps = ['CHECK', 'REPAIR', 'OPTIMIZE'];
    $results = [];

    foreach ($tables as $table) {
        $tableResults = [];
        foreach ($steps as $step) {
            $query = "$step TABLE `$table`";
            $result = $conn->query($query);
            if (!$result) {
                $tableResults[strtolower($step)] = [
                    'status' => 'error',
                    'message' => $conn->error
                ];
                continue;
            }

            $messages = [];
            while ($row = $result->fetch_assoc()) {
                $type = $row['Msg_type'] ?? 'status';
                $text = $row['Msg_text'] ?? '';
                $messages[] = trim("$type: $text");
            }
            $result->free();

            $joined = implode(' | ', array_filter($messages));
            $tableResults[strtolower($step)] = [
                'status' => stripos($joined, 'error') !== false ? 'warning' : 'success',
                'message' => $joined ?: 'OK'
            ];
        }
        $results[$table] = $tableResults;
    }

    echo json_encode([
        "status" => "success",
        "date" => date('Y-m-d H:i:s'),
        "results" => $results
    ]);
    exit;
}

// --- Supabase Config (File-based) ---
if ($action == 'get_supabase_config') {
    if ($_SESSION['role'] !== 'admin')
        die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

    $configFile = __DIR__ . '/supabase_config.json';
    if (file_exists($configFile)) {
        $config = json_decode(file_get_contents($configFile), true);
        // Mask the key for display
        $config['key_masked'] = $config['key'] ? substr($config['key'], 0, 12) . '...' . substr($config['key'], -6) : '';
        echo json_encode(["status" => "success", "config" => $config]);
    } else {
        echo json_encode(["status" => "success", "config" => ["url" => "", "key" => "", "key_masked" => ""]]);
    }
    exit;
}

if ($action == 'save_supabase_config' && $method == 'POST') {
    if ($_SESSION['role'] !== 'admin')
        die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

    $input = json_decode(file_get_contents('php://input'), true);
    $config = [
        "url" => rtrim($input['url'] ?? '', '/'),
        "key" => $input['key'] ?? '',
    ];

    $configFile = __DIR__ . '/supabase_config.json';
    if (file_put_contents($configFile, json_encode($config, JSON_PRETTY_PRINT))) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "msg" => "Gagal menyimpan konfigurasi"]);
    }
    exit;
}

// --- GET: Generate Supabase Setup SQL ---
if ($action == 'get_supabase_setup_sql') {
    if ($_SESSION['role'] !== 'admin')
        die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

    $sql = <<<'SQL'
-- ============================================
-- SUPABASE TABLE SETUP for Barangwind
-- Jalankan di Supabase SQL Editor
-- ============================================

-- Drop existing tables (urutan balik karena FK)
DROP TABLE IF EXISTS request_items CASCADE;
DROP TABLE IF EXISTS requests CASCADE;
DROP TABLE IF EXISTS transactions CASCADE;
DROP TABLE IF EXISTS procurements CASCADE;
DROP TABLE IF EXISTS users CASCADE;
DROP TABLE IF EXISTS categories CASCADE;

-- 1. Categories
CREATE TABLE categories (
    id SERIAL PRIMARY KEY,
    code VARCHAR(50) DEFAULT '',
    name VARCHAR(255) NOT NULL
);

-- 2. Users
CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Procurements (Barang Masuk)
CREATE TABLE procurements (
    id SERIAL PRIMARY KEY,
    date DATE NOT NULL,
    category_id INTEGER,
    item_name VARCHAR(255) NOT NULL,
    qty NUMERIC(15,2) DEFAULT 0,
    unit VARCHAR(50) DEFAULT '',
    price NUMERIC(15,2) DEFAULT 0,
    note TEXT DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Transactions (Barang Keluar)
CREATE TABLE transactions (
    id SERIAL PRIMARY KEY,
    procurement_id INTEGER,
    date DATE NOT NULL,
    qty NUMERIC(15,2) DEFAULT 0,
    note TEXT DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. Requests
CREATE TABLE requests (
    id SERIAL PRIMARY KEY,
    user_name VARCHAR(255) NOT NULL,
    request_date DATE NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    admin_note TEXT DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 6. Request Items
CREATE TABLE request_items (
    id SERIAL PRIMARY KEY,
    request_id INTEGER,
    procurement_id INTEGER,
    qty_req NUMERIC(15,2) DEFAULT 0,
    qty_approved NUMERIC(15,2) DEFAULT 0,
    status VARCHAR(20) DEFAULT 'pending',
    note TEXT DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Enable RLS + allow all via service_role key
ALTER TABLE categories ENABLE ROW LEVEL SECURITY;
ALTER TABLE users ENABLE ROW LEVEL SECURITY;
ALTER TABLE procurements ENABLE ROW LEVEL SECURITY;
ALTER TABLE transactions ENABLE ROW LEVEL SECURITY;
ALTER TABLE requests ENABLE ROW LEVEL SECURITY;
ALTER TABLE request_items ENABLE ROW LEVEL SECURITY;

CREATE POLICY "Allow all" ON categories FOR ALL USING (true) WITH CHECK (true);
CREATE POLICY "Allow all" ON users FOR ALL USING (true) WITH CHECK (true);
CREATE POLICY "Allow all" ON procurements FOR ALL USING (true) WITH CHECK (true);
CREATE POLICY "Allow all" ON transactions FOR ALL USING (true) WITH CHECK (true);
CREATE POLICY "Allow all" ON requests FOR ALL USING (true) WITH CHECK (true);
CREATE POLICY "Allow all" ON request_items FOR ALL USING (true) WITH CHECK (true);
SQL;

    echo json_encode(["status" => "success", "sql" => $sql]);
    exit;
}

// --- POST: Sync MySQL â†’ Supabase ---
if ($action == 'sync_to_supabase' && $method == 'POST') {
    if ($_SESSION['role'] !== 'admin')
        die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

    $configFile = __DIR__ . '/supabase_config.json';
    if (!file_exists($configFile))
        die(json_encode(["status" => "error", "msg" => "Konfigurasi Supabase belum diatur"]));

    $config = json_decode(file_get_contents($configFile), true);
    if (empty($config['url']) || empty($config['key']))
        die(json_encode(["status" => "error", "msg" => "URL atau API Key Supabase kosong"]));

    $supaUrl = $config['url'];
    $supaKey = $config['key'];
    $tables = ['categories', 'users', 'procurements', 'transactions', 'requests', 'request_items'];
    $results = [];
    $errorCount = 0;

    foreach ($tables as $table) {
        $rows = $conn->query("SELECT * FROM `$table`")->fetch_all(MYSQLI_ASSOC);

        // Sanitize data for PostgreSQL compatibility
        foreach ($rows as &$row) {
            foreach ($row as $col => &$val) {
                if ($val === null)
                    continue;
                // Fix MySQL zero dates (0000-00-00) â†’ valid timestamp
                if (preg_match('/^0000-00-00/', $val)) {
                    $val = ($col === 'created_at') ? '2020-01-01 00:00:00' : null;
                }
            }
            unset($val);
        }
        unset($row);

        // Delete existing data - use broader filter
        $ch = curl_init("$supaUrl/rest/v1/$table?id=not.is.null");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'DELETE',
            CURLOPT_HTTPHEADER => [
                "apikey: $supaKey",
                "Authorization: Bearer $supaKey",
                "Content-Type: application/json",
                "Prefer: return=minimal"
            ]
        ]);
        $delResp = curl_exec($ch);
        $delCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        // Check delete errors (but 404 means table might not exist)
        if ($curlErr) {
            $results[$table] = ["status" => "error", "msg" => "CURL Error: $curlErr"];
            $errorCount++;
            continue;
        }
        if ($delCode >= 400) {
            $errBody = json_decode($delResp, true);
            $errMsg = $errBody['message'] ?? $errBody['error'] ?? "HTTP $delCode";
            $results[$table] = ["status" => "error", "msg" => "Delete gagal: $errMsg (HTTP $delCode)"];
            $errorCount++;
            continue;
        }

        // Insert data (skip if empty)
        if (count($rows) === 0) {
            $results[$table] = ["status" => "success", "count" => 0];
            continue;
        }

        // Insert in batches of 500
        $batches = array_chunk($rows, 500);
        $insertedCount = 0;
        $insertError = false;

        foreach ($batches as $batch) {
            $ch = curl_init("$supaUrl/rest/v1/$table");
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($batch),
                CURLOPT_HTTPHEADER => [
                    "apikey: $supaKey",
                    "Authorization: Bearer $supaKey",
                    "Content-Type: application/json",
                    "Prefer: return=minimal"
                ]
            ]);
            $resp = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErr = curl_error($ch);
            curl_close($ch);

            if ($curlErr) {
                $results[$table] = ["status" => "error", "msg" => "CURL Error: $curlErr"];
                $errorCount++;
                $insertError = true;
                break;
            }

            if ($httpCode >= 200 && $httpCode < 300) {
                $insertedCount += count($batch);
            } else {
                $errBody = json_decode($resp, true);
                $errMsg = $errBody['message'] ?? $errBody['error'] ?? $resp;
                if (strlen($errMsg) > 200)
                    $errMsg = substr($errMsg, 0, 200) . '...';
                $results[$table] = ["status" => "error", "msg" => "Insert gagal: $errMsg (HTTP $httpCode)"];
                $errorCount++;
                $insertError = true;
                break;
            }
        }

        if (!$insertError) {
            $results[$table] = ["status" => "success", "count" => $insertedCount];
        }
    }

    // Save sync log
    $logFile = __DIR__ . '/backups/sync_log.json';
    if (!is_dir(__DIR__ . '/backups'))
        mkdir(__DIR__ . '/backups', 0777, true);
    $logs = file_exists($logFile) ? json_decode(file_get_contents($logFile), true) : [];
    $logs[] = ["date" => date('Y-m-d H:i:s'), "direction" => "push", "results" => $results];
    if (count($logs) > 50)
        $logs = array_slice($logs, -50);
    file_put_contents($logFile, json_encode($logs, JSON_PRETTY_PRINT));

    // Determine overall status
    $overallStatus = ($errorCount === 0) ? "success" : (($errorCount === count($tables)) ? "error" : "partial");
    echo json_encode(["status" => $overallStatus, "results" => $results, "errors" => $errorCount]);
    exit;
}

// --- POST: Restore Supabase â†’ MySQL ---
if ($action == 'restore_from_supabase' && $method == 'POST') {
    if ($_SESSION['role'] !== 'admin')
        die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

    $configFile = __DIR__ . '/supabase_config.json';
    if (!file_exists($configFile))
        die(json_encode(["status" => "error", "msg" => "Konfigurasi Supabase belum diatur"]));

    $config = json_decode(file_get_contents($configFile), true);
    if (empty($config['url']) || empty($config['key']))
        die(json_encode(["status" => "error", "msg" => "URL atau API Key Supabase kosong"]));

    $supaUrl = $config['url'];
    $supaKey = $config['key'];
    // Restore order matters for FK constraints
    $tables = ['categories', 'users', 'procurements', 'transactions', 'requests', 'request_items'];
    $results = [];

    $conn->query("SET FOREIGN_KEY_CHECKS=0");
    $conn->begin_transaction();

    try {
        foreach ($tables as $table) {
            // Fetch all from Supabase
            $ch = curl_init("$supaUrl/rest/v1/$table?select=*");
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => [
                    "apikey: $supaKey",
                    "Authorization: Bearer $supaKey",
                    "Content-Type: application/json"
                ]
            ]);
            $resp = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode < 200 || $httpCode >= 300) {
                throw new Exception("Gagal ambil tabel $table dari Supabase (HTTP $httpCode)");
            }

            $rows = json_decode($resp, true);
            if (!is_array($rows))
                throw new Exception("Format data $table tidak valid");

            // Truncate MySQL table
            $conn->query("TRUNCATE TABLE `$table`");

            // Insert rows
            if (count($rows) > 0) {
                $cols = array_keys($rows[0]);
                $colStr = '`' . implode('`,`', $cols) . '`';

                foreach ($rows as $row) {
                    $vals = array_map(function ($v) use ($conn) {
                        return $v === null ? 'NULL' : "'" . $conn->real_escape_string($v) . "'";
                    }, array_values($row));
                    $conn->query("INSERT INTO `$table` ($colStr) VALUES (" . implode(',', $vals) . ")");
                }
            }

            $results[$table] = ["status" => "success", "count" => count($rows)];
        }

        $conn->commit();
        $conn->query("SET FOREIGN_KEY_CHECKS=1");

        // Save sync log
        $logFile = __DIR__ . '/backups/sync_log.json';
        $logs = file_exists($logFile) ? json_decode(file_get_contents($logFile), true) : [];
        $logs[] = ["date" => date('Y-m-d H:i:s'), "direction" => "pull", "results" => $results];
        if (count($logs) > 50)
            $logs = array_slice($logs, -50);
        file_put_contents($logFile, json_encode($logs, JSON_PRETTY_PRINT));

        echo json_encode(["status" => "success", "results" => $results]);
    } catch (Exception $e) {
        $conn->rollback();
        $conn->query("SET FOREIGN_KEY_CHECKS=1");
        echo json_encode(["status" => "error", "msg" => $e->getMessage()]);
    }
    exit;
}

// --- GET: Supabase Table Counts (for comparison) ---
if ($action == 'get_supabase_counts') {
    if ($_SESSION['role'] !== 'admin')
        die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

    $configFile = __DIR__ . '/supabase_config.json';
    if (!file_exists($configFile))
        die(json_encode(["status" => "error", "msg" => "not_configured"]));

    $config = json_decode(file_get_contents($configFile), true);
    if (empty($config['url']) || empty($config['key']))
        die(json_encode(["status" => "error", "msg" => "not_configured"]));

    $supaUrl = $config['url'];
    $supaKey = $config['key'];
    $tables = ['categories', 'users', 'procurements', 'transactions', 'requests', 'request_items'];
    $counts = [];

    foreach ($tables as $table) {
        // Use GET with select=id and count via array length
        $ch = curl_init("$supaUrl/rest/v1/$table?select=id");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "apikey: $supaKey",
                "Authorization: Bearer $supaKey",
                "Content-Type: application/json"
            ]
        ]);
        $resp = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode >= 200 && $httpCode < 300) {
            $data = json_decode($resp, true);
            $counts[$table] = is_array($data) ? count($data) : 0;
        } else {
            $counts[$table] = -1;
        }
    }

    echo json_encode(["status" => "success", "counts" => $counts]);
    exit;
}

// --- GET: Sync Log ---
if ($action == 'get_sync_log') {
    if ($_SESSION['role'] !== 'admin')
        die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

    $logFile = __DIR__ . '/backups/sync_log.json';
    $logs = file_exists($logFile) ? json_decode(file_get_contents($logFile), true) : [];
    echo json_encode(array_reverse($logs));
    exit;
}

// --- GET: Database Health Check ---
if ($action == 'get_db_health') {
    if ($_SESSION['role'] !== 'admin')
        die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

    $issues = [];

    // 1. Orphan transactions (procurement_id not in procurements)
    $r = $conn->query("SELECT COUNT(*) as cnt FROM transactions t LEFT JOIN procurements p ON t.procurement_id = p.id WHERE p.id IS NULL");
    $cnt = intval($r->fetch_assoc()['cnt']);
    $issues[] = ['check' => 'Orphan Transactions', 'desc' => 'Transaksi dengan procurement_id tidak valid', 'count' => $cnt, 'status' => $cnt > 0 ? 'warning' : 'ok'];

    // 2. Orphan request_items (request_id not in requests)
    $r = $conn->query("SELECT COUNT(*) as cnt FROM request_items ri LEFT JOIN requests rq ON ri.request_id = rq.id WHERE rq.id IS NULL");
    $cnt = intval($r->fetch_assoc()['cnt']);
    $issues[] = ['check' => 'Orphan Request Items (request)', 'desc' => 'Item request dengan request_id tidak valid', 'count' => $cnt, 'status' => $cnt > 0 ? 'warning' : 'ok'];

    // 3. Orphan request_items (procurement_id not in procurements)
    $r = $conn->query("SELECT COUNT(*) as cnt FROM request_items ri LEFT JOIN procurements p ON ri.procurement_id = p.id WHERE p.id IS NULL");
    $cnt = intval($r->fetch_assoc()['cnt']);
    $issues[] = ['check' => 'Orphan Request Items (procurement)', 'desc' => 'Item request dengan procurement_id tidak valid', 'count' => $cnt, 'status' => $cnt > 0 ? 'warning' : 'ok'];

    // 4. Procurements with invalid category
    $r = $conn->query("SELECT COUNT(*) as cnt FROM procurements p LEFT JOIN categories c ON p.category_id = c.id WHERE c.id IS NULL");
    $cnt = intval($r->fetch_assoc()['cnt']);
    $issues[] = ['check' => 'Invalid Category Reference', 'desc' => 'Barang masuk dengan kategori tidak valid', 'count' => $cnt, 'status' => $cnt > 0 ? 'warning' : 'ok'];

    // 5. Negative stock check
    $r = $conn->query("SELECT COUNT(*) as cnt FROM (SELECT p.id, p.item_name, p.qty as stok_masuk, COALESCE(SUM(t.qty),0) as stok_keluar FROM procurements p LEFT JOIN transactions t ON t.procurement_id = p.id GROUP BY p.id HAVING stok_keluar > stok_masuk) sub");
    $cnt = intval($r->fetch_assoc()['cnt']);
    $issues[] = ['check' => 'Stok Negatif', 'desc' => 'Barang dengan stok keluar melebihi stok masuk', 'count' => $cnt, 'status' => $cnt > 0 ? 'danger' : 'ok'];

    // 6. Duplicate usernames
    $r = $conn->query("SELECT COUNT(*) as cnt FROM (SELECT username, COUNT(*) as c FROM users GROUP BY username HAVING c > 1) sub");
    $cnt = intval($r->fetch_assoc()['cnt']);
    $issues[] = ['check' => 'Duplicate Users', 'desc' => 'Username yang terduplikasi', 'count' => $cnt, 'status' => $cnt > 0 ? 'danger' : 'ok'];

    // 7. Table fragmentation
    $fragmented = [];
    $r = $conn->query("SELECT TABLE_NAME, DATA_FREE FROM information_schema.tables WHERE TABLE_SCHEMA = '$db' AND DATA_FREE > 0");
    while ($row = $r->fetch_assoc())
        $fragmented[] = $row['TABLE_NAME'];
    $issues[] = ['check' => 'Table Fragmentation', 'desc' => 'Tabel yang perlu OPTIMIZE: ' . (empty($fragmented) ? 'Tidak ada' : implode(', ', $fragmented)), 'count' => count($fragmented), 'status' => count($fragmented) > 0 ? 'info' : 'ok'];

    $okCount = count(array_filter($issues, fn($i) => $i['status'] === 'ok'));
    echo json_encode(['status' => 'success', 'issues' => $issues, 'score' => round($okCount / count($issues) * 100)]);
    exit;
}

// --- Announcement (File-based) ---
if ($action == 'get_announcement') {
    $file = __DIR__ . '/announcement.json';
    if (file_exists($file)) {
        echo file_get_contents($file);
    } else {
        echo json_encode(['active' => false, 'message' => '', 'type' => 'info']);
    }
    exit;
}

if ($action == 'save_announcement' && $method == 'POST') {
    if ($_SESSION['role'] !== 'admin')
        die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

    $input = json_decode(file_get_contents('php://input'), true);
    $data = [
        'active' => !empty($input['active']),
        'message' => trim($input['message'] ?? ''),
        'type' => in_array($input['type'] ?? '', ['info', 'warning', 'maintenance']) ? $input['type'] : 'info',
        'updated_at' => date('Y-m-d H:i:s'),
        'updated_by' => $_SESSION['fullname'] ?? $_SESSION['username'] ?? 'admin',
    ];

    if (file_put_contents(__DIR__ . '/announcement.json', json_encode($data, JSON_PRETTY_PRINT))) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Gagal menyimpan']);
    }
    exit;
}

// --- Backup Scheduler (File-based) ---
if ($action == 'get_backup_schedule') {
    if ($_SESSION['role'] !== 'admin')
        die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

    $file = __DIR__ . '/backup_scheduler.json';
    if (file_exists($file)) {
        echo file_get_contents($file);
    } else {
        echo json_encode(['enabled' => false, 'frequency' => 'daily', 'time' => '02:00', 'retention' => 5]);
    }
    exit;
}

if ($action == 'save_backup_schedule' && $method == 'POST') {
    if ($_SESSION['role'] !== 'admin')
        die(json_encode(["status" => "error", "msg" => "Unauthorized"]));

    $input = json_decode(file_get_contents('php://input'), true);
    $data = [
        'enabled' => !empty($input['enabled']),
        'frequency' => in_array($input['frequency'] ?? '', ['daily', 'weekly', 'monthly']) ? $input['frequency'] : 'daily',
        'time' => $input['time'] ?? '02:00',
        'retention' => max(1, min(50, intval($input['retention'] ?? 5))),
        'updated_at' => date('Y-m-d H:i:s'),
    ];

    if (file_put_contents(__DIR__ . '/backup_scheduler.json', json_encode($data, JSON_PRETTY_PRINT))) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Gagal menyimpan']);
    }
    exit;
}

$conn->close();
?>
