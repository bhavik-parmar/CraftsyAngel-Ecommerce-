<?php
include 'dbconn.php';
session_start();

$is_logged_in = isset($_SESSION['user_id']);
$user_id = $is_logged_in ? $_SESSION['user_id'] : null;

$product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;

if ($product_id > 0) {
    if ($is_logged_in) {
        // ✅ Remove from database for logged-in users
        mysqli_query($mysqli, "DELETE FROM wishlist WHERE user_id='$user_id' AND product_id='$product_id'");
    } else {
        // ✅ Remove from session for guests
        if (isset($_SESSION['wishlist']) && is_array($_SESSION['wishlist'])) {
            $_SESSION['wishlist'] = array_values(array_filter(
                $_SESSION['wishlist'],
                function($pid) use ($product_id) {
                    return (int)$pid !== $product_id;
                }
            ));
        }
    }
}

// Redirect back to wishlist
header("Location: wishlist.php");
exit;
?>
