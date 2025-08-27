<?php
require_once 'config.php';
    if ($_POST['title'] != "") {
        $title = $_POST['title'];
        $startDate = $_POST['startDate'];
        $user = $_POST['user'];
        $category =$_POST['category'];

        $addtasks = mysqli_query($db,
        "INSERT INTO `tasks` VALUES(NULL, '$title', '$startDate', '2077-12-06', '$category', 0, '$user')"
        ) or die(mysqli_error($db));
        header('location:../index.php');
    }
?>
