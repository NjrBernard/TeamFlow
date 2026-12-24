<h1>Ajouter une Nouvelle Équipe</h1>

<div class="card">

<?php if (isset($errors) && !empty($errors)): ?>
    <div class="error-messages">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="/new-equipe">
    <div class="form-group">
        <label for="Nom">Nom de l'équipe *</label><br>
        <input type="text" id="Nom" name="Nom" value="<?= htmlspecialchars($old['Nom'] ?? '') ?>" required>
    </div>

    <div class="form-group">
        <label for="Description">Description</label>
        <textarea id="Description" name="Description"><?= htmlspecialchars($old['Description'] ?? '') ?></textarea>
    </div>

    <div class="form-group">
        <label for="id_recruteur">Recruteur-Placeur *</label>
        <select id="id_recruteur" name="id_recruteur" class="input-field" required>
            <option value="">-- Sélectionner un recruteur-placeur --</option>
            <?php if (!empty($recruiters)): ?>
                <?php foreach ($recruiters as $recruiter): ?>
                    <option value="<?= htmlspecialchars($recruiter['id']) ?>"
                        <?= (isset($old['id_recruteur']) && $old['id_recruteur'] == $recruiter['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($recruiter['Prenom'] . ' ' . $recruiter['Nom']) ?>
                    </option>
                <?php endforeach; ?>
            <?php else: ?>
                <option value="" disabled>Aucun recruteur-placeur disponible</option>
            <?php endif; ?>
        </select>
        <small>Le recruteur-placeur sera automatiquement ajouté comme membre de l'équipe.</small>
    </div>

    <div>
        <label>Membres de l'équipe</label>
        <div>
            <?php if (empty($allPersonnel)): ?>
                <p>Aucun personnel disponible.</p>
            <?php else: ?>
                <?php foreach ($allPersonnel as $personnel): ?>
                    <table>
                            <tr>
                                <td class="number">
                            <input 
                                type="checkbox" 
                                name="membres[]" 
                                value="<?= $personnel['id'] ?>"
                                <?= (isset($old['membres']) && in_array($personnel['id'], $old['membres'])) ? 'checked' : '' ?>
                            ></td>
                            <td class="name"><?= htmlspecialchars($personnel['Prenom'] . ' ' . $personnel['Nom'] . ' - ' . $personnel['Role']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
                    </table>
        </div>
        <small>Cochez un ou plusieurs membres à ajouter à l'équipe</small>
    </div>

    <div class="form-actions">
        <a href="/list-equipes" class="btn-secondary">Retour</a>
        <button type="submit" class="btn-primary">Créer l'équipe</button>
    </div>
</form>
</div>