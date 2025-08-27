<?php
require_once 'config.php';
if (isset($_POST['add'])) {
    if ($_POST['taskInput'] != "") {
        $taskInput = $_POST['taskInput'];

        $addtasks = mysqli_query($db,"INSERT INTO `tasks` VALUES(NULL, 'PLS DONT USE THAT ONE AGAIN', '2025-12-06', '2077-12-06', 'Fish', 0, 'Guest_User')") or die(mysqli_error($db));
        header('location:../index.php');
    }
}
?>
