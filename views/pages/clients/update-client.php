<h1>Modification du Client</h1>

<h2>Veuillez entrer l'ID ou le nom du client à modifier</h2>

<div class="form">
<form method="get" action="/update-client">
    <input type="hidden" class="list-card" name="id" placeholder="ID du client" value="<?= htmlspecialchars($client['id'] ?? '') ?>"/>
    <?php if (!empty($errors['id'])): ?><small><?= $errors['id'] ?></small><?php endif; ?>
</form>


<?php if ($client): ?>
    <h2>Modifier les informations du client <?= htmlspecialchars($client['Nom']) ?></hr>
    <form method="post" action="/update-client?id=<?= htmlspecialchars($client['id']) ?>">
        <input type="text" class="list-card" name="Nom" placeholder="Nom" value="<?= htmlspecialchars($client['Nom'] ?? '') ?>"/>
        <?php if (!empty($errors['Nom'])): ?><small><?= $errors['Nom'] ?></small><?php endif; ?>
        
        <input type="text" class="list-card" name="SIREN" placeholder="SIREN" value="<?= htmlspecialchars($client['SIREN'] ?? '') ?>"/>
        <?php if (!empty($errors['SIREN'])): ?><small><?= $errors['SIREN'] ?></small><?php endif; ?>

        <button class="confirm-button" type="submit">Mettre à jour</button>
        <button class="cancel-button" type="submit">Annuler</button> 
        
    </form>
    </div>



<?php 
// Affiche un message si le client n'existe pas et qu'aucune recherche n'a été faite
elseif ((empty($client)) && isset($_GET['id'])): ?>

    <p class="erreur">Client non trouvé.</p>
<?php endif; ?>