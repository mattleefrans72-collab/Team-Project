<?php
namespace App\Controllers;

use App\Core\App;

class ProjectsController {
  // View rendering
  public function index() {
    view('projectsAndTeamBoard/projects.php');  
  }

  // API: Return/fetch JSON list of projects
  public function apiIndex() {
    header('Content-Type: application/json'); // set JSON header
    $db = App::resolve("Core\Database"); // connect to database
    $rows = $db->query("SELECT * FROM projects ORDER BY created_at DESC")->fetchAll();
    echo json_encode($rows);
  }

  // API: Create a project
  public function apiStore() {
    header('Content-Type: application/json'); // set JSON header
    $db = App::resolve("Core\Database"); // connect to database
    $input = json_decode(file_get_contents('php://input'), true); 
    if (!$input) { echo json_encode(['error' => 'invalid input']); return; } // if no input, return error

    $projectName = $input['projectName'] ?? null; 
    $startDate = $input['startDate'] ?? null;
    $endDate = $input['endDate'] ?? null;

    if (!$projectName) { echo json_encode(['error' => 'projectName required']); return; }
    
    $db->query("INSERT INTO projects (project_name, start_date, end_date) VALUES (:name, :start, :end)", ['name'=>$projectName,'start'=>$startDate,'end'=>$endDate]);
    $id = $db->conn->lastInsertId();
    echo json_encode(['success'=>true, 'id'=>$id]);
  }

  // API: Update project
  public function apiUpdate() {
    header('Content-Type: application/json'); // set JSON header
    $db = App::resolve("Core\Database"); // connect to database
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) { echo json_encode(['error' => 'invalid input']); return; } // if no input, return error

    $id = $input['id'] ?? null;
    if (!$id) { echo json_encode(['error' => 'id required']); return; } // if no id, return error
    $sets = [];
    $params = ['id'=>$id];

    if (isset($input['projectName'])) { $sets[] = 'project_name = :name'; $params['name'] = $input['projectName']; }
    if (isset($input['startDate'])) { $sets[] = 'start_date = :start'; $params['start'] = $input['startDate']; }
    if (isset($input['endDate'])) { $sets[] = 'end_date = :end'; $params['end'] = $input['endDate']; }
    if (empty($sets)) { echo json_encode(['error'=>'nothing to update']); return; } // if nothing to update, return error

    $sql = 'UPDATE projects SET '.implode(', ', $sets).' WHERE id = :id';
    $db->query($sql, $params);
    echo json_encode(['success'=>true]);
  }

  // API: Delete project
  public function apiDestroy() {
    header('Content-Type: application/json'); // set JSON header
    $db = App::resolve("Core\Database"); // connect to database
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) { echo json_encode(['error' => 'invalid input']); return; } // if no input, return error

    $id = $input['id'] ?? null;

    if (!$id) { echo json_encode(['error' => 'id required']); return; } // if no id, return error

    $db->query("DELETE FROM projects WHERE id = :id", ['id'=>$id]);
    echo json_encode(['success'=>true]);
  }
}
?>