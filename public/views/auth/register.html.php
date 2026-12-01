<?php $stylesheets = ['/css/views/auth.css']; ?>

<main class="auth">
    <header class="auth__header">
        <h1 class="auth__title">Character Vault</h1>
        <p class="auth__tagline">Create your account</p>
    </header>

    <form class="auth-card" method="post" action="/register" aria-label="<?= htmlspecialchars($pageTitle) ?>">
        <p class="field">
            <label class="field__label" for="username">Username</label>
            <input
                class="field__input"
                type="text"
                id="username"
                name="username"
                value="<?= htmlspecialchars($username) ?>"
                placeholder="Choose a username"
                autocomplete="username"
                required
                <?php if (isset($errors['username'])): ?>aria-invalid="true" aria-describedby="username-error"<?php endif; ?>
            >
            <?php if (isset($errors['username'])): ?>
                <span class="field__error" id="username-error"><?= htmlspecialchars($errors['username']) ?></span>
            <?php endif; ?>
        </p>

        <p class="field">
            <label class="field__label" for="email">Email</label>
            <input
                class="field__input"
                type="email"
                id="email"
                name="email"
                value="<?= htmlspecialchars($email) ?>"
                placeholder="Enter your email"
                autocomplete="email"
                required
                <?php if (isset($errors['email'])): ?>aria-invalid="true" aria-describedby="email-error"<?php endif; ?>
            >
            <?php if (isset($errors['email'])): ?>
                <span class="field__error" id="email-error"><?= htmlspecialchars($errors['email']) ?></span>
            <?php endif; ?>
        </p>

        <p class="field">
            <label class="field__label" for="password">Password</label>
            <input
                class="field__input"
                type="password"
                id="password"
                name="password"
                placeholder="At least 8 characters"
                autocomplete="new-password"
                minlength="8"
                required
                <?php if (isset($errors['password'])): ?>aria-invalid="true" aria-describedby="password-error"<?php endif; ?>
            >
            <?php if (isset($errors['password'])): ?>
                <span class="field__error" id="password-error"><?= htmlspecialchars($errors['password']) ?></span>
            <?php endif; ?>
        </p>

        <p class="field">
            <label class="field__label" for="password_confirmation">Repeat password</label>
            <input
                class="field__input"
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Repeat your password"
                autocomplete="new-password"
                required
                <?php if (isset($errors['password_confirmation'])): ?>aria-invalid="true" aria-describedby="password_confirmation-error"<?php endif; ?>
            >
            <?php if (isset($errors['password_confirmation'])): ?>
                <span class="field__error" id="password_confirmation-error"><?= htmlspecialchars($errors['password_confirmation']) ?></span>
            <?php endif; ?>
        </p>

        <button class="button button--primary" type="submit">Create Account</button>
    </form>

    <p class="auth__switch">Already have an account? <a href="/login">Log in</a></p>
</main>
