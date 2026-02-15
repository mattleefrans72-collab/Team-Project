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
<link rel="stylesheet" href="\..\TeamProjectManage/public/style/mylist/mylist.view.css">

</head>
<body>

<div class="success-toast" id="successToast" style="display: none;">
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
                    <div class="kanban-header kanban-todo d-flex justify-content-between align-items-center">
                        <span>To Do</span>
                        <span class="count-badge" id="todoCount">0</span>
                    </div>
                    <div class="kanban-column" id="todoColumn" data-status="todo">
                       
                    </div>
                </div>
           
                <div class="col-lg-4 col-md-12">
                    <div class="kanban-header kanban-progress d-flex justify-content-between align-items-center">
                        <span>In Progress</span>
                        <span class="count-badge" id="progressCount">0</span>
                    </div>
                    <div class="kanban-column" id="progressColumn" data-status="progress">
                       
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-12">
                    <div class="kanban-header kanban-done d-flex justify-content-between align-items-center">
                        <span>Done</span>
                        <span class="count-badge" id="doneCount">0</span>
                    </div>
                    <div class="kanban-column" id="doneColumn" data-status="done">
                       
                    </div>
                </div>
            </div>
        </div>

        <div id="listView" style="display: none;">
            <div id="listContainer"></div>
        </div>
    </div>
</div>

// task create 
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
                        <label class="form-label"> Title *</label>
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

// task edit 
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
                        <label class="form-label"> Title *</label>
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
// drag and drop 

let tasks = [];
let currentView = 'kanban';
let searchTerm = '';
let filterPriority = 'all';
let draggedTaskId = null;

async function fetchTasks() {
    try {
        console.log('Fetching tasks from API...');
        const response = await fetch('/TeamProjectManage/public/index.php/api/mylist');
        console.log('API Response status:', response.status);
        
        if (!response.ok) {
            const errorText = await response.text();
            console.error('API Error:', errorText);
            throw new Error('Failed to fetch');
        }
        
        tasks = await response.json();
        console.log(`Loaded ${tasks.length} tasks:`, tasks);
        
        currentView === 'kanban' ? renderKanban() : renderList();
    } catch (error) {
        console.error('Error fetching tasks:', error);
        alert('Failed to load tasks. Check console for details.');
        tasks = [];
        currentView === 'kanban' ? renderKanban() : renderList();
    }
}

async function createTask() {
    const form = document.getElementById('createTaskForm');
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    
    const taskData = {
        title: document.getElementById('newTitle').value,
        description: document.getElementById('newDescription').value,
        priority: document.getElementById('newPriority').value,
        dueDate: document.getElementById('newDueDate').value,
        status: document.getElementById('newStatus').value
    };
    
    try {
        const response = await fetch('/TeamProjectManage/public/index.php/api/mylist', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(taskData)
        });
        
        if (!response.ok) throw new Error('Failed to create');
        const result = await response.json();
        
        if (result.success) {
            bootstrap.Modal.getInstance(document.getElementById('createTaskModal')).hide();
            form.reset();
            await fetchTasks();
            showSuccess('Task created successfully!');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Failed to create task');
    }
}

