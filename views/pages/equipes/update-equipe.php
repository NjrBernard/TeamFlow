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
    <h1>Modifier l'équipe : <?= htmlspecialchars($equipe['Nom']) ?></h1>

    <!-- ==================== INFORMATIONS DE L'ÉQUIPE ==================== -->
    <div class="card">
        <h2>Informations de l'équipe</h2>
        
        <!-- Affichage du recruteur-placeur -->
        <div>
            <strong>Recruteur-Placeur :</strong>
            <?php if ($currentRecruteur): ?>
                <span>
                    <?= htmlspecialchars($currentRecruteur['Prenom'] . ' ' . $currentRecruteur['Nom']) ?>
                </span>
            <?php else: ?>
                <em>Aucun recruteur-placeur assigné</em>
            <?php endif; ?>
        </div>

        <!-- Bouton pour changer le recruteur (uniquement pour Dirigeant) -->
        <?php if ($currentRole === 'Dirigeant'): ?>
            <button id="btnChangerRecruteur" class="btn-secondary">
                Changer de recruteur-placeur
            </button>

            <!-- Formulaire pour changer le recruteur -->
            <form id="formChangerRecruteur" method="post" action="/update-equipe?id=<?= $equipe['id'] ?>">
                <input type="hidden" name="change_recruteur" value="1" />
                
                <div id="selectRecruteur" class="form-group hidden">
                    <label>Nouveau recruteur-placeur</label>
                    <select name="new_recruteur_id" class="input-field" required>
                        <option value="">-- Sélectionner --</option>
                        <?php foreach ($allRecruiters as $recruiter): ?>
                            <?php if ($currentRecruteur && $recruiter['id'] == $currentRecruteur['id']) continue; ?>
                            <option value="<?= htmlspecialchars($recruiter['id']) ?>">
                                <?= htmlspecialchars($recruiter['Prenom'] . ' ' . $recruiter['Nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div id="buttonsRecruteur" class="hidden">
                    <button type="submit" class="btn-primary">Confirmer le changement</button>
                    <button type="button" id="btnAnnulerChangement" class="btn-secondary">Annuler</button>
                </div>
            </form>
        <?php endif; ?>

        <!-- Formulaire de modification du nom et description -->
        <form method="post" action="/update-equipe?id=<?= $equipe['id'] ?>">
            <div class="form-group">
                <label for="Nom">Nom de l'équipe</label>
                <input type="text" id="Nom" name="Nom" class="input-field" 
                    value="<?= htmlspecialchars($equipe['Nom']) ?>" required>
            </div>

            <div class="form-group">
                <label for="Description">Description</label>
                <textarea id="Description" name="Description" class="input-field"><?= htmlspecialchars($equipe['Description'] ?? '') ?></textarea>
            </div>

            <button type="submit" class="btn-primary">Mettre à jour</button>
        </form>
    </div>

    <!-- ==================== MEMBRES DE L'ÉQUIPE (Collaborateurs uniquement) ==================== -->
    <div class="card">
        <h2>Membres de l'équipe (Collaborateurs)</h2>
        
        <?php if (empty($membres)): ?>
            <p>Aucun collaborateur dans cette équipe.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr class="list">
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i = 0;
                    foreach ($membres as $membre): $i++; ?>
                        <tr class="<?= $i % 2 === 1 ? 'pair' : 'impair' ?>">
                            <td><?= htmlspecialchars($membre['Prenom'] . ' ' . $membre['Nom']) ?></td>
                            <td><?= htmlspecialchars($membre['Email'] ?? 'N/A') ?></td>
                            <td>
                                <form method="post" action="/update-equipe?id=<?= $equipe['id'] ?>">
                                    <input type="hidden" name="remove_membre" value="1">
                                    <input type="hidden" name="id_personnel" value="<?= $membre['id'] ?>">
                                    <button type="submit" class="btn-danger">Retirer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <!-- ==================== AJOUTER UN MEMBRE ==================== -->
    <div class="card">
        <h2>Ajouter un collaborateur</h2>
        
        <form method="post" action="/update-equipe?id=<?= $equipe['id'] ?>">
            <input type="hidden" name="add_membre" value="1">
            
            <div class="form-group">
                <label>Collaborateur sans équipe</label>
                <select name="id_personnel" class="input-field" required>
                    <option value="">-- Sélectionner --</option>
                    <?php if (!empty($allPersonnel)): ?>
                        <?php foreach ($allPersonnel as $person): ?>
                            <option value="<?= htmlspecialchars($person['id']) ?>">
                                <?= htmlspecialchars($person['Prenom'] . ' ' . $person['Nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="" disabled>Aucun collaborateur disponible</option>
                    <?php endif; ?>
                </select>
            </div>
            
            <button type="submit" class="btn-primary">Ajouter</button>
        </form>
    </div>

    <div class="form-actions">
        <a href="/list-equipes" class="btn-secondary">Retour à la liste</a>
    </div>

    <!-- Script pour afficher/masquer le formulaire de changement de recruteur -->
    <script src="/js/equipes/updateEquipe.js"></script>

<?php else: ?>
    <h1>Équipe introuvable</h1>
    <a href="/list-equipes" class="btn-secondary">Retour</a>
<?php endif; ?>