<?php
$stylesheets = ['/css/views/characters.css'];

$hp = $character['hitPoints'];
$carriedWeight = array_sum(array_column($character['inventory'], 'weight'));
?>

<article class="sheet">
    <header class="sheet__header">
        <div class="sheet__identity">
            <p class="sheet__badge"><?= htmlspecialchars($character['class']) ?> <?= (int) $character['level'] ?></p>
            <h1 class="sheet__name"><?= htmlspecialchars($character['name']) ?></h1>
            <p class="sheet__subtitle"><?= htmlspecialchars(implode(' • ', [$character['subclass'], $character['race'], $character['alignment']])) ?></p>
        </div>

        <dl class="sheet__meta">
            <div>
                <dt>Player</dt>
                <dd><?= htmlspecialchars($character['player']) ?></dd>
            </div>
            <div>
                <dt>Experience</dt>
                <dd><?= number_format((int) $character['experience']['current']) ?> / <?= number_format((int) $character['experience']['nextLevel']) ?> XP</dd>
            </div>
            <div>
                <dt>Background</dt>
                <dd><?= htmlspecialchars($character['background']) ?></dd>
            </div>
            <div>
                <dt>Campaign</dt>
                <dd><a href="#"><?= htmlspecialchars($character['campaign']) ?></a></dd>
            </div>
        </dl>

        <menu class="sheet__actions">
            <li><button class="button button--secondary button--small" type="button"><svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#hourglass"></use></svg> Short Rest</button></li>
            <li><button class="button button--secondary button--small" type="button"><svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#moon"></use></svg> Long Rest</button></li>
        </menu>
    </header>

    <section class="sheet__stats" aria-label="Core stats">
        <dl class="stats">
            <?php foreach ($character['stats'] as $stat): ?>
                <div class="stat">
                    <dt class="stat__label"><svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#<?= htmlspecialchars($stat['icon']) ?>"></use></svg> <?= htmlspecialchars($stat['label']) ?></dt>
                    <dd class="stat__value<?= !empty($stat['accent']) ? ' stat__value--accent' : '' ?>">
                        <?= !empty($stat['signed']) ? sprintf('%+d', $stat['value']) : (int) $stat['value'] ?>
                        <?php if (isset($stat['unit'])): ?><small class="stat__note"><?= htmlspecialchars($stat['unit']) ?></small><?php endif; ?>
                    </dd>
                </div>
            <?php endforeach; ?>
        </dl>
    </section>

    <div class="sheet__columns">
        <div class="sheet__column">
            <section class="panel">
                <h2 class="panel__title">Ability Scores &amp; Modifiers</h2>
                <dl class="abilities">
                    <?php foreach ($character['abilities'] as $ability): ?>
                        <div class="ability">
                            <dt class="ability__name"><?= htmlspecialchars($ability['name']) ?></dt>
                            <dd class="ability__mod"><?= sprintf('%+d', $ability['modifier']) ?></dd>
                            <dd class="ability__score"><?= (int) $ability['score'] ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </section>

            <section class="panel">
                <header class="panel__header">
                    <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#shield-check"></use></svg> Saving Throws</h2>
                    <p class="panel__meta">Prof: <?= htmlspecialchars(implode(', ', $character['savingThrowProficiencies'])) ?></p>
                </header>
                <ul class="check-list">
                    <?php foreach ($character['savingThrows'] as $save): ?>
                        <li class="check-list__item<?= $save['proficient'] ? ' check-list__item--proficient' : '' ?>">
                            <span><?= htmlspecialchars($save['name']) ?></span>
                            <span><?= sprintf('%+d', $save['modifier']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <section class="panel">
                <header class="panel__header">
                    <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#list-checks"></use></svg> Proficiencies &amp; Skills</h2>
                    <p class="panel__meta">Click row to roll</p>
                </header>
                <ul class="check-list">
                    <?php foreach ($character['skills'] as $skill): ?>
                        <li class="check-list__item<?= $skill['proficient'] ? ' check-list__item--proficient' : '' ?>">
                            <span><?= htmlspecialchars($skill['name']) ?> (<?= htmlspecialchars($skill['ability']) ?>)</span>
                            <span><?= sprintf('%+d', $skill['modifier']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <section class="panel">
                <h2 class="panel__title">Proficiencies &amp; Languages</h2>
                <dl class="def-list">
                    <?php foreach ($character['proficiencies'] as $proficiency): ?>
                        <div>
                            <dt><?= htmlspecialchars($proficiency['label']) ?></dt>
                            <dd><?= htmlspecialchars($proficiency['value']) ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </section>

            <section class="panel">
                <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#scroll-text"></use></svg> Features &amp; Traits</h2>

                <?php foreach ($character['features'] as $feature): ?>
                    <article class="entry">
                        <header class="entry__header">
                            <h3 class="entry__title"><?= htmlspecialchars($feature['name']) ?></h3>
                            <p class="entry__tag"><?= htmlspecialchars($feature['tag']) ?></p>
                        </header>
                        <p class="entry__text"><?= htmlspecialchars($feature['description']) ?></p>
                    </article>
                <?php endforeach; ?>
            </section>

            <section class="panel">
                <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#coins"></use></svg> Coinage &amp; Currency</h2>
                <dl class="coins">
                    <?php foreach ($character['coins'] as $coin): ?>
                        <div class="coin<?= !empty($coin['accent']) ? ' coin--accent' : '' ?>">
                            <dt class="coin__name"><?= htmlspecialchars($coin['code']) ?></dt>
                            <dd class="coin__amount"><?= (int) $coin['amount'] ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </section>

            <section class="panel">
                <header class="panel__header">
                    <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#backpack"></use></svg> Inventory &amp; Pack</h2>
                    <p class="panel__meta">Weight: <?= (int) $carriedWeight ?> / <?= (int) $character['carryCapacity'] ?> lbs</p>
                </header>
                <table class="inventory">
                    <thead>
                        <tr><th scope="col">Item</th><th scope="col">Weight</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($character['inventory'] as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['name']) ?></td>
                                <td><?= (int) $item['weight'] ?> <?= $item['weight'] === 1 ? 'lb' : 'lbs' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <button class="button button--secondary button--small" type="button"><svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#plus"></use></svg> Add item to pack</button>
            </section>
        </div>

        <div class="sheet__column">
            <section class="panel hp">
                <header class="panel__header">
                    <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#heart"></use></svg> Hit Points</h2>
                    <p class="panel__meta hp__status"><?= htmlspecialchars($hp['status']) ?></p>
                </header>

                <div class="hp__current">
                    <p class="hp__value"><span class="hp__number"><?= (int) $hp['current'] ?></span> / <?= (int) $hp['max'] ?> Max</p>
                    <p class="hp__temp">Temp HP <strong><?= (int) $hp['temporary'] ?></strong></p>
                </div>
                <meter
                    class="hp__bar"
                    min="0"
                    max="<?= (int) $hp['max'] ?>"
                    low="<?= (int) round($hp['max'] * 0.3) ?>"
                    high="<?= (int) round($hp['max'] * 0.7) ?>"
                    optimum="<?= (int) $hp['max'] ?>"
                    value="<?= (int) $hp['current'] ?>"
                ><?= (int) $hp['current'] ?> / <?= (int) $hp['max'] ?></meter>

                <menu class="hp__adjust" aria-label="Adjust hit points">
                    <li><button class="button button--secondary button--small" type="button" aria-label="Take 5 damage">-5</button></li>
                    <li><button class="button button--secondary button--small" type="button" aria-label="Take 1 damage">-1</button></li>
                    <li><button class="button button--secondary button--small" type="button" aria-label="Heal 1">+1</button></li>
                    <li><button class="button button--secondary button--small" type="button" aria-label="Heal 5">+5</button></li>
                </menu>

                <div class="hp__boxes">
                    <section class="hp__box">
                        <h3 class="hp__box-title">Hit Dice (<?= htmlspecialchars($character['hitDice']['die']) ?>)</h3>
                        <p class="hp__box-value"><?= (int) $character['hitDice']['remaining'] ?> / <?= (int) $character['hitDice']['total'] ?></p>
                        <button class="button button--secondary button--small" type="button">Roll</button>
                    </section>

                    <section class="hp__box">
                        <h3 class="hp__box-title">Death Saves</h3>
                        <p class="hp__box-line">Success: <?= (int) $character['deathSaves']['successes'] ?> / 3</p>
                        <p class="hp__box-line">Failure: <?= (int) $character['deathSaves']['failures'] ?> / 3</p>
                    </section>
                </div>
            </section>

            <section class="panel">
                <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#swords"></use></svg> Attacks</h2>

                <?php foreach ($character['attacks'] as $attack): ?>
                    <article class="entry">
                        <header class="entry__header">
                            <h3 class="entry__title"><?= htmlspecialchars($attack['name']) ?></h3>
                            <button class="button <?= !empty($attack['primary']) ? 'button--primary' : 'button--secondary' ?> button--small" type="button"><?= htmlspecialchars($attack['action']) ?></button>
                        </header>
                        <p class="entry__text"><?= htmlspecialchars($attack['description']) ?></p>
                        <?php if (isset($attack['attackBonus'], $attack['damage'])): ?>
                            <dl class="attack-stats">
                                <div>
                                    <dt>Attack Bonus</dt>
                                    <dd><?= sprintf('%+d', $attack['attackBonus']) ?> to hit</dd>
                                </div>
                                <div>
                                    <dt>Damage</dt>
                                    <dd><?= htmlspecialchars($attack['damage']) ?></dd>
                                </div>
                            </dl>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </section>

            <section class="panel">
                <header class="panel__header">
                    <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#sparkles"></use></svg> Special Abilities</h2>
                    <p class="panel__meta">Limited uses</p>
                </header>

                <?php foreach ($character['specialAbilities'] as $ability): ?>
                    <article class="entry">
                        <header class="entry__header">
                            <h3 class="entry__title"><?= htmlspecialchars($ability['name']) ?></h3>
                            <button class="button button--secondary button--small" type="button">Use</button>
                        </header>
                        <p class="entry__text"><?= htmlspecialchars($ability['description']) ?></p>
                        <p class="entry__uses">Uses <strong><?= (int) $ability['usesLeft'] ?> / <?= (int) $ability['usesMax'] ?></strong> • <?= htmlspecialchars($ability['recharge']) ?></p>
                    </article>
                <?php endforeach; ?>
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
