<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GalacTrack</title>
    <link rel="stylesheet"
            type="text/css" href="styles/style.css" />
</head>

<header>
  <nav>
    <ul class="menuItems" id="leftHeader">
      <li><a href='#' data-item='Home'>Home</a></li>
      <li><a href='#' data-item='About'>About</a></li>
      <li><a href='#' data-item='Blog'>Blog</a></li>
      <li><a href='#' data-item='Contact'>Contact</a></li>
    </ul>
    <ul class="menuItems" id="rightHeader">
      <!-- <button class="selectUserButton" id="selectUserButton1" onclick="selectUser(1)">Lozza</button> -->
      <!-- <li><a class="selectUserLi" id="selectUserLi1" data-item='Lozza' onclick="selectUser(1)">Lozza</a></li> -->
      <li><a class="selectUserLi" id="selectUserLi1" data-item='Lozza' href='php/change_user.php?userName=Lozza'>Lozza</a></li>
      <!-- <button class="selectUserButton" id="selectUserButton2"  onclick="selectUser(2)">s4d_8ol</button> -->
      <!-- <li><a class="selectUserLi" id="selectUserLi2" data-item='s4d_8ol' onclick="selectUser(2)">s4d_8ol</a></li> -->
      <li><a class="selectUserLi" id="selectUserLi2" data-item='s4d_8ol' href='php/change_user.php?userName=s4d_8ol'>s4d_8ol</a></li>
    </ul>
  </nav>
</header>

<body>
  <!-- Main submission form -->
  <form id="addPHPTaskForm" method="POST" action="php/add_task2.php">
    <input class="addPHPTaskForm" type="hidden" name="title" value="Unknown">
    <input class="addPHPTaskForm" type="hidden" name="startDate" value="Unknown">
    <input class="addPHPTaskForm" type="hidden" name="user" value="Unknown">
    <input class="addPHPTaskForm" type="hidden" name="category" value="Unknown">
  </form>

  <div class="categoryBody">

    <div class="category" id="category1">
        <h2 class="categoryh2">Category 1</h2>
        <div class="grad" id="grad1" onclick="HideTasks(1)"></div><br>
        <div class="textboxWithButton" id="textboxWithButton1">
          <input type="text" id="taskInput1" placeholder="Add a task"><br>
          <button class="newTaskButton" onclick="addTask(1)">Add Task</button>
        </div>
        <div id="taskList1"></div>
    </div>

    <div class="category" id="category2">
        <h2 class="categoryh2">Category 2</h2>
        <div class="grad" id="grad2" onclick="HideTasks(2)"></div><br>
        <div class="textboxWithButton" id="textboxWithButton2">
          <input type="text" id="taskInput2" placeholder="Add a task"><br>
          <button class="newTaskButton" onclick="addTask(2)">Add Task</button>
        </div>
        <div id="taskList2"></div>
    </div>

    <div class="category" id="category3">
        <h2 class="categoryh2">Category 3</h2>
        <div class="grad" id="grad3" onclick="HideTasks(3)"></div><br>
        <div class="textboxWithButton" id="textboxWithButton3">
          <input type="text" id="taskInput3" placeholder="Add a task"><br>
          <button class="newTaskButton" onclick="addTask(3)">Add Task</button>
        </div>
        <div id="taskList3"></div>
    </div>

    <script src="task.js"></script>
    <script src="main.js"></script>

<br>

<div class="tutorialBody">
    <div class="input-area">
      <form method="POST" action="php/add_task.php">
        <input type="text" name="taskInput" placeholder="Task here" required />
        <button class="btn" name="add">Add Task</button>
      </form>
    </div>
    <table class="table">
      <thead>
        <tr>
          <th>#</th>
          <th>Tasks</th>
          <th>User</th>
          <th>Category</th>
          <th>Status</th>
          <th>Start Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
              <?php

                      require 'php/config.php';
                      $fetchingtasks =
                        mysqli_query($db, "SELECT * FROM `tasks` ORDER BY `id` ASC")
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
                  <?php echo $fetch['user'] ?>
                </td>
                <td>
                  <?php echo $fetch['category'] ?>
                </td>
                <td>
                  <?php echo $fetch['isComplete'] ?>
                </td>
                <td>
                  <?php echo $fetch['start_date'] ?>
                </td>
                <td colspan="2" class="action">
                  <?php
                      if ($fetch['isComplete'] != 1)
                      {
                          echo
                          '<a href="php/update_task.php?id=' . $fetch['id'] . '"class="btn-completed">✅</a>';
                      }
                  ?>
                  <a href="php/delete_task.php?id=<?php echo $fetch['id'] ?>" class="btn-remove">❌</a>
                </td>
              </tr>
              <?php
                      }
                  ?>
            </tbody>
    </table>
</div>

<br>
<div class="tutorialBody">
    <table class="table">
      <thead>
        <tr>
          <th>UserID</th>
          <th>Username</th>
          <th>Is Active User</th>
        </tr>
      </thead>
      <tbody>
              <?php

                      require 'php/config.php';
                      $fetchingtasks =
                        mysqli_query($db, "SELECT * FROM `users` ORDER BY `userId` ASC")
                        or die(mysqli_error($db));
                      $count = 1;
                      while ($fetch = $fetchingtasks->fetch_array()) {
              ?>
              <tr class="border-bottom">
                <td>
                  <?php echo $fetch['userId'] ?>
                </td>
                <td>
                  <?php echo $fetch['userName'] ?>
                </td>
                <td>
                  <?php echo $fetch['activeUser'] ?>
                </td>
              </tr>
              <?php
                      }
                  ?>
            </tbody>
    </table>

</div>

<div>
  active user
  <?php
  echo $_SESSION["activeUser"];
  ?>
</div>


</body>

</html>
