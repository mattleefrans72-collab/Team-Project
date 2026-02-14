<?php
namespace App\Controllers;

use App\Core\Upload;
use Exception;
use App\Core\App;
use App\Http\Forms\SecurityForm;
use App\Core\Validator;
use App\Core\Session;

class SettingsController {
  public function index() {
    $db = App::resolve("Core\Database");
    $user = $db->query("SELECT * FROM Users WHERE id = :id", ["id" => $_SESSION["user"]["id"]])->fetch();
    $teams = $db->query("SELECT * FROM teams t JOIN team_members tm ON t.id = tm.team_id WHERE tm.user_id = :id", ["id" => $_SESSION["user"]["id"]])->fetchAll();
    view('settings/settings.view.php', ["user" => $user, "teams" => $teams, "errors" => Session::get("errors") ?? [], "success" => Session::get("success") ?? ""]);
  }
  public function updateProfile() {
    $uploader = new Upload(base_path('public/uploads'));
    $firstName = $_POST['first_name'] ?? ''; 
    $lastName = $_POST['last_name'] ?? '';
    $resetAvatar = $_POST['reset_avatar'] ?? '0';

    $db = App::resolve("Core\Database"); 
    $db->query("UPDATE Users SET first_name = :first_name, last_name = :last_name WHERE id = :id", ['first_name' => $firstName, 'last_name' => $lastName, 'id' => $_SESSION['user']['id']]);
    $user = $db->query("SELECT * FROM Users WHERE id = :id", ['id' => $_SESSION['user']['id']])->fetch();

    if ($resetAvatar === '1') {
        $uploader->unlink($user['profile_picture']);
        $db->query("UPDATE Users SET profile_picture = NULL WHERE id = :id", ['id' => $_SESSION['user']['id']]);
        redirect('/TeamProjectManage/public/index.php/settings#profile');
        exit;
    }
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
  public function updateSecurity() {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    $form = SecurityForm::validate([ "password" => $newPassword, "password2" => $confirmPassword ]);

    if (Validator::newPassword($newPassword)) { 
      $db = App::resolve("Core\Database"); 
      $user = $db->query("SELECT * FROM Users WHERE id = :id", ["id" => $_SESSION["user"]["id"]])->fetch(); 

      if (password_verify($currentPassword, $user["password_hash"])) { 
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT); 
        $db->query("UPDATE Users SET password_hash = :password WHERE id = :id", ["password" => $hashedPassword, "id" => $_SESSION["user"]["id"]]);
        Session::flash('success', 'Your password has been updated successfully.'); 
        redirect('/TeamProjectManage/public/index.php/settings#security'); 
        exit; 
      } else { 
        $form->error("current_password", "Current password is incorrect")->throw(); 
      } 

    } else { 
      if (!in_array("Length", Validator::newPasswordRequiredStrenth($newPassword))) { 
        $form->error("new_password", "Password must be at least 8 characters long"); 
      } 
      if (!in_array("Lowercase", Validator::newPasswordRequiredStrenth($newPassword))) { 
        $form->error("new_password", "Password must contain at least one lowercase letter"); 
      } 
      if (!in_array("Uppercase", Validator::newPasswordRequiredStrenth($newPassword))) { 
        $form->error("new_password", "Password must contain at least one uppercase letter"); 
      } 
      if (!in_array("Number", Validator::newPasswordRequiredStrenth($newPassword))) { 
        $form->error("new_password", "Password must contain at least one number"); 
      } 
      if (!in_array("Special char", Validator::newPasswordRequiredStrenth($newPassword))) { 
        $form->error("new_password", "Password must contain at least one special character"); 
      } 

       $form->throw();
    }

  }
  public function reset() {
    requireReauth();

    $db = App::resolve("Core\Database");
    $users = $db->query("SELECT * FROM Reset WHERE reset_date IS NULL")->fetchAll();
    view('settings/reset.view.php', ['users' => $users]);

  }

  public function resetPost() {
    $email = $_POST['email'] ?? '';

    $db = App::resolve("Core\Database");
    $db->query("UPDATE Users SET password_hash = NULL WHERE email = :email", ["email" => $email]);
    $db->query("UPDATE Reset SET reset_date = NOW() WHERE email = :email", ["email" => $email]);

    view('/TeamProjectManage/public/index.php/settings/reset', ['success' => "Password reset successfully for {$email}"]);
    exit;
  }
  public function confirmPassword() {
    view('settings/confirm_password.view.php');
  }
  public function confirmPasswordPost(){
    $password = $_POST['password'];

    $db = App::resolve("Core\Database"); 
    $user = $db->query("SELECT * FROM Users WHERE id = :id", ["id" => $_SESSION["user"]["id"]])->fetch(); 

    if (!password_verify($password, $user["password_hash"])) {
        view('settings/confirm_password.view.php', ['error' => 'Incorrect password']);
        return;
    }

    $_SESSION['reauthenticated_at'] = time();
    redirect('/TeamProjectManage/public/index.php/settings/reset');
  }
}   