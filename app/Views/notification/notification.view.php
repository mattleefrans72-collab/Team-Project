<?php //echo "VIEW FILE HIT: notification.view.php<br>"; 
?>
<?php 
$userId = $_SESSION["user"]["id"];
$servername = "localhost:3306";
$dbname = "TeamProject";
$username = "phpmyadmin";
$password = "Password123";
$conn = mysqli_connect($servername, $username, $password, $dbname);

/*echo "MySQL host info: " . mysqli_get_host_info($conn) . "<br>";
$r = mysqli_query($conn, "SELECT @@hostname AS host, @@port AS port, DATABASE() AS db");
$info = mysqli_fetch_assoc($r);
echo "DB host={$info['host']} port={$info['port']} db={$info['db']}<br>";

$r = mysqli_query($conn, "SELECT id, due_date, status FROM tasks WHERE id = 5");
echo "task5 rows=" . mysqli_num_rows($r) . "<br>";
if ($row = mysqli_fetch_assoc($r)) {
  echo "task5 due_date={$row['due_date']} status={$row['status']}<br>";
}

$q = "SELECT id, due_date, status FROM tasks
      WHERE status != 'done' AND due_date IS NOT NULL AND due_date < CURDATE()";
$r = mysqli_query($conn, $q);
echo "manager overdue rows=" . mysqli_num_rows($r) . "<br>";
while ($row = mysqli_fetch_assoc($r)) {
  echo "overdue id={$row['id']} due={$row['due_date']} status={$row['status']}<br>";
}
*/
if (!$conn){
    die("Informationnot available: ".mysqli_connect_error());
}
$sql = "SELECT role from Users WHERE id = $userId";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
    $role = $row["role"];
}
else{
    echo "Failed to retrieve information.";
}

function notificationExists($conn, $userId, $notificationType, $entityType, $entityId){
    $sql = "SELECT notification_id FROM notifications 
    WHERE recipient_user_id = $userId AND notification_type = '$notificationType' AND entity_type = '$entityType'
    AND entity_id  =$entityId";
    $result = mysqli_query($conn, $sql);
    if ($result === false) { die(mysqli_error($conn)); }
    return mysqli_num_rows($result) > 0;
}
function insertNotification($conn, $userId, $notificationType, $entityType, $entityID){//maybe some other params also
    $sql = "INSERT INTO notifications (recipient_user_id, notification_type, entity_type, entity_id,
    marked_read, created_at) VALUES ($userId, '$notificationType', '$entityType', $entityID, 0, NOW())";
    $result = mysqli_query($conn, $sql);
    if ($result === false) { die(mysqli_error($conn)); }
}

if ($role == "employee") {
    $sql = "SELECT task_id FROM task_assignments WHERE user_id = $userId
    AND assigned_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0){
        while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            $taskId = $row["task_id"];
            $notificationType = "New Task Assigned";
            if (!notificationExists($conn, $userId, $notificationType, "task", $taskId)){
                insertNotification($conn, $userId, $notificationType, "task", $taskId);
            }
        }
    }
    $sql = "SELECT tasks.id FROM tasks JOIN task_assignments ON task_assignments.task_id = tasks.id
    WHERE task_assignments.user_id = $userId AND tasks.status != 'done'
    AND tasks.due_date IS NOT NULL AND tasks.due_date < CURDATE()";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0){
        while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            $taskId = $row["id"];
            $notificationType = "Task Overdue";
            if (!notificationExists($conn, $userId, $notificationType, "task", $taskId)){
                insertNotification($conn, $userId, $notificationType, "task", $taskId);
            }
        }
    }
    $sql = "SELECT tasks.id FROM tasks JOIN task_assignments ON task_assignments.task_id = tasks.id
    WHERE task_assignments.user_id = $userId AND tasks.status != 'done'
    AND tasks.due_date IS NOT NULL AND tasks.due_date >= CURDATE()
    AND tasks.due_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0){
        while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            $taskId = $row["id"];
            $notificationType = "Task Deadline Approaching";
            if (!notificationExists($conn, $userId, $notificationType, "task", $taskId)){
                insertNotification($conn, $userId, $notificationType, "task", $taskId);
            }
        }
    }
    
}

