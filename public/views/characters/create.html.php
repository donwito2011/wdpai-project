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
        <header>
            <p>Step 3 of 5</p>
            <h1>Ability Scores</h1>
            <p>Fighter Archetype</p>
            <ol>
                <li>Identity</li>
                <li>Origin</li>
                <li aria-current="step">Abilities</li>
                <li>Gear</li>
                <li>Seal</li>
            </ol>
        </header>

        <section aria-label="Character blueprint">
            <img src="" alt="Character blueprint">
            <p>Kaelen Vance • Human Fighter • Soldier Background</p>
        </section>

        <section>
            <h2>Allocation Method</h2>
            <fieldset>
                <legend>Method</legend>
                <label><input type="radio" name="method" value="standard" checked> Standard</label>
                <label><input type="radio" name="method" value="point-buy"> Point Buy</label>
                <label><input type="radio" name="method" value="roll"> Roll 4d6</label>
            </fieldset>
            <p>Standard pool: 15, 14, 13, 12, 10, 8. Human heritage adds +1 CON.</p>
        </section>

        <aside>
            <h2>Class Recommendation</h2>
            <p>Fighters excel with peak <strong>Strength</strong> and durable <strong>Constitution</strong>.</p>
        </aside>

        <section>
            <h2>Ability Scores</h2>
            <ul>
                <li><label>Strength <input type="number" name="str" value="15"></label> Mod +2</li>
                <li><label>Constitution <input type="number" name="con" value="15"></label> Mod +2</li>
                <li><label>Dexterity <input type="number" name="dex" value="13"></label> Mod +1</li>
                <li><label>Wisdom <input type="number" name="wis" value="12"></label> Mod +1</li>
                <li><label>Intelligence <input type="number" name="int" value="10"></label> Mod +0</li>
                <li><label>Charisma <input type="number" name="cha" value="8"></label> Mod -1</li>
            </ul>
        </section>

        <section>
            <h2>Summary</h2>
            <dl>
                <dt>Passive Perception</dt>
                <dd>11</dd>
                <dt>Hit Die Estimate</dt>
                <dd>12 HP</dd>
            </dl>
        </section>

        <nav aria-label="Builder steps">
            <a href="#">Back</a>
            <a href="#">Next: Equipment</a>
        </nav>
    </main>
</body>
</html>
