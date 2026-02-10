<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Dashboard - Make-It-All Company</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="\..\TeamProjectManage/public/style/mytodo/todo.view.css">
    <link rel="stylesheet" href="\..\TeamProjectManage/public/style/nav.css">
    <style>
        .progress-bar {
            transition: width 0.3s ease;
        }
        
        .project-card {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .project-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15) !important;
        }
        
        .stat-card {
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }
        
        .team-member-chip {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            background: #e3f2fd;
            border-radius: 16px;
            font-size: 0.85rem;
            margin: 4px;
        }
        
        .team-leader-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.7rem;
            margin-left: 6px;
        }
        
        .productivity-chart {
            height: 300px;
        }
        
        .task-distribution-chart {
            height: 250px;
        }
        
        .workload-bar {
            height: 24px;
            background: #e0e0e0;
            border-radius: 12px;
            overflow: hidden;
            position: relative;
        }
        
        .workload-fill {
            height: 100%;
            background: linear-gradient(90deg, #4caf50 0%, #81c784 100%);
            transition: width 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 8px;
            color: white;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .workload-fill.high {
            background: linear-gradient(90deg, #ff9800 0%, #ffb74d 100%);
        }
        
        .workload-fill.overloaded {
            background: linear-gradient(90deg, #f44336 0%, #e57373 100%);
        }
    </style>
</head>
<body class="bg-gray-50">

<?php view('partials/nav.php') ?>

<div class="main-content" id="mainContent">
    <div class="min-h-screen p-6">
        <div class="d-flex align-items-center mb-4"> 
            <button class="sidebar-toggle-inline me-3" id="sidebarToggleInline">
                <i class="fas fa-bars"></i>
            </button>
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Manager Dashboard</h1>
                <p class="text-gray-600">Comprehensive project oversight and team productivity analytics</p>
            </div>
        </div>
        
        <!-- Quick Filters -->
        <div class="mb-6 flex gap-4 flex-wrap">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Project</label>
                <select id="projectFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="all">All Projects</option>
                    <option value="1">Website Redesign</option>
                    <option value="2">Mobile App Development</option>
                    <option value="3">Database Migration</option>
                    <option value="4">Security Audit</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Time Range</label>
                <select id="timeRange" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option>This Week</option>
                    <option>This Month</option>
                    <option>This Quarter</option>
                    <option>Custom Range</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Team</label>
                <select id="teamFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="all">All Teams</option>
                    <option value="development">Development</option>
                    <option value="design">Design</option>
                    <option value="qa">QA</option>
                </select>
            </div>
        </div>

        <!-- Key Metrics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="stat-card bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-sm font-medium text-gray-600">Total Projects</h3>
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <p class="text-3xl font-bold text-gray-900">4</p>
                <p class="text-sm text-green-600 mt-1">▲ 3 on track</p>
            </div>

            <div class="stat-card bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-sm font-medium text-gray-600">Overall Completion</h3>
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <p class="text-3xl font-bold text-gray-900">54%</p>
                <p class="text-sm text-gray-500 mt-1">49 of 91 tasks</p>
            </div>

            <div class="stat-card bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-sm font-medium text-gray-600">Overdue Tasks</h3>
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <p class="text-3xl font-bold text-red-600">6</p>
                <p class="text-sm text-red-500 mt-1">Immediate attention needed</p>
            </div>

            <div class="stat-card bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-sm font-medium text-gray-600">Team Productivity</h3>
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <p class="text-3xl font-bold text-gray-900">78%</p>
                <p class="text-sm text-green-600 mt-1">▲ +5% from last week</p>
            </div>
        </div>

        <!-- Projects Grid - Clickable Cards -->
        <div class="bg-white rounded-lg shadow mb-8">
            <div class="p-6 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h2 class="text-xl font-bold text-gray-900">Active Projects</h2>
                    <span class="text-sm text-gray-500">Click on a project for detailed analytics</span>
                </div>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6" id="projectsGrid">
                    <!-- Projects will be rendered here by JavaScript -->
                </div>
            </div>
        </div>

        <!-- Productivity Analytics -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Team Productivity Trends -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Team Productivity Trends</h3>
                <div class="productivity-chart">
                    <canvas id="productivityChart"></canvas>
                </div>
            </div>

            <!-- Task Distribution -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Task Distribution by Status</h3>
                <div class="task-distribution-chart">
                    <canvas id="taskDistributionChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Team Workload Matrix -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900">Team Workload Analysis</h2>
                <p class="text-sm text-gray-600 mt-1">Real-time task allocation across all team members</p>
            </div>
            <div class="p-6">
                <div class="space-y-4" id="workloadMatrix">
                    <!-- Workload bars will be rendered here -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Project Details Modal -->
<div class="modal fade" id="projectModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-gradient-to-r from-blue-600 to-purple-600 text-white">
                <h5 class="modal-title" id="projectModalTitle">
                    <i class="fas fa-project-diagram me-2"></i>Project Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="projectModalBody">
                <!-- Project details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<!-- Person Details Modal -->
<div class="modal fade" id="personModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-gradient-to-r from-purple-600 to-pink-600 text-white">
                <h5 class="modal-title" id="personModalTitle">
                    <i class="fas fa-user-circle me-2"></i>Team Member Overview
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="personModalBody">
                <!-- Person details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
<?php requireModule(['nav']) ?>

<script>
// Projects Data
const projects = [
    {
        id: 1,
        name: 'Website Redesign',
        status: 'on-track',
        progress: 75,
        dueDate: '2025-11-15',
        teamLeader: 'Alice Johnson',
        team: [
            { name: 'Alice Johnson', role: 'Team Leader', tasks: 5 },
            { name: 'Bob Smith', role: 'Developer', tasks: 6 },
            { name: 'Charlie Brown', role: 'Designer', tasks: 7 }
        ],
        tasks: {
            total: 24,
            completed: 18,
            inProgress: 4,
            todo: 2,
            overdue: 2,
            pending: 1
        },
        productivity: 85,
        description: 'Complete overhaul of company website with modern design'
    },
    {
        id: 2,
        name: 'Mobile App Development',
        status: 'on-track',
        progress: 60,
        dueDate: '2025-12-01',
        teamLeader: 'David Wilson',
        team: [
            { name: 'David Wilson', role: 'Team Leader', tasks: 4 },
            { name: 'Emma Davis', role: 'Developer', tasks: 5 },
            { name: 'Frank Miller', role: 'Developer', tasks: 6 }
        ],
        tasks: {
            total: 30,
            completed: 18,
            inProgress: 8,
            todo: 4,
            overdue: 0,
            pending: 2
        },
        productivity: 78,
        description: 'Native mobile application for iOS and Android'
    },
    {
        id: 3,
        name: 'Database Migration',
        status: 'at-risk',
        progress: 30,
        dueDate: '2025-10-30',
        teamLeader: 'George Wilson',
        team: [
            { name: 'George Wilson', role: 'Team Leader', tasks: 7 },
            { name: 'Hannah Lee', role: 'Developer', tasks: 5 }
        ],
        tasks: {
            total: 15,
            completed: 5,
            inProgress: 7,
            todo: 3,
            overdue: 3,
            pending: 0
        },
        productivity: 45,
        description: 'Migrate legacy database to new cloud infrastructure'
    },
    {
        id: 4,
        name: 'Security Audit',
        status: 'on-track',
        progress: 45,
        dueDate: '2025-11-20',
        teamLeader: 'Isabel Martinez',
        team: [
            { name: 'Isabel Martinez', role: 'Team Leader', tasks: 3 },
            { name: 'Jack Thompson', role: 'Security Expert', tasks: 4 }
        ],
        tasks: {
            total: 22,
            completed: 8,
            inProgress: 10,
            todo: 4,
            overdue: 1,
            pending: 3
        },
        productivity: 72,
        description: 'Comprehensive security assessment and penetration testing'
    }
];

// Team Members Data
const teamMembers = [
    { name: 'Alice Johnson', role: 'Team Leader', currentTasks: 5, capacity: 8, completed: 12, productivity: 85 },
    { name: 'Bob Smith', role: 'Developer', currentTasks: 6, capacity: 8, completed: 10, productivity: 78 },
    { name: 'Charlie Brown', role: 'Designer', currentTasks: 7, capacity: 8, completed: 8, productivity: 72 },
    { name: 'David Wilson', role: 'Team Leader', currentTasks: 4, capacity: 8, completed: 15, productivity: 88 },
    { name: 'Emma Davis', role: 'Developer', currentTasks: 5, capacity: 8, completed: 11, productivity: 80 },
    { name: 'Frank Miller', role: 'Developer', currentTasks: 6, capacity: 8, completed: 9, productivity: 75 },
    { name: 'George Wilson', role: 'Team Leader', currentTasks: 7, capacity: 8, completed: 4, productivity: 45 },
    { name: 'Hannah Lee', role: 'Developer', currentTasks: 5, capacity: 8, completed: 7, productivity: 68 },
    { name: 'Isabel Martinez', role: 'Team Leader', currentTasks: 3, capacity: 8, completed: 14, productivity: 90 },
    { name: 'Jack Thompson', role: 'Security Expert', currentTasks: 4, capacity: 8, completed: 13, productivity: 82 }
];

// Render Projects Grid
function renderProjects() {
    const grid = document.getElementById('projectsGrid');
    grid.innerHTML = projects.map(project => `
        <div class="project-card border border-gray-200 rounded-lg p-5 hover:shadow-md transition-shadow cursor-pointer" 
             onclick="showProjectDetails(${project.id})">
            <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        <h3 class="text-lg font-semibold text-gray-900">${project.name}</h3>
                        <span class="px-3 py-1 rounded-full text-xs font-medium ${
                            project.status === 'on-track' ? 'bg-green-100 text-green-800' : 
                            project.status === 'at-risk' ? 'bg-red-100 text-red-800' : 
                            'bg-yellow-100 text-yellow-800'
                        }">
                            ${project.status === 'on-track' ? '✓ On Track' : '⚠ At Risk'}
                        </span>
                    </div>
                    <p class="text-sm text-gray-600 mb-3">${project.description}</p>
                    <div class="flex items-center gap-4 text-sm text-gray-600">
                        <span class="flex items-center gap-1">
                            <i class="fas fa-user-tie"></i>
                            ${project.teamLeader}
                        </span>
                        <span class="flex items-center gap-1">
                            <i class="far fa-calendar"></i>
                            Due: ${project.dueDate}
                        </span>
                        <span class="flex items-center gap-1">
                            <i class="fas fa-users"></i>
                            ${project.team.length} members
                        </span>
                    </div>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="mb-4">
                <div class="flex items-center justify-between text-sm mb-1">
                    <span class="font-medium text-gray-700">Progress</span>
                    <span class="text-gray-600">${project.progress}%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-blue-600 h-2 rounded-full progress-bar" style="width: ${project.progress}%"></div>
                </div>
            </div>

            <!-- Task Statistics -->
            <div class="grid grid-cols-4 gap-3 text-center mb-3">
                <div class="bg-gray-50 rounded p-2">
                    <p class="text-xs text-gray-600">Total</p>
                    <p class="text-lg font-bold text-gray-900">${project.tasks.total}</p>
                </div>
                <div class="bg-green-50 rounded p-2">
                    <p class="text-xs text-green-600">Done</p>
                    <p class="text-lg font-bold text-green-700">${project.tasks.completed}</p>
                </div>
                <div class="bg-orange-50 rounded p-2">
                    <p class="text-xs text-orange-600">Active</p>
                    <p class="text-lg font-bold text-orange-700">${project.tasks.inProgress}</p>
                </div>
                <div class="bg-red-50 rounded p-2">
                    <p class="text-xs text-red-600">Overdue</p>
                    <p class="text-lg font-bold text-red-700">${project.tasks.overdue}</p>
                </div>
            </div>

            <!-- Team Members -->
            <div class="pt-3 border-t border-gray-200">
                <p class="text-sm font-medium text-gray-700 mb-2">Team:</p>
                <div class="flex gap-2 flex-wrap">
                    ${project.team.map((member, index) => `
                        <span class="team-member-chip">
                            ${member.name}
                            ${index === 0 ? '<span class="team-leader-badge">Leader</span>' : ''}
                        </span>
                    `).join('')}
                </div>
            </div>
            
            <div class="mt-3 text-center">
                <button class="btn btn-sm btn-primary w-full">
                    <i class="fas fa-chart-line me-2"></i>View Detailed Analytics
                </button>
            </div>
        </div>
    `).join('');
}

// Show Person Details in Modal
function showPersonDetails(personName) {
    const person = teamMembers.find(m => m.name === personName);
    if (!person) return;

    // Find all projects this person is involved in
    const personProjects = projects.filter(project => 
        project.team.some(member => member.name === personName)
    );

    // Generate mock tasks for this person (in real app, this would come from database)
    const personTasks = [];
    personProjects.forEach(project => {
        const tasksForProject = generateTasksForPerson(person, project);
        personTasks.push(...tasksForProject);
    });

    document.getElementById('personModalTitle').innerHTML = `
        <i class="fas fa-user-circle me-2"></i>${person.name} - Task Overview
    `;

    document.getElementById('personModalBody').innerHTML = `
        <!-- Person Stats -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="mb-2">
                            <i class="fas fa-user-circle text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="mb-1">${person.name}</h5>
                        <p class="text-muted mb-0">${person.role}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h6 class="text-muted mb-2">Active Tasks</h6>
                        <h2 class="mb-0 text-primary">${person.currentTasks}</h2>
                        <small class="text-muted">of ${person.capacity} capacity</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h6 class="text-muted mb-2">Completed</h6>
                        <h2 class="mb-0 text-success">${person.completed}</h2>
                        <small class="text-muted">total tasks</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h6 class="text-muted mb-2">Productivity</h6>
                        <h2 class="mb-0 ${person.productivity >= 70 ? 'text-success' : 'text-warning'}">${person.productivity}%</h2>
                        <small class="text-muted">this week</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Projects Involved In -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-project-diagram me-2"></i>Active Projects (${personProjects.length})</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    ${personProjects.map(project => {
                        const isLeader = project.team[0].name === personName;
                        return `
                            <div class="col-md-6">
                                <div class="border rounded p-3 cursor-pointer hover:shadow-md" onclick="showProjectDetails(${project.id})">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="mb-1">
                                                ${project.name}
                                                ${isLeader ? '<span class="badge bg-primary ms-2">Team Leader</span>' : ''}
                                            </h6>
                                            <p class="text-muted small mb-0">${project.description}</p>
                                        </div>
                                        <span class="badge ${project.status === 'on-track' ? 'bg-success' : 'bg-danger'}">
                                            ${project.status === 'on-track' ? 'On Track' : 'At Risk'}
                                        </span>
                                    </div>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar" style="width: ${project.progress}%"></div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-2">
                                        <small class="text-muted">Progress: ${project.progress}%</small>
                                        <small class="text-muted">Due: ${project.dueDate}</small>
                                    </div>
                                </div>
                            </div>
                        `;
                    }).join('')}
                </div>
            </div>
        </div>

        <!-- Current Tasks -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Current Tasks (${personTasks.length})</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Task</th>
                                <th>Project</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Due Date</th>
                                <th>Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${personTasks.length > 0 ? personTasks.map(task => {
                                const isOverdue = new Date(task.dueDate) < new Date() && task.status !== 'done';
                                return `
                                    <tr>
                                        <td>
                                            <strong>${task.title}</strong>
                                            <br>
                                            <small class="text-muted">${task.description}</small>
                                        </td>
                                        <td>${task.projectName}</td>
                                        <td>
                                            <span class="badge ${
                                                task.priority === 'critical' ? 'bg-danger' :
                                                task.priority === 'high' ? 'bg-warning' :
                                                task.priority === 'medium' ? 'bg-info' : 'bg-secondary'
                                            }">${task.priority}</span>
                                        </td>
                                        <td>
                                            <span class="badge ${
                                                task.status === 'done' ? 'bg-success' :
                                                task.status === 'progress' ? 'bg-primary' :
                                                task.status === 'review' ? 'bg-warning' : 'bg-secondary'
                                            }">${task.status}</span>
                                        </td>
                                        <td class="${isOverdue ? 'text-danger fw-bold' : ''}">
                                            ${task.dueDate}
                                            ${isOverdue ? '<br><small>OVERDUE</small>' : ''}
                                        </td>
                                        <td>
                                            <div class="progress" style="height: 8px; width: 80px;">
                                                <div class="progress-bar ${
                                                    task.status === 'done' ? 'bg-success' :
                                                    task.status === 'progress' ? 'bg-primary' : 'bg-secondary'
                                                }" style="width: ${
                                                    task.status === 'done' ? '100' :
                                                    task.status === 'progress' ? '50' :
                                                    task.status === 'review' ? '75' : '0'
                                                }%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                `;
                            }).join('') : '<tr><td colspan="6" class="text-center text-muted">No active tasks</td></tr>'}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Performance Chart -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Weekly Performance</h5>
            </div>
            <div class="card-body">
                <canvas id="personPerformanceChart" height="80"></canvas>
            </div>
        </div>
    `;

    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('personModal'));
    modal.show();

    // Render performance chart after modal is shown
    setTimeout(() => {
        renderPersonPerformanceChart(person);
    }, 300);
}

