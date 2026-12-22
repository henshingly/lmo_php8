<?php
/** Liga Manager Online 4
  *
  * https://github.com/henshingly/lmo_php8/
  *
  * This program is free software; you can redistribute it and/or
  * modify it under the terms of the GNU General Public License as
  * published by the Free Software Foundation; either version 2 of
  * the License, or (at your option) any later version.
  *
  * This program is distributed in the hope that it will be useful,
  * but WITHOUT ANY WARRANTY; without even the implied warranty of
  * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU
  * General Public License for more details.
  *
  * REMOVING OR CHANGING THE COPYRIGHT NOTICES IS NOT ALLOWED!
  *
  *
  */

if (($file != '') && ($kreuz == 1)) {
    $addc = $_SERVER['PHP_SELF'] . '?action=cross&amp;file=' . lmo_url_path($file) . '&amp;croteam=';
    $addr = $_SERVER['PHP_SELF'] . '?action=results&amp;file=' . lmo_url_path($file) . '&amp;st=';
    $croteam = !empty($_GET['croteam']) ? $_GET['croteam'] : 0;
    ?>
<table class="lmoMiddle" cellspacing="0" cellpadding="0" border="0">
<tr>
<td class="lmoKreuz">
<table class="lmoInner lmo-cross" cellspacing="0" cellpadding="0" border="0">

<?php
for ($i = 0; $i <= ($anzteams + 1); $i++) {
    for ($j = 0; $j <= ($anzteams + 1); $j++) {
        $dummy = '';
        // bottom row and right column repeat the headers, they are hidden on smartphones
        $lmo_cr_hide = ($i == ($anzteams + 1) || $j == ($anzteams + 1)) ? " class='lmo-sm-hide'" : '';
        if ($j == 0) {
            echo '<tr>';
        }
        if ($j == 0) {
            echo "<th align='right'$lmo_cr_hide>";
        } elseif ($j == ($anzteams + 1)) {
            echo "<th align='left'$lmo_cr_hide>";
        } elseif ($i == 0 || $i == ($anzteams + 1)) {
            echo "<th align='center'$lmo_cr_hide>";
        } elseif ($croteam != 0 && ($j == $croteam || $i == $croteam)) {
            echo "<td align='center' class='lmoBackMarkierung'>";
        } elseif ($j == $i) {
            echo "<td class='lmoLeer'>";
        } else {
            echo "<td align='center'>";
        }

        if (($j == 0) && ($i > 0) && ($i <= $anzteams)) {
            // full name on larger screens, short name on smartphones
            $lmo_cr_name = '<span class="lmo-cr-full">' . $teams[$i] . '</span><span class="lmo-cr-short">' . $teamk[$i] . '</span>';
            if (($croteam != 0) && (($j == $croteam) || ($i == $croteam))) {
                echo $lmo_cr_name;
            } else {
                echo '<a href="' . $addc . $i . '" title="' . $text[26] . '">' . $lmo_cr_name . '</a>';
            }
        }
        if ($i == 0 && $j > 0 && $j <= $anzteams) {
            echo '<a href="' . $addc . $j . '" title="' . $teams[$j] . ': ' . $text[26] . '">' . '' . $teamk[$j] . '' . '</a>';
        }
        if ($j == $anzteams + 1 && $i > 0 && $i <= $anzteams || $i == $anzteams + 1 && $j > 0 && $j <= $anzteams) {
            $teams[$j] = str_replace("'", '´', $teams[$j]); //an attribute value literal can occur in an attribute specification list only after a VI delimiter because Team names with an apostrophe inside
            echo "<acronym title='" . $teams[$j] . "'>";
            echo HTML_icon($teams[$j], 'teams', 'small', " alt='$teamk[$j]'");
            echo '</acronym>';

        }
        if ($j == $anzteams + 1 && $i > 0 && $i <= $anzteams) {
            $teams[$i] = str_replace("'", '´', $teams[$i]); //an attribute value literal can occur in an attribute specification list only after a VI delimiter because Team names with an apostrophe inside
            echo "<acronym title='" . $teams[$i] . "'>";
            echo HTML_icon($teams[$i], 'teams', 'small', " alt='$teamk[$i]'");
            echo '</acronym>';
        }

        if (($i > 0) && ($i <= $anzteams) && ($j > 0) && ($j <= $anzteams) && ($j != $i)) {
            $l = 0;
            for ($b = 0; $b < $anzst; $b++) {
                for ($a = 0; $a < $anzsp; $a++) {
                    if (($i == $teama[$b][$a]) && ($j == $teamb[$b][$a])) {
                        if (($mnote[$b][$a] != '') || ($msieg[$b][$a] > 0)) {
                            if ($msieg[$b][$a] == 1) {
                                $dummy = $dummy . '&#10;&#10;' . $text[219] . ':&#10;' . $teams[$teama[$b][$a]] . ' ' . $text[211];
                            }
                            if ($msieg[$b][$a] == 2) {
                                $dummy = $dummy . '&#10;&#10;' . $text[219] . ':&#10;' . $teams[$teamb[$b][$a]] . ' ' . $text[211];
                            }
                            if ($msieg[$b][$a] == 3) {
                                $dummy = $dummy . '&#10;&#10;' . $text[219] . ':&#10;' . $text[212];
                            }
                            if ($mnote[$b][$a] != '') {
                                $dummy = $dummy . '&#10;&#10;' . $text[22] . ':&#10;' . $mnote[$b][$a];
                            }
                        } else {
                            $dummy = '';
                        }
                        if ($l > 0) {
                            echo '<br>';
                        }
                        if ($mterm[$b][$a] > 0) {
                            $lmo_kreuz_longtime = ', ' . date('D. d.m.Y H:i', $mterm[$b][$a]);
                            $lmo_kreuz_shorttime = date('d.m.', $mterm[$b][$a]);
                        } else {
                            $lmo_kreuz_longtime = '';
                            $lmo_kreuz_shorttime = '';
                        }
                        echo '<a href="' . $addr . ($b + 1) . '" title="' . $teams[$i] . ' - ' . $teams[$j] . ' &#10;(' . ($b + 1) . '. ' . $text[2] . $lmo_kreuz_longtime . $dummy . ')">';
                        if ($goala[$b][$a] == '_' && $lmo_kreuz_shorttime != '') {
                            echo $lmo_kreuz_shorttime;
                        } else {
                            if ($goala[$b][$a] != '_') {
                                echo '<strong>';
                            }
                            $lmo_ann_attr = lmo_annulled_attr($i, $j);
                            if ($lmo_ann_attr != '') {
                                echo '<span' . $lmo_ann_attr . '>' . applyFactor($goala[$b][$a], $goalfaktor) . ':' . applyFactor($goalb[$b][$a], $goalfaktor) . '</span>';
                            } else {
                                echo applyFactor($goala[$b][$a], $goalfaktor) . ':' . applyFactor($goalb[$b][$a], $goalfaktor);
                            }
                            if ($goala[$b][$a] != '_') {
                                echo '</strong>';
                            }
                        }
                        if ($spez == 1) {
                            echo ' ' . $mspez[$b][$a];
                        }
                        if (($mnote[$b][$a] != '') || ($msieg[$b][$a] > 0)) {
                            echo ' !';
                        }
                        echo '</a>';
                        $l++;
                    }
                }
            }
        }
        if ($j == $i) {
            echo '&nbsp;';
        }
        if ($i == 0 || $i == ($anzteams + 1) || $j == 0 || $j == ($anzteams + 1)) {
            echo "</th>\n";
        } else {
            echo "</td>\n";
        }
        if ($j == ($anzteams + 1)) {
            echo "</tr>\n";
        }
    }
}?>
</table>
</td>
</tr>
</table><?php
}?>