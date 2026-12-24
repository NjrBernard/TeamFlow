<h1>Add New Person</h1>
<div class="card">
    

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <div class="form">
        <form action="/new-person" method="POST">

            <input type="text" id="Prenom" name="Prenom" class="list-card"
                value="<?= htmlspecialchars($old['Prenom'] ?? '') ?>" placeholder="Prénom" required>
            <?php if (!empty($errors['Prenom'])): ?>
                <small class="error-message"><?= htmlspecialchars($errors['Prenom']) ?></small>
            <?php endif; ?>

            <input type="text" id="Nom" name="Nom" class="list-card" value="<?= htmlspecialchars($old['Nom'] ?? '') ?>"
                placeholder="Nom" required>
            <?php if (!empty($errors['Nom'])): ?>
                <small class="error-message"><?= htmlspecialchars($errors['Nom']) ?></small>
            <?php endif; ?>

            <input type="email" id="Email" name="Email" class="list-card"
                value="<?= htmlspecialchars($old['Email'] ?? '') ?>" placeholder="Email" required>
            <?php if (!empty($errors['Email'])): ?>
                <small class="error-message"><?= htmlspecialchars($errors['Email']) ?></small>
            <?php endif; ?>

            <input type="password" id="Password" name="Password" placeholder="Password" required />
            <?php if (!empty($errors['Password'])): ?>
                <small class="error-message"><?= htmlspecialchars($errors['Password']) ?></small>
            <?php endif; ?>

           <select name="Role" id="Role" placeholder="Role">
                <option value="">-- Sélectionner un rôle --</option>
                <option value="Collaborateur" <?= (isset($old['Role']) && $old['Role'] === 'Collaborateur') ? 'selected' : '' ?>>Collaborateur</option>
                <option value="Recruteur-Placeur" <?= (isset($old['Role']) && $old['Role'] === 'Recruteur-Placeur') ? 'selected' : '' ?>>Recruteur-Placeur</option>
                <option value="Dirigeant" <?= (isset($old['Role']) && $old['Role'] === 'Dirigeant') ? 'selected' : '' ?>>Dirigeant</option>
            </select>
            <?php if (!empty($errors['Role'])): ?>

           </select>
                <small class="error-message"><?= htmlspecialchars($errors['Role']) ?></small>
            <?php endif; ?>

            <input type="number" id="TJM" name="TJM" class="list-card"
                value="<?= htmlspecialchars($old['TJM'] ?? '') ?>" placeholder="TJM" required>
            <?php if (!empty($errors['TJM'])): ?>
                <small class="error-message"><?= htmlspecialchars($errors['TJM']) ?></small>
            <?php endif; ?>

            <button class="submit-button" type="submit">Ajouter</button>

        </form>
    </div>