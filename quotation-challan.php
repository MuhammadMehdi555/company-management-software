<?php

session_start();
include("connection.php");
$connect=$connect;
if(!isset($_SESSION['email'])){
	      echo "<script>
            alert('Please login first!');
            window.location.href='login.php';
          </script>";
  exit();

}
$user_email = $_SESSION['email'];
if(isset($_SESSION['email'])){
    
    $res = mysqli_query($connect, "SELECT status FROM user WHERE email='$user_email' LIMIT 1");
    $row_res = mysqli_fetch_assoc($res);

    // agar status 0 ho to logout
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
$quotation_id=$_GET['id'];
$select_quotation=mysqli_query($connect,"SELECT * FROM quotation WHERE id='$quotation_id'");
$row_quotation=mysqli_fetch_assoc($select_quotation);
$company_id=$row_quotation['company'];
$purchaser_id=$row_quotation['purchaser'];
$select_purchaser=mysqli_query($connect,"SELECT * FROM purchaser WHERE id='$purchaser_id'");
$row_purchaser=mysqli_fetch_assoc($select_purchaser);
$select_company=mysqli_query($connect,"SELECT * FROM company WHERE id='$company_id'");
$row_company=mysqli_fetch_assoc($select_company);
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
    height: auto;
    /* top: 5mm; */
    left: 15mm;
    right: 15mm;
    text-align: center;
    /* border-bottom: 1px solid #000; */
    padding: 5mm 0;
  }
  .header1{
        position: absolute;
    height: 8mm;
    top: 18mm;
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
    top: 32mm;
    left: 15mm;
    right: 15mm;
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    word-break: break-word;
    
  }
  .info-box {
    border: 1px solid #000;
    padding: 5px;
    width: 48%;
    height:30mm;
  }

  /* Table area */
  .table-container {
    height: 157mm;
    position: absolute;
    top: 67mm;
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
  }
  .t1{
    width:65px;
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
    <!-- <div class="header">
      <h1>SAFECORE TRADERS</h1>
      <p>General Order Supplier of Industrial Machinery & Equipment</p>
      <p>QUOTATION <?php echo $quotation_id?></p>
    </div> -->
    <div class="header1">
      <h3>QUOTATION </h3>
    </div>
    <!-- Info Section -->
    <div class="info-section">
      
      <div class="info-box">
        <b>Name:</b> <?php echo $row_purchaser['name']?><br>
        <b>Company Name:</b> <?php echo $row_company['name']?><br>
        <b>Address:</b> <?php echo $row_company['address']?><br>
        <b>E-mail:</b> <?php echo $row_purchaser['email']?><br>
        <b>Contact:</b> <?php echo $row_purchaser['phone']?><br>
      </div>
      <div class="info-box">
        <b>Quotation Value Until:</b>10 day.s<br>
        <?php 
        $select_user=mysqli_query($connect,"SELECT * FROM user WHERE email='$user_email'");
        $row_user=mysqli_fetch_assoc($select_user);
        ?>
        <b>prepared By:</b> <?php echo $row_user['name']?><br>
        <p><b>QUOTATION:</b> <?php echo $quotation_id?></p>
        <p><b>QUOTATION DATE:</b> <?php echo $row_quotation['date']?></p>

      </div>
    </div>

    <!-- Table -->
    <div class="table-container" id="tableContainer">
      <table id="itemTable">
        <thead>
          <tr>
            <th class="t1">S.NO</th>
            <th class="t1">PR/NO</th>
            <th class="t1">ITEM</th>
            <th class="t1"> A/UNIT</th>
            <th class="t1">QTY</th>
            <th class="t1">RATE</th>
            <th class="t1">AMOUNT</th>
          </tr>
        </thead>
        <tbody id="tableBody">
          <!-- Example rows -->
           <?php
           $total=0;
           $sale=0;
           $select_product=mysqli_query($connect,"SELECT * FROM quotation_product WHERE quotation_id='$quotation_id'");
           while($row_product=mysqli_fetch_assoc($select_product)){
            if($row_product){
            $select_product1=mysqli_query($connect,"SELECT * FROM product WHERE id='".$row_product['product_id']."'");
            $row_product1=mysqli_fetch_assoc($select_product1);
            
           ?>
          <tr><td><?php echo $row_product['serial_no']?></td>
              <td><?php echo $row_product['pr_no']?></td>
            <td><?php echo $row_product1['name']?></td>
            <td><?php echo $row_product1['mou']?></td>
            <td><?php echo $row_product['quantity']?></td>
            <td><?php echo $row_product['rate']?></td>
            <td><?php echo $row_product['amount']?></td>
        </tr>

                  <?php $total=$total+ $row_product['amount'];}}?>

                  
                    
          <!-- Add more rows to test overflow -->
        </tbody>
      </table>
    </div>
    <!-- Footer -->
    <div class="footer">
      <p><b>Amount in Words:</b> Eighteen Thousand Five Hundred and Ninety Two Only.</p><br>

      <div class="totals">
        <p><b>SUB TOTAL:</b> <?php echo $total;?></p>
        <p><b>TAX RATE:</b> 17%</p>
        <p><b>SALES TAX :</b><?php echo ($sale=$total*17)/100;?></p>
        <p><b>OTHER:</b> </p>
        <p><b>TOTAL</b> <?php echo (($sale=$total*17)/100)+$total;?></p>
      </div>
      <div class="sign">
              <p><b>Sales Person:</b> <?php echo $row_user['name']?></p><br>
            <p> UEighteen Thousand Five Hundred and Ninety Two Only.</p>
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
