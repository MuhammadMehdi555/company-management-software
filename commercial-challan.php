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
    die("<h2 style='color:red;text-align:center;'>Invalid commercial ID provided.</h2>");
}

$commercial_id = intval($_GET['id']);

// Delivery check
$select_commercial = mysqli_query($connect, "SELECT * FROM commercial WHERE id='$commercial_id'");
if(!$select_commercial || mysqli_num_rows($select_commercial) == 0){
    die("<h2 style='color:red;text-align:center;'>commercial record not found!</h2>");
}
$row_commercial = mysqli_fetch_assoc($select_commercial);

// Quotation check
$select_quotation = mysqli_query($connect, "SELECT * FROM quotation WHERE id='".$row_commercial['quotation_id']."'");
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
  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  body {
    background: #ccc;
    font-family: "Arial", sans-serif;
    display: flex;
    justify-content: center;
    padding: 20px;
  }

  .invoice {
    width: 210mm;
    height: 297mm;
    background: white;
    position: relative;
    box-shadow: 0 0 10px rgba(0,0,0,0.2);
  }

  /* Header */
  .header {
    position: absolute;
    height: 63mm;
    top: 5mm;
    left: 15mm;
    right: 15mm;
    text-align: center;
    border-bottom: 1px solid #000;
    padding: 5mm 0;
  }
  .header1{
        position: absolute;
    height: 8mm;
    top: 21mm;
    left: 15mm;
    right: 15mm;
    text-align: center;
    
    padding: 5mm 0;
  }
  .header h1 {
    font-size: 22px;
    font-weight: bold;
    letter-spacing: 1px;
  }
  .header p {
    font-size: 12px;
  }

  /* Info section */
  .info-section {
    position: absolute;
    top: 35mm;
    left: 15mm;
    right: 15mm;
    display: flex;
    justify-content: space-between;
    font-size: 12px;
  }
  .info-box {
    border: 1px solid #000;
    padding: 5px;
    width: 48%;
  }

  /* Table area */
  .table-container {
    height: 152mm;
    position: absolute;
    top: 72mm;
    left: 15mm;
    right: 15mm;
    bottom: 75mm; 
    overflow: hidden;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
    line-height: 1.3;
  }
  th, td {
    border: 1px solid #000;
    padding: 4px;
    text-align: center;
    word-break: break-word;
  }
  th {
    background: #f2f2f2;
    width:50px;
  }

  /* Footer */
  .footer {
    position: absolute;
    left: 15mm;
    right: 15mm;
    bottom: 10mm;
    height: 55mm;
    border-top: 1px solid #000;
    padding-top: 5mm;
    font-size: 12px;
  }
  .totals {
    float: right;
    width: 50%;
    border: 1px solid #000;
    padding: 5px;
    margin-top: 5px;
  }
  .sign {
    margin-top: 15px;
  }

  @media print {
    body {
      background: white;
      margin: 0;
    }
    .invoice {
      box-shadow: none;
      margin: 0;
    }
  }
</style>
</head>
<body>
  <div class="invoice" id="invoice">
    <!-- Header -->
    <div class="header">
      <h1>ANEESA ENTERPRISE</h1>
      <p>General Order Supplier of Industrial Machinery & Equipment</p>
      <p>GST# 32-77-8762-234-05 | NTN# 8642994-6</p>
    </div>
    <div class="header1">
      <h3>COMMERCIAL INVOICES </h3>
    </div>
    <!-- Info Section -->
    <div class="info-section">
      <div class="info-box">
        <b>To M/s:</b> <?= $row_company ? $row_company['name'] : 'Company not found'; ?><br>
        <b>Address:</b> <?= $row_company ? $row_company['address'] : 'N/A'; ?><br>
        <b>Telephone:</b> <?= $row_purchaser ? $row_purchaser['phone'] : 'N/A'; ?><br>
        <b>ST Reg No:</b> <?= $row_company ? $row_company['gst'] : 'N/A'; ?><br>
        <b>NTN No:</b> <?= $row_company ? $row_company['ntn'] : 'N/A'; ?><br>
      </div>
      <div class="info-box">
        <b>Invoice No:</b> <?php echo $row_commercial['invioce_no']?><br>
        <b>Invoice Date:</b> <?php echo $row_commercial['invioce_date']?><br>
        <b>Purchase Order No:</b> <?php echo $row_commercial['por_no']?><br>
        <b>Purchase Order Date:</b> <?php echo $row_commercial['por_date']?><br>
        <b>Delivery Challan No:</b> <?php echo $row_commercial['delivery_no']?><br>
        <b>Delivery Challan Dtae:</b> <?php echo $row_commercial['delivery_date']?><br>
        <b>Bilti No:</b> <?php echo $row_commercial['billty_no']?><br>
        <b>PR No:</b> <?php echo $row_commercial['pr_no']?><br>
      </div>
    </div>

    <!-- Table -->
    <div class="table-container" id="tableContainer">
      <table id="itemTable">
        <thead>
          <tr>
            <th>Description of Goods</th>
            <th>Quantity</th>
            <th>MOU</th>
            <th>Unit Price</th>
            <th>Value Excluding Sales Tax</th>
            <th>Rate of sales Tax of 18%</th>
            <th>Value Including Sales Tax</th>
          </tr>
        </thead>
        <tbody id="tableBody"><?php
          $rate_amount = 0;
          $sale_tax=0;
          $total=0;
          $select_commercial_product = mysqli_query($connect,"SELECT * FROM commercial_product WHERE commercial_id='$commercial_id'");

          if($select_commercial_product && mysqli_num_rows($select_commercial_product) > 0){
              while($row_product = mysqli_fetch_assoc($select_commercial_product)){
                  $select_pr = mysqli_query($connect,"SELECT * FROM product WHERE id='".$row_product['product_id']."'");
                  $rate_amount+=$row_product['rate']*$row_product['quantity'];
                  $sale_tax+=($rate_amount*18)/100;
                  $total=$rate_amount+$sale_tax;
                  $row_pr = ($select_pr && mysqli_num_rows($select_pr) > 0) ? mysqli_fetch_assoc($select_pr) : ['name'=>'Unknown Product','mou'=>'N/A'];
                  echo "<tr>
                          <td>{$row_pr['name']}</td>
                          <td>{$row_product['quantity']}</td>
                          <td>{$row_pr['mou']}</td>
                          <td>{$row_product['rate']}</td>
                          <td>{$rate_amount}</td>
                          <td>{$sale_tax}</td>
                          <td>{$total}</td>
                        </tr>";
                  
              }
          } else {
              echo "<tr><td colspan='4' style='color:red;'>No products found for this delivery!</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
    <!-- Footer -->
    <div class="footer">
      <p><b>Amount in Words:</b> Eighteen Thousand Five Hundred and Ninety Two Only.</p>
      <div class="totals">
        <p><b>Total Excluding Sales  Tax:</b> 15,756.00</p>
        <p><b>Sales Tax Rs:</b> 2,836.08 </p>
        <p><b>Further Tax Rs:</b>---</p>
        <p><b>Total Including Sales Tax Rs:</b> 18,592.08</p>
        <p><b>Carriage & Fright Rs:</b> ----</p>
        <p><b>Net Total Rs:</b> 18,592.08</p>
      </div>
      <div class="sign">
        <p>Authorized Signature: ___________________</p>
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
