<?php include("../init.php");?>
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
lmotest=true;

function lmoimg (x,y){
  document.getElementsByName("ximg"+x)[0].src = y.src;
  }
function lmotorclk(x,y,z){
  if (document.all && !window.opera){
    if (z==38){lmotorauf(x,y,1);}
    if (z==40){lmotorauf(x,y,-1);}
    }
  }
function lmoteamauf(x,z){
  var a=document.getElementsByName(x)[0].value;
  if (isNaN(a)==true){a=0;} else {a=parseInt(a);}
  if (a>40){a=40;}
  if (a<4){a=4;}
  if ((z==1) && (a<40)){a++;}
  if ((z==-1) && (a>4)){a--;}
  document.getElementsByName(x)[0].value=a;
  lmotest=false;
  }
function lmoteamclk(x,z){
  if (document.all && !window.opera){
    if (z==38){lmoteamauf(x,1);}
    if (z==40){lmoteamauf(x,-1);}
    }
  }
function lmoanzstauf(x,z){
  var a=document.getElementsByName(x)[0].value;
  if (isNaN(a)==true){a=0;} else {a=parseInt(a);}
  if (a>116){a=116;}
  if (a<1){a=1;}
  if ((z==1) && (a<116)){a++;}
  if ((z==-1) && (a>1)){a--;}
  document.getElementsByName(x)[0].value=a;
  lmotest=false;
  }
function lmoanzstclk(x,z){
  if (document.all && !window.opera){
    if (z==38){lmoanzstauf(x,1);}
    if (z==40){lmoanzstauf(x,-1);}
    }
  }
function lmoanzspauf(x,z){
  var a=document.getElementsByName(x)[0].value;
  if (isNaN(a)==true){a=0;} else {a=parseInt(a);}
  if (a>40){a=40;}
  if (a<1){a=1;}
  if ((z==1) && (a<40)){a++;}
  if ((z==-1) && (a>1)){a--;}
  document.getElementsByName(x)[0].value=a;
  lmotest=false;
  }
function lmoanzspclk(x,z){
  if (document.all && !window.opera){
    if (z==38){lmoanzspauf(x,1);}
    if (z==40){lmoanzspauf(x,-1);}
    }
  }
function lmotorauf(x,y,z){
  if (x=="a"){xx="b";}
  if (x=="b"){xx="a";}
  var a=document.getElementsByName("xgoal"+x+y)[0].value;
  if (a==""){a="-1";}
  if (a=="_"){a="-1";}
  if (a=="X"){a="-2";}
  if (a=="x"){a="-2";}
  var aa=document.getElementsByName("xgoal"+xx+y)[0].value;
  if (aa==""){aa="-1";}
  if (aa=="_"){aa="-1";}
  var ab=aa;
  if (isNaN(a)==true){a=0;} else {a=parseInt(a);}
  if ((z==1) && (a<9999)){a++;}
  if ((z==-1) && (a>-1)){a--;}
  if ((a>-1) && (aa<0)){aa=0;}
  if ((a<0) && (aa>-1)){aa=-1;}
  if (a==-2){a="X";}
  if (a==-1){a="_";}
  document.getElementsByName("xgoal"+x+y)[0].value=a;
  if (ab!=aa){
    if (aa==-1){aa="_";}
    document.getElementsByName("xgoal"+xx+y)[0].value=aa;
    }  
  lmotest=false;
  if (a=="X"){lmotorgte(x,y);}
  }
function lmotorgte(x,y){
  var a=document.getElementsByName("xgoal"+x+y)[0].value;
  if ((a=="X") || (a=="x")){
    a="-2";
    if (x=="a"){b=1;c="b";}
    if (x=="b"){b=2;c="a";}
    document.getElementsByName("xgoal"+x+y)[0].value=document.getElementsByName("xgoal"+c+y)[0].value;
    document.getElementsByName("xmsieg"+y)[0].selectedIndex=b;
    }
  lmotest=false;
  }
function lmofilename(){
  var s=document.getElementsByName("xfile")[0].value;
  if (s.length==0){s='noname';}
  s=s.replace(/\\/,"/")
  if (s.lastIndexOf("/")>-1){var t=s.substr(s.lastIndexOf("/")+1,s.length); s=t;}
  if (s.substr(s.length-4,s.length).toLowerCase()==".l98"){var t=s.substr(0,s.length-4); s=t;}
  document.getElementsByName("xfile")[0].value=s;
  lmotest=false;
  }
function lmotitelname(){
  var s=document.getElementsByName("xtitel")[0].value;
  if (s.length==0){s='No Name';}
  document.getElementsByName("xtitel")[0].value=s;
  lmotest=false;
  }
function dolmoedit(){
  lmotest=false;
  }
function chklmopass(){
  if (lmotest == true){
    return confirm("<?php echo $text[117] ?>");
  } else {
    return true;
  }
}
function dolmoedi2(a,s){
  var s1=document.getElementsByName(s)[0].value;
  for (var i=1;i<=a;i++){
    if (s!="xplatz"+i){
      var s2=document.getElementsByName("xplatz"+i)[0].value;
      if (s1==s2){
        s3=0;
        s4=0;
        for (var j=1;j<=a;j++){
          s4=s4+j;
          if (s!="xplatz"+j){
            s3=s3+eval(document.getElementsByName("xplatz"+j)[0].value);
          }
        }
        document.getElementsByName("xplatz"+i)[0].selectedIndex=parseInt(s4-s3-1);
      }
    }
  }
  lmotest=false;
}
function chklmopas2(a){
  var r=true;
  if (lmotest == true){
    r=confirm("<?php echo $text[117] ?>");
    }
  if (lmotest == false){
    var s3=false;
    for (var i=1;i < a;i++){
      for (var j=i+1;j <= a;j++){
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

function fillAll(elm) {
  for (var i = 0; i < elm.form.elements.length; i++) {
    if (elm.form.elements[i].name.indexOf(elm.name.substr(0,5)) >=0 ) {
      elm.form.elements[i].value = elm.value;
    }
  }

}