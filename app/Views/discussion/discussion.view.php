<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user"]["id"])){
    http_response_code(401);
    exit;
}
$userId = $_SESSION["user"]["id"];
$servername = "localhost:3306";
$dbname = "TeamProject";
$username = "phpmyadmin";
$password = "Password123";
$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn){
    die("Informationnot available: ".mysqli_connect_error());
}
$sql = "SELECT p.post_id, p.post_title, p.post_content, p.post_date, t.topic_name,
COALESCE(cc.comment_count, 0) AS comment_count
FROM posts p JOIN topics t ON t.topic_id = p.topic_id 
LEFT JOIN (SELECT post_id, COUNT(*) AS comment_count FROM comments GROUP by post_id) cc
ON cc.post_id = p.post_id
ORDER BY p.post_id DESC";
$result = mysqli_query($conn, $sql);
$discussions = [];
if (mysqli_num_rows($result) > 0){
    while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
        $title = $row["post_title"] ?? "";
        $discussions[] = [
            "id" => (int)$row["post_id"],
            "title" => $title,
            "description" => $row["post_content"],
            "timeAgo" => $row["post_date"],
            "comments" => (int)$row["comment_count"],
            "commentsList" => [],
            "avatar" => "https://ui-avatars.com/api/?name=".urlencode($title ?: "User"),
            "category" => $row["topic_name"],
            "delete" => true,
            "edit" => true 
            ];
    }
}
?>

<?php
$BASE_URL = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Knowledge Base - Make-It-All</title>
<style>
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="<?php echo $BASE_URL?>/style/discussion/discussion-style.css">
</head>
<body>

<button class="sidebar-toggle" id="sidebarToggle">
    <i class="fas fa-bars"></i>
</button>


<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Navigation sidebar that contains all parts of the system -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h5 class="mb-1">Make-It-All</h5>
        <small>Productivity System</small>
    </div>
    <ul class="sidebar-menu">
        <li>
            <a href="my-todo.html">
                <i class="fas fa-tasks"></i>
                <span>Tasks</span>
            </a>
        </li>
        <li>
            <a href="my-list.html">
                <i class="fas fa-list"></i>
                <span>My List</span>
            </a>
        </li>
        <li>
            <a href="Team-Board_Employee.html">
                <i class="fas fa-chart-line"></i>
                <span>Team board</span>
            </a>
        </li>
        <li>
            <a href="chat.html">
                <i class="fas fa-users"></i>
                <span>Chat</span>
            </a>
        </li>
        <li>
            <a href="teamProjectCalendar.html">
                <i class="fas fa-calendar"></i>
                <span>Calendar</span>
            </a>
        </li>
        <li>
            <a href="notifications.html">
                <i class="fas fa-bell"></i>
                <span>Notifications</span>
            </a>
        </li>
        <li>
            <a href="index.php">
                <i class="fas fa-book"></i>
                <span>Knowledge Base</span>
            </a>
        </li>
        <li>
            <a href="personal-discussion.html" class="active">
                <i class="fas fa-comments"></i>
                <span>Browse Topics</span>
            </a>
        </li>
        <li>
            <a href="settings.html">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
        </li>
        <li>
            <a href="logout.html">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </li>
    </ul>
</div>


<div class="main-content">
<header>
        <p id="topic">All Posts</p>
        <input type="text" placeholder="Search discussions..." id="search" class="form-control">
        <button id="search-button"><i class="fas fa-search"></i></button>
        <button id="create">Create New Discussion</button>
        <img src="<?php echo $BASE_URL?>/images/profile-picture.jpg" alt="Profile" id="pfp">
</header>

