<?php
/**
 * Partie
 *
 * Partie, die in einer Liga gespielt wird
 *
 * @package   classLib
 */

class partie
{
    /**
    * Nummer der Partie,
    * @var integer
    * @access public
    */
    public $spNr;

    //  var $n_SpNr;

    /**
    * Datum der Partie,
    * @var date
    * @access public
    */

    public $zeit;
    /**
    * Notiz zur Partie,
    * @var string
    * @access public
    */
    public $notiz;

    /**
    * Heimmannschaft der Partie,
    * @var array Team Objekt
    * @access public
    */
    public $heim;

    /**
    * Gastmannschaft der Partie,
    * @var array Team Objekt
    * @access public
    */
    public $gast;

    /**
    * Heimtore der Partie,
    * @var integer
    * @access public
    */
    public $hTore;

    /**
    * Gasttore der Partie,
    * @var integer
    * @access public
    */
    public $gTore;

    /**
    * Heimpkte der Partie,
    * @var integer
    * @access private
    */
    public $hPunkte;

    /**
    * Gastpkte der Partie,
    * @var integer
    * @access private
    */
    public $gPunkte;

    /**
    * URL zum Spielbericht der Partie
    * @var string
    * @access public
    */
    public $reportUrl = null;

    /**
    * Spielende
    * Neu ab 2.2 Spielende
    * 0 = reguläres Ende
    * 2 = Verlängerung
    * 1 = 11-Meter-Schießen
    * @var integer
    * @access public
    */
    public $spielEnde = 0;

    /**
    * Other Parameter - Alle anderen Parameter die nicht direkt zugeordnet werden
    *
    * @since 2.7
    * @var array
    * @access privat
    */
    public $otherParameter = [];

    /**
    * Konstruktor
    *
    * @param integer $n_spNr
    * @param string $n_time
    * @param string $n_notiz
    * @param team $n_heim
    * @param team $n_gast
    * @param integer $n_htore
    * @param integer $n_gtore
    * @param integer $n_hpunkte
    * @param integer $n_gpunkte
    * @return partie
    */
    public function __construct($n_spNr, $n_time, $n_notiz, &$n_heim, &$n_gast, $n_htore, $n_gtore, $n_hpunkte = 0, $n_gpunkte = 0)
    {
        $this->spNr = $n_spNr;
        $this->zeit = $n_time;
        $this->notiz = $n_notiz;
        $this->heim = &$n_heim;
        $this->gast = &$n_gast;
        $this->hTore = $n_htore;
        $this->gTore = $n_gtore;
        $this->hPunkte = $n_hpunkte;
        $this->gPunkte = $n_gpunkte;
    }

    /**
    * Gibt Tore der Heimmanschaft für die Bildschirmausgabe zurück.
    *
    * Die Ausgabe von negativen Werten wird zur Bildschirmausgabe unterdrückt.
    * So werden negative Ergebnisse bzw Ergebnisse von Partien die noch nicht
    * stattfanden durch den Parameterwert für $leer angezeigt.
    *
    * @access public
    * @param  string $leer Der Rückgabewert wenn Ergebnis vorhanden ist
    * @return string
    */
    public function hToreString($leer = '_', $faktor = '1')
    {
        if ($this->hTore == -1) {
            $str = $leer;
        } elseif ($this->hTore == -2) {
            $str = '0*';
        } // Markieren als greenTable
        elseif ($this->gTore == -2) {
            $str = '0';
        } // Wenn Gast der Sieg zugesprochen wurde O Tore für Heim anzeigen
        else {
            $str = intval($this->hTore) / intval($faktor);
        }
        return $str;
    }

    /**
    * Gibt Tore der Gastmannschaft für die Bildschirmausgabe zurück.
    *
    * Die Ausgabe von negativen Werten wird zur Bildschirmausgabe unterdrückt.
    * So werden negative Ergebnisse bzw Ergebnisse von Partien die noch nicht
    * stattfanden durch den Parameterwert für $leer angezeigt.
    *
    * @access public
    * @param  string $leer Der Rückgabewert wenn kein Ergebnis vorhanden ist
    * @return string
    */
    public function gToreString($leer = '_', $faktor = '1')
    {
        if ($this->gTore == -1) {
            $str = $leer;
        } elseif ($this->gTore == -2) {
            $str = '0*';
        } // Markieren als greenTable
        elseif ($this->hTore == -2) {
            $str = '0';
        } // Wenn Heim der Sieg zugesprochen wurde O Tore für Gast anzeigen
        else {
            $str = intval($this->gTore) / intval($faktor);
        }
        return $str;
    }

    /**
    * Ermittelt die Wertung der Partie
    *
    * Result Value
    * -1: no result
    * 0	: draw
    * 1 : home wins
    * 2 : away wins
    *
    * @access public
    * @return integer
    */
    public function valuateGame()
    {
        $result = -1;
        if ($this->hTore > -1 and $this->gTore > -1) { // ok there is a result
            if ($this->hTore > $this->gTore) { // home wins
                $result = 1;
            } elseif ($this->hTore < $this->gTore) { // away wins
                $result = 2;
            } else { // Unentschieden
                $result = 0;
            }
        } elseif ($this->hTore == -2) { // green Table home wins
            $result = 1;
        } elseif ($this->gTore == -2) {// green Table away wins
            $result = 2; // Bugfix 14.2.05 $result = 1
        }
        return $result;
    }

