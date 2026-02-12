<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Projects</title>
    <link href="\..\TeamProjectManage/public/bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="\..\TeamProjectManage/public/style/projectsAndTeamBoard/projectsAndTeamBoard.css">
    <link rel="stylesheet" href="\..\TeamProjectManage/public/style/nav.css">
    <?php $__pid = isset($projectId) ? htmlspecialchars($projectId, ENT_QUOTES) : ''; $__pname = isset($projectName) ? htmlspecialchars($projectName, ENT_QUOTES) : ''; ?>
    <script>
        window.__CURRENT_PROJECT = { projectId: '<?php echo $__pid; ?>', projectName: '<?php echo $__pname; ?>' };
        window.__USER = { id: '<?php echo $_SESSION['user']['id'] ?? ''; ?>', permission: '<?php echo $_SESSION['user']['permission'] ?? ''; ?>' };
    </script>
    <script src="\..\TeamProjectManage/public/script/projectsAndTeamBoard/project_teams.js"></script>
</head>

<body>
    <?php view('partials/nav.php') ?>
    <?php
    // Load team leader options from the Users table.
    $leaderOptions = [];
    try {
        $db = App\Core\App::resolve("Core\Database");
        $leaderOptions = $db->query("SELECT id, username AS name FROM Users ORDER BY username ASC")->fetchAll();
    } catch (Throwable $e) {
        $leaderOptions = [];
    }
    ?>
    <div class="board-content" id="mainContent">

        <?php if ($_SESSION['user']['permission'] == 'manager'): ?>
            <!-- Add team popup (initially hidden) -->
            <div class="popup-overlay" id="addTeamPopup">
                <div class="popup">
                    <h3 id="addTeamTitle">Create a new team</h3>
                    <form id="add-team-form">
                        <label>
                            Team name
                            <input type="text" name="teamName" id="team-name-popup" maxlength="50" required />
                        </label>
                        <label>
                            Appoint team leader
                            <select name="teamLeader" id="team-leader-popup" required>
                                <option value="">Select a team leader</option>
                                <?php foreach ($leaderOptions as $emp): ?>
                                <option value="<?= htmlspecialchars($emp['id'], ENT_QUOTES) ?>"><?= htmlspecialchars($emp['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>

                        <div class="popup-actions">
                            <button type="submit" class="add-team-button">Save</button>
                            <button type="button" id="cancelAddTeam">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>

    <button class="sidebar-toggle-inline me-3" id="sidebarToggleInline">
        <i class="fas fa-bars"></i>
    </button>

    <div class="board">
        <?php
        // Safe fallback: use passed-in $projectName, session-stored name, or a fallback using projectId
        $projectName = $projectName ?? ($_SESSION['projectName'] ?? null);
        if (empty($projectName) && isset($projectId)) {
            $projectName = 'Project #' . htmlspecialchars($projectId);
        }
        
        ?>
        <h1>Teams in Project: <?php echo htmlspecialchars($projectName); ?></h1>
        <p></p>

        <?php if ($_SESSION['user']['permission'] == 'manager'): ?>
            <p>Signed in as Manager</p>
            <div class="manager-controls">
                <button id="addTeamButton" class="add-team-button" type="button">Create New Team</button>
            </div>

        <?php elseif ($_SESSION['user']['permission'] == 'teamleader'): ?>
            <p>Signed in as Team Leader</p>
            
        <?php else: ?>
            <p>Signed in as Employee</p>
        
        <?php endif; ?>

        <div class="main-content">
            <div class="teams-area">
                <p id="EmptyMsg-Teams">No teams created yet.
                    <?php if ($_SESSION['user']['permission'] == 'manager'):
                        echo 'Click "Create New Team" to start.';
                    endif; ?>
                </p>
            </div>
        </div>
    </div>
    <?php requireModule(['projectsAndTeamBoard/project_teams', 'nav']) ?>
</body>
</html>