// Generate tasks for a person (mock data - in real app this comes from database)
function generateTasksForPerson(person, project) {
    const tasks = [];
    const taskTemplates = [
        { title: 'Update documentation', description: 'Review and update project docs', priority: 'medium' },
        { title: 'Code review', description: 'Review team pull requests', priority: 'high' },
        { title: 'Bug fixing', description: 'Fix reported issues', priority: 'high' },
        { title: 'Feature implementation', description: 'Build new features', priority: 'medium' },
        { title: 'Testing', description: 'Write and run tests', priority: 'low' },
        { title: 'Design mockups', description: 'Create UI designs', priority: 'medium' }
    ];

    const statuses = ['todo', 'progress', 'review', 'done'];
    const numTasks = Math.floor(Math.random() * 3) + 1; // 1-3 tasks per project

    for (let i = 0; i < numTasks && i < person.currentTasks; i++) {
        const template = taskTemplates[Math.floor(Math.random() * taskTemplates.length)];
        const daysOffset = Math.floor(Math.random() * 20) - 5; // -5 to +15 days
        const dueDate = new Date();
        dueDate.setDate(dueDate.getDate() + daysOffset);

        tasks.push({
            title: template.title,
            description: template.description,
            projectName: project.name,
            priority: template.priority,
            status: statuses[Math.floor(Math.random() * statuses.length)],
            dueDate: dueDate.toISOString().split('T')[0]
        });
    }

    return tasks;
}

