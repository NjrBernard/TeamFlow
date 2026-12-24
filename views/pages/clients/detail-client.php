<?php
$client = $client ?? null;
$projects = $projects ?? [];
$i = 0;
?>

<h1>Détail du client <?= $client ? '#' . $client['id'] . ' ' . htmlspecialchars($client['Nom']) : 'Inconnu' ?></h1>

<?php if (!$client): ?>
    <div class="error-message">
        <p>❌ Aucun client trouvé avec cet identifiant.</p>
        <a href="/list-clients" class="cancel-button">Retour à la liste des clients</a>
    </div>
<?php else: ?>

    <div class="card">
        <h2>Informations du client</h2>
        
        <p><strong>SIREN :</strong> <?= htmlspecialchars($client['SIREN']) ?></p>
        <p><strong>Adresse :</strong> <?= htmlspecialchars($client['Adresse']) ?></p>

        <hr>

        <h3>Contact</h3>
        <p><strong>Nom du contact :</strong> <?= htmlspecialchars($client['Prenom_ref'] . ' ' . $client['Nom_ref']) ?></p>
        <p><strong>Téléphone :</strong> <?= htmlspecialchars($client['Tel_ref']) ?></p>
        <p><strong>Email :</strong> <a href="mailto:<?= htmlspecialchars($client['Email_ref']) ?>"><?= htmlspecialchars($client['Email_ref']) ?></a></p>
    </div>

    <h2>Projets du client (<?= count($projects) ?>)</h2>

    <?php if (empty($projects)): ?>
        <p>📋 Aucun projet rattaché à ce client pour le moment.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr class="list">
                    <th>ID</th>
                    <th>Nom du projet</th>
                    <th>Date début</th>
                    <th>Date fin</th>
                    <th>Statut</th>
                    <th>Effort estimé</th>
                    <th>Effort réel</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($projects as $project):
                    $i++; ?>
                    <tr class="<?= $i % 2 === 1 ? 'pair' : 'impair' ?>">
                        <td class="small-number"><?= htmlspecialchars($project['id']) ?></td>
                        <td class="name"><?= htmlspecialchars($project['Nom']) ?></td>
                        <td class="date"><?= htmlspecialchars($project['Date_debut'] ?? '-') ?></td>
                        <td class="date"><?= htmlspecialchars($project['Date_fin'] ?? '-') ?></td>
                        <td class="date"><?= htmlspecialchars($project['Statut']) ?></td>
                        <td class="small-number"><?= htmlspecialchars($project['Effort_estime'] ?? 0) ?> j</td>
                        <td class="small-number"><?= htmlspecialchars($project['Effort_reel'] ?? 0) ?> j</td>
                        <td><a href="/detail-project?id=<?= $project['id'] ?>">Détails</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="form-actions">
        <a href="/list-clients" class="cancel-button">Retour à la liste</a>
        <a href="/update-client?id=<?= $client['id'] ?>" class="submit-button">Modifier ce client</a>
    </div>

<?php endif; ?>