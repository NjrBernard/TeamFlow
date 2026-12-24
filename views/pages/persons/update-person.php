<h1>Modification d'une personne</h1>

<h2>Veuillez entrer l'ID, ou le nom et prénom de la personne à modifier</h2>

<div class="form">
<form method="get" action="/update-person">
    <input type="number" class="list-card" name="id" placeholder="ID de la personne" value="<?= htmlspecialchars($person['id'] ?? '') ?>"/>
    <?php if (!empty($errors['id'])): ?><small><?= $errors['id'] ?></small><?php endif; ?>
    <button class="submit-button" type="submit">Rechercher la personne</button>
</form>

<?php if (isset($person) && $person): ?>
    <hr>
    <h2>Modifier les informations de <?= htmlspecialchars($person['Prenom']) ?> <?= htmlspecialchars($person['Nom']) ?></h2>
    <form method="post" action="/update-person?id=<?= htmlspecialchars($person['id']) ?>">
        <input type="text" class="list-card" name="Prenom" placeholder="Prénom" value="<?= htmlspecialchars($person['Prenom'] ?? '') ?>"/>
        <?php if (!empty($errors['Prenom'])): ?><small><?= $errors['Prenom'] ?></small><?php endif; ?>
        
        <input type="text" class="list-card" name="Nom" placeholder="Nom" value="<?= htmlspecialchars($person['Nom'] ?? '') ?>"/>
        <?php if (!empty($errors['Nom'])): ?><small><?= $errors['Nom'] ?></small><?php endif; ?>

        <input type="email" class="list-card" name="Email" placeholder="Email" value="<?= htmlspecialchars($person['Email'] ?? '') ?>"/>
        <?php if (!empty($errors['Email'])): ?><small><?= $errors['Email'] ?></small><?php endif; ?>

        <input type="password" class="list-card" name="Password" placeholder="Nouveau mot de passe (laisser vide pour ne pas changer)"/>
        <?php if (!empty($errors['Password'])): ?><small><?= $errors['Password'] ?></small><?php endif; ?>

        <input type="text" class="list-card" name="Role" placeholder="Rôle" value="<?= htmlspecialchars($person['Role'] ?? '') ?>"/>
        <?php if (!empty($errors['Role'])): ?><small><?= $errors['Role'] ?></small><?php endif; ?>
        
        <input type="number" step="0.01" class="list-card" name="TJM" placeholder="TJM" value="<?= htmlspecialchars($person['TJM'] ?? '') ?>"/>
        <?php if (!empty($errors['TJM'])): ?><small><?= $errors['TJM'] ?></small><?php endif; ?>

        <button class="confirm-button" type="submit">Mettre à jour</button>
        <button class="cancel-button" type="submit">Annuler</button>
    </form>
    </div>
<?php elseif ((empty($person)) && isset($_GET['id'])): ?>

    <p class="erreur">Personne non trouvée.</p>
<?php endif; ?>