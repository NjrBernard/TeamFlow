<?php if (isset($equipe) && $equipe): ?>
    <!-- En-tête -->
    <div>
        <h1><?= htmlspecialchars($equipe['Nom']) ?></h1>
        <h3>
            Recruteur/Placeur : <?= htmlspecialchars($recruteurPlaceur['Prenom'] . ' ' . $recruteurPlaceur['Nom']) ?>
        </h3>
        <?php if ($recruteurPlaceur): ?>
            <h3></h3>
        <?php else: ?>
            <h3>Aucun recruteur/placeur assigné</h3>
        <?php endif; ?>

        <?php if (!empty($equipe['Description'])): ?>
            <p><?= nl2br(htmlspecialchars($equipe['Description'])) ?></p>
        <?php endif; ?>
    </div>

    <!-- 🔹 WRAPPER POUR LES DEUX TABLEAUX -->
    <div>

            <!-- Collaborateurs -->
    <div>
        <h2>Collaborateurs de l'équipe</h2>
        
        <?php
        // 🔹 FILTRER UNIQUEMENT LES COLLABORATEURS
        $collaborateurs = array_filter($membres, function($membre) {
            return $membre['Role'] === 'Collaborateur';
        });
        ?>

        <?php if (empty($collaborateurs)): ?>
            <p>Aucun collaborateur dans cette équipe.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr class="list">
                        <th>Nom complet</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 0;
                    foreach ($collaborateurs as $collaborateur):
                        $i++; ?>
                        <tr class="<?= $i % 2 === 1 ? 'pair' : 'impair' ?>">
                            <td><strong><?= htmlspecialchars($collaborateur['Prenom'] . ' ' . $collaborateur['Nom']) ?></strong></td>
                            <td><?= htmlspecialchars($collaborateur['Email'] ?? 'N/A') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p><strong>Total :</strong> <?= count($collaborateurs) ?> collaborateur<?= count($collaborateurs) > 1 ? 's' : '' ?></p>
        <?php endif; ?>
    </div>

        <!-- Projets -->
        <div>
            <h2>Projets affectés à cette équipe</h2>
            <?php if (empty($projets)): ?>
                <p>Aucun projet affecté à cette équipe.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr class="list">
                            <th>Nom du projet</th>
                            <th>Client</th>
                            <th>Date début</th>
                            <th>Date fin</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        foreach ($projets as $projet):
                            $i++; ?>
                            <tr class="<?= $i % 2 === 1 ? 'pair' : 'impair' ?>">
                                <td><?= htmlspecialchars($projet['Nom']) ?></td>
                                <td><?= htmlspecialchars($projet['client_nom'] ?? 'N/A') ?></td>
                                <td><?= $projet['Date_debut'] ? date('d/m/Y', strtotime($projet['Date_debut'])) : 'N/A' ?></td>
                                <td><?= $projet['Date_fin'] ? date('d/m/Y', strtotime($projet['Date_fin'])) : 'N/A' ?></td>
                                <td><span><?= htmlspecialchars($projet['Statut']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p><strong>Total :</strong> <?= count($projets) ?> projet<?= count($projets) > 1 ? 's' : '' ?></p>
            <?php endif; ?>
        </div>

    </div> <!-- 🔹 FIN DU WRAPPER -->

    <!-- Actions -->
    <div class="form-actions">
        <a href="/list-equipes" class="cancel-button">Retour à la liste</a>
        <a href="/update-equipe?id=<?= $equipe['id'] ?>" class="submit-button">Modifier cette équipe</a>
    </div>

<?php endif; ?>