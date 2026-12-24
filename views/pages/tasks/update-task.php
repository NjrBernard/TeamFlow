<?php
$errors = $errors ?? [];
$task = $task ?? null;
$currentUser = $currentUser ?? null;
$collaborateurs = $collaborateurs ?? [];
?>

<h1>Modification de la tâche</h1>

<?php if (!$task): ?>
    <div class="error-message">
        <p>❌ Tâche introuvable.</p>
        <a href="/list-tasks" class="cancel-button">Retour à la liste des tâches</a>
    </div>
<?php else: ?>

    <!-- ==================== BOUTONS D'ACTION ==================== -->
    <div class="action-buttons">
        <button class="confirm-button" id="btnAjouterEffort">Ajouter de l'effort</button>
        
        <?php if (in_array($currentUser['Role'], ['Recruteur-Placeur', 'Dirigeant'])): ?>
            <button class="confirm-button" id="btnModifierStatut">Modifier le statut</button>
        <?php endif; ?>
    </div>

    <!-- ==================== CARTE D'INFORMATION DE LA TÂCHE ==================== -->
    <div class="card">
        <h2><?= htmlspecialchars($task['Nom']) ?></h2>
        <p><strong>Projet :</strong> <?= htmlspecialchars($task['projet_nom'] ?? 'Non défini') ?></p>
        <p><strong>Effort actuel :</strong> <?= htmlspecialchars($task['Effort']) ?> jours</p>
        <p><strong>Statut actuel :</strong> <?= htmlspecialchars($task['Statut']) ?></p>
        <p><strong>Date de début :</strong> <?= htmlspecialchars($task['Date_debut'] ?? 'Non définie') ?></p>
    </div>

    <!-- ==================== FORMULAIRE 1 : AJOUTER DE L'EFFORT ==================== -->
    <div id="formAjouterEffort" class="form" style="display: none;">
        <h2>Ajouter de l'effort</h2>

        <form method="post" action="/update-task?id=<?= htmlspecialchars($task['id']) ?>">
            <input type="hidden" name="Nom" value="<?= htmlspecialchars($task['Nom']) ?>" />
            <input type="hidden" name="id_projet" value="<?= htmlspecialchars($task['id_projet']) ?>" />
            <input type="hidden" name="Date_debut" value="<?= htmlspecialchars($task['Date_debut'] ?? '') ?>" />
            <input type="hidden" name="action_type" value="add_effort" />

            <?php if (in_array($currentUser['Role'], ['Recruteur-Placeur', 'Dirigeant'])): ?>
                <!-- Pour recruteur/dirigeant : sélection du collaborateur -->
                <label>Affecter l'effort à :</label>
                <select class="list-card" name="id_personnel_effort" id="selectCollaborateur">
                    <option value="">-- Sélectionner un collaborateur --</option>
                    <?php foreach ($collaborateurs as $collab): ?>
                        <option value="<?= $collab['id'] ?>">
                            <?= htmlspecialchars($collab['Prenom'] . ' ' . $collab['Nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>

            <label>Effort à ajouter</label>
            <div>
                <label><input type="radio" name="effort" value="0" checked /> Aucun</label>
                <label><input type="radio" name="effort" value="0.5" /> +0.5</label>
                <label><input type="radio" name="effort" value="1" /> +1</label>
            </div>
            <?php if (!empty($errors['effort'])): ?>
                <small class="erreur"><?= $errors['effort'] ?></small>
            <?php endif; ?>

            <?php if ($currentUser['Role'] === 'Collaborateur'): ?>
                <hr>
                <label>
                    <input type="checkbox" name="mark_completed" value="1" />
                    Marquer cette tâche comme terminée
                </label>
            <?php endif; ?>

            <button class="submit-button" type="submit" name="add_another" value="1">Ajouter et continuer</button>
            <button class="confirm-button" type="submit">Valider et terminer</button>
            <button class="cancel-button" type="button" id="btnAnnulerEffort">Annuler</button>
        </form>
    </div>

    <!-- ==================== FORMULAIRE 2 : MODIFIER LE STATUT (Recruteur/Dirigeant uniquement) ==================== -->
    <?php if (in_array($currentUser['Role'], ['Recruteur-Placeur', 'Dirigeant'])): ?>
        <div id="formModifierStatut" class="form" style="display: none;">
            <h2>Modifier le statut</h2>

            <form method="post" action="/update-task?id=<?= htmlspecialchars($task['id']) ?>">
                <input type="hidden" name="Nom" value="<?= htmlspecialchars($task['Nom']) ?>" />
                <input type="hidden" name="id_projet" value="<?= htmlspecialchars($task['id_projet']) ?>" />
                <input type="hidden" name="Date_debut" value="<?= htmlspecialchars($task['Date_debut'] ?? '') ?>" />
                <input type="hidden" name="effort" value="0" />
                <input type="hidden" name="action_type" value="change_status" />

                <label>Statut</label>
                <select class="list-card" name="Statut" required>
                    <option value="non débuté" <?= ($task['Statut'] === 'non débuté') ? 'selected' : '' ?>>Non débuté</option>
                    <option value="en cours" <?= ($task['Statut'] === 'en cours') ? 'selected' : '' ?>>En cours</option>
                    <option value="terminé" <?= ($task['Statut'] === 'terminé') ? 'selected' : '' ?>>Terminé</option>
                    <option value="annulé" <?= ($task['Statut'] === 'annulé') ? 'selected' : '' ?>>Annulé</option>
                </select>
                <?php if (!empty($errors['Statut'])): ?>
                    <small class="erreur"><?= $errors['Statut'] ?></small>
                <?php endif; ?>

                <button class="confirm-button" type="submit">Mettre à jour le statut</button>
                <button class="cancel-button" type="button" id="btnAnnulerStatut">Annuler</button>
            </form>
        </div>
    <?php endif; ?>

    <!-- ==================== RETOUR ==================== -->
    <div style="text-align: center; margin-top: 20px;">
        <a href="/list-tasks" class="cancel-button">Retour à la liste des tâches</a>
    </div>

<?php endif; ?>

<!-- ==================== SCRIPT POUR AFFICHER/MASQUER LES FORMULAIRES ==================== -->
<script src ="/js/tasks/updateTask.js"></script>