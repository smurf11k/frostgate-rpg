<?php
declare(strict_types=1);

$autoload = __DIR__ . '/../../vendor/autoload.php';
if (!file_exists($autoload)) {
    fwrite(STDERR, "Autoload not found. Run: composer install\n");
    exit(1);
}
require $autoload;

//stream_set_blocking(STDIN, true);

use App\Domain\Player\PlayerId;
use App\Domain\Character\CharacterId;
use App\Domain\Character\Character;
use App\Domain\Character\Policy\LevelingPolicy;

use App\Domain\Campaign\CampaignId;
use App\Domain\Campaign\CampaignRun;

use App\Infrastructure\EventBus\SimpleEventBus;

use App\Infrastructure\Handler\LogExperienceGainedHandler;
use App\Infrastructure\Handler\GiveLevelUpRewardsHandler;
use App\Infrastructure\Handler\ShowLevelUpAnimationHandler;

use App\Infrastructure\Handler\LogChoiceMadeHandler;
use App\Infrastructure\Handler\HandleEndingReachedHandler;

use App\Infrastructure\Repository\InMemoryCharacterRepository;
use App\Infrastructure\Repository\InMemoryCampaignRepository;

use App\Application\Service\GainExperienceHandler;
use App\Application\Command\GainExperienceCommand;

use App\Application\Service\MakeChoiceHandler;
use App\Application\Command\MakeChoiceCommand;

// ---------- helpers ----------
function typewrite(string $text, int $delayMicros = 12000): void {
    foreach (mb_str_split($text) as $ch) {
        echo $ch;
        usleep($delayMicros);
    }
    echo PHP_EOL;
}
function pause(int $ms): void { usleep($ms * 1000); }

function prompt(string $q): string {
    echo $q;
    $line = fgets(STDIN);

    if ($line === false) {
        echo PHP_EOL . "[SYSTEM] No interactive input detected. Exiting..." . PHP_EOL;
        exit(0);
    }

    return trim($line);
}


function hr(): void { echo str_repeat("─", 48) . PHP_EOL; }

// ---------- bootstrap domain ----------
$playerId = new PlayerId("P1");
$characterId = new CharacterId("C1");
$campaignId = new CampaignId("K1");

$character = new Character($characterId, $playerId, new LevelingPolicy());
$campaign  = new CampaignRun($campaignId, $playerId);

// ---------- event bus ----------
$bus = new SimpleEventBus();

// character events
$bus->subscribe(\App\Domain\Character\Event\ExperienceGainedEvent::class, new LogExperienceGainedHandler());
$bus->subscribe(\App\Domain\Character\Event\LevelUpEvent::class, new GiveLevelUpRewardsHandler());
$bus->subscribe(\App\Domain\Character\Event\LevelUpEvent::class, new ShowLevelUpAnimationHandler());

// campaign events
$bus->subscribe(\App\Domain\Campaign\Event\ChoiceMadeEvent::class, new LogChoiceMadeHandler());
$bus->subscribe(\App\Domain\Campaign\Event\EndingReachedEvent::class, new HandleEndingReachedHandler());

// ---------- repos ----------
$characterRepo = new InMemoryCharacterRepository($character);
$campaignRepo  = new InMemoryCampaignRepository($campaign);

// ---------- use-cases ----------
$xpUseCase = new GainExperienceHandler($characterRepo, $bus);
$choiceUseCase = new MakeChoiceHandler($campaignRepo, $bus);

// ---------- campaign content (UI-layer story) ----------
$scenes = [
    [
        "title" => "Scene 1: The Ruins",
        "text"  => "Snow bites your skin. In the ruins you find a sealed relic pulsing with cold light.",
        "choices" => [
            "1" => ["key" => "take_relic",      "impact" => -1, "desc" => "Take the relic (greed)"],
            "2" => ["key" => "leave_relic",     "impact" => +1, "desc" => "Leave it untouched (restraint)"],
        ],
        "xp" => 40,
    ],
    [
        "title" => "Scene 2: The Warden",
        "text"  => "A gate warden stops you. 'State your purpose.' His eyes scan your hands.",
        "choices" => [
            "1" => ["key" => "lie_to_warden",   "impact" => -1, "desc" => "Lie confidently"],
            "2" => ["key" => "tell_truth",      "impact" => +1, "desc" => "Tell the truth"],
        ],
        "xp" => 60,
    ],
    [
        "title" => "Scene 3: The Frost Gate",
        "text"  => "The Frost Gate hums. One last act decides whether it opens for you... or consumes you.",
        "choices" => [
            "1" => ["key" => "force_gate",      "impact" => -1, "desc" => "Force it open (risk)"],
            "2" => ["key" => "offer_sacrifice", "impact" => +1, "desc" => "Offer a sacrifice (honor)"],
        ],
        "xp" => 80,
    ],
];

