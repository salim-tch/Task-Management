<?php
session_start();

require_once 'Controleur/UserController.php';
require_once 'Controleur/TaskController.php';

$userController = new UserController();
$taskController = new TaskController();

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($requestUri) {
    case '/manage_tasks/index.php':
    case '/manage_tasks/':
        require_once 'Vue/home.php';
        break;
    case '/manage_tasks/register':
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $userController->registerForm();
        } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userController->register();
        }
        break;

    case '/manage_tasks/login':
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $userController->loginForm();
        } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userController->login();
        }
        break;

    case '/manage_tasks/profile':
        $userController->checkLogin();
        $userController->profile();
        break;

    case '/manage_tasks/edit_profile':
        $userController->checkLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $userController->editProfileForm();
        } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userController->updateProfile();
        }
        break;
    case '/manage_tasks/tasks/create':
        $userController->checkLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $taskController->showCreateForm();
        } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $taskController->createTask();
        }
        break;

    case '/manage_tasks/tasks':
        $userController->checkLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $taskController->listTask();
        }
        break;

    
    case '/manage_tasks/logout':
        $userController->logout();
        break;

    default:
    if (preg_match('/\/manage_tasks\/tasks\/edit\/(\d+)/', $requestUri, $matches)) {
        $userController->checkLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $taskController->showEditForm($matches[1]);
        } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $taskController->updateTask($matches[1]);
        }
    } elseif (preg_match('/\/manage_tasks\/tasks\/delete\/(\d+)/', $requestUri, $matches)) {
        $userController->checkLogin();
        $taskController->deleteTask($matches[1]);
    } elseif (preg_match('/\/manage_tasks\/edit_profile\/(\d+)/', $requestUri, $matches)) {
        $userController->checkLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $userController->editProfileForm($matches[1]);
        } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userController->updateProfile($matches[1]);
        }
    } else {
        http_response_code(404);
        echo "<h1>Page non trouvée</h1>";
    }
    break;
}
?>
