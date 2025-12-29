<?php

include("config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item = $_POST['item'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $total = $price * $quantity;

    $sql = "INSERT INTO orders (item, price, quantity, fullname, phone, email, address, total)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdissssd", $item, $price, $quantity, $fullname, $phone, $email, $address, $total);

    if ($stmt->execute()) {
        echo "<h2 style='color:green;text-align:center;'>✅ Order Confirmed!</h2>";
        echo "<p style='text-align:center;'>Thank you, <b>$fullname</b>. Your <b>$item</b> order has been placed.</p>";
    } else {
        echo "<h2 style='color:red;text-align:center;'>❌ Error: Could not confirm order.</h2>";
    }

    $stmt->close();
    $conn->close();
}
?>
