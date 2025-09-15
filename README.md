#  Gestion des Tâches / Task Management App

Application web permettant à un utilisateur de s'authentifier de gérer ses tâches personnelles : création, modification, suppression et consultation.

A secure and responsive web application that allows authenticated users to manage their personal tasks: create, edit, delete, and view.




##  Objectif du projet / Project Purpose

Ce projet a été réalisé dans le cadre de mon portfolio technique pour démontrer mes compétences en développement web sécurisé, structuration MVC, et expérience utilisateur. Il vise à offrir une interface simple et sécurisée pour la gestion de tâches.

This project was developed as part of my technical portfolio to demonstrate my skills in secure web development, MVC architecture, and user experience design. It offers a simple and secure interface for task management.


## Technologies utilisées /  Technologies Used

- PHP (architecture MVC personnalisée)/(custom MVC architecture)
- MySQL
- Bootstrap 5
- HTML/CSS
- Sécurité CSRF via token / CSRF protection via token
- Sessions PHP

---

##  Instructions d’installation /## 🚀 Installation Instructions


1. **Cloner le projet** /  **Clone the repository**::
   ```bash
   git clone https://github.com/ton-utilisateur/manage_tasks.git

2. **Créer une base de données MySQL nommée manage_db** / **Create a MySQL database named manage_tasks**

3. ***Importer le fichier database.sql*** / ***Import the database.sql file (included in the repository)***



4. ***Configurer la connexion dans Model/db.php :*** / ***Configure database connection in Model/db.php:***

php
define('DB_HOST', 'localhost');
define('DB_NAME', 'manage_tasks');
define('DB_USER', 'root');
define('DB_PASS', '');

5. ***Lancer le serveur local :*** / ***Start the local server***

## bash:
php -S localhost:8000

6. ***Accéder à l'application /Access the application:*** 

Open http://localhost:8000/manage_tasks


## Captures d’écran / Screenshots 

### Page d’accueil / Home Page 
![Home](screenshots/home.png)

###  Formulaire de connexion / Login Form
![Login](screenshots/login.png)

###  Formulaire d’inscription / Register Form
![Register](screenshots/register.png)

###  Liste des tâches / Task List
![Tasks](screenshots/tasks.png)

###  Création d’une tâche / Create Task
![Create Task](screenshots/create_task.png)

###  Modification d’une tâche / Edit task
![Edit Task](screenshots/edit_task.png)

###  Profil utilisateur / User Profil
![Profile](screenshots/profile.png)

###  Modification du Profil Utilisateur / Edit profil
![Edit Profile](screenshots/edit_profile.png)



### Fonctionnalités / Features


***
***Authentification sécurisée / Secure authentication***

***Opérations CRUD complètes sur les tâches / Full task CRUD operations***

***Protection CSRF / CSRF protection***

***Design responsive avec Bootstrap / Responsive design with Bootstrap***

***Messages flash pour le retour utilisateur / Flash messages for user feedback***



### Améliorations futures / Future Improvements


***Filtrage des tâches par priorité ou statut / Task filtering by priority or status***

***Export CSV ou PDF / CSV or PDF export***

***API REST***

***Pagination***

### Auteur / Author


***Salim Tchontchoko Étudiant en Bachelor Informatique au Collège de Paris Supérieur Passionné par la cybersécurité cloud et le développement web sécurisé***

***Bachelor’s student in Computer Science at Collège de Paris Supérieur Passionate about cloud security and secure web development Project created as part of my technical portfolio***


