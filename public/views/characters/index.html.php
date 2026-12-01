<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> — Character Vault</title>
</head>
<body>
    <aside>
        <header>
            <a href="/">Character Vault</a>
            <p>Tome &amp; Ledger System</p>
        </header>

        <nav aria-label="Codex navigation">
            <h2>Codex Navigation</h2>
            <ul>
                <li><a href="/characters" aria-current="page">Folders &amp; Campaigns</a></li>
                <li><a href="/characters/1">Active Sheet</a></li>
                <li><a href="/characters/create">Create Character</a></li>
                <li><a href="/spells">Spells &amp; Grimoire</a></li>
                <li><a href="/settings">Vault Settings</a></li>
            </ul>
        </nav>

        <section>
            <h2>Active Campaigns</h2>
            <button type="button">Add campaign</button>
            <ul>
                <li><a href="#">Curse of Strahd</a> <small>Lv 8</small></li>
                <li><a href="#">Phandelver Below</a> <small>Lv 4</small></li>
                <li><a href="#">One-Shot Archives</a> <small>3 Sheets</small></li>
            </ul>
        </section>

        <footer>
            <p>Dungeon Master Eli</p>
            <p>Sync Status: Live</p>
            <a href="/logout">Log out</a>
        </footer>
    </aside>

    <header>
        <nav aria-label="Breadcrumb">
            <ol>
                <li><a href="/characters">The Tome</a></li>
                <li aria-current="page">Ledger Workspace</li>
            </ol>
        </nav>
        <button type="button">Roll Dice (D20)</button>
        <search>
            <form action="/search" method="get">
                <label for="search">Search archives</label>
                <input type="search" id="search" name="q" placeholder="Search archives...">
            </form>
        </search>
        <a href="/profile">Profile</a>
    </header>

    <main>
        <h1><?= htmlspecialchars($pageTitle) ?></h1>

        <section aria-labelledby="directory-heading">
            <header>
                <h2 id="directory-heading">Campaign Directory</h2>
                <p>Archival Volumes</p>
                <button type="button">Collapse panel</button>
            </header>

            <menu>
                <li><button type="button">+ Campaign</button></li>
                <li><button type="button">+ Folder</button></li>
            </menu>

            <section>
                <h3>Campaign Trees</h3>
                <p>4 Nodes</p>
                <ul>
                    <li>
                        <details open>
                            <summary>Curse of Strahd <small>Active</small> <small>2</small></summary>
                            <ul>
                                <li><a href="/characters/2">Aeloria Vane</a> <small>L5 Wiz</small></li>
                                <li><a href="/characters/3">Kaelen Voss</a> <small>L5 Pal</small></li>
                            </ul>
                        </details>
                    </li>
                    <li>
                        <details>
                            <summary>Waterdeep: Dragon Heist <small>Bi-weekly</small> <small>1</small></summary>
                        </details>
                    </li>
                    <li>
                        <details>
                            <summary>One-Shots &amp; Graveyard <small>3 Sheets</small></summary>
                        </details>
                    </li>
                    <li>
                        <details>
                            <summary>Unorganized Drafts <small>1 Draft</small></summary>
                        </details>
                    </li>
                </ul>
            </section>

            <section>
                <h3>Codex Quota</h3>
                <p>6 of 20 Grimoires</p>
                <meter min="0" max="20" value="6">6 / 20</meter>
                <p>Automatic sync enabled with cloud tabletop ledger.</p>
            </section>

            <section>
                <h3>Session Log Dispatch</h3>
                <article>
                    <h4>Act III: The Amber Temple</h4>
                    <p><time>3d ago</time></p>
                    <p>Aeloria attained knowledge of flame glyphs while Kaelen resisted whispers from the sarcophagus.</p>
                </article>
            </section>
        </section>

        <section aria-labelledby="campaign-heading">
            <search>
                <form action="/characters" method="get">
                    <label for="character-search">Search characters</label>
                    <input type="search" id="character-search" name="q" placeholder="Search characters...">
                </form>
            </search>

            <nav aria-label="Character filter">
                <ul>
                    <li><a href="/characters" aria-current="page">All</a></li>
                    <li><a href="/characters?status=active">Active</a></li>
                    <li><a href="/characters?status=archived">Archived</a></li>
                    <li><a href="/characters?status=drafts">Drafts</a></li>
                </ul>
            </nav>

            <a href="/characters/create">+ New Character</a>

            <header>
                <p>Campaign Active</p>
                <p>Weekly Friday, 19:30 EST</p>
                <h2 id="campaign-heading">Curse of Strahd</h2>
                <p>Barovia, Valley of Shadows. The party has entered the...</p>
                <p>Next game session: <time datetime="10-24">Oct 24</time> • 4 days remaining</p>
                <menu>
                    <li><button type="button">Campaign notes</button></li>
                    <li><button type="button">Share</button></li>
                    <li><button type="button">Campaign settings</button></li>
                </menu>
            </header>

            <aside>
                <h3>Add another adventurer to Curse of Strahd</h3>
                <p>Import standard JSON 5e statblock, roll from point buy, or duplicate an existing template.</p>
                <a href="/characters/create">Create Entry</a>
            </aside>
        </section>
    </main>
</body>
</html>
