<?php
session_start();
require 'dbconn.php'; // Your DB connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['user-name'] ?? '');
    $password = trim($_POST['user-password'] ?? '');

    // Validation
    if (empty($username) || empty($password)) {
        echo "<script>alert('Please enter both username and password.'); window.history.back();</script>";
        exit;
    }

    // MD5 hash of entered password
    $hashedPassword = md5($password);

    // Check credentials
    $stmt = $mysqli->prepare("SELECT id, username FROM users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $hashedPassword);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        // Fetch user data
        $stmt->bind_result($userId, $userName);
        $stmt->fetch();

        // Set session
        $_SESSION['user_id'] = $userId;
        $_SESSION['username'] = $userName;

        /*
        -------------------------------------------------
        🔄 Merge guest wishlist & cart into DB on login
        -------------------------------------------------
        */
        // --- Sync Wishlist ---
        if (isset($_SESSION['wishlist']) && is_array($_SESSION['wishlist'])) {
            foreach ($_SESSION['wishlist'] as $pid) {
                $pid = (int)$pid;
                $check = mysqli_query($mysqli, "SELECT 1 FROM wishlist WHERE user_id='$userId' AND product_id='$pid'");
                if (mysqli_num_rows($check) == 0) {
                    mysqli_query($mysqli, "INSERT INTO wishlist (user_id, product_id) VALUES ('$userId', '$pid')");
                }
            }
            unset($_SESSION['wishlist']); // clear session wishlist
        }

        // --- Sync Cart ---
        if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $item) {
                $pid   = (int)$item['product_id'];
                $qty   = (int)$item['quantity'];
                $color = mysqli_real_escape_string($mysqli, $item['color'] ?? '');

                $check = mysqli_query($mysqli, "SELECT id FROM cart WHERE user_id='$userId' AND product_id='$pid' AND color='$color'");
                if (mysqli_num_rows($check) > 0) {
                    mysqli_query($mysqli, "UPDATE cart SET quantity = quantity + $qty WHERE user_id='$userId' AND product_id='$pid' AND color='$color'");
                } else {
                    mysqli_query($mysqli, "INSERT INTO cart (user_id, product_id, quantity, color) VALUES ('$userId', '$pid', '$qty', '$color')");
                }
            }
            unset($_SESSION['cart']); // clear session cart
        }
        //-------------------------------------------------

        echo "<script>window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Invalid username or password!'); window.history.back();</script>";
    }

    $stmt->close();
    $mysqli->close();
}
?>
