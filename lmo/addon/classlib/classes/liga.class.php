<?php
/**
 * Liga
 *
 * Bildet das gesammte LigaFile als Objekt ab
 *
 * @package   classLib
 * @version  $Id: liga.class.php 569 2010-09-15 19:53:15Z jokerlmo $
 */
#[\AllowDynamicProperties]
class liga
{
    /**
    * Nummer der Liga,
    * @var integer
    * @access private
    */
    public $nr;

    /**
    * @var integer
    * @access private
    */
    public $count;

    /**
    * Mannschaften der Liga,
    * @var array of Team Objects
    * @access public
    */
    public $teams = [];

    /**
    * Name der Liga,
    * @var string
    * @access public
    */
    public $name;

    /**
    * Kurzbezeichnung der Liga,
    * @var string
    * @access public
    */
    public $kurz;

    /**
    * @access private
    */
    public $aktSpTag;

    /**
    * Partien der Liga,
    * @var array of Partien Objects
    * @access public
    */
    public $partien = [];

    /**
    * Spieltage der Liga,
    * @var array of Spieltag Objects
    * @access public
    */
    public $spieltage = [];

    /**
    * Vollständiger Pfad und Dateiname der Liga
    * @var string
    * @access public
    */
    public $fileName;

    /**
    * Timestamp des FileDatum
    * @var datetime
    * @access public
    */
    public $ligaDatum;

    /**
    * Inhalt des LigaFiles fileContent[Sektion][key] = value
    * @var array
    * @access private
    */
    public $sections = [];

    /**
    * Konstruktor
    *
    * @param string $name
    * @param string $kurz
    * @return liga
    */
    public function __construct($name = '', $kurz = '')
    {
        $this->name = $name;
        $this->kurz = $kurz;
    }

    /**
    * factory
    * die Funktion sucht den Parameter LigaType im Ligafile und gibt passend hierzu ein
    * Object der Klassen liga oder einer der Kindklassen zurück
    *
    * Aufruf: $liga = liga::factory($datei); danach $liga->loadFile($datei);
    *
    * @author markus Doerfling <markus@doerfling.net>
    * @since 2.8 RC2
    * @param file string Pfad zur Ligadatei (*.l98)
    * @return object ein object passend zum Ligafile, null wenn die Datei fehlt
    */
    public static function factory($file)
    {
        if (!is_file($file)) {
            return null;
        }
        // FIX (PHP 8): statisch, damit liga::factory() keinen Fatal Error mehr auslöst.
        // Klassenname der Kindklassen ist "liga<Typ>" (z. B. ligaFussball); die alte
        // Schreibweise "<Typ>Liga" wird weiterhin geprüft. Fehlt LigaType, gibt es eine liga.
        $content = (string)file_get_contents($file);
        if (preg_match('/^LigaType=(\w+)/m', $content, $ligaType)) {
            $typ = ucfirst(strtolower($ligaType[1]));
            foreach (['liga' . $typ, $typ . 'Liga'] as $className) {
                if (class_exists($className) && is_a($className, 'liga', true)) {
                    return new $className();
                }
            }
        }
        return new liga();
    }

    /**
    * Gibt die Anzahl der teilnehmenden Mannschaften zurück
    *
    * @access public
    * @return integer Anzahl der Teilnehmenden Mannschaften
    */
    public function teamCount()
    {
        return count($this->teams);
    }

    /**
    * Fügt ein Teamobjekt zur Liga hinzu
    *
    * @access private
    * @param object neuesTeam Object des neuen Teams
    */
    public function addTeam(&$neuesTeam)
    {
        $this->teams[] = $neuesTeam; // Das muss so sein
    }

    /**
    * Gibt die Referenz auf das Teamobjekt zu einem Teamnamen zurück
    *
    * @access public
    * @param string teamName Name des gesuchten Teams
    * @return object das gesuchte Team als Object
    */
    public function &teamForName($teamName)
    {
        $count = $this->teamCount();
        $i = 0;
        $found = -1;
        $selectedTeam = null;
        while (($i < $count) && ($found != 0)) {
            $found = strcmp($this->teams[$i]->name, $teamName);
            //     $found = $this->teams[$i]->name == $teamName?0:-1;
            $i++;
        }
        if ($found == 0) {
            return $this->teams[$i - 1];
        }
        return $selectedTeam;
    }

    /**
    * Gibt die Referenz auf das Teamobjekt zu einer Teamnummer zurück
    *
    * @access public
    * @param integer teamNumber Nummer des gesuchten Teams
    * @return object
    */
    public function &teamForNumber($teamNumber)
    {
        $result = null;
        if (isset($teamNumber) && $teamNumber > 0 && $teamNumber <= $this->teamCount()) {
            $result = $this->teams[$teamNumber - 1];
        }
        return $result;
    }

    /**
    * Gibt ein Array mit Strings zurück, in dem sämtliche Mannschaftsnamen enthalten sind
    *
    * @access public
    * @return array Alle Namen der Teilnehmenden Mannschaften
    */
    public function teamNames()
    {
        $teamArray = [];
        foreach ((array)$this->teams as $team) {
            $teamArray[] = (string)$team->name;
        }
        return $teamArray;
    }

    /**
    * Gibt die Anzahl der Partien der gesamten Liga
    *
    * @access public
    * @return integer Anzahl der Partien
    */
    public function partienCount()
    {
        return count($this->partien);
    }

    /**
    * Fügt eine Partie zur Liga hinzu
    *
    * @access private
    * @param object neuePartie Partie die hinzugefügt werden soll
    * @return void
    */
    public function addPartie(&$neuePartie)
    {
        $this->partien[] = $neuePartie;
    }
    /**
    * Gibt die Referenz auf das Partieobjekt zu einer Nummer zurück
    *
    * @access public
    * @param integer number Nummer der gesuchten Partie
    * @return object gesuchte Partie oder null wenn partie nicht gefunden wurde
    */
    public function &partieForNumber($number)
    {
        $result = null;
        // Bugfix 13.10.04    if (isset($number) && $nNumber > 0 && $number <= $this->partienCount())
        if (isset($number) && $number > 0 && $number <= $this->partienCount()) {
            $result = $this->partien[$number - 1];
        }
        return $result;
    }

    /**
    * Gibt die Referenz auf das Partieobjekt zurück, an der die Mannschaften
    * aufeinandertreffen
    *
    * @access public
    * @deprecated
    * @see liga::allPartieForTeams
    * @param object heim TeamObject der Heimmannschaft
    * @param object gast TeamObject der Gastmannschaft
    * @return object die gesuchte Partie als Object, wenn die Partie nicht gefunden wurde null
    */
    public function &partieForTeams(&$heim, &$gast)
    {
        $partien = $this->allPartieForTeams($heim, $gast, false);
        // FIX (PHP 8): allPartieForTeams() liefert null, wenn es keine Partie gibt
        $partie = is_array($partien) ? $partien[0] : null;
        return $partie;
    }

    /**
    * Gibt ein Array von Referenzen auf die Partieobjekte zurück, an denen die Mannschaften
    * aufeinandertreffen - wenn der dritte Parameter both gesetzt ist, werden Partien
    * a vs b UND b vs a zurückgegeben

    * @access public
    * @param object Object der Heimmannschaft
    * @param object Object der Gastmannschaft
    * @param boolean Wenn true werden auch Rückspiele zurückgegeben
    * @return array Alle gesuchten Partien (Objecte)
    */
    public function &allPartieForTeams(&$heim, &$gast, $both = false)
    {
        $result = [];
        foreach ($this->partien as $aPartie) {
            if (($aPartie->heim == $heim && $aPartie->gast == $gast) || ($both && $aPartie->heim == $gast && $aPartie->gast == $heim)) {
                $result[] = $aPartie;
            }
        }
        if (empty($result[0])) {
            // FIX (PHP 8): "Only variable references should be returned by
            // reference"-Notice bei direktem "return null" in einer
            // function &...().
            $noResult = null;
            return $noResult;
        } else {
            return $result;
        }
    }

    /**
    * Gibt die Referenz auf das Partieobjekt zurück, an der die Mannschaften
    * mit den anzugebenen Namen aufeinandertreffen
    *
    * @access public
    * @param string heimName Name der gesuchten Heimmannschaft
    * @param string gastName Name der gesuchten Gastmannschaft
    * @return object Object der gesuchten Partie
    */
    public function &partieForTeamNames($heimName, $gastName)
    {
        $heimName = strtolower($heimName);
        $gastName = strtolower($gastName);
        $result = null;
        foreach ($this->partien as $aPartie) {
            if ((strtolower($aPartie->heim->name) == $heimName) && (strtolower($aPartie->gast->name) == $gastName)) {
                $result = $aPartie;
                break;
            }
        }
        return $result;
    }

