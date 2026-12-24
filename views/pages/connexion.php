<h1>Connexion</h1>

<div class="form">
    <form method="post" action="/connexion">
        <input type="text" class="list-card" name="username" placeholder="Email" value="<?= htmlspecialchars($username ?? '') ?>" />
        <?php if (!empty($errors['username'])): ?><small><?= $errors['username'] ?></small><?php endif; ?>

        <input type="password" class="list-card" name="password" placeholder="Mot de passe" />
        <?php if (!empty($errors['password'])): ?><small><?= htmlspecialchars($errors['password']) ?></small><?php endif; ?>
        <?php if (!empty($errors['general'])): ?>
            <small><?= htmlspecialchars($errors['general']) ?></small><?php endif; ?>

        <button class="submit-button" type="submit">Se connecter</button>

        <p>
            <a href="/forgot-password">Mot de passe oublié ?</a>
        </p>


    </form>
</div>