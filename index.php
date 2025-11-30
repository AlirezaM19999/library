<?php
if(!$_COOKIE['user_logged_in'] == 'yes'){
    header("Location: admin/index.php"); 
    exit();
}
if(!isset($_COOKIE['user_logged_in'])){
    header("Location: login.php"); 
    exit();
}
if($_COOKIE['user_logged_in'] == 0){
    header("Location: login.php"); 
    exit();
}
?>