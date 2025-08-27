<?php
require_once 'config.php';

if ($_GET['id'] != "") {
    $id = $_GET['id'];

    $updatingtasks =
          mysqli_query($db,
            "UPDATE `tasks` SET `isComplete` = 1 WHERE `id` = $id")
        or
        die(mysqli_error($db));
    header('location: ../index.php');
}
?>
