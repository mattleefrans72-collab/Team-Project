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
body { font-family: 'Poppins', sans-serif; background-color: #f5f5f5; }
.task-card {
    background: white;
    border-radius: 8px;
    border: 1px solid #e0e0e0;
    padding: 16px;
    margin-bottom: 12px;
    transition: all 0.2s;
    cursor: pointer;
}
.task-card:hover { box-shadow: 0 4px 8px rgba(0,0,0,0.1); transform: translateY(-2px); }
.priority-critical { background: #fee; color: #c00; border: 1px solid #fcc; padding: 4px 8px; border-radius: 12px; font-size: 0.75rem; }
.priority-high { background: #fff3e0; color: #e65100; border: 1px solid #ffe0b2; padding: 4px 8px; border-radius: 12px; font-size: 0.75rem; }
.priority-medium { background: #fff9c4; color: #f57f17; border: 1px solid #fff59d; padding: 4px 8px; border-radius: 12px; font-size: 0.75rem; }
.priority-low { background: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; padding: 4px 8px; border-radius: 12px; font-size: 0.75rem; }
.kanban-column { background-color: #fafafa; border-radius: 8px; padding: 16px; min-height: 400px; }
.kanban-header { font-weight: 600; margin-bottom: 16px; padding-bottom: 8px; border-bottom: 3px solid; }
.kanban-todo { border-color: #2196f3; }
.kanban-progress { border-color: #ff9800; }
.kanban-done { border-color: #4caf50; }
.success-toast {
    position: fixed; top: 80px; right: 20px; background: white; padding: 16px 24px;
    border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); border-left: 4px solid #4caf50;
    display: none; z-index: 9999; animation: slideIn 0.3s ease;
}
.success-toast.show { display: flex; align-items: center; gap: 12px; }
@keyframes slideIn {
    from { transform: translateX(400px); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}
</style>
</head>
<body>

<div class="success-toast" id="successToast">
    <i class="fas fa-check-circle" style="color: #4caf50; font-size: 24px;"></i>
    <span id="toastMessage"></span>
</div>

<?php view('partials/nav.php') ?>

<div class="main-content">
<nav class="navbar bg-light px-4">
<div class="container-fluid">
<button class="sidebar-toggle-inline me-3"><i class="fas fa-bars"></i></button>
</div>
</nav>

<div class="container-fluid p-4">
    
<div class="card mb-4">
 <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0"><i class="fas fa-clipboard-list me-2"></i>My Personal Tasks</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#taskModal" onclick="openCreateModal()">
                <i class="fas fa-plus me-2"></i>New Task
    </button>
</div>
            
       
 <div class="row g-3 mb-3">
    <div class="col-md-3">
    <div class="card border-primary">
    <div class="card-body">
    <div class="d-flex justify-content-between">
    <div>
        <h6 class="text-muted mb-0">To Do</h6>
        <h3 class="mb-0"><?= $stats['todo'] ?? 0 ?></h3>
    </div>
        <div class="text-primary" style="font-size: 2rem;"><i class="fas fa-circle-notch"></i></div>
            </div>
        </div>
            </div>
</div>
  <div class="col-md-3">
    <div class="card border-warning">
         <div class="card-body">
             <div class="d-flex justify-content-between">
                <div>
                <h6 class="text-muted mb-0">In Progress</h6>
                <h3 class="mb-0"><?= $stats['progress'] ?? 0 ?></h3>
                </div>
            <div class="text-warning" style="font-size: 2rem;"><i class="fas fa-spinner"></i></div>
        </div>
    </div>
</div>
  </div>
     <div class="col-md-3">
         <div class="card border-success">
             <div class="card-body">
                 <div class="d-flex justify-content-between">
                 <div>
                 <h6 class="text-muted mb-0">Done</h6>
                 <h3 class="mb-0"><?= $stats['done'] ?? 0 ?></h3>
                 </div>
             <div class="text-success" style="font-size: 2rem;"><i class="fas fa-check-circle"></i></div>
        </div>
        </div>
    </div>
</div>

     <div class="col-md-3">
        <div class="card border-info">
            <div class="card-body">
            <div class="d-flex justify-content-between">
                <div>
                    <h6 class="text-muted mb-0">This Week</h6>
                    <h3 class="mb-0"><?= $stats['completed_week'] ?? 0 ?></h3>
                </div>
            <div class="text-info" style="font-size: 2rem;"><i class="fas fa-chart-line"></i></div>
            </div>
        </div>
    </div>
 </div>
</div>
     
     <div class="row g-3">
        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text" class="form-control" id="searchInput" placeholder="Search tasks...">
            </div>
        </div>
        <div class="col-md-3">
            <select class="form-select" id="priorityFilter">
                <option value="all">All Priorities</option>
                <option value="critical">Critical</option>
                <option value="high">High</option>
                <option value="medium">Medium</option>
                <option value="low">Low</option>
            </select>
        </div>
    </div>
</div>
</div>
    
 
    <div class="row g-3">
    <div class="col-lg-4">
       <div class="kanban-column">
        <div class="kanban-header kanban-todo">
            <i class="fas fa-circle-notch me-2"></i>To Do
            <span class="badge bg-primary ms-2" id="todoCount">0</span>
                </div>
                <div id="todoColumn"></div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="kanban-column">
                <div class="kanban-header kanban-progress">
                    <i class="fas fa-spinner me-2"></i>In Progress
                    <span class="badge bg-warning ms-2" id="progressCount">0</span>
                </div>
                <div id="progressColumn"></div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="kanban-column">
                <div class="kanban-header kanban-done">
                    <i class="fas fa-check-circle me-2"></i>Done
                    <span class="badge bg-success ms-2" id="doneCount">0</span>
                </div>
                <div id="doneColumn"></div>
            </div>
        </div>
    </div>
</div>
</div>


<div class="modal fade" id="taskModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTitle">Create New Task</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="taskForm" onsubmit="saveTask(event)">
                <div class="modal-body">
                    <input type="hidden" name="task_id" id="taskId">
                    <input type="hidden" name="action" id="formAction" value="create">
                    
                    <div class="mb-3">
                        <label for="taskTitle" class="form-label">Title *</label>
                        <input type="text" class="form-control" name="title" id="taskTitle" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="taskDescription" class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="taskDescription" rows="3"></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="taskStatus" class="form-label">Status</label>
                            <select class="form-select" name="status" id="taskStatus">
                                <option value="todo">To Do</option>
                                <option value="progress">In Progress</option>
                                <option value="done">Done</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="taskPriority" class="form-label">Priority</label>
                            <select class="form-select" name="priority" id="taskPriority">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                                <option value="critical">Critical</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="taskDueDate" class="form-label">Due Date</label>
                        <input type="date" class="form-control" name="due_date" id="taskDueDate">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Task</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
<script>

let tasks = <?= json_encode($tasks ?? []) ?>;
let searchTerm = '';
let filterPriority = 'all';

document.addEventListener('DOMContentLoaded', function() {
    renderKanban();
    
    document.getElementById('searchInput').addEventListener('input', (e) => {
        searchTerm = e.target.value.toLowerCase();
        renderKanban();
    });
    
    document.getElementById('priorityFilter').addEventListener('change', (e) => {
        filterPriority = e.target.value;
        renderKanban();
    });
});

function renderKanban() {
    const filtered = tasks.filter(t => {
        const matchSearch = t.title.toLowerCase().includes(searchTerm) || 
                           (t.description && t.description.toLowerCase().includes(searchTerm));
        const matchPriority = filterPriority === 'all' || t.priority === filterPriority;
        return matchSearch && matchPriority;
    });
    
    const todo = filtered.filter(t => t.status === 'todo');
    const progress = filtered.filter(t => t.status === 'progress');
    const done = filtered.filter(t => t.status === 'done');
    
    document.getElementById('todoColumn').innerHTML = todo.length ? 
        todo.map(createCard).join('') : 
        '<p class="text-center text-muted py-5">No tasks</p>';
    
    document.getElementById('progressColumn').innerHTML = progress.length ? 
        progress.map(createCard).join('') : 
        '<p class="text-center text-muted py-5">No tasks</p>';
    
    document.getElementById('doneColumn').innerHTML = done.length ? 
        done.map(createCard).join('') : 
        '<p class="text-center text-muted py-5">No tasks</p>';
    
    document.getElementById('todoCount').textContent = todo.length;
    document.getElementById('progressCount').textContent = progress.length;
    document.getElementById('doneCount').textContent = done.length;
}

function createCard(task) {
    const icon = task.priority === 'critical' || task.priority === 'high' ? 
        '<i class="fas fa-flag text-danger"></i>' : 
        task.priority === 'medium' ? '<i class="fas fa-flag text-warning"></i>' : 
        '<i class="fas fa-flag text-success"></i>';
    
    return `
        <div class="task-card" onclick='openEditModal(${JSON.stringify(task)})'>
            <div class="d-flex justify-content-between mb-2">
                <h6 class="task-title mb-0">${escapeHtml(task.title)}</h6>
                ${icon}
            </div>
            <p class="text-muted small mb-3">${escapeHtml(task.description || 'No description')}</p>
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    <i class="far fa-calendar me-1"></i>${task.due_date || 'No date'}
                </small>
                <span class="priority-${task.priority}">${task.priority}</span>
            </div>
            <div class="mt-2" onclick="event.stopPropagation()">
                <button class="btn btn-sm btn-outline-danger" onclick="deleteTask(${task.id})">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </div>
        </div>
    `;
}

function openCreateModal() {
    document.getElementById('modalTitle').textContent = 'Create New Task';
    document.getElementById('taskForm').reset();
    document.getElementById('taskId').value = '';
    document.getElementById('formAction').value = 'create';
}

function openEditModal(task) {
    document.getElementById('modalTitle').textContent = 'Edit Task';
    document.getElementById('taskId').value = task.id;
    document.getElementById('formAction').value = 'update';
    document.getElementById('taskTitle').value = task.title;
    document.getElementById('taskDescription').value = task.description || '';
    document.getElementById('taskStatus').value = task.status;
    document.getElementById('taskPriority').value = task.priority;
    document.getElementById('taskDueDate').value = task.due_date || '';
    
    new bootstrap.Modal(document.getElementById('taskModal')).show();
}

async function saveTask(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    
    try {
        const response = await fetch('/mylist', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast('Task saved successfully!');
            bootstrap.Modal.getInstance(document.getElementById('taskModal')).hide();
            setTimeout(() => location.reload(), 1000);
        } else {
            alert('Error: ' + data.message);
        }
    } catch (error) {
        alert('Error saving task');
        console.error(error);
    }
}

async function deleteTask(taskId) {
    if (!confirm('Delete this task permanently?')) return;
    
    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('task_id', taskId);
    
    try {
        const response = await fetch('/mylist', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast('Task deleted successfully!');
            setTimeout(() => location.reload(), 1000);
        }
    } catch (error) {
        alert('Error deleting task');
    }
}

function showToast(message) {
    const toast = document.getElementById('successToast');
    document.getElementById('toastMessage').textContent = message;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3000);
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>
</body>
</html>