// Render person performance chart
function renderPersonPerformanceChart(person) {
    const ctx = document.getElementById('personPerformanceChart');
    if (!ctx) return;

    // Generate mock weekly data
    const weekDays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    const baseProductivity = person.productivity;
    const weeklyData = weekDays.map(() => baseProductivity + (Math.random() * 20 - 10));

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: weekDays,
            datasets: [{
                label: 'Productivity Score',
                data: weeklyData,
                borderColor: '#8b5cf6',
                backgroundColor: 'rgba(139, 92, 246, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            }
        }
    });
}

// Show Project Details in Modal
function showProjectDetails(projectId) {
    const project = projects.find(p => p.id === projectId);
    if (!project) return;

    document.getElementById('projectModalTitle').innerHTML = `
        <i class="fas fa-project-diagram me-2"></i>${project.name} - Detailed Analytics
    `;

    document.getElementById('projectModalBody').innerHTML = `
        <!-- Project Overview -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h6 class="text-muted mb-2">Productivity</h6>
                        <h2 class="mb-0 ${project.productivity >= 70 ? 'text-success' : project.productivity >= 50 ? 'text-warning' : 'text-danger'}">${project.productivity}%</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h6 class="text-muted mb-2">Completion</h6>
                        <h2 class="mb-0 text-primary">${project.progress}%</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h6 class="text-muted mb-2">Team Size</h6>
                        <h2 class="mb-0">${project.team.length}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h6 class="text-muted mb-2">Days Remaining</h6>
                        <h2 class="mb-0">${Math.ceil((new Date(project.dueDate) - new Date()) / (1000 * 60 * 60 * 24))}</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Team Members Detail -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i>Team Member Workload</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Role</th>
                                <th>Current Tasks</th>
                                <th>Workload</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${project.team.map(member => {
                                const workloadPercent = (member.tasks / 8) * 100;
                                const workloadClass = workloadPercent >= 85 ? 'overloaded' : workloadPercent >= 70 ? 'high' : '';
                                const statusClass = workloadPercent >= 85 ? 'danger' : workloadPercent >= 70 ? 'warning' : 'success';
                                const statusText = workloadPercent >= 85 ? 'Overloaded' : workloadPercent >= 70 ? 'High Load' : 'Optimal';
                                
                                return `
                                    <tr>
                                        <td><strong>${member.name}</strong></td>
                                        <td>${member.role}</td>
                                        <td>${member.tasks} / 8</td>
                                        <td>
                                            <div class="workload-bar">
                                                <div class="workload-fill ${workloadClass}" style="width: ${workloadPercent}%">
                                                    ${Math.round(workloadPercent)}%
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-${statusClass}">${statusText}</span></td>
                                    </tr>
                                `;
                            }).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Task Breakdown -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Task Breakdown</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-2">
                        <div class="p-3 bg-light rounded">
                            <h3 class="mb-1">${project.tasks.total}</h3>
                            <p class="mb-0 small text-muted">Total Tasks</p>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="p-3 bg-success bg-opacity-10 rounded">
                            <h3 class="mb-1 text-success">${project.tasks.completed}</h3>
                            <p class="mb-0 small text-muted">Completed</p>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="p-3 bg-primary bg-opacity-10 rounded">
                            <h3 class="mb-1 text-primary">${project.tasks.inProgress}</h3>
                            <p class="mb-0 small text-muted">In Progress</p>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="p-3 bg-info bg-opacity-10 rounded">
                            <h3 class="mb-1 text-info">${project.tasks.todo}</h3>
                            <p class="mb-0 small text-muted">To Do</p>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="p-3 bg-danger bg-opacity-10 rounded">
                            <h3 class="mb-1 text-danger">${project.tasks.overdue}</h3>
                            <p class="mb-0 small text-muted">Overdue</p>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="p-3 bg-warning bg-opacity-10 rounded">
                            <h3 class="mb-1 text-warning">${project.tasks.pending}</h3>
                            <p class="mb-0 small text-muted">Pending</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Project Timeline Chart -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Progress Timeline</h5>
            </div>
            <div class="card-body">
                <canvas id="projectTimelineChart" height="100"></canvas>
            </div>
        </div>
    `;

    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('projectModal'));
    modal.show();

    // Render timeline chart after modal is shown
    setTimeout(() => {
        renderProjectTimelineChart(project);
    }, 300);
}

