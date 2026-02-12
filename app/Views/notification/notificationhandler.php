<?php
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
    http_response_code(500);
    echo "DB connection failed";
    exit;
}
$action = $_POST["action"] ?? "";
$notificationId = isset($_POST["notification_id"]) ? $_POST["notification_id"] : 0;

if ($action == "mark_read"){
    $sql = "UPDATE notifications SET marked_read = 1
    WHERE notification_id = $notificationId AND recipient_user_id = $userId";
    mysqli_query($conn, $sql);
}
else if ($action == "delete"){
    $sql = "DELETE FROM notifications
    WHERE notificaiton_id = $notificationId AND recipient_user_id = $userId";
    mysqli_query($conn, $sql);
}
else{
    http_response_code(400);
}
?>