if ($role == "teamleader"){
    /*$sql = "SELECT id FROM Projects WHERE team_leader_id = $userId
    AND status != 'completed' AND end_date IS NOT NULL AND end_date < CURDATE()";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0){
        while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            $projectId = $row["id"];
            $notificationType = "Project Overdue";
            if (!notificationExists($conn, $userId, $notificationType, "project", $projectId)){
                insertNotification($conn, $userId, $notificationType, "project", $projectId);
            }
        }
    }*/

    $sql = "SELECT DISTINCT tasks.id FROM tasks JOIN projects ON projects.id = tasks.project_id
    JOIN teams ON teams.project_id = projects.id WHERE teams.team_leader_id = $userId
    AND tasks.status != 'done' AND tasks.due_date IS NOT NULL AND tasks.due_date < CURDATE()";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0){
        while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            $taskId = $row["id"];
            $notificationType = "Task Overdue";
            if (!notificationExists($conn, $userId, $notificationType, "task", $taskId)){
                insertNotification($conn, $userId, $notificationType, "task", $taskId);
            }
        }
    }
    $sql = "SELECT DISTINCT tasks.id FROM tasks JOIN projects ON projects.id = tasks.project_id
    JOIN teams ON teams.project_id = projects.id WHERE teams.team_leader_id = $userId
    AND tasks.status != 'done' AND tasks.due_date IS NOT NULL AND tasks.due_date >= CURDATE()
    AND tasks.due_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0){
        while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            $taskId = $row["id"];
            $notificationType = "Task Deadline Approaching";
            if (!notificationExists($conn, $userId, $notificationType, "task", $taskId)){
                insertNotification($conn, $userId, $notificationType, "task", $taskId);
            }
        }
    }
    $sql = "SELECT DISTINCT tasks.id FROM tasks JOIN projects ON projects.id = tasks.project_id
    JOIN teams ON teams.project_id = projects.id WHERE teams.team_leader_id = $userId AND tasks.status = 'done'
    AND tasks.completed_at IS NOT NULL AND tasks.completed_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0){
        while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            $taskId = $row["id"];
            $notificationType = "Task Completed";
            if (!notificationExists($conn, $userId, $notificationType, "task", $taskId)){
                insertNotification($conn, $userId, $notificationType, "task", $taskId);
            }
        }
    }
}

if ($role == "manager"){
    /*$sql = "SELECT id FROM Projects
    WHERE status != 'completed' AND end_date IS NOT NULL AND end_date < CURDATE()";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0){
        while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            $projectId = $row["id"];
            $notificationType = "Project Overdue";
            if (!notificationExists($conn, $userId, $notificationType, "project", $projectId)){
                insertNotification($conn, $userId, $notificationType, "project", $projectId);
            }
        }
    }*/

    $sql = "SELECT id FROM tasks
    WHERE status != 'done' AND due_date IS NOT NULL AND due_date < CURDATE()";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0){
        while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            $taskId = $row["id"];
            $notificationType = "Task Overdue";
            if (!notificationExists($conn, $userId, $notificationType, "task", $taskId)){
                insertNotification($conn, $userId, $notificationType, "task", $taskId);
            }
        }
    }

    $sql = "SELECT id FROM tasks
    WHERE status != 'done' AND due_date IS NOT NULL AND due_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
    AND due_date >= CURDATE()";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0){
        while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            $taskId = $row["id"];
            $notificationType = "Task Deadline Approaching";
            if (!notificationExists($conn, $userId, $notificationType, "task", $taskId)){
                insertNotification($conn, $userId, $notificationType, "task", $taskId);
            }
        }
    }

    $sql = "SELECT id FROM tasks
    WHERE status = 'done' AND completed_at IS NOT NULL
    AND completed_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0){
        while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            $taskId = $row["id"];
            $notificationType = "Task Completed";
            if (!notificationExists($conn, $userId, $notificationType, "task", $taskId)){
                insertNotification($conn, $userId, $notificationType, "task", $taskId);
            }
        }
    }
}

$sql = "SELECT * FROM notifications WHERE recipient_user_id = $userId
AND entity_type = 'task'
ORDER BY marked_read ASC, created_at DESC";
$result = mysqli_query($conn, $sql);

