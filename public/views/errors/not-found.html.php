<?php $stylesheets = ['/css/views/error.css']; ?>

<main class="error">
    <p class="error__code">Error 404</p>
    <h1 class="error__title"><?= htmlspecialchars($pageTitle) ?></h1>
    <p class="error__text">This page got lost somewhere in the archives. Check the address or head back to familiar ground.</p>

    <nav class="error__actions" aria-label="Error page navigation">
        <a class="button button--primary" href="/characters">Your characters</a>
        <a class="button button--secondary" href="/login">Log in</a>
    </nav>
</main>
