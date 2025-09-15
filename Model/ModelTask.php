<?php
class Task {
    private $db;
    private $table = "tasks";

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAllTasks() {
        $query = "SELECT * FROM {$this->table}";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll();
    }

    public function getTaskByUser($user_id) {
        $query = "SELECT * FROM {$this->table} WHERE user_id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getTaskById($taskId) { // ✅ Ajout de cette méthode
        $query = "SELECT * FROM {$this->table} WHERE id = :task_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':task_id', $taskId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateTask($task_id, $title, $description, $status, $priority, $due_date) {
        $query = "UPDATE {$this->table} 
                  SET title = :title, description = :description, status = :status, priority = :priority, due_date = :due_date 
                  WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $task_id, PDO::PARAM_INT);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':priority', $priority);
        $stmt->bindParam(':due_date', $due_date);

        return $stmt->execute();
    }
    /*public function deleteTask($task_id) { // Utilisation de camelCase pour la méthode
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            "id" => $task_id
        ]);
    }*/

    public function deleteTask($task_id) { // ✅ Correction du nom (deletetask → deleteTask)
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute(["id" => $task_id]);
    }

    public function addTask($title, $description, $status, $priority, $due_date, $user_id) {
        $query = "INSERT INTO {$this->table} (title, description, status, priority, due_date, user_id) 
                  VALUES (:title, :description, :status, :priority, :due_date, :user_id)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':priority', $priority);
        $stmt->bindParam(':due_date', $due_date);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT); 

        return $stmt->execute();
    }

    
}
?>
