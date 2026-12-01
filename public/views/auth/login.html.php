<?php $stylesheets = ['/css/views/auth.css']; ?>

<main class="auth">
    <header class="auth__header">
        <h1 class="auth__title">Character Vault</h1>
        <p class="auth__tagline">D&amp;D 5e Character Companion</p>
    </header>

    <form class="auth-card" method="post" action="/login" aria-label="<?= htmlspecialchars($pageTitle) ?>">
        <p class="field">
            <label class="field__label" for="login">Username or Email</label>
            <input
                class="field__input"
                type="text"
                id="login"
                name="login"
                value="<?= htmlspecialchars($login) ?>"
                placeholder="Enter username or email"
                autocomplete="username"
                required
                <?php if (isset($errors['login'])): ?>aria-invalid="true" aria-describedby="login-error"<?php endif; ?>
            >
            <?php if (isset($errors['login'])): ?>
                <span class="field__error" id="login-error"><?= htmlspecialchars($errors['login']) ?></span>
            <?php endif; ?>
        </p>

        <p class="field field--with-action">
            <label class="field__label" for="password">Password</label>
            <input
                class="field__input"
                type="password"
                id="password"
                name="password"
                placeholder="Enter password"
                autocomplete="current-password"
                required
                <?php if (isset($errors['password'])): ?>aria-invalid="true" aria-describedby="password-error"<?php endif; ?>
            >
            <button class="field__action" type="button">Show</button>
            <?php if (isset($errors['password'])): ?>
                <span class="field__error" id="password-error"><?= htmlspecialchars($errors['password']) ?></span>
            <?php endif; ?>
        </p>

        <p class="auth-card__options">
            <label class="checkbox">
                <input type="checkbox" name="remember">
                Remember device
            </label>
            <a href="#">Forgot password?</a>
        </p>

        <button class="button button--primary" type="submit">Log In</button>
        <a class="button button--secondary" href="/register">Create Account</a>
    </form>

    <p class="divider divider--auth">or</p>
    <a class="button button--secondary button--pill" href="/characters">Continue as Guest →</a>
</main>
