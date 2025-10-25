<?php
session_start();
include("connection.php");

// Session check
if(!isset($_SESSION['email'])){
    echo "<script>
            alert('Please login first!');
            window.location.href='login.php';
          </script>";
    exit();
}

$user_email = $_SESSION['email'];

// User status check
$res = mysqli_query($connect, "SELECT status FROM user WHERE email='$user_email' LIMIT 1");
if($res && mysqli_num_rows($res) > 0){
    $row_res = mysqli_fetch_assoc($res);
    if($row_res['status'] == 0){
        session_unset();
        session_destroy();
        echo "<script>
                alert('Your account has been deactivated. Logging out...');
                window.location.href='login.php';
              </script>";
        exit();
    }
}

if(!isset($_GET['id']) || empty($_GET['id'])){
    die("<h2 style='color:red;text-align:center;'>Invalid delivery ID provided.</h2>");
}

$delivery_id = intval($_GET['id']);

// Delivery check
$select_delivery = mysqli_query($connect, "SELECT * FROM delivery WHERE id='$delivery_id'");
if(!$select_delivery || mysqli_num_rows($select_delivery) == 0){
    die("<h2 style='color:red;text-align:center;'>Delivery record not found!</h2>");
}
$row_delivery = mysqli_fetch_assoc($select_delivery);

// Quotation check
$select_quotation = mysqli_query($connect, "SELECT * FROM quotation WHERE id='".$row_delivery['quotation']."'");
if(!$select_quotation || mysqli_num_rows($select_quotation) == 0){
    die("<h2 style='color:red;text-align:center;'>Quotation not found or invalid quotation ID!</h2>");
}
$row_quotation = mysqli_fetch_assoc($select_quotation);

// Company check
$select_company = mysqli_query($connect, "SELECT * FROM company WHERE id='".$row_quotation['company']."'");
$row_company = ($select_company && mysqli_num_rows($select_company) > 0) ? mysqli_fetch_assoc($select_company) : null;

// Purchaser check
$select_purchaser = mysqli_query($connect, "SELECT * FROM purchaser WHERE id='".$row_quotation['purchaser']."'");
$row_purchaser = ($select_purchaser && mysqli_num_rows($select_purchaser) > 0) ? mysqli_fetch_assoc($select_purchaser) : null;

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Invoice - Aneesa Enterprise</title>
<style>
  *{box-sizing:border-box;margin:0;padding:0;}
  body{background:#ccc;font-family:"Arial",sans-serif;display:flex;justify-content:center;padding:20px;}
  .invoice{width:210mm;height:297mm;background:white;position:relative;box-shadow:0 0 10px rgba(0,0,0,0.2);}
  .header1{position:absolute;height:8mm;top:21mm;left:15mm;right:15mm;text-align:center;padding:5mm 0;}
  .info-section{position:absolute;top:35mm;left:15mm;right:15mm;display:flex;justify-content:space-between;font-size:12px;}
  .info-box{border:1px solid #000;padding:5px;width:48%;}
  .table-container{height:157mm;position:absolute;top:67mm;left:15mm;right:15mm;bottom:75mm;overflow:hidden;}
  table{width:100%;border-collapse:collapse;font-size:12px;line-height:1.3;}
  th,td{border:1px solid #000;padding:4px;text-align:center;word-break:break-word;}
  th{background:#f2f2f2;}
  .footer{position:absolute;left:15mm;right:15mm;bottom:10mm;height:55mm;border-top:1px solid #000;padding-top:5mm;font-size:12px;}
  .totals{float:right;width:50%;border:1px solid #000;padding:5px;margin-top:5px;}
  .sign{margin-top:15px;}
  @media print{body{background:white;margin:0;}.invoice{box-shadow:none;margin:0;}}
</style>
</head>
<body>
  <div class="invoice" id="invoice">
    <div class="header1">
      <h3>DELIVERY CHALLAN</h3>
    </div>

    <div class="info-section">
      <div class="info-box">
        <b>To M/s:</b> <?= $row_company ? $row_company['name'] : 'Company not found'; ?><br>
        <b>Address:</b> <?= $row_company ? $row_company['address'] : 'N/A'; ?><br>
        <b>Purchaser:</b> <?= $row_purchaser ? $row_purchaser['name'] : 'N/A'; ?><br>
        <b>Telephone:</b> <?= $row_purchaser ? $row_purchaser['phone'] : 'N/A'; ?><br>
        <b>Company Code:</b> as54sasd5d4w8d4s5<br>        
      </div>

      <div class="info-box">
        <b>Serial No:</b> <?= $row_delivery['id']?><br>
        <b>Date:</b> <?= $row_delivery['date']; ?><br>
        <b>Po No:</b> <?= $row_delivery['po_no']; ?><br>
        <b>Po Date:</b> <?= $row_delivery['po_date']; ?><br>
        <b>Bilty No:</b> <?= $row_delivery['billty_no']; ?><br>
        <b>Driver:</b> <?= $row_delivery['driver']; ?><br>
        <b>P/R No:</b> <?= $row_delivery['pr_no']; ?><br>
        <b>PCK:</b> <?= $row_delivery['pck']; ?><br>
      </div>
    </div>

    <div class="table-container" id="tableContainer">
      <table id="itemTable">
        <thead>
          <tr>
            <th>S No.</th>
            <th>Description</th>
            <th>MOU</th>
            <th>Quantity</th>
          </tr>
        </thead>
        <tbody id="tableBody">
          <?php
          $total = 0;
          $select_deliver_product = mysqli_query($connect,"SELECT * FROM delivery_product WHERE delivery_id='$delivery_id'");

          if($select_deliver_product && mysqli_num_rows($select_deliver_product) > 0){
              while($row_product = mysqli_fetch_assoc($select_deliver_product)){
                  $select_pr = mysqli_query($connect,"SELECT * FROM product WHERE id='".$row_product['product_id']."'");
                  $row_pr = ($select_pr && mysqli_num_rows($select_pr) > 0) ? mysqli_fetch_assoc($select_pr) : ['name'=>'Unknown Product','mou'=>'N/A'];
                  echo "<tr>
                          <td>{$row_product['serial_no']}</td>
                          <td>{$row_pr['name']}</td>
                          <td>{$row_pr['mou']}</td>
                          <td>{$row_product['quantity']}</td>
                        </tr>";
                  $total += $row_product['quantity'];
              }
          } else {
              echo "<tr><td colspan='4' style='color:red;'>No products found for this delivery!</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>

    <div class="footer">
      <div class="totals">
        <p><b>Total Quantity:</b> <?= $total; ?></p><br>
      </div>
      <div class="sign">
        <p><b>Remark:</b> GHANI GLASS LIMITED</p><br>
      </div>
    </div>
  </div>

<script>
  const tableContainer = document.getElementById('tableContainer');
  const table = document.getElementById('itemTable');
  let fontSize = 12;

  function fitTable() {
    while (table.scrollHeight > tableContainer.clientHeight && fontSize > 6) {
      fontSize -= 0.2;
      table.style.fontSize = fontSize + 'px';
      table.style.lineHeight = '1.1';
    }
  }

  window.onload = fitTable;
  window.onbeforeprint = fitTable;
</script>
</body>
</html>
