<?php

session_start();

if(isset($_SESSION['admin_id'])){
   header('location:dashboard.php');
}else{
   header('location:admin_login.php');
}

?>
