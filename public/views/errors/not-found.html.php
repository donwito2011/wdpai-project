<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> — Character Vault</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="error-page">
    <main class="error">
        <p class="error__code">Error 404</p>
        <h1 class="error__title"><?= htmlspecialchars($pageTitle) ?></h1>
        <p class="error__text">This page got lost somewhere in the archives. Check the address or head back to familiar ground.</p>

        <nav class="error__actions" aria-label="Error page navigation">
            <a class="button button--primary" href="/">Back to home</a>
            <a class="button button--secondary" href="/characters">Your characters</a>
        </nav>
    </main>
</body>
</html>
