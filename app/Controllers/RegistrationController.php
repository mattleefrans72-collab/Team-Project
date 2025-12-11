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

    $errors = [];
    if (!$user) {
      $errors["email"] = "Email address is not registered to the company";
    }

    if(!empty($errors)) {
      ValidationExeption::throw($errors, ["email" => $email]);
    }

    if($user) {
      header("location: /");
      exit();
    } else {
      $db->query("INSERT INTO Users(email, password) VALUE(:email, :password)", ["email" => $email, "password" => password_hash($password, PASSWORD_DEFAULT)]);
      
      Authenticator::login(["email" => $email]);

      header("location: /");
      exit();
    }

    //add in athentecate email

    // if (!$sighnedIn) {
    //   $form->error("email", "No matching account found for that email")->throw();
    // } 

    if ($_SESSION['user']['permission'] == 'manager' || $_SESSION['user']['permission'] == 'teamleader') {
      redirect('/TeamProjectManage/public/index.php/dashboard');
    } else {
      redirect('/TeamProjectManage/public/index.php/todo');
    }
    
  }
}