    /**
    * Gibt ein multidim Array zurück, das die sortierten partien enthält,
    * Aufbau array[0..n](
    *     'date' [timestamp des Spieldatums]
    *     'spTag' [integer],
    *     'spieltag' [Object spieltag]
    *     'partie' [Object partie]
    * )
    *
    * @access public
    * @param boolean roundSort gibr an ob nach Spieltag sortiert werden soll
    * @param string sortDir Sortier Richtung
    * @param object team
    * @return Array
    */
    public function gamesSorted($roundSort = true, $sortDir = SORT_ASC, &$team = null)
    {
        $games = [];
        $sort_1 = [];  // FIX: initialisieren, sonst Undefined variable wenn keine Spiele vorhanden
        $sort_2 = [];  // FIX: initialisieren, sonst Undefined variable wenn keine Spiele vorhanden
        foreach ($this->spieltage as $spieltag) {
            foreach ($spieltag->partien as $partie) {
                if ($partie->heim == $team || $partie->gast == $team || is_null($team)) {
                    $sort_1[] = $partie->zeit;
                    $sort_2[] = $spieltag->nr;
                    $games[] = [
                      'date' => $partie->zeit,
                      'spTag' => $spieltag->nr,
                      'spieltag' => $spieltag,
                      'partie' => $partie
                    ];
                }
            }
        }
        if (empty($games)) {  // FIX: array_multisort auf leere Arrays vermeiden
            return $games;
        }
        if ($roundSort) {
            array_multisort($sort_2, $sortDir, $sort_1, $sortDir, $games);
        } else {
            array_multisort($sort_1, $sortDir, $games);
        }
        return $games;
    }

    /**
    * Gibt ein multidim Array zurück, das die sortierten partien einer bestimmten Mannschaft enthält,
    * Aufbau array[0..n](
    *     'spieltag' [Object spieltag]
    *     'partie' [Object partie]
    * )
    *
    * @access public
    * @return Array
    */

    public function gamesSortedForTeam($team = null, $roundSort = true, $sortDir = SORT_ASC)
    {
        if (!is_a($team, 'team')) {  // Wurde nichts angegeben wird das Fav. Team verwendet
            $team = $this->teamForNumber($this->options->keyValues['favTeam']);
        }
        return $this->gamesSorted($roundSort, $sortDir, $team);
    }

    /**
    * Fügt einen Spieltag zur Liga hinzu
    *
    * @access private
    * @param object Object des neuen Spieltags
    * @return void
    */
    public function addSpieltag(&$neuerSpieltag)
    {
        $this->spieltage[] = $neuerSpieltag;
    }

    /**
    * Gibt die Anzahl der Spieltage der Liga zurück
    *
    * @access public
    * @return interger Anzahl der Spieltage
    */
    public function spieltageCount()
    {
        return count($this->spieltage);
    }

    /**
    * Gibt die Referenz des Spieltags mit der angegebenen Nummer zurück
    *
    * @access public
    * @param integer spTagNr gesuchter Spieltag
    * @return object Spieltag der Nummer
    */
    public function &SpieltagForNumber($spTagNr)
    {
        $count = $this->spielTageCount();
        if ($spTagNr > $count) {
            $spTagNr = $count;
        }
        $i = -1;
        $found = -1;
        $selectedTag = null;
        while (($i < $count) && ($found != 0)) {
            $i++;
            if (isset($this->spieltage[$i])) {
                $found = strcmp($this->spieltage[$i]->nr, $spTagNr);
            }
        }
        if ($found == 0) {
            return $this->spieltage[$i];
        }
        // FIX (PHP 8): "Only variable references should be returned by
        // reference"-Notice bei direktem "return null" - $selectedTag ist
        // bereits oben mit null vorinitialisiert.
        return $selectedTag;
    }

    /**
    * Gibt die Referenz des aktuellen Spieltags zurück
    *
    * @access public
    * @return object aktueller Spieltag
    */
    public function &aktuellerSpieltag()
    {
        $result = null;
        // FIX: Actual ist die Spieltagsnummer (ab 1), nicht der Array-Index (ab 0).
        $aktSpTagNr = (int)($this->options->keyValues['Actual'] ?? 0);
        if ($aktSpTagNr >= 1) {
            $result = &$this->spieltagForNumber($aktSpTagNr);
        }
        return $result;
    }

    /**
    * Gibt Partienen HTML Formatiert direkt aus
    *
    * @access public
    * @return void
    */
    public function showPartienHTML()
    {
        echo "<BR>Liga = $this->name";
        foreach ($this->partien as $partie) {
            $partie->showDetailsHTML();
        }
    }

    /**
    * DEBUGGING: Gibt Details des Spieltages aus
    *
    * @access public
    * @return string
    */
    public function showDetails()
    {
        echo "LigaName = $this->name\n";
        foreach ($this->spieltage as $spTag) {
            $spTag->showDetails();
        }
    }

    /**
    * Gibt Details des Spieltages HTML Formatiert direkt aus
    *
    * @access public
    * @return void
    */
    public function showDetailsHTML()
    {
        echo "<BR>Liga = $this->name";
        foreach ($this->spieltage as $spTag) {
            $spTag->showDetailsHTML();
        }
    }

    /**
    * Gibt das FileDatum als String zurück. Wird keine Formatierung angegeben,
    * wird die Standardformatierung aus den Ligaoptionen verwendet
    *
    * @access public
    * @see date()
    * @param string dateFormat gewünschtes Ausgabeformat (siehe date())
    * @return String
    */
    public function ligaDatumAsString($dateFormat = null)
    {
        $dateFormat = !is_null($dateFormat) ? $dateFormat : $this->options->keyValues['DatF'];
        return date($dateFormat, $this->ligaDatum);
    }

    /**
    * Prüft ob die Option exestiert und gibt diese zurück
    *
    * Prüft ob die Option exestiert und wenn ja wird diese Option zurückgegeben
    * und aus dem Array gelöscht
    *
    * @access public
    * @param string key gewünschte Option
    * @param array array array mit den Optionen
    * @return string
    */
    public function getIniData($key, &$array, $partie = null)
    {
        $result = '';
        if (is_array($array)) {
            if (!is_null($partie) && array_key_exists($key, $array[$partie])) {
                $result = $array[$partie][$key];
                unset($array[$partie][$key]); // löschen da jetzt bekannt
            } elseif (array_key_exists($key, $array)) {
                $result = $array[$key];
                unset($array[$key]); // löschen da jetzt bekannt
            }
        }
        return $result;
    }

