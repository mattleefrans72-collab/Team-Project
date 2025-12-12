<?php
namespace App\Controllers;

use App\Core\Session;
use App\Http\Forms\RegisterForm;
use App\Core\App;
use App\Core\Authenticator;
use App\Core\ValidationExeption;

class RegistrationController {
  public function index() {
    view('registration/create.view.php', ['errors' => Session::get('errors') ?? []]);
  }
  public function store() {
    $email = $_POST["email"];
    $password = $_POST["password"];
    $password2 = $_POST["password2"];
    
    $form = RegisterForm::validate(["email" => $email, "password" => $password, "password2" => $password2]);

    $db = App::resolve("Core\Database");

    $user = $db->query("SELECT * FROM Users WHERE email = :email", ["email" => $email])->fetch();

    $registered = $user["password_hash"] !== null;
    
    $errors = [];

    if(!$user){
      $errors["email"] = "Email address is not registered to the company";
    }
    if($registered){
      $errors["email"] = "Email address is already in use. Try login in";
    }

    if(!empty($errors)) {
      ValidationExeption::throw($errors, ["email" => $email]);
    }
    
    $db->query("UPDATE Users SET password_hash = :password WHERE email = :email", ["email" => $email, "password" => password_hash($password, PASSWORD_DEFAULT)]);
    $permission = $user["role"];
    $id = $user["id"];
    dd($permission);

    Authenticator::login(["id" => $id, "email" => $email, "permission" => $permission]);

    if ($_SESSION['user']['permission'] == 'manager' || $_SESSION['user']['permission'] == 'teamleader') {
      redirect('/TeamProjectManage/public/index.php/dashboard');
    } else {
      redirect('/TeamProjectManage/public/index.php/todo');
    }
  }
}