<?php
$errors = $errors ?? [];
$success = $_SESSION['flash']['success'] ?? '';
unset($_SESSION['flash']['success']);
?>

<?php if ($success): ?>
    <div class="success-message">✅ <?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<!-- ==================== BOUTONS D'ACTION ==================== -->
<div class="action-buttons">
    <button class="confirm-button" id="btnModifierProjet">Modifier le projet</button>
    <button class="confirm-button" id="btnAjouterTache">Ajouter une tâche</button>
</div>

<!-- ==================== CARTE D'INFORMATION DU PROJET ==================== -->
<div class="card">
    <h1>#<?= htmlspecialchars($project['id']) ?> <?= htmlspecialchars($project['Nom']) ?></h1>
    <p><strong>Client:</strong> <?= htmlspecialchars($client['Nom'] ?? 'Non défini') ?></p>
    <p><strong>Recruteur-Placeur:</strong> <?= htmlspecialchars(($recruiter['Prenom'] ?? '') . ' ' . ($recruiter['Nom'] ?? '')) ?></p>
</div>

<!-- ==================== TABLEAU DES TÂCHES ==================== -->
<h2>Tâches du projet (<?= count($tasks) ?>)</h2>

<?php if (!empty($tasks)): ?>
    <table>
        <thead>
            <tr class="list">
                <th>Nom</th>
                <th>Date de début</th>
                <th>Date de fin</th>
                <th>Effort</th>
                <th>Statut</th>
                <th>Collaborateurs</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tasks as $task): ?>
                <tr>
                    <td class="name"><?= htmlspecialchars($task['Nom']) ?></td>
                    <td class="date"><?= htmlspecialchars($task['Date_debut'] ?? '-') ?></td>
                    <td class="date"><?= htmlspecialchars($task['Date_fin'] ?? '-') ?></td>
                    <td class="small-number"><?= htmlspecialchars($task['Effort']) ?> jours</td>
                    <td class="date"><?= htmlspecialchars($task['Statut']) ?></td>
                    <td class="name">
                        <?php if (!empty($task['collaborators'])): ?>
                            <?php
                            $names = array_map(function ($c) {
                                return $c['Prenom'] . ' ' . $c['Nom'];
                            }, $task['collaborators']);
                            echo htmlspecialchars(implode(', ', $names));
                            ?>
                        <?php else: ?>
                            <em>Aucun</em>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>📋 Aucune tâche n'est rattachée à ce projet pour le moment.</p>
<?php endif; ?>

<!-- ==================== FORMULAIRE 1 : MODIFICATION DU PROJET (pour modal) ==================== -->
<div id="formModifierProjet" class="form" style="display: none;">
    <h2>Modifier le projet</h2>

    <form method="post" action="/update-project?id=<?= htmlspecialchars($project['id']) ?>">
        <input type="hidden" name="step" value="project" />

        <label>Nom du projet</label>
        <input type="text" class="list-card" name="Nom" placeholder="Nom"
            value="<?= htmlspecialchars($project['Nom'] ?? '') ?>" required />
        <?php if (!empty($errors['Nom'])): ?>
            <small><?= $errors['Nom'] ?></small>
        <?php endif; ?>

        <label>Date de début</label>
        <input type="date" class="list-card" name="Date_debut"
            value="<?= htmlspecialchars($project['Date_debut'] ?? '') ?>" required />
        <?php if (!empty($errors['Date_debut'])): ?>
            <small><?= $errors['Date_debut'] ?></small>
        <?php endif; ?>

        <label>Date de fin</label>
        <input type="date" class="list-card" name="Date_fin"
            value="<?= htmlspecialchars($project['Date_fin'] ?? '') ?>" required />
        <?php if (!empty($errors['Date_fin'])): ?>
            <small><?= $errors['Date_fin'] ?></small>
        <?php endif; ?>

        <label>Équipe</label>
        <select name="id_equipe" class="list-card">
            <option value="">-- Aucune équipe --</option>
            <?php foreach ($teams as $team): ?>
                <option value="<?= htmlspecialchars($team['id']) ?>" 
                    <?= $project['id_equipe'] == $team['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($team['Nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (!empty($errors['id_equipe'])): ?>
            <small><?= $errors['id_equipe'] ?></small>
        <?php endif; ?>

        <label>Statut</label>
        <select class="list-card" name="Statut" required>
            <option value="non débuté" <?= ($project['Statut'] === 'non débuté') ? 'selected' : '' ?>>Non débuté</option>
            <option value="en cours" <?= ($project['Statut'] === 'en cours') ? 'selected' : '' ?>>En cours</option>
            <option value="terminé" <?= ($project['Statut'] === 'terminé') ? 'selected' : '' ?>>Terminé</option>
            <option value="annulé" <?= ($project['Statut'] === 'annulé') ? 'selected' : '' ?>>Annulé</option>
        </select>
        <?php if (!empty($errors['Statut'])): ?>
            <small><?= $errors['Statut'] ?></small>
        <?php endif; ?>

        <button class="confirm-button" type="submit">Mettre à jour le projet</button>
        <button class="cancel-button" type="button" id="btnAnnulerProjet">Annuler</button>
    </form>
</div>

<!-- ==================== FORMULAIRE 2 : AJOUT DE TÂCHE (pour modal) ==================== -->
<div id="formAjouterTache" class="form" style="display: none;">
    <h2>Ajouter une nouvelle tâche</h2>

    <form method="post" action="/update-project?id=<?= htmlspecialchars($project['id']) ?>">
        <input type="hidden" name="step" value="task" />

        <label>Nom de la tâche</label>
        <input type="text" class="list-card" name="task_name" placeholder="Nom de la tâche"
            value="<?= htmlspecialchars($current_task_name ?? '') ?>" required />
        <?php if (!empty($errors['task_name'])): ?>
            <small><?= $errors['task_name'] ?></small>
        <?php endif; ?>

        <fieldset class="list-card">
            <legend>Sélectionner les collaborateurs</legend>
            <?php if (!empty($collaborators)): ?>
                <?php foreach ($collaborators as $collab): ?>
                    <label>
                        <input type="checkbox" name="collaborators[]" value="<?= htmlspecialchars($collab['id']) ?>"
                            <?= (isset($current_collaborators) && in_array($collab['id'], $current_collaborators)) ? 'checked' : '' ?> />
                        <?= htmlspecialchars($collab['Prenom'] . ' ' . $collab['Nom']) ?>
                        (TJM: <?= htmlspecialchars($collab['TJM']) ?>€)
                    </label>
                    <br />
                <?php endforeach; ?>
            <?php else: ?>
                <p><em>Aucun collaborateur disponible pour ce recruteur-placeur.</em></p>
            <?php endif; ?>
        </fieldset>
        <?php if (!empty($errors['collaborators'])): ?>
            <small><?= $errors['collaborators'] ?></small>
        <?php endif; ?>

        <button class="submit-button" type="submit" name="action" value="add_another">
            Ajouter une autre tâche
        </button>
        <button class="confirm-button" type="submit" name="action" value="finish">
            Terminer
        </button>
        <button class="cancel-button" type="button" id="btnAnnulerTache">Annuler</button>
    </form>
</div>

<!-- ==================== SCRIPT TEMPORAIRE (remplacer par modal JS plus tard) ==================== -->
<script src="/js/projects/updateProject.js"></script>