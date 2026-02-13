<?php
namespace App\Controllers;

use mysqli;

class NotificationController {
  public function index() {
    view('notification/notification.view.php');
  }

  public function handler() {
    // Return plain text (or JSON) and stop view rendering
    header('Content-Type: application/json');

    $userId = (int)($_SESSION["user"]["id"] ?? 0);
    if (!$userId) {
      http_response_code(401);
      echo json_encode(["ok" => false, "error" => "Not logged in"]);
      return;
    }

    $conn = mysqli_connect("localhost:3306", "phpmyadmin", "Password123", "TeamProject");
    if (!$conn) {
      http_response_code(500);
      echo json_encode(["ok" => false, "error" => "DB connection failed"]);
      return;
    }

    $action = $_POST["action"] ?? "";
    $notificationId = (int)($_POST["notification_id"] ?? 0);

    if ($notificationId <= 0) {
      http_response_code(400);
      echo json_encode(["ok" => false, "error" => "Invalid notification_id"]);
      return;
    }

    if ($action === "mark_read") {
      $sql = "UPDATE notifications
              SET marked_read = 1
              WHERE notification_id = $notificationId AND recipient_user_id = $userId";
    } elseif ($action === "delete") {
      $sql = "DELETE FROM notifications
              WHERE notification_id = $notificationId AND recipient_user_id = $userId";
    } else {
      http_response_code(400);
      echo json_encode(["ok" => false, "error" => "Invalid action"]);
      return;
    }

    $ok = mysqli_query($conn, $sql);
    if (!$ok) {
      http_response_code(500);
      echo json_encode(["ok" => false, "error" => mysqli_error($conn)]);
      return;
    }

    echo json_encode(["ok" => true]);
  }
}
