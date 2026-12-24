<h1>Personnel disponible</h1>

<?php
$i = 0;

if (empty($persons)): ?>
    <p>Aucune personne disponible.</p>
<?php else: ?>

        <table>
            <tr class="list">
                <th>Sélection</th>
                <th>ID</th>
                <th>Nom</th>
                <th>TJM</th>
            </tr>
            <?php foreach ($persons as $person): ?>
                <tr class="<? if ($i % 2 === 1)
                    echo "pair";
                else
                    echo "impair" ?>">

                    <td class="checkbox-cell">
                            <input type="checkbox" name="ids[]" value="<?= $person['id'] ?>">
                        </td>
                    <td class="small-number"><?= (int) $person['id'] ?></td>
                    <td class="small-name"><?= htmlspecialchars($person['Prenom']) . ' ' . htmlspecialchars($person['Nom']) ?>
                    </td>
                    <td class="large-number"><?= htmlspecialchars($person['TJM']) ?></td>
                </tr>
                <?php $i++; endforeach; ?>


        <?php endif; ?>
    </table>


