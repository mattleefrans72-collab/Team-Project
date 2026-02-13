<?php
/**
 * PersonalTask Model
 * @yelyzaveta lytvyn
 */

namespace App\Core;

use App\Core\Database;

class PersonalTask
{
    private $db;
    
       public function __construct(Database $database)
        {
          $this->db = $database;
        }
  /**
  * Get all active tasks (not archived)
  */
   

public function getActiveTasks($userId)
    {
        return $this->db->query("
            SELECT * FROM personal_tasks
            WHERE user_id = :user_id
              AND status != 'archived'
            ORDER BY 
                FIELD(status, 'todo', 'progress', 'done'),
                FIELD(priority, 'critical', 'high', 'medium', 'low'),
                due_date ASC
        ", ['user_id' => $userId])->fetchAll();
    }
    
    
/**
* Get archived tasks (for Past Tasks page)
*/
    
public function getArchivedTasks($userId, $limit = 50)
    {
        return $this->db->query("
            SELECT * FROM personal_tasks
            WHERE user_id = :user_id
              AND status = 'archived'
            ORDER BY archived_at DESC
            LIMIT :limit
        ", [
            'user_id' => $userId,
            'limit' => $limit
        ])->fetchAll();
    }
    
    
/**
* Create new task
*/
   
public function create($userId, $data)
    {
       $this->db->query("
            INSERT INTO personal_tasks 
            (user_id, title, description, status, priority, due_date)
            VALUES (:user_id, :title, :description, :status, :priority, :due_date)
        ", [
            'user_id' => $userId,
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'status' => $data['status'] ?? 'todo',
            'priority' => $data['priority'] ?? 'medium',
            'due_date' => $data['due_date'] ?? null
        ]);
        
        return $this->db->conn->lastInsertId();
    }
  
    
public function update($taskId, $userId, $data)
    {
        $fields = [];
        $params = ['task_id' => $taskId, 'user_id' => $userId];
        
        if (isset($data['title'])) {
            $fields[] = "title = :title";
            $params['title'] = $data['title'];
        }
        
        if (isset($data['description'])) {
            $fields[] = "description = :description";
            $params['description'] = $data['description'];
        }
        
        if (isset($data['status'])) {
            $fields[] = "status = :status";
            $params['status'] = $data['status'];
            
            // Set completed_at when marking as done
            if ($data['status'] === 'done') {
                $fields[] = "completed_at = NOW()";
            }
        }
        
        if (isset($data['priority'])) {
            $fields[] = "priority = :priority";
            $params['priority'] = $data['priority'];
        }
        
        if (isset($data['due_date'])) {
            $fields[] = "due_date = :due_date";
            $params['due_date'] = $data['due_date'];
        }
        
        if (empty($fields)) return false;
        
        $this->db->query("
            UPDATE personal_tasks 
            SET " . implode(', ', $fields) . "
            WHERE id = :task_id AND user_id = :user_id
        ", $params);
        
        return true;
    }
    
    
   
public function delete($taskId, $userId)
    {
        $this->db->query("
            DELETE FROM personal_tasks
            WHERE id = :task_id AND user_id = :user_id
        ", [
            'task_id' => $taskId,
            'user_id' => $userId
        ]);
        
        return true;
    }
    
    
    
public function autoArchive($userId = null)
    {
        $userFilter = $userId ? "AND user_id = :user_id" : "";
        $params = $userId ? ['user_id' => $userId] : [];
        
        $this->db->query("
            UPDATE personal_tasks
            SET status = 'archived', archived_at = NOW()
            WHERE status = 'done'
              AND completed_at IS NOT NULL
              AND completed_at < DATE_SUB(NOW(), INTERVAL 24 HOUR)
              $userFilter
        ", $params);
        
        return true;
    }
    
    /**
     * Get task counts by status (for stats)
     */
    public function getStats($userId)
    {
        $counts = $this->db->query("
            SELECT status, COUNT(*) as count
            FROM personal_tasks
            WHERE user_id = :user_id AND status != 'archived'
            GROUP BY status
        ", ['user_id' => $userId])->fetchAll();
        
        $stats = ['todo' => 0, 'progress' => 0, 'done' => 0];
        foreach ($counts as $row) {
            $stats[$row['status']] = $row['count'];
        }
        
        // Completed in last 7 days
        $stats['completed_week'] = $this->db->query("
            SELECT COUNT(*) as count
            FROM personal_tasks
            WHERE user_id = :user_id
              AND completed_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        ", ['user_id' => $userId])->fetch()['count'] ?? 0;
        
        return $stats;
    }
}
