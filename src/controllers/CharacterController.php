<?php

declare(strict_types=1);

namespace App\Controller;

final class CharacterController extends AppController
{
    public function index(): void
    {
        $this->render('characters/index', [
            'pageTitle' => 'Folders & Campaigns',
        ]);
    }

    public function create(): void
    {
        $this->render('characters/create', [
            'pageTitle' => 'Hero Builder',
        ]);
    }

    public function show(int $id): void
    {
        $this->render('characters/show', [
            'pageTitle' => 'Character Sheet',
            'character' => $this->findCharacter($id),
        ]);
    }

    /**
     * Sample character until the database stage: later this becomes a repository query by $id.
     *
     * @return array<string, mixed>
     */
    private function findCharacter(int $id): array
    {
        $abilityScores = ['STR' => 18, 'DEX' => 12, 'CON' => 16, 'INT' => 10, 'WIS' => 13, 'CHA' => 8];

        $abilities = [];
        foreach ($abilityScores as $name => $score) {
            $abilities[] = [
                'name' => $name,
                'score' => $score,
                'modifier' => $this->abilityModifier($score),
            ];
        }

        return [
            'id' => $id,
            'name' => 'Valeros Thorn',
            'class' => 'Fighter',
            'level' => 5,
            'subclass' => 'Battle Master',
            'race' => 'Human',
            'alignment' => 'Neutral Good',
            'player' => 'Eli Davenport',
            'experience' => ['current' => 6800, 'nextLevel' => 14000],
            'background' => 'Soldier (Veteran)',
            'campaign' => 'Curse of Strahd',

            'stats' => [
                ['label' => 'Armor Class', 'icon' => 'shield', 'value' => 18],
                ['label' => 'Initiative', 'icon' => 'zap', 'value' => 1, 'signed' => true],
                ['label' => 'Speed', 'icon' => 'footprints', 'value' => 30, 'unit' => 'ft'],
                ['label' => 'Proficiency Bonus', 'icon' => 'award', 'value' => 3, 'signed' => true, 'accent' => true],
                ['label' => 'Passive Perception', 'icon' => 'eye', 'value' => 14],
            ],

            'abilities' => $abilities,

            'savingThrowProficiencies' => ['STR', 'CON'],
            'savingThrows' => [
                ['name' => 'Strength', 'modifier' => 7, 'proficient' => true],
                ['name' => 'Dexterity', 'modifier' => 1, 'proficient' => false],
                ['name' => 'Constitution', 'modifier' => 6, 'proficient' => true],
                ['name' => 'Intelligence', 'modifier' => 0, 'proficient' => false],
                ['name' => 'Wisdom', 'modifier' => 1, 'proficient' => false],
                ['name' => 'Charisma', 'modifier' => -1, 'proficient' => false],
            ],

            'skills' => [
                ['name' => 'Acrobatics', 'ability' => 'Dex', 'modifier' => 1, 'proficient' => false],
                ['name' => 'Animal Handling', 'ability' => 'Wis', 'modifier' => 1, 'proficient' => false],
                ['name' => 'Arcana', 'ability' => 'Int', 'modifier' => 0, 'proficient' => false],
                ['name' => 'Athletics', 'ability' => 'Str', 'modifier' => 7, 'proficient' => true],
                ['name' => 'Deception', 'ability' => 'Cha', 'modifier' => -1, 'proficient' => false],
                ['name' => 'History', 'ability' => 'Int', 'modifier' => 3, 'proficient' => true],
                ['name' => 'Insight', 'ability' => 'Wis', 'modifier' => 1, 'proficient' => false],
                ['name' => 'Intimidation', 'ability' => 'Cha', 'modifier' => 2, 'proficient' => true],
                ['name' => 'Perception', 'ability' => 'Wis', 'modifier' => 4, 'proficient' => true],
                ['name' => 'Stealth', 'ability' => 'Dex', 'modifier' => 1, 'proficient' => false],
                ['name' => 'Survival', 'ability' => 'Wis', 'modifier' => 4, 'proficient' => true],
            ],

            'proficiencies' => [
                ['label' => 'Armor', 'value' => 'All Armor, Shields'],
                ['label' => 'Weapons', 'value' => 'Simple Weapons, Martial Weapons'],
                ['label' => 'Tools', 'value' => "Dice Set, Smith's Tools"],
                ['label' => 'Languages', 'value' => 'Common, Dwarvish'],
            ],

            'features' => [
                [
                    'name' => 'Fighting Style: Dueling',
                    'tag' => 'Passive',
                    'description' => '+2 bonus to damage rolls when wielding a melee weapon in one hand and no other weapons.',
                ],
                [
                    'name' => 'Extra Attack',
                    'tag' => 'Passive',
                    'description' => 'You can attack twice, instead of once, whenever you take the Attack action on your turn.',
                ],
            ],

            'coins' => [
                ['code' => 'CP', 'amount' => 15],
                ['code' => 'SP', 'amount' => 42],
                ['code' => 'EP', 'amount' => 0],
                ['code' => 'GP', 'amount' => 138, 'accent' => true],
                ['code' => 'PP', 'amount' => 2],
            ],

            'carryCapacity' => 270,
            'inventory' => [
                ['name' => 'Plate Armor (Equipped)', 'weight' => 65],
                ['name' => 'Steel Shield (+2 AC)', 'weight' => 6],
                ['name' => 'Longsword +1', 'weight' => 3],
                ['name' => 'Javelins (4)', 'weight' => 8],
                ['name' => "Explorer's Pack (Bedroll, Rations)", 'weight' => 25],
                ['name' => 'Potion of Healing (x2)', 'weight' => 1],
                ['name' => 'Tinderbox & Torches (5)', 'weight' => 6],
            ],

            'hitPoints' => [
                'current' => 44,
                'max' => 52,
                'temporary' => 0,
                'status' => 'Stable',
            ],
            'hitDice' => ['die' => 'D10', 'remaining' => 4, 'total' => 5],
            'deathSaves' => ['successes' => 0, 'failures' => 0],

            'attacks' => [
                [
                    'name' => 'Longsword +1',
                    'description' => 'Melee • Versatile (1d10) • Slashing',
                    'attackBonus' => 8,
                    'damage' => '1d8 + 5',
                    'action' => 'Strike',
                    'primary' => true,
                ],
                [
                    'name' => 'Javelin',
                    'description' => 'Thrown • Range 30/120 ft • Piercing (x4)',
                    'attackBonus' => 7,
                    'damage' => '1d6 + 4',
                    'action' => 'Throw',
                    'primary' => true,
                ],
                [
                    'name' => 'Unarmed Strike',
                    'description' => 'Bludgeoning • +7 to hit • 5 dmg',
                    'action' => 'Punch',
                ],
            ],

            'specialAbilities' => [
                [
                    'name' => 'Second Wind',
                    'description' => 'Bonus action: regain 1d10 + 5 hit points.',
                    'usesLeft' => 1,
                    'usesMax' => 1,
                    'recharge' => 'recharges on short rest',
                ],
                [
                    'name' => 'Lucky',
                    'description' => 'Reroll an attack roll, ability check or saving throw.',
                    'usesLeft' => 2,
                    'usesMax' => 3,
                    'recharge' => 'recharges on long rest',
                ],
                [
                    'name' => 'Heroic Inspiration',
                    'description' => 'Gain advantage on one roll of your choice.',
                    'usesLeft' => 0,
                    'usesMax' => 1,
                    'recharge' => 'granted by the Game Master',
                ],
            ],
        ];
    }

    /** D&D 5e: modifier = floor((score - 10) / 2), e.g. 18 → +4, 8 → -1. */
    private function abilityModifier(int $score): int
    {
        return (int) floor(($score - 10) / 2);
    }
}
