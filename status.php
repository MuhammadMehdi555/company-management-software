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
$id=$_GET['id'];
$type=$_GET['type'];
if($type=='userdelete'){
    $delete=mysqli_query($connect,"DELETE FROM user WHERE id='$id'");
    if($delete){
        		    echo "<script>
            window.location.href='view-user.php'; // ya dashboard.php
          </script>";
    }
}
else if($type=='user'){
   $status=$_GET['status'];
    $update=mysqli_query($connect,"UPDATE user SET status='$status' WHERE id='$id'");
    if($update){
       $select=mysqli_query($connect,"SELECT * FROM user WHERE id='$id'");
       $row=mysqli_fetch_assoc($select);
       if($row['status']==1){
                		    echo "<script>
            window.location.href='view-user.php'; // ya dashboard.php
          </script>";
       } 
       else{
                 		    echo "<script>
            window.location.href='view-user.php'; // ya dashboard.php
          </script>";
       }        
       }
    }


    if($type=='companydelete'){
    $delete=mysqli_query($connect,"DELETE FROM company WHERE id='$id'");
    if($delete){
        		    echo "<script>
            window.location.href='view-company.php'; // ya dashboard.php
          </script>";
    }
}
else if($type=='company'){
   $status=$_GET['status'];
    $update=mysqli_query($connect,"UPDATE company SET status='$status' WHERE id='$id'");
    if($update){
       $select=mysqli_query($connect,"SELECT * FROM company WHERE id='$id'");
       $row=mysqli_fetch_assoc($select);
       if($row['status']==1){
                		    echo "<script>
            window.location.href='view-company.php'; // ya dashboard.php
          </script>";
       } 
       else{
                 		    echo "<script>
            window.location.href='view-company.php'; // ya dashboard.php
          </script>";
       }        
       }
    }
        if($type=='purchaserdelete'){
    $delete=mysqli_query($connect,"DELETE FROM purchaser WHERE id='$id'");
    if($delete){
        		    echo "<script>
            window.location.href='view-purchaser.php'; // ya dashboard.php
          </script>";
    }
}
else if($type=='purchaser'){
   $status=$_GET['status'];
    $update=mysqli_query($connect,"UPDATE purchaser SET status='$status' WHERE id='$id'");
    if($update){
       $select=mysqli_query($connect,"SELECT * FROM purchaser WHERE id='$id'");
       $row=mysqli_fetch_assoc($select);
       if($row['status']==1){
                		    echo "<script>
            window.location.href='view-purchaser.php'; // ya dashboard.php
          </script>";
       } 
       else{
                 		    echo "<script>
            window.location.href='view-company.php'; // ya dashboard.php
          </script>";
       }        
       }
    }

    if($type=='balancedelete'){
    $delete=mysqli_query($connect,"DELETE FROM balance WHERE id='$id'");
    if($delete){
        		    echo "<script>
            window.location.href='view-balance.php'; // ya dashboard.php
          </script>";
    }
}
else if($type=='balance'){
   $status=$_GET['status'];
    $update=mysqli_query($connect,"UPDATE balance SET status='$status' WHERE id='$id'");
    if($update){
       $select=mysqli_query($connect,"SELECT * FROM balance WHERE id='$id'");
       $row=mysqli_fetch_assoc($select);
       if($row['status']==1){
                		    echo "<script>
            window.location.href='view-balance.php'; // ya dashboard.php
          </script>";
       } 
       else{
                 		    echo "<script>
            window.location.href='view-balance.php'; // ya dashboard.php
          </script>";
       }        
       }
    }
    if($type=='categorydelete'){
    $delete=mysqli_query($connect,"DELETE FROM category WHERE id='$id'");
    if($delete){
        		    echo "<script>
            window.location.href='view-category.php'; // ya dashboard.php
          </script>";
    }
}
else if($type=='category'){
   $status=$_GET['status'];
    $update=mysqli_query($connect,"UPDATE category SET status='$status' WHERE id='$id'");
    if($update){
       $select=mysqli_query($connect,"SELECT * FROM category WHERE id='$id'");
       $row=mysqli_fetch_assoc($select);
       if($row['status']==1){
                		    echo "<script>
            window.location.href='view-category.php'; // ya dashboard.php
          </script>";
       } 
       else{
                 		    echo "<script>
            window.location.href='view-category.php'; // ya dashboard.php
          </script>";
       }        
       }
    }
    if($type=='productdelete'){
    $delete=mysqli_query($connect,"DELETE FROM product WHERE id='$id'");
    if($delete){
        		    echo "<script>
            window.location.href='view-product.php'; // ya dashboard.php
          </script>";
    }
}
else if($type=='product'){
   $status=$_GET['status'];
    $update=mysqli_query($connect,"UPDATE product SET status='$status' WHERE id='$id'");
    if($update){
       $select=mysqli_query($connect,"SELECT * FROM product WHERE id='$id'");
       $row=mysqli_fetch_assoc($select);
       if($row['status']==1){
                		    echo "<script>
            window.location.href='view-product.php'; // ya dashboard.php
          </script>";
       } 
       else{
                 		    echo "<script>
            window.location.href='view-product.php'; // ya dashboard.php
          </script>";
       }        
       }
    }

    if($type=='quotationdelete'){
    $delete=mysqli_query($connect,"DELETE FROM quotation WHERE id='$id'");
    if($delete){
        		    echo "<script>
            window.location.href='view-quotation.php'; // ya dashboard.php
          </script>";
    }
}
else if($type=='quotation'){
   $status=$_GET['status'];
    $update=mysqli_query($connect,"UPDATE quotation SET status='$status' WHERE id='$id'");
    if($update){
       $select=mysqli_query($connect,"SELECT * FROM quotation WHERE id='$id'");
       $row=mysqli_fetch_assoc($select);
       if($row['status']==1){
                		    echo "<script>
            window.location.href='view-quotation.php'; // ya dashboard.php
          </script>";
       } 
       else{
                 		    echo "<script>
            window.location.href='view-quotation.php'; // ya dashboard.php
          </script>";
       }        
       }
    }
     
    if($type=='commercialdelete'){
    $delete=mysqli_query($connect,"DELETE FROM commercial WHERE id='$id'");
    if($delete){
        		    echo "<script>
            window.location.href='view-commercial.php'; // ya dashboard.php
          </script>";
    }
}
else if($type=='commercial'){
   $status=$_GET['status'];
    $update=mysqli_query($connect,"UPDATE commercial SET status='$status' WHERE id='$id'");
    if($update){
       $select=mysqli_query($connect,"SELECT * FROM commercial WHERE id='$id'");
       $row=mysqli_fetch_assoc($select);
       if($row['status']==1){
                		    echo "<script>
            window.location.href='view-commercial.php'; // ya dashboard.php
          </script>";
       } 
       else{
                 		    echo "<script>
            window.location.href='view-commercial.php'; // ya dashboard.php
          </script>";
       }        
       }
    }

    
    if($type=='deliverydelete'){
    $delete=mysqli_query($connect,"DELETE FROM delivery WHERE id='$id'");
    if($delete){
        		    echo "<script>
            window.location.href='view-delivery.php'; // ya dashboard.php
          </script>";
    }
}
else if($type=='delivery'){
   $status=$_GET['status'];
    $update=mysqli_query($connect,"UPDATE delivery SET status='$status' WHERE id='$id'");
    if($update){
       $select=mysqli_query($connect,"SELECT * FROM delivery WHERE id='$id'");
       $row=mysqli_fetch_assoc($select);
       if($row['status']==1){
                		    echo "<script>
            window.location.href='view-delivery.php'; // ya dashboard.php
          </script>";
       } 
       else{
                 		    echo "<script>
            window.location.href='view-delivery.php'; // ya dashboard.php
          </script>";
       }        
       }
    }


    if($type=='salesdelete'){
    $delete=mysqli_query($connect,"DELETE FROM sales_tax WHERE id='$id'");
    if($delete){
        		    echo "<script>
            window.location.href='view-sales-tax.php'; // ya dashboard.php
          </script>";
    }
}
else if($type=='sales'){
   $status=$_GET['status'];
    $update=mysqli_query($connect,"UPDATE sales_tax SET status='$status' WHERE id='$id'");
    if($update){
       $select=mysqli_query($connect,"SELECT * FROM sales_tax WHERE id='$id'");
       $row=mysqli_fetch_assoc($select);
       if($row['status']==1){
                		    echo "<script>
            window.location.href='view-sales-tax.php'; // ya dashboard.php
          </script>";
       } 
       else{
                 		    echo "<script>
            window.location.href='view-sales-tax.php'; // ya dashboard.php
          </script>";
       }        
       }
    }

?>