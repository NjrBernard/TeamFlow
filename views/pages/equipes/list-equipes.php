<h1>Liste des Équipes</h1>

<input class="search-bar" type="text" id="globalSearchInput" placeholder="Rechercher..." autocomplete="off">
<p id="searchInfo"></p>

<?php
$i = 0;

if (empty($equipes)): ?>
    <p>Aucune équipe trouvée.</p>

<?php else: ?>

    <div class="actions-bar">
        <button type="submit" id="openDeleteModal" class="cancel-button" disabled>
            Supprimer sélection (0)
        </button>
        <button class="confirm-button" id="openModal">
            Ajouter une nouvelle équipe
        </button>
    </div>

    <!-- Modal d'ajout -->
    <div id="modalEquipe" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <h5>Ajouter une nouvelle équipe</h5>
                <span class="close-modal" id="closeModal">&times;</span>
            </div>

            <div class="modal-body">
                <form id="formEquipe" method="post" action="/new-equipe" novalidate>

                    <div class="form-group">
                        <label>Nom de l'équipe</label>
                        <input type="text" name="Nom" id="nomEquipe" class="input-field" required>
                        <p class="field-error"></p>
                    </div>

                    <div class="form-group">
                        <label>Description (optionnel)</label>
                        <input type="text" name="Description" id="descriptionEquipe" class="input-field" required>
                        <p class="field-error"></p>
                    </div>

                    <div class="form-group">
                        <label for="id_recruteur">Recruteur-Placeur</label>
                        <select id="id_recruteur" name="id_recruteur" class="input-field" required>
                            <option value="">-- Sélectionner un recruteur-placeur --</option>
                            <?php if (!empty($recruiters)): ?>
                                <?php foreach ($recruiters as $recruiter): ?>
                                    <option value="<?= htmlspecialchars($recruiter['id']) ?>" <?= (isset($old['id_recruteur']) && $old['id_recruteur'] == $recruiter['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($recruiter['Prenom'] . ' ' . $recruiter['Nom']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="" disabled>Aucun recruteur-placeur disponible</option>
                            <?php endif; ?>
                        </select>
                        <small>Le recruteur-placeur sera automatiquement ajouté comme membre de l'équipe.</small>
                    </div>

                    <div class="form-group">
                        <label>Membres de l'équipe</label>
                        <div id="membresEquipe" class="checkbox-list">
                            <?php if (empty($allPersonnel)): ?>
                                <p>Aucun personnel disponible.</p>
                            <?php else: ?>
                                <?php foreach ($allPersonnel as $person): ?>
                                    <label class="checkbox-item">
                                        <input type="checkbox" name="Membres[]" value="<?= $person['id'] ?>">
                                        <?= htmlspecialchars($person['Prenom'] . ' ' . $person['Nom']) ?>
                                        (<?= $person['Role'] ?? '' ?>)
                                    </label>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        <p class="field-error" id="errorMembres"></p>
                    </div>
                    <button type="submit" class="btn-submit">Créer l'équipe</button>
                </form>
            </div>
        </div>
    </div>

    <form id="deleteForm" method="post" action="/delete-equipe">
        <!-- Modal suppression -->
        <div id="modalDelete" class="modal-overlay">
            <div class="modal-box">
                <div class="modal-header">
                    <h5>Confirmer suppression</h5>
                    <span class="close-modal" id="closeDeleteModal">&times;</span>
                </div>
                <div class="modal-body">
                    <div id="deleteMessage"></div>
                    <div id="confirmDeleteForm">
                        <div class="form-group">
                            <input type="hidden" name="confirm_delete" value="1">
                        </div>
                    </div>
                </div>
            </div>

        <table>
            <thead>
                <tr class="list">
                    <th>Sélection</th>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Chef d'équipe</th>
                    <th>Créé le</th>
                    <th colspan="2">Action</th>
                </tr>
            </thead>

            <tbody id="equipesList">
                <?php foreach ($equipes as $equipe):
                    $i++; ?>
                    <tr class="<?php if ($i % 2 === 1)
                        echo "pair";
                    else
                        echo "impair"; ?>"
                        data-nom="<?= htmlspecialchars($equipe['Nom']) ?>"
                        data-description="<?= htmlspecialchars($equipe['Description'] ?? '') ?>"
                        data-recruteur="<?= !empty($equipe['recruteur']) ? htmlspecialchars($equipe['recruteur']['Prenom'] . ' ' . $equipe['recruteur']['Nom']) : '' ?>"
                        data-created_at="<?= htmlspecialchars($equipe['created_at']) ?>">

                        <td class="checkbox-cell">
                            <input type="checkbox" name="ids[]" value="<?= $equipe['id'] ?>">
                        </td>
                        <td class="small-number"><?= htmlspecialchars($equipe['id']) ?></td>
                        <td class="small-name"><?= htmlspecialchars($equipe['Nom']) ?></td>
                        <td class="large-number"><?= htmlspecialchars($equipe['Description'] ?? 'N/A') ?></td>
                        <td class="name">
                            <?php if (!empty($equipe['recruteur'])): ?>
                                <?= htmlspecialchars($equipe['recruteur']['Prenom'] . ' ' . $equipe['recruteur']['Nom']) ?>
                            <?php else: ?>
                                <em>Aucun</em>
                            <?php endif; ?>
                        </td>
                        <td class="large-number"><?= date('d/m/Y H:i', strtotime($equipe['created_at'])) ?></td>
                        <td style="cursor:pointer" onclick="window.location.href='/detail-equipe?id=<?= $equipe['id'] ?>';">Détails</></td>
                        <td onclick="window.location.href='/update-equipe?id=<?= $equipe['id'] ?>';">
                            <i class="fa-solid fa-marker"></i> Modifier
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </form>
<?php endif; ?>

<script src="/js/equipes/deleteEquipe.js"></script>
<script src="/js/equipes/addEquipe.js" defer></script>
<script src="/js/equipes/searchEquipe.js" defer></script>
