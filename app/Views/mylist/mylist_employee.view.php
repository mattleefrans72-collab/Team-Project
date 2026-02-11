<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My List - Personal Tasks</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="\..\TeamProjectManage/public/style/mytodo/todo.view.css">
<link rel="stylesheet" href="\..\TeamProjectManage/public/style/nav.css">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background-color: #f5f5f5;
}

.task-card {
    background: white;
    border-radius: 8px;
    border: 1px solid #e0e0e0;
    padding: 16px;
    margin-bottom: 12px;
    transition: all 0.2s;
    cursor: pointer;
}

.task-card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.task-card .task-title {
    font-weight: 600;
    margin-bottom: 8px;
}

.task-card .task-actions {
    display: flex;
    gap: 8px;
    margin-top: 12px;
}

.task-card .btn-sm {
    padding: 4px 12px;
    font-size: 0.85rem;
}

.priority-badge {
    font-size: 0.75rem;
    padding: 4px 8px;
    border-radius: 12px;
    font-weight: 500;
}

.priority-critical {
    background-color: #fee;
    color: #c00;
    border: 1px solid #fcc;
}

.priority-high {
    background-color: #fff3e0;
    color: #e65100;
    border: 1px solid #ffe0b2;
}

.priority-medium {
    background-color: #fff9c4;
    color: #f57f17;
    border: 1px solid #fff59d;
}

.priority-low {
    background-color: #e8f5e9;
    color: #2e7d32;
    border: 1px solid #c8e6c9;
}

.kanban-column {
    background-color: #fafafa;
    border-radius: 8px;
    padding: 16px;
    min-height: 400px;
}

.kanban-header {
    font-weight: 600;
    margin-bottom: 16px;
    padding-bottom: 8px;
    border-bottom: 3px solid;
}

