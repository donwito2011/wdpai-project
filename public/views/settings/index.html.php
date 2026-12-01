<?php
$stylesheets = ['/css/views/settings.css'];

$initial = mb_strtoupper(mb_substr($user['username'], 0, 1));
?>

<div class="settings">
    <h1 class="settings__title"><?= htmlspecialchars($pageTitle) ?></h1>

    <section class="panel profile" aria-label="Profile">
        <span class="profile__avatar" aria-hidden="true"><?= htmlspecialchars($initial) ?></span>
        <div class="profile__info">
            <h2 class="profile__name"><?= htmlspecialchars($user['username']) ?></h2>
            <p class="profile__email"><?= htmlspecialchars($user['email']) ?></p>
        </div>
        <button class="button button--secondary button--small" type="button">
            <svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#pencil"></use></svg>
            Edit profile
        </button>
    </section>

    <section class="panel">
        <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#palette"></use></svg> Appearance</h2>

        <fieldset class="segmented">
            <legend class="visually-hidden">Theme</legend>
            <label class="segmented__option">
                <input class="segmented__input" type="radio" name="theme" value="light">
                <svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#sun"></use></svg>
                Light
            </label>
            <label class="segmented__option">
                <input class="segmented__input" type="radio" name="theme" value="dark">
                <svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#moon"></use></svg>
                Dark
            </label>
            <label class="segmented__option">
                <input class="segmented__input" type="radio" name="theme" value="system">
                <svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#monitor"></use></svg>
                System
            </label>
        </fieldset>
    </section>

    <section class="panel">
        <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#download"></use></svg> Data</h2>
        <div class="setting-row">
            <p class="setting-row__text">Download all your characters as a single file.</p>
            <button class="button button--secondary button--small" type="button">
                <svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#download"></use></svg>
                Export characters
            </button>
        </div>
    </section>

    <section class="panel">
        <h2 class="panel__title"><svg class="icon panel__icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#user-round"></use></svg> Account</h2>
        <div class="setting-row">
            <p class="setting-row__text">Sign out of Character Vault on this device.</p>
            <a class="button button--secondary button--small" href="/logout">
                <svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#log-out"></use></svg>
                Log out
            </a>
        </div>
        <div class="setting-row">
            <p class="setting-row__text">Permanently delete your account and all characters.</p>
            <button class="button button--danger button--small" type="button">
                <svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#trash-2"></use></svg>
                Delete account
            </button>
        </div>
    </section>
</div>
