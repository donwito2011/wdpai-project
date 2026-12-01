<?php $stylesheets = ['/css/views/characters.css']; ?>

<div class="folders">
    <header class="folders__header">
        <h1 class="folders__title"><?= htmlspecialchars($pageTitle) ?></h1>
        <p class="folders__summary">4 folders • 8 characters</p>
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
        <li>
            <details class="folder" open>
                <summary class="folder__summary">
                    <svg class="icon folder__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#folder"></use></svg>
                    <span class="folder__name">Curse of Strahd</span>
                    <span class="folder__count">3 characters</span>
                    <svg class="icon folder__chevron" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#chevron-down"></use></svg>
                </summary>
                <ul class="roster">
                    <li>
                        <a class="hero" href="/characters/1">
                            <span class="hero__level">L5</span>
                            <span class="hero__name">Valeros Thorn</span>
                            <span class="hero__details">Human • Fighter</span>
                        </a>
                    </li>
                    <li>
                        <a class="hero" href="/characters/2">
                            <span class="hero__level">L5</span>
                            <span class="hero__name">Aeloria Vane</span>
                            <span class="hero__details">High Elf • Wizard</span>
                        </a>
                    </li>
                    <li>
                        <a class="hero" href="/characters/3">
                            <span class="hero__level">L5</span>
                            <span class="hero__name">Kaelen Voss</span>
                            <span class="hero__details">Human • Paladin</span>
                        </a>
                    </li>
                </ul>
            </details>
        </li>

        <li>
            <details class="folder" open>
                <summary class="folder__summary">
                    <svg class="icon folder__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#folder"></use></svg>
                    <span class="folder__name">Waterdeep: Dragon Heist</span>
                    <span class="folder__count">1 character</span>
                    <svg class="icon folder__chevron" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#chevron-down"></use></svg>
                </summary>
                <ul class="roster">
                    <li>
                        <a class="hero" href="/characters/4">
                            <span class="hero__level">L3</span>
                            <span class="hero__name">Bimble Nackle</span>
                            <span class="hero__details">Forest Gnome • Rogue</span>
                        </a>
                    </li>
                </ul>
            </details>
        </li>

        <li>
            <details class="folder">
                <summary class="folder__summary">
                    <svg class="icon folder__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#folder"></use></svg>
                    <span class="folder__name">One-Shots</span>
                    <span class="folder__count">3 characters</span>
                    <svg class="icon folder__chevron" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#chevron-down"></use></svg>
                </summary>
                <ul class="roster">
                    <li>
                        <a class="hero" href="/characters/5">
                            <span class="hero__level">L3</span>
                            <span class="hero__name">Doran Ironfist</span>
                            <span class="hero__details">Hill Dwarf • Cleric</span>
                        </a>
                    </li>
                    <li>
                        <a class="hero" href="/characters/6">
                            <span class="hero__level">L4</span>
                            <span class="hero__name">Nyx</span>
                            <span class="hero__details">Tabaxi • Rogue</span>
                        </a>
                    </li>
                    <li>
                        <a class="hero" href="/characters/7">
                            <span class="hero__level">L2</span>
                            <span class="hero__name">Old Tom Brambles</span>
                            <span class="hero__details">Human • Bard</span>
                        </a>
                    </li>
                </ul>
            </details>
        </li>

        <li>
            <details class="folder" open>
                <summary class="folder__summary">
                    <svg class="icon folder__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#folder"></use></svg>
                    <span class="folder__name">Drafts</span>
                    <span class="folder__count">1 character</span>
                    <svg class="icon folder__chevron" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#chevron-down"></use></svg>
                </summary>
                <ul class="roster">
                    <li>
                        <a class="hero" href="/characters/8">
                            <span class="hero__level">L1</span>
                            <span class="hero__name">Malakar</span>
                            <span class="hero__details">Tiefling • Warlock</span>
                        </a>
                    </li>
                </ul>
            </details>
        </li>
    </ul>
</div>
