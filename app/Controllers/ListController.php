<?php
//@yelyzaveta
namespace App\Controllers;

use App\Core\App;

class ListController {
    public function index() {
        view('mylist/mylist_employee.view.php');
    }

    public function apiIndex() {
        header('Content-Type: application/json');
        
        try {
            $userId = $_SESSION['user']['id'] ?? null;
            
            if (!$userId) {
                http_response_code(401);
                echo json_encode(['error' => 'Not authenticated']);
                return;
            }

            $db = App::resolve("Core\Database");
            
            $tasks = $db->query(
                "SELECT id, title, description, priority, status, due_date, created_at 
                 FROM personal_tasks 
                 WHERE user_id = :uid 
                 ORDER BY created_at DESC",
                ['uid' => $userId]
            )->fetchAll();

            echo json_encode($tasks);
            
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to fetch tasks']);
        }
    }

    public function apiStore() {
        header('Content-Type: application/json');
        
        try {
            $userId = $_SESSION['user']['id'] ?? null;
            
            if (!$userId) {
                http_response_code(401);
                echo json_encode(['error' => 'Not authenticated']);
                return;
            }

            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['title'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Title required']);
                return;
            }

            $db = App::resolve("Core\Database");
            
            $db->query(
                "INSERT INTO personal_tasks (user_id, title, description, priority, due_date, status, created_at) 
                 VALUES (:uid, :title, :desc, :priority, :due, :status, NOW())",
                [
                    'uid' => $userId,
                    'title' => $input['title'],
                    'desc' => $input['description'] ?? '',
                    'priority' => $input['priority'] ?? 'medium',
                    'due' => !empty($input['dueDate']) ? $input['dueDate'] : null,
                    'status' => $input['status'] ?? 'todo'
                ]
            );

            echo json_encode(['success' => true, 'id' => $db->conn->lastInsertId()]);
            
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create task']);
        }
    }

    public function apiUpdate() {
        header('Content-Type: application/json');
        
        try {
            $userId = $_SESSION['user']['id'] ?? null;
            
            if (!$userId) {
                http_response_code(401);
                echo json_encode(['error' => 'Not authenticated']);
                return;
            }

            $input = json_decode(file_get_contents('php://input'), true);
            $id = $input['id'] ?? null;
            
            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'ID required']);
                return;
            }

            $db = App::resolve("Core\Database");
            
            $fields = [];
            $params = ['id' => $id, 'uid' => $userId];

            if (isset($input['title'])) {
                $fields[] = "title = :title";
                $params['title'] = $input['title'];
            }
            if (isset($input['description'])) {
                $fields[] = "description = :desc";
                $params['desc'] = $input['description'];
            }
            if (isset($input['priority'])) {
                $fields[] = "priority = :priority";
                $params['priority'] = $input['priority'];
            }
            if (isset($input['dueDate'])) {
                $fields[] = "due_date = :due";
                $params['due'] = !empty($input['dueDate']) ? $input['dueDate'] : null;
            }
            if (isset($input['status'])) {
                $fields[] = "status = :status";
                $params['status'] = $input['status'];
            }

            if (empty($fields)) {
                http_response_code(400);
                echo json_encode(['error' => 'No fields to update']);
                return;
            }

            $sql = "UPDATE personal_tasks SET " . implode(', ', $fields) . " WHERE id = :id AND user_id = :uid";
            $db->query($sql, $params);

            echo json_encode(['success' => true]);
            
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update task']);
        }
    }

    public function apiDestroy() {
        header('Content-Type: application/json');
        
        try {
            $userId = $_SESSION['user']['id'] ?? null;
            
            if (!$userId) {
                http_response_code(401);
                echo json_encode(['error' => 'Not authenticated']);
                return;
            }

            $input = json_decode(file_get_contents('php://input'), true);
            $id = $input['id'] ?? null;
            
            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'ID required']);
                return;
            }

            $db = App::resolve("Core\Database");
            
            $db->query(
                "DELETE FROM personal_tasks WHERE id = :id AND user_id = :uid",
                ['id' => $id, 'uid' => $userId]
            );

            echo json_encode(['success' => true]);
            
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to delete task']);
        }
    }
}
