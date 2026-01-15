<?php
declare(strict_types=1);

class OnlinePlayers
{
    private $pdo;
    private array $zones = [];

    public function __construct()
    {
        $this->pdo = require __DIR__ . '/config.php';
    }

    public function getOnlineList()
    {
        // Basic query for TrinityCore 3.3.5a
        // Adjust column names if using a different core version (e.g., AzerothCore, TrinityCore master)
        $sql = "SELECT guid, name, race, class, gender, level, zone FROM characters WHERE online = 1 ORDER BY name ASC";

        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (\PDOException $e) {
            // Log error in production
            return [];
        }
    }

    public function getRaceName($raceId)
    {
        $races = [
            1 => 'Human',
            2 => 'Orc',
            3 => 'Dwarf',
            4 => 'Night Elf',
            5 => 'Undead',
            6 => 'Tauren',
            7 => 'Gnome',
            8 => 'Troll',
            10 => 'Blood Elf',
            11 => 'Draenei'
        ];
        return $races[$raceId] ?? 'Unknown';
    }

    public function getFaction($raceId)
    {
        // Alliance races: Human(1), Dwarf(3), Night Elf(4), Gnome(7), Draenei(11)
        // Horde races: Orc(2), Undead(5), Tauren(6), Troll(8), Blood Elf(10)
        $alliance = [1, 3, 4, 7, 11];
        $horde = [2, 5, 6, 8, 10];

        if (in_array($raceId, $alliance)) {
            return 'Alliance';
        } elseif (in_array($raceId, $horde)) {
            return 'Horde';
        }
        return 'Neutral';
    }

    public function getZoneName($zoneId)
    {
        if (empty($this->zones)) {
            $this->loadZones();
        }
        return $this->zones[$zoneId] ?? 'Unknown Zone (' . $zoneId . ')';
    }

    private function loadZones()
    {
        $file = __DIR__ . '/resources/zone.txt';
        if (!file_exists($file)) {
            return;
        }

        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            // Format: Zone Name =ZoneID
            // Example: Dun Morogh =1
            $parts = explode('=', $line);
            if (count($parts) === 2) {
                $name = trim($parts[0]);
                $id = trim($parts[1]);
                $this->zones[$id] = $name;
            }
        }
    }

    public function getClassName($classId)
    {
        $classes = [
            1 => 'Warrior',
            2 => 'Paladin',
            3 => 'Hunter',
            4 => 'Rogue',
            5 => 'Priest',
            6 => 'Death Knight',
            7 => 'Shaman',
            8 => 'Mage',
            9 => 'Warlock',
            11 => 'Druid'
        ];
        return $classes[$classId] ?? 'Unknown';
    }

    public function getRaceImage($raceId, $gender)
    {
        $raceName = $this->getRaceName($raceId);
        if ($raceName === 'Unknown') {
            return '';
        }
        // Remove spaces and lowercase (e.g., "Night Elf" -> "nightelf")
        $raceSlug = strtolower(str_replace(' ', '', $raceName));
        $genderSlug = ($gender == 0) ? 'male' : 'female';

        return "resources/race/{$raceSlug}_{$genderSlug}.jpg";
    }

    public function getClassImage($classId)
    {
        $className = $this->getClassName($classId);
        if ($className === 'Unknown') {
            return '';
        }
        // Remove spaces and lowercase (e.g., "Death Knight" -> "deathknight")
        $classSlug = strtolower(str_replace(' ', '', $className));

        return "resources/class/{$classSlug}.jpg";
    }
}

