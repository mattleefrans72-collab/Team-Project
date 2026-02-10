<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Team Leader Dashboard - Make-It-All</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="\..\TeamProjectManage/public/style/mytodo/todo.view.css">
  <link rel="stylesheet" href="\..\TeamProjectManage/public/style/nav.css">

  <style>
    :root{
      --mi-bg: #f6f7fb;
      --mi-card: #ffffff;
      --mi-text: #111827;
      --mi-muted: #6b7280;
      --mi-border: rgba(17,24,39,0.08);
      --mi-shadow: 0 10px 25px rgba(17,24,39,0.08);
      --mi-shadow-soft: 0 6px 18px rgba(17,24,39,0.08);
      --mi-radius: 16px;
      --mi-radius-sm: 12px;
      --mi-brand-1: #667eea;
      --mi-brand-2: #764ba2;
    }

    body{
      font-family: Poppins, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
      background: var(--mi-bg);
      color: var(--mi-text);
    }

    .page-shell{ padding: 18px 18px 28px; }

    .topbar{
      background: rgba(255,255,255,0.65);
      backdrop-filter: blur(8px);
      border: 1px solid var(--mi-border);
      border-radius: var(--mi-radius);
      box-shadow: var(--mi-shadow-soft);
    }

    .brand-pill{
      width: 44px; height: 44px;
      border-radius: 14px;
      background: linear-gradient(135deg, var(--mi-brand-1) 0%, var(--mi-brand-2) 100%);
      display:flex; align-items:center; justify-content:center;
      color: white;
      box-shadow: 0 10px 25px rgba(102,126,234,0.25);
    }

    .hero-title{ font-weight: 700; letter-spacing: -0.2px; }

    .soft-card{
      background: var(--mi-card);
      border: 1px solid var(--mi-border);
      border-radius: var(--mi-radius);
      box-shadow: var(--mi-shadow-soft);
    }

    .stat-card{
      background: var(--mi-card);
      border: 1px solid var(--mi-border);
      border-radius: var(--mi-radius);
      padding: 18px;
      box-shadow: var(--mi-shadow-soft);
      transition: transform 160ms ease, box-shadow 160ms ease;
      height: 100%;
    }
    .stat-card:hover{ transform: translateY(-2px); box-shadow: var(--mi-shadow); }

    .stat-icon{
      width: 46px; height: 46px;
      border-radius: 14px;
      display:flex; align-items:center; justify-content:center;
      color: #fff;
      background: linear-gradient(135deg, var(--mi-brand-1) 0%, var(--mi-brand-2) 100%);
    }
    .stat-label{ color: var(--mi-muted); font-size: .82rem; text-transform: uppercase; letter-spacing: .06em; }
    .stat-number{ font-size: 1.9rem; font-weight: 700; margin: 6px 0; }

    .chip{
      border: 1px solid var(--mi-border);
      background: rgba(255,255,255,0.7);
      border-radius: 999px;
      padding: 6px 10px;
      display: inline-flex;
      gap: 8px;
      align-items: center;
      color: var(--mi-muted);
      font-size: .85rem;
    }

    .mini-link{ color: var(--mi-muted); text-decoration: none; }
    .mini-link:hover{ color: var(--mi-text); }

    .workload-bar{
      height: 10px;
      background: rgba(17,24,39,0.08);
      border-radius: 999px;
      overflow: hidden;
    }
    .workload-fill{
      height: 100%;
      background: linear-gradient(90deg, var(--mi-brand-1) 0%, var(--mi-brand-2) 100%);
      transition: width 220ms ease;
      border-radius: 999px;
    }
    .workload-fill.overloaded{ background: linear-gradient(90deg, #ef4444 0%, #f97316 100%); }

    .avatar{
      width: 38px; height: 38px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--mi-brand-1) 0%, var(--mi-brand-2) 100%);
      display:flex; align-items:center; justify-content:center;
      color: white;
      font-weight: 700;
      font-size: .85rem;
      flex: 0 0 auto;
    }

    .table thead th{ font-size: .82rem; text-transform: uppercase; letter-spacing: .06em; color: var(--mi-muted); }
    .table td{ vertical-align: middle; }

    .badge-status{
      padding: 6px 10px;
      border-radius: 999px;
      font-size: .75rem;
      font-weight: 600;
      border: 1px solid rgba(17,24,39,0.08);
    }
    .badge-todo{ background: #eef2ff; color: #3730a3; }
    .badge-progress{ background: #fff7ed; color: #9a3412; }
    .badge-review{ background: #f5f3ff; color: #5b21b6; }
    .badge-done{ background: #ecfdf5; color: #065f46; }

    .priority-pill{
      padding: 5px 10px;
      border-radius: 999px;
      font-size: .75rem;
      font-weight: 700;
      border: 1px solid rgba(17,24,39,0.08);
      text-transform: capitalize;
    }
    .priority-critical{ background: #fef2f2; color: #b91c1c; }
    .priority-high{ background: #fff7ed; color: #9a3412; }
    .priority-medium{ background: #eff6ff; color: #1d4ed8; }
    .priority-low{ background: #f0fdf4; color: #166534; }

    .action-btn{
      width: 34px; height: 34px;
      border-radius: 10px;
      border: 1px solid rgba(17,24,39,0.08);
      background: white;
      color: #374151;
      display:inline-flex; align-items:center; justify-content:center;
      transition: transform 160ms ease, background 160ms ease;
    }
    .action-btn:hover{ transform: translateY(-1px); background: #f9fafb; }

    .empty-state{
      padding: 34px 18px;
      text-align: center;
      color: var(--mi-muted);
    }

    .modal-content{ border-radius: 18px; border: 0; }
    .modal-header{
      background: linear-gradient(135deg, var(--mi-brand-1) 0%, var(--mi-brand-2) 100%);
      color: #fff;
      border-top-left-radius: 18px;
      border-top-right-radius: 18px;
    }
  </style>
</head>
<body>

<?php view('partials/nav.php') ?>

<div class="main-content" id="mainContent">
  <div class="page-shell">

    <div class="topbar p-3 p-md-4 mb-4">
      <div class="d-flex flex-wrap gap-3 align-items-center justify-content-between">

        <div class="d-flex align-items-center gap-3">
          <button class="sidebar-toggle-inline" id="sidebarToggleInline" aria-label="Toggle sidebar">
            <i class="fas fa-bars"></i>
          </button>

          <div class="brand-pill">
            <i class="fa-solid fa-layer-group"></i>
          </div>

          <div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <h4 class="mb-0 hero-title">Team Leader Dashboard</h4>
              <span class="chip"><i class="fa-solid fa-sparkles"></i><span id="chipSummary">Loading summary…</span></span>
            </div>
            <div class="text-muted small">Welcome back, <span id="leaderName">Sarah Johnson</span></div>
          </div>
        </div>

        <div class="d-flex gap-2">
          <button class="btn btn-outline-secondary" id="btnQuickReview" type="button">
            <i class="fa-regular fa-circle-check me-2"></i>Review
          </button>
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTaskModal" type="button">
            <i class="fas fa-plus me-2"></i>Create Task
          </button>
        </div>

      </div>
    </div>

    <div class="row g-4 mb-4">
      <div class="col-xl-3 col-md-6">
        <div class="stat-card">
          <div class="d-flex align-items-start justify-content-between">
            <div>
              <div class="stat-label">Active Tasks</div>
              <div class="stat-number" id="statActive">0</div>
              <div class="text-muted small" id="statProjects">Across 0 projects</div>
            </div>
            <div class="stat-icon"><i class="fas fa-tasks"></i></div>
          </div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6">
        <div class="stat-card">
          <div class="d-flex align-items-start justify-content-between">
            <div>
              <div class="stat-label">Overdue</div>
              <div class="stat-number text-danger" id="statOverdue">0</div>
              <div class="text-muted small">Needs attention</div>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444 0%, #f97316 100%);"><i class="fas fa-exclamation-circle"></i></div>
          </div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6">
        <div class="stat-card">
          <div class="d-flex align-items-start justify-content-between">
            <div>
              <div class="stat-label">Pending Review</div>
              <div class="stat-number" id="statReview">0</div>
              <div class="text-muted small">Approval queue</div>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #8b5cf6 0%, #4f46e5 100%);"><i class="fas fa-clipboard-check"></i></div>
          </div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6">
        <div class="stat-card">
          <div class="d-flex align-items-start justify-content-between">
            <div>
              <div class="stat-label">Active Members</div>
              <div class="stat-number" id="statMembers">0</div>
              <div class="text-muted small">Shown from workload list</div>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #22c55e 0%, #06b6d4 100%);"><i class="fas fa-users"></i></div>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-4 mb-4">
      <div class="col-xl-7">
        <div class="soft-card p-3 p-md-4 h-100">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <h5 class="mb-0" style="font-weight: 700;">Project Progress</h5>
            <div class="btn-group btn-group-sm" role="group" aria-label="Range">
              <button class="btn btn-outline-secondary active" type="button">This Week</button>
              <button class="btn btn-outline-secondary" type="button">This Month</button>
              <button class="btn btn-outline-secondary" type="button">All Time</button>
            </div>
          </div>
          <canvas id="projectProgressChart" height="90"></canvas>
          <div class="mt-2 small text-muted">Prototype chart. Once DB is wired, this will reflect real task states.</div>
        </div>
      </div>

      <div class="col-xl-5">
        <div class="soft-card p-3 p-md-4 h-100">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="mb-0" style="font-weight: 700;">Workload</h5>
            <a class="mini-link" href="#" id="btnBalance" onclick="return false;"><i class="fa-solid fa-scale-balanced me-2"></i>Balance</a>
          </div>
          <div id="workloadContainer"></div>
        </div>
      </div>
    </div>

    <div class="soft-card">
      <div class="p-3 p-md-4 border-bottom" style="border-color: var(--mi-border) !important;">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
          <div>
            <h5 class="mb-0" style="font-weight: 700;">Tasks</h5>
            <div class="text-muted small">Filter, search, and manage tasks (prototype logic only)</div>
          </div>

          <div class="d-flex flex-wrap gap-2">
            <select class="form-select form-select-sm" id="filterProject" style="min-width: 170px;">
              <option value="all">All Projects</option>
            </select>

            <select class="form-select form-select-sm" id="filterStatus" style="min-width: 160px;">
              <option value="all">All Status</option>
              <option value="todo">To Do</option>
              <option value="progress">In Progress</option>
              <option value="review">Pending Review</option>
              <option value="done">Done</option>
            </select>

            <select class="form-select form-select-sm" id="filterAssignee" style="min-width: 170px;">
              <option value="all">All Assignees</option>
            </select>

            <div class="input-group input-group-sm" style="min-width: 240px;">
              <span class="input-group-text bg-white" style="border-color: var(--mi-border);"><i class="fa-solid fa-magnifying-glass"></i></span>
              <input type="text" class="form-control" id="filterSearch" placeholder="Search title, project, assignee" style="border-color: var(--mi-border);">
            </div>

            <button class="btn btn-outline-secondary btn-sm" id="btnClearFilters" type="button">
              <i class="fa-solid fa-rotate-left me-2"></i>Reset
            </button>
          </div>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead class="bg-light">
            <tr>
              <th style="min-width: 260px;">Task</th>
              <th style="min-width: 180px;">Assignee</th>
              <th style="min-width: 160px;">Project</th>
              <th style="min-width: 140px;">Priority</th>
              <th style="min-width: 160px;">Status</th>
              <th style="min-width: 150px;">Due</th>
              <th style="min-width: 170px;" class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody id="taskTableBody"></tbody>
        </table>
      </div>

      <div id="emptyState" class="empty-state d-none">
        <div class="mb-2" style="font-size: 1.4rem;"><i class="fa-regular fa-face-smile"></i></div>
        <div class="fw-semibold">No tasks match your filters</div>
        <div class="small">Try resetting filters, or create a new task.</div>
      </div>
    </div>

  </div>
</div>

<!-- Create Task Modal -->
<div class="modal fade" id="createTaskModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Create New Task</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="createTaskForm">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label">Task Title *</label>
              <input type="text" class="form-control" id="newTitle" required placeholder="Enter task title">
            </div>
            <div class="col-md-4">
              <label class="form-label">Priority *</label>
              <select class="form-select" id="newPriority" required>
                <option value="">Select Priority</option>
                <option value="critical">Critical</option>
                <option value="high">High</option>
                <option value="medium">Medium</option>
                <option value="low">Low</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Description</label>
              <textarea class="form-control" id="newDescription" rows="3" placeholder="Describe the task…"></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Assign To *</label>
              <select class="form-select" id="newAssignee" required></select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Project *</label>
              <select class="form-select" id="newProject" required></select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Due Date *</label>
              <input type="date" class="form-control" id="newDueDate" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Initial Status</label>
              <select class="form-select" id="newStatus">
                <option value="todo" selected>To Do</option>
                <option value="progress">In Progress</option>
                <option value="review">Pending Review</option>
              </select>
            </div>
            <div class="col-12">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="newRequiresApproval">
                <label class="form-check-label" for="newRequiresApproval">
                  <strong>Requires approval</strong>
                  <small class="d-block text-muted">Use for high risk tasks that must be signed off before completion.</small>
                </label>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="btnCreateTask">
          <i class="fas fa-check me-2"></i>Create
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Edit Task Modal -->
<div class="modal fade" id="editTaskModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Task</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="editTaskForm">
          <input type="hidden" id="editId">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label">Task Title *</label>
              <input type="text" class="form-control" id="editTitle" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Priority *</label>
              <select class="form-select" id="editPriority" required>
                <option value="critical">Critical</option>
                <option value="high">High</option>
                <option value="medium">Medium</option>
                <option value="low">Low</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Description</label>
              <textarea class="form-control" id="editDescription" rows="3"></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Assignee *</label>
              <select class="form-select" id="editAssignee" required></select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Project *</label>
              <select class="form-select" id="editProject" required></select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Due Date *</label>
              <input type="date" class="form-control" id="editDueDate" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Status</label>
              <select class="form-select" id="editStatus">
                <option value="todo">To Do</option>
                <option value="progress">In Progress</option>
                <option value="review">Pending Review</option>
                <option value="done">Done</option>
              </select>
            </div>
            <div class="col-12">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="editRequiresApproval">
                <label class="form-check-label" for="editRequiresApproval">
                  <strong>Requires approval</strong>
                </label>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="btnSaveTask"><i class="fas fa-check me-2"></i>Save</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php requireModule(['nav']) ?>

<script>
  // Prototype data (DB comes later). Layout and interactions are real.
  const teamMembers = [
    { name: 'John Smith', tasks: 5, maxTasks: 8 },
    { name: 'Emma Davis', tasks: 7, maxTasks: 8 },
    { name: 'Mike Chen', tasks: 3, maxTasks: 8 },
    { name: 'Sarah Wilson', tasks: 6, maxTasks: 8 },
    { name: 'David Lee', tasks: 4, maxTasks: 8 },
    { name: 'Lisa Anderson', tasks: 8, maxTasks: 8 },
    { name: 'James Brown', tasks: 2, maxTasks: 8 },
    { name: 'Maria Garcia', tasks: 5, maxTasks: 8 }
  ];

  let tasks = [
    { id: 1, title: 'Update API documentation', assignee: 'John Smith', project: 'Documentation', priority: 'high', status: 'progress', dueDate: '2026-02-18', requiresApproval: false, description: '' },
    { id: 2, title: 'Fix authentication bug', assignee: 'Emma Davis', project: 'Bug Fixes', priority: 'critical', status: 'review', dueDate: '2026-02-12', requiresApproval: true, description: 'Investigate token refresh edge case.' },
    { id: 3, title: 'Design dashboard mockup', assignee: 'Mike Chen', project: 'UI Design', priority: 'medium', status: 'progress', dueDate: '2026-02-23', requiresApproval: false, description: '' },
    { id: 4, title: 'Database optimization', assignee: 'David Lee', project: 'Development', priority: 'high', status: 'todo', dueDate: '2026-02-11', requiresApproval: true, description: 'Index hot queries and check explain plans.' },
    { id: 5, title: 'Setup CI/CD pipeline', assignee: 'Lisa Anderson', project: 'DevOps', priority: 'medium', status: 'progress', dueDate: '2026-02-20', requiresApproval: false, description: '' },
    { id: 6, title: 'Write unit tests', assignee: 'James Brown', project: 'Development', priority: 'low', status: 'todo', dueDate: '2026-02-28', requiresApproval: false, description: '' },
    { id: 7, title: 'Security audit review', assignee: 'Sarah Wilson', project: 'Bug Fixes', priority: 'critical', status: 'review', dueDate: '2026-02-10', requiresApproval: true, description: 'Validate permissions for team boards.' },
    { id: 8, title: 'Update user guide', assignee: 'Maria Garcia', project: 'Documentation', priority: 'medium', status: 'done', dueDate: '2026-02-07', requiresApproval: false, description: '' }
  ];

  const state = {
    project: 'all',
    status: 'all',
    assignee: 'all',
    q: '',
    quickReview: false,
  };

  function initials(name){
    return name.split(' ').filter(Boolean).slice(0,2).map(n => n[0]).join('').toUpperCase();
  }

  function formatStatus(status){
    return ({ todo: 'To Do', progress: 'In Progress', review: 'Pending Review', done: 'Done' })[status] || status;
  }

  function formatDate(dateString){
    const date = new Date(dateString);
    return date.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
  }

  function isOverdue(task){
    const now = new Date();
    const due = new Date(task.dueDate);
    return due < now && task.status !== 'done';
  }

  function unique(values){
    return Array.from(new Set(values)).sort((a,b) => a.localeCompare(b));
  }

  function fillSelect(selectEl, values, firstLabel){
    selectEl.innerHTML = '';
    const opt0 = document.createElement('option');
    opt0.value = 'all';
    opt0.textContent = firstLabel;
    selectEl.appendChild(opt0);
    values.forEach(v => {
      const o = document.createElement('option');
      o.value = v;
      o.textContent = v;
      selectEl.appendChild(o);
    });
  }

  function hydrateFilters(){
    const projects = unique(tasks.map(t => t.project));
    const assignees = unique(tasks.map(t => t.assignee));

    fillSelect(document.getElementById('filterProject'), projects, 'All Projects');
    fillSelect(document.getElementById('filterAssignee'), assignees, 'All Assignees');

    // Modal selects
    fillSelect(document.getElementById('newAssignee'), assignees, 'Select Team Member');
    fillSelect(document.getElementById('newProject'), projects, 'Select Project');

    fillSelect(document.getElementById('editAssignee'), assignees, 'Select Team Member');
    fillSelect(document.getElementById('editProject'), projects, 'Select Project');
  }

  function getFilteredTasks(){
    const q = state.q.trim().toLowerCase();
    return tasks.filter(t => {
      if (state.quickReview && t.status !== 'review') return false;
      if (state.project !== 'all' && t.project !== state.project) return false;
      if (state.status !== 'all' && t.status !== state.status) return false;
      if (state.assignee !== 'all' && t.assignee !== state.assignee) return false;
      if (!q) return true;
      const hay = `${t.title} ${t.project} ${t.assignee}`.toLowerCase();
      return hay.includes(q);
    });
  }

  function updateStats(){
    const active = tasks.filter(t => t.status !== 'done').length;
    const overdue = tasks.filter(t => isOverdue(t)).length;
    const review = tasks.filter(t => t.status === 'review').length;
    const projectsCount = unique(tasks.map(t => t.project)).length;

    document.getElementById('statActive').textContent = String(active);
    document.getElementById('statOverdue').textContent = String(overdue);
    document.getElementById('statReview').textContent = String(review);
    document.getElementById('statProjects').textContent = `Across ${projectsCount} projects`;

    document.getElementById('statMembers').textContent = String(teamMembers.length);

    const summaryParts = [];
    if (review) summaryParts.push(`${review} to review`);
    if (overdue) summaryParts.push(`${overdue} overdue`);
    summaryParts.push(`${active} active`);
    document.getElementById('chipSummary').textContent = summaryParts.join(' · ');
  }

  function renderWorkload(){
    const container = document.getElementById('workloadContainer');
    container.innerHTML = '';

    teamMembers
      .slice()
      .sort((a,b) => (b.tasks/b.maxTasks) - (a.tasks/a.maxTasks))
      .forEach(member => {
        const pct = Math.max(0, Math.min(100, Math.round((member.tasks / member.maxTasks) * 100)));
        const overloaded = pct >= 85;

        const row = document.createElement('div');
        row.className = 'd-flex align-items-center gap-3 py-2';
        row.innerHTML = `
          <div class="avatar">${initials(member.name)}</div>
          <div class="flex-grow-1">
            <div class="d-flex justify-content-between align-items-center">
              <div class="fw-semibold">${member.name}</div>
              <div class="small text-muted">${member.tasks}/${member.maxTasks}</div>
            </div>
            <div class="workload-bar mt-2" aria-label="Workload">
              <div class="workload-fill ${overloaded ? 'overloaded' : ''}" style="width: ${pct}%"></div>
            </div>
          </div>
          <button class="action-btn" title="Filter tasks" aria-label="Filter tasks" onclick="filterByAssignee('${member.name.replace(/'/g,"\\'")}')">
            <i class="fa-regular fa-eye"></i>
          </button>
        `;
        container.appendChild(row);
      });
  }

  function renderTasks(){
    const list = getFilteredTasks();
    const tbody = document.getElementById('taskTableBody');
    const empty = document.getElementById('emptyState');
    tbody.innerHTML = '';

    if (!list.length){
      empty.classList.remove('d-none');
      return;
    }

    empty.classList.add('d-none');

    list
      .slice()
      .sort((a,b) => new Date(a.dueDate) - new Date(b.dueDate))
      .forEach(task => {
        const overdue = isOverdue(task);
        const tr = document.createElement('tr');

        tr.innerHTML = `
          <td>
            <div class="fw-semibold">${escapeHtml(task.title)}${task.requiresApproval ? ' <span class="badge bg-warning-subtle text-warning-emphasis ms-2">Approval</span>' : ''}</div>
            <div class="small text-muted">#${task.id}${task.description ? ' · ' + escapeHtml(task.description).slice(0,60) + (task.description.length>60 ? '…' : '') : ''}</div>
          </td>
          <td>
            <div class="d-flex align-items-center gap-2">
              <div class="avatar" style="width:32px;height:32px;font-size:.75rem;">${initials(task.assignee)}</div>
              <div>${escapeHtml(task.assignee)}</div>
            </div>
          </td>
          <td><span class="chip">${escapeHtml(task.project)}</span></td>
          <td><span class="priority-pill priority-${task.priority}">${task.priority}</span></td>
          <td><span class="badge-status badge-${task.status}">${formatStatus(task.status)}</span></td>
          <td class="${overdue ? 'text-danger fw-semibold' : ''}">${formatDate(task.dueDate)}</td>
          <td class="text-end">
            ${task.status === 'review' ? `
              <button class="action-btn me-1" title="Approve" aria-label="Approve" onclick="approveTask(${task.id})"><i class="fa-solid fa-check"></i></button>
            ` : ''}
            ${task.status === 'done' ? `
              <button class="action-btn me-1" title="Reopen" aria-label="Reopen" onclick="reopenTask(${task.id})"><i class="fa-solid fa-rotate-left"></i></button>
            ` : ''}
            <button class="action-btn me-1" title="Edit" aria-label="Edit" onclick="openEdit(${task.id})"><i class="fa-regular fa-pen-to-square"></i></button>
            <button class="action-btn" title="Delete" aria-label="Delete" onclick="deleteTask(${task.id})"><i class="fa-regular fa-trash-can"></i></button>
          </td>
        `;

        tbody.appendChild(tr);
      });
  }

  function escapeHtml(str){
    return String(str)
      .replaceAll('&','&amp;')
      .replaceAll('<','&lt;')
      .replaceAll('>','&gt;')
      .replaceAll('"','&quot;')
      .replaceAll("'",'&#039;');
  }

  function refresh(){
    hydrateFilters();
    updateStats();
    renderWorkload();
    renderTasks();
  }

  // Interactions
  function filterByAssignee(name){
    state.assignee = name;
    document.getElementById('filterAssignee').value = name;
    renderTasks();
  }

  function clearFilters(){
    state.project = 'all';
    state.status = 'all';
    state.assignee = 'all';
    state.q = '';
    state.quickReview = false;

    document.getElementById('filterProject').value = 'all';
    document.getElementById('filterStatus').value = 'all';
    document.getElementById('filterAssignee').value = 'all';
    document.getElementById('filterSearch').value = '';

    renderTasks();
    updateStats();
  }

  function approveTask(taskId){
    const t = tasks.find(x => x.id === taskId);
    if (!t) return;
    t.status = 'done';
    state.quickReview = false;
    document.getElementById('btnQuickReview').classList.remove('btn-warning');
    document.getElementById('btnQuickReview').classList.add('btn-outline-secondary');
    refresh();
  }

  function reopenTask(taskId){
    const t = tasks.find(x => x.id === taskId);
    if (!t) return;
    t.status = 'progress';
    refresh();
  }

  function deleteTask(taskId){
    if (!confirm('Delete this task?')) return;
    tasks = tasks.filter(t => t.id !== taskId);
    refresh();
  }

  function openEdit(taskId){
    const t = tasks.find(x => x.id === taskId);
    if (!t) return;

    document.getElementById('editId').value = t.id;
    document.getElementById('editTitle').value = t.title;
    document.getElementById('editPriority').value = t.priority;
    document.getElementById('editDescription').value = t.description || '';
    document.getElementById('editAssignee').value = t.assignee;
    document.getElementById('editProject').value = t.project;
    document.getElementById('editDueDate').value = t.dueDate;
    document.getElementById('editStatus').value = t.status;
    document.getElementById('editRequiresApproval').checked = !!t.requiresApproval;

    new bootstrap.Modal(document.getElementById('editTaskModal')).show();
  }

  // Wire up UI events
  document.getElementById('filterProject').addEventListener('change', (e) => {
    state.project = e.target.value;
    renderTasks();
  });
  document.getElementById('filterStatus').addEventListener('change', (e) => {
    state.status = e.target.value;
    renderTasks();
  });
  document.getElementById('filterAssignee').addEventListener('change', (e) => {
    state.assignee = e.target.value;
    renderTasks();
  });
  document.getElementById('filterSearch').addEventListener('input', (e) => {
    state.q = e.target.value;
    renderTasks();
  });
  document.getElementById('btnClearFilters').addEventListener('click', clearFilters);

  document.getElementById('btnQuickReview').addEventListener('click', () => {
    state.quickReview = !state.quickReview;
    const btn = document.getElementById('btnQuickReview');
    if (state.quickReview){
      btn.classList.remove('btn-outline-secondary');
      btn.classList.add('btn-warning');
      state.status = 'all';
      document.getElementById('filterStatus').value = 'all';
    } else {
      btn.classList.remove('btn-warning');
      btn.classList.add('btn-outline-secondary');
    }
    renderTasks();
  });

  document.getElementById('btnBalance').addEventListener('click', () => {
    // Prototype: just highlights overloaded people by filtering to their tasks.
    const overloaded = teamMembers
      .map(m => ({...m, pct: (m.tasks/m.maxTasks)}))
      .sort((a,b) => b.pct - a.pct)[0];
    if (!overloaded) return;
    filterByAssignee(overloaded.name);
  });

  document.getElementById('btnCreateTask').addEventListener('click', () => {
    const form = document.getElementById('createTaskForm');
    if (!form.checkValidity()){
      form.reportValidity();
      return;
    }

    const nextId = (tasks.reduce((m,t) => Math.max(m, t.id), 0) || 0) + 1;
    tasks.push({
      id: nextId,
      title: document.getElementById('newTitle').value.trim(),
      assignee: document.getElementById('newAssignee').value,
      project: document.getElementById('newProject').value,
      priority: document.getElementById('newPriority').value,
      status: document.getElementById('newStatus').value,
      dueDate: document.getElementById('newDueDate').value,
      requiresApproval: document.getElementById('newRequiresApproval').checked,
      description: document.getElementById('newDescription').value.trim(),
    });

    form.reset();
    bootstrap.Modal.getInstance(document.getElementById('createTaskModal')).hide();
    refresh();
  });

  document.getElementById('btnSaveTask').addEventListener('click', () => {
    const form = document.getElementById('editTaskForm');
    if (!form.checkValidity()){
      form.reportValidity();
      return;
    }

    const id = Number(document.getElementById('editId').value);
    const t = tasks.find(x => x.id === id);
    if (!t) return;

    t.title = document.getElementById('editTitle').value.trim();
    t.priority = document.getElementById('editPriority').value;
    t.description = document.getElementById('editDescription').value.trim();
    t.assignee = document.getElementById('editAssignee').value;
    t.project = document.getElementById('editProject').value;
    t.dueDate = document.getElementById('editDueDate').value;
    t.status = document.getElementById('editStatus').value;
    t.requiresApproval = document.getElementById('editRequiresApproval').checked;

    bootstrap.Modal.getInstance(document.getElementById('editTaskModal')).hide();
    refresh();
  });

  // Chart (kept from prototype)
  const ctx = document.getElementById('projectProgressChart').getContext('2d');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Documentation', 'Bug Fixes', 'UI Design', 'Development', 'DevOps'],
      datasets: [
        { label: 'Completed', data: [12, 8, 15, 20, 10] },
        { label: 'In Progress', data: [5, 7, 3, 8, 4] },
        { label: 'To Do', data: [3, 2, 5, 4, 2] }
      ]
    },
    options: {
      responsive: true,
      plugins: { legend: { position: 'top' } },
      scales: { x: { stacked: true }, y: { stacked: true, beginAtZero: true } }
    }
  });

  // First paint
  refresh();
</script>

</body>
</html>
