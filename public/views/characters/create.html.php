<?php
$stylesheets = ['/css/views/characters.css'];
$scripts = ['/js/builder.js'];

$steps = $builder['steps'];
$current = (int) $builder['currentStep'];
$previousStep = $steps[$current - 2] ?? null;
$nextStep = $steps[$current] ?? null;
?>

<div class="builder" data-builder>
    <header class="builder__header">
        <p class="builder__step">Step <?= $current ?> of <?= count($steps) ?></p>
        <h1 class="builder__title"><?= htmlspecialchars($builder['stepTitle']) ?></h1>
        <p class="builder__hero"><?= htmlspecialchars($builder['character']['name']) ?> • <?= htmlspecialchars($builder['character']['race']) ?> <?= htmlspecialchars($builder['character']['class']) ?></p>

        <ol class="stepper">
            <?php foreach ($steps as $index => $label): ?>
                <?php $number = $index + 1; ?>
                <?php if ($number < $current): ?>
                    <li class="stepper__step stepper__step--done">
                        <span class="stepper__marker"><svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#check"></use></svg></span>
                        <?= htmlspecialchars($label) ?>
                    </li>
                <?php elseif ($number === $current): ?>
                    <li class="stepper__step stepper__step--current" aria-current="step">
                        <span class="stepper__marker"><?= $number ?></span>
                        <?= htmlspecialchars($label) ?>
                    </li>
                <?php else: ?>
                    <li class="stepper__step">
                        <span class="stepper__marker"><?= $number ?></span>
                        <?= htmlspecialchars($label) ?>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ol>
    </header>

    <section class="panel">
        <header class="panel__header">
            <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#dices"></use></svg> Allocation Method</h2>
            <p class="panel__meta">Standard array: <?= htmlspecialchars(implode(', ', $builder['standardArray'])) ?></p>
        </header>

        <fieldset class="segmented">
            <legend class="visually-hidden">Allocation method</legend>
            <?php foreach ($builder['methods'] as $method): ?>
                <label class="segmented__option">
                    <input class="segmented__input" type="radio" name="method" value="<?= htmlspecialchars($method['value']) ?>"<?= $method['value'] === $builder['selectedMethod'] ? ' checked' : '' ?>>
                    <?= htmlspecialchars($method['label']) ?>
                </label>
            <?php endforeach; ?>
        </fieldset>
    </section>

    <section class="panel">
        <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#award"></use></svg> Ability Scores</h2>

        <ul class="score-grid">
            <?php foreach ($builder['abilities'] as $ability): ?>
                <?php $inputId = 'score-' . $ability['key']; ?>
                <li class="score">
                    <label class="score__name" for="<?= htmlspecialchars($inputId) ?>"><?= htmlspecialchars($ability['name']) ?></label>
                    <input
                        class="field__input score__input"
                        type="number"
                        id="<?= htmlspecialchars($inputId) ?>"
                        name="<?= htmlspecialchars($ability['key']) ?>"
                        min="<?= (int) $builder['scoreMin'] ?>"
                        max="<?= (int) $builder['scoreMax'] ?>"
                        step="1"
                        value="<?= (int) $ability['score'] ?>"
                        data-ability="<?= htmlspecialchars($ability['key']) ?>"
                        aria-describedby="<?= htmlspecialchars($inputId) ?>-mod"
                    >
                    <p class="score__mod" id="<?= htmlspecialchars($inputId) ?>-mod">Modifier <strong data-modifier-for="<?= htmlspecialchars($ability['key']) ?>"><?= sprintf('%+d', $ability['modifier']) ?></strong></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="panel">
        <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#heart"></use></svg> Summary</h2>
        <dl class="builder__summary" aria-live="polite">
            <?php foreach ($builder['summary'] as $item): ?>
                <div class="stat">
                    <dt class="stat__label"><?= htmlspecialchars($item['label']) ?></dt>
                    <dd
                        class="stat__value"
                        data-derived-from="<?= htmlspecialchars($item['ability']) ?>"
                        data-base="<?= (int) $item['base'] ?>"
                    ><?= (int) $item['value'] ?></dd>
                </div>
            <?php endforeach; ?>
        </dl>
    </section>

    <nav class="builder__nav" aria-label="Builder steps">
        <?php if ($previousStep !== null): ?>
            <a class="button button--secondary button--small" href="#">
                <svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#arrow-left"></use></svg>
                Back: <?= htmlspecialchars($previousStep) ?>
            </a>
        <?php endif; ?>
        <?php if ($nextStep !== null): ?>
            <a class="button button--primary button--small" href="#">
                Next: <?= htmlspecialchars($nextStep) ?>
                <svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#arrow-right"></use></svg>
            </a>
        <?php endif; ?>
    </nav>
</div>
