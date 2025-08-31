<?php
include 'dbconn.php';
session_start();

$is_logged_in = isset($_SESSION['user_id']);
$user_id = $is_logged_in ? $_SESSION['user_id'] : null;

$cart_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($cart_id <= 0) {
    header("Location: my_cart.php?msg=Invalid item");
    exit;
}

if ($is_logged_in) {
    // ✅ Delete from database if belongs to logged in user
    $sql = "DELETE FROM cart WHERE id = ? AND user_id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("ii", $cart_id, $user_id);
    $stmt->execute();
    $stmt->close();

} else {
    // ✅ Delete from SESSION if guest
    if (isset($_SESSION['cart'][$cart_id])) {
        unset($_SESSION['cart'][$cart_id]);
    }
}

// ✅ Redirect back to cart
header("Location: my_cart.php?msg=Item removed");
exit;
?>