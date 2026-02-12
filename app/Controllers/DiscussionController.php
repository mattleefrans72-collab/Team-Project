<?php
namespace App\Controllers;

class DiscussionController {
  public function index() {
    view('discussion/discussion.view.php');
  }

  public function handler() {
    header('Content-Type: application/json');

    $userId = (int)($_SESSION["user"]["id"] ?? 0);
    if (!$userId) {
      http_response_code(401);
      echo json_encode(["ok" => false, "error" => "not_authenticated"]);
      return;
    }

    $conn = mysqli_connect("localhost:3306", "phpmyadmin", "Password123", "TeamProject");
    if (!$conn) {
      http_response_code(500);
      echo json_encode(["ok" => false, "error" => "db_connect_failed"]);
      return;
    }

    $action = $_POST["action"] ?? "";
    $postId  = (int)($_POST["post_id"] ?? 0);

    if ($action === "get_comments") {
      $comments = [];
      $sql = "SELECT u.username, c.comment_content, c.created_by_user_id, c.comment_id
              FROM comments c
              JOIN Users u ON u.id = c.created_by_user_id
              WHERE c.post_id = $postId
              ORDER BY c.comment_date ASC";
      $result = mysqli_query($conn, $sql);

      if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
          $comments[] = [
            "id" => (int)$row["comment_id"],
            "userId" => (int)$row["created_by_user_id"],
            "user" => $row["username"],
            "text" => $row["comment_content"]
          ];
        }
      }

      echo json_encode(["ok" => true, "comments" => $comments]);
      return;
    }

    if ($action === "add_comment") {
      $content = trim($_POST["comment_content"] ?? "");
      if ($postId <= 0 || $content === "") {
        http_response_code(400);
        echo json_encode(["ok" => false]);
        return;
      }

      $safe = mysqli_real_escape_string($conn, $content);
      $sql = "INSERT INTO comments (post_id, created_by_user_id, comment_content, comment_date)
              VALUES ($postId, $userId, '$safe', NOW())";
      $ok = mysqli_query($conn, $sql);

      if (!$ok) {
        http_response_code(500);
        echo json_encode(["ok" => false, "error" => mysqli_error($conn)]);
        return;
      }

      echo json_encode(["ok" => true, "comment_id" => (int)mysqli_insert_id($conn)]);
      return;
    }

    if ($action === "delete_post") {
      if ($postId <= 0) { http_response_code(400); echo json_encode(["ok"=>false]); return; }

      mysqli_query($conn, "DELETE FROM comments WHERE post_id = $postId");
      $ok = mysqli_query($conn, "DELETE FROM posts WHERE post_id = $postId");

      echo json_encode(["ok" => (bool)$ok]);
      return;
    }

    if ($action === "edit_post") {
      $title = trim($_POST["title"] ?? "");
      $desc  = trim($_POST["description"] ?? "");
      if ($postId <= 0 || $title === "" || $desc === "") {
        http_response_code(400);
        echo json_encode(["ok" => false]);
        return;
      }

      $t = mysqli_real_escape_string($conn, $title);
      $d = mysqli_real_escape_string($conn, $desc);
      $ok = mysqli_query($conn, "UPDATE posts SET post_title='$t', post_content='$d' WHERE post_id=$postId");

      echo json_encode(["ok" => (bool)$ok]);
      return;
    }

    if ($action === "create_post") {
      $title = trim($_POST["title"] ?? "");
      $desc  = trim($_POST["description"] ?? "");
      $topicId = (int)($_POST["topic_id"] ?? 0);

      if ($title === "" || $desc === "" || $topicId <= 0) {
        http_response_code(400);
        echo json_encode(["ok" => false]);
        return;
      }

      $t = mysqli_real_escape_string($conn, $title);
      $d = mysqli_real_escape_string($conn, $desc);

      $ok = mysqli_query($conn, "INSERT INTO posts(post_title, post_content, topic_id, created_by_user_id, post_date)
                                 VALUES('$t', '$d', $topicId, $userId, NOW())");

      if (!$ok) {
        http_response_code(500);
        echo json_encode(["ok" => false, "error" => mysqli_error($conn)]);
        return;
      }

      $newId = (int)mysqli_insert_id($conn);
      $r = mysqli_query($conn, "SELECT post_date FROM posts WHERE post_id = $newId");
      $row = $r ? mysqli_fetch_assoc($r) : null;

      echo json_encode(["ok" => true, "post_id" => $newId, "post_date" => $row["post_date"] ?? null]);
      return;
    }

    http_response_code(400);
    echo json_encode(["ok" => false, "error" => "invalid_action"]);
  }
}
