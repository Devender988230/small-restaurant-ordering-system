<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';
requireLogin();

$action = $_POST['action'] ?? 'create';
$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
$price = (float)($_POST['price'] ?? 0);
$image = trim($_POST['image'] ?? '');
$id = (int)($_POST['id'] ?? 0);

if ($action === 'create') {
    $stmt = $pdo->prepare("INSERT INTO MenuItems (Name, Description, Price, ImagePath) VALUES (?,?,?,?)");
    $stmt->execute([$name, $description, $price, $image]);
} elseif ($action === 'update' && $id > 0) {
    $stmt = $pdo->prepare("UPDATE MenuItems SET Name=?, Description=?, Price=?, ImagePath=? WHERE MenuID=?");
    $stmt->execute([$name, $description, $price, $image, $id]);
} elseif ($action === 'delete' && $id > 0) {
    $stmt = $pdo->prepare("DELETE FROM MenuItems WHERE MenuID=?");
    $stmt->execute([$id]);
}
redirect('/admin/manage_menu.php');
?>
