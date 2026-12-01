<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> — Character Vault</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="app">
    <?php require __DIR__ . '/../partials/sidebar.html.php'; ?>

    <main class="app__content">
        <h1><?= htmlspecialchars($pageTitle) ?></h1>

        <section aria-label="Profile">
            <img src="" alt="Profile picture">
            <h2><?= htmlspecialchars($username) ?></h2>
            <p><?= htmlspecialchars($email) ?></p>
            <button type="button">Edit profile</button>
        </section>

        <section>
            <h2>Interface &amp; Rolls</h2>

            <fieldset>
                <legend>Appearance Theme</legend>
                <label><input type="radio" name="theme" value="light"> Light</label>
                <label><input type="radio" name="theme" value="dark"> Dark</label>
                <label><input type="radio" name="theme" value="system" checked> System</label>
            </fieldset>

            <label>
                <input type="checkbox" name="compact-view">
                Compact Sheet View
            </label>
            <p>Dense numerical ledgers instead of card spreads.</p>

            <label>
                <input type="checkbox" name="dice-animations" checked>
                Dice Roll Animations
            </label>
            <p>Simulate 3D physical polyhedrals over quick ledger results.</p>

            <label>
                <input type="checkbox" name="auto-modifiers" checked>
                Auto-Calculate Modifiers
            </label>
            <p>Dynamically recompute skills &amp; saves upon ability shifts.</p>
        </section>

        <section>
            <h2>Compendium &amp; Rules</h2>

            <label for="ruleset">Active Ruleset</label>
            <select id="ruleset" name="ruleset">
                <option>D&amp;D 5e SRD 5.1 (Standard Open Game)</option>
            </select>

            <a href="#">Manage Homebrew &amp; Expansions</a>
            <p>3 active tomes &amp; 14 custom spells</p>
        </section>

        <section>
            <h2>Data &amp; Vault</h2>
            <p>Synced 2m ago</p>
            <p>Offline Storage Footprint: 12.4 MB</p>
            <button type="button">Export All Characters (JSON / PDF)</button>
        </section>

        <section>
            <h2>Account</h2>
            <a href="/logout">Log Out</a>
            <button type="button">Delete Account</button>
        </section>
    </main>

    <footer>
        <p>Character Vault v1.0</p>
    </footer>
</body>
</html>
