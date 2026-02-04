<?php
namespace App\Core\Permission;

class TeamLeader {
  public function handle($keys) {
    if (!in_array($_SESSION["user"]["permission"], $keys)) {
      if ($_SESSION["user"]["permission"] == 'manager') {
        header("location: /TeamProjectManage/public/index.php/dashboard");  // redirect if not teamleader 
      } else {
        header('location: /TeamProjectManage/public/index.php/todo');
      }
      exit();
    }
  }  
}