<?php
namespace App\Controllers;

use App\Core\App;

class ProjectTeamsController {
    // Render teams page
    public function index() {
        if (!isset($_GET['projectId'])) {
            die("No project selected.");
        }
        $projectId = $_GET['projectId'];
        $projectName = $_GET['projectName'];
        view('projectsAndTeamBoard/project_teams.php', ['projectId' => $projectId, 'projectName' => $projectName]);
    }

    // API: Return/fetch JSON list of teams for a project
    public function apiIndex() {
        header('Content-Type: application/json');
        $db = App::resolve("Core\Database");
        $projectId = $_GET['projectId'] ?? null;
        if (!$projectId) {
            echo json_encode(['error' => 'projectId required']);
            return;
        }
        // Fetch teams for the project
        $teams = $db->query("SELECT id, project_id AS projectId, team_name AS teamName, team_leader_id AS teamLeaderId, created_at FROM teams WHERE project_id = :pid ORDER BY created_at DESC", ['pid' => $projectId])->fetchAll();
        // For each team, fetch members and leader(s)
        foreach ($teams as &$team) {
            $teamId = $team['id'];
            // Get members
            $members = $db->query("SELECT u.id, u.username AS name, tm.joined_at, tm.left_at FROM team_members tm JOIN Users u ON tm.user_id = u.id WHERE tm.team_id = :tid AND tm.left_at IS NULL", ['tid' => $teamId])->fetchAll();
            $team['members'] = $members;
            // Get task count for the team
            $team['taskCount'] = (int) $db->query("SELECT COUNT(*) FROM tasks WHERE team_id = :tid", ['tid' => $teamId])->fetchColumn();
            // Get leader from teams.team_leader_id
            $leader = null;
            if (!empty($team['teamLeaderId'])) {
                $leader = $db->query("SELECT id, username AS name FROM Users WHERE id = :uid", ['uid' => $team['teamLeaderId']])->fetch();
            }
            $team['teamLeaders'] = $leader ? [$leader] : [];
        }
        echo json_encode($teams);
    }

