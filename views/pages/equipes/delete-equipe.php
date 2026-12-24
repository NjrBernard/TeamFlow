<h1>Supprimer une Équipe</h1>

<?php if (isset($errors) && !empty($errors)): ?>
    <div class="error-messages">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if (isset($equipe) && $equipe): ?>
    <div class="warning-box">
        <p><strong>Attention !</strong> Cette action est irréversible.</p>
        <p>Êtes-vous sûr de vouloir supprimer l'équipe suivante ?</p>
        
        <div class="entity-details">
            <p><strong>Nom :</strong> <?= htmlspecialchars($equipe['Nom']) ?></p>
            <p><strong>Description :</strong> <?= htmlspecialchars($equipe['Description'] ?? 'Aucune description') ?></p>
        </div>

        <form method="POST" action="/delete-equipe?id=<?= $equipe['id'] ?>">
            <div class="form-actions">
                <a href="/list-equipes" class="btn-secondary">Annuler</a>
                <button type="submit" class="btn-danger">Confirmer la suppression</button>
            </div>
        </form>
    </div>
<?php elseif (isset($equipe) && !$equipe): ?>
    <p>Équipe introuvable.</p>
    <a href="/list-equipes" class="btn-secondary">Retour à la liste</a>
<?php else: ?>
    <form method="GET" action="/delete-equipe">
        <div class="form-group">
            <label for="id">ID de l'équipe à supprimer</label>
            <input type="number" id="id" name="id" required>
        </div>
        <button type="submit" class="btn-primary">Rechercher</button>
    </form>
<?php endif; ?>