<?php
/**
 * Zentrale Teamtabelle (config/teams.php)
 *
 * Erste Zeile: Schutzzeile gegen direkten Aufruf (exit), danach CSV.
 * Format (Semikolon, UTF-8): ID;Langname;Mittelname;Kurzname;Aliase (Aliase mit | getrennt)
 *
 * Die Ligadateien (*.l98) bleiben unverändert. Beim Laden wird der Langname aus der
 * Datei (oder ein Alias) in der Tabelle gesucht. Bei einem Treffer kommen Lang-, Mittel-
 * und Kurzname aus der Tabelle, sonst bleiben die Werte aus der Datei.
 *
 * @version 0.1.0
 */
class LmoTeamTable
{
    private static $instance = null;
    private $rows = [];
    private $byName = [];
    private $byId = [];
    private $file;

    public static function get()
    {
        if (self::$instance === null) {
            self::$instance = new self(PATH_TO_CONFIGDIR . '/teams.php');
        }
        return self::$instance;
    }

    public function __construct($file)
    {
        $this->file = $file;
        $this->load();
    }

    public static function norm($name)
    {
        $name = str_replace(['´', '`', '’'], "'", $name);
        $name = preg_replace('/\s+/u', ' ', trim($name));
        return mb_strtolower($name, 'UTF-8');
    }

    private function load()
    {
        $this->rows = [];
        $this->byName = [];
        $this->byId = [];
        if (!is_readable($this->file)) {
            return;
        }
        $h = fopen($this->file, 'r');
        if (!$h) {
            return;
        }
        $first = true;
        while (($r = fgetcsv($h, 0, ';', '"', '')) !== false) {
            if ($first) {
                $first = false;
                if (isset($r[0])) {
                    $r[0] = preg_replace('/^\xEF\xBB\xBF/', '', $r[0]);
                }
                if (isset($r[0]) && !ctype_digit($r[0])) {
                    continue; // Schutzzeile in der ersten Zeile
                }
            }
            if (count($r) < 4 || !ctype_digit($r[0])) {
                continue;
            }
            $row = [
                'id' => (int)$r[0],
                'long' => $r[1],
                'mid' => $r[2],
                'short' => $r[3],
                'aliases' => (isset($r[4]) && $r[4] !== '') ? explode('|', $r[4]) : [],
            ];
            $this->rows[] = $row;
            $this->byId[$row['id']] = $row;
            $this->byName[self::norm($row['long'])] = $row['id'];
            foreach ($row['aliases'] as $alias) {
                $key = self::norm($alias);
                if (!isset($this->byName[$key])) {
                    $this->byName[$key] = $row['id'];
                }
            }
        }
        fclose($h);
    }

    public function all()
    {
        return $this->rows;
    }

    public function findById($id)
    {
        return isset($this->byId[(int)$id]) ? $this->byId[(int)$id] : null;
    }

    /**
     * Sucht einen Namen (Langname oder Alias). Die Anhänge " (A)" und " (N)" werden
     * abgetrennt und beim Ergebnis wieder an den Langnamen gehängt.
     */
    public function findByName($name)
    {
        $key = self::norm($name);
        if (isset($this->byName[$key])) {
            return $this->byId[$this->byName[$key]];
        }
        if (preg_match('/^(.*?)(?: \(([AN])\)| (II))$/u', trim($name), $m)) {
            $base = self::norm($m[1]);
            if (isset($this->byName[$base])) {
                $row = $this->byId[$this->byName[$base]];
                if (!empty($m[3])) { // zweite Mannschaft ohne eigenen Tabelleneintrag
                    $row['long'] .= ' II';
                    $row['mid'] = (mb_strlen($row['mid']) > 9 ? rtrim(mb_substr($row['mid'], 0, 9)) : $row['mid']) . ' II';
                    $row['short'] = mb_substr($row['short'], 0, 3) . '2';
                } else {
                    $row['long'] .= ' (' . $m[2] . ')';
                }
                $row['derived'] = true; // kein eigener Tabelleneintrag, die ID gehört dem Hauptverein
                return $row;
            }
        }
        return null;
    }

