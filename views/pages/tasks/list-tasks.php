<h1>Liste des Tâches</h1>

<input class="search-bar" type="text" id="globalSearchInput" placeholder="Rechercher..." autocomplete="off">
<p id="searchInfo"></p>
<?php
$i = 0;

if (empty($tasks)): ?>
    <p>Aucune tâche trouvée.</p>

<?php else: ?>
    <div class="actions-bar">
        <button type="button" id="openDeleteModal" class="cancel-button" disabled>
            Supprimer sélection (0)
        </button>
    </div>

    <form id="deleteForm" method="post" action="/delete-task">
        <!--  NOUVEAU MODAL SUPPRESSION MULTIPLE -->
        <!-- Dans ton HTML, APRÈS modalClient, AVANT le tableau -->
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
                        <button type="button" class="btn-submit confirm-button">
                            Confirmer la suppression
                        </button>
                        <button type="submit" class="cancel-button" id="cancelDelete">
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
                    <th>Date de début</th>
                    <th>Date de fin</th>
                    <th>ID du projet</th>
                    <th>Effort</th>
                    <th>Statut</th>
                    <th>Collaborateurs</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="tasksList">
                <?php foreach ($tasks as $task):
                    $i++; ?>
                    <tr class="<?php if ($i % 2 === 1)
                        echo "pair";
                    else
                        echo "impair"; ?>" data-nom="<?= htmlspecialchars($task['Nom']) ?>"
                        data-date_debut="<?= htmlspecialchars($task['Date_debut']) ?>"
                        data-date_fin="<?= htmlspecialchars($task['Date_fin']) ?>"
                        data-id_projet="<?= htmlspecialchars($task['id_projet'] ?? '') ?>"
                        data-effort="<?= htmlspecialchars($task['Effort']) ?>"
                        data-statut="<?= htmlspecialchars($task['Statut'] ?? '') ?>">

                        <td class="small-number">
                            <input type="checkbox" name="ids[]" value="<?= $task['id'] ?>">
                        </td>
                        <td class="small-number"><?= htmlspecialchars($task['id']) ?></td>
                        <td class="name"><?= htmlspecialchars($task['Nom']) ?></td>
                        <td class="date"><?= htmlspecialchars($task['Date_debut'] ?? '-') ?></td>
                        <td class="date"><?= htmlspecialchars($task['Date_fin'] ?? '-') ?></td>
                        <td class="small-number"><?= htmlspecialchars($task['id_projet'] ?? '-') ?></td>
                        <td class="small-number"><?= htmlspecialchars($task['Effort']) ?></td>
                        <td class="date">
                            <?php
                            $statusClass = match ($task['Statut']) {
                                'non débuté' => 'status-not-started',
                                'en cours' => 'status-in-progress',
                                'terminé' => 'status-completed',
                                'annulé' => 'status-cancelled',
                                default => 'status-unknown',
                            };
                            ?>
                            <span class="status <?= $statusClass ?>">
                                <?= htmlspecialchars($task['Statut']) ?>
                            </span>
                        </td>
                        <td class="name">
                            <?php
                            $taskId = $task['id'];
                            if (!empty($collaboratorsByTaskId[$taskId])) {
                                $names = [];
                                foreach ($collaboratorsByTaskId[$taskId] as $pid) {
                                    if (isset($personnelMap[$pid])) {
                                        $p = $personnelMap[$pid];
                                        $names[] = htmlspecialchars($p['Prenom'] . ' ' . $p['Nom']);
                                    }
                                }
                                echo implode(', ', $names);
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
                        <td class="large-number"><a href="/update-task?id=<?= $task['id'] ?>">
                                <i class="fa-solid fa-marker"></i> Modifier</a></td>

                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </form>
<?php endif; ?>

<script src="/js/tasks/deleteTask.js" defer></script>
<script src="/js/tasks/searchTask.js" defer></script>