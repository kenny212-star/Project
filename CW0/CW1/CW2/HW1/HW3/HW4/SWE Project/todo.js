function addTask() {
    var input = document.getElementById('todo-input');
    var newTask = input.value;
    if (newTask) {
        var listItem = document.createElement('li');
        listItem.textContent = newTask;
        var list = document.getElementById('todo-list');
        list.appendChild(listItem);
        input.value = '';  // clear the input
    }
}

function deleteTask(){
    var 
}