// ---------- game loop ----------
typewrite("Frostgate — A Domain-Driven Text RPG\n");
typewrite("Tip: use 'Campaign' to progress story. Battles give XP.\n");
hr();

while (true) {
    $c = $characterRepo->get($characterId->value());
    $camp = $campaignRepo->get($campaignId->value());

    echo "Status: level={$c->level()} | xp={$c->xp()} | campaign_scene={$camp->sceneIndex()} | morality={$camp->morality()}";
    if ($camp->isFinished()) {
        echo " | ending=" . ($camp->ending()?->value ?? "n/a");
    }
    echo PHP_EOL;

    hr();
    echo "1) Fight: Kill Slime (+30 XP)\n";
    echo "2) Quest: Complete Quest (+120 XP)\n";
    echo "3) Arena: Win Arena (+80 XP)\n";
    echo "4) Campaign: Continue story\n";
    echo "5) Exit\n";
    hr();

    $choice = prompt("> ");

    if ($choice === '') {
        continue;
    }

    if ($choice === "5") {
        typewrite("Exiting. Bye.");
        break;
    }

    if (in_array($choice, ["1","2","3"], true)) {
        $map = [
            "1" => ["Kill Slime", 30],
            "2" => ["Complete Quest", 120],
            "3" => ["Win Arena", 80],
        ];
        [$name, $xp] = $map[$choice];

        echo "== {$name} (+{$xp} XP) ==\n";
        $xpUseCase->handle(new GainExperienceCommand($characterId->value(), $xp));
        echo PHP_EOL;
        continue;
    }

    if ($choice === "4") {
        if ($camp->isFinished()) {
            typewrite("Campaign already finished. Your fate is sealed.");
            echo PHP_EOL;
            continue;
        }

        $idx = $camp->sceneIndex();
        $scene = $scenes[$idx] ?? null;

        if ($scene === null) {
            typewrite("No more scenes.");
            echo PHP_EOL;
            continue;
        }

        typewrite($scene["title"], 9000);
        pause(150);
        typewrite($scene["text"], 11000);
        pause(120);

        echo PHP_EOL;
        foreach ($scene["choices"] as $k => $data) {
            echo "{$k}) {$data["desc"]}\n";
        }
        $pick = prompt("> ");

        if (!isset($scene["choices"][$pick])) {
            typewrite("Invalid choice.");
            echo PHP_EOL;
            continue;
        }

        $data = $scene["choices"][$pick];

        $choiceUseCase->handle(new MakeChoiceCommand(
            $campaignId->value(),
            $data["key"],
            (int)$data["impact"]
        ));

        $sceneXp = (int)$scene["xp"];
        echo "[SERVER] Story progress granted +{$sceneXp} XP\n";
        $xpUseCase->handle(new GainExperienceCommand($characterId->value(), $sceneXp));

        echo "[UI] ";
        foreach (["░","▒","▓","█","▓","▒","░"] as $ch) { echo $ch; usleep(35000); }
        echo PHP_EOL . PHP_EOL;

        $camp = $campaignRepo->get($campaignId->value());
        if ($camp->isFinished()) {
            hr();
            if ($camp->ending()?->value === 'good') {
                typewrite("The gate opens. The frost calms. You walk through as the chosen.", 11000);
            } else {
                typewrite("The gate cracks. Cold swallows your voice. The world forgets your name.", 11000);
            }
            hr();
            echo PHP_EOL;
        }

        continue;
    }

    typewrite("Unknown option.");
    echo PHP_EOL;
}
