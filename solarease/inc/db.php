<?php
// inc/db.php — PDO connection, session, helpers

session_start();

const BASE = '/solarease';
const MIN_PER_TOKEN = 10;
const SERVICES = [
    'Subsidy Consultation',
    'Site Survey',
    'Equipment Counter'
];

$config = require __DIR__ . '/config.local.php';

try {
    $pdo = new PDO(
        "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']};charset=utf8mb4",
        $config['username'],
        $config['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $x) {
    http_response_code(500);
    exit('Database unavailable');
}

function me() {
    return $_SESSION['u'] ?? null;
}

function json($d, $c = 200) {
    http_response_code($c);
    header('Content-Type: application/json');
    echo json_encode($d);
    exit;
}

function need($role = null) {
    $u = me();

    if (!$u || ($role && $u['role'] !== $role)) {
        if (str_contains($_SERVER['SCRIPT_NAME'], '/api/')) {
            json(['error' => 'Unauthorized'], 401);
        }

        header('Location: ' . BASE . '/login.php');
        exit;
    }

    return $u;
}

function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function csrf() {
    return $_SESSION['c'] ??= bin2hex(random_bytes(16));
}

function chk() {
    if (!hash_equals($_SESSION['c'] ?? '', $_POST['c'] ?? '')) {
        json(['error' => 'Session expired, reload the page'], 403);
    }
}