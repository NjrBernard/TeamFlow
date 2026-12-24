<h1>Suppression du Client</h1>

<h2>Veuillez entrer l'ID du client à supprimer</h2>
<div class="form">
<form method="get" action="/delete-client">
    <input type="number" class="list-card" name="id" placeholder="ID du client" value="<?= htmlspecialchars($_GET['id'] ?? '') ?>" required/>
    <button class="submit-button" type="submit">Rechercher le client</button>
</form>

<?php if (isset($client) && $client): ?>
    <hr>
    <p>Êtes-vous sûr de vouloir supprimer le client <strong><?= htmlspecialchars($client['Nom']) ?></strong> (SIREN: <?= htmlspecialchars($client['SIREN']) ?>) ?</p>
    <form method="post" action="/delete-client?id=<?= htmlspecialchars($client['id']) ?>">
        <button class="confirm-button" type="submit">Confirmer la suppression</button>
        <button class="cancel-button" type="button"><a href="/list-clients">Annuler</a></button> 
        
    </form>
    </div>
<?php elseif ((empty($client)) && isset($_GET['id'])): ?>
    <p class="erreur">Client non trouvé.</p>
<?php endif; ?>