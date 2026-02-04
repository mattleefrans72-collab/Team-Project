<?php 
namespace App\Controllers;
use App\Http\Forms\LoginForm;
use App\Core\Authenticator;
use App\Core\Session;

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
}