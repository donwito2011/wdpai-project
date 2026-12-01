// Hero builder (characters/create): live ability modifiers and derived summary values.
// Rules come from the server-rendered markup:
//   - score inputs:   min / max attributes (allowed range) and data-ability="str|dex|…"
//   - modifiers:      <strong data-modifier-for="con">
//   - summary values: data-derived-from="con" data-base="10"  →  base + CON modifier
// Scores are clamped when the field is committed (change event), not on every keystroke,
// so typing "15" is not interrupted after the "1".

const builder = document.querySelector('[data-builder]');

if (builder) {
    const scoreInputs = builder.querySelectorAll('input[data-ability]');

    // D&D 5e: modifier = floor((score - 10) / 2)
    const abilityModifier = (score) => Math.floor((score - 10) / 2);

    const formatSigned = (value) => (value >= 0 ? `+${value}` : `${value}`);

    const clamp = (value, min, max) => Math.min(Math.max(value, min), max);

    // Final score for a committed field: clamped to the range; empty or invalid input restores the last valid score.
    function committedScore(input) {
        const value = Number.parseInt(input.value, 10);

        if (Number.isNaN(value)) {
            return Number(input.dataset.lastValid);
        }

        return clamp(value, Number(input.min), Number(input.max));
    }

    // Score shown while typing: a value below the minimum is probably unfinished ("1" on the way to "15"),
    // so the preview keeps the last valid score instead of jumping to the minimum.
    function previewScore(input) {
        const value = Number.parseInt(input.value, 10);

        if (Number.isNaN(value) || value < Number(input.min)) {
            return Number(input.dataset.lastValid);
        }

        return Math.min(value, Number(input.max));
    }

    function updateAbility(input, score) {
        const ability = input.dataset.ability;
        const modifier = abilityModifier(score);

        const modifierElement = builder.querySelector(`[data-modifier-for="${ability}"]`);
        if (modifierElement) {
            modifierElement.textContent = formatSigned(modifier);
        }

        builder.querySelectorAll(`[data-derived-from="${ability}"]`).forEach((element) => {
            element.textContent = String(Number(element.dataset.base) + modifier);
        });
    }

    scoreInputs.forEach((input) => {
        input.dataset.lastValid = input.value;

        // Live recalculation while typing or using the spinner arrows.
        input.addEventListener('input', () => updateAbility(input, previewScore(input)));

        // Commit (blur, Enter, arrows): write the clamped value back into the field.
        input.addEventListener('change', () => {
            const score = committedScore(input);
            input.value = String(score);
            input.dataset.lastValid = String(score);
            updateAbility(input, score);
        });
    });
}
