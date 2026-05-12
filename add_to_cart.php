<?php
session_start();

include 'includes/db.php';

/* =========================
   INIT CART
========================= */
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* =========================
   ADD TO CART (AJAX - POST)
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {

    $id = intval($_POST['id']);

    if ($id > 0) {
        $_SESSION['cart'][] = $id;
    }

    echo count($_SESSION['cart']);
    exit();
}

/* =========================
   ADD TO CART (GET - BUY NOW SUPPORT)
========================= */
if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    if ($id > 0) {
        $_SESSION['cart'][] = $id;
    }

    header("Location: cart.php");
    exit();
}
?>