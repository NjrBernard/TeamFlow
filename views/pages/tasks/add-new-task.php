<h1>Ajouter une nouvelle tâche</h1>

<div class="form">
    <form method="post" action="/new-task">


        <input type="text" class="list-card" name="Nom" placeholder="Nom de la tâche"
            value="<?= htmlspecialchars($old['Nom'] ?? '') ?>" required />
        <?php if (!empty($errors['Nom'])): ?>
            <small><?= $errors['Nom'] ?></small>
        <?php endif; ?>

        <input type="hidden" name="id_projet" value="<?= htmlspecialchars($idProjet) ?>">

        <select class="list-card" name="id_personnel" required>
            <option value="">-- Affecter un collaborateur --</option>
            <?php foreach ($collaborators as $collab): ?>
                <option value="<?= htmlspecialchars($collab['id']) ?>" <?= (isset($old['id_personnel']) && $old['id_personnel'] == $collab['id']) ? "selected" : "" ?>>
                    <?= htmlspecialchars($collab['Prenom'] . ' ' . strtoupper($collab['Nom'])) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (!empty($errors['id_personnel'])): ?><small>
                <?= $errors['id_personnel'] ?>
            </small>
        <?php endif; ?>

        <button class="submit-button" type="submit" name="add_activity" value="1">Créer et ajouter une activité</button>
        <button class="confirm-button" type="submit">Créer et terminer</button>
    </form>
</div>