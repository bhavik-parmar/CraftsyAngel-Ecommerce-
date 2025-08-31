<?php
session_start();

include 'dbconn.php'; // DB connection
$user_id = isset($_SESSION['user_id']);

// Clear the cart for the user
$query = "DELETE FROM cart WHERE user_id = ?";
$stmt = $mysqli->prepare($query);
$stmt->bind_param("i", $user_id);
if ($stmt->execute()) {
    // Redirect to my_cart.php after clearing
    header("Location: my_cart.php?message=Cart cleared successfully");
    exit();
} else {
    // Handle error
    header("Location: my_cart.php?error=Failed to clear cart");
    exit();
}

?>
