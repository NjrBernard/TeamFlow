<h1>Suppression d'une personne</h1>

<h2>Veuillez entrer l'ID de la personne à supprimer</h2>
<div class="form">
<form method="get" action="/delete-person">
    <input type="number" class="list-card" name="id" placeholder="ID de la personne" value="<?= htmlspecialchars($_GET['id'] ?? '') ?>" required/>
    <button class="submit-button" type="submit">Rechercher la personne</button>
</form>

<?php if (isset($person) && $person): ?>
    <hr>
    <p>Êtes-vous sûr de vouloir supprimer <strong><?= htmlspecialchars($person['Prenom']) ?> <?= htmlspecialchars($person['Nom']) ?></strong> (<?= htmlspecialchars($person['Role']) ?>) ?</p>
    <form method="post" action="/delete-person?id=<?= htmlspecialchars($person['id']) ?>">
        <button class="confirm-button" type="submit">Confirmer la suppression</button>
        <button class="cancel-button" type="button"><a href="/list-persons">Annuler</a></button> 
    </form>
    </div>
<?php elseif ((empty($person)) && isset($_GET['id'])): ?>
    <p class="erreur">Personne non trouvée.</p>
<?php endif; ?>