    /**
     * Ersetzt die Namen in den Arrays (Index 1..$anz) durch die Tabellenwerte.
     * Gibt die Dateiwerte zurück, damit sie beim Speichern erhalten bleiben.
     */
    public function apply(&$teams, &$teamm, &$teamk, $anz, $ids = [])
    {
        $orig = ['teams' => [], 'teamm' => [], 'teamk' => [], 'id' => [], 'applied' => ['teams' => [], 'teamm' => [], 'teamk' => []]];
        for ($i = 1; $i <= $anz; $i++) {
            if (!isset($teams[$i]) || $teams[$i] === '') {
                continue;
            }
            $row = null;
            if (isset($ids[$i]) && ctype_digit((string)$ids[$i])) {
                $row = $this->findById((int)$ids[$i]); // ID in der Ligadatei hat Vorrang vor dem Namen
            }
            if ($row === null) {
                $row = $this->findByName($teams[$i]);
            }
            if ($row === null) {
                continue;
            }
            $orig['teams'][$i] = $teams[$i];
            $orig['teamm'][$i] = isset($teamm[$i]) ? $teamm[$i] : '';
            $orig['teamk'][$i] = isset($teamk[$i]) ? $teamk[$i] : '';
            if (empty($row['derived'])) {
                $orig['id'][$i] = $row['id'];
            }
            $teams[$i] = $row['long'];
            $teamm[$i] = $row['mid'];
            $teamk[$i] = $row['short'];
            $orig['applied']['teams'][$i] = $teams[$i];
            $orig['applied']['teamm'][$i] = $teamm[$i];
            $orig['applied']['teamk'][$i] = $teamk[$i];
        }
        return $orig;
    }

    /**
     * Hängt einen Alias an einen vorhandenen Eintrag (mit Sperre). Gibt true zurück, wenn der Alias
     * danach gilt (auch wenn er schon vorhanden war), sonst false.
     */
    public function addAlias($id, $alias)
    {
        $alias = trim(str_replace([';', '|', "\r", "\n"], ' ', $alias));
        if ($alias === '' || !is_writable($this->file)) {
            return false;
        }
        $h = fopen($this->file, 'c+');
        if (!$h) {
            return false;
        }
        if (!flock($h, LOCK_EX)) {
            fclose($h);
            return false;
        }
        $lines = preg_split('/\r\n|\r|\n/', (string)stream_get_contents($h));
        $done = false;
        foreach ($lines as $k => $line) {
            $r = explode(';', $line);
            if (count($r) >= 4 && ctype_digit($r[0]) && (int)$r[0] === (int)$id) {
                $list = (isset($r[4]) && $r[4] !== '') ? explode('|', $r[4]) : [];
                foreach ($list as $a) {
                    if (self::norm($a) === self::norm($alias)) {
                        $done = true;
                    }
                }
                if (!$done) {
                    $list[] = $alias;
                    $r[4] = implode('|', $list);
                    $lines[$k] = implode(';', array_slice($r, 0, 5));
                    $done = true;
                    ftruncate($h, 0);
                    rewind($h);
                    fwrite($h, rtrim(implode("\n", $lines), "\n") . "\n");
                    fflush($h);
                }
                break;
            }
        }
        flock($h, LOCK_UN);
        fclose($h);
        $this->load();
        return $done;
    }

    /**
     * Namen, unter denen ein Logo gesucht wird: der übergebene Name, der Langname aus der Tabelle,
     * die Aliase (alte Schreibweisen) und zuletzt die Team-ID. Ohne Treffer nur der übergebene Name.
     */
    public function iconNames($name)
    {
        $names = [$name];
        $row = $this->findByName($name);
        if ($row !== null) {
            $names[] = $row['long'];
            // zweite Mannschaft ohne eigenen Eintrag: Logo des Hauptvereins
            if (preg_match('/^(.*?)(?: \((?:A|N)\)| II)$/u', trim($name), $m)) {
                $base = $this->findByName($m[1]);
                if ($base !== null) {
                    $row = $base;
                    $names[] = $base['long'];
                }
            }
            foreach ($row['aliases'] as $alias) {
                $names[] = $alias;
            }
            $names[] = (string)$row['id'];
        }
        return array_values(array_unique($names));
    }

    public function shortExists($short)
    {
        foreach ($this->rows as $r) {
            if (mb_strtolower($r['short'], 'UTF-8') === mb_strtolower(trim($short), 'UTF-8')) {
                return true;
            }
        }
        return false;
    }

