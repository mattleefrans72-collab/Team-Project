<?php 
namespace App\Controllers;
use App\Http\Forms\LoginForm;
use App\Core\Authenticator;
use App\Core\Session;
use App\Core\App;
use PDOException;

class SessionController {
  public function index() {
    view('session/create.view.php', ["errors" => Session::get("errors") ?? []]);

    $hashed = isset($_COOKIE['remember_me']) ? hash('sha256', $_COOKIE['remember_me']) : null;

    if ($hashed) {
      $user = Authenticator::validateToken($_COOKIE['remember_me']);
    }    
  }
  public function store () {
    $email = $_POST["email"];
    $password = $_POST["password"];
    $rememberMe = isset($_POST['rememberMe']);

    $form = LoginForm::validate(["email" => $email, "password" => $password]);

    $sighnedIn = (new Authenticator)->attemp($email, $password, $rememberMe);

    if (!$sighnedIn) {
      $form->error("email", "No matching account found for that email and current password")->throw();
    }    
  }
  public function destroy () {
    Authenticator::logout();

    header("location: /TeamProjectManage/public/");
    exit();
  }

  public function forgotPassword() {
    view('session/recovery.view.php', ["errors" => Session::get("errors") ?? [], "success" => Session::get("success")]);
  }
  public function forgotPasswordPost() {
    $email = $_POST["email"];

    $form = LoginForm::validate(["email" => $email]);

    $db = App::resolve("Core\Database");

    try {
      $db->query("INSERT INTO Reset (email) SELECT u.email FROM Users u WHERE u.email = :email", ["email" => $email]);
    } catch (PDOException $e) {
      if ($e->getCode() === '23000') {
        //no need to throw
      } else {
        throw $e; 
    }
    }
    

    Session::flash("success", "If the email exists, we'll send a request to your manager for password reset.");
    redirect("/TeamProjectManage/public/index.php/forgot-password");
  }
}