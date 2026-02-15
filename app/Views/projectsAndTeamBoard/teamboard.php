<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Team Board</title>
    <link href="\..\TeamProjectManage/public/bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="\..\TeamProjectManage/public/style/projectsAndTeamBoard/projectsAndTeamBoard.css">
    <link rel="stylesheet" href="\..\TeamProjectManage/public/style/nav.css">
    <script src="\..\TeamProjectManage/public/scripts/projectsAndTeamBoard/teamboard.js"></script>
</head>

<body>
    <?php view('partials/nav.php') ?>
    <div class="board-content" id="mainContent">
        
        <?php if ($_SESSION['user']['permission'] == 'manager' || $_SESSION['user']['permission'] == 'teamleader'): ?>
        <!-- Add task popup (Initially hidden) (for managers and team leaders only) -->
        <div class="popup-overlay" id="addTaskPopup">
            <div class="popup">
                <h3 id="addTaskTitle">Add a new task</h3>
                <form id="add-task-form">
                    <label>
                        Task title
                        <input type="text" name="title" id="task-title-popup" maxlength="30" required />
                    </label>
                    <label>
                        Description
                        <textarea name="description" id="task-desc-popup" rows="4" required></textarea>
                    </label>
                    <label>
                        Due date
                        <input type="date" name="due" id="task-due-popup" required />
                    </label>
                    <label>
                        Assign employee
                        <input type="text" name="assignee" id="task-assignee-popup" maxlength="30" required />
                    </label>
                    <fieldset>
                        <legend>Risk level</legend>
                        <label for="risk-low">
                            <input type="radio" name="risk" value="low" id="risk-low" required>
                            Low
                        </label>
                        <label for="risk-medium">
                            <input type="radio" name="risk" value="medium" id="risk-medium">
                            Medium
                        </label>
                        <label for="risk-high">
                            <input type="radio" name="risk" value="high" id="risk-high">
                            High
                        </label>
                    </fieldset>

                    <div class="popup-actions">
                        <button type="submit" class="add-task-button">Save</button>
                        <button type="button" id="cancelAddTask">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <!-- Sidebar/navbar toggle button -->
        <button class="sidebar-toggle-inline me-3" id="sidebarToggleInline">
            <i class="fas fa-bars"></i>
        </button>

        <div class="board">
            <h1>Team Board</h1>

            <?php if ($_SESSION['user']['permission'] == 'manager'): ?>
            <p>Signed in as Manager</p>
            <?php elseif ($_SESSION['user']['permission'] == 'teamleader'): ?>
            <p>Signed in as Team Leader</p>
            <?php else: ?>
            <p>Signed in as Employee</p>
            <?php endif; ?>
            <p>Click a task to see details and updates</p>
            
            <?php if ($_SESSION['user']['permission'] != 'employee'): ?>
            <div class="manager-controls">
                <button id="addTaskButton" class="add-task-button" type="button">Add New Task</button>
            </div>
            <?php endif; ?>

            <!-- Task Area - Tasks will show here -->
            <div class="main-content">
                <p id="EmptyMsg-TeamBoard">Tasks will be displayed here. Click "Add New Task" to create a new task.</p>
            </div>

        </div>
    </div>
    <?php requireModule(['projectsAndTeamBoard/teamboard.view', 'nav']) ?>
</body>

</html>