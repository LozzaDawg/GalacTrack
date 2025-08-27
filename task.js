var allTasks = [];

function findTask(taskId){
  for(var i = 0; i < allTasks.length; i++){
    if(allTasks[i].id == taskId){
      return allTasks[i];
    }
  }
}

class Task {
    constructor(id, title, startDate, user, category){
      this.id = id;
      this.title = title;
      this.startDate = startDate;
      this.completionDate = '2077-12-06';
      this.user = user;
      this.category = category;
      this.isComplete = 0;
      allTasks.push(this);
      console.log(this);
      this.sendTaskToForm();
    }

    complete(){
      this.isComplete = 1;
    }

    sendTaskToForm(){
      var formElements = document.getElementsByClassName("addPHPTaskForm");
      formElements[0].value=this.title;
      formElements[1].value=this.startDate;
      formElements[2].value=this.user;
      formElements[3].value=this.category;
      console.log("form updated, beggining php request");
      document.getElementById("addPHPTaskForm").submit("name='addTask'");
    }

}

console.log("task.js loaded");