    // API: Create a team and assign members/leaders in team_members
    public function apiStore() {
        header('Content-Type: application/json');
        $db = App::resolve("Core\Database");
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) { echo json_encode(['error' => 'invalid input']); return; }
        $projectId = $input['projectId'] ?? null;
        $teamName = $input['teamName'] ?? null;
        $members = $input['members'] ?? [];
        $leaders = $input['leaders'] ?? [];
        $leaderId = !empty($leaders) ? $leaders[0] : null;
        if (!$projectId || !$teamName) { echo json_encode(['error' => 'projectId and teamName required']); return; }
        if (!empty($leaderId)) {
            $existingTeamId = $db->query("SELECT id FROM teams WHERE team_leader_id = :leader_id LIMIT 1", ['leader_id' => $leaderId])->fetchColumn();
            if (!empty($existingTeamId)) {
                echo json_encode(['error' => 'leader already assigned to another team']);
                return;
            }
        }
        $db->query("INSERT INTO teams (project_id, team_name, team_leader_id) VALUES (:pid, :tname, :leader_id)", ['pid' => $projectId, 'tname' => $teamName, 'leader_id' => $leaderId]);
        $teamId = $db->conn->lastInsertId();
        if ($leaderId) {
            $db->query("UPDATE Users SET role = 'teamleader' WHERE id = :id AND role <> 'manager'", ['id' => $leaderId]);
        }
        // Add members
        $memberIds = $members;
        if ($leaderId && !in_array($leaderId, $memberIds)) {
            $memberIds[] = $leaderId;
        }
        foreach ($memberIds as $userId) {
            $db->query("INSERT INTO team_members (team_id, user_id, joined_at) VALUES (:tid, :uid, NOW())", ['tid' => $teamId, 'uid' => $userId]);
        }
        echo json_encode(['success' => true, 'id' => $teamId]);
    }

    // API: Update team name, members, and leaders
    public function apiUpdate() {
        header('Content-Type: application/json');
        $db = App::resolve("Core\Database");
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) { echo json_encode(['error' => 'invalid input']); return; }
        $id = $input['id'] ?? null;
        if (!$id) { echo json_encode(['error' => 'id required']); return; }
        $teamName = $input['teamName'] ?? null;
        $members = $input['members'] ?? [];
        $leadersProvided = array_key_exists('leaders', $input);
        $leaders = $input['leaders'] ?? [];
        $leaderId = $leadersProvided && !empty($leaders) ? $leaders[0] : null;
        $currentLeaderId = $db->query('SELECT team_leader_id FROM teams WHERE id = :id', ['id' => $id])->fetchColumn();
        if ($leadersProvided && !empty($leaderId)) {
            $existingTeamId = $db->query("SELECT id FROM teams WHERE team_leader_id = :leader_id AND id <> :id LIMIT 1", ['leader_id' => $leaderId, 'id' => $id])->fetchColumn();
            if (!empty($existingTeamId)) {
                echo json_encode(['error' => 'leader already assigned to another team']);
                return;
            }
        }
        // Update team name if provided
        if ($teamName !== null) {
            $db->query('UPDATE teams SET team_name = :tname WHERE id = :id', ['tname' => $teamName, 'id' => $id]);
        }
        if ($leadersProvided) {
            $db->query('UPDATE teams SET team_leader_id = :leader_id WHERE id = :id', ['leader_id' => $leaderId, 'id' => $id]);
            if (!empty($currentLeaderId) && (string)$currentLeaderId !== (string)$leaderId) {
                $db->query("UPDATE Users SET role = 'employee' WHERE id = :id AND role <> 'manager'", ['id' => $currentLeaderId]);
            }
            if (!empty($leaderId) && (string)$currentLeaderId !== (string)$leaderId) {
                $db->query("UPDATE Users SET role = 'teamleader' WHERE id = :id AND role <> 'manager'", ['id' => $leaderId]);
            }
        }
        // Remove all current members (soft delete: set left_at)
        $db->query('UPDATE team_members SET left_at = NOW() WHERE team_id = :tid AND left_at IS NULL', ['tid' => $id]);
        // Add new members
        $memberIds = $members;
        if ($leaderId && !in_array($leaderId, $memberIds)) {
            $memberIds[] = $leaderId;
        }
        foreach ($memberIds as $userId) {
            $db->query("INSERT INTO team_members (team_id, user_id, joined_at) VALUES (:tid, :uid, NOW())", ['tid' => $id, 'uid' => $userId]);
        }
        echo json_encode(['success' => true]);
    }

    // API: Delete team 
    public function apiDestroy() {
        header('Content-Type: application/json');
        $db = App::resolve("Core\Database");
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) { echo json_encode(['error' => 'invalid input']); return; }
        $id = $input['id'] ?? null;
        if (!$id) { echo json_encode(['error' => 'id required']); return; }
        $leaderId = $db->query('SELECT team_leader_id FROM teams WHERE id = :id', ['id' => $id])->fetchColumn();
        if (!empty($leaderId)) {
            $db->query("UPDATE Users SET role = 'employee' WHERE id = :id AND role <> 'manager'", ['id' => $leaderId]);
        }
        $db->query("DELETE FROM teams WHERE id = :id", ['id' => $id]);
        echo json_encode(['success' => true]);
    }

    // API: Add a single member to a team
    public function apiAddMember()
    {
        header('Content-Type: application/json');
        $db = App::resolve("Core\Database");
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            echo json_encode(['error' => 'invalid input']);
            return;
        }
        $teamId = $input['teamId'] ?? null;
        $userId = $input['userId'] ?? null;
        if (!$teamId || !$userId) {
            echo json_encode(['error' => 'teamId and userId required']);
            return;
        }
        // Check if already a member
        $exists = $db->query("SELECT id FROM team_members WHERE team_id = :tid AND user_id = :uid AND left_at IS NULL", ['tid' => $teamId, 'uid' => $userId])->fetch();
        if ($exists) {
            echo json_encode(['error' => 'user already a member']);
            return;
        }
        $db->query("INSERT INTO team_members (team_id, user_id, joined_at) VALUES (:tid, :uid, NOW())", ['tid' => $teamId, 'uid' => $userId]);
        echo json_encode(['success' => true]);
    }

    // API: Remove a single member from a team (soft delete)
    public function apiRemoveMember()
    {
        header('Content-Type: application/json');
        $db = App::resolve("Core\Database");
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            echo json_encode(['error' => 'invalid input']);
            return;
        }
        $teamId = $input['teamId'] ?? null;
        $userId = $input['userId'] ?? null;
        if (!$teamId || !$userId) {
            echo json_encode(['error' => 'teamId and userId required']);
            return;
        }
        $db->query("UPDATE team_members SET left_at = NOW() WHERE team_id = :tid AND user_id = :uid AND left_at IS NULL", ['tid' => $teamId, 'uid' => $userId]);
        echo json_encode(['success' => true]);
    }
}
?>