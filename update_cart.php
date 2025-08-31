<?php
include 'dbconn.php';
session_start();
header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => 'Invalid request.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_id']) && isset($_POST['quantity'])) {
    $user_id = $_SESSION['user_id'] ?? 1;
    $cart_id = intval($_POST['cart_id']);
    $new_quantity = intval($_POST['quantity']);

    // Ensure quantity is not less than 1
    if ($new_quantity < 1) {
        $new_quantity = 1;
    }

    // Update the quantity in the database
    $update_sql = "UPDATE cart SET quantity = $new_quantity WHERE id = $cart_id AND user_id = $user_id";
    if (mysqli_query($mysqli, $update_sql)) {
        // Fetch the updated item's subtotal
        $item_sql = "SELECT p.upc, c.quantity FROM cart c JOIN product p ON c.product_id = p.id WHERE c.id = $cart_id";
        $item_result = mysqli_query($mysqli, $item_sql);
        $item_row = mysqli_fetch_assoc($item_result);
        $item_subtotal = $item_row['upc'] * $item_row['quantity'];

        // Recalculate the grand total for the user's cart
        $grand_total_sql = "SELECT SUM(p.upc * c.quantity) AS grand_total FROM cart c JOIN product p ON c.product_id = p.id WHERE c.user_id = $user_id";
        $grand_total_result = mysqli_query($mysqli, $grand_total_sql);
        $grand_total_row = mysqli_fetch_assoc($grand_total_result);
        $grand_total = $grand_total_row['grand_total'];

        $response['status'] = 'success';
        $response['item_subtotal'] = $item_subtotal;
        $response['grand_total'] = $grand_total;
    } else {
        $response['message'] = "Error updating cart: " . mysqli_error($mysqli);
    }
}

echo json_encode($response);
exit;
?>