<!-- Modal that allows users to create a new discussion-->
    <div id="create-modal" class="modal" style="display:none;">
        <div class="modal-content">
            <h3>Create New Discussion</h3>
            <input type="text" id="newTitle" placeholder="Discussion Title" class="form-control">
            <label for="categories">Category:</label>
            <div class="custom-select">
            <select id="categories" name="categories">
                <option value=""disabled selected hidden></option>
                <option value="1">Development</option>
                <option value="2">IT Support</option>
                <option value="3">Operations</option>
                <option value="4">General</option>
            </select>
            </div>
            <textarea id="newDescription" placeholder="Description" class="form-control"></textarea>
            <button id="submitDiscussion" class="btn btn-success">Create</button>
            <button id="cancelCreate" class="btn btn-secondary">Cancel</button>
        </div>
    </div>

    <!-- Panel for viewing a discussion and its comments-->
    <div id="discussion-view" class="panel" style="display:none;">
      <div class="panel-content">
        <div class="discussion-header">
          <img src="<?php echo $BASE_URL?>/images/profile-picture.jpg" alt="User profile" class="discussion-avatar">
          <h3 id="discussion-title"></h3>
        </div>
        <p id="discussion-description"></p>
        <div id="discussion-comments" class="mb-2"></div>
        <textarea id="new-comment" placeholder="Add a comment..." class="form-control mb-2"></textarea>
        <button id="submit-comment" class="btn btn-primary">Comment</button>
        <button id="close-view" class="btn btn-secondary">Close</button>
      </div>
    </div>
    
	<!-- Modal for confirming the deletion of a discussion-->
    <div id="delete-modal" class="modal" style="display:none;">
        <div class="modal-content" style="text-align:center;">
            <h4>Are you sure you want to delete this discussion?</h4>
            <button id="confirmDelete" class="btn btn-danger">Yes, Delete</button>
            <button id="cancelDelete" class="btn btn-secondary">Cancel</button>
        </div>
    </div>

    <!--Modal for editing a discussion, both confirm and cancel-->
    <div id="edit-modal" class="modal" style="display:none;">
  <div class="modal-content">
    <h3>Edit Discussion</h3>

    <input
      type="text"
      id="editTitle"
      class="form-control mb-2"
      placeholder="Edit title"
    >

    <textarea
      id="editDescription"
      class="form-control mb-2"
      placeholder="Edit description"
    ></textarea>

    <button id="confirmEdit" class="btn btn-primary">Save Changes</button>
    <button id="cancelEdit" class="btn btn-secondary">Cancel</button>
  </div>
</div>


<div class="discussion-section">
  <div class="catbar-wrap">
    <button class="scroll-btn left">‹</button>
    <nav class="catbar">
     <button class="cat active" data-cat="all">All</button>
     <button class="cat" data-cat="Development">Development</button>
     <button class="cat" data-cat="IT Support">IT Support</button>
     <button class="cat" data-cat="Operations">Operations</button>
     <button class="cat" data-cat="General">General</button>
    </nav>
    <button class="scroll-btn right">›</button>
  </div>
    
    <!-- Container where all discussion cards are dynamically rendered -->
    <div id="discussion-container"></div>
</div>

<section id="topics">
</section>
<script>
window.APP_BASE = "/TeamProjectManage/public";
</script>
<script id="discussions-json" type="application/json">
<?php echo json_encode($discussions) ?>
</script>
<script src="<?php echo $BASE_URL?>/script/script.js"></script>
<!-- -
// const sidebar = document.getElementById('sidebar');
// const sidebarToggle = document.getElementById('sidebarToggle');
// const sidebarOverlay = document.getElementById('sidebarOverlay');

// function openSidebar() {
//     sidebar.classList.add('open');
//     sidebarOverlay.classList.add('show');
// }

// function closeSidebar() {
//     sidebar.classList.remove('open');
//     sidebarOverlay.classList.remove('show');
// }

// sidebarToggle.addEventListener('click', () => {
//     if (sidebar.classList.contains('open')) {
//         closeSidebar();
//     } else {
//         openSidebar();
//     }
// });
-->
</body>
</html>