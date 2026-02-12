<?php
namespace App\Controllers;

use App\Core\App;

class TeamBoardController {
    // View rendering
    public function index() {
        if (!isset($_GET['teamId'])) {
            die("No team selected.");
        }
        $teamId = $_GET['teamId'];
        view('projectsAndTeamBoard/teamboard.php', ['teamId' => $teamId]);
    }

    // API: Return/fetch JSON list of tasks
    public function tasksIndex() {
        header('Content-Type: application/json');
        $db = App::resolve("Core\Database");
        $teamId = $_GET['teamId'] ?? null;
        $projectId = $_GET['projectId'] ?? null;
        if ($teamId) {
            $rows = $db->query("SELECT * FROM tasks WHERE team_id = :tid ORDER BY created_at DESC", ['tid'=>$teamId])->fetchAll();
        } elseif ($projectId) {
            $rows = $db->query("SELECT * FROM tasks WHERE project_id = :pid ORDER BY created_at DESC", ['pid'=>$projectId])->fetchAll();
        } else {
            $rows = $db->query("SELECT * FROM tasks ORDER BY created_at DESC")->fetchAll();
        }
        echo json_encode($rows);
    }

    // API: Create a task
    public function tasksStore() {
        header('Content-Type: application/json');
        $db = App::resolve("Core\Database");
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) { echo json_encode(['error'=>'invalid input']); return; }
        $title = $input['title'] ?? null;
        if (!$title) { echo json_encode(['error'=>'title required']); return; }
        $projectId = $input['projectId'] ?? null;
        $teamId = $input['teamId'] ?? null;
        $description = $input['description'] ?? null;
        $due = $input['due_date'] ?? null;
        $assignee = $input['assignee_name'] ?? null;
        $risk = $input['risk'] ?? null;
        $status = $input['status'] ?? 'status-todo';
        $db->query("INSERT INTO tasks (project_id, team_id, title, description, due_date, assignee_name, risk, status, created_by) VALUES (:pid, :tid, :title, :desc, :due, :assignee, :risk, :status, :created_by)", ['pid'=>$projectId,'tid'=>$teamId,'title'=>$title,'desc'=>$description,'due'=>$due,'assignee'=>$assignee,'risk'=>$risk,'status'=>$status,'created_by'=>null]);
        $id = $db->conn->lastInsertId();
        echo json_encode(['success'=>true,'id'=>$id]);
    }

    // API: Update a task
    public function tasksUpdate() {
        header('Content-Type: application/json');
        $db = App::resolve("Core\Database");
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) { echo json_encode(['error'=>'invalid input']); return; }
        $id = $input['id'] ?? null;
        if (!$id) { echo json_encode(['error'=>'id required']); return; }
        $sets = [];
        $params = ['id'=>$id];
        if (isset($input['title'])) { $sets[] = 'title = :title'; $params['title'] = $input['title']; }
        if (isset($input['description'])) { $sets[] = 'description = :description'; $params['description'] = $input['description']; }
        if (isset($input['due_date'])) { $sets[] = 'due_date = :due'; $params['due'] = $input['due_date']; }
        if (isset($input['assignee_name'])) { $sets[] = 'assignee_name = :assignee'; $params['assignee'] = $input['assignee_name']; }
        if (isset($input['risk'])) { $sets[] = 'risk = :risk'; $params['risk'] = $input['risk']; }
        if (isset($input['status'])) { $sets[] = 'status = :status'; $params['status'] = $input['status']; }
        if (isset($input['projectId'])) { $sets[] = 'project_id = :pid'; $params['pid'] = $input['projectId']; }
        if (isset($input['teamId'])) { $sets[] = 'team_id = :tid'; $params['tid'] = $input['teamId']; }
        if (empty($sets)) { echo json_encode(['error'=>'nothing to update']); return; }
        $sql = 'UPDATE tasks SET '.implode(', ', $sets).' WHERE id = :id';
        $db->query($sql, $params);
        echo json_encode(['success'=>true]);
    }

    // API: Delete a task
    public function tasksDestroy() {
        header('Content-Type: application/json');
        $db = App::resolve("Core\Database");
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) { echo json_encode(['error'=>'invalid input']); return; }
        $id = $input['id'] ?? null;
        if (!$id) { echo json_encode(['error'=>'id required']); return; }
        $db->query("DELETE FROM tasks WHERE id = :id", ['id'=>$id]);
        echo json_encode(['success'=>true]);
    }
}
?>
