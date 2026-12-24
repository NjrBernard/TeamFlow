<h1>Liste du Personnel</h1>

<input class="search-bar" type="text" id="globalSearchInput" placeholder="Rechercher..." autocomplete="off">
<p id="searchInfo"></p>
<?php
$i = 0;

if (empty($persons)): ?>
    <p>Aucune personne trouvée.</p>

<?php else: ?>

    <div class="actions-bar">
        <button type="button" id="openDeleteModal" class="cancel-button" disabled>
            Supprimer sélection (0)
        </button>
        <button class="btn-add" id="openModal">
            Ajouter une nouvelle personne
        </button>
    </div>

    <!-- Modal d'ajout -->

    <div id="modalPerson" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <h5>Ajouter une nouvelle personne</h5>
                <span class="close-modal" id="closeModal">&times;</span>
            </div>

            <div class="modal-body">
                <form id="formPerson" method="post" action="/new-person" novalidate>

                    <div class="form-group">
                        <label>Nom</label>
                        <input type="text" name="Nom" id="nomPerson" class="input-field" required>
                        <p class="field-error"></p>
                    </div>
                    
                    <div class="form-group">
                        <label>Prenom</label>
                        <input type="text" name="Prenom" id="prenomPerson" class="input-field" required>
                        <p class="field-error"></p>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="text" name="Email" id="emailPerson" class="input-field" required>
                        <p class="field-error"></p>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="text" name="Password" id="passwordPerson" class="input-field" required>
                        <p class="field-error"></p>
                    </div>

                    <div class="form-group">
                        <label>Rôle</label>
                        <select name="Role" id="Role" placeholder="Rôle" class="input-field" required>
                            <option value="">-- Sélectionner un rôle --</option>
                            <option value="Collaborateur">Collaborateur</option>
                            <option value="Recruteur-Placeur">Recruteur-Placeur</option>
                            <option value="Dirigeant">Dirigeant</option>
                        </select>
                        <p class="field-error"></p>
                    </div>

                    <div class="form-group">
                        <label>TJM</label>
                        <input type="text" name="TJM" id="tjmPerson" class="input-field" required>
                        <p class="field-error"></p>
                    </div><br>

                    <button type="submit" class="btn-submit">Ajouter une personne</button>

                </form>
            </div>
        </div>
    </div>


    <form id="deleteForm" method="post" action="/delete-person">
        <!--  NOUVEAU MODAL SUPPRESSION MULTIPLE -->
        <!-- Dans ton HTML, APRÈS modalPerson, AVANT le tableau -->
        <div id="modalDelete" class="modal-overlay">
            <div class="modal-box">
                <div class="modal-header">
                    <h5>Confirmer suppression</h5>
                    <span class="close-modal" id="closeDeleteModal">&times;</span>
                </div>
                <div class="modal-body">
                    <!-- MESSAGE DYNAMIQUE PHP-like -->
                    <div id="deleteMessage"></div>

                    <!--  FORM CONFIRMATION (comme tu veux) -->
                    <div id="confirmDeleteForm">
                        <div class="form-group">
                            <input type="hidden" name="confirm_delete" value="1">
                            <!-- Les checkboxes du form principal seront incluses via JS -->
                        </div>
                        <button type="submit" class="btn-submit confirm-button">
                            Confirmer la suppression
                        </button>
                        <button type="button" class="cancel-button" id="cancelDelete">
                            Annuler
                        </button>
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
                    <th>Equipe</th>
                    <th>Rôle</th>
                    <th>TJM</th>
                    <th>Tâches assignées</th>
                    <th colspan="2">Action</th>
                </tr>
            </thead>
            <tbody id="personsList">
                <?php foreach ($persons as $person):
                    $i++;
                    $personId = $person['id'];
                    $teamId = $teamByPersonId[$personId] ?? null;
                    $teamName = $teamId && isset($teamsMap[$teamId]) ? $teamsMap[$teamId]['Nom'] : '-';
                    ?>
                    <tr class="<? if ($i % 2 === 1)
                        echo "pair";
                    else
                        echo "impair" ?>" data-nom="<?= htmlspecialchars($person['Nom']) ?>"
                        data-prenom="<?= htmlspecialchars($person['Prenom']) ?>"
                        data-role="<?= htmlspecialchars($person['Role']) ?>" data-tjm="<?= htmlspecialchars($person['TJM']) ?>">

                        <td class="small-number">
                            <input type="checkbox" name="ids[]" value="<?= $person['id'] ?>">
                        </td>
                        <td class="small-number"><?= htmlspecialchars($person['id']) ?> </td>
                        <td class="small-name">
                            <?= htmlspecialchars($person['Prenom']) . ' ' . htmlspecialchars(strtoupper($person['Nom'])) ?>
                        </td>
                        <td class="small-name">
                            <?php if ($teamName !== '-'): ?>
                                <a href="/detail-equipe?id=<?= $teamId ?>">
                                    <?= htmlspecialchars($teamName) ?>
                                </a>
                            <?php else: ?>
                                <em>Aucune</em>
                            <?php endif; ?>
                        </td>
                        <td class="large-number"><?= htmlspecialchars($person['Role']) ?></td>
                        <td class="small-number"><?= number_format($person['TJM'], 2, '.', ' ') . ' €' ?></td>
                        <td class="name">
                            <?php if (!empty($tasksByPersonId[$person['id']])): ?>
                                <div class="task-list">
                                    <?php foreach ($tasksByPersonId[$person['id']] as $taskId): ?>
                                        <?php
                                        $task = $tasksMap[$taskId];
                                        $projectName = isset($projectsMap[$task['id_projet']])
                                            ? $projectsMap[$task['id_projet']]['Nom']
                                            : 'Aucun projet';
                                        $statut = $task['Statut'] ?? 'Inconnu';

                                        $statusClass = match ($statut) {
                                            'non débuté' => 'status-not-started',
                                            'en cours' => 'status-in-progress',
                                            'terminé' => 'status-completed',
                                            'annulé' => 'status-cancelled',
                                        };
                                        ?>

                                        <div class="task-item">
                                            <div class="task-info">
                                                <div class="tasks">
                                                    <a href="/update-task?id=<?= htmlspecialchars($task['id']) ?>">
                                                        <?= htmlspecialchars($task['Nom']) ?>
                                                    </a>
                                                </div>
                                                <div class="projects">
                                                    <?= htmlspecialchars($projectName) ?>
                                                </div>
                                            </div>
                                            <div class="status <?= $statusClass ?>">
                                                <?= htmlspecialchars($statut) ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td class="large-number"><a href="/detail-person?id=<?= $person['id'] ?>">
                                Détail</a></td>
                        <td class="large-number"><a href="/update-person?id=<?= $person['id'] ?>">
                                <i class="fa-solid fa-marker"></i> Modifier</a></td>

                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </form>
<?php endif; ?>

<script src="/js/personnel/addPerson.js" defer></script>
<script src="/js/personnel/deletePerson.js" defer></script>
<script src="/js/personnel/searchPersonnel.js" defer></script>