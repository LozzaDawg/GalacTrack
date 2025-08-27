<!DOCTYPE html>
<html lang="en">

<head>
  <title>Todo List</title>
  <link rel="stylesheet"
          type="text/css" href="style2.css" />
</head>

<body>
  <nav>
    <a class="heading" href="#">ToDo App</a>
  </nav>
  <div class="container">
    <div class="input-area">
      <form method="POST" action="add_task.php">
        <input type="text" name="taskInput"
                 placeholder="write your tasks here..." required />
        <button class="btn" name="add">
              Add Task
          </button>
      </form>
    </div>
    <table class="table">
      <thead>
        <tr>
          <th>#</th>
          <th>Tasks</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
              <?php
                      require 'config.php';
                      $fetchingtasks =
                        mysqli_query($db, "SELECT id, title, isComplete FROM `tasks` ORDER BY `id` ASC")
                        or die(mysqli_error($db));
                      $count = 1;
                      while ($fetch = $fetchingtasks->fetch_array()) {
              ?>
              <tr class="border-bottom">
                <td>
                  <?php echo $count++ ?>
                </td>
                <td>
                  <?php echo $fetch['title'] ?>
                </td>
                <td>
                  <?php echo $fetch['isComplete'] ?>
                </td>
                <td colspan="2" class="action">
                  <?php
                      if ($fetch['isComplete'] != 1)
                      {
                          echo
                          '<a href="update_task.php?id=' . $fetch['id'] . '"class="btn-completed">✅</a>';
                      }
                  ?>
                  <a href="delete_task.php?id=<?php echo $fetch['id'] ?>" class="btn-remove">❌</a>
                </td>
              </tr>
              <?php
                      }
                  ?>
            </tbody>
    </table>
  </div>
</body>

</html>
