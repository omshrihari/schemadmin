<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
require_once('config/db_conn.php');
require_once('core/Admin.php');

if ($_SESSION['admin_ses'] !== 'hvrs@#p9w84r' . session_id()) {
    header("location:login.php");
}

$_admin = new Admin("config/schema.json", $conn);

$page = $_GET['page'] ?? 'dashboard';
$table = $_GET['table'] ?? null;

switch ($page) {
    case 'add':
        $_admin->renderForm($table, 'add');
        break;
    case 'edit':
        $id = $_GET['id'] ?? null;
        $_admin->renderForm($table, 'edit', $id);
        break;
    case 'manage':
        $_admin->renderManage($table);
        break;
    default:
        $_admin->renderDashboard();
        break;
        
}