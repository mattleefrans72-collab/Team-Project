<?php
namespace App\Controllers;

class TeamBoardController {
    public function index() {
        if (!isset($_GET['projectId'])) {
            die("No project selected.");
        }
        $projectId = $_GET['projectId'];
        // Pass $projectId to the view
        view('projectsAndTeamBoard/teamboard.php', ['projectId' => $projectId]);
    }

}
