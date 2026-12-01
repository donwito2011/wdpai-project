<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($name) ?> — <?= htmlspecialchars($pageTitle) ?></title>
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
                <li><a href="/characters">Folders &amp; Campaigns</a></li>
                <li><a href="/characters/1" aria-current="page">Active Sheet</a></li>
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
        <article>
            <header>
                <img src="" alt="<?= htmlspecialchars($name) ?> portrait">
                <p><?= htmlspecialchars($characterClass) ?> <?= (int) $level ?></p>
                <h1><?= htmlspecialchars($name) ?></h1>
                <p>Character #<?= (int) $characterId ?></p>
                <p>Battle Master</p>
                <p>Human • Neutral Good</p>

                <dl>
                    <dt>Player</dt>
                    <dd>Eli Davenport</dd>
                    <dt>Experience</dt>
                    <dd>6,800 / 14,000 XP</dd>
                    <dt>Background</dt>
                    <dd>Soldier (Veteran)</dd>
                    <dt>Campaign</dt>
                    <dd><a href="#">Curse of Strahd</a></dd>
                </dl>

                <menu>
                    <li><button type="button">Short Rest</button></li>
                    <li><button type="button">Long Rest</button></li>
                    <li><button type="button">Action Surge</button></li>
                </menu>
            </header>

            <section aria-label="Core stats">
                <dl>
                    <dt>Armor Class</dt>
                    <dd>18 <small>(Plate + Shield)</small></dd>
                    <dt>Initiative</dt>
                    <dd>+1</dd>
                    <dt>Speed</dt>
                    <dd>30 ft</dd>
                    <dt>Proficiency Bonus</dt>
                    <dd>+3</dd>
                    <dt>Passive Perception</dt>
                    <dd>14</dd>
                </dl>
            </section>

            <section>
                <h2>Ability Scores &amp; Modifiers</h2>
                <table>
                    <thead>
                        <tr><th>Ability</th><th>Modifier</th><th>Score</th></tr>
                    </thead>
                    <tbody>
                        <tr><th>STR</th><td>+4</td><td>18</td></tr>
                        <tr><th>DEX</th><td>+1</td><td>12</td></tr>
                        <tr><th>CON</th><td>+3</td><td>16</td></tr>
                        <tr><th>INT</th><td>+0</td><td>10</td></tr>
                        <tr><th>WIS</th><td>+1</td><td>13</td></tr>
                        <tr><th>CHA</th><td>-1</td><td>8</td></tr>
                    </tbody>
                </table>
            </section>

            <section>
                <h2>Saving Throws</h2>
                <p>Prof: STR, CON</p>
                <ul>
                    <li><strong>Strength</strong> +7</li>
                    <li>Dexterity +1</li>
                    <li><strong>Constitution</strong> +6</li>
                    <li>Intelligence +0</li>
                    <li>Wisdom +1</li>
                    <li>Charisma -1</li>
                </ul>
            </section>

            <section>
                <h2>Proficiencies &amp; Skills</h2>
                <p>Click row to roll</p>
                <ul>
                    <li>Acrobatics (Dex) +1</li>
                    <li>Animal Handling (Wis) +1</li>
                    <li>Arcana (Int) +0</li>
                    <li><strong>Athletics (Str)</strong> +7</li>
                    <li>Deception (Cha) -1</li>
                    <li><strong>History (Int)</strong> +3</li>
                    <li>Insight (Wis) +1</li>
                    <li><strong>Intimidation (Cha)</strong> +2</li>
                    <li><strong>Perception (Wis)</strong> +4</li>
                    <li>Stealth (Dex) +1</li>
                    <li><strong>Survival (Wis)</strong> +4</li>
                </ul>
            </section>

            <section>
                <h2>Proficiencies &amp; Languages</h2>
                <dl>
                    <dt>Armor</dt>
                    <dd>All Armor, Shields</dd>
                    <dt>Weapons</dt>
                    <dd>Simple Weapons, Martial Weapons</dd>
                    <dt>Tools</dt>
                    <dd>Dice Set, Smith's Tools</dd>
                    <dt>Languages</dt>
                    <dd>Common, Dwarvish</dd>
                </dl>
            </section>

            <section>
                <h2>Features &amp; Traits</h2>
                <p>5 Recorded</p>

                <article>
                    <h3>Second Wind</h3>
                    <p>Heal 1d10+5</p>
                    <p>Bonus action to regain 1d10 + Fighter Level (5) HP. Recharges on short or long rest.</p>
                </article>
                <article>
                    <h3>Action Surge</h3>
                    <p>1 / Rest</p>
                    <p>Take one additional action on your turn on top of regular action and possible bonus action.</p>
                </article>
                <article>
                    <h3>Fighting Style: Dueling</h3>
                    <p>Passive</p>
                    <p>+2 bonus to damage rolls when wielding a melee weapon in one hand and no other weapons.</p>
                </article>
                <article>
                    <h3>Extra Attack</h3>
                    <p>Passive</p>
                    <p>You can attack twice, instead of once, whenever you take the Attack action on your turn.</p>
                </article>
            </section>

            <section>
                <h2>Coinage &amp; Currency</h2>
                <dl>
                    <dt>CP</dt>
                    <dd>15</dd>
                    <dt>SP</dt>
                    <dd>42</dd>
                    <dt>EP</dt>
                    <dd>0</dd>
                    <dt>GP</dt>
                    <dd>138</dd>
                    <dt>PP</dt>
                    <dd>2</dd>
                </dl>
            </section>

            <section>
                <h2>Inventory &amp; Pack</h2>
                <p>Weight: 114 / 270 lbs</p>
                <table>
                    <thead>
                        <tr><th>Item</th><th>Weight</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Plate Armor (Equipped)</td><td>65 lbs</td></tr>
                        <tr><td>Steel Shield (+2 AC)</td><td>6 lbs</td></tr>
                        <tr><td>Longsword +1</td><td>3 lbs</td></tr>
                        <tr><td>Javelins (4)</td><td>8 lbs</td></tr>
                        <tr><td>Explorer's Pack (Bedroll, Rations)</td><td>25 lbs</td></tr>
                        <tr><td>Potion of Healing (x2)</td><td>1 lb</td></tr>
                        <tr><td>Tinderbox &amp; Torches (5)</td><td>6 lbs</td></tr>
                    </tbody>
                </table>
                <button type="button">Add item to pack</button>
            </section>

            <section>
                <h2>Hit Points</h2>
                <p>Stable</p>
                <p>44 / 52 Max</p>
                <meter min="0" max="52" value="44">44 / 52</meter>
                <p>Temp HP: 0</p>
                <menu>
                    <li><button type="button">-5</button></li>
                    <li><button type="button">-1</button></li>
                    <li><button type="button">+1</button></li>
                    <li><button type="button">+5</button></li>
                </menu>

                <section>
                    <h3>Hit Dice (D10)</h3>
                    <p>4 / 5</p>
                    <button type="button">Roll</button>
                </section>

                <section>
                    <h3>Death Saves</h3>
                    <p>Success: 0 / 3</p>
                    <p>Failure: 0 / 3</p>
                </section>
            </section>

            <section>
                <h2>Attacks &amp; Martial Prowess</h2>
                <p>Extra Attack (2x)</p>

                <article>
                    <h3>Longsword +1</h3>
                    <p>Melee • Versatile (1d10) • Slashing</p>
                    <dl>
                        <dt>Attack Bonus</dt>
                        <dd>+8 to hit</dd>
                        <dt>Damage</dt>
                        <dd>1d8 + 5</dd>
                    </dl>
                    <button type="button">Strike</button>
                </article>

                <article>
                    <h3>Javelin</h3>
                    <p>Thrown • Range 30/120 ft • Piercing (x4)</p>
                    <dl>
                        <dt>Attack Bonus</dt>
                        <dd>+7 to hit</dd>
                        <dt>Damage</dt>
                        <dd>1d6 + 4</dd>
                    </dl>
                    <button type="button">Throw</button>
                </article>

                <article>
                    <h3>Unarmed Strike</h3>
                    <p>Bludgeoning • +7 to hit • 5 dmg</p>
                    <button type="button">Punch</button>
                </article>
            </section>

            <section>
                <h2>Maneuvers &amp; Superiority Dice</h2>
                <p>Save DC 15 (8 + 3 + 4)</p>
                <p>Dice available: 4d8 Superiority Pool</p>

                <article>
                    <h3>Trip Attack</h3>
                    <p>Add d8 to damage. Target must succeed STR save or fall prone.</p>
                    <button type="button">Use</button>
                </article>
                <article>
                    <h3>Riposte</h3>
                    <p>When hostile creature misses melee attack, use reaction to strike.</p>
                    <button type="button">Use</button>
                </article>
                <article>
                    <h3>Menacing Attack</h3>
                    <p>Add d8 to damage. Target must pass WIS save or be frightened.</p>
                    <button type="button">Use</button>
                </article>
            </section>
        </article>
    </main>

    <footer>
        <section aria-label="Dice roller">
            <h2>Log Feed</h2>
            <output>Ready for your roll, commander.</output>
            <menu>
                <li><button type="button">D4</button></li>
                <li><button type="button">D6</button></li>
                <li><button type="button">D8</button></li>
                <li><button type="button">D10</button></li>
                <li><button type="button">D12</button></li>
                <li><button type="button">D20</button></li>
                <li><button type="button">D%</button></li>
            </menu>
        </section>
    </footer>
</body>
</html>
