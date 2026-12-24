<h1>Mot de passe oublié</h1>

<div class="form">

<?php if ($session->get('error')): ?>
    <div class="erreur"><?= $session->get('error') ?></div>
<?php endif; ?>

<?php if ($session->get('success')): ?>
    <div class="succes"><?= $session->get('success') ?></div>
<?php endif; ?>

<form method="post" action="/forgot-password">

    <input type="email" class="list-card" name="email" placeholder="Votre email" required />

    <button class="submit-button" type="submit">Envoyer le lien</button>

    <p style="margin-top: 10px;">
        <a href="/connexion">Retour à la connexion</a>
    </p>

</form>

<?php unset($_SESSION['error'], $_SESSION['success']); ?>

</div>