<section class="section auth">
    <div class="auth__card">
        <h2>Connexion</h2>
        <p class="muted">Accédez à votre dashboard et suivez vos commandes.</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert--error"><?= e((string)$error) ?></div>
        <?php endif; ?>

        <form method="post" action="index.php?r=login" class="form">
            <input type="hidden" name="csrf_token" value="<?= e(Auth::csrfToken()) ?>">

            <label class="field">
                <span>Email</span>
                <input type="email" name="email" autocomplete="email" required>
            </label>

            <label class="field">
                <span>Mot de passe</span>
                <input type="password" name="password" autocomplete="current-password" required>
            </label>

            <button class="btn btn--primary btn--full" type="submit">Se connecter</button>

            <div class="auth__bottom">
                <span class="muted">Pas de compte ?</span>
                <a class="link" href="index.php?r=register">Créer un compte</a>
            </div>
        </form>
    </div>
</section>

