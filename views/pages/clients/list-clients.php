<h1>Liste des Clients</h1>

<input class="search-bar" type="text" id="globalSearchInput" placeholder="Rechercher..." autocomplete="off">
<p id="searchInfo"></p>

<?php
$i = 0;

if (empty($clients)): ?>
    <p>Aucun client trouvé.</p>

<?php else: ?>

    <div class="actions-bar">
        <button type="submit" id="openDeleteModal" class="cancel-button" disabled>
            Supprimer sélection (0)
        </button>
        <button class="confirm-button" id="openModal">
            Ajouter un nouveau client
        </button>
    </div>

    <!-- Modal d'ajout -->

    <div id="modalClient" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <h5>Ajouter un nouveau client</h5>
                <span class="close-modal" id="closeModal">&times;</span>
            </div>

            <div class="modal-body">
                <form id="formClient" method="post" action="/new-client" novalidate>

                    <div class="form-group">
                        <label>Entrez le N° SIREN</label>
                        <input type="text" name="SIREN" id="sirenInput" class="input-field" maxlength="9">
                    </div>

                    <div class="form-group hidden" id="groupNom">
                        <label>Nom de l'entreprise</label>
                        <input type="text" name="Nom" id="nomEntreprise" class="input-field">
                    </div>

                    <div class="form-group hidden" id="groupAdresse">
                        <label>Adresse de l'entreprise</label>
                        <input type="text" name="Adresse" id="adresseEntreprise" class="input-field">
                    </div><br>

                    <div class="form-group hidden" id="personne">
                        <p>Personne référente de l'entreprise</p>
                    </div><br>

                    <div class="form-group">
                        <label>Nom complet</label>
                        <input type="text" name="nom_complet" class="input-field">
                    </div>

                    <div class="form-group">
                        <label>N° de téléphone</label>
                        <input type="tel" name="telephone" class="input-field">
                    </div>

                    <div class="form-group">
                        <label>Mail</label>
                        <input type="email" name="Email_ref" class="input-field">
                    </div>

                    <button type="submit" class="btn-submit">Ajouter</button>

                </form>
            </div>
        </div>
    </div>

    <form id="deleteForm" method="post" action="/delete-client">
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
                        <button type="button" class="cancel-button" id="cancelDelete">
                            Annuler
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!--  TABLEAU -->
        <table class="table">
            <thead>
                <tr class="list">
                    <th>Sélection</th>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Adresse mail</th>
                    <th>SIREN</th>
                    <th colspan="2">Action</th>
                </tr>
            </thead>
            <tbody id="clientsList">
                <?php foreach ($clients as $client):
                    $i++;
                    ?>
                    <tr class="<?= $i % 2 === 1 ? 'pair' : 'impair' ?>"
                        data-nom="<?= htmlspecialchars($client['Nom']) ?>"
                        data-siren="<?= htmlspecialchars($client['SIREN']) ?>">


                        <td class="checkbox-cell">
                            <input type="checkbox" name="ids[]" value="<?= $client['id'] ?>">
                        </td>
                        <td class="small-number"><?= htmlspecialchars($client['id']) ?></td>
                        <td class="name"><?= htmlspecialchars($client['Nom']) ?></td>
                        <td class="Email_ref"><?= htmlspecialchars($client['Email_ref']) ?></td>
                        <td class="large-number"><?= htmlspecialchars($client['SIREN']) ?></td>
                        <td><a href="/detail-client?id=<?= $client['id'] ?>">Détail</a></td>
                        <td><a href="/update-client?id=<?= $client['id'] ?>">Modifier</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </form>

<?php endif; ?>

<script src="/js/client/siren.js" defer></script>
<script src="/js/client/deleteClient.js" defer></script>
<script src="/js/client/searchClient.js"></script>