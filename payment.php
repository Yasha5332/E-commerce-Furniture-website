<?php
    if (isset($_GET['order_id']) && isset($_GET['invoice_id'])) {
        require_once 'connection.php';
        $payment_method = $_GET['payment_method'];

        $order_id   = $_GET['order_id'];
        $invoice_id = $_GET['invoice_id'];

        $stmt = $connection->prepare("UPDATE orders SET payment_method = ? WHERE order_id = ?");
        $stmt->bind_param("si", $payment_method, $order_id);
        $stmt->execute();
        $stmt->close();

    ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment</title>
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
  padding: 20px;
  margin-top: 15px;
  border-radius: 5px;
  background: #fafafa;
  text-align: center;
}

.kpay{
  display: flex;
  justify-content: space-around;
  gap: 20px;
  align-items: center;
  flex-direction: column;
}

.kpay input{
  height: 30px;
  padding: 10px;
  border: 2px solid lightgray;
  border-radius: 10px;
}

.payment-option img {
  width: 200px;
  height: 200px;
  margin: 10px 0;
  border-radius: 10px;
}

.payment-option .input_data {
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  gap: 10px;
}

.payment-option .input_data label {
  width:300px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.payment-option .input_data label input {
  width:150px;
  height: 30px;
  border: 1px solid lightgray;
  border-radius: 5px;
  box-shadow: 2px 2px 100px lightgray;
  text-indent: 10px;
}

.card{
  display: flex;
  justify-content: center;
  gap: 30px;
  align-items: center;
  flex-direction: column;
}
</style>
<body>
  <div class="container">
    <h2>Payment</h2>
    <p>Scan the QR code with KBZPay or enter your card details</p>
    <?php
        if ($payment_method == "kbzpay") {
            ?>
    <div class="payment-option kpay">
      <h3>KBZPay</h3>
      <img src="./image/KpayQR.jpg" alt="KBZPay QR Code">
      <input type="file" name="Kpay_receipt" id="" required>
              <button onclick="orderComfirm()" >Pay Now</button>

    </div>
      <?php } else if ($payment_method == "card") {?>
    <div class="payment-option card">
      <h3>Credit / Debit Card</h3>
        <div class="input_data">
          <label>Card Number:<input type="text" placeholder="1234 5678 9012 3456" required></label><br>
          <label>Expiry:<input type="text" placeholder="MM/YY" required></label><br>
          <label>CVV:<input type="text" placeholder="123" required></label><br>
        </div>
        <button onclick="orderComfirm()" >Pay Now</button>
    </div>
    <?php
        } else if ($payment_method == "cod") {
            ?>

    <div class="payment-option">
      <h3>Cash on Delivery</h3>
      <p>You will pay when the product is delivered.</p>
      <button onclick="orderComfirm()">Confirm Order</button>
    </div>
  </div>
   <?php
       }
       ?>
  <script>
function orderComfirm() {
  window.location.href = "order.php?order_id=<?php echo $order_id; ?>&invoice_id=<?php echo $invoice_id; ?>&payment_method=<?php echo $payment_method; ?>";
}
</script>
</body>
</html>
<?php
}
?>