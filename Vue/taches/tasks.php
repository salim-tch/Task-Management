<?php include 'Vue/partials/header.php'; ?>
<?php require_once 'security.php'; ?>
<?php displayFlash(); ?>

<h1>Mes tâches</h1>

<?php if (isset($tasks) && count($tasks) > 0): ?>
    <a href="/manage_tasks/tasks/create" class= "btn btn-success"> Ajouter</a>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Titre</th>
                <th>Description</th>
                <th>Priorité</th>
                <th>Statut</th>
                <th>Date d'échéance</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tasks as $index => $task): ?>
                <tr>
                    <td><?= $index + 1; ?></td>
                    <td><?= htmlspecialchars($task['title']); ?></td>
                    <td><?= htmlspecialchars($task['description']); ?></td>
                    <td>
                        <?php 
                            if ($task['priority'] === 'low') echo '<span class="badge bg-success">Faible</span>';
                            elseif ($task['priority'] === 'medium') echo '<span class="badge bg-warning">Moyenne</span>';
                            else echo '<span class="badge bg-danger">Haute</span>';
                        ?>
                    </td>
                    <td>
                        <?php 
                            if ($task['status'] === 'pending') echo '<span class="badge bg-secondary">En attente</span>';
                            elseif ($task['status'] === 'in_progress') echo '<span class="badge bg-info">En cours</span>';
                            else echo '<span class="badge bg-success">Terminée</span>';
                        ?>
                    </td>
                    <td><?= htmlspecialchars($task['due_date']); ?></td>
                    <td>
                        <a href="/manage_tasks/tasks/edit/<?= $task['id']; ?>" class="btn btn-primary btn-sm">Modifier</a>
                        <a href="/manage_tasks/tasks/delete/<?= $task['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?');">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Vous n'avez pas encore de tâches. <a href="/manage_tasks/tasks/create" class="btn btn-success">Créer une nouvelle tâche</a></p>
<?php endif; ?>

<?php include 'Vue/partials/footer.php'; ?>
