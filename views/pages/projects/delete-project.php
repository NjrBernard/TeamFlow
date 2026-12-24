<h1>Suppression du Projet</h1>

<h2>Veuillez entrer l'ID du projet à supprimer</h2>
<div class="form">
<form method="get" action="/delete-project">
    <input type="number" class="list-card" name="id" placeholder="ID du projet" value="<?= htmlspecialchars($_GET['id'] ?? '') ?>" required/>
    <button class="submit-button" type="submit">Rechercher le projet</button>
</form>

<?php if (isset($project) && $project): ?>
    <hr>
    <p>Êtes-vous sûr de vouloir supprimer le projet <strong><?= htmlspecialchars($project['Nom']) ?></strong> ?</p>
    <form method="post" action="/delete-project?id=<?= htmlspecialchars($project['id']) ?>">
        <button class="confirm-button btn-danger" type="submit">Confirmer la suppression</button>
        <button class="cancel-button" type="button"><a href="/list-projects">Annuler</a></button>
    </form>
    </div>
<?php elseif ((empty($project)) && isset($_GET['id'])): ?>
    <p class="erreur">Projet non trouvé.</p>
<?php endif; ?>