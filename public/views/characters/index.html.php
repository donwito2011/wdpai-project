<?php
$stylesheets = ['/css/views/characters.css'];

$characterTotal = array_sum(array_map(static fn (array $folder): int => count($folder['characters']), $folders));
$plural = static fn (int $count, string $word): string => $count . ' ' . $word . ($count === 1 ? '' : 's');
?>

<div class="folders">
    <header class="folders__header">
        <h1 class="folders__title"><?= htmlspecialchars($pageTitle) ?></h1>
        <p class="folders__summary"><?= htmlspecialchars($plural(count($folders), 'folder')) ?> • <?= htmlspecialchars($plural($characterTotal, 'character')) ?></p>
    </header>

    <div class="folders__toolbar">
        <search class="folders__search">
            <form class="search" action="/characters" method="get">
                <label class="visually-hidden" for="character-search">Search characters</label>
                <svg class="icon search__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#search"></use></svg>
                <input class="field__input search__input" type="search" id="character-search" name="q" placeholder="Search characters...">
            </form>
        </search>

        <button class="button button--secondary button--small" type="button">
            <svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#folder-plus"></use></svg>
            New Folder
        </button>
        <a class="button button--primary button--small" href="/characters/create">
            <svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#user-plus"></use></svg>
            New Character
        </a>
    </div>

    <ul class="folder-list">
        <?php foreach ($folders as $folder): ?>
            <li>
                <details class="folder"<?= $folder['open'] ? ' open' : '' ?>>
                    <summary class="folder__summary">
                        <svg class="icon folder__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#folder"></use></svg>
                        <span class="folder__name"><?= htmlspecialchars($folder['name']) ?></span>
                        <span class="folder__count"><?= htmlspecialchars($plural(count($folder['characters']), 'character')) ?></span>
                        <svg class="icon folder__chevron" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#chevron-down"></use></svg>
                    </summary>

                    <ul class="roster">
                        <?php foreach ($folder['characters'] as $hero): ?>
                            <li>
                                <a class="hero" href="/characters/<?= (int) $hero['id'] ?>">
                                    <span class="hero__level">L<?= (int) $hero['level'] ?></span>
                                    <span class="hero__name"><?= htmlspecialchars($hero['name']) ?></span>
                                    <span class="hero__details"><?= htmlspecialchars($hero['race']) ?> • <?= htmlspecialchars($hero['class']) ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </details>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
