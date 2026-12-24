<?php
$errors = $errors ?? [];
$success ??= '';
?>

<?php if($success): ?>
    
    <h1><?= $success ?></h1>
<?php endif; ?>


<button class="btn-random" id="openModal">
    Ajouter un nouveau client
</button>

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
                    <input type="email" name="email" class="input-field">
                </div>

                <button type="submit" class="btn-submit">Ajouter</button>

            </form>
        </div>
    </div>
</div>

<script src="/js//client/siren.js" defer></script>