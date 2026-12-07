<?php
/**
 *
 * Bildet eine Fussball Liga als Objekt ab
 *
 * @package   classLib
 * @since classlib V2.7
 * @version  liga.class.php,v 2.7 2005/10/12 13:34:43
 */
class ligaFussball extends liga
{
    /**
    * Sortiert die errechnete Tabelle und gibt diese als Array zurück
    *   - Pkt - (Anzahl Spiele) - Differenz Tore - geschossene Tore -
    *     - bei Gleichstand: direkter Vergleich, siehe sortDirectTable()
    *
    * @access protected
    * @param  array $tableArray Die zu sortierende Tabelle
    * @return array
    */
    public function sortTable($tableArray)
    {
        if (empty($tableArray)) {
            return $tableArray;
        }
        foreach ($tableArray as $table) {
            $sort_pPkt[] = $table['pPkt'];
            $sort_spiele[] = $table['spiele'];
            $sort_dTor[] = $table['dTor'];
            $sort_pTor[] = $table['pTor'];
        }
        // ASC = auf-, DESC = absteigend
        array_multisort($sort_pPkt, SORT_DESC, $sort_spiele, SORT_ASC, $sort_dTor, SORT_DESC, $sort_pTor, SORT_DESC, $tableArray, SORT_DESC);

        // FIX (PHP 8): Gruppen gleichstehender Teams werden gesammelt und als Ganzes
        // per direktem Vergleich sortiert. Vorher wurde nur paarweise verglichen,
        // mit Zugriffen über das Tabellenende hinaus und nicht initialisierten Arrays.
        $result = [];
        $anzahl = count($tableArray);
        for ($i = 0; $i < $anzahl; $i = $j) {
            $j = $i + 1;
            while ($j < $anzahl
                && $sort_pPkt[$j] == $sort_pPkt[$i]
                && $sort_spiele[$j] == $sort_spiele[$i]
                && $sort_dTor[$j] == $sort_dTor[$i]
                && $sort_pTor[$j] == $sort_pTor[$i]) {
                $j++;
            }
            $gruppe = array_slice($tableArray, $i, $j - $i);
            if (count($gruppe) > 1) {
                $gruppe = $this->sortDirectTable($gruppe);
            }
            foreach ($gruppe as $zeile) {
                $result[] = $zeile;
            }
        }
        foreach ($result as $i => $zeile) {
            $result[$i]['pos'] = $i + 1;
        }
        return $result;
    } // END function sortTable

    /**
    * Sortiert gleichstehende Teams nach
    *   - Tordifferenz in den Spielen untereinander (Gesamtergebnis aus Hin- und Rückspiel)
    *   - auswärts erzielten Toren in den Spielen untereinander
    *   - allen auswärts erzielten Toren
    *
    * @access protected
    * @param  array $tableArray Tabellenzeilen der gleichstehenden Teams
    * @return array
    */
    public function sortDirectTable($tableArray)
    {
        if (count($tableArray) < 2) {
            return $tableArray;
        }
        $gruppe = [];
        foreach ($tableArray as $zeile) {
            $gruppe[$zeile['team']->nr] = true;
        }
        $diff = array_fill_keys(array_keys($gruppe), 0);
        $auswaerts = $diff;
        $auswaertsGesamt = $diff;
        foreach ($this->partien as $partie) {
            if (!is_object($partie->heim) || !is_object($partie->gast) || $partie->hTore < 0 || $partie->gTore < 0) {
                continue;
            }
            $heim = $partie->heim->nr;
            $gast = $partie->gast->nr;
            if (isset($auswaertsGesamt[$gast])) {
                $auswaertsGesamt[$gast] += $partie->gTore;
            }
            if (isset($gruppe[$heim], $gruppe[$gast])) {
                $diff[$heim] += $partie->hTore - $partie->gTore;
                $diff[$gast] += $partie->gTore - $partie->hTore;
                $auswaerts[$gast] += $partie->gTore;
            }
        }
        usort($tableArray, static function ($a, $b) use ($diff, $auswaerts, $auswaertsGesamt) {
            $nrA = $a['team']->nr;
            $nrB = $b['team']->nr;
            return [$diff[$nrB], $auswaerts[$nrB], $auswaertsGesamt[$nrB]] <=> [$diff[$nrA], $auswaerts[$nrA], $auswaertsGesamt[$nrA]];
        });
        return $tableArray;
    }

} // END class FussballLiga
