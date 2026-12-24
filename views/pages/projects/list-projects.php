<h1>Liste des Projets</h1>

<input class="search-bar" type="text" id="globalSearchInput" placeholder="Rechercher..." autocomplete="off">
<p id="searchInfo"></p>

<?php
$i = 0;

if (empty($projects)): ?>
    <p>Aucun projet trouvé.</p>

<?php else: ?>

    <div class="actions-bar">

        <button class="confirm-button" id="openModal">
            Ajouter un nouveau projet
        </button>

    </div>

    <!-- Modal d'ajout -->

    <div id="modalProject" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <h5>Ajouter un nouveau projet</h5>
                <span class="close-modal" id="closeModal">&times;</span>
            </div>

            <div class="modal-body">
                <form id="formProject" method="post" action="/new-project" novalidate>

                    <div class="form-group">
                        <label>Nom du projet</label>
                        <input type="text" name="Nom" id="nomProject" class="input-field" required>
                        <p class="field-error"></p>
                    </div>

                    <div class="form-group">
                        <label>Chef d'équipe</label>
                        <select name="id_personnel" id="id_personnel" placeholder="Rôle" class="input-field" required>
                            <option value=""> Sélectionner un recruteur-placeur</option>
                            <?php foreach ($persons as $person): ?>
                                <option value="<?= htmlspecialchars($person['id']) ?>">
                                    <?= htmlspecialchars($person['Prenom'] . ' ' . $person['Nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="field-error"></p>
                    </div>

                    <div class="form-group">
                        <label>Date de début</label>
                        <input type="date" name="Date_debut" id="dateDebutProject" class="input-field" required>
                        <p class="field-error"></p>
                    </div>

                    <div class="form-group">
                        <label>Date de fin</label>
                        <input type="date" name="Date_fin" id="dateFinProject" class="input-field" required>
                        <p class="field-error"></p>
                    </div>

                    <div class="form-group">
                        <label>Effort</label>
                        <input type="number" name="Effort_estime" id="effortProject" placeholder="Effort estimé en jours homme"
                            class="input-field" required>
                        <p class="field-error"></p>
                    </div>

                    <div class="form-group">
                        
                        <input type="hidden" name="Statut" id="Statut" class="input-field" value="Non debute">
                    </div>

                    <div class="form-group">
                        <label>Client</label>
                        <select name="id_client" id="id_client" class="input-field" required>
                            <option value=""> Sélectionner un client</option>
                            <?php foreach ($clients as $client): ?>
                                <option value="<?= $client['id'] ?>">
                                    <?= htmlspecialchars($client['Nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="field-error"></p>
                    </div>

                    <button type="submit" class="btn-submit">Ajouter</button>
                </form>
            </div>

        </div>
    </div>
    <table>
        <thead>
            <tr class="list">
                <th>ID</th>
                <th>Nom</th>
                <th>Date de début</th>
                <th>Date de fin</th>
                <th>Effort estimé</th>
                <th>Effort réel</th>
                <th>Statut</th>
                <th>Recruteur-Placeur et Equipe</th>
                <th>Client</th>
                <?php if ($canSeeActions): ?><th>Coût réel</th><?php endif; ?>
                <?php if ($canSeeActions): ?><th>Action</th><?php endif; ?>
                <th>Détail</th>
            </tr>
        </thead>
        <tbody id="projectsList">
            <?php foreach ($projects as $project):
                $i++;
                $tjm = $personnelMap[$project['id_personnel']]['TJM'] ?? 0;
                $effortEstime = $project['Effort_estime'] ?? 0;
                $effortReel = $project['Effort_reel'] ?? 0;

                $coutEstime = $tjm * $effortEstime;
                $coutReel = $tjm * $effortReel;

                $chefProjet = ($personnelMap[$project['id_personnel']]['Prenom'] ?? '') . ' ' . ($personnelMap[$project['id_personnel']]['Nom'] ?? ' - ');
                $nomEquipe = ($project['id_equipe'] && isset($teamMap[$project['id_equipe']]))
                    ? $teamMap[$project['id_equipe']]['Nom']
                    : 'Non définie';
                $nomClient = $clientMap[$project['id_client']]['Nom'] ?? ' - ';
                ?>
                <tr class="<?= $i % 2 === 1 ? 'pair' : 'impair' ?>" data-nom="<?= htmlspecialchars($project['Nom']) ?>"
                    data-date_debut="<?= htmlspecialchars($project['Date_debut']) ?>"
                    data-date_fin="<?= htmlspecialchars($project['Date_fin']) ?>"
                    data-effort_estime="<?= htmlspecialchars($project['Effort_estime']) ?>"
                    data-effort_reel="<?= htmlspecialchars($project['Effort_reel'] ?? '') ?>"
                    data-statut="<?= htmlspecialchars($project['Statut']) ?>"
                    data-id_personnel="<?= htmlspecialchars($project['id_personnel']) ?>"
                    data-id_client="<?= htmlspecialchars($project['id_client']) ?>">

                    <td class="small-number"><?= htmlspecialchars($project['id']) ?></td>
                    <td class="name"><?= htmlspecialchars($project['Nom']) ?></td>
                    <td class="date"><?= htmlspecialchars($project['Date_debut']) ?></td>
                    <td class="date"><?= htmlspecialchars($project['Date_fin']) ?></td>
                    <td class="small-number"><?= htmlspecialchars($project['Effort_estime']) ?></td>
                    <td class="small-number"><?= $effortReel > 0 ? htmlspecialchars($project['Effort_reel']) : '-' ?></td>
                    <td class="date">
    <?php
    $statusClass = match ($project['Statut']) {
        'non débuté' => 'status-not-started',
        'en cours' => 'status-in-progress',
        'terminé' => 'status-completed',
        'annulé' => 'status-cancelled',
        default => 'status-unknown',
    };
    ?>
    <span class="status <?= $statusClass ?>">
        <?= htmlspecialchars($project['Statut']) ?>
    </span>
</td>
                    <td class="name">
                        <?= htmlspecialchars($chefProjet) ?><br>
                        <small>(<?= htmlspecialchars($nomEquipe) ?>)</small>
                    </td>
                    <td class="name">
                        <?= htmlspecialchars($nomClient) ?>
                    </td>
                    <?php if ($canSeeActions): ?>
                    <td class="small-number">
                        <?= $effortReel > 0 ? number_format($coutReel, 2, '.', ' ') . ' €' : '-' ?>
                    </td>
                    <?php endif; ?>
                    <?php if ($canSeeActions): ?>
                        <td><a href="/update-project?id=<?= $project['id'] ?>">Modifier</a></td>
                    <?php endif; ?>
                    <td><a href="/detail-project?id=<?= $project['id'] ?>">Détail</a></td>

                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php ?>

<script src="/js/projects/addProject.js" defer></script>
<script src="/js/projects/searchProject.js" defer></script>