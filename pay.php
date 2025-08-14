<?php
$conn = pg_connect("host=192.168.16.1 port=5432 dbname=tyb17 user=tyb17");

if (!$conn) {
    echo "Connection error";
} else {
    echo "Connection done";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $card_number = $_POST['card-number'];
    $cvv = $_POST['card-cvc'];
    $exp_date = $_POST['card-expiry'];

    $q = "INSERT INTO cardinfo (card_number, cvvno, exp_date) VALUES ('$card_number', '$cvv', '$exp_date')";
    $result = pg_query($conn, $q);

    if ($result) {
        header("Location: thankyou.html");
        exit();
    } else {
        header("Location: payment form.html");
        exit();
    }
}

pg_close($conn);
?>
