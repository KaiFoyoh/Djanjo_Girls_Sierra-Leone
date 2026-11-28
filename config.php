<?php
// SQLite database is created automatically inside data/ on first run.
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$folder = __DIR__ . '/data';
if (!is_dir($folder)) { mkdir($folder, 0700, true); }
try {
    $db = new PDO('sqlite:' . $folder . '/users.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec('CREATE TABLE IF NOT EXISTS users (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL, email TEXT NOT NULL UNIQUE, password TEXT NOT NULL, created_at TEXT DEFAULT CURRENT_TIMESTAMP)');
    $db->exec('PRAGMA foreign_keys = ON');
    $columns = array_column($db->query('PRAGMA table_info(users)')->fetchAll(PDO::FETCH_ASSOC), 'name');
    $db->beginTransaction();
    foreach (['role'=>"TEXT NOT NULL DEFAULT 'member' CHECK(role IN ('member','admin'))", 'bio'=>"TEXT NOT NULL DEFAULT ''", 'interests'=>"TEXT NOT NULL DEFAULT ''", 'profile_picture'=>'TEXT', 'is_mentor'=>'INTEGER NOT NULL DEFAULT 0'] as $column => $definition) {
        if (!in_array($column, $columns, true)) $db->exec("ALTER TABLE users ADD COLUMN $column $definition");
    }
    $db->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $db->commit();
} catch (PDOException $e) { http_response_code(500); exit('Database connection failed. Ensure PDO SQLite is enabled.'); }
function e(string $text): string { return htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_valid(): bool { return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string)$_POST['csrf']); }
function logged_in(): bool { return isset($_SESSION['user_id']); }
function require_login(): void { if (!logged_in()) { header('Location: login.php'); exit; } }
function is_admin(): bool { global $db; if(!logged_in())return false; $s=$db->prepare('SELECT role FROM users WHERE id=?');$s->execute([(int)$_SESSION['user_id']]);return $s->fetchColumn()==='admin'; }