async function saveTask() {
    const id = parseInt(document.getElementById('editId').value);
    const taskData = {
        id: id,
        title: document.getElementById('editTitle').value,
        description: document.getElementById('editDescription').value,
        priority: document.getElementById('editPriority').value,
        dueDate: document.getElementById('editDueDate').value,
        status: document.getElementById('editStatus').value
    };
    
    try {
        const response = await fetch('/TeamProjectManage/public/index.php/api/mylist', {
            method: 'PUT',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(taskData)
        });
        
        if (!response.ok) throw new Error('Failed to update');
        const result = await response.json();
        
        if (result.success) {
            bootstrap.Modal.getInstance(document.getElementById('editTaskModal')).hide();
            await fetchTasks();
            showSuccess('Task updated successfully!');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Failed to update task');
    }
}

async function deleteTask(taskId) {
    if (!confirm('Are you sure you want to delete this task?')) return;
    
    try {
        const response = await fetch('/TeamProjectManage/public/index.php/api/mylist', {
            method: 'DELETE',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({id: taskId})
        });
        
        if (!response.ok) throw new Error('Failed to delete');
        const result = await response.json();
        
        if (result.success) {
            await fetchTasks();
            showSuccess('Task deleted successfully!');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Failed to delete task');
    }
}

async function updateTaskStatus(taskId, newStatus) {
    try {
        console.log(`Calling API to update task ${taskId} to status ${newStatus}`);
        
        const response = await fetch('/TeamProjectManage/public/index.php/api/mylist', {
            method: 'PUT',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                id: taskId,
                status: newStatus
            })
        });
        
        if (!response.ok) {
            console.error('API response not OK:', response.status);
            throw new Error('Failed to update status');
        }
        
        const result = await response.json();
        console.log('API response:', result);
        
        if (result.success) {
            console.log('Task status updated successfully in database');
            return true;
        } else {
            console.error('API returned success=false');
            return false;
        }
    } catch (error) {
        console.error('Error updating task status:', error);
        alert('Failed to move task - check console for details');
        return false;
    }
}

// ui toast
function showSuccess(message) {
    const toast = document.getElementById('successToast');
    document.getElementById('toastMessage').textContent = message;
    toast.style.display = 'flex';
    toast.classList.add('show');
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => {
            toast.style.display = 'none';
        }, 300);
    }, 3000);
}

function formatDate(dateStr) {
    if (!dateStr) return 'No deadline';
    const d = new Date(dateStr);
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    return `${d.getDate()} ${months[d.getMonth()]}`;
}

function getDeadlineStatus(dateStr) {
    if (!dateStr) return { class: '', text: '', icon: '' };
    
    const dueDate = new Date(dateStr);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    dueDate.setHours(0, 0, 0, 0);
    
    const diffTime = dueDate - today;
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    if (diffDays < 0) {
        return { 
            class: 'deadline-overdue', 
            text: `Overdue by ${Math.abs(diffDays)} day${Math.abs(diffDays) !== 1 ? 's' : ''}`,
            icon: 'fas fa-exclamation-triangle'
        };
    } else if (diffDays === 0) {
        return { 
            class: 'deadline-today', 
            text: 'Due today!',
            icon: 'fas fa-clock'
        };
    } else if (diffDays === 1) {
        return { 
            class: 'deadline-tomorrow', 
            text: 'Due tomorrow',
            icon: 'fas fa-calendar-day'
        };
    } else if (diffDays <= 3) {
// 2-3 days 
        return { 
            class: 'deadline-soon', 
            text: `Due in ${diffDays} days`,
            icon: 'far fa-calendar'
        };
    } else {
        return { 
            class: 'deadline-normal', 
            text: '',
            icon: 'far fa-calendar'
        };
    }
}

