<?php include 'Vue/partials/header.php'; ?>
<h1>Créer une tâche</h1>
<form action="/manage_tasks/tasks/create" method="POST">
    <input type="hidden" name="csrf_token" value="<?= isset($csrf_token) ? $csrf_token : '' ?>">
    <div class="mb-3">
        <label for="title" class="form-label">Titre</label>
        <input type="text" class="form-control" id="title" name="title" required>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" required></textarea>
    </div>
    <div class="mb-3">
        <label for="priority" class="form-label">Priorité</label>
        <select class="form-select" id="priority" name="priority" required>
            <option value="low">Faible</option>
            <option value="medium">Moyenne</option>
            <option value="high">Haute</option>
        </select>
    </div>
    <div class="mb-3">
        <label for="status" class="form-label">Statut</label>
        <select class="form-select" id="status" name="status" required>
            <option value="pending">En attente</option>
            <option value="in_progress">En cours</option>
            <option value="completed">Terminée</option>
        </select>
    </div>
    <div class="mb-3">
        <label for="due_date" class="form-label">Date d'échéance</label>
        <input type="date" class="form-control" id="due_date" name="due_date" required>
    </div>
    <button type="submit" class="btn btn-success">Créer</button>
</form>
<?php include 'Vue/partials/footer.php'; ?>