    /**
    * Gibt das SpielDatum als formatierten String zurück. 'd.m.Y' = Standard
    *
    * @access public
    * @param string leer Ausgabe, falls kein Datum vorhanden
    * @param string format Datumsformat in date()-Notation Standard = d.m.Y
    * @return string
    */
    public function datumString($leer = '', $format = 'd.m.Y')
    {
        $dt = new DateTime();
        $dt->setTimeStamp((int)$this->zeit);
        $str = is_numeric($this->zeit) ? $dt->format($format) : $leer;
        return $str;
    }

    /**
    * Gibt die Anfangszeit als formatierten String zurück 'Stunden:Minuten' = Standard
    *
    * @access public
    * @param string leer Ausgabe, falls keine Zeit vorhanden
    * @param string format Zeitformat in date()-Notation Standard = H:i
    * @return string
    */
    public function zeitString($leer = '', $format = 'H:i')
    {
        $dt = new DateTime();
        $dt->setTimeStamp((int)$this->zeit);
        $str = is_numeric($this->zeit) ? $dt->format($format) : $leer;
        return $str;
    }

    /**
    * Gibt für eine Partie aus, ob Verlängerung oder 11/7-Meterschießen
    *
    * @access public
    * @param array text Referenz auf Sprachvariablen
    * @param string leer Ausgabe, falls keine n.V./i.E vorhanden
    * @return string
    */
    public function spielEndeString(&$text, $leer = '')
    {
        if ($this->spielEnde == 0) {
            $str = $leer;
        } elseif ($this->spielEnde == 1) {
            $str = $text[1];
        } elseif ($this->spielEnde == 2) {
            $str = $text[0];
        } else {
            $str = $this->spielEnde;
        }
        return $str;
    }

    /**
    * Debugfunktion.
    *
    * @access private
    */
    public function showDetails()
    {
        echo $this->heim->name . ' - ' . $this->gast->name;
        echo ' Anpfiff: ' . $this->zeitString() . 'Uhr';
        echo ' Ergebnis:' . $this->hTore . ' - ' . $this->gTore . "\n";
    }

    /**
    * Debugfunktion.
    *
    * @access private
    */
    public function showDetailsHTML()
    {
        echo '<br>' . $this->heim->name . ' - ' . $this->gast->name;
        echo ' Anpfiff: ' . $this->zeitString() . 'Uhr';
        echo ' Ergebnis:' . $this->hTore . ' - ' . $this->gTore;
    }

    /**
    * Weitere Parameter zur Partie setzen.
    * z.B. Sätze / Halbzeitergebnisse usw.
    *
    * @since 2.7
    * @access public
    * @param mixed parameter Parameter die zu der Partie gespeichert werden sollen
    * @param string key Bezeichner unter dem der Parameter gespeichert werden soll
    */
    public function setParameter($parameter, $key = '')
    {
        if (is_array($parameter)) {
            $this->otherParameter = array_merge($this->otherParameter, $parameter);
        } else {
            $this->otherParameter[$key] = $parameter;
        }
    }

    /**
    * Weitere Parameter zur Partie setzen.
    * z.B. Sätze / Halbzeitergebnisse usw.
    *
    * @since 2.7
    * @access public
    * @param string key Bezeichner des Parameters der ausgegeben werden soll, ist kein Parameter angegeben, wird das komplette array zurückgegeben.
    * @return mixed Parameter
    */
    public function getParameter($key = '')
    {
        if ($key == '') {
            return $this->otherParameter;
        }
        // FIX (PHP 8): "Undefined array key"-Warning, falls für diese Partie
        // (z.B. bei loadFromDb() ohne otherParameter) der Key nicht gesetzt ist.
        return $this->otherParameter[$key] ?? null;
    }

    /**
    * Speichern des Links zum Spielbericht
    *
    * @since 2.7
    * @access public
    * @param string value Link zum Spielbericht
    */
    public function setreportUrl($value)
    {
        $this->reportUrl = $value;
    }

    /**
    * Ausgabe des Links zum Spielbericht
    *  wenn als Ziel null angegeben wird, dann wird nur die URL zurückgegeben
    *
    * @since 2.7
    * @access public
    * @param string ziel Zielfenster des Links
    * @param string html Parameter
    * @return string Link zum Spielbericht
    */
    public function getreportUrl($ziel = '_blank', $param = '')
    {
        if (is_null($ziel)) {
            return $this->reportUrl;
            // FIX (PHP 8.1+): strpos() mit null als Haystack ist deprecated.
            // $this->reportUrl ist standardmäßig null -> als '' behandeln.
        } elseif (strpos((string)$this->reportUrl, 'http') !== 0) {
            return '<a href="http://' . $this->reportUrl . '" target="' . $ziel . "\" $param>";
        }
        return '<a href="' . $this->reportUrl . '" target="' . $ziel . "\" $param>";
    }

    /**
    * Spielende
    * 0 = reguläres Ende
    * 2 = Verlängerung
    * 1 = 11-Meter-Schießen
    *
    * @access public
    * @since 2.7
    * @param integer Art des Spielendes
    */
    public function setSpielEnde($value)
    {
        // FIX: loadFile() liefert SP als String ("1"/"2") – numerische Strings werden übernommen.
        if (is_int($value) || (is_string($value) && ctype_digit($value))) {
            $this->spielEnde = (int)$value;
        }
    }

    /**
    * Spielende
    * 0 = reguläres Ende
    * 2 = Verlängerung
    * 1 = 11-Meter-Schießen
    *
    * @access public
    * @since 2.7
    * @return integer Art des Spielendes
    */
    public function getSpielEnde()
    {
        return $this->spielEnde;
    }

} // END class Partie
