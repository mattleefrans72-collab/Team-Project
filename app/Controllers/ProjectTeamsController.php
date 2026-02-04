<?php
namespace App\Controllers;

class ProjectTeamsController {
    public function index() {
        if (!isset($_GET['projectId'])) {
            die("No project selected.");
        }
        $projectId = $_GET['projectId'];
        $projectName = $_GET['projectName'];


        // Pass $projectId and $projectName to the view
        view('projectsAndTeamBoard/project_teams.php', ['projectId' => $projectId, 'projectName' => $projectName]);
    }

}
?>