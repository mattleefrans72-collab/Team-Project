<?php

namespace App\Core;

class Authenticator {

  // attemp to login user
  public function attemp ($email, $password) {
    $db = App::resolve("Core\Database");

    $user = $db->query("SELECT * FROM Users WHERE email = :email", ["email" => $email])->fetch();


    if ($user) {
      if (password_verify($password, $user["password_hash"])) {
        Authenticator::login(["id" => $user["id"], "email" => $email, "permission" => $user["role"]]);
        return true;
      }  
    }
    return false; 
  }

  //login contain id, email and their roles
  public static function login($user) {
    $_SESSION["user"] = [
    "id" => $user["id"],
    "email" => $user["email"],
    "permission" => $user["permission"]
    ];
    session_regenerate_id(true);
}
  public static function logout() {
    Session::destroy();
  }
}

?>