
    
<?php
require_once 'Model/db.php';
require_once 'Model/ModelUtilisateur.php';
require_once 'security.php';
$csrf_token = generateCsrfToken();

class UserController
{
    private $db;
    public $user;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new utilisateur($this->db);
    }

    public function userList()
    {
        $utilisateur = $this->user->getAllUsers();
        require ' Vue/utilisateurs/liste.php';
    }

    public function userDetail($id)
    {
        $utilisateur = $this->user->getUserById($id);
        require ' Vue/utilisateurs/details.php';
    }

    public function registerForm()
    {
    $csrf_token = generateCsrfToken();
    require 'Vue/utilisateurs/register.php';
    }

    public function register()
    {
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            if (!checkCsrfToken($_POST['csrf_token'] ?? '')) {
                die('Erreur de sécurité : token CSRF invalide.');
            }
            $nom = $_POST['nom'];
            $email = $_POST['email'];
            $motDePasse = password_hash($_POST['mot_de_passe'], PASSWORD_BCRYPT);
            $this->user->createUser($nom, $email, $motDePasse);

            header("Location: /manage_tasks/login");
        }
    }

    public function loginForm()
    {
        $csrf_token = generateCsrfToken();
        require "Vue/utilisateurs/login.php";
    }
    public function editProfileForm($id = null)
    {
        $this->checkLogin();
        $csrf_token = generateCsrfToken();
        if ($id === null) {
            $user = $_SESSION['utilisateur'];
        } else {
            $user = $this->user->getUserById($id);
        }
        include 'Vue/utilisateurs/edit_profile.php';
    }

    public function updateProfile($id = null)
    {
        $this->checkLogin();
        if (!checkCsrfToken($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Erreur de sécurité : token CSRF invalide.');
            header("Location: /manage_tasks/edit_profile");
            exit();
        }
        try {
            if ($id === null) {
                $id = $_SESSION["utilisateur"]["id"];
            }
            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_BCRYPT) : null;

            $result = $this->user->updateUser($id, $username, $email, $password);

            if ($result) {
                // Mettre à jour les informations de session si c'est l'utilisateur connecté
                if ($id == $_SESSION["utilisateur"]["id"]) {
                    $_SESSION["utilisateur"] = $this->user->getUserById($id);
                }
                setFlash('success', 'Profil mis à jour avec succès.');
                header("Location: /manage_tasks/profile");
                exit();
            } else {
                throw new Exception("Erreur lors de la mise à jour du profil.");
            }
        } catch (Exception $e) {
            setFlash('error', 'Erreur : ' . $e->getMessage());
            header("Location: /manage_tasks/edit_profile");
            exit();
        }
    }
    public function login()
    {

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            if (!checkCsrfToken($_POST['csrf_token'] ?? '')) {
                die('Erreur de sécurité : token CSRF invalide.');
            }
            $email = $_POST['email'];
            $motDePasse = $_POST['mot_de_passe'];
            $user = $this->user->getUserByEmail($email);

            if($user && password_verify($motDePasse, $user['password'])){
                session_start();
                $_SESSION['utilisateur'] = $user;
                header("Location: /manage_tasks/profile");
            }else{
                $erreur = "Email ou mot de passe incorrect";
                $csrf_token = generateCsrfToken();
                require  "Vue/utilisateurs/login.php";
            }
        }
    }

    public function profile()
    {
        $this->checkLogin();
        $utilisateur = $_SESSION["utilisateur"];
        require "Vue/utilisateurs/profile.php";
    }

    public function checkLogin()
    {
        
        if (!isset($_SESSION["utilisateur"])) {
            header("Location: /manage_tasks/login");
            exit();
        }
    }
    public function logout()
    {
        
        session_unset();
        session_destroy();
        header("Location: /manage_tasks/login");
        exit();
    }
}

?>