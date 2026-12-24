<?php
$project = $project ?? null;
$errors = $errors ?? [];
$i = 0;
?>

<h1>Détail du projet <?= $project ? '#' . $project['id'] . ' ' . htmlspecialchars($project['Nom']) : 'Inconnu' ?></h1>

<!-- Ajout d'un bouton de création de tâche -->

<a href="/new-task?project_id=<?= htmlspecialchars($project['id']) ?>">Créer une nouvelle tâche</a>

<div class="card">
    <?php if (!$project): ?>
        <div class="error-message">
            <p>❌ Aucun projet trouvé avec cet identifiant.</p>
            <a href="/list-projects" class="cancel-button">Retour à la liste des projets</a>
        </div>
    <?php else: ?>
        <div class="project-details">
            <h2>Informations du projet</h2>
            <p><strong>ID :</strong> <?= htmlspecialchars($project['id']) ?></p>
            <p><strong>Nom : </strong> <?= htmlspecialchars($project['Nom']) ?></p>
            <p><strong>Date de début :</strong> <?= htmlspecialchars($project['Date_debut'] ?? 'Non définie') ?></p>
            <p><strong>Date de fin :</strong> <?= htmlspecialchars($project['Date_fin'] ?? 'Non définie') ?></p>
            <p><strong>Statut :</strong> <?= htmlspecialchars($project['Statut']) ?></p>
            <p><strong>Effort estimé :</strong> <?= htmlspecialchars($project['Effort_estime'] ?? 0) ?> jours</p>
            <p><strong>Effort réel :</strong> <?= htmlspecialchars($project['Effort_reel'] ?? 0) ?> jours</p>

        </div>
    </div>

    <h2>Tâches du projet (<?= count($tasks) ?>)</h2>

    <?php if (empty($tasks)): ?>
        <p>📋 Aucune tâche n'est rattachée à ce projet pour le moment.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr class="list">
                    <th>Nom</th>
                    <th>Collaborateurs</th>
                    <th>Date début</th>
                    <th>Date fin</th>
                    <th>Effort</th>
                    <th>Statut</th>
                    <th>Date MAJ</th>
                    <th>Heure MAJ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task):
                    $i++;
                    $dateDebut = htmlspecialchars($task['Date_debut'] ?? '-') ?>
                    <tr class="<?= $i % 2 === 1 ? 'pair' : 'impair' ?>" data-nom="<?= htmlspecialchars($task['Nom']) ?>">
                        <td><?= htmlspecialchars($task['Nom']) ?></td>
                        <td>
                            <?php foreach ($task['collaborators'] ?? [] as $collab): ?>
                                <?= htmlspecialchars($collab['Prenom'] . ' ' . $collab['Nom']) ?><br>
                            <?php endforeach; ?>
                            <?= empty($task['collaborators']) ? '-' : '' ?>
                        </td>
                        <td><?= htmlspecialchars($task['Date_debut'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($task['Date_fin'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($task['Effort']) ?></td>
                        <td><?= htmlspecialchars($task['Statut']) ?></td>
                        <td><?= date('d/m/Y', strtotime($task['updated_at'])) ?></td>
                        <td><?= date('H:i', strtotime($task['updated_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <a href="/list-projects" class="cancel-button">Retour à la liste</a>
    </div>
<?php endif; ?>