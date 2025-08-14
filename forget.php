<?php
$conn = pg_connect("host=192.168.16.1 port=5432 dbname=tyb17 user=tyb17");

if (!$conn) {
    echo "Connection error";
} else {
    echo "Connection done";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'];
    $email = $_POST['email'];
    $new_password = $_POST['new_password'];

    // Verify user credentials
    $q1 = "SELECT * FROM register WHERE u_name = '$user_id' AND u_email = '$email'";
    $result = pg_query($conn, $q1);

    if ($result && pg_num_rows($result) > 0) {
        // Verification successful, update password
        if (preg_match('/^\d{4,10}$/', $new_password)) {
            $q2 = "UPDATE register SET u_pass = $new_password WHERE u_name = '$user_id'";
            $update_result = pg_query($conn, $q2);

            if ($update_result) {
                echo "Password updated successfully! Redirecting to homepage...";
                // You can add a redirect header here
                header("Location: login.html");
                exit();
            } else {
                echo "Error updating password. Please try again.";
            }
        } else {
            echo "New password must be an integer with a length between 4 and 10 digits.";
        }
    } else {
        echo "Invalid user information. Please check your credentials.";
    }
}

pg_close($conn);
?>
