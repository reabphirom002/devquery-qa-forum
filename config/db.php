<?php
// ចាប់ផ្ដើម Session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// កំណត់ Base URL ដោយស្វ័យប្រវត្តិ
$project_folder = str_replace($_SERVER['DOCUMENT_ROOT'], '', str_replace('\\', '/', dirname(__DIR__)));
define('BASE_URL', $project_folder);

// ការកំណត់សម្រាប់ភ្ជាប់ទៅមូលដ្ឋានទិន្នន័យ
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'qa_forum_db');

// ភ្ជាប់ទៅ MySQL
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// ពិនិត្យការភ្ជាប់
if ($conn->connect_error) {
    die("ការភ្ជាប់បានបរាជ័យ: " . $conn->connect_error);
}

// កំណត់ Character Set
$conn->set_charset("utf8mb4");

// ការកំណត់សម្រាប់ប្តូរភាសា
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'km'])) {
    $_SESSION['lang'] = $_GET['lang'];
} elseif (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en'; // កំណត់ភាសាអង់គ្លេសជាលំនាំដើម
}

// ផ្ទុកឯកសារភាសា
@require_once __DIR__ . '/../lang/' . $_SESSION['lang'] . '.php';
