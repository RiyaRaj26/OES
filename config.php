<?php
session_start();

$host = 'localhost';
$dbname = 'online_examination_system';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

function redirect($url)
{
    header("Location: $url");
    exit();
}

function check_auth($role = null)
{
    if (!isset($_SESSION['user_id'])) {
        redirect('index.php');
    }

    if ($role && $_SESSION['role'] !== $role) {
        if ($_SESSION['role'] === 'admin')
            redirect('admin_dashboard.php');
        if ($_SESSION['role'] === 'teacher')
            redirect('teacher_dashboard.php');
        if ($_SESSION['role'] === 'student')
            redirect('student_dashboard.php');
    }
}
?>