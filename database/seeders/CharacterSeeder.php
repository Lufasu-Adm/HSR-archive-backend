<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Character;

class CharacterSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan tabel biar bersih
        Character::truncate();

        $characters = [
            // --- FIRE ---
            [
                'name' => 'Firefly',
                'slug' => 'firefly',
                'rarity' => '5 Star',
                'element' => 'Fire',
                'role' => 'Destruction',
                'image_url' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/character/1310.png',
                'base_stats' => ['hp' => 1358, 'atk' => 523, 'def' => 776, 'spd' => 104, 'break_effect' => '0%'],
                'skills' => [['type' => 'Ultimate', 'name' => 'Complete Combustion', 'desc' => 'Enters the Complete Combustion state and advances Action by 100%.']],
                'build_info' => [
                    'light_cone' => ['name' => 'Whereabouts Should Dreams Rest', 'image' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/light_cone/23024.png'],
                    'relics' => ['name' => 'Iron Cavalry Against the Scourge', 'image' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/relic/119.png'],
                    'ornaments' => ['name' => 'Forge of the Kalpagni Lantern', 'image' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/relic/312.png'],
                    'stat_priority' => ['Break Effect', 'SPD', 'ATK%']
                ],
                'tier_data' => ['overall' => 'SS', 'role' => 'Break DPS']
            ],
            [
                'name' => 'Topaz & Numby',
                'slug' => 'topaz',
                'rarity' => '5 Star',
                'element' => 'Fire',
                'role' => 'Hunt',
                'image_url' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/character/1112.png',
                'base_stats' => ['hp' => 931, 'atk' => 620, 'def' => 412, 'spd' => 110],
                'skills' => [['type' => 'Ultimate', 'name' => 'Turn a Profit!', 'desc' => 'Numby enters the Windfall Bonanza! state.']],
                'build_info' => null,
                'tier_data' => ['overall' => 'S', 'role' => 'Sub DPS']
            ],

            // --- ICE ---
            [
                'name' => 'Ruan Mei',
                'slug' => 'ruan-mei',
                'rarity' => '5 Star',
                'element' => 'Ice',
                'role' => 'Harmony',
                'image_url' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/character/1303.png',
                'base_stats' => ['hp' => 1087, 'atk' => 660, 'def' => 485, 'spd' => 104],
                'skills' => [['type' => 'Skill', 'name' => 'String Sings Slow Swirls', 'desc' => 'Increases DMG and Break Efficiency of all allies.']],
                'build_info' => [
                    'light_cone' => ['name' => 'Past Self in Mirror', 'image' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/light_cone/23019.png'],
                    'relics' => ['name' => 'Watchmaker', 'image' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/relic/118.png'],
                    'ornaments' => ['name' => 'Talia: Kingdom of Banditry', 'image' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/relic/307.png'],
                    'stat_priority' => ['Break Effect', 'SPD', 'HP%']
                ],
                'tier_data' => ['overall' => 'SS', 'role' => 'Support']
            ],
            [
                'name' => 'Jingliu',
                'slug' => 'jingliu',
                'rarity' => '5 Star',
                'element' => 'Ice',
                'role' => 'Destruction',
                'image_url' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/character/1212.png',
                'base_stats' => ['hp' => 1435, 'atk' => 679, 'def' => 485, 'spd' => 96],
                'skills' => [['type' => 'Ultimate', 'name' => 'Florephemeral Dreamflux', 'desc' => 'Deals Ice DMG to a single enemy and adjacent enemies.']],
                'build_info' => null,
                'tier_data' => ['overall' => 'A', 'role' => 'Main DPS']
            ],

            // --- LIGHTNING ---
            [
                'name' => 'Acheron',
                'slug' => 'acheron',
                'rarity' => '5 Star',
                'element' => 'Lightning',
                'role' => 'Nihility',
                'image_url' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/character/1308.png',
                'base_stats' => ['hp' => 1125, 'atk' => 698, 'def' => 436, 'spd' => 101],
                'skills' => [['type' => 'Ultimate', 'name' => 'Slashed Dream Cries in Red', 'desc' => 'Unleashes Rainblades, ignoring Weakness Types.']],
                'build_info' => null,
                'tier_data' => ['overall' => 'SS', 'role' => 'Main DPS']
            ],
            [
                'name' => 'Kafka',
                'slug' => 'kafka',
                'rarity' => '5 Star',
                'element' => 'Lightning',
                'role' => 'Nihility',
                'image_url' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/character/1005.png',
                'base_stats' => ['hp' => 1087, 'atk' => 679, 'def' => 485, 'spd' => 100],
                'skills' => [['type' => 'Ultimate', 'name' => 'Twilight Trill', 'desc' => 'Deals Lightning DMG to all enemies and Shocks them.']],
                'build_info' => null,
                'tier_data' => ['overall' => 'S', 'role' => 'DoT DPS']
            ],

            // --- WIND ---
            [
                'name' => 'Black Swan',
                'slug' => 'black-swan',
                'rarity' => '5 Star',
                'element' => 'Wind',
                'role' => 'Nihility',
                'image_url' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/character/1307.png',
                'base_stats' => ['hp' => 1087, 'atk' => 660, 'def' => 485, 'spd' => 102],
                'skills' => [['type' => 'Ultimate', 'name' => 'Bliss of Otherworlds Embrace', 'desc' => 'Inflicts Epiphany on all enemies.']],
                'build_info' => null,
                'tier_data' => ['overall' => 'S', 'role' => 'DoT DPS']
            ],
            [
                'name' => 'Huohuo',
                'slug' => 'huohuo',
                'rarity' => '5 Star',
                'element' => 'Wind',
                'role' => 'Abundance',
                'image_url' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/character/1217.png',
                'base_stats' => ['hp' => 1358, 'atk' => 601, 'def' => 509, 'spd' => 98],
                'skills' => [['type' => 'Ultimate', 'name' => 'Tail: Spiritual Domination', 'desc' => 'Regenerates Energy for all allies and increases their ATK.']],
                'build_info' => null,
                'tier_data' => ['overall' => 'S', 'role' => 'Sustain']
            ],
            [
                'name' => 'Feixiao',
                'slug' => 'feixiao',
                'rarity' => '5 Star',
                'element' => 'Wind',
                'role' => 'Hunt',
                'image_url' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/character/1220.png',
                'base_stats' => ['hp' => 1047, 'atk' => 601, 'def' => 388, 'spd' => 112],
                'skills' => [['type' => 'Ultimate', 'name' => 'Terrasplit', 'desc' => 'Deals massive Wind DMG to single target, ignoring weakness.']],
                'build_info' => null,
                'tier_data' => ['overall' => 'SS', 'role' => 'Main DPS']
            ],

            // --- QUANTUM ---
            [
                'name' => 'Sparkle',
                'slug' => 'sparkle',
                'rarity' => '5 Star',
                'element' => 'Quantum',
                'role' => 'Harmony',
                'image_url' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/character/1306.png',
                'base_stats' => ['hp' => 1397, 'atk' => 523, 'def' => 485, 'spd' => 101],
                'skills' => [['type' => 'Skill', 'name' => 'Dreamdiver', 'desc' => 'Increases Crit DMG of a single ally and advances their action.']],
                'build_info' => null,
                'tier_data' => ['overall' => 'S', 'role' => 'Support']
            ],
            [
                'name' => 'Fu Xuan',
                'slug' => 'fu-xuan',
                'rarity' => '5 Star',
                'element' => 'Quantum',
                'role' => 'Preservation',
                'image_url' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/character/1208.png',
                'base_stats' => ['hp' => 1474, 'atk' => 465, 'def' => 606, 'spd' => 100],
                'skills' => [['type' => 'Skill', 'name' => 'Astronomical Wonder', 'desc' => 'Activates Matrix of Prescience, distributing DMG taken by allies.']],
                'build_info' => null,
                'tier_data' => ['overall' => 'S', 'role' => 'Sustain']
            ],
            [
                'name' => 'Silver Wolf',
                'slug' => 'silver-wolf',
                'rarity' => '5 Star',
                'element' => 'Quantum',
                'role' => 'Nihility',
                'image_url' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/character/1006.png',
                'base_stats' => ['hp' => 1047, 'atk' => 640, 'def' => 460, 'spd' => 107],
                'skills' => [['type' => 'Skill', 'name' => 'Allow Changes?', 'desc' => 'Adds 1 Weakness of an on-field allys Type to the target enemy.']],
                'build_info' => null,
                'tier_data' => ['overall' => 'A', 'role' => 'Debuffer']
            ],

            // --- IMAGINARY ---
            [
                'name' => 'Aventurine',
                'slug' => 'aventurine',
                'rarity' => '5 Star',
                'element' => 'Imaginary',
                'role' => 'Preservation',
                'image_url' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/character/1304.png',
                'base_stats' => ['hp' => 1203, 'atk' => 446, 'def' => 655, 'spd' => 106],
                'skills' => [['type' => 'Skill', 'name' => 'Cornerstone Deluxe', 'desc' => 'Provides a Fortified Wager shield to all allies.']],
                'build_info' => null,
                'tier_data' => ['overall' => 'SS', 'role' => 'Sustain']
            ],
            [
                'name' => 'Dan Heng IL',
                'slug' => 'dhil',
                'rarity' => '5 Star',
                'element' => 'Imaginary',
                'role' => 'Destruction',
                'image_url' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/character/1213.png',
                'base_stats' => ['hp' => 1241, 'atk' => 698, 'def' => 363, 'spd' => 102],
                'skills' => [['type' => 'Basic', 'name' => 'Fulgurant Leap', 'desc' => 'Unleashes 3 hits, dealing Imaginary DMG.']],
                'build_info' => null,
                'tier_data' => ['overall' => 'A', 'role' => 'Main DPS']
            ],
            [
                'name' => 'Dr. Ratio',
                'slug' => 'dr-ratio',
                'rarity' => '5 Star',
                'element' => 'Imaginary',
                'role' => 'Hunt',
                'image_url' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/character/1305.png',
                'base_stats' => ['hp' => 1047, 'atk' => 776, 'def' => 460, 'spd' => 103],
                'skills' => [['type' => 'Talent', 'name' => 'Cogito, Ergo Sum', 'desc' => 'Launch a follow-up attack when using Skill.']],
                'build_info' => null,
                'tier_data' => ['overall' => 'S', 'role' => 'Main DPS']
            ],

            // --- PHYSICAL ---
            [
                'name' => 'Robin',
                'slug' => 'robin',
                'rarity' => '5 Star',
                'element' => 'Physical',
                'role' => 'Harmony',
                'image_url' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/character/1309.png',
                'base_stats' => ['hp' => 1280, 'atk' => 640, 'def' => 485, 'spd' => 102],
                'skills' => [['type' => 'Ultimate', 'name' => 'Vox Harmonique', 'desc' => 'Enters the Concerto state, increasing ATK for all allies.']],
                'build_info' => null,
                'tier_data' => ['overall' => 'SS', 'role' => 'Support']
            ],
            [
                'name' => 'Boothill',
                'slug' => 'boothill',
                'rarity' => '5 Star',
                'element' => 'Physical',
                'role' => 'Hunt',
                'image_url' => 'https://raw.githubusercontent.com/Mar-7th/StarRailRes/master/icon/character/1315.png',
                'base_stats' => ['hp' => 1203, 'atk' => 620, 'def' => 436, 'spd' => 107],
                'skills' => [['type' => 'Skill', 'name' => 'Fanning the Hammer', 'desc' => 'Activates Standoff mode against an enemy.']],
                'build_info' => null,
                'tier_data' => ['overall' => 'S', 'role' => 'Break DPS']
            ],
        ];

        foreach ($characters as $char) {
            Character::create($char);
        }
    }
}