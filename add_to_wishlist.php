<?php
session_start();
include 'dbconn.php';

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$user_id = $is_logged_in ? $_SESSION['user_id'] : null;

// Get product id from URL
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;

if ($product_id > 0) {
    if ($is_logged_in) {
        // ✅ Save in DB for logged-in users
        $check = mysqli_query($mysqli, 
            "SELECT * FROM wishlist WHERE user_id='$user_id' AND product_id='$product_id'"
        );

        if (mysqli_num_rows($check) == 0) {
            mysqli_query($mysqli, 
                "INSERT INTO wishlist (user_id, product_id) VALUES ('$user_id', '$product_id')"
            );
        }
    } else {
        // ✅ Save in SESSION for guest users
        if (!isset($_SESSION['wishlist'])) {
            $_SESSION['wishlist'] = [];
        }

        if (!in_array($product_id, $_SESSION['wishlist'])) {
            $_SESSION['wishlist'][] = $product_id;
        }
    }
}

// redirect to wishlist page
header("Location: wishlist.php");
exit;
?>
