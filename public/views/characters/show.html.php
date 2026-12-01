<?php $stylesheets = ['/css/views/characters.css']; ?>

<article class="sheet">
    <header class="sheet__header">
        <div class="sheet__identity">
            <p class="sheet__badge"><?= htmlspecialchars($characterClass) ?> <?= (int) $level ?></p>
            <h1 class="sheet__name"><?= htmlspecialchars($name) ?></h1>
            <p class="sheet__subtitle">Battle Master • Human • Neutral Good</p>
        </div>

        <dl class="sheet__meta">
            <div>
                <dt>Player</dt>
                <dd>Eli Davenport</dd>
            </div>
            <div>
                <dt>Experience</dt>
                <dd>6,800 / 14,000 XP</dd>
            </div>
            <div>
                <dt>Background</dt>
                <dd>Soldier (Veteran)</dd>
            </div>
            <div>
                <dt>Campaign</dt>
                <dd><a href="#">Curse of Strahd</a></dd>
            </div>
        </dl>

        <menu class="sheet__actions">
            <li><button class="button button--secondary button--small" type="button"><svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#hourglass"></use></svg> Short Rest</button></li>
            <li><button class="button button--secondary button--small" type="button"><svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#moon"></use></svg> Long Rest</button></li>
        </menu>
    </header>

    <section class="sheet__stats" aria-label="Core stats">
        <dl class="stats">
            <div class="stat">
                <dt class="stat__label"><svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#shield"></use></svg> Armor Class</dt>
                <dd class="stat__value">18 <small class="stat__note">Plate + Shield</small></dd>
            </div>
            <div class="stat">
                <dt class="stat__label"><svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#zap"></use></svg> Initiative</dt>
                <dd class="stat__value">+1</dd>
            </div>
            <div class="stat">
                <dt class="stat__label"><svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#footprints"></use></svg> Speed</dt>
                <dd class="stat__value">30 <small class="stat__note">ft</small></dd>
            </div>
            <div class="stat">
                <dt class="stat__label"><svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#award"></use></svg> Proficiency Bonus</dt>
                <dd class="stat__value stat__value--accent">+3</dd>
            </div>
            <div class="stat">
                <dt class="stat__label"><svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#eye"></use></svg> Passive Perception</dt>
                <dd class="stat__value">14</dd>
            </div>
        </dl>
    </section>

    <div class="sheet__columns">
        <div class="sheet__column">
            <section class="panel">
                <h2 class="panel__title">Ability Scores &amp; Modifiers</h2>
                <dl class="abilities">
                    <div class="ability">
                        <dt class="ability__name">STR</dt>
                        <dd class="ability__mod">+4</dd>
                        <dd class="ability__score">18</dd>
                    </div>
                    <div class="ability">
                        <dt class="ability__name">DEX</dt>
                        <dd class="ability__mod">+1</dd>
                        <dd class="ability__score">12</dd>
                    </div>
                    <div class="ability">
                        <dt class="ability__name">CON</dt>
                        <dd class="ability__mod">+3</dd>
                        <dd class="ability__score">16</dd>
                    </div>
                    <div class="ability">
                        <dt class="ability__name">INT</dt>
                        <dd class="ability__mod">+0</dd>
                        <dd class="ability__score">10</dd>
                    </div>
                    <div class="ability">
                        <dt class="ability__name">WIS</dt>
                        <dd class="ability__mod">+1</dd>
                        <dd class="ability__score">13</dd>
                    </div>
                    <div class="ability">
                        <dt class="ability__name">CHA</dt>
                        <dd class="ability__mod">-1</dd>
                        <dd class="ability__score">8</dd>
                    </div>
                </dl>
            </section>

            <section class="panel">
                <header class="panel__header">
                    <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#shield-check"></use></svg> Saving Throws</h2>
                    <p class="panel__meta">Prof: STR, CON</p>
                </header>
                <ul class="check-list">
                    <li class="check-list__item check-list__item--proficient"><span>Strength</span> <span>+7</span></li>
                    <li class="check-list__item"><span>Dexterity</span> <span>+1</span></li>
                    <li class="check-list__item check-list__item--proficient"><span>Constitution</span> <span>+6</span></li>
                    <li class="check-list__item"><span>Intelligence</span> <span>+0</span></li>
                    <li class="check-list__item"><span>Wisdom</span> <span>+1</span></li>
                    <li class="check-list__item"><span>Charisma</span> <span>-1</span></li>
                </ul>
            </section>

            <section class="panel">
                <header class="panel__header">
                    <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#list-checks"></use></svg> Proficiencies &amp; Skills</h2>
                    <p class="panel__meta">Click row to roll</p>
                </header>
                <ul class="check-list">
                    <li class="check-list__item"><span>Acrobatics (Dex)</span> <span>+1</span></li>
                    <li class="check-list__item"><span>Animal Handling (Wis)</span> <span>+1</span></li>
                    <li class="check-list__item"><span>Arcana (Int)</span> <span>+0</span></li>
                    <li class="check-list__item check-list__item--proficient"><span>Athletics (Str)</span> <span>+7</span></li>
                    <li class="check-list__item"><span>Deception (Cha)</span> <span>-1</span></li>
                    <li class="check-list__item check-list__item--proficient"><span>History (Int)</span> <span>+3</span></li>
                    <li class="check-list__item"><span>Insight (Wis)</span> <span>+1</span></li>
                    <li class="check-list__item check-list__item--proficient"><span>Intimidation (Cha)</span> <span>+2</span></li>
                    <li class="check-list__item check-list__item--proficient"><span>Perception (Wis)</span> <span>+4</span></li>
                    <li class="check-list__item"><span>Stealth (Dex)</span> <span>+1</span></li>
                    <li class="check-list__item check-list__item--proficient"><span>Survival (Wis)</span> <span>+4</span></li>
                </ul>
            </section>

            <section class="panel">
                <h2 class="panel__title">Proficiencies &amp; Languages</h2>
                <dl class="def-list">
                    <div>
                        <dt>Armor</dt>
                        <dd>All Armor, Shields</dd>
                    </div>
                    <div>
                        <dt>Weapons</dt>
                        <dd>Simple Weapons, Martial Weapons</dd>
                    </div>
                    <div>
                        <dt>Tools</dt>
                        <dd>Dice Set, Smith's Tools</dd>
                    </div>
                    <div>
                        <dt>Languages</dt>
                        <dd>Common, Dwarvish</dd>
                    </div>
                </dl>
            </section>

            <section class="panel">
                <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#scroll-text"></use></svg> Features &amp; Traits</h2>

                <article class="entry">
                    <header class="entry__header">
                        <h3 class="entry__title">Fighting Style: Dueling</h3>
                        <p class="entry__tag">Passive</p>
                    </header>
                    <p class="entry__text">+2 bonus to damage rolls when wielding a melee weapon in one hand and no other weapons.</p>
                </article>
                <article class="entry">
                    <header class="entry__header">
                        <h3 class="entry__title">Extra Attack</h3>
                        <p class="entry__tag">Passive</p>
                    </header>
                    <p class="entry__text">You can attack twice, instead of once, whenever you take the Attack action on your turn.</p>
                </article>
            </section>

            <section class="panel">
                <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#coins"></use></svg> Coinage &amp; Currency</h2>
                <dl class="coins">
                    <div class="coin">
                        <dt class="coin__name">CP</dt>
                        <dd class="coin__amount">15</dd>
                    </div>
                    <div class="coin">
                        <dt class="coin__name">SP</dt>
                        <dd class="coin__amount">42</dd>
                    </div>
                    <div class="coin">
                        <dt class="coin__name">EP</dt>
                        <dd class="coin__amount">0</dd>
                    </div>
                    <div class="coin coin--accent">
                        <dt class="coin__name">GP</dt>
                        <dd class="coin__amount">138</dd>
                    </div>
                    <div class="coin">
                        <dt class="coin__name">PP</dt>
                        <dd class="coin__amount">2</dd>
                    </div>
                </dl>
            </section>

            <section class="panel">
                <header class="panel__header">
                    <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#backpack"></use></svg> Inventory &amp; Pack</h2>
                    <p class="panel__meta">Weight: 114 / 270 lbs</p>
                </header>
                <table class="inventory">
                    <thead>
                        <tr><th scope="col">Item</th><th scope="col">Weight</th></tr>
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
                <button class="button button--secondary button--small" type="button"><svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#plus"></use></svg> Add item to pack</button>
            </section>
        </div>

        <div class="sheet__column">
            <section class="panel hp">
                <header class="panel__header">
                    <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#heart"></use></svg> Hit Points</h2>
                    <p class="panel__meta hp__status">Stable</p>
                </header>

                <div class="hp__current">
                    <p class="hp__value"><span class="hp__number">44</span> / 52 Max</p>
                    <p class="hp__temp">Temp HP <strong>0</strong></p>
                </div>
                <meter class="hp__bar" min="0" max="52" low="15" high="35" optimum="52" value="44">44 / 52</meter>

                <menu class="hp__adjust" aria-label="Adjust hit points">
                    <li><button class="button button--secondary button--small" type="button" aria-label="Take 5 damage">-5</button></li>
                    <li><button class="button button--secondary button--small" type="button" aria-label="Take 1 damage">-1</button></li>
                    <li><button class="button button--secondary button--small" type="button" aria-label="Heal 1">+1</button></li>
                    <li><button class="button button--secondary button--small" type="button" aria-label="Heal 5">+5</button></li>
                </menu>

                <div class="hp__boxes">
                    <section class="hp__box">
                        <h3 class="hp__box-title">Hit Dice (D10)</h3>
                        <p class="hp__box-value">4 / 5</p>
                        <button class="button button--secondary button--small" type="button">Roll</button>
                    </section>

                    <section class="hp__box">
                        <h3 class="hp__box-title">Death Saves</h3>
                        <p class="hp__box-line">Success: 0 / 3</p>
                        <p class="hp__box-line">Failure: 0 / 3</p>
                    </section>
                </div>
            </section>

            <section class="panel">
                <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#swords"></use></svg> Attacks</h2>

                <article class="entry">
                    <header class="entry__header">
                        <h3 class="entry__title">Longsword +1</h3>
                        <button class="button button--primary button--small" type="button">Strike</button>
                    </header>
                    <p class="entry__text">Melee • Versatile (1d10) • Slashing</p>
                    <dl class="attack-stats">
                        <div>
                            <dt>Attack Bonus</dt>
                            <dd>+8 to hit</dd>
                        </div>
                        <div>
                            <dt>Damage</dt>
                            <dd>1d8 + 5</dd>
                        </div>
                    </dl>
                </article>

                <article class="entry">
                    <header class="entry__header">
                        <h3 class="entry__title">Javelin</h3>
                        <button class="button button--primary button--small" type="button">Throw</button>
                    </header>
                    <p class="entry__text">Thrown • Range 30/120 ft • Piercing (x4)</p>
                    <dl class="attack-stats">
                        <div>
                            <dt>Attack Bonus</dt>
                            <dd>+7 to hit</dd>
                        </div>
                        <div>
                            <dt>Damage</dt>
                            <dd>1d6 + 4</dd>
                        </div>
                    </dl>
                </article>

                <article class="entry">
                    <header class="entry__header">
                        <h3 class="entry__title">Unarmed Strike</h3>
                        <button class="button button--secondary button--small" type="button">Punch</button>
                    </header>
                    <p class="entry__text">Bludgeoning • +7 to hit • 5 dmg</p>
                </article>
            </section>

            <section class="panel">
                <header class="panel__header">
                    <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#sparkles"></use></svg> Special Abilities</h2>
                    <p class="panel__meta">Limited uses</p>
                </header>

                <article class="entry">
                    <header class="entry__header">
                        <h3 class="entry__title">Second Wind</h3>
                        <button class="button button--secondary button--small" type="button">Use</button>
                    </header>
                    <p class="entry__text">Bonus action: regain 1d10 + 5 hit points.</p>
                    <p class="entry__uses">Uses <strong>1 / 1</strong> • recharges on short rest</p>
                </article>
                <article class="entry">
                    <header class="entry__header">
                        <h3 class="entry__title">Lucky</h3>
                        <button class="button button--secondary button--small" type="button">Use</button>
                    </header>
                    <p class="entry__text">Reroll an attack roll, ability check or saving throw.</p>
                    <p class="entry__uses">Uses <strong>2 / 3</strong> • recharges on long rest</p>
                </article>
                <article class="entry">
                    <header class="entry__header">
                        <h3 class="entry__title">Heroic Inspiration</h3>
                        <button class="button button--secondary button--small" type="button">Use</button>
                    </header>
                    <p class="entry__text">Gain advantage on one roll of your choice.</p>
                    <p class="entry__uses">Uses <strong>0 / 1</strong> • granted by the Game Master</p>
                </article>
            </section>
        </div>
    </div>

    <footer class="dice-bar" aria-labelledby="dice-bar-title">
        <h2 class="dice-bar__title" id="dice-bar-title"><svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#dices"></use></svg> Dice</h2>
        <menu class="dice-bar__dice">
            <li><button class="button button--secondary button--small" type="button">D4</button></li>
            <li><button class="button button--secondary button--small" type="button">D6</button></li>
            <li><button class="button button--secondary button--small" type="button">D8</button></li>
            <li><button class="button button--secondary button--small" type="button">D10</button></li>
            <li><button class="button button--secondary button--small" type="button">D12</button></li>
            <li><button class="button button--primary button--small" type="button">D20</button></li>
            <li><button class="button button--secondary button--small" type="button">D%</button></li>
        </menu>
    </footer>
</article>
