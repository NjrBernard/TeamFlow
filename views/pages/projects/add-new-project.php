<?php
$errors = $errors ?? [];
$success = $success ?? '';
?>

<?php if ($success): ?>
    <div class="success-message">✅ <?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<h1>Ajouter un nouveau projet</h1>

<div class="form">
    <h2>Informations du projet</h2>

    <form method="post" action="/new-project">
        <input type="hidden" name="step" value="project" />

        <input type="text" class="list-card" name="Nom" placeholder="Nom du projet"
            value="<?= htmlspecialchars($old['Nom'] ?? '') ?>" />
        <?php if (!empty($errors['Nom'])): ?>
            <small><?= $errors['Nom'] ?></small>
        <?php endif; ?>

        <?php if ($currentRole === 'Dirigeant'): ?>
            <select name="id_personnel" required>
                <option value="">-- Sélectionner un recruteur-placeur --</option>
                <?php foreach ($persons as $person): ?>
                    <option value="<?= htmlspecialchars($person['id']) ?>" 
                        <?= ($old['id_personnel'] ?? 0) == $person['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($person['Prenom'] . ' ' . $person['Nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['id_personnel'])): ?>
                <small><?= $errors['id_personnel'] ?></small>
            <?php endif; ?>
        <?php else: ?>
            <input type="hidden" name="id_personnel" value="<?= htmlspecialchars($currentUserId) ?>">
        <?php endif; ?>

        <input type="date" class="list-card" name="Date_debut" placeholder="Date de début"
            value="<?= htmlspecialchars($old['Date_debut'] ?? '') ?>" />
        <?php if (!empty($errors['Date_debut'])): ?>
            <small><?= $errors['Date_debut'] ?></small>
        <?php endif; ?>

        <input type="date" class="list-card" name="Date_fin" placeholder="Date de fin"
            value="<?= htmlspecialchars($old['Date_fin'] ?? '') ?>" />
        <?php if (!empty($errors['Date_fin'])): ?>
            <small><?= $errors['Date_fin'] ?></small>
        <?php endif; ?>

        <input type="number" class="list-card" name="Effort_estime" placeholder="Effort estimé (en jours homme)"
            value="<?= htmlspecialchars($old['Effort_estime'] ?? '') ?>" />
        <?php if (!empty($errors['Effort_estime'])): ?>
            <small><?= $errors['Effort_estime'] ?></small>
        <?php endif; ?>

        <input type="hidden" name="Statut" value="non débuté" />

        <select name="id_client" class="list-card" required>
            <option value="">-- Sélectionner un client --</option>
            <?php foreach ($clients as $client): ?>
                <option value="<?= htmlspecialchars($client['id']) ?>" 
                    <?= (isset($old['id_client']) && $old['id_client'] == $client['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($client['Nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (!empty($errors['id_client'])): ?>
            <small><?= $errors['id_client'] ?></small>
        <?php endif; ?>

        <button class="submit-button" type="submit">Créer le projet</button>
    </form>
</div>