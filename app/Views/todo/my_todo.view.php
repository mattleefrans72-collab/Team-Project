<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My Todo - Assigned Tasks</title>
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
    cursor: grab;
}

.task-card:active {
    cursor: grabbing;
}

.task-card.dragging {
    opacity: 0.5;
    transform: scale(0.95);
}

.task-card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.task-card .task-header {
    display: flex;
    justify-content: space-between;
    align-items: start;
    margin-bottom: 8px;
}

.task-card .task-title {
    font-weight: 600;
    flex: 1;
}

.task-card .project-badge {
    display: inline-block;
    padding: 4px 10px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
    margin-bottom: 8px;
}

.task-card .deadline-badge {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 500;
}

.deadline-overdue {
    background: #fee2e2;
    color: #991b1b;
}

.deadline-urgent {
    background: #fef3c7;
    color: #92400e;
}

.deadline-normal {
    background: #e0f2fe;
    color: #075985;
}

.priority-badge {
    font-size: 0.75rem;
    padding: 4px 8px;
    border-radius: 12px;
    font-weight: 600;
}

.priority-critical {
    background-color: #fee;
    color: #c00;
    border: 1px solid #fcc;
    animation: pulse 2s infinite;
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

@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.7;
    }
}

.kanban-column {
    background-color: #fafafa;
    border-radius: 8px;
    padding: 16px;
    min-height: 500px;
    transition: background-color 0.2s;
}

.kanban-column.drag-over {
    background-color: #e3f2fd;
    border: 2px dashed #2196f3;
}

