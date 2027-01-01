<?php
/** Liga Manager Online 4
  *
  * https://github.com/liga-manager-online/lmo_core/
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
  */

?>
<table class="lmoMiddle" width="400" cellspacing="0" cellpadding="0" border="0">
  <tr>
    <td align="center"><h1><?php echo $text[54] . ' - Vers. ' . LMO_VERSION_NR;?></h1></td>
  </tr>
  <tr>
    <td align="center">
      <p><?php echo $text[55]; ?></p>
      <?php
      $infoLinks = $text[56];
      $helpLink = ' | <a href="https://liga-manager-online.github.io/" target="_blank" rel="noopener" title="' . $text[313] . '">' . $text[312] . '</a>';
      $infoEnd = strrpos($infoLinks, ' ]');
      $infoLinks = ($infoEnd === false) ? $infoLinks . $helpLink : substr_replace($infoLinks, $helpLink, $infoEnd, 0);
      ?>
      <p><?php echo $infoLinks; ?></p>
    </td>
  </tr>
  <tr>
    <td align="center">
      <table class="lmoInner" cellspacing="0" cellpadding="0" border="0">
        <tr>
          <td class="lmotext">
            <p><?php echo $text[47]; ?></p>
            <p><?php echo $text[48]; ?></p>
            <p><?php echo $text[49]; ?></p>
            <?php echo $text[50]; ?>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>