<?php

/**
 * Team
 *
 * Mannschaft (Team), die an einer Liga teilnimmt
 *
 * @package   classLib
 * @version $Id: team.class.php 514 2009-11-01 17:52:09Z jokerlmo $
 */
class team
{
    /**
     * Name der Mannschaft
     * @var string
     */
    public $name;

    /**
     * Kurzbezeichnung (max.5 Zeichen)
     * @var string
     */
    public $kurz;

    /**
     * Mittellanger Teamname
     * @var string
     */
    public $mittel;

    /**
     * Nummer der Mannschaft, entspricht der Nr aus dem Ligafile
     * @var integer
     */
    public $nr;

    /**
     * KeyValue Paare, die in der Team Sektion angegeben wurden.
     *
     * Beispiel:
     * In einem LigaFile existiert in der Sektion [Team2] der Eintrag URL=http://www.hsv.de
     * Um die URL des Teams anzusprechen schreibt man: $url = $myTeam->keyValues['URL'];
     *
     * @var array
     */
    public $keyValues;

    /**
     * Werte aus der Ligadatei, wenn Name, Mittel- und Kurzname aus der zentralen Teamtabelle
     * (config/teams.php) stammen. Beim Schreiben der Datei bleiben die Dateiwerte erhalten,
     * solange die Werte nicht geändert wurden.
     * @var array|null ['name','mittel','kurz', 'applied' => ['name','mittel','kurz']]
     */
    public $fileValues = null;

    /**
     * Konstruktor
     *
     * @param string $name
     * @param string $kurz
     * @param string $nr
     * @param string $mittel
     * @return team
     */
    public function __construct($name = '', $kurz = '', $nr = '', $mittel = '')
    {
        $this->name = $name;
        $this->kurz = $kurz;
        $this->mittel = $mittel;
        $this->nr = $nr;
        $this->keyValues = ['SP' => 0, 'SM' => 0, 'TOR1' => 0, 'TOR2' => 0, 'STDA' => 0, 'URL' => '', 'NOT' => ''];
    }

    /**
     * Ersetzt Name, Mittel- und Kurzname durch die Werte aus der Teamtabelle
     * und merkt sich die Dateiwerte (siehe $fileValues).
     *
     * @param array $row Eintrag der Teamtabelle (long, mid, short)
     */
    public function applyTeamTable($row)
    {
        $this->fileValues = [
            'name' => $this->name,
            'mittel' => $this->mittel,
            'kurz' => $this->kurz,
            'applied' => ['name' => $row['long'], 'mittel' => $row['mid'], 'kurz' => $row['short']],
        ];
        $this->name = $row['long'];
        $this->mittel = $row['mid'];
        $this->kurz = $row['short'];
    }

    /**
     * Wert für die Ligadatei: der Dateiwert, solange der Wert nicht geändert wurde.
     *
     * @param string $key name, mittel oder kurz
     * @return string
     */
    public function valueForFile($key)
    {
        if ($this->fileValues !== null && $this->$key === $this->fileValues['applied'][$key]) {
            return $this->fileValues[$key];
        }
        return $this->$key;
    }

    /**
     * Fügt ein neues KeyValue Paar hinzu
     *
     * @access private
     */
    public function addKeyValue($new_key, $new_value)
    {
        $this->keyValues[$new_key] = $new_value;
    }

    /**
     * Gibt value zu einem Key zurück
     *
     * @access private
     */
    public function valueForKey($new_key)
    {
        return $this->keyValues[$new_key];
    }
}  // class team
