<?php
    if (isset($_GET['order_id'])) {
        require_once 'connection.php';

        $order_id = $_GET['order_id'];
        $stmt     = $connection->prepare("SELECT total FROM orders WHERE order_id = ?");
        $stmt->bind_param('s', $order_id);
        $stmt->execute();
        $stmt->bind_result($items_total);
        $stmt->fetch();
        $stmt->close();

        //get invoice ID
        $stmt = $connection->prepare("SELECT invoice_id FROM invoices WHERE order_id = ?");
        $stmt->bind_param("s", $order_id);
        $stmt->execute();
        $stmt->bind_result($invoice_id);
        $stmt->fetch();
        $stmt->close();
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout</title>
  <link rel="stylesheet" href="style.css">
</head>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Alegreya+Sans+SC:ital,wght@0,100;0,300;0,400;0,500;0,700;0,800;0,900;1,100;1,300;1,400;1,500;1,700;1,800;1,900&family=Chau+Philomene+One:ital@0;1&family=Epilogue:ital,wght@0,100..900;1,100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap');
  *{
    font-family: 'Epilogue';
  }
    body {
  font-family: Arial, sans-serif;
  background: #f2f2f2;
  margin: 0;
  padding: 0;
}

.container {
  width: 500px;
  margin: 50px auto;
  background: #fff;
  padding: 20px 30px;
  border-radius: 10px;
  box-shadow: 0px 5px 15px rgba(0,0,0,0.1);
}

h2 {
  text-align: center;
  color: #333;
  width: 100%;
  height: 60px;
  background-color: #134986ff;
  display: flex;
  justify-content: center;
  align-items: center;
  border-radius: 5px;
  color: #fff;
}

h3 {
  margin-top: 20px;
  color: #555;
}

form label {
  display: block;
  margin: 10px 0;
  cursor: pointer;
}

input[type="text"], input[type="radio"] {
  margin-right: 10px;
  padding: 5px;
}

button {
  background-color: #4CAF50;
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

button:hover {
  background-color: #45a049;
}

.payment-option {
  border: 1px solid #ddd;
  padding: 15px;
  margin-top: 15px;
  border-radius: 5px;
  background: #fafafa;
  text-align: center;
}

.payment-option img {
  width: 200px;
  height: 200px;
  margin: 10px 0;
}
select{
  padding: 0 20px;
  height: 40px;
}

</style>
<body>
  <div class="container">
    <h2>Checkout</h2>
    <p>Order ID:<?php echo $order_id; ?></p>
    <p>Total Amount($):<?php echo $items_total; ?></p>
    <h3>Select Payment Method</h3>
    
       <select id="paymentSelect">
      <option value="kbzpay">KBZPay</option>
      <option value="card">Credit / Debit Card</option>
      <option value="cod">Cash on Delivery</option>
      </select>
      <br><br>
      <button type="submit" onclick="savePayment()">Proceed to Pay</button>
    
  </div>
  <script>
function savePayment() {
  var method = document.getElementById('paymentSelect').value;
  window.location.href = "payment.php?order_id=<?php echo $order_id; ?>&invoice_id=<?php echo $invoice_id; ?>&payment_method=" + method;
}
</script>
</body>
</html>

<?php
    }
?>
