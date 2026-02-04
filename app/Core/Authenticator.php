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
    $db = App::resolve("Core\Database");
    $db->query("UPDATE Users SET last_login = NOW() WHERE id = :id", ["id" => $user["id"]]);    

    $_SESSION["user"] = [
    "id" => $user["id"],
    "email" => $user["email"],
    "permission" => $user["permission"]
    ];
    session_regenerate_id(true);
}
  public static function logout() {
    $db = App::resolve("Core\Database");
    $db->query("UPDATE Token SET token_hash = NULL, expires_at = NULL WHERE id = :id", ["id" => $_SESSION['user']['id']]);


    Session::destroy();
  }  
  
  public function setTokens($user) {
    $token = bin2hex(random_bytes(32));
    $hashedToken = hash('sha256', $token);

    $db = App::resolve("Core\Database");
    $db->query("INSERT INTO Tokens (user_id, token_hash, expires_at) VALUES (:user_id, :token, DATE_ADD(NOW(), INTERVAL 30 DAY)) ON DUPLICATE KEY UPDATE token_hash = VALUES(token_hash), expires_at = VALUES(expires_at)", ['user_id' => $user['id'], 'token' => $hashedToken]);

    setcookie('remember_me', $token, time() + (86400 * 30),"/", "", true, true);
  }
}



?>