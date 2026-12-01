<?php $stylesheets = ['/css/views/characters.css']; ?>

<div class="builder">
    <header class="builder__header">
        <p class="builder__step">Step 3 of 5</p>
        <h1 class="builder__title">Ability Scores</h1>
        <p class="builder__hero">Kaelen Vance • Human Fighter</p>

        <ol class="stepper">
            <li class="stepper__step stepper__step--done">
                <span class="stepper__marker"><svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#check"></use></svg></span>
                Identity
            </li>
            <li class="stepper__step stepper__step--done">
                <span class="stepper__marker"><svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#check"></use></svg></span>
                Origin
            </li>
            <li class="stepper__step stepper__step--current" aria-current="step">
                <span class="stepper__marker">3</span>
                Abilities
            </li>
            <li class="stepper__step">
                <span class="stepper__marker">4</span>
                Equipment
            </li>
            <li class="stepper__step">
                <span class="stepper__marker">5</span>
                Review
            </li>
        </ol>
    </header>

    <section class="panel">
        <header class="panel__header">
            <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#dices"></use></svg> Allocation Method</h2>
            <p class="panel__meta">Standard array: 15, 14, 13, 12, 10, 8</p>
        </header>

        <fieldset class="segmented">
            <legend class="visually-hidden">Allocation method</legend>
            <label class="segmented__option">
                <input class="segmented__input" type="radio" name="method" value="standard" checked>
                Standard Array
            </label>
            <label class="segmented__option">
                <input class="segmented__input" type="radio" name="method" value="point-buy">
                Point Buy
            </label>
            <label class="segmented__option">
                <input class="segmented__input" type="radio" name="method" value="roll">
                Roll 4d6
            </label>
        </fieldset>
    </section>

    <section class="panel">
        <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#award"></use></svg> Ability Scores</h2>

        <ul class="score-grid">
            <li class="score">
                <label class="score__name" for="score-str">Strength</label>
                <input class="field__input score__input" type="number" id="score-str" name="str" min="1" max="30" value="15">
                <p class="score__mod">Modifier <strong>+2</strong></p>
            </li>
            <li class="score">
                <label class="score__name" for="score-dex">Dexterity</label>
                <input class="field__input score__input" type="number" id="score-dex" name="dex" min="1" max="30" value="13">
                <p class="score__mod">Modifier <strong>+1</strong></p>
            </li>
            <li class="score">
                <label class="score__name" for="score-con">Constitution</label>
                <input class="field__input score__input" type="number" id="score-con" name="con" min="1" max="30" value="14">
                <p class="score__mod">Modifier <strong>+2</strong></p>
            </li>
            <li class="score">
                <label class="score__name" for="score-int">Intelligence</label>
                <input class="field__input score__input" type="number" id="score-int" name="int" min="1" max="30" value="10">
                <p class="score__mod">Modifier <strong>+0</strong></p>
            </li>
            <li class="score">
                <label class="score__name" for="score-wis">Wisdom</label>
                <input class="field__input score__input" type="number" id="score-wis" name="wis" min="1" max="30" value="12">
                <p class="score__mod">Modifier <strong>+1</strong></p>
            </li>
            <li class="score">
                <label class="score__name" for="score-cha">Charisma</label>
                <input class="field__input score__input" type="number" id="score-cha" name="cha" min="1" max="30" value="8">
                <p class="score__mod">Modifier <strong>-1</strong></p>
            </li>
        </ul>
    </section>

    <section class="panel">
        <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#heart"></use></svg> Summary</h2>
        <dl class="builder__summary">
            <div class="stat">
                <dt class="stat__label">Hit Points</dt>
                <dd class="stat__value">12</dd>
            </div>
            <div class="stat">
                <dt class="stat__label">Passive Perception</dt>
                <dd class="stat__value">11</dd>
            </div>
        </dl>
    </section>

    <nav class="builder__nav" aria-label="Builder steps">
        <a class="button button--secondary button--small" href="#">
            <svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#arrow-left"></use></svg>
            Back: Origin
        </a>
        <a class="button button--primary button--small" href="#">
            Next: Equipment
            <svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#arrow-right"></use></svg>
        </a>
    </nav>
</div>