$notifications = [];
while ($n = mysqli_fetch_array($result, MYSQLI_ASSOC)){
    $n_id = $n["notification_id"];
    $n_type = $n["notification_type"];
    $taskId = $n["entity_id"];
    $isRead = $n["marked_read"] == 1;

    $type = "general"; 
    if ($n_type == "Task Overdue"){$type = "overdue";}
    if ($n_type == "Task Deadline Approaching"){$type = "deadline-soon";}
    if ($n_type == "New Task Assigned"){$type = "new-task";}

    $taskTitle = "";
    $projectName = "";
    $dueDate = null;

    $sql1 = "SELECT tasks.title, tasks.due_date, projects.project_name FROM tasks
    LEFT JOIN projects ON projects.id = tasks.project_id
    WHERE tasks.id = $taskId";
    $result1 = mysqli_query($conn, $sql1);
    if (mysqli_num_rows($result1) > 0){
        $row = mysqli_fetch_array($result1, MYSQLI_ASSOC);
        $taskTitle = $row["title"];
        $projectName = $row["project_name"];
        $dueDate = $row["due_date"];
    }

    $assignedBy = null;
    if($n_type == "New Task Assigned"){
        $sql2 = "SELECT Users.username FROM task_assignments
        JOIN Users ON Users.id = task_assignments.assigned_by
        WHERE task_assignments.task_id = $taskId
        AND task_assignments.user_id = $userId";
        $result2 = mysqli_query($conn, $sql2);
        if(mysqli_num_rows($result2) > 0){
            $row = mysqli_fetch_array($result2, MYSQLI_ASSOC);
            $assignedBy = $row["username"];
        }
    }

    $message = "";
    if($n_type == "Task Overdue"){
        $message = "\"$taskTitle\" was due on $dueDate. Please complete it as soon as possible.";
    }
    elseif($n_type == "Task Deadline Approaching"){
        $message = "\"$taskTitle\" is due on $dueDate.";
    }
    elseif($n_type == "New Task Assigned"){
        $message = "$assignedBy assigned you a new task: \"$taskTitle\".";
    }
    elseif($n_type == "Task Completed"){
        $message = "The task \"$taskTitle\" has been marked as complete.";
    }
    else{
        $message = $n_type. ": ". $taskTitle;
    }
    $time = $n["created_at"];

    $notifications[] = [
        "id" => $n_id,
        "type" => $type,
        "title" => $n_type,
        "message" => $message,
        "taskTitle" => $taskTitle,
        "project" => $projectName,
        "time" => $time,
        "read" => $isRead,
        "assignedBy" => $assignedBy
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Notifications - Make-It-All</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="\..\TeamProjectManage/public/style/mytodo/todo.view.css">
<link rel="stylesheet" href="\..\TeamProjectManage/public/style/nav.css">
<style>
    .notification-item {
        background: white;
        border-radius: 8px;
        border-left: 4px solid;
        padding: 16px;
        margin-bottom: 12px;
        transition: all 0.2s;
        display: flex;
        align-items: start;
        gap: 16px;
    }
    
    .notification-item:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        transform: translateX(4px);
    }
    
    .notification-item.unread {
        background: #f8f9ff;
    }
    
    .notification-item.overdue {
        border-left-color: #dc3545;
    }
    
    .notification-item.deadline-soon {
        border-left-color: #ff9800;
    }
    
    .notification-item.new-task {
        border-left-color: #2196f3;
    }
    
    .notification-item.general {
        border-left-color: #4caf50;
    }
    
    .notification-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    
    .notification-icon.overdue {
        background: #fee;
        color: #dc3545;
    }
    
    .notification-icon.deadline-soon {
        background: #fff3e0;
        color: #ff9800;
    }
    
    .notification-icon.new-task {
        background: #e3f2fd;
        color: #2196f3;
    }
    
    .notification-icon.general {
        background: #e8f5e9;
        color: #4caf50;
    }
    
    .notification-content {
        flex: 1;
    }
    
    .notification-title {
        font-weight: 600;
        margin-bottom: 4px;
        color: #333;
    }
    
    .notification-message {
        color: #666;
        font-size: 0.9rem;
        margin-bottom: 8px;
    }
    
    .notification-meta {
        display: flex;
        align-items: center;
        gap: 16px;
        font-size: 0.85rem;
        color: #999;
    }
    
    .notification-actions {
        display: flex;
        gap: 8px;
        flex-shrink: 0;
    }
    
    .notification-dot {
        width: 8px;
        height: 8px;
        background: #2196f3;
        border-radius: 50%;
        margin-right: 8px;
    }
    
    .filter-tabs {
        display: flex;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    
    .filter-tab {
        padding: 8px 16px;
        border: 2px solid #e0e0e0;
        background: white;
        border-radius: 20px;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 0.9rem;
        font-weight: 500;
    }
    
    .filter-tab:hover {
        border-color: #2196f3;
        color: #2196f3;
    }
    
    .filter-tab.active {
        background: #2196f3;
        border-color: #2196f3;
        color: white;
    }
    
    .notification-badge {
        background: #dc3545;
        color: white;
        border-radius: 12px;
        padding: 2px 8px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-left: 8px;
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }
    
    .empty-state i {
        font-size: 64px;
        margin-bottom: 16px;
        opacity: 0.3;
    }
</style>
</head>
<body>

<?php view('partials/nav.php') ?>

<div class="main-content" id="mainContent">
    <nav class="navbar bg-light px-4">
        <div class="container-fluid">
            <div class="navbar-brand">
                <button class="sidebar-toggle-inline me-3" id="sidebarToggleInline">
                    <i class="fas fa-bars"></i>
                </button>
                <img src="\..\TeamProjectManage/public/images/logo.png" alt="Make-It-All logo" width="40" class="me-2">
            </div>
        </div>
    </nav>

    <div class="container-fluid p-4">
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h1 class="mb-0">
                            Notifications
                        </h1>
                    </div>
                </div>
                
                <div class="filter-tabs">
                    <button class="filter-tab active" data-filter="all">
                        <i class="fas fa-inbox me-2"></i>All
                    </button>
                    <button class="filter-tab" data-filter="overdue">
                        <i class="fas fa-exclamation-circle me-2"></i>Overdue
                    </button>
                    <button class="filter-tab" data-filter="deadline-soon">
                        <i class="fas fa-clock me-2"></i>Deadline Soon
                    </button>
                    <button class="filter-tab" data-filter="new-task">
                        <i class="fas fa-plus-circle me-2"></i>New Tasks
                    </button>
                    <button class="filter-tab" data-filter="unread">
                        <i class="fas fa-envelope me-2"></i>Unread
                    </button>
                </div>
            </div>
        </div>
        
        <div id="notificationsContainer">
            <!-- Notifications will be rendered here -->
        </div>
        
        <div id="emptyState" class="empty-state" style="display: none;">
            <i class="fas fa-bell-slash"></i>
            <h4>No Notifications</h4>
            <p>You're all caught up! Check back later for updates.</p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
<?php requireModule(['nav']) ?>
<script>

const notifications = <?php echo json_encode($notifications);?>;

/* Sample notification data
const notifications = [
    {
        id: 1,
        type: 'overdue',
        title: 'Task Overdue',
        message: 'Fix login bug was due on Oct 14, 2025. Please complete it as soon as possible.',
        taskTitle: 'Fix login bug',
        project: 'Bug Fixes',
        time: '2 hours ago',
        read: false
    },
    {
        id: 2,
        type: 'deadline-soon',
        title: 'Deadline Approaching',
        message: 'Update project documentation is due tomorrow (Oct 15, 2025).',
        taskTitle: 'Update project documentation',
        project: 'Documentation',
        time: '4 hours ago',
        read: false
    },
    {
        id: 3,
        type: 'new-task',
        title: 'New Task Assigned',
        message: 'Sarah Johnson assigned you a new task: Implement user authentication.',
        taskTitle: 'Implement user authentication',
        project: 'Development',
        assignedBy: 'Sarah Johnson',
        time: '5 hours ago',
        read: false
    },
    {
        id: 4,
        type: 'deadline-soon',
        title: 'Deadline Approaching',
        message: 'Code review for PR #234 is due in 2 days (Oct 16, 2025).',
        taskTitle: 'Code review for PR #234',
        project: 'Development',
        time: '8 hours ago',
        read: false
    },
    {
        id: 5,
        type: 'new-task',
        title: 'New Task Assigned',
        message: 'Mike Chen assigned you a new task: Create mobile wireframes.',
        taskTitle: 'Create mobile wireframes',
        project: 'UI Design',
        assignedBy: 'Mike Chen',
        time: '1 day ago',
        read: false
    },
    {
        id: 6,
        type: 'general',
        title: 'Task Completed',
        message: 'Your task "Deploy to staging" has been marked as complete.',
        taskTitle: 'Deploy to staging',
        project: 'DevOps',
        time: '2 days ago',
        read: true
    },
    {
        id: 7,
        type: 'deadline-soon',
        title: 'Deadline Approaching',
        message: 'Design new dashboard layout is due in 5 days (Oct 20, 2025).',
        taskTitle: 'Design new dashboard layout',
        project: 'UI Design',
        time: '3 days ago',
        read: true
    }
];*/

let currentFilter = 'all';

function getIconClass(type) {
    switch(type) {
        case 'overdue': return 'fa-exclamation-circle';
        case 'deadline-soon': return 'fa-clock';
        case 'new-task': return 'fa-plus-circle';
        case 'general': return 'fa-check-circle';
        default: return 'fa-bell';
    }
}

function createNotificationHTML(notification) {
    const unreadClass = notification.read ? '' : 'unread';
    const unreadDot = notification.read ? '' : '<span class="notification-dot"></span>';
    
    return `
        <div class="notification-item ${notification.type} ${unreadClass}" data-id="${notification.id}" data-type="${notification.type}" data-read="${notification.read}">
            <div class="notification-icon ${notification.type}">
                <i class="fas ${getIconClass(notification.type)}"></i>
            </div>
            <div class="notification-content">
                <div class="notification-title">
                    ${unreadDot}${notification.title}
                </div>
                <div class="notification-message">${notification.message}</div>
                <div class="notification-meta">
                    <span><i class="far fa-clock me-1"></i>${notification.time}</span>
                    <span><i class="fas fa-folder me-1"></i>${notification.project}</span>
                    ${notification.assignedBy ? `<span><i class="far fa-user me-1"></i>By ${notification.assignedBy}</span>` : ''}
                </div>
            </div>
            <div class="notification-actions">
                ${!notification.read ? `<button class="btn btn-sm btn-outline-primary mark-read-btn" title="Mark as read"><i class="fas fa-check"></i></button>` : ''}
                <button class="btn btn-sm btn-outline-danger delete-btn" title="Delete"><i class="fas fa-trash"></i></button>
            </div>
        </div>
    `;
}

function renderNotifications() {
    const container = document.getElementById('notificationsContainer');
    const emptyState = document.getElementById('emptyState');
    
    let filteredNotifications = notifications;
    
    if (currentFilter === 'unread') {
        filteredNotifications = notifications.filter(n => !n.read);
    } else if (currentFilter !== 'all') {
        filteredNotifications = notifications.filter(n => n.type === currentFilter);
    }
    
    if (filteredNotifications.length === 0) {
        container.style.display = 'none';
        emptyState.style.display = 'block';
    } else {
        container.style.display = 'block';
        emptyState.style.display = 'none';
        container.innerHTML = filteredNotifications.map(createNotificationHTML).join('');
    }

    attachEventListeners();
}

function attachEventListeners() {
    console.log("attachEventListeners called", document.querySelectorAll(".delete-btn").length);
    // Mark as read buttons
    document.querySelectorAll('.mark-read-btn').forEach(btn => {
        btn.addEventListener('click', async (e) => {
            console.log("MARK READ CLICKED", e.target);
            e.stopPropagation();
            const notificationItem = e.currentTarget.closest('.notification-item');
            const id = String(notificationItem.dataset.id);
            const formData = new FormData();
            formData.append("notification_id", id);
            formData.append("action", "mark_read");
            const result = await fetch("/TeamProjectManage/public/index.php/notification/handler", {
            method: "POST", 
            body: formData
            });

            console.log("FETCH DONE", result.status);
            const text = await result.text();
            console.log("RESPONSE BODY", text);
            if (!result.ok) {
            alert(`Failed: ${result.status}\n${text}`);
            return;
            }

            if (result.ok) {
                const notification = notifications.find(n => String(n.id) === id);
                if (notification) {
                    notification.read = true;
                    renderNotifications();
                }
            }
            else{
                alert("Failed to mark as read");
            }
        });
    });

    
  
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', async (e) => {
            console.log("DELETE CLICKED", e.target);
            e.stopPropagation();
            const notificationItem = e.currentTarget.closest('.notification-item');
            const id = String(notificationItem.dataset.id);
            const formData = new FormData();
            formData.append("notification_id", id);
            formData.append("action", "delete");
            const result = await fetch("/TeamProjectManage/public/index.php/notification/handler", {
                method: "POST", 
                body: formData
            });

            console.log("FETCH DONE", result.status);
            const text = await result.text();
            console.log("RESPONSE BODY", text);
            if (!result.ok) {
            alert(`Failed: ${result.status}\n${text}`);
            return;
            }
            
            if (result.ok) {
                const index = notifications.findIndex(n => String(n.id) === id);
                if (index > -1) {
                    notifications.splice(index, 1);
                    renderNotifications();
                }
            }
            else{
                alert("Failed to delete notification");
            }
        });
    });
}


document.querySelectorAll('.filter-tab').forEach(tab => {
    tab.addEventListener('click', () => {
        document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        currentFilter = tab.dataset.filter;
        renderNotifications();
    });
});

renderNotifications();
</script>
</body>
</html>