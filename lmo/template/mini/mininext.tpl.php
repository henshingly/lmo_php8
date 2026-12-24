<style type="text/css">
/* Nächstes Spiel: Farben als Variablen (am .nextgame überschreibbar), Dunkelmodus automatisch über prefers-color-scheme */
.nextgame {
  --n-kopf: #e9edf2;
  --n-linie: rgba(128, 128, 128, 0.35);
  --n-akzent: #004d96;
  --n-sieg: #1e8449;
  --n-remis: #7f8c8d;
  --n-nieder: #c0392b;
}
@media (prefers-color-scheme: dark) {
  .nextgame {
    --n-kopf: #2b3139;
    --n-akzent: #6ea8ff;
    --n-sieg: #58d68d;
    --n-remis: #aab7b8;
    --n-nieder: #ec7063;
  }
}
.nextgame caption, .nextgame td, .nextgame th {font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;font-size:12px;color:inherit;white-space:nowrap;}
.nextgame table {border:none;border-collapse:collapse;border:1px solid var(--n-linie);border-radius:6px;margin-bottom:0.5em;}
.nextgame .lost {color: var(--n-nieder);}
.nextgame .win {color: var(--n-sieg);}
.nextgame .draw {color: var(--n-remis);}
.nextgame .noResult {color: inherit;}
.nextgame .result {font-weight:bold;font-size:160%;font-variant-numeric:tabular-nums;}
.nextgame ul {margin:1em 0;padding:0;list-style:none;}
.nextgame caption {background:var(--n-kopf);border-bottom:2px solid var(--n-akzent);color:inherit;font-weight:bold;margin-bottom:0.3em;padding:0.3em 0.5em;}
.nextgame abbr, .nextgame acronym {cursor:help;border-bottom:1px dotted;color:inherit;text-decoration:none;}
.nextgame small {font-size:11px;}
</style>
<div class="lmo-embed" style="max-width:100%;overflow-x:auto"><table class="nextgame">
  <tr>
    <td>
      <table width="100%">
        <caption><!--gameTxt--></caption>
        <tr>
         <th><!--countDown--></th>
        </tr>
        <tr>
         <th><!--gameDate--> <!--gameTime--></th>
        </tr>
        <tr>
          <td align="center"><!--homeName--></td>
        </tr>
        <tr>
          <td align="center"><!--imgHomeBig-->&nbsp;<span class="result"><!--homeTore-->&nbsp;:&nbsp;<!--guestTore--></span>&nbsp;<!--imgGuestBig--></td>
        </tr>
        <tr>
          <td align="center"><!--guestName--></td>
        </tr>
        <tr>
          <td><small><!--gameNote--></small></td>
        </tr>
        <tr>
          <th><!--matchesTxt--></th>
        </tr>
        <tr>
          <td align="center"><!--winCount--> / <!--drawCount--> / <!--lostCount--> (<!--winTxt-->/<!--drawTxt-->/<!--lostTxt-->)</td>
        </tr>
        <tr>
          <th>
            <table align="center" border="0" cellpadding="0" cellspacing="0">
             	<tr>
                <th bgcolor="#009900" height="7" width="<!--winWidth-->"></th>
                <th bgcolor="#999999" height="7" width="<!--drawWidth-->"></th>
                <th bgcolor="#990000" height="7" width="<!--lostWidth-->"></th>
             	</tr>
            </table>
          </th>
        </tr>
        <tr>
          <td align="center">
            <ul>
        <!-- BEGIN matches -->
        <li class="<!--class-->"><!--date--> <!--time--> <!--hTore-->:<!--gTore--> (<!--where-->) <small><!--matchingName--></small></li>
        <!-- END matches -->
           </ul>
         </td>
       </tr>
       <tr>
         <td align="right"><small><!--ligaDatum-->&nbsp;<!--copy--></small></td>
       </tr>
      </table>
      <!-- BEGIN previous -->
      <table width="100%">
        <caption><!--previous_gameTxt--></caption>
        <tr>
         <th><!--previous_gameDate--> <!--previous_gameTime--></th>
        </tr>
        <tr>
          <td align="center"><!--previous_imgHomeSmall--></td>
        </tr>
        <tr>
          <td align="center"><!--previous_homeName--></td>
        </tr>
        <tr>
          <th class="result"><!--previous_hTore--> : <!--previous_gTore--></th>
        </tr>
        <tr>
          <td align="center"><!--previous_guestName--></td>
        </tr>
        <tr>
          <td align="center"><!--previous_imgGuestSmall--></td>
        </tr>
      </table>
      <!-- END previous -->
    </td>
  </tr>
</table></div>