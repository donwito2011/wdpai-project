<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> — Character Vault</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="auth-page">
    <main class="auth">
        <header class="auth__header">
            <h1 class="auth__title">Character Vault</h1>
            <p class="auth__tagline">D&amp;D 5e Character Companion</p>
        </header>

        <section class="auth-card" aria-label="<?= htmlspecialchars($pageTitle) ?>">
            <p class="field">
                <label class="field__label" for="login">Username or Email</label>
                <input class="field__input" type="text" id="login" name="login" placeholder="Enter username or email">
            </p>

            <p class="field field--with-action">
                <label class="field__label" for="password">Password</label>
                <input class="field__input" type="password" id="password" name="password" placeholder="Enter password">
                <button class="field__action" type="button">Show</button>
            </p>

            <p class="auth-card__options">
                <label class="checkbox">
                    <input type="checkbox" name="remember">
                    Remember device
                </label>
                <a href="#">Forgot password?</a>
            </p>

            <button class="button button--primary" type="button">Log In</button>
            <a class="button button--secondary" href="#">Create Account</a>
        </section>

        <p class="divider divider--auth">or</p>
        <a class="button button--secondary button--pill" href="/characters">Continue as Guest →</a>
    </main>
</body>
</html>
