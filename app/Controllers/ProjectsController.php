<?php
namespace App\Controllers;

class ProjectsController {
  public function index() {
    if ($_SESSION['user']['permission'] == 'manager') {
      view('projectsAndTeamBoard/projects.php');  
    } elseif ($_SESSION['user']['permission'] == 'teamleader') {
      view('projectsAndTeamBoard/projects.php');
    } elseif ($_SESSION['user']['permission'] == 'employee') {
      view('projectsAndTeamBoard/projects.php');
    } 
  }
}