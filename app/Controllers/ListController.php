<?php 
// list contriller updated @yelyzavta lytvyn
namespace App\Controllers;

use App\Core\PersonalTask;
use App\Core\App;


class ListController {
    public function index() {
        $userId = $_SESSION['user']['id'] ?? null;
             if (!$userId) {
                  redirect('/login');
                  return;
        }
        
      $db = App::resolve('App\Core\Database');
  
      $taskModel = new PersonalTask($db);
      $taskModel->autoArchive($userId);
      
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePost($taskModel, $userId);
            return;
        }
      
        $tasks = $taskModel->getActiveTasks($userId);
        $stats = $taskModel->getStats($userId);
      
      view('mylist/mylist_employee.view.php', [
            'tasks' => $tasks,
            'stats' => $stats
        ]);
    }
    
    private function handlePost($taskModel, $userId) {
        $action = $_POST['action'] ?? '';
        
        switch ($action) {
            case 'create':
                $taskId = $taskModel->create($userId, [
                    'title' => $_POST['title'],
                    'description' => $_POST['description'] ?? '',
                    'status' => $_POST['status'] ?? 'todo',
                    'priority' => $_POST['priority'] ?? 'medium',
                    'due_date' => $_POST['due_date'] ?? null
                ]);
                $this->jsonResponse(['success' => true, 'task_id' => $taskId]);
                break;
                
            case 'update':
                $taskModel->update($_POST['task_id'], $userId, [
                    'title' => $_POST['title'] ?? null,
                    'description' => $_POST['description'] ?? null,
                    'status' => $_POST['status'] ?? null,
                    'priority' => $_POST['priority'] ?? null,
                    'due_date' => $_POST['due_date'] ?? null
                ]);
                $this->jsonResponse(['success' => true]);
                break;
                
            case 'delete':
                $taskModel->delete($_POST['task_id'], $userId);
                $this->jsonResponse(['success' => true]);
                break;
                
            default:
                $this->jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
        }
    }
 
    private function jsonResponse($data, $code = 200) {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
