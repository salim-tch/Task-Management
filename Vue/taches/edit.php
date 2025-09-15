<?php include 'Vue/partials/header.php'; ?>

<h1>Modifier la tâche</h1>
<form action="/manage_tasks/tasks/edit/<?= $task['id']; ?>" method="POST">
    <input type="hidden" name="csrf_token" value="<?= isset($csrf_token) ? $csrf_token : '' ?>">
    <div class="mb-3">
        <label for="title" class="form-label">Titre</label>
        <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($task['title']); ?>" required>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" required><?= htmlspecialchars($task['description']); ?></textarea>
    </div>
    <div class="mb-3">
        <label for="priority" class="form-label">Priorité</label>
        <select class="form-select" id="priority" name="priority" required>
            <option value="low" <?= $task['priority'] === 'low' ? 'selected' : ''; ?>>Faible</option>
            <option value="medium" <?= $task['priority'] === 'medium' ? 'selected' : ''; ?>>Moyenne</option>
            <option value="high" <?= $task['priority'] === 'high' ? 'selected' : ''; ?>>Haute</option>
        </select>
    </div>
    <div class="mb-3">
        <label for="status" class="form-label">Statut</label>
        <select class="form-select" id="status" name="status" required>
            <option value="pending" <?= $task['status'] === 'pending' ? 'selected' : ''; ?>>En attente</option>
            <option value="in_progress" <?= $task['status'] === 'in_progress' ? 'selected' : ''; ?>>En cours</option>
            <option value="completed" <?= $task['status'] === 'completed' ? 'selected' : ''; ?>>Terminée</option>
        </select>
    </div>
    <div class="mb-3">
        <label for="due_date" class="form-label">Date d'échéance</label>
        <input type="date" class="form-control" id="due_date" name="due_date" value="<?= htmlspecialchars($task['due_date']); ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="/manage_tasks/tasks" class="btn btn-secondary">Annuler</a>
</form>

<?php include 'Vue/partials/footer.php'; ?>
