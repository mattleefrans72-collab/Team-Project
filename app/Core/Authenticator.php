<?php

namespace App\Core;

class Authenticator {

  // attemp to login user
  public function attemp ($email, $password, $rememberMe) {
    $db = App::resolve("Core\Database");

    $user = $db->query("SELECT * FROM Users WHERE email = :email", ["email" => $email])->fetch();


    if ($user) {
      if ($rememberMe) {
          Authenticator::setTokens($user);
      }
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

    if ($_SESSION['user']['permission'] == 'manager' || $_SESSION['user']['permission'] == 'teamleader') {
      redirect('/TeamProjectManage/public/index.php/dashboard');
    } else {
      redirect('/TeamProjectManage/public/index.php/todo');
    }
  }

  public static function logout() {
    $db = App::resolve("Core\Database");
    $db->query("DELETE FROM Tokens WHERE user_id = :user_id", ['user_id' => $_SESSION['user']['id']]);
    Session::destroy();
  }  
  
  // set remember me token in database and cookie
  public static function setTokens($user) {
    $token = bin2hex(random_bytes(32));
    $hashedToken = hash('sha256', $token);

    $db = App::resolve("Core\Database");
    $db->query("INSERT INTO Tokens (user_id, token_hash, expires_at) VALUES (:user_id, :token, DATE_ADD(NOW(), INTERVAL 30 DAY)) ON DUPLICATE KEY UPDATE token_hash = VALUES(token_hash), expires_at = VALUES(expires_at)", ['user_id' => $user['id'], 'token' => $hashedToken]);

    setcookie('remember_me', $token, time() + (86400 * 30),"/", "", true, true);
  }

  // validate token from cookie and log in user if valid
  public static function validateToken($token) {
    $hashedToken = hash('sha256', $token);

    $db = App::resolve("Core\Database");
    $record = $db->query("SELECT * FROM Tokens WHERE token_hash = :token AND expires_at > NOW()", ['token' => $hashedToken])->fetch();

    if ($record) {
      $user = $db->query("SELECT * FROM Users WHERE id = :id", ['id' => $record['user_id']])->fetch();

      if ($user) {
        Authenticator::login(["id" => $user["id"], "email" => $user["email"], "permission" => $user["role"]]);
        return true;
      }
    }
    return false;
  }
}



?>