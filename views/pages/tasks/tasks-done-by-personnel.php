<?php
/** @var array $personnels */
/** @var array $tasks */
/** @var int $selectedPersonnelId */
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tâches par Collaborateur</title>
    
</head>
<body>

<h1>Tâches par Collaborateur</h1>

<select id="collaborateurFilter">
    <option value="0">-- Tous les collaborateurs --</option>
    <?php foreach ($personnels as $p): ?>
        <option value="<?= $p['id'] ?>"
            <?= ($selectedPersonnelId === (int)$p['id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($p['Prenom'].' '.$p['Nom']) ?>
        </option>
    <?php endforeach; ?>
</select>

<select id="statusFilter">
    <option value="all">-- Tous --</option>
    <?php foreach (['non débuté','annulé','en cours','terminé'] as $s): ?>
        <option value="<?= $s ?>" <?= ($selectedStatus === $s) ? 'selected' : '' ?>>
            <?= ucfirst($s) ?>
        </option>
    <?php endforeach; ?>
</select>

<div style="margin:15px 0;">
    <a id="exportPdf" href="#" target="_blank">📄 Export PDF</a> 
    <a id="exportExcel" href="#" target="_blank">📊 Export Excel</a>
</div>

<table id="tasksTable">
    <thead>
        <tr>
            <th>Tâche</th>
            <th>Projet</th>
            <th>Collaborateur</th>
            <th>Date début</th>
            <th>Date fin</th>
            <th>Effort</th>
            <th>Statut</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($tasks as $task): ?>
            <tr data-personnel-id="<?= $task['id_personnel'] ?>" data-status="<?= $task['Statut'] ?>">
                <td><?= htmlspecialchars($task['Nom']) ?></td>
                <td><?= htmlspecialchars($task['Nom_Projet'] ?? '-') ?></td>
                <td><?= htmlspecialchars($task['Prenom'] . ' ' . $task['Nom_Personnel']) ?></td>
                <td><?= $task['Date_debut'] ?? '-' ?></td>
                <td><?= $task['Date_fin'] ?? '-' ?></td>
                <td><?= $task['Effort'] ?></td>
                <td>
                    <span class="status <?= str_replace(' ', '-', $task['Statut']) ?>">
                        <?= $task['Statut'] ?>
                    </span>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script src="/js/tasks/tasks-done-by-personnel/export-tasks-done-by-personnel.js" defer></script>
<script src="/js/tasks/tasks-done-by-personnel/filtre-personnel-statut-tasks-done-by-p.js" defer></script>

</body>
</html>