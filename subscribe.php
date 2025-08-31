<?php
// subscribe.php
include 'dbconn.php'; // your DB connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['email'])) {
        $email = mysqli_real_escape_string($mysqli, $_POST['email']);

        // Insert into newsletter table
        $sql = "INSERT INTO newsletter (email) VALUES (?)";
        $stmt = $mysqli->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("s", $email);
            if ($stmt->execute()) {
                // ✅ Redirect back to the page user came from
                header("Location: " . $_SERVER['HTTP_REFERER'] . "?subscribed=1");
                exit();
            } else {
                header("Location: " . $_SERVER['HTTP_REFERER'] . "?subscribed=0");
                exit();
            }
        } else {
            header("Location: " . $_SERVER['HTTP_REFERER'] . "?subscribed=0");
            exit();
        }
    } else {
        header("Location: " . $_SERVER['HTTP_REFERER'] . "?subscribed=0");
        exit();
    }
}
?>
