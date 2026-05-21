<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['basket'])) {
$_SESSION['basket'] = [];
}
if (!isset($_SESSION['discount'])) {
$_SESSION['discount'] = ['code' => '', 'value' => 0];
}

$page = isset($_GET['page']) ? $_GET['page'] : 'main';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

if (isset($_POST['action']) && $_POST['action'] === 'newsletter') {
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
if ($email) {
$stmt = $pdo->prepare("INSERT IGNORE INTO newsletter (email) VALUES (?)");
$stmt->execute([$email]);
}
header("Location: index.php?page=" . $page);
exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'contact') {
$name = htmlspecialchars($_POST['name']);
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$subject = htmlspecialchars($_POST['subject']);
$message = htmlspecialchars($_POST['message']);

if ($name && $email && $subject && $message) {
$stmt = $pdo->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
$stmt->execute([$name, $email, $subject, $message]);
$_SESSION['msg'] = "Wiadomość została zapisana w bazie danych!";
}
header("Location: index.php?page=contact");
exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'apply_code') {
$code = strtoupper(trim($_POST['code']));
if ($code === 'GAME10' || $code === 'PC2026') {
$_SESSION['discount'] = ['code' => $code, 'value' => 100.00]; 
}
header("Location: index.php?page=basket");
exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'remove_code') {
$_SESSION['discount'] = ['code' => '', 'value' => 0];
header("Location: index.php?page=basket");
exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'checkout') {
if (!empty($_SESSION['basket'])) {
$total = 0;
foreach ($_SESSION['basket'] as $id => $qty) {
    $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $p = $stmt->fetch();
    $total += $p['price'] * $qty;
}

$discount = $_SESSION['discount']['value'];
$final_total = max(0, $total - $discount);

$stmt = $pdo->prepare("INSERT INTO orders (total_price, discount_code, discount_amount) VALUES (?, ?, ?)");
$stmt->execute([$final_total, $_SESSION['discount']['code'], $discount]);
$order_id = $pdo->lastInsertId();

foreach ($_SESSION['basket'] as $id => $qty) {
    $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $p = $stmt->fetch();

    $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    $stmt->execute([$order_id, $id, $qty, $p['price']]);
}

$_SESSION['basket'] = [];
$_SESSION['discount'] = ['code' => '', 'value' => 0];
$_SESSION['msg'] = "Zamówienie zapisane w bazie! Numer zamówienia: #" . $order_id;
}
header("Location: index.php?page=basket");
exit;
}
}

if (isset($_GET['basket_action'])) {
$id = (int)$_GET['id'];
if ($_GET['basket_action'] === 'add') {
$_SESSION['basket'][$id] = isset($_SESSION['basket'][$id]) ? $_SESSION['basket'][$id] + 1 : 1;
}
if ($_GET['basket_action'] === 'remove') {
unset($_SESSION['basket'][$id]);
}
if ($_GET['basket_action'] === 'update') {
$qty = (int)$_GET['qty'];
if ($qty > 0) { $_SESSION['basket'][$id] = $qty; } else { unset($_SESSION['basket'][$id]); }
}
if ($_GET['basket_action'] === 'clear') {
$_SESSION['basket'] = [];
}
header("Location: index.php?page=" . $page);
exit;
}

include 'views/header.php';
switch ($page) {
case 'products': include 'views/products.php'; break;
case 'basket': include 'views/basket.php'; break;
case 'contact': include 'views/contact.php'; break;
case 'main': default: include 'views/main.php'; break;
}
include 'views/footer.php';
?>