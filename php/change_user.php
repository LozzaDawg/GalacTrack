<?php
    require_once 'config.php';
    $newUserName = $_GET['userName'];
    session_unset(); 
    $_SESSION["activeUser"] = $newUserName;
    header('location: ../index.php');
?>
