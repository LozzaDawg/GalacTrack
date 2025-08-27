<?php
require_once 'config.php';

if ($_GET['id']!="") {
    $id = $_GET['id'];

    $deletingtasks = mysqli_query($db,
        "DELETE FROM `tasks` WHERE `id` = $id")
        or
        die(mysqli_error($db));

    header("location: ../index.php");
}
?>