.kanban-todo { border-color: #2196f3; }
.kanban-progress { border-color: #ff9800; }
.kanban-done { border-color: #4caf50; }

.add-task-btn {
    width: 100%;
    padding: 12px;
    border: 2px dashed #ccc;
    background: transparent;
    border-radius: 8px;
    color: #999;
    transition: all 0.2s;
}

.add-task-btn:hover {
    border-color: #2196f3;
    color: #2196f3;
    background: #f0f8ff;
}

.modal-content {
    border-radius: 16px;
}

.modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 16px 16px 0 0;
}

.success-toast {
    position: fixed;
    top: 20px;
    right: 20px;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    padding: 16px 24px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    z-index: 10000;
    animation: slideInRight 0.3s ease-out;
    display: none;
}

.success-toast.show {
    display: flex;
    align-items: center;
    gap: 10px;
}

@keyframes slideInRight {
    from {
        transform: translateX(400px);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.view-switcher {
    background-color: #f0f0f0;
    border-radius: 8px;
    padding: 4px;
}

.view-btn {
    border: none;
    background: transparent;
    padding: 8px 16px;
    border-radius: 6px;
    transition: all 0.2s;
    color: #666;
}

.view-btn.active {
    background: white;
    color: #2196f3;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.count-badge {
    background-color: #e0e0e0;
    color: #666;
    border-radius: 12px;
    padding: 2px 8px;
    font-size: 0.75rem;
    margin-left: 8px;
}
</style>
</head>
<body>


<div class="success-toast" id="successToast">
    <i class="fas fa-check-circle"></i>
    <span id="toastMessage">Action completed successfully!</span>
</div>

<?php view('partials/nav.php') ?>

<div class="main-content" id="mainContent">
    <nav class="navbar bg-light px-4">
        <div class="container-fluid">
            <div class="navbar-brand d-flex align-items-center">
                <button class="sidebar-toggle-inline me-3" id="sidebarToggleInline">
                    <i class="fas fa-bars"></i>
                </button>
                <div>
                    <h5 class="mb-0">My Personal List</h5>
                    <small class="text-muted">Your daily tasks and reminders</small>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid p-4">
        
    
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h1 class="mb-0">My List</h1>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTaskModal">
                        <i class="fas fa-plus me-2"></i>New Personal Task
                    </button>
                </div>
                
              
                <div class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" class="form-control" id="searchInput" placeholder="Search tasks...">
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-filter"></i></span>
                            <select class="form-select" id="priorityFilter">
                                <option value="all">All Priorities</option>
                                <option value="critical">Critical</option>
                                <option value="high">High</option>
                                <option value="medium">Medium</option>
                                <option value="low">Low</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-5 text-end">
                        <div class="view-switcher d-inline-flex">
                            <button class="view-btn active" id="kanbanBtn">
                                <i class="fas fa-th me-2"></i>Kanban
                            </button>
                            <button class="view-btn" id="listBtn">
                                <i class="fas fa-list me-2"></i>List
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
     
       
        <div id="kanbanView">
            <div class="row g-3">
               
                <div class="col-lg-4 col-md-12">
                    <div class="kanban-column">
                        <div class="kanban-header kanban-todo d-flex justify-content-between align-items-center">
                            <span>To Do</span>
                            <span class="count-badge" id="todoCount">0</span>
                        </div>
                        <div id="todoColumn"></div>
                        <button class="add-task-btn mt-3" data-bs-toggle="modal" data-bs-target="#createTaskModal">
                            <i class="fas fa-plus me-2"></i>Add Task
                        </button>
                    </div>
                </div>
           
                <div class="col-lg-4 col-md-12">
                    <div class="kanban-column">
                        <div class="kanban-header kanban-progress d-flex justify-content-between align-items-center">
                            <span>In Progress</span>
                            <span class="count-badge" id="progressCount">0</span>
                        </div>
                        <div id="progressColumn"></div>
                        <button class="add-task-btn mt-3" data-bs-toggle="modal" data-bs-target="#createTaskModal">
                            <i class="fas fa-plus me-2"></i>Add Task
                        </button>
                    </div>
                </div>
                
       
                <div class="col-lg-4 col-md-12">
                    <div class="kanban-column">
                        <div class="kanban-header kanban-done d-flex justify-content-between align-items-center">
                            <span>Done</span>
                            <span class="count-badge" id="doneCount">0</span>
                        </div>
                        <div id="doneColumn"></div>
                    </div>
                </div>
            </div>
        </div>
        

        <div id="listView" style="display: none;">
            <div id="listContainer"></div>
        </div>
    </div>
</div>


<div class="modal fade" id="createTaskModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-2"></i>New Personal Task
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="createTaskForm">
                    <div class="mb-3">
                        <label class="form-label">Task Title *</label>
                        <input type="text" class="form-control" id="newTitle" required placeholder="What do you need to do?">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="newDescription" rows="3" placeholder="Add details..."></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Priority</label>
                            <select class="form-select" id="newPriority">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                                <option value="critical">Critical</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Due Date</label>
                            <input type="date" class="form-control" id="newDueDate">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" id="newStatus">
                            <option value="todo" selected>To Do</option>
                            <option value="progress">In Progress</option>
                            <option value="done">Done</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="createTask()">
                    <i class="fas fa-check me-2"></i>Create Task
                </button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="editTaskModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>Edit Task
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editTaskForm">
                    <input type="hidden" id="editId">
                    <div class="mb-3">
                        <label class="form-label">Task Title *</label>
                        <input type="text" class="form-control" id="editTitle" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="editDescription" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Priority</label>
                            <select class="form-select" id="editPriority">
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                                <option value="critical">Critical</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Due Date</label>
                            <input type="date" class="form-control" id="editDueDate">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" id="editStatus">
                            <option value="todo">To Do</option>
                            <option value="progress">In Progress</option>
                            <option value="done">Done</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveTask()">
                    <i class="fas fa-check me-2"></i>Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
<?php requireModule(['nav']) ?>

<script>

let tasks = [
    {
        id: 1,
        title: 'Buy groceries',
        description: 'Milk, eggs, bread, coffee',
        status: 'todo',
        priority: 'medium',
        dueDate: '2025-02-12'
    },
    {
        id: 2,
        title: 'Call dentist for appointment',
        description: 'Regular checkup',
        status: 'todo',
        priority: 'high',
        dueDate: '2025-02-11'
    },
    {
        id: 3,
        title: 'Review monthly budget',
        description: 'Check expenses and savings',
        status: 'progress',
        priority: 'medium',
        dueDate: '2025-02-15'
    },
    {
        id: 4,
        title: 'Finish reading book',
        description: 'Currently on chapter 5',
        status: 'done',
        priority: 'low',
        dueDate: '2025-02-10'
    }
];

let currentView = 'kanban';
let searchTerm = '';
let filterPriority = 'all';
let nextId = 5;


function showSuccess(message) {
    const toast = document.getElementById('successToast');
    document.getElementById('toastMessage').textContent = message;
    toast.classList.add('show');
    setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}

function formatDate(dateStr) {
    if (!dateStr) return 'No deadline';
    const d = new Date(dateStr);
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    return `${d.getDate()} ${months[d.getMonth()]}`;
}


function createTaskCard(task) {
    const priorityIcon = (task.priority === 'critical' || task.priority === 'high') ? 
        '<i class="fas fa-flag text-danger"></i>' : 
        (task.priority === 'medium') ? '<i class="fas fa-flag text-warning"></i>' : 
        '<i class="fas fa-flag text-success"></i>';
    
    return `
        <div class="task-card" onclick="openEditModal(${task.id})">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h6 class="task-title mb-0 flex-grow-1">${task.title}</h6>
                ${priorityIcon}
            </div>
            ${task.description ? `<p class="text-muted small mb-2">${task.description}</p>` : ''}
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex gap-3 small text-muted">
                    <span><i class="far fa-calendar me-1"></i>${formatDate(task.dueDate)}</span>
                </div>
                <span class="priority-badge priority-${task.priority}">${task.priority}</span>
            </div>
            <div class="task-actions" onclick="event.stopPropagation()">
                <button class="btn btn-sm btn-outline-primary" onclick="openEditModal(${task.id})">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <button class="btn btn-sm btn-outline-danger" onclick="deleteTask(${task.id})">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </div>
        </div>
    `;
}

function getFilteredTasks() {
    return tasks.filter(task => {
        const matchesSearch = task.title.toLowerCase().includes(searchTerm.toLowerCase()) ||
                            (task.description && task.description.toLowerCase().includes(searchTerm.toLowerCase()));
        const matchesPriority = filterPriority === 'all' || task.priority === filterPriority;
        return matchesSearch && matchesPriority;
    });
}


function renderKanban() {
    const filteredTasks = getFilteredTasks();
    
    const todoTasks = filteredTasks.filter(t => t.status === 'todo');
    const progressTasks = filteredTasks.filter(t => t.status === 'progress');
    const doneTasks = filteredTasks.filter(t => t.status === 'done');
    
    document.getElementById('todoColumn').innerHTML = todoTasks.length ? 
        todoTasks.map(createTaskCard).join('') : 
        '<div class="text-center text-muted py-5">No tasks</div>';
    
    document.getElementById('progressColumn').innerHTML = progressTasks.length ? 
        progressTasks.map(createTaskCard).join('') : 
        '<div class="text-center text-muted py-5">No tasks</div>';
    
    document.getElementById('doneColumn').innerHTML = doneTasks.length ? 
        doneTasks.map(createTaskCard).join('') : 
        '<div class="text-center text-muted py-5">No tasks</div>';
    
    document.getElementById('todoCount').textContent = todoTasks.length;
    document.getElementById('progressCount').textContent = progressTasks.length;
    document.getElementById('doneCount').textContent = doneTasks.length;
}


function renderList() {
    const filteredTasks = getFilteredTasks();
    
    const statuses = [
        { id: 'todo', label: 'To Do', class: 'kanban-todo' },
        { id: 'progress', label: 'In Progress', class: 'kanban-progress' },
        { id: 'done', label: 'Done', class: 'kanban-done' }
    ];
    
    let html = '';
    
    statuses.forEach(status => {
        const statusTasks = filteredTasks.filter(t => t.status === status.id);
        
        html += `
            <div class="mb-4">
                <div class="kanban-header ${status.class} p-3">
                    <span>${status.label}</span>
                    <span class="count-badge">${statusTasks.length}</span>
                </div>
                <div class="mt-3">
                    ${statusTasks.length ? 
                        statusTasks.map(createTaskCard).join('') : 
                        '<div class="text-center text-muted py-4 bg-light rounded">No tasks in this category</div>'
                    }
                </div>
            </div>
        `;
    });
    
    document.getElementById('listContainer').innerHTML = html;
}


function switchView(view) {
    currentView = view;
    
    if (view === 'kanban') {
        document.getElementById('kanbanView').style.display = 'block';
        document.getElementById('listView').style.display = 'none';
        document.getElementById('kanbanBtn').classList.add('active');
        document.getElementById('listBtn').classList.remove('active');
        renderKanban();
    } else {
        document.getElementById('kanbanView').style.display = 'none';
        document.getElementById('listView').style.display = 'block';
        document.getElementById('kanbanBtn').classList.remove('active');
        document.getElementById('listBtn').classList.add('active');
        renderList();
    }
}


function createTask() {
    const form = document.getElementById('createTaskForm');
    
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    
    const newTask = {
        id: nextId++,
        title: document.getElementById('newTitle').value,
        description: document.getElementById('newDescription').value,
        priority: document.getElementById('newPriority').value,
        dueDate: document.getElementById('newDueDate').value,
        status: document.getElementById('newStatus').value
    };
    
    tasks.push(newTask);
    
  
    
    bootstrap.Modal.getInstance(document.getElementById('createTaskModal')).hide();
    form.reset();
    
    currentView === 'kanban' ? renderKanban() : renderList();
    showSuccess('Task created successfully!');
}


function openEditModal(taskId) {
    const task = tasks.find(t => t.id === taskId);
    if (!task) return;
    
    document.getElementById('editId').value = task.id;
    document.getElementById('editTitle').value = task.title;
    document.getElementById('editDescription').value = task.description || '';
    document.getElementById('editPriority').value = task.priority;
    document.getElementById('editDueDate').value = task.dueDate || '';
    document.getElementById('editStatus').value = task.status;
    
    new bootstrap.Modal(document.getElementById('editTaskModal')).show();
}

function saveTask() {
    const id = parseInt(document.getElementById('editId').value);
    const task = tasks.find(t => t.id === id);
    
    if (task) {
        task.title = document.getElementById('editTitle').value;
        task.description = document.getElementById('editDescription').value;
        task.priority = document.getElementById('editPriority').value;
        task.dueDate = document.getElementById('editDueDate').value;
        task.status = document.getElementById('editStatus').value;
        
      
        bootstrap.Modal.getInstance(document.getElementById('editTaskModal')).hide();
        currentView === 'kanban' ? renderKanban() : renderList();
        showSuccess('Task updated successfully!');
    }
}


function deleteTask(taskId) {
    if (confirm('Are you sure you want to delete this task?')) {
        const index = tasks.findIndex(t => t.id === taskId);
        if (index > -1) {
            tasks.splice(index, 1);
            
        
            currentView === 'kanban' ? renderKanban() : renderList();
            showSuccess('Task deleted successfully!');
        }
    }
}

document.getElementById('kanbanBtn').addEventListener('click', () => switchView('kanban'));
document.getElementById('listBtn').addEventListener('click', () => switchView('list'));

document.getElementById('searchInput').addEventListener('input', (e) => {
    searchTerm = e.target.value;
    currentView === 'kanban' ? renderKanban() : renderList();
});

document.getElementById('priorityFilter').addEventListener('change', (e) => {
    filterPriority = e.target.value;
    currentView === 'kanban' ? renderKanban() : renderList();
});


renderKanban();
</script>
</body>
</html>