    /**
     * Die ähnlichsten Tabelleneinträge zu einem Namen (für den Abgleich im Admin).
     */
    public function similar($name, $max = 3)
    {
        $strip = function ($n) {
            $n = self::norm($n);
            $n = preg_replace('/\b(1\.|fc|sv|vfl|vfb|tsv|sc|tus|spvgg|ssv|fsv|tsg|bsv|sg|vfr|kfc|fv|sk|ac|as|rc|cf)\b|\b\d{2,4}\b|[^\p{L}\p{N} ]/u', ' ', $n);
            return trim(preg_replace('/\s+/', ' ', $n));
        };
        $key = $strip($name);
        $score = [];
        if ($key === '') {
            return [];
        }
        foreach ($this->rows as $r) {
            $best = 0;
            foreach (array_merge([$r['long']], $r['aliases']) as $cand) {
                $ck = $strip($cand);
                if ($ck === '') {
                    continue;
                }
                $p = 0;
                similar_text($key, $ck, $p);
                if ($ck === $key) {
                    $p = 100;
                } elseif (strpos($ck, $key) !== false || strpos($key, $ck) !== false) {
                    $p = max($p, 80);
                }
                $best = max($best, $p);
            }
            if ($best >= 60) {
                $score[$r['id']] = $best;
            }
        }
        arsort($score);
        $out = [];
        foreach (array_slice($score, 0, $max, true) as $id => $p) {
            $out[] = $this->byId[$id];
        }
        return $out;
    }

    /**
     * Fügt einen Eintrag hinzu (mit Sperre). Gibt die neue ID zurück oder 0 bei Fehler.
     */
    public function add($long, $mid, $short)
    {
        $long = trim(str_replace([';', '|', "\r", "\n"], ' ', $long));
        $mid = trim(str_replace([';', '|', "\r", "\n"], ' ', $mid));
        $short = trim(str_replace([';', '|', "\r", "\n"], ' ', $short));
        if ($long === '' || $mid === '' || $short === '') {
            return 0;
        }
        $h = fopen($this->file, 'c+');
        if (!$h) {
            return 0;
        }
        if (!flock($h, LOCK_EX)) {
            fclose($h);
            return 0;
        }
        $this->load(); // aktueller Stand unter der Sperre
        $existing = $this->findByName($long);
        if ($existing !== null) {
            flock($h, LOCK_UN);
            fclose($h);
            return $existing['id'];
        }
        $max = 10000; // selbst aufgenommene Teams ab 10001, IDs bis 9999 gehören der Vorlage
        foreach ($this->rows as $r) {
            $max = max($max, $r['id']);
        }
        $id = $max + 1;
        fseek($h, 0, SEEK_END);
        if (ftell($h) === 0) {
            fwrite($h, "<?php exit(); ?>\nID;Langname;Mittelname;Kurzname;Aliase\n");
        }
        fwrite($h, $id . ';' . $long . ';' . $mid . ';' . $short . ";\n");
        fflush($h);
        flock($h, LOCK_UN);
        fclose($h);
        $this->load();
        return $id;
    }
}

/**
 * Langname eines Teams aus der Teamtabelle. Für Stellen, die die Ligadatei selbst einlesen.
 * Ohne Tabelle oder ohne Treffer kommt der übergebene Name zurück.
 */
function lmo_teamtable_name($name)
{
    if (!defined('PATH_TO_CONFIGDIR') || !is_file(PATH_TO_CONFIGDIR . '/teams.php')) {
        return $name;
    }
    $row = LmoTeamTable::get()->findByName($name);
    return $row === null ? $name : $row['long'];
}

/**
 * ID für das Speichern in die Ligadatei (Zeile ID= im Abschnitt [TeamN]). Wurde der Name nicht geändert,
 * gilt die ID von beim Laden, sonst die ID des neuen Namens. Leer, wenn das Team nicht in der Tabelle steht.
 */
function lmo_teamid_for_file($teams, $teamfile, $i)
{
    $current = isset($teams[$i]) ? $teams[$i] : '';
    if (isset($teamfile['applied']['teams'][$i]) && $teamfile['applied']['teams'][$i] === $current) {
        return isset($teamfile['id'][$i]) ? (string)$teamfile['id'][$i] : '';
    }
    if ($current === '' || !is_file(PATH_TO_CONFIGDIR . '/teams.php')) {
        return '';
    }
    $row = LmoTeamTable::get()->findByName($current);
    return ($row === null || !empty($row['derived'])) ? '' : (string)$row['id'];
}

/**
 * Wert für das Speichern in die Ligadatei: Wurde ein Name nicht geändert (ist noch der Wert
 * aus der Teamtabelle), bleibt der ursprüngliche Dateiwert erhalten.
 */
function lmo_teamname_for_file($values, $teamfile, $key, $i)
{
    $current = isset($values[$i]) ? $values[$i] : '';
    if (isset($teamfile['applied'][$key][$i]) && $teamfile['applied'][$key][$i] === $current) {
        return $teamfile[$key][$i];
    }
    return $current;
}