function createTaskCard(task) {
    const priorityIcon = (task.priority === 'critical' || task.priority === 'high') ? 
        '<i class="fas fa-flag text-danger"></i>' : 
        (task.priority === 'medium') ? '<i class="fas fa-flag text-warning"></i>' : 
        '<i class="fas fa-flag text-success"></i>';
    
    const dueDate = task.due_date || task.dueDate || '';
    const deadlineStatus = getDeadlineStatus(dueDate);
    
    return `
        <div class="task-card" 
             draggable="true" 
             data-task-id="${task.id}"
             ondragstart="handleDragStart(event, ${task.id})"
             ondragend="handleDragEnd(event)">
            
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h6 class="task-title mb-0 flex-grow-1">${task.title}</h6>
                ${priorityIcon}
            </div>
            ${task.description ? `<p class="text-muted small mb-2">${task.description}</p>` : ''}
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="d-flex flex-column gap-1 small">
                    <span class="text-muted">
                        <i class="${deadlineStatus.icon} me-1"></i>${formatDate(dueDate)}
                    </span>
                    ${deadlineStatus.text ? `<span class="deadline-badge ${deadlineStatus.class}">
                        <i class="fas fa-circle me-1"></i>${deadlineStatus.text}
                    </span>` : ''}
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
        '<div class="empty-state"><i class="fas fa-inbox"></i><p>No tasks</p></div>';
    
    document.getElementById('progressColumn').innerHTML = progressTasks.length ? 
        progressTasks.map(createTaskCard).join('') : 
        '<div class="empty-state"><i class="fas fa-inbox"></i><p>No tasks</p></div>';
    
    document.getElementById('doneColumn').innerHTML = doneTasks.length ? 
        doneTasks.map(createTaskCard).join('') : 
        '<div class="empty-state"><i class="fas fa-inbox"></i><p>No tasks</p></div>';
    
    document.getElementById('todoCount').textContent = todoTasks.length;
    document.getElementById('progressCount').textContent = progressTasks.length;
    document.getElementById('doneCount').textContent = doneTasks.length;
    
    setupDropZones();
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
                <div class="kanban-header ${status.class} p-3" style="border-radius: 8px;">
                    <span>${status.label}</span>
                    <span class="count-badge">${statusTasks.length}</span>
                </div>
                <div class="mt-3">
                    ${statusTasks.length ? 
                        statusTasks.map(t => createTaskCard(t).replace(/draggable="true".*?ondragend="[^"]*"/, '')).join('') : 
                        '<div class="empty-state"><i class="fas fa-inbox"></i><p>No tasks</p></div>'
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

function handleDragStart(event, taskId) {
    draggedTaskId = taskId;
    event.target.classList.add('dragging');
    console.log('Drag started for task:', taskId);
}

function handleDragEnd(event) {
    event.target.classList.remove('dragging');
    console.log('Drag ended for task:', draggedTaskId);
}

function setupDropZones() {
    const columns = document.querySelectorAll('.kanban-column');
    columns.forEach(column => {
        const newColumn = column.cloneNode(true);
        column.parentNode.replaceChild(newColumn, column);
    });
    
    const freshColumns = document.querySelectorAll('.kanban-column');
    
    freshColumns.forEach(column => {
        column.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('drag-over');
        });
        
        column.addEventListener('dragleave', function(e) {
            const rect = this.getBoundingClientRect();
            if (e.clientX < rect.left || e.clientX >= rect.right ||
                e.clientY < rect.top || e.clientY >= rect.bottom) {
                this.classList.remove('drag-over');
            }
        });
        
        column.addEventListener('drop', async function(e) {
            e.preventDefault();
            e.stopPropagation();
            this.classList.remove('drag-over');
            
            if (!draggedTaskId) {
                console.log('No dragged task ID');
                return;
            }
            
            const newStatus = this.dataset.status;
            const task = tasks.find(t => t.id == draggedTaskId);
            
            console.log(`Drop detected: Task ${draggedTaskId} to column ${newStatus}`);
            
            if (!task) {
                console.error('Task not found:', draggedTaskId);
                draggedTaskId = null;
                return;
            }
            
            if (task.status === newStatus) {
                console.log('Same status, no update needed');
                draggedTaskId = null;
                return;
            }
            
            const oldStatus = task.status;
            console.log(`Moving task ${draggedTaskId} from ${oldStatus} to ${newStatus}`);
            
           
            task.status = newStatus;
            
            
            renderKanban();
            
// uodate db
    const success = await updateTaskStatus(draggedTaskId, newStatus);
            
        if (success) {
            const statusName = newStatus === 'todo' ? 'To Do' : newStatus === 'progress' ? 'In Progress' : 'Done';
            showSuccess(`Task moved to ${statusName}!`);
        } else {
            task.status = oldStatus;
            renderKanban();
            alert('Failed to update task in database');
        }
        draggedTaskId = null;
        });
    });
    
    console.log('Drop zones setup complete on', freshColumns.length, 'columns');
}

function openEditModal(taskId) {
    const task = tasks.find(t => t.id == taskId);
    if (!task) return;
    
    document.getElementById('editId').value = task.id;
    document.getElementById('editTitle').value = task.title;
    document.getElementById('editDescription').value = task.description || '';
    document.getElementById('editPriority').value = task.priority;
    document.getElementById('editDueDate').value = task.due_date || task.dueDate || '';
    document.getElementById('editStatus').value = task.status;
    
    new bootstrap.Modal(document.getElementById('editTaskModal')).show();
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

fetchTasks();
</script>
</body>
</html>
