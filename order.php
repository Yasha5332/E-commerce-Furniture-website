<?php
 
    if (isset($_GET['payment_method']) && isset($_GET['order_id'])) {
        $payment_method = $_GET['payment_method'];
        $order_id       = $_GET['order_id'];
        require_once 'connection.php';

        $stmt = $connection->prepare("UPDATE orders SET payment_method = ? WHERE order_id = ?");
        $stmt->bind_param("si", $payment_method, $order_id);
        $stmt->execute();
        $stmt->close();
    }
    if ($_SERVER["REQUEST_METHOD"] == "GET") {
        $order_id   = $_GET['order_id'];
        $invoice_id = $_GET['invoice_id'];

        require_once 'connection.php';

        // Get user id
        $stmt = $connection->prepare("SELECT user_id FROM orders WHERE order_id = ?");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $stmt->bind_result($user_id);
        $stmt->fetch();
        $stmt->close();

        // get username and email
        $stmt = $connection->prepare("SELECT username,email FROM users WHERE id = ?");
        $stmt->bind_param('s', $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();
        $stmt->close();

        // get invoice data
        $stmt = $connection->prepare("SELECT invoice_date FROM invoices WHERE invoice_id = ?");
        $stmt->bind_param('s', $invoice_id);
        $stmt->execute();
        $stmt->bind_result($invoice_date);
        $stmt->fetch();
        $stmt->close();

        // get order total
        $stmt = $connection->prepare("SELECT total FROM orders WHERE order_id = ?");
        $stmt->bind_param('s', $order_id);
        $stmt->execute();
        $stmt->bind_result($items_total);
        $stmt->fetch();
        $stmt->close();

        //get order_items
        $stmt = $connection->prepare("SELECT product_name, order_item_id, quantity, price FROM order_items WHERE order_id = ?");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $result      = $stmt->get_result();
        $order_items = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

    ?>

    <!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Summary</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Alegreya+Sans+SC:ital,wght@0,100;0,300;0,400;0,500;0,700;0,800;0,900;1,100;1,300;1,400;1,500;1,700;1,800;1,900&family=Chau+Philomene+One:ital@0;1&family=Epilogue:ital,wght@0,100..900;1,100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap');
  *{
    font-family: 'Epilogue';
  }
  body { font-family: Arial, sans-serif; background: #f3f3f3; padding: 20px; }
  .invoice-container {
    box-shadow: 2px 2px 100px lightgray;
    max-width: 900px;
     margin: auto;
      background: #fff;
       padding: 20px;
        border-radius: 8px;
        overflow: visible;
       }
  h1 { background: #0c8f93ff; color: #fff; padding: 20px 20px; border-radius: 6px; text-align: center; }
  .section { display: flex; justify-content: space-between; margin-top: 20px;align-items: center; }
  .section div { width: 45%; }
  table { width: 100%; border-collapse: collapse; margin-top: 20px; }
  th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
  th { background: #eee; }
  h3{
    font-size: 21px;
    color: gray;
  }
  .total-row { font-weight: bold; }
  .actions { margin-top: 20px; display: flex; gap: 10px; }
  .btn { padding: 10px 16px; border: none; border-radius: 6px; cursor: pointer; }
  .btn.save { background: #214e81ff; color: #fff; }
  .btn.back { color: black; }
  p{
    font-size: 16px;
  }
  .savebtn{
    border: none;
    padding: 0 20px;
    border-radius: 5px;
  }
  select{
    padding:0 10px ;
  }
</style>
</head>
<body>

<div class="invoice-container">
  <h1>ORDER COMFIRMED</h1>

  <div class="section">
    <div>
      <h3>Customer Details</h3>
      <p>Name:                                                                                                                               <?php echo $user["username"]; ?> </p></p>
      <p>Email:                                                                                                                                        <?php echo $user["email"]; ?> </p></p>
    </div>
    <div>
      <h3>Invoice Details</h3>
      <p>Invoice No: INV-<?php echo $invoice_id; ?> </p></p>
      <p>Date:                                                                                                                               <?php echo $invoice_date; ?> </p></p>
    </div>
  </div>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Product Name</th>
        <th>Quantity</th>
        <th>Price</th>
      </tr>
    </thead>
    <tbody>

    <?php
        $count = 0;
            foreach ($order_items as $item) {
                $count++;
            ?>

      <tr>
        <td><?php echo $count; ?></td>
        <td><?php echo $item['product_name']; ?></td>
        <td><?php echo $item['quantity']; ?></td>
        <td><?php echo $item['price']; ?></td>
      </tr>

    <?php
        }
        ?>

      <tr class="total-row">
        <td colspan="3">Grand Total</td>
        <td><?php echo $items_total; ?></td>
      </tr>
    </tbody>
  </table>

  <div class="section" style="margin-top: 20px;">
    <div style="width:100%;height:fit-content;display:flex; gap: 20px;justify-content:flex-end;align-items:center;">
      <p>Payment Method :</p>
      <p style="background:#eee;padding:15px;border-radius:5px;"><?php echo $payment_method; ?></p>
    </div>
  </div>

  <div class="actions">
    <button class="btn save" onclick="window.print()">Print</button>
<button class="btn back" onclick="window.location.href='./index.php'">Back to Home</button>
  </div>
</div>


<script>
function savePayment() {
  var method = document.getElementById('paymentSelect').value;
  window.location.href = "order.php?order_id=<?php echo $order_id; ?>&invoice_id=<?php echo $invoice_id; ?>&payment_method=" + method;
}
</script>
</body>
</html>
<?php
}
?>