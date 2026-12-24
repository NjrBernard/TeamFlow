<h1>Suppression de la tâche</h1>

<h2>Veuillez entrer l'ID de la tâche à supprimer</h2>
<div class="form">
<form method="get" action="/delete-task">
    <input type="number" class="list-card" name="id" placeholder="ID de la tâche" value="<?= htmlspecialchars($_GET['id'] ?? '') ?>" required/>
    <button class="submit-button" type="submit">Rechercher la tâche</button>
</form>

<?php if (isset($task) && $task): ?>
    <hr>
    <p>Êtes-vous sûr de vouloir supprimer la tâche <strong><?= htmlspecialchars($task['Nom']) ?></strong> ?</p>
    <form method="post" action="/delete-task?id=<?= htmlspecialchars($task['id']) ?>">
        <button class="confirm-button" type="submit">Confirmer la suppression</button>
        <button class="cancel-button" type="button"><a href="/list-tasks">Annuler</a></button> 
    </form>
    </div>
<?php elseif (isset($task)): ?>
    <p style="color: red;">Tâche non trouvée.</p>
<?php endif; ?>