<script type="text/javascript">

name="lmo3";
img0 = new Image();
img0.src = "<?php echo URL_TO_IMGDIR;?>/lmo-admin0.gif";
img1 = new Image();
img1.src = "<?php echo URL_TO_IMGDIR;?>/lmo-admin1.gif";
img2 = new Image();
img2.src = "<?php echo URL_TO_IMGDIR;?>/lmo-admin2.gif";
img3 = new Image();
img3.src = "<?php echo URL_TO_IMGDIR;?>/lmo-admin3.gif";
img4 = new Image();
img4.src = "<?php echo URL_TO_IMGDIR;?>/lmo-admin4.gif";
img5 = new Image();
img5.src = "<?php echo URL_TO_IMGDIR;?>/lmo-admin5.gif";
var lmotest=true;
function chklmopass(){
  if (lmotest == true){
    return confirm("<?php echo $text[117] ?>");
  } else {
    return true;
  }
}
function chklmopas2(a){
  var r=true;
  if (lmotest == true){
    alert("<?php echo $text[117] ?>");
    r=false;
    }
  if (lmotest == false){
    var s3=false;
    for (var i=1;i<a;i++){
      for (var j=i+1;j<=a;j++){
        var s1=document.getElementsByName("xplatz"+i)[0].value;
        var s2=document.getElementsByName("xplatz"+j)[0].value;
        if (s1==s2){s3=true;}
        }
      }
    if (s3 == true){
      alert("<?php echo $text[416]; ?>");
      r=false;
      }
    }
  if (r == false){
    return false;
    }
  }
function chklmolink(){
  if (lmotest == false){
    return confirm("<?php echo $text[119] ?>");
  } else {
    return true;
  }
}
function siklmolink(adresse){
  return confirm("<?php echo $text[249] ?>");
}
function dellmolink(adresse,titel){
  return confirm("<?php echo $text[296] ?>:\n"+titel);
}
function emllmolink(adresse,emailaddi,el){
  var ema=prompt("<?php echo $text[346] ?>",emailaddi);
  if (!ema){
    return;
  }
  if (!el || !el.parentNode || !window.fetch){
    window.open(adresse+"&madr="+encodeURIComponent(ema),"lmoelm","width=250,height=150,resizable=yes,dependent=yes");
    return;
  }
  var li=el.parentNode;
  var old=li.querySelector(".lmo-mailstate");
  if (old){
    li.removeChild(old);
  }
  var st=document.createElement("span");
  st.className="lmo-mailstate";
  st.setAttribute("role","status");
  st.style.marginLeft="0.8em";
  st.textContent="\u2026";
  li.appendChild(st);
  fetch(adresse+"&ajax=1&madr="+encodeURIComponent(ema),{credentials:"same-origin"})
    .then(function(r){return r.json();})
    .then(function(d){
      st.style.color=d.ok?"#080":"#c00";
      st.style.fontWeight=d.ok?"normal":"bold";
      st.textContent=(d.ok?"\u2713 ":"\u2717 ")+d.message;
      if (d.ok){
        window.setTimeout(function(){if (st.parentNode){st.parentNode.removeChild(st);}},8000);
      }
    })
    .catch(function(){
      st.style.color="#c00";
      st.textContent="\u2717 Error";
    });
}
function dteamlmolink(adresse,team){
  return confirm("<?php echo $text[332] ?>:\n"+team);
}
function ateamlmolink(adresse){
  return confirm("<?php echo $text[335] ?>");
}
function opencal(feld,startdat){
  lmocal="<?php echo URL_TO_LMO;?>/lmo-admincal.php?abs=lmoedit&feld="+feld;
  if (startdat!=""){lmocal=lmocal+"&calshow="+startdat;}
  lmowin = window.open(lmocal,"lmocalpop","width=220,height=200,resizable=yes,dependent=yes");
  lmotest=false;
  return false;
}

</script>