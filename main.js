let depreciated_tasks = { ///Eventually remove this
    1: { completed: [], all: [] },
    2: { completed: [], all: [] },
    3: { completed: [], all: [] },
    4: { completed: [], all: [] }
};

var categoryList = {
  0:'Fish',
  1:'Reptiles',
  2:'Mammals'
};

var activeUser = "Guest_User";
var userList = {
  0:'Lozza',
  1:'s4d_8ol',
  2:'CardEndy'
};

let c1Col = 'rgb(138, 92, 166)';
let c2Col = 'rgb(178, 132, 206)';
let bgCol = 'rgb(255, 255, 255)';
let bgCompleteCol = 'rgb(68, 53, 91)';

function selectUser(selectedUserId) {
  activeUser = userList[selectedUserId];
  allUserForms = document.getElementsByClassName("hiddenUserFrom");
  for (let i = 0; i < allUserForms.length; i++) {
    allUserForms[i].value=activeUser;
  }
  allUserButtons = document.getElementsByClassName("selectUserLi");
  for (let i = 0; i < allUserButtons.length; i++) {
    allUserButtons[i].style.background = "#26d59c";
  }
  document.getElementById(`selectUserLi${selectedUserId}`).style.background = "#84f5aa";
  console.log("changed user to "+activeUser);

  //SET CATEGORIES
  allh2s = document.getElementsByClassName("categoryh2");
  for (let i = 0; i < allh2s.length; i++) {
    allh2s[i].innerHTML = categoryList[i];
    console.log(categoryList[i]);
  }

}

function addTask(categoryId) {
    const taskText = document.getElementById(`taskInput${categoryId}`).value;
    const taskList = document.getElementById(`taskList${categoryId}`);

    if (taskText) {
        depreciated_tasks[categoryId].all.push(taskText); //eventually remove
        const taskItem = document.createElement('div');
        taskItem.className = 'task';
        var taskId = allTasks.length;
        taskItem.innerHTML = `${taskText} <button onclick="completeTask(${categoryId},${taskId})">Complete</button>`;
        var startDate = new Date().toISOString().split('T')[0];
        var taskObj = new Task(taskId,taskText,startDate,activeUser,categoryList[categoryId]);

        taskList.appendChild(taskItem);
        updateCircle(categoryId);
    }
}

function HideTasks(categoryId) {
    const taskList = document.getElementById(`taskList${categoryId}`);
    if (taskList.style.display === "none") {
      taskList.style.display = "block";
    } else {
      taskList.style.display = "none";
    }
    const addTaskButton = document.getElementById(`textboxWithButton${categoryId}`);
    if (addTaskButton.style.display === "none") {
      addTaskButton.style.display = "flex";
    } else {
      addTaskButton.style.display = "none";
    }
}

function completeTask(categoryId,taskId) {
    completedTask = findTask(taskId);
    completeTask.completionDate = new Date().toISOString().split('T')[0];
    depreciated_tasks[categoryId].completed.push(completedTask.name); //Eventually remove
    completedTask.complete();
    const button = event.target;
    button.classList.add('completed');
    button.disabled = true;
    updateCircle(categoryId);
}

function updateCircle(categoryId) { ///Eventually update this to work from the task.js new system
    const fillIn = document.getElementById(`grad${categoryId}`);
    var percentage = depreciated_tasks[categoryId].completed.length / depreciated_tasks[categoryId].all.length; ///Eventually update this to work from the task.js new system
    if (percentage == 0){
      fillIn.style.backgroundImage = 'conic-gradient('+bgCol+' 0deg)';
      return
    }
    if (percentage == 1){
      fillIn.style.backgroundImage = 'conic-gradient('+bgCompleteCol+' 0deg, '+bgCompleteCol+' 360deg)';
      return
    }
    var loadDeg = `${361*percentage}deg`;
    fillIn.style.backgroundImage = 'conic-gradient('+c1Col+' 0deg, '+c2Col+' '+loadDeg+', '+bgCol+' '+loadDeg+')';
};

console.log("clanker.js loaded");
