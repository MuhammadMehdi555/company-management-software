<?php 

session_start(); 
session_unset(); // session variables clear karo
session_destroy(); // session destroy karo
echo "<script>
        alert('You have been logged out successfully!');
        window.location.href='login.php';
      </script>";
exit();


?>