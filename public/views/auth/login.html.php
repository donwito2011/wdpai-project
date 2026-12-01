<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> — Character Vault</title>
</head>
<body>
    <main>
        <header>
            <img src="" alt="Character Vault logo">
            <h1>Character Vault</h1>
            <p>D&amp;D 5e Character Companion</p>
        </header>

        <section aria-label="<?= htmlspecialchars($pageTitle) ?>">
            <label for="login">Username or Email</label>
            <input type="text" id="login" name="login" placeholder="Enter username or email">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter password">
            <button type="button">Show password</button>

            <label>
                <input type="checkbox" name="remember">
                Remember device
            </label>
            <a href="#">Forgot password?</a>

            <button type="button">Log In</button>
            <a href="#">Create Account</a>
        </section>

        <p>or</p>
        <a href="/characters">Continue as Guest</a>
    </main>

    <footer>
        <p>Character Vault • Offline storage supported</p>
    </footer>
</body>
</html>
