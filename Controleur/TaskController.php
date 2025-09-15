<?php

require_once 'Model/db.php';
require_once 'Model/ModelTask.php';
require_once 'security.php';


class TaskController {
    private $taskModel;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->taskModel = new Task($this->db);
    }

    public function showCreateForm() {
    $csrf_token = generateCsrfToken();
    include 'Vue/taches/create.php';
    }

    public function createTask() {
        $this->checkLogin();
        

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!checkCsrfToken($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Erreur de sécurité : token CSRF invalide.');
                header("Location: /manage_tasks/tasks/create");
                exit();
            }
            $title = htmlspecialchars($_POST['title']);
            $description = htmlspecialchars($_POST['description']);
            $status = htmlspecialchars($_POST['status']);
            $priority = htmlspecialchars($_POST['priority']);
            $due_date = htmlspecialchars($_POST['due_date']);
            $user_id = $_SESSION['utilisateur']['id']; // Vérifie que la session contient bien l'utilisateur

            if ($this->taskModel->addTask($title, $description, $status, $priority, $due_date, $user_id)) {
                header("Location: /manage_tasks/tasks");
                exit();
            } else {
                echo "Une erreur s'est produite lors de l'ajout de la tâche";
            }
        }
    }

    public function checkLogin() {
        if (!isset($_SESSION["utilisateur"])) {
            header("Location: /manage_tasks/login");
            exit();
        }
    }

    public function showEditForm($taskId) { // Correction de l'appel
    $this->checkLogin();
    $csrf_token = generateCsrfToken();
    $task = $this->taskModel->getTaskById($taskId); // Correction : getTasksById → getTaskById
    include 'Vue/taches/edit.php';
    }

    public function updateTask($taskId) {
        $this->checkLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!checkCsrfToken($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Erreur de sécurité : token CSRF invalide.');
                header("Location: /manage_tasks/tasks/edit/$taskId");
                exit();
                
            }
            $title = htmlspecialchars($_POST['title']);
            $description = htmlspecialchars($_POST['description']);
            $status = htmlspecialchars($_POST['status']);
            $priority = htmlspecialchars($_POST['priority']);
            $due_date = htmlspecialchars($_POST['due_date']);

            if ($this->taskModel->updateTask($taskId, $title, $description, $status, $priority, $due_date)) {
                header("Location: /manage_tasks/tasks");
                exit();
            } else {
                echo "Erreur lors de la mise à jour de la tâche.";
            }
        }
    }

    public function listTask() {
        $this->checkLogin();
        $user_id = $_SESSION['utilisateur']['id'];
        $tasks = $this->taskModel->getTaskByUser($user_id);
        include 'Vue/taches/tasks.php';
    }
    public function deleteTask($taskId) {
        $this->checkLogin(); 
         // Vérifie si l'utilisateur est connecté
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!checkCsrfToken($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Token CSRF invalide.');
            header("Location: /manage_tasks/tasks");
            exit();
        }
        if ($this->taskModel->deleteTask($taskId)) {
            setFlash('success', 'Tâche supprimée avec succès.');
        } else {
           setFlash("error", "Erreur lors de la suppression.");
        }
    
        header('Location: /manage_tasks/tasks');  // Redirection après suppression
        exit();
        } else {
        setFlash("error", "Méthode non autorisée.");
        header('Location: /manage_tasks/tasks');
        exit();
    }
    }
}



?>
