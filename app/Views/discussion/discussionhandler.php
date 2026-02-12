<?php
header("Content-Type: application/json; charset=utf-8");
if (!isset($_SESSION["user"]["id"])){
    http_response_code(401);
    echo json_encode(["ok" => false, "error" => "not_authenticated"]);
    exit;
}
$postId = isset($_POST["post_id"]) ? (int)$_POST["post_id"]: 0;
$userId = (int)$_SESSION["user"]["id"];
$servername = "localhost:3306";
$dbname = "TeamProject";
$username = "phpmyadmin";
$password = "Password123";
$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn){
    http_response_code(500);
    exit;
}
$comments = [];
$action = $_POST["action"] ?? "";
if($action == "get_comments"){
    $sql = "SELECT u.username, c.comment_content, c.created_by_user_id, c.comment_id FROM comments c
    JOIN Users u ON u.user_id = c.created_by_user_id
    WHERE c.post_id = $postId
    ORDER BY c.comment_date ASC";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0){
        while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            $comments[] = [
                "id" => (int)$row["comment_id"],
                "userId" => (int)$row["created_by_user_id"],
                "user" => $row["username"],
                "text" => $row["comment_content"]
    ];
        }
    }
    echo json_encode(["ok" => true, "comments" => $comments]);
    exit;   
}
else if($action == "add_comment"){
    $content = trim($_POST["comment_content"] ?? "");
    if($content == ""){
        echo json_encode(["ok" => false]);
        exit;
    }
    $sql = "INSERT INTO comments (post_id, created_by_user_id, comment_content, comment_date)
    VALUES($postId, $userId,'".mysqli_real_escape_string($conn, $content)."' , NOW())";
    $ok = mysqli_query($conn, $sql);
    if(!$ok){
        echo json_encode(["ok" => false]);
        exit;
    }
    $newId = (int)mysqli_insert_id($conn);
    echo json_encode(["ok" => true, "comment_id" => $newId]);
    exit;
}
else if ($action == "delete_post"){
    $sql = "DELETE FROM comments WHERE post_id = $postId";
    mysqli_query($conn, $sql);
    $sql = "DELETE FROM posts WHERE post_id = $postId";
    mysqli_query($conn, $sql);
    echo json_encode(["ok" => true]);
    exit;
}
else if($action == "edit_post"){
    $title = trim($_POST["title"] ?? "");
    $desc = trim($_POST["description"] ?? "");
    if($title == "" || $desc == ""){
        echo json_encode(["ok" => false]);
        exit;
    }
    $sql = "UPDATE posts SET post_title = '".mysqli_real_escape_string($conn, $title)."',
    post_content = '".mysqli_real_escape_string($conn, $desc)."' WHERE post_id = $postId";
    mysqli_query($conn, $sql);
    echo json_encode(["ok" => true]);
    exit;
    }
else if($action == "create_post"){
    $title = trim($_POST["title"] ?? "");
    $desc = trim($_POST["description"] ?? "");
    $topicId = (int)($_POST["topic_id"] ?? 0);
    if($title == "" || $desc == "" || $topicId == 0){
        echo json_encode(["ok" => false]);
        exit;
    }
    $sql = "INSERT INTO posts(post_title, post_content, topic_id, created_by_user_id, post_date)
    VALUES('".mysqli_real_escape_string($conn, $title)."', '".mysqli_real_escape_string($conn, $desc)."', $topicId, $userId, NOW())";
    mysqli_query($conn, $sql);
    $newId = (int)mysqli_insert_id($conn);
    $result = mysqli_query($conn, "SELECT post_date FROM posts WHERE post_id = $newId");
    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $postDate = $row["post_date"];
    }
    echo json_encode(["ok" => true, "post_id" => $newId, "post_date" => $postDate]);
    exit;
}
else if($action == "delete-comment"){
    $commentId = isset($_POST["comment_id"]) ? (int)$_POST["comment_id"] : 0;
    if ($commentId <= 0){
        echo json_encode(["ok" => false]);
        exit;
    }
    $ok = mysqli_query($conn, "DELETE FROM comments WHERE comment_id = $commentId");
    echo json_encode(["ok" => $ok]);
    exit;
}
else if($action == "edit_comment"){
    $commentId = isset($_POST["comment_id"]) ? (int)$_POST["comment_id"] : 0;
    $content = trim($_POST["comment_content"] ?? "");
    if ($commentId <= 0 || $content == ""){
        echo json_encode(["ok" => false]);
        exit;
    }
    $sql = "UPDATE comments SET comment_content = '".mysqli_real_escape_string($conn, $content).
    "' WHERE comment_id = $commentId";
    $ok = mysqli_query($conn, $sql);
    echo json_encode(["ok" => $ok]);
    exit;
}
else{
    exit;
}
?>