// Render Project Timeline Chart
function renderProjectTimelineChart(project) {
    const ctx = document.getElementById('projectTimelineChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Current'],
            datasets: [
                {
                    label: 'Planned Progress',
                    data: [20, 40, 60, 80, 100],
                    borderColor: '#cbd5e0',
                    backgroundColor: 'transparent',
                    borderDash: [5, 5]
                },
                {
                    label: 'Actual Progress',
                    data: [15, 35, 55, 70, project.progress],
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    fill: true,
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            }
        }
    });
}

// Render Workload Matrix
function renderWorkloadMatrix() {
    const container = document.getElementById('workloadMatrix');
    container.innerHTML = teamMembers.map(member => {
        const workloadPercent = (member.currentTasks / member.capacity) * 100;
        const workloadClass = workloadPercent >= 85 ? 'overloaded' : workloadPercent >= 70 ? 'high' : '';
        const statusClass = workloadPercent >= 85 ? 'danger' : workloadPercent >= 70 ? 'warning' : 'success';
        const statusText = workloadPercent >= 85 ? 'Overloaded' : workloadPercent >= 70 ? 'High Load' : 'Optimal';

        return `
            <div class="border border-gray-200 rounded-lg p-4">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="font-semibold text-gray-900">${member.name}</h3>
                        <p class="text-sm text-gray-600">${member.role}</p>
                    </div>
                    <span class="badge bg-${statusClass}">${statusText}</span>
                </div>
                <div class="space-y-2">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-600">Current Tasks:</span>
                        <span class="font-medium">${member.currentTasks} / ${member.capacity}</span>
                    </div>
                    <div class="workload-bar">
                        <div class="workload-fill ${workloadClass}" style="width: ${workloadPercent}%">
                            ${Math.round(workloadPercent)}%
                        </div>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-600">Completed:</span>
                        <span class="font-medium text-green-600">${member.completed}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-600">Productivity:</span>
                        <span class="font-medium ${member.productivity >= 70 ? 'text-green-600' : 'text-orange-600'}">${member.productivity}%</span>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

// Productivity Chart
function renderProductivityChart() {
    const ctx = document.getElementById('productivityChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [
                {
                    label: 'Development Team',
                    data: [75, 78, 82, 79, 85, 80, 83],
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Design Team',
                    data: [70, 72, 75, 77, 80, 78, 82],
                    borderColor: '#8b5cf6',
                    backgroundColor: 'rgba(139, 92, 246, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'QA Team',
                    data: [65, 68, 70, 72, 75, 73, 76],
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            }
        }
    });
}

// Task Distribution Chart
function renderTaskDistributionChart() {
    const ctx = document.getElementById('taskDistributionChart');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'In Progress', 'To Do', 'Overdue', 'Pending'],
            datasets: [{
                data: [49, 29, 13, 6, 6],
                backgroundColor: [
                    '#10b981',
                    '#3b82f6',
                    '#6b7280',
                    '#ef4444',
                    '#f59e0b'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

// Global filter state
let currentFilters = {
    project: 'all',
    timeRange: 'This Week',
    team: 'all'
};

// Filter Functions
document.getElementById('projectFilter').addEventListener('change', function() {
    currentFilters.project = this.value;
    applyFilters();
});

document.getElementById('timeRange').addEventListener('change', function() {
    currentFilters.timeRange = this.value;
    applyFilters();
});

document.getElementById('teamFilter').addEventListener('change', function() {
    currentFilters.team = this.value;
    applyFilters();
});

// Apply all filters
function applyFilters() {
    let filteredProjects = [...projects];
    let filteredMembers = [...teamMembers];
    
    // Filter by specific project
    if (currentFilters.project !== 'all') {
        const projectId = parseInt(currentFilters.project);
        filteredProjects = projects.filter(p => p.id === projectId);
        
        // Filter team members to only those in selected project
        const selectedProject = projects.find(p => p.id === projectId);
        if (selectedProject) {
            const teamNames = selectedProject.team.map(m => m.name);
            filteredMembers = teamMembers.filter(m => teamNames.includes(m.name));
        }
    }
    
    // Filter by team type
    if (currentFilters.team !== 'all') {
        const teamType = currentFilters.team.toLowerCase();
        filteredMembers = filteredMembers.filter(m => {
            if (teamType === 'development') {
                return m.role.includes('Developer') || m.role.includes('Team Leader');
            } else if (teamType === 'design') {
                return m.role.includes('Designer');
            } else if (teamType === 'qa') {
                return m.role.includes('QA') || m.role.includes('Security');
            }
            return true;
        });
    }
    
    // Re-render with filtered data
    renderProjectsFiltered(filteredProjects);
    renderWorkloadMatrixFiltered(filteredMembers);
    updateMetrics(filteredProjects);
    
    console.log('Filters applied:', currentFilters);
    console.log('Filtered projects:', filteredProjects.length);
    console.log('Filtered members:', filteredMembers.length);
}

// Render filtered projects
function renderProjectsFiltered(projectsToRender) {
    const grid = document.getElementById('projectsGrid');
    
    if (projectsToRender.length === 0) {
        grid.innerHTML = `
            <div class="col-span-2 text-center py-12">
                <i class="fas fa-filter text-gray-300 text-6xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">No Projects Found</h3>
                <p class="text-gray-500">Try adjusting your filters to see more results</p>
            </div>
        `;
        return;
    }
    
    grid.innerHTML = projectsToRender.map(project => `
        <div class="project-card border border-gray-200 rounded-lg p-5 hover:shadow-md transition-shadow cursor-pointer" 
             onclick="showProjectDetails(${project.id})">
            <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        <h3 class="text-lg font-semibold text-gray-900">${project.name}</h3>
                        <span class="px-3 py-1 rounded-full text-xs font-medium ${
                            project.status === 'on-track' ? 'bg-green-100 text-green-800' : 
                            project.status === 'at-risk' ? 'bg-red-100 text-red-800' : 
                            'bg-yellow-100 text-yellow-800'
                        }">
                            ${project.status === 'on-track' ? '✓ On Track' : '⚠ At Risk'}
                        </span>
                    </div>
                    <p class="text-sm text-gray-600 mb-3">${project.description}</p>
                    <div class="flex items-center gap-4 text-sm text-gray-600">
                        <span class="flex items-center gap-1">
                            <i class="fas fa-user-tie"></i>
                            ${project.teamLeader}
                        </span>
                        <span class="flex items-center gap-1">
                            <i class="far fa-calendar"></i>
                            Due: ${project.dueDate}
                        </span>
                        <span class="flex items-center gap-1">
                            <i class="fas fa-users"></i>
                            ${project.team.length} members
                        </span>
                    </div>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="mb-4">
                <div class="flex items-center justify-between text-sm mb-1">
                    <span class="font-medium text-gray-700">Progress</span>
                    <span class="text-gray-600">${project.progress}%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-blue-600 h-2 rounded-full progress-bar" style="width: ${project.progress}%"></div>
                </div>
            </div>

            <!-- Task Statistics -->
            <div class="grid grid-cols-4 gap-3 text-center mb-3">
                <div class="bg-gray-50 rounded p-2">
                    <p class="text-xs text-gray-600">Total</p>
                    <p class="text-lg font-bold text-gray-900">${project.tasks.total}</p>
                </div>
                <div class="bg-green-50 rounded p-2">
                    <p class="text-xs text-green-600">Done</p>
                    <p class="text-lg font-bold text-green-700">${project.tasks.completed}</p>
                </div>
                <div class="bg-orange-50 rounded p-2">
                    <p class="text-xs text-orange-600">Active</p>
                    <p class="text-lg font-bold text-orange-700">${project.tasks.inProgress}</p>
                </div>
                <div class="bg-red-50 rounded p-2">
                    <p class="text-xs text-red-600">Overdue</p>
                    <p class="text-lg font-bold text-red-700">${project.tasks.overdue}</p>
                </div>
            </div>

            <!-- Team Members -->
            <div class="pt-3 border-t border-gray-200">
                <p class="text-sm font-medium text-gray-700 mb-2">Team:</p>
                <div class="flex gap-2 flex-wrap">
                    ${project.team.map((member, index) => `
                        <span class="team-member-chip">
                            ${member.name}
                            ${index === 0 ? '<span class="team-leader-badge">Leader</span>' : ''}
                        </span>
                    `).join('')}
                </div>
            </div>
            
            <div class="mt-3 text-center">
                <button class="btn btn-sm btn-primary w-full">
                    <i class="fas fa-chart-line me-2"></i>View Detailed Analytics
                </button>
            </div>
        </div>
    `).join('');
}

// Render filtered workload
function renderWorkloadMatrixFiltered(membersToRender) {
    const container = document.getElementById('workloadMatrix');
    
    if (membersToRender.length === 0) {
        container.innerHTML = `
            <div class="text-center py-12">
                <i class="fas fa-users-slash text-gray-300 text-6xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">No Team Members Found</h3>
                <p class="text-gray-500">Try adjusting your filters</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = membersToRender.map(member => {
        const workloadPercent = (member.currentTasks / member.capacity) * 100;
        const workloadClass = workloadPercent >= 85 ? 'overloaded' : workloadPercent >= 70 ? 'high' : '';
        const statusClass = workloadPercent >= 85 ? 'danger' : workloadPercent >= 70 ? 'warning' : 'success';
        const statusText = workloadPercent >= 85 ? 'Overloaded' : workloadPercent >= 70 ? 'High Load' : 'Optimal';

        return `
            <div class="border border-gray-200 rounded-lg p-4 cursor-pointer hover:shadow-lg transition-all" onclick="showPersonDetails('${member.name}')">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="font-semibold text-gray-900">${member.name}</h3>
                        <p class="text-sm text-gray-600">${member.role}</p>
                    </div>
                    <span class="badge bg-${statusClass}">${statusText}</span>
                </div>
                <div class="space-y-2">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-600">Current Tasks:</span>
                        <span class="font-medium">${member.currentTasks} / ${member.capacity}</span>
                    </div>
                    <div class="workload-bar">
                        <div class="workload-fill ${workloadClass}" style="width: ${workloadPercent}%">
                            ${Math.round(workloadPercent)}%
                        </div>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-600">Completed:</span>
                        <span class="font-medium text-green-600">${member.completed}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-600">Productivity:</span>
                        <span class="font-medium ${member.productivity >= 70 ? 'text-green-600' : 'text-orange-600'}">${member.productivity}%</span>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

// Update metrics based on filtered projects
function updateMetrics(filteredProjects) {
    // Calculate totals from filtered projects
    let totalTasks = 0;
    let completedTasks = 0;
    let overdueTasks = 0;
    let avgProductivity = 0;
    
    filteredProjects.forEach(project => {
        totalTasks += project.tasks.total;
        completedTasks += project.tasks.completed;
        overdueTasks += project.tasks.overdue;
        avgProductivity += project.productivity;
    });
    
    if (filteredProjects.length > 0) {
        avgProductivity = Math.round(avgProductivity / filteredProjects.length);
    }
    
    const completionPercent = totalTasks > 0 ? Math.round((completedTasks / totalTasks) * 100) : 0;
    
    // Update metric cards
    document.querySelector('.stat-card:nth-child(1) .text-3xl').textContent = filteredProjects.length;
    document.querySelector('.stat-card:nth-child(2) .text-3xl').textContent = completionPercent + '%';
    document.querySelector('.stat-card:nth-child(2) .text-sm').textContent = `${completedTasks} of ${totalTasks} tasks`;
    document.querySelector('.stat-card:nth-child(3) .text-3xl').textContent = overdueTasks;
    document.querySelector('.stat-card:nth-child(4) .text-3xl').textContent = avgProductivity + '%';
}

// Initialize
renderProjects();
renderWorkloadMatrix();
renderProductivityChart();
renderTaskDistributionChart();
</script>
</body>
</html>
