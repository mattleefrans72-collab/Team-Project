<?php

namespace App\Core;

class Session {
  public static function has($key) {
    return (bool) Session::get($key);
  }
  public static function put($key, $value) {
    $_SESSION[$key] = $value;
  }

  //temp session("_flash")
  public static function get($key, $default = null) {

    if (isset($_SESSION["_flash"][$key])) {
      return $_SESSION["_flash"][$key];
    }
    return $_SESSION[$key] ?? $default;
  }
  public static function flash($key, $value) {
  $_SESSION["_flash"][$key] = $value;
  }

  //use to clear flash once new page is loaded
  public static function unflash() {
    unset($_SESSION["_flash"]);
  }
  public static function flush() {
    $_SESSION = [];
  }
  public static function destroy() {
    Session::flush();
    session_destroy();

    $params = session_get_cookie_params(); //destroy cookie link
    setcookie("PHPSESSID", '', time() - 3600, $params["path"], $params["domain"]);
    setcookie('remember_me', '', time() - 3600, '/');
  }
}

?>