.kanban-header {
    font-weight: 600;
    margin-bottom: 16px;
    padding-bottom: 8px;
    border-bottom: 3px solid;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.kanban-todo { border-color: #2196f3; }
.kanban-progress { border-color: #ff9800; }
.kanban-done { border-color: #4caf50; }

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
}

.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #999;
}

.empty-state i {
    font-size: 3rem;
    margin-bottom: 12px;
    opacity: 0.3;
}

.info-banner {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 16px 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.info-banner i {
    font-size: 1.5rem;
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
</style>
</head>
<body>


<div class="success-toast" id="successToast">
    <i class="fas fa-check-circle"></i>
    <span id="toastMessage">Task status updated!</span>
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
                    <h5 class="mb-0">My Assigned Tasks</h5>
                    <small class="text-muted">Tasks assigned to you by your team leader</small>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid p-4">
        
      
        <div class="info-banner">
            <i class="fas fa-info-circle"></i>
            <div>
                <strong>Drag tasks between columns to update their status.</strong>
                <div class="small">You can move tasks, but cannot edit or delete them. Contact your team leader for changes.</div>
            </div>
        </div>

          <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h1 class="mb-0">My Todo</h1>
                    <div class="d-flex gap-2 align-items-center">
                        <span class="text-muted small">
                            <i class="fas fa-tasks me-1"></i>
                            <span id="totalTasks">0</span> tasks assigned
                        </span>
                    </div>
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
                            <span class="input-group-text"><i class="fas fa-folder"></i></span>
                            <select class="form-select" id="projectFilter">
                                <option value="all">All Projects</option>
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
                    <div class="kanban-column" data-status="todo">
                        <div class="kanban-header kanban-todo">
                            <span><i class="fas fa-circle-notch me-2"></i>Not Started</span>
                            <span class="count-badge" id="todoCount">0</span>
                        </div>
                        <div id="todoColumn"></div>
                    </div>
                </div>
                
          
                <div class="col-lg-4 col-md-12">
                    <div class="kanban-column" data-status="progress">
                        <div class="kanban-header kanban-progress">
                            <span><i class="fas fa-spinner me-2"></i>In Progress</span>
                            <span class="count-badge" id="progressCount">0</span>
                        </div>
                        <div id="progressColumn"></div>
                    </div>
                </div>
         
                <div class="col-lg-4 col-md-12">
                    <div class="kanban-column" data-status="done">
                        <div class="kanban-header kanban-done">
                            <span><i class="fas fa-check-circle me-2"></i>Done</span>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
<?php requireModule(['nav']) ?>

<script>

const employeeProjects = ['Website Redesign', 'Mobile App Development', 'API Integration'];

let tasks = [
    {
        id: 1,
        title: 'Update homepage layout',
        description: 'Implement new design from Figma',
        status: 'todo',
        priority: 'high',
        dueDate: '2025-02-12',
        project: 'Website Redesign',
        assignedBy: 'Sarah Johnson'
    },
    {
        id: 2,
        title: 'Fix login authentication bug',
        description: 'Users report session timeout issues',
        status: 'todo',
        priority: 'critical',
        dueDate: '2025-02-11',
        project: 'Website Redesign',
        assignedBy: 'Sarah Johnson'
    },
    {
        id: 3,
        title: 'Implement user profile screen',
        description: 'Create UI for user settings',
        status: 'progress',
        priority: 'medium',
        dueDate: '2025-02-15',
        project: 'Mobile App Development',
        assignedBy: 'Sarah Johnson'
    },
    {
        id: 4,
        title: 'Connect payment gateway',
        description: 'Integrate Stripe API for payments',
        status: 'progress',
        priority: 'high',
        dueDate: '2025-02-14',
        project: 'API Integration',
        assignedBy: 'Sarah Johnson'
    },
    {
        id: 5,
        title: 'Write API documentation',
        description: 'Document all endpoints',
        status: 'done',
        priority: 'medium',
        dueDate: '2025-02-10',
        project: 'API Integration',
        assignedBy: 'Sarah Johnson'
    },
    {
        id: 6,
        title: 'Setup mobile navigation',
        description: 'Implement bottom tab navigation',
        status: 'todo',
        priority: 'medium',
        dueDate: '2025-02-20',
        project: 'Mobile App Development',
        assignedBy: 'Sarah Johnson'
    }
];

let currentView = 'kanban';
let searchTerm = '';
let filterProject = 'all';
let draggedTaskId = null;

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
    return `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
}

function getDaysUntilDue(dateStr) {
    if (!dateStr) return 999;
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const dueDate = new Date(dateStr);
    dueDate.setHours(0, 0, 0, 0);
    const diffTime = dueDate - today;
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    return diffDays;
}

function getDeadlineInfo(dueDate) {
    const daysUntil = getDaysUntilDue(dueDate);
    
    if (daysUntil < 0) {
        return {
            class: 'deadline-overdue',
            icon: 'fas fa-exclamation-triangle',
            text: `Overdue by ${Math.abs(daysUntil)} day${Math.abs(daysUntil) > 1 ? 's' : ''}`
        };
    } else if (daysUntil === 0) {
        return {
            class: 'deadline-urgent',
            icon: 'fas fa-clock',
            text: 'Due today!'
        };
    } else if (daysUntil <= 2) {
        return {
            class: 'deadline-urgent',
            icon: 'fas fa-clock',
            text: `Due in ${daysUntil} day${daysUntil > 1 ? 's' : ''}`
        };
    } else {
        return {
            class: 'deadline-normal',
            icon: 'far fa-calendar',
            text: `Due ${formatDate(dueDate)}`
        };
    }
}


function createTaskCard(task) {
    const deadlineInfo = getDeadlineInfo(task.dueDate);
    
    const priorityWarning = task.priority === 'critical' ? 
        '<i class="fas fa-flag text-danger" title="Critical Priority"></i>' : 
        task.priority === 'high' ? 
        '<i class="fas fa-flag text-warning" title="High Priority"></i>' : '';
    
    return `
        <div class="task-card" 
             draggable="true" 
             data-task-id="${task.id}"
             ondragstart="handleDragStart(event, ${task.id})"
             ondragend="handleDragEnd(event)">
            
            <div class="project-badge">
                <i class="fas fa-folder me-1"></i>${task.project}
            </div>
            
            <div class="task-header">
                <h6 class="task-title mb-0">${task.title}</h6>
                ${priorityWarning}
            </div>
            
            ${task.description ? `<p class="text-muted small mb-2">${task.description}</p>` : ''}
            
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="deadline-badge ${deadlineInfo.class}">
                    <i class="${deadlineInfo.icon}"></i>
                    <span>${deadlineInfo.text}</span>
                </div>
                <span class="priority-badge priority-${task.priority}">${task.priority}</span>
            </div>
            
            <div class="text-muted small">
                <i class="fas fa-user me-1"></i>Assigned by ${task.assignedBy}
            </div>
        </div>
    `;
}

function getFilteredTasks() {
    return tasks.filter(task => {
        const matchesSearch = task.title.toLowerCase().includes(searchTerm.toLowerCase()) ||
                            (task.description && task.description.toLowerCase().includes(searchTerm.toLowerCase()));
        const matchesProject = filterProject === 'all' || task.project === filterProject;
        return matchesSearch && matchesProject;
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
    document.getElementById('totalTasks').textContent = tasks.length;
}


function renderList() {
    const filteredTasks = getFilteredTasks();
    
    const statuses = [
        { id: 'todo', label: 'Not Started', class: 'kanban-todo' },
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
}

function handleDragEnd(event) {
    event.target.classList.remove('dragging');
    draggedTaskId = null;
}

function setupDropZones() {
    const columns = document.querySelectorAll('.kanban-column');
    
    columns.forEach(column => {
        column.addEventListener('dragover', (e) => {
            e.preventDefault();
            column.classList.add('drag-over');
        });
        
        column.addEventListener('dragleave', (e) => {
            column.classList.remove('drag-over');
        });
        
        column.addEventListener('drop', (e) => {
            e.preventDefault();
            column.classList.remove('drag-over');
            
            const newStatus = column.dataset.status;
            const task = tasks.find(t => t.id === draggedTaskId);
            
            if (task && task.status !== newStatus) {
                const oldStatus = task.status;
                task.status = newStatus;
                
               
                
                renderKanban();
                showSuccess(`Task moved to ${newStatus === 'todo' ? 'Not Started' : newStatus === 'progress' ? 'In Progress' : 'Done'}!`);
            }
        });
    });
}


function fillProjectFilter() {
    const select = document.getElementById('projectFilter');
    select.innerHTML = '<option value="all">All Projects</option>' + 
        employeeProjects.map(p => `<option value="${p}">${p}</option>`).join('');
}

document.getElementById('kanbanBtn').addEventListener('click', () => switchView('kanban'));
document.getElementById('listBtn').addEventListener('click', () => switchView('list'));

document.getElementById('searchInput').addEventListener('input', (e) => {
    searchTerm = e.target.value;
    currentView === 'kanban' ? renderKanban() : renderList();
});

document.getElementById('projectFilter').addEventListener('change', (e) => {
    filterProject = e.target.value;
    currentView === 'kanban' ? renderKanban() : renderList();
});

fillProjectFilter();
renderKanban();
setupDropZones();
</script>
</body>
</html>