    /**
    * Lädt das angegebene LigaFile und erstellt den Objektbaum
    *
    * @access public
    * @param string fileName Pfad zum Ligafile (*.l98)
    * @return Boolean
    */
    public function loadFile($fileName = '')
    {
        $iniData = [];
        $status = false;  // FIX: initialisieren, sonst Undefined variable wenn Datei nicht existiert
        if (file_exists($fileName) && !empty($fileName) && !is_dir($fileName)) {
            $this->ligaDatum = filemtime($fileName);
            // ligaFile in einen kompletten String einlesen
            $ligaFile = implode('', file($fileName));
            // sectionen suchen und die einzelnen Sectionen in Array $sections speichern
            preg_match_all('/^\[([^\]]+)+\][^\[]+/m', $ligaFile, $sections, PREG_PATTERN_ORDER);
            for ($y = 0; $y < count($sections[0]); $y++) {
                // Parameter und werte trennen
                preg_match_all('/^([^=\[]+)=(.*)/m', $sections[0][$y], $parameter, PREG_PATTERN_ORDER);
                for ($i = 0, $partieNumber = 0; $i < count($parameter[0]); $i++) {
                    if (!str_contains(strtolower($sections[1][$y]), 'round') || preg_match('/^D[12]$|^MO$/', trim($parameter[1][$i]))) {
                        // andere Section oder SpieltagParameter
                        $iniData[$sections[1][$y]][trim($parameter[1][$i])] = trim($parameter[2][$i]);
                    } else {
                        // Partie Filtern
                        if (!preg_match('/([a-zA-Z]+)([\d]+)/', trim($parameter[1][$i]), $infoPerPartie)) {
                            continue; // Parameter passt nicht zum erwarteten Format
                        }
                        // $infoPerPartie -> 0 kompletter treffer / 1 Art des Parameters (GA/GB ...) / 2 Nummer der Partie
                        if (!isset($gameNumber)) {
                            $gameNumber = 0;
                        }
                        if ($infoPerPartie[1] == 'TA') {
                            $partieNumber++;
                            $gameNumber = 0;
                        }
                        if (preg_match('/^T[AB]$/', $infoPerPartie[1])) {
                            $iniData[$sections[1][$y]][$partieNumber][$infoPerPartie[1]] = trim($parameter[2][$i]);
                        } else {
                            if ($infoPerPartie[1] == 'GA') {
                                $gameNumber++;
                                $iniData[$sections[1][$y]][$partieNumber][$gameNumber]['SpNr'] = $infoPerPartie[2];
                            }
                            $iniData[$sections[1][$y]][$partieNumber][$gameNumber][$infoPerPartie[1]] = trim($parameter[2][$i]);
                        }
                    }
                }
            }

            $tCounter = 1;
            foreach ($iniData['Teams'] as $key => $value) {
                if (isset($iniData['Team' . $tCounter]) && $iniData['Team' . $tCounter] != '') {
                    $teamKurz = $iniData['Teamk'][$key];
                    $teamMittel = isset($iniData['Teamm'][$key]) ? $iniData['Teamm'][$key] : '';
                    $team = new team($value, $teamKurz, $key, $teamMittel);
                    $teamDetails = $iniData['Team' . $tCounter];
                    foreach ($teamDetails as $detailsKey => $detailsValue) {
                        if (isset($detailsKey) && $detailsKey != '') {
                            $team->keyValues[$detailsKey] = $detailsValue;
                        }
                    }
                    $this->addTeam($team);
                    unset($iniData['Team' . $tCounter]);  // weg damit weil bekannt
                    $tCounter++;
                }
            }
            unset($iniData['Teams']);  // weg damit weil bekannt
            unset($iniData['Teamk']);  // weg damit weil bekannt
            unset($iniData['Teamm']);  // weg damit weil bekannt
            // Debug-Ausgabe nur für den Voll-Admin (gibt Dateipfade preis), Werte werden escaped
            if (isset($_GET['clibd']) && $_GET['clibd'] == 1 && isset($_SESSION['lmouserok']) && $_SESSION['lmouserok'] == 2) {
                echo '<pre>classlib ' . CLASSLIB_VERSION_NR
                    . ' loadFile(' . htmlspecialchars((string)$fileName, ENT_QUOTES, 'UTF-8') . ') call from File ' . htmlspecialchars((string)$_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') . '</pre>';
            }
            // Partien einlesen
            $rCounter = 1;
            while (!empty($iniData['Round' . $rCounter])) {
                $roundSektion = 'Round' . $rCounter;
                $startDate = preg_split('/\./', $this->getIniData('D1', $iniData[$roundSektion]));
                $endDate = preg_split('/\./', $this->getIniData('D2', $iniData[$roundSektion]));
                if (count($startDate) != 3 || checkDate($startDate[1], $startDate[0], $startDate[2]) === false) {  // FIX: or → ||
                    $startTime = null;
                } else {
                    $startTime = mktime(0, 0, 0, (int)$startDate[1], (int)$startDate[0], (int)$startDate[2]);
                }

                if (count($endDate) != 3 || checkDate($endDate[1], $endDate[0], $endDate[2]) === false) {  // FIX: <> → != und or → ||
                    $endTime = null;
                } else {
                    $endTime = mktime(0, 0, 0, (int)$endDate[1], (int)$endDate[0], (int)$endDate[2]);
                }

                $spieltag = new spieltag($rCounter, $startTime, $endTime);
                // Modus des Spieltags
                $spieltag->setModus($this->getIniData('MO', $iniData[$roundSektion]));
                for ($pCounter = 1; isset($iniData[$roundSektion][$pCounter]['TA']); $pCounter++) {
                    $heimTeam = &$this->teamForNumber($this->getIniData('TA', $iniData[$roundSektion], $pCounter));
                    $gastTeam = &$this->teamForNumber($this->getIniData('TB', $iniData[$roundSektion], $pCounter));
                    $partienNumber = 0;
                    do {  // if ($spieltag->getModus() < 1)
                        $theim = $this->getIniData('GA', $iniData[$roundSektion][$pCounter], ++$partienNumber);
                        $tgast = $this->getIniData('GB', $iniData[$roundSektion][$pCounter], $partienNumber);
                        $notiz = $this->getIniData('NT', $iniData[$roundSektion][$pCounter], $partienNumber);
                        $zeit = $this->getIniData('AT', $iniData[$roundSektion][$pCounter], $partienNumber);

                        if (!$spielNr = $this->getIniData('SpNr', $iniData[$roundSektion][$pCounter], $partienNumber)) {
                            $spielNr = strval($pCounter) . strval($partienNumber);
                        }

                        if ($partienNumber % 2) {
                            $partie = new partie($spielNr, $zeit, $notiz, $heimTeam, $gastTeam, $theim, $tgast);
                        } else {
                            $partie = new partie($spielNr, $zeit, $notiz, $gastTeam, $heimTeam, $theim, $tgast);
                        }

                        // Spielbericht
                        $partie->setreportUrl($this->getIniData('BE', $iniData[$roundSektion][$pCounter], $partienNumber));
                        // Spielende (normal / n.V. / n.E ...)
                        $partie->setSpielEnde($this->getIniData('SP', $iniData[$roundSektion][$pCounter], $partienNumber));
                        // Alle Anderen bisher unbekannten Parameter
                        $partie->setParameter($iniData[$roundSektion][$pCounter][$partienNumber]);
                        $this->addPartie($partie);  // Partien werden zusätzlich zu der Liga hinzugefügt
                        $spieltag->addPartie($partie);
                    } while ($partienNumber < $spieltag->getModus());
                }
                $this->addSpieltag($spieltag);
                unset($iniData[$roundSektion]); // weg damit weil bekannt
                $rCounter++;
            }
            // Options einlesen erst zum schluss um teams,rounds zu setzen
            $optionDetails = $iniData['Options'];
            $options = new optionsSektion($this, $optionDetails);

            // Liganame setzen
            if (isset($optionDetails['Name']) && $optionDetails['Name'] != '') {
                if ($this->name == '') {
                    $this->name = $optionDetails['Name'];
                } else {
                    $optionDetails['Name'] = $this->name;
                }
            }
            foreach ($optionDetails as $detailsKey => $detailsValue) {
                if (isset($detailsKey) && $detailsKey != '') {
                    $options->keyValues[$detailsKey] = $detailsValue;
                }
            }
            $this->options = &$options;
            unset($iniData['Options']);  // weg damit weil bekannt
            $this->sections = $iniData;  // unbekannte Sectionen speichern
            $this->fileName = $fileName;
            $this->ligaDatum = filemtime($fileName);
            $status = true;
        }
        return $status;
    }

    /**
    * Lädt eine Liga aus der MySQL/MariaDB-Datenbank und erstellt denselben
    * Objektbaum wie loadFile() (teams, spieltage, partien, options).
    *
    * Drop-in-Ersatz für loadFile() im Viewer-Addon (DB-Migration):
    *   $liga = new liga();
    *   $liga->loadFromDb($pdo, 'bundesliga.l98');           // subdir=''
    *   $liga->loadFromDb($pdo, 'bundesliga.l98', 'archiv/'); // mit subdir
    *
    * @access public
    * @param PDO $pdo bestehende Datenbankverbindung
    * @param string $fileName Dateiname der Liga (z.B. "bundesliga.l98"),
    *                          ENTSPRICHT lmo_ligen.file_name. Kann auch einen
    *                          Pfad wie "archiv/bundesliga.l98" enthalten,
    *                          dann wird $subdir daraus abgeleitet.
    * @param string $subdir Unterordner relativ zu dirliga (z.B. "archiv/"),
    *                        entspricht lmo_ligen.subdir
    * @return Boolean
    */
    public function loadFromDb($pdo, $fileName = '', $subdir = '')
    {
        $status = false;
        if (!($pdo instanceof PDO) || $fileName === '') {
            return $status;
        }

        // FIX: Alle DB-Zugriffe in try/catch - eine fehlende Tabelle
        // (z.B. unvollständiges Schema) oder ein DB-Fehler durfte hier nicht
        // als unbehandelte PDOException bis zum Aufrufer durchschlagen
        // (Fatal Error -> HTTP 500). loadFromDb() liefert in diesem Fall
        // analog zu loadFile() bei fehlender Datei einfach false zurück.
        try {

            // Pfadanteil aus $fileName herauslösen, falls vorhanden
            // (z.B. "archiv/bundesliga.l98" -> subdir="archiv/", file="bundesliga.l98")
            $file = $fileName;
            if (str_contains($file, '/')) {
                $subdir = rtrim(dirname($file), '/') . '/';
                $file = basename($file);
            }
            $subdir = ($subdir === '' || $subdir === '/') ? '' : $subdir;

            // ── Liga-Datensatz laden ─────────────────────────────────────────────
            $stmtLiga = $pdo->prepare('
            SELECT * FROM lmo_ligen
            WHERE subdir = ? AND file_name = ?
            LIMIT 1
        ');
            $stmtLiga->execute([$subdir, $file]);
            $row = $stmtLiga->fetch();

            if (!$row && $subdir !== '') {
                // Fallback: ohne Subdir versuchen (wie lmo-openfile-db.php)
                $stmtLiga->execute(['', $file]);
                $row = $stmtLiga->fetch();
            }

            if (!$row) {
                return $status;
            }

            $ligaId = (int)$row['id'];
            $lmtype = (int)$row['lmtype'];

            // ── Teams laden ──────────────────────────────────────────────────────
            $stmtTeams = $pdo->prepare('
            SELECT * FROM lmo_teams WHERE liga_id = ? ORDER BY team_nr
        ');
            $stmtTeams->execute([$ligaId]);
            $teamRows = $stmtTeams->fetchAll();

            // Map team_nr -> team-Objekt (für Verweise aus den Spielen)
            $teamsByNr = [];
            foreach ($teamRows as $t) {
                $nr = (int)$t['team_nr'];
                $name = stripslashes($t['name_lang']);
                $kurz = $t['name_kurz'] ?: '';
                $mittel = $t['name_mittel'] ?: '';

                $team = new team($name, $kurz, $nr, $mittel);

                // Strafen / Bonuswerte aus lmo_teams (nur Liga-Modus relevant,
                // siehe optionsSektion-Defaults SP/SM/TOR1/TOR2/STDA)
                $team->keyValues['SP'] = (int)($t['strafp'] ?? 0);
                $team->keyValues['SM'] = (int)($t['strafm'] ?? 0);
                $team->keyValues['TOR1'] = (int)($t['torkorrektur1'] ?? 0);
                $team->keyValues['TOR2'] = (int)($t['torkorrektur2'] ?? 0);
                $team->keyValues['STDA'] = $t['strafdat'] ?: 0;
                $team->keyValues['URL'] = $t['url'] ?: '';
                $team->keyValues['NOT'] = $t['notiz'] ?: '';

                $this->addTeam($team);
                $teamsByNr[$nr] = &$this->teams[count($this->teams) - 1];
            }

            // ── Spieltage + Spiele laden ─────────────────────────────────────────
            $stmtRunden = $pdo->prepare('
            SELECT * FROM lmo_spieltage WHERE liga_id = ? ORDER BY runde_nr
        ');
            $stmtRunden->execute([$ligaId]);
            $rundenRows = $stmtRunden->fetchAll();

            if ($lmtype == 0) {
                $stmtSpiele = $pdo->prepare('
                SELECT * FROM lmo_spiele WHERE liga_id = ? ORDER BY runde_nr, match_nr
            ');
            } else {
                $stmtSpiele = $pdo->prepare('
                SELECT * FROM lmo_spiele WHERE liga_id = ? ORDER BY runde_nr, match_nr, ko_slot
            ');
            }
            $stmtSpiele->execute([$ligaId]);
            $spielRows = $stmtSpiele->fetchAll();

            // Spiele nach runde_nr gruppieren
            $spieleByRunde = [];
            foreach ($spielRows as $sp) {
                $spieleByRunde[(int)$sp['runde_nr']][] = $sp;
            }

            foreach ($rundenRows as $rd) {
                $rundeNr = (int)$rd['runde_nr'];

                // Start-/Endzeit der Runde als Unix-Timestamp (analog loadFile():
                // dort wird D1/D2 im Format dd.mm.yyyy erwartet; in der DB liegen
                // datum1/datum2 als Y-m-d vor)
                $startTime = null;
                if (!empty($rd['datum1'])) {
                    $ts = strtotime($rd['datum1']);
                    if ($ts !== false) {
                        $startTime = $ts;
                    }
                }
                $endTime = null;
                if (!empty($rd['datum2'])) {
                    $ts = strtotime($rd['datum2']);
                    if ($ts !== false) {
                        $endTime = $ts;
                    }
                }

                $spieltag = new spieltag($rundeNr, $startTime, $endTime);
                if ($lmtype == 0) {
                    $spieltag->setModus(0);
                } else {
                    $spieltag->setModus((int)($rd['modus'] ?? 1));
                }

                foreach ($spieleByRunde[$rundeNr] ?? [] as $sp) {
                    $heimNr = (int)$sp['team_a'];
                    $gastNr = (int)$sp['team_b'];

                    // KO-Modus: Spiele mit team_a=NULL und team_b=NULL sind noch nicht
                    // vergeben (z.B. Halbfinale bevor die Paarungen feststehen).
                    // Diese Platzhalter-Slots werden übersprungen, analog zum
                    // loadFile()-Verhalten (dort werden TA=0/TB=0-Zeilen nie als
                    // Partie angelegt).
                    if ($lmtype !== 0 && $heimNr === 0 && $gastNr === 0) {
                        continue;
                    }

                    // FIX: teamForNumber() liefert null, falls Team-Nr unbekannt
                    // (z.B. noch nicht angelegte Slots) - dann Platzhalter-Team
                    // verwenden, damit $partie->heim/->gast nie null sind und
                    // spätere ->name/->nr Zugriffe nicht mit
                    // "Attempt to read property on null" abbrechen.
                    if (isset($teamsByNr[$heimNr])) {
                        $heimTeam = &$teamsByNr[$heimNr];
                    } else {
                        $placeholder = new team('', '', $heimNr, '');
                        $heimTeam = $placeholder;
                    }
                    if (isset($teamsByNr[$gastNr])) {
                        $gastTeam = &$teamsByNr[$gastNr];
                    } else {
                        $placeholder = new team('', '', $gastNr, '');
                        $gastTeam = $placeholder;
                    }

                    $goalA = $sp['goal_a'];
                    $goalB = $sp['goal_b'];
                    $hTore = ($goalA === '_' || $goalA === '' || $goalA === null) ? -1 : (int)$goalA;
                    $gTore = ($goalB === '_' || $goalB === '' || $goalB === null) ? -1 : (int)$goalB;

                    $zeit = !empty($sp['anstoss_ts']) ? (int)$sp['anstoss_ts'] : null;
                    $notiz = $sp['notiz'] ?? '';

                    $spielNr = (int)$sp['match_nr'];

                    $partie = new partie($spielNr, $zeit, $notiz, $heimTeam, $gastTeam, $hTore, $gTore);
                    $partie->setreportUrl($sp['bericht'] ?? '');

                    // 'spez' in lmo_spiele kodiert n.V./i.E. (1/2), entspricht
                    // SP im .l98-Format -> spielEnde
                    $spezVal = (int)($sp['spez'] ?? 0);
                    $partie->setSpielEnde($spezVal);

                    $this->addPartie($partie);
                    $spieltag->addPartie($partie);
                }

                $this->addSpieltag($spieltag);
            }

            // ── Options-Sektion aufbauen ──────────────────────────────────────────
            // Mapping lmo_ligen-Spalten -> .l98-Options-Keys (siehe optionsSektion
            // Default-keyValues sowie lmo-openfile-db.php für dieselbe Zuordnung)
            $optionDetails = [
                'Title' => "<acronym title='Liga Manager Online " . (defined('CLASSLIB_VERSION') ? CLASSLIB_VERSION : '') . "'>LMO</acronym>",
                'Name' => $row['liga_name'],
                'Type' => $lmtype,
                'Teams' => (int)$row['anz_teams'],
                'Rounds' => count($rundenRows),
                'Matches' => $this->spieltageMaxPartien(),
                'Actual' => (int)$row['aktueller_st'],
                'Kegel' => (int)$row['kegel'],
                'HandS' => (int)$row['hands'],
                'PointsForWin' => (int)$row['pns'],
                'PointsForDraw' => (int)$row['pnu'],
                'PointsForLost' => (int)$row['pnn'],
                'XtraS' => (int)$row['pxs'],
                'XtraU' => (int)$row['pxu'],
                'XtraV' => (int)$row['pxn'],
                'SpezS' => (int)$row['pps'],
                'SpezU' => (int)$row['ppu'],
                'SpezV' => (int)$row['ppn'],
                'Spez' => (int)$row['spez'],
                'HideDraw' => (int)$row['hidr'],
                'OnRun' => (int)$row['onrun'],
                'MinusPoints' => (int)$row['minus'],
                'Direct' => (int)$row['direkt'],
                'Champ' => (int)$row['champ'],
                'CL' => (int)$row['anzcl'],
                'CK' => (int)$row['anzck'],
                'UC' => (int)$row['anzuc'],
                'AR' => (int)$row['anzar'],
                'AB' => (int)$row['anzab'],
                'namePkt' => $row['name_pkt'] ?: 'Pkt.',
                'nameTor' => $row['name_tor'] ?: 'Tore',
                'DatC' => (int)$row['datc'],
                'DatS' => (int)$row['dats'],
                'DatM' => (int)$row['datm'],
                'DatF' => $row['datf'] ?: 'd.m.Y H:i',
                'urlT' => (int)$row['urlt'],
                'urlB' => (int)$row['urlb'],
                'Graph' => (int)$row['kurve'],
                'Kreuz' => (int)$row['kreuz'],
                'Tabelle' => (int)$row['tabelle'],
                'Ligastats' => (int)$row['ligastats'],
                'Plan' => (int)$row['plan'],
                'Ergebnis' => (int)$row['ergebnis'],
                'mittore' => (int)$row['mittore'],
                'favTeam' => (int)$row['favteam'],
                'selTeam' => (int)$row['selteam'],
                'kurve1' => (int)$row['stat1'],
                'kurve2' => (int)$row['stat2'],
                'tableHinRueck' => (int)$row['ein_hinrueck'],
                'tableHeimAusw' => (int)$row['ein_heimausw'],
                'ticker' => (int)$row['nticker'],
                'klfin' => (int)($row['klfin'] ?? 0),
                'playdown' => (int)($row['playdown'] ?? 0),
                'playoffmode' => (int)($row['playoffmode'] ?? 0),
                'goalfaktor' => (float)($row['goalfaktor'] ?: 1),
                'pointsfaktor' => (float)($row['pointsfaktor'] ?: 1),
                'enableGameSort' => (int)($row['enablegamesort'] ?? 1),
            ];

            // Liganame setzen (analog loadFile())
            if (isset($optionDetails['Name']) && $optionDetails['Name'] != '') {
                if ($this->name == '') {
                    $this->name = $optionDetails['Name'];
                } else {
                    $optionDetails['Name'] = $this->name;
                }
            }

            $options = new optionsSektion($this, $optionDetails);
            foreach ($optionDetails as $detailsKey => $detailsValue) {
                if (isset($detailsKey) && $detailsKey != '') {
                    $options->keyValues[$detailsKey] = $detailsValue;
                }
            }
            $this->options = &$options;

            // ── Sonstige Metadaten ────────────────────────────────────────────────
            $this->kurz = $row['file_name'] ?? '';
            $this->fileName = $fileName;
            // ligaDatum entspricht filemtime() bei loadFile(); hier: Zeitpunkt
            // der letzten DB-Aktualisierung
            $this->ligaDatum = !empty($row['updated_at']) ? strtotime($row['updated_at']) : time();

            $status = true;
            return $status;

        } catch (\Throwable $e) {
            // Sowohl PDOExceptions (DB-Fehler) als auch sonstige Fehler
            // (z.B. undefinierte Konstanten bei unvollständigem Setup)
            // werden hier abgefangen, damit loadFromDb() im Fehlerfall
            // immer nur false zurückgibt - analog zu loadFile() bei
            // fehlender/ungültiger Datei - statt eines Fatal Errors (HTTP 500).
            if (function_exists('error_log')) {
                error_log('liga::loadFromDb() PDOException: ' . $e->getMessage());
            }
            return false;
        }
    }

    /**
    * Hilfsfunktion für loadFromDb(): ermittelt die maximale Anzahl an
    * Partien über alle bisher geladenen Spieltage (entspricht der
    * "Matches"-Ermittlung in loadFile()/writeFile()).
    *
    * @access private
    * @return integer
    */
    public function spieltageMaxPartien()
    {
        $max = 0;
        foreach ($this->spieltage as $spieltag) {
            if ($spieltag->partienCount() > $max) {
                $max = $spieltag->partienCount();
            }
        }
        return $max;
    }

    /**
    * schreibt das LigaFile
    *
    * if there is a need for any update functionality for special addons, you should define them
    * inside of the function updateAddons() located in update_addons.php file.
    *
    * @access public
    * @param string fileName Pfad zum ligafile
    * @param integer message
    * @param integer deleteEmptyRounds
    * @return boolean Ergebniss des Speicherns
    */
    public function writeFile($fileName = '', $message = 0, $deleteEmptyRounds = 0)
    {

        // if there is a need for any update functionality for special addons,
        // you should define them inside of the function updateAddons() located
        // in update_addons.php file.
        include PATH_TO_ADDONDIR . '/classlib/update_addons.php';
        $iniData = []; // Inhalt des LigaFiles
        $aktSpTag = 1;
        $maxSp = 0;
        // Key "Matches" bestimmen
        foreach ($this->spieltage as $spieltag) {
            if ($spieltag->partienCount() > $maxSp) {
                $maxSp = $spieltag->partienCount();
            }
            // aktuellen Spieltag bestimmen
            foreach ($spieltag->partien as $partie) {
                if ($partie->hTore + $partie->gTore > -1) {  // aktueller Spieltag muss min. ein Ergebnis enthalten
                    $aktSpTag = $spieltag->nr;
                }
            }
        }
        // aktualisierte Optionen setzen <acronym title="Liga Manager Online">LMO</acronym>
        $this->options->keyValues['Title'] = "<acronym title='Liga Manager Online " . CLASSLIB_VERSION . "'>LMO</acronym>";
        $this->options->keyValues['Matches'] = $maxSp;
        $this->options->keyValues['Actual'] = isset($aktSpTag) ? $aktSpTag : 1;
        foreach ($this->options->keyValues as $key => $value) {
            $iniData['Options'][$key] = $value;
        }

        foreach ($this->teams as $team) {
            $iniData['Teams'][$team->nr] = $team->name;
            $iniData['Teamk'][$team->nr] = $team->kurz;
            // Sektion Mittellange Teamnamen nur anlegen wenn vorhanden
            if (isset($team->mittel)) {
                $iniData['Teamm'][$team->nr] = $team->mittel;
            }

            // Team Optionen schreiben (z.B. Strafen)
            foreach ($team->keyValues as $key => $value) {
                $iniData['Team' . $team->nr][$key] = $value;
            }
        }

        // Jetzt die unbekannten Sectionen einfügen
        foreach ($this->sections as $section => $keys) {
            foreach ($keys as $key => $val) {
                $iniData[$section][$key] = $val;
            }
        }

        // Jetzt die Spieltage schreiben
        for ($roundCount = 1; $roundCount <= $this->spieltageCount(); $roundCount++) {
            $spieltag = $this->spieltage[$roundCount - 1];
            if ($spieltag->partienCount() > 0 or $deleteEmptyRounds == 0) {
                $iniData['Round' . $roundCount]['D1'] = $spieltag->vonString();
                $iniData['Round' . $roundCount]['D2'] = $spieltag->bisString();
                $iniData['Round' . $roundCount]['MO'] = $spieltag->getModus();
                for ($teamCounter = 1, $pCounter = 0; $pCounter < $spieltag->partienCount(); $teamCounter++) {
                    $partienCounter = 0;
                    $iniData['Round' . $roundCount]['TA' . $teamCounter] = $spieltag->partien[$pCounter]->heim->nr;
                    $iniData['Round' . $roundCount]['TB' . $teamCounter] = $spieltag->partien[$pCounter]->gast->nr;
                    do {
                        if ($spieltag->getModus() > 0) {
                            $partienNumber = strval($teamCounter) . strval(++$partienCounter);
                        } else {
                            $partienNumber = $teamCounter;
                        }
                        $iniData['Round' . $roundCount]['GA' . $partienNumber] = $spieltag->partien[$pCounter]->hTore;
                        $iniData['Round' . $roundCount]['GB' . $partienNumber] = $spieltag->partien[$pCounter]->gTore;
                        $iniData['Round' . $roundCount]['SP' . $partienNumber] = $spieltag->partien[$pCounter]->getSpielEnde();
                        $iniData['Round' . $roundCount]['AT' . $partienNumber] = $spieltag->partien[$pCounter]->zeit;
                        $iniData['Round' . $roundCount]['NT' . $partienNumber] = $spieltag->partien[$pCounter]->notiz;
                        $iniData['Round' . $roundCount]['BE' . $partienNumber] = $spieltag->partien[$pCounter]->reportUrl;
                        foreach ($spieltag->partien[$pCounter]->getParameter() as $otherKey => $otherParameter) {
                            $iniData['Round' . $roundCount][$otherKey . $partienNumber] = $otherParameter;
                        }
                        if ($pCounter > 10000) {
                            die('Script Error');
                        }
                        $pCounter++;
                    }
                    // while (is_object($spieltag->partien[$pCounter]) && $partienCounter < $spieltag->getModus() && $pCounter<$spieltag->partienCount());
                    while ($partienCounter < $spieltag->getModus() && $pCounter < $spieltag->partienCount());
                }
            }
        }

        // fileContent schreiben
        $datei = @fopen($fileName, 'w');
        if (!$datei) {
            echo '<font color="#ff0000">Cannot open file for writing (write permissions?) CLASS liga function writeFile()</font>';
            return false;
        } elseif ($datei && $message == 1) {
            echo '<font color="#008800">Writing File $fileName (".$datei.")</font>';
        }
        flock($datei, LOCK_EX);
        foreach ($iniData as $sek => $keys) {
            fputs($datei, "[$sek]\n");
            foreach ($keys as $key => $val) {
                // Zeilenumbrüche im Wert würden zusätzliche Zeilen oder Abschnitte in die Datei schreiben
                fputs($datei, str_replace(["\r", "\n", "\0"], ' ', (string)$key) . '=' . str_replace(["\r", "\n", "\0"], ' ', (string)$val) . "\n");
            }
            fputs($datei, "\n");
        }
        flock($datei, LOCK_UN);
        fclose($datei);
        // start the update function
        updateAddons($fileName);
        return true;
    }

    /**
    * Zeigt den Inhalt des Ligafiles an
    *
    * Wird nur zum debuggen verwendet.
    *
    * @access private
    * @param boolean htmlContent
    */
    public function fileContent($htmlContent = false)
    {
        $lf = ($htmlContent == false) ? '\n' : '<BR>';
        // Key "Matches" bestimmen
        foreach ($this->spieltage as $spieltag) {
            if ($spieltag->partienCount() > $this->options->keyValues['Matches']) {
                $this->options->keyValues['Matches'] = $spieltag->partienCount();
            }
        }
        echo $lf . '[Options]';
        foreach ($this->options->keyValues as $key => $value) {
            echo $lf . "$key=$value";
        }
        echo $lf . '[Teams]';
        foreach ($this->teams as $team) {
            echo $lf . $team->nr . '=' . $team->name;
        }
        echo $lf . '[Teamk]';
        foreach ($this->teams as $team) {
            echo $lf . $team->nr . '=' . $team->kurz;
        }
        foreach ($this->teams as $team) {
            echo $lf . '[Team' . $team->nr . ']';
            foreach ($team->keyValues as $key => $value) {
                echo $lf . "$key=$value";
            }
        }
        // unbekannte Sektionen ausgeben
        foreach ($this->sections as $section) {
            echo $lf . "[$section]";
            foreach ($section as $key => $value) {
                echo $lf . "$key=$value";
            }
        }

        $roundCount = 1;
        foreach ($this->spieltage as $spieltag) {
            echo $lf . '[Round' . $roundCount . ']';
            echo $lf . 'D1=' . $spieltag->vonString();
            echo $lf . 'D2=' . $spieltag->bisString();
            $x = 1;
            foreach ($spieltag->partien as $partie) {
                $x = $partie->spNr;
                echo $lf . 'TA' . $x . '=' . $partie->heim->nr;
                echo $lf . 'TB' . $x . '=' . $partie->gast->nr;
                echo $lf . 'GA' . $x . '=' . $partie->hTore;
                echo $lf . 'GB' . $x . '=' . $partie->gTore;
                echo $lf . 'AT' . $x . '=' . $partie->zeit;
                echo $lf . 'NT' . $x . '=' . $partie->notiz;
                $x++;
            }
            $roundCount++;
        }
    }

    /**
    * Strafen
    *
    * Wird von calcTable verwende
    *
    * <BR>SP Straf-/Bonuspunkte links
    * <BR>SM Straf-/Bonuspunkte rechts (nur wenn es Minuspunkte gibt)
    * <BR>TOR1 Straf-/Bonustore links
    * <BR>TOR2 Straf-/Bonustore rechts
    * <BR>STDA ab wann zählt Strafe/Bonus
    *
    * @author Tim Schumacher <webobjects@gmx.net>
    * @package classLib
    * @access privat
    */
    public function strafen(&$team, $spTag)
    {
        if ($this->teamAnnulled($team['team'])) {
            return;  // annullierte Mannschaft: auch Strafpunkte und Strafskore entfallen
        }
        $stda = isset($team['team']->keyValues['STDA']) ? $team['team']->keyValues['STDA'] : 0;
        if ($stda == $spTag || ($stda == 0 && $spTag == 1)) {
            $team['pPkt'] -= isset($team['team']->keyValues['SP']) ? $team['team']->keyValues['SP'] : 0;
            $team['pTor'] -= isset($team['team']->keyValues['TOR1']) ? $team['team']->keyValues['TOR1'] : 0;
            $team['mTor'] -= isset($team['team']->keyValues['TOR2']) ? abs($team['team']->keyValues['TOR2']) : 0;
            if ($this->options->keyValues['MinusPoints'] == 2 && isset($team['team']->keyValues['SM'])) {
                $team['mPkt'] -= $team['team']->keyValues['SM'];
            }
        }
    }

    /**
    * Ist die Mannschaft annulliert (ANN=1 im [TeamN]-Abschnitt)?
    * Alle Spiele einer annullierten Mannschaft zählen nicht für die Tabelle.
    *
    * @access public
    * @param team team Die Mannschaft
    * @return boolean
    */
    public function teamAnnulled($team)
    {
        return is_object($team) && (int)($team->keyValues['ANN'] ?? 0) === 1;
    }

    /**
    * Setzt annullierte Mannschaften ans Tabellenende (Reihenfolge sonst unverändert)
    * und vergibt die Positionen neu.
    *
    * @access protected
    * @param array tableArray Die sortierte Tabelle
    * @return array
    */
    protected function annulledToEnd($tableArray)
    {
        $normal = [];
        $annulled = [];
        foreach ($tableArray as $row) {
            if ($this->teamAnnulled($row['team'])) {
                $annulled[] = $row;
            } else {
                $normal[] = $row;
            }
        }
        if (empty($annulled)) {
            return $tableArray;
        }
        $tableArray = array_merge($normal, $annulled);
        for ($i = 0; $i < count($tableArray); $i++) {
            $tableArray[$i]['pos'] = $i + 1;
        }
        return $tableArray;
    }

    /**
    * Punkte für Sieg, Unentschieden und Niederlage abhängig vom Spielende
    *
    * 2 = nach Verlängerung (XtraS/XtraU/XtraV), 1 = nach Elfmeterschießen (SpezS/SpezU/SpezV),
    * sonst reguläres Spielende (PointsForWin/PointsForDraw/PointsForLost).
    * Sonderpunkte gelten nur, wenn die Ligaoption Spez=1 gesetzt ist.
    *
    * @access protected
    * @param integer spielEnde Art des Spielendes der Partie
    * @return array [Sieg, Unentschieden, Niederlage]
    */
    public function punkteFuerSpielEnde($spielEnde)
    {
        $opt = $this->options->keyValues;
        $punkte = [$opt['PointsForWin'] ?? 3, $opt['PointsForDraw'] ?? 1, $opt['PointsForLost'] ?? 0];
        if (($opt['Spez'] ?? 0) == 1) {
            if ($spielEnde == 2) {
                $punkte = [$opt['XtraS'] ?? $punkte[0], $opt['XtraU'] ?? $punkte[1], $opt['XtraV'] ?? $punkte[2]];
            } elseif ($spielEnde == 1) {
                $punkte = [$opt['SpezS'] ?? $punkte[0], $opt['SpezU'] ?? $punkte[1], $opt['SpezV'] ?? $punkte[2]];
            }
        }
        return $punkte;
    }

    /**
    * Berechnet den Tabellenstand für einen Spieltag
    *
    * Berechnet den Tabellenstand für einen Spieltag und gibt
    * ein mehrdimensionales Array zurück:
    *    mit n = anzahlTeams - 1;
    *    $myArray[0..n]["pos"]        Tabellenposition
    *    $myArray[0..n]["team"]       Referenz auf Team
    *    $myArray[0..n]["spiele"]     gespielte Partien
    *    $myArray[0..n]["s"]          Anzahl Spiege
    *    $myArray[0..n]["u"]          Anzahl Unendschieden
    *    $myArray[0..n]["n"]          Anzahl Niederlagen
    *    $myArray[0..n]["pTor"]       Erzielte Tore
    *    $myArray[0..n]["mTor"]       Erzielte Gegentore
    *    $myArray[0..n]["dTor"]       Tordifferenz
    *    $myArray[0..n]["pPkt"]       Pluspunkte
    *    $myArray[0..n]["mPkt"]       Minuspunkte
    * $myArray[0..n]["possp"] Position an dem $key Spieltag
    *
    * @access public
    * @param integer spTag Spieltag für den die Tabelle berechnet werden soll.
    * @param string tableArt Art der Tabelle "all","heim","gast","hin","rueck"
    * @param boolean possp wenn true wird für jeden Spieltag die Position bestimmt (Statistik)
    * @return array Tabelle des Angegebenen Spieltages
    */
    public function calcTable($spTag = 1, $tableArt = 'all', $possp = false)
    {

        $actual = $this->options->keyValues['Actual'];
        $spTag = ($spTag < 1) ? $actual : $spTag;
        $spTagCount = 1;

        // FIX (PHP 8): vorinitialisieren, sonst "Undefined variable"
        // falls $this->teams leer ist.
        $tableArray = [];
        foreach ($this->teams as $team) {
            $tableArray[] = [
              'pos' => -1,
              'team' => $team,
              'spiele' => 0,
              's' => 0,
              'u' => 0,
              'n' => 0,
              'pTor' => 0,
              'mTor' => 0,
              'dTor' => 0,
              'pPkt' => 0,
              'mPkt' => 0,
              'possp' => []
            ];
        }
        foreach ($this->spieltage as $spieltag) {
            if ($spieltag->getModus() > 0) {
                continue;
            }
            if ($tableArt == 'hin' && ($spieltag->nr > ($this->spieltageCount() / 2))) {
                if ($spTagCount < $spTag) {
                    $spTagCount++;
                } else {
                    break;
                }
                continue;
            } elseif ($tableArt == 'rueck' && ($spieltag->nr <= $this->spieltageCount() / 2)) {
                if ($spTagCount < $spTag) {
                    $spTagCount++;
                } else {
                    break;
                }
                continue;
            }
            foreach ($spieltag->partien as $partie) {
                $heimCount = -1;
                $gastCount = -1;
                $count = 0;
                [$pointsForWin, $pointsForDraw, $pointsForLost] = $this->punkteFuerSpielEnde($partie->spielEnde);
                for ($count = 0; $count < count($tableArray) && ($heimCount == -1 || $gastCount == -1); $count++) {  // Teams der Partie finden
                    if ($tableArray[$count]['team'] === $partie->heim) {
                        $heimCount = $count;
                    }
                    if ($tableArray[$count]['team'] === $partie->gast) {
                        $gastCount = $count;
                    }
                }
                // Strafen berücksichtigen
                if ($heimCount != -1) {
                    $this->strafen($tableArray[$heimCount], $spTagCount);
                }
                if ($gastCount != -1) {
                    $this->strafen($tableArray[$gastCount], $spTagCount);
                }
                if ($this->teamAnnulled($partie->heim) || $this->teamAnnulled($partie->gast)) {
                    continue;  // Spiel einer annullierten Mannschaft zählt nicht
                }

                if ($partie->hTore > -1) {
                    // Tore für Heim hinzufügen
                    $tableArray[$heimCount]['pTor'] += $tableArt != 'gast' ? $partie->hTore : 0;
                    $tableArray[$gastCount]['mTor'] += $tableArt != 'heim' ? $partie->hTore : 0;
                }
                if ($partie->gTore > -1) {
                    // Tore für Gast hinzufügen
                    $tableArray[$gastCount]['pTor'] += $tableArt != 'heim' ? $partie->gTore : 0;
                    $tableArray[$heimCount]['mTor'] += $tableArt != 'gast' ? $partie->gTore : 0;
                }
                if ($partie->hTore > -1 && $partie->gTore > -1) {  // Ein normales Ergebnis?
                    if ($partie->gTore == $partie->hTore) {  // Unendschieden
                        if ($tableArt != 'gast') {
                            $tableArray[$heimCount]['pPkt'] += $pointsForDraw;
                            $tableArray[$heimCount]['mPkt'] += $pointsForDraw;
                            $tableArray[$heimCount]['u']++;
                            $tableArray[$heimCount]['spiele']++;
                        }
                        if ($tableArt != 'heim') {
                            $tableArray[$gastCount]['pPkt'] += $pointsForDraw;
                            $tableArray[$gastCount]['mPkt'] += $pointsForDraw;
                            $tableArray[$gastCount]['u']++;
                            $tableArray[$gastCount]['spiele']++;
                        }
                    } elseif ($partie->gTore > $partie->hTore) {  // Gast hat gewonnen
                        if ($tableArt != 'gast') {
                            $tableArray[$heimCount]['mPkt'] += $pointsForWin;
                            $tableArray[$heimCount]['pPkt'] += $pointsForLost;
                            $tableArray[$heimCount]['n']++;
                            $tableArray[$heimCount]['spiele']++;
                        }
                        if ($tableArt != 'heim') {
                            $tableArray[$gastCount]['pPkt'] += $pointsForWin;
                            $tableArray[$gastCount]['mPkt'] += $pointsForLost;
                            $tableArray[$gastCount]['s']++;
                            $tableArray[$gastCount]['spiele']++;
                        }
                    } elseif ($partie->gTore < $partie->hTore) {  // Heim hat gewonnen
                        if ($tableArt != 'gast') {
                            $tableArray[$heimCount]['pPkt'] += $pointsForWin;
                            $tableArray[$heimCount]['mPkt'] += $pointsForLost;
                            $tableArray[$heimCount]['s']++;
                            $tableArray[$heimCount]['spiele']++;
                        }
                        if ($tableArt != 'heim') {
                            $tableArray[$gastCount]['mPkt'] += $pointsForWin;
                            $tableArray[$gastCount]['pPkt'] += $pointsForLost;
                            $tableArray[$gastCount]['n']++;
                            $tableArray[$gastCount]['spiele']++;
                        }
                    } else {  // nur während der Entwicklung
                        echo 'Fehler in Punkteermittlung (Normales Ergebnis)';
                        echo $partie->showDetailsHTML();
                    }
                } elseif ($partie->hTore == -2) {  // O:0 Tore Heim gewinnt
                    if ($tableArt != 'gast') {
                        $tableArray[$heimCount]['pPkt'] += $pointsForWin;
                        $tableArray[$heimCount]['mPkt'] += $pointsForLost;
                        $tableArray[$heimCount]['s']++;
                        $tableArray[$heimCount]['spiele']++;
                    }
                    if ($tableArt != 'heim') {
                        $tableArray[$gastCount]['mPkt'] += $pointsForWin;
                        $tableArray[$gastCount]['pPkt'] += $pointsForLost;
                        $tableArray[$gastCount]['n']++;
                        $tableArray[$gastCount]['spiele']++;
                    }
                } elseif ($partie->gTore == -2) {  // O:0 Tore Gast gewinnt
                    if ($tableArt != 'gast') {
                        $tableArray[$heimCount]['mPkt'] += $pointsForWin;
                        $tableArray[$heimCount]['pPkt'] += $pointsForLost;
                        $tableArray[$heimCount]['n']++;
                        $tableArray[$heimCount]['spiele']++;
                    }
                    if ($tableArt != 'heim') {
                        $tableArray[$gastCount]['pPkt'] += $pointsForWin;
                        $tableArray[$gastCount]['mPkt'] += $pointsForLost;
                        $tableArray[$gastCount]['s']++;
                        $tableArray[$gastCount]['spiele']++;
                    }
                }
            } // foreach Partien
            //Zusätzliche Berechnung der Position für den jeweiligen Spieltag (Statisktik)
            if ($possp == true) {
                for ($i = 0; $i < count($tableArray); $i++) {  // Tordiff.
                    $tableArray[$i]['dTor'] = $tableArray[$i]['pTor'] - $tableArray[$i]['mTor'];
                }
                $tableArray = $this->annulledToEnd($this->sortTable($tableArray));
                for ($i = 0; $i < count($tableArray); $i++) {
                    $tableArray[$i]['possp'][$spTagCount - 1] = $tableArray[$i]['pos'];
                }
            }
            if ($spTagCount < $spTag) {
                $spTagCount++;
            } else {
                break;
            }
        } // foreach Spieltage

        for ($i = 0; $i < count($tableArray); $i++) {  // Tordiff.
            $tableArray[$i]['dTor'] = $tableArray[$i]['pTor'] - $tableArray[$i]['mTor'];
        }
        return $this->annulledToEnd($this->sortTable($tableArray));
    }

    /**
    * Tiefe der Schachtelung des direkten Vergleichs (verhindert endlose Rekursion)
    *
    * @access private
    * @var int
    */
    private $directDepth = 0;

    /**
    * Sortiert die errechnete Tabelle und gibt diese als Array zurück
    * Reihenfolge :
    * ->keyValues['Kegel'] = 0 -> PlusPunkte - NegativPunkte - Tor Differenz - erziehlte Tore - Gegentore
    * ->keyValues['Kegel'] = 1 -> Pluspunkte - NegativPunkte - erziehlte Tore - Tor Differenz
    *
    * @access protected
    * @param array tableArray Die zu sortierende Tabelle
    * @return array
    */
    public function sortTable($tableArray)
    {
        if (empty($tableArray)) {
            return $tableArray;
        }
        foreach ($tableArray as $table) {
            $sort_pPkt[] = $table['pPkt'];
            $sort_mPkt[] = $this->options->keyValues['MinusPoints'] == 2 ? $table['mPkt'] : 0;
            $sort_pTor[] = $table['pTor'];
            $sort_mTor[] = $table['mTor'];
            $sort_dTor[] = $table['dTor'];
        }
        // ASC = auf-, DESC = absteigend
        if ($this->options->keyValues['Kegel'] == 1) {  // Sortierung Punkte,erzielte Tore
            array_multisort($sort_pPkt, SORT_DESC, $sort_mPkt, SORT_ASC, $sort_pTor, SORT_DESC, $sort_dTor, SORT_DESC, $tableArray, SORT_DESC);
        } else {  // Sortierung PlusPkt,Tordiff
            array_multisort($sort_pPkt, SORT_DESC, $sort_mPkt, SORT_ASC, $sort_dTor, SORT_DESC, $sort_pTor, SORT_DESC, $sort_mTor, SORT_ASC, $tableArray, SORT_DESC);
        }
        // BEGIN Direkter Vergleich
        if ($this->options->keyValues['Direct'] == 1) {
            $subteams = [];
            $pPkt = 0;
            $mPkt = 0;
            // FIX: Schleife läuft einen Schritt weiter, damit auch die letzte Gruppe
            // punktgleicher Teams (Tabellenende) per direktem Vergleich sortiert wird.
            $anzahl = count($tableArray);
            for ($abc = 0; $abc <= $anzahl; $abc++) {
                if ($abc < $anzahl && $pPkt == $tableArray[$abc]['pPkt'] && $mPkt == $tableArray[$abc]['mPkt']) {
                    $subteams[$tableArray[$abc]['team']->nr] = $tableArray[$abc]['team'];
                } else {
                    // FIX: Im direkten Vergleich sind manchmal alle verglichenen Teams wieder gleichauf
                    // (z.B. alle Spiele unentschieden oder noch keine Ergebnisse). Dann würde derselbe
                    // Vergleich endlos erneut gestartet (Fatal error: Maximum call stack size reached).
                    if (count($subteams) > 1 && !($this->directDepth > 0 && count($subteams) == $anzahl)) {
                        $this->directDepth++;
                        $tmp_table = $this->calcTableforTeams($subteams);
                        $this->directDepth--;
                        $tmp_tablearray = $tableArray;
                        $nextpos = $abc - count($tmp_table);
                        for ($b = 0; $b < count($tmp_table); $b++) {
                            for ($f = $nextpos; $f < $abc; $f++) {
                                if ($tmp_tablearray[$f]['team'] === $tmp_table[$b]['team']) {
                                    $tableArray[$nextpos + $b] = $tmp_tablearray[$f];
                                }
                            }
                        }
                    } // END if (count($subteams)>1)
                    if ($abc == $anzahl) {
                        break;
                    }
                    $subteams = [];
                    $pPkt = $tableArray[$abc]['pPkt'];
                    $mPkt = $tableArray[$abc]['mPkt'];
                    $subteams[$tableArray[$abc]['team']->nr] = $tableArray[$abc]['team'];
                }
            }  // END for ($abc = 0; $abc < count($tableArray); $abc++)
        }  // END Direkter Vergleich
        for ($i = 0; $i < count($tableArray); $i++) {  // Position setzen
            $tableArray[$i]['pos'] = $i + 1;
        }
        return $tableArray;
    }

    /**
    * Errechnet eine Tabelle für den Direkten vergleich von mehreren Mannschaften
    *
    * @access protected
    * @param array subteams Alle Teams die Miteinander verglichen werden sollen
    * @return array
    */
    public function calcTableforTeams($subteams)
    {
        $spTagCount = 1;
        // FIX (PHP 8): vorinitialisieren, sonst "Undefined variable"
        // falls $subteams leer ist.
        $tableArray = [];
        foreach ($subteams as $team) {
            $tableArray[] = [
              'pos' => -1,
              'team' => $team,
              'spiele' => 0,
              'pTor' => 0,
              'mTor' => 0,
              'dTor' => 0,
              'pPkt' => 0,
              'mPkt' => 0
            ];
        }
        foreach ($this->spieltage as $spieltag) {
            foreach ($spieltag->partien as $partie) {
                [$pointsForWin, $pointsForDraw, $pointsForLost] = $this->punkteFuerSpielEnde($partie->spielEnde);
                $heimCount = -1;
                $gastCount = -1;
                for ($count = 0; $count < count($tableArray) && ($heimCount == -1 || $gastCount == -1); $count++) {  // Teams der Partie finden
                    if ($tableArray[$count]['team'] === $partie->heim) {
                        $heimCount = $count;
                    }
                    if ($tableArray[$count]['team'] === $partie->gast) {
                        $gastCount = $count;
                    }
                }
                if ($heimCount == -1 or $gastCount == -1 || $this->teamAnnulled($partie->heim) || $this->teamAnnulled($partie->gast)) {
                    continue;
                }
                if ($partie->hTore > -1) {
                    // Tore für Heim hinzufügen
                    $tableArray[$heimCount]['pTor'] += $partie->hTore;
                    $tableArray[$gastCount]['mTor'] += $partie->hTore;
                }
                if ($partie->gTore > -1) {
                    // Tore für Gast hinzufügen
                    $tableArray[$gastCount]['pTor'] += $partie->gTore;
                    $tableArray[$heimCount]['mTor'] += $partie->gTore;
                }
                if ($partie->hTore > -1 && $partie->gTore > -1) {  // Ein normales Ergebnis?
                    $tableArray[$heimCount]['spiele']++;
                    $tableArray[$gastCount]['spiele']++;
                    if ($partie->gTore == $partie->hTore) {  // Unendschieden
                        $tableArray[$heimCount]['pPkt'] += $pointsForDraw;
                        $tableArray[$heimCount]['mPkt'] += $pointsForDraw;
                        $tableArray[$gastCount]['pPkt'] += $pointsForDraw;
                        $tableArray[$gastCount]['mPkt'] += $pointsForDraw;
                    } elseif ($partie->gTore > $partie->hTore) {  // Gast hat gewonnen
                        $tableArray[$heimCount]['mPkt'] += $pointsForWin;
                        $tableArray[$gastCount]['pPkt'] += $pointsForWin;
                        $tableArray[$heimCount]['pPkt'] += $pointsForLost;
                        $tableArray[$gastCount]['mPkt'] += $pointsForLost;
                    } elseif ($partie->gTore < $partie->hTore) {  // Heim hat gewonnen
                        $tableArray[$heimCount]['pPkt'] += $pointsForWin;
                        $tableArray[$gastCount]['mPkt'] += $pointsForWin;
                        $tableArray[$heimCount]['mPkt'] += $pointsForLost;
                        $tableArray[$gastCount]['pPkt'] += $pointsForLost;
                    } else {  // nur während der Entwicklung
                        echo 'Fehler in Punkteermittlung (Normales Ergebnis)';
                        echo $partie->showDetailsHTML();
                    }
                } elseif ($partie->hTore == -2) {  // O:0 Tore Heim gewinnt
                    $tableArray[$heimCount]['pPkt'] += $pointsForWin;
                    $tableArray[$gastCount]['mPkt'] += $pointsForWin;
                    $tableArray[$heimCount]['mPkt'] += $pointsForLost;
                    $tableArray[$gastCount]['pPkt'] += $pointsForLost;
                } elseif ($partie->gTore == -2) {  // O:0 Tore Gast gewinnt
                    $tableArray[$heimCount]['mPkt'] += $pointsForWin;
                    $tableArray[$gastCount]['pPkt'] += $pointsForWin;
                    $tableArray[$heimCount]['mPkt'] += $pointsForLost;
                    $tableArray[$gastCount]['pPkt'] += $pointsForLost;
                }
            }  // foreach Partien
        }  // foreach Spieltage
        for ($i = 0; $i < count($tableArray); $i++) {  // Tordiff.
            $tableArray[$i]['dTor'] = $tableArray[$i]['pTor'] - $tableArray[$i]['mTor'];
        }
        return $this->sortDirectTable($tableArray);
    }

    /**
    * Sortiert die errechnete Tabelle bei Direktem Vergleich und gibt diese als Array zurück
    * Ist seperat da bei vielen Ligen die Sortierung bei Direktem Vergleich
    * von der Sortierung der Kompletten Tabelle abweicht
    *
    * @access protected
    * @param array $tableArray Die zu sortierende Tabelle
    * @return array
    */
    public function sortDirectTable($tableArray)
    {
        return liga::sortTable($tableArray);
    }

} // End Class Liga
