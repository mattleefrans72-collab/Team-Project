<?php
namespace App\Controllers;

use App\Core\Upload;
use Exception;
use App\Core\App;

class SettingsController {
  public function index() {
    $db = App::resolve("Core\Database");
    $user = $db->query("SELECT * FROM Users WHERE id = :id", ["id" => $_SESSION["user"]["id"]])->fetch();
    $teams = $db->query("SELECT * FROM teams t JOIN team_members tm ON t.id = tm.team_id WHERE tm.user_id = :id", ["id" => $_SESSION["user"]["id"]])->fetchAll();
    view('settings/settings.view.php', ["user" => $user, "teams" => $teams]);
  }
  public function updateProfile() {
    $uploader = new Upload(base_path('public/uploads'));
    $firstName = $_POST['first_name'] ?? ''; 
    $lastName = $_POST['last_name'] ?? ''; 

    $db = App::resolve("Core\Database"); 
    $db->query("UPDATE Users SET first_name = :first_name, last_name = :last_name WHERE id = :id", ['first_name' => $firstName, 'last_name' => $lastName, 'id' => $_SESSION['user']['id']]);
    try {
        $filename = $uploader->upload($_FILES['profile_pic']);

        if ($filename) {
            $db->query("UPDATE Users SET profile_picture = :profile_picture WHERE id = :id", ['profile_picture' => $filename, 'id' => $_SESSION['user']['id']]);
        }

        redirect('/TeamProjectManage/public/index.php/settings#profile');
        exit;

    } catch (Exception $e) {
        echo $e->getMessage();
    }
  }
}