<?php
session_start();
require_once 'connection.php';

if (! isset($_SESSION['username'])) {
    // Redirect to register if not logged in
    header("Location: register.php");
    exit();
}

$username = $_SESSION['username'];

// Get user ID
$stmt = $connection->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($user_id);
$stmt->fetch();
$stmt->close();

// 2. Get cart items
$stmt = $connection->prepare("SELECT product_id, quantity, price,name FROM cart WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result     = $stmt->get_result();
$cart_items = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Check if cart exists and has items
if (empty($cart_items)) {
    // Store error message in session
    $_SESSION['error'] = "Your cart is empty. Please add some products before proceeding.";
    
    // Redirect to home page
    header("Location: index.php");
    exit();
}
// 3. Create order
$stmt = $connection->prepare("INSERT INTO orders (user_id, status, total) VALUES (?, 'pending', 0)");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$order_id = $stmt->insert_id;
$stmt->close();

$total = 0;

// 4. Insert order items
foreach ($cart_items as $item) {
    $name       = $item['name'];
    $product_id = $item['product_id'];
    $qty        = $item['quantity'];
    $price      = $item['price'];

    $line_total = $price * $qty;
    $total += $line_total;

    $stmt = $connection->prepare("INSERT INTO order_items (order_id, product_id,product_name, quantity, price) VALUES (?,?, ?, ?, ?)");
    $stmt->bind_param("iisid", $order_id, $product_id, $name, $qty, $price);
    $stmt->execute();
    $stmt->close();
}

// 5. Update order total
$stmt = $connection->prepare("UPDATE orders SET total = ? WHERE order_id = ?");
$stmt->bind_param("di", $total, $order_id);
$stmt->execute();
$stmt->close();

// 6. Create invoice
$stmt = $connection->prepare("INSERT INTO invoices (order_id, total, status) VALUES (?, ?, 'unpaid')");
$stmt->bind_param("id", $order_id, $total);
$stmt->execute();
$invoice_id = $stmt->insert_id;
$stmt->close();

// 7. Clear cart
$stmt = $connection->prepare("DELETE FROM cart WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->close();

// 8. Redirect
header("location: checkoutpage.php?order_id=$order_id");
// header("Location: order.php?order_id=$order_id&invoice_id=$invoice_id");
exit();
