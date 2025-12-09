<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Projects</title>
    <link href="\..\TeamProjectManage/bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="\..\TeamProjectManage/public/style/teamboard/teamboard.view.css">
    <link rel="stylesheet" href="\..\TeamProjectManage/public/style/nav.css">
</head>

<body>
    <?php view('partials/nav.php') ?>
    <?php
    // Dummy "database" of employees for now. Replace with real DB call later.
    $EXAMPLE = [
        ['id' => 1, 'name' => 'Alice Johnson'],
        ['id' => 2, 'name' => 'Bob Smith'],
        ['id' => 3, 'name' => 'Carlos Martinez'],
        ['id' => 4, 'name' => 'Diana Lee']
    ];
    ?>
    <div class="main-content" id="mainContent">

        <?php if ($_SESSION['user']['permission'] == 'manager'): ?>
            <!-- Add project popup (initially hidden) -->
            <div class="popup-overlay" id="addProjectPopup">
                <div class="popup">
                    <h3 id="addProjectTitle">Create a new project</h3>
                    <form id="add-project-form">
                        <label>
                            Project name
                            <input type="text" name="projectName" id="project-name-popup" maxlength="50" required />
                        </label>
                        <label>
                            Appoint team leader
                            <select name="teamLeader" id="team-leader-popup" required>
                                <option value="">Select a team leader</option>
                                <?php foreach ($EXAMPLE as $emp): ?>
                                    <option value="<?= htmlspecialchars($emp['name'], ENT_QUOTES) ?>"><?= htmlspecialchars($emp['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label>
                            Start date
                            <input type="date" name="startDate" id="project-start-popup" required />
                        </label>
                        <label>
                            Target end date
                            <input type="date" name="endDate" id="project-end-popup" required />
                        </label>

                        <div class="popup-actions">
                            <button type="submit" class="add-project-button">Save</button>
                            <button type="button" id="cancelAddProject">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <button class="sidebar-toggle-inline me-3" id="sidebarToggleInline">
            <i class="fas fa-bars"></i>
        </button>
        <div class="board">
            <h1>Projects</h1>

            <?php if ($_SESSION['user']['permission'] == 'manager'): ?>
                <p>Signed in as Manager</p>
                <div class="manager-controls">
                    <button id="addProjectButton" class="add-task-button" type="button">Create New Project</button>
                </div>

            <?php elseif ($_SESSION['user']['permission'] == 'teamleader'): ?>
                <p>Signed in as Team Leader</p>

            <?php else: ?>
                <p>Signed in as Employee</p>

            <?php endif; ?>

            <div class="projects-section">
                <div class="projects-area">
                    <p id="EmptyMsg-Projects">No projects created yet.
                        <?php if ($_SESSION['user']['permission'] == 'manager'):
                            echo 'Click "Create New Project" to start.'; endif; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <?php requireModule(['projectsAndTeamBoard/projects', 'nav']) ?>
</body>

</html>