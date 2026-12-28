<script type="text/javascript">
<!---
function immerallechange() {
  lmotest=false;
  for (i=0;i<document.getElementsByName("xtipperligen[]").length;i++) {
    if (document.getElementsByName("ximmeralle")[0].checked==0) {
      document.getElementsByName("xtipperligen[]")[i].disabled=false;
      }
    else {
      document.getElementsByName("xtipperligen[]")[i].disabled=true;
      }
    }
  }
function moduschange() {
  lmotest=false;
  // Die Felder liegen auf anderen Seiten der Optionen (und sind je nach Tippmodus gar nicht vorhanden): nur vorhandene Felder umschalten
  var modus = document.getElementsByName("xtippmodus")[0];
  var felder = ["xshowdurchschntipp", "xpfeiltipp"];
  for (var i = 0; i < felder.length; i++) {
    var feld = document.getElementsByName(felder[i])[0];
    if (feld && modus) {
      feld.disabled = (modus.value != 1);
    }
  }
}

function regelnchange() {
  lmotest=false;
  if (document.getElementsByName("xregeln")[0].checked==1) {
    document.getElementsByName("xregelnlink")[0].disabled=false;
    }
  else {
    document.getElementsByName("xregelnlink")[0].disabled=true;
    }
  }

function jokerchange() {
lmotest=false;
  if (document.getElementsByName("xjokertipp")[0].checked==1) {
    document.getElementsByName("xjokertippmulti")[0].disabled=false;   
    }
  else {
    document.getElementsByName("xjokertippmulti")[0].disabled=true;    
    }
  }

function viewerchange() {
lmotest=false;
  if (document.getElementsByName("xviewertipp")[0].checked==1) {
    document.getElementsByName("xviewertage")[0].disabled=false;   
  } else {
    document.getElementsByName("xviewertage")[0].disabled=true;    
  }
  if (document.getElementsByName("xsttipp")[0].checked==0 && document.getElementsByName("xviewertipp")[0].checked==0) {
      alert('<?php echo $text['tipp'][301]?>');
  }
}	  
// --->
</script>