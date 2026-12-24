<h1>Réinitialiser le mot de passe</h1>

<div class="form">

<?php if ($session->get('error')): ?>
    <div class="erreur"><?= $session->get('error') ?></div>
<?php endif; ?>

<?php if ($session->get('success')): ?>
    <div class="succes"><?= $session->get('success') ?></div>
<?php endif; ?>

<form method="post" action="/reset-password">

    <!-- Token caché -->
    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

    <input type="password" class="list-card" name="new_password" placeholder="Nouveau mot de passe" required />

    <input type="password" class="list-card" name="confirm_password" placeholder="Confirmer le mot de passe" required />

    <button class="submit-button" type="submit">Réinitialiser</button>

    <p style="margin-top: 10px;">
        <a href="/connexion">Retour à la connexion</a>
    </p>

</form>

<?php unset($_SESSION['error'], $_SESSION['success']); ?>

</div>