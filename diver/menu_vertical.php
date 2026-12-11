<html>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript" type="text/JavaScript">
<!--
function MM_preloadImages() { //v3.0
  var d=document; if(d.images){ if(!d.MM_p) d.MM_p=new Array();
    var i,j=d.MM_p.length,a=MM_preloadImages.arguments; for(i=0; i<a.length; i++)
    if (a[i].indexOf("#")!=0){ d.MM_p[j]=new Image; d.MM_p[j++].src=a[i];}}
}

function MM_findObj(n, d) { //v4.01
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && d.getElementById) x=d.getElementById(n); return x;
}

function MM_nbGroup(event, grpName) { //v6.0
  var i,img,nbArr,args=MM_nbGroup.arguments;
  if (event == "init" && args.length > 2) {
    if ((img = MM_findObj(args[2])) != null && !img.MM_init) {
      img.MM_init = true; img.MM_up = args[3]; img.MM_dn = img.src;
      if ((nbArr = document[grpName]) == null) nbArr = document[grpName] = new Array();
      nbArr[nbArr.length] = img;
      for (i=4; i < args.length-1; i+=2) if ((img = MM_findObj(args[i])) != null) {
        if (!img.MM_up) img.MM_up = img.src;
        img.src = img.MM_dn = args[i+1];
        nbArr[nbArr.length] = img;
    } }
  } else if (event == "over") {
    document.MM_nbOver = nbArr = new Array();
    for (i=1; i < args.length-1; i+=3) if ((img = MM_findObj(args[i])) != null) {
      if (!img.MM_up) img.MM_up = img.src;
      img.src = (img.MM_dn && args[i+2]) ? args[i+2] : ((args[i+1])? args[i+1] : img.MM_up);
      nbArr[nbArr.length] = img;
    }
  } else if (event == "out" ) {
    for (i=0; i < document.MM_nbOver.length; i++) {
      img = document.MM_nbOver[i]; img.src = (img.MM_dn) ? img.MM_dn : img.MM_up; }
  } else if (event == "down") {
    nbArr = document[grpName];
    if (nbArr)
      for (i=0; i < nbArr.length; i++) { img=nbArr[i]; img.src = img.MM_up; img.MM_dn = 0; }
    document[grpName] = nbArr = new Array();
    for (i=2; i < args.length-1; i+=2) if ((img = MM_findObj(args[i])) != null) {
      if (!img.MM_up) img.MM_up = img.src;
      img.src = img.MM_dn = (args[i+1])? args[i+1] : img.MM_up;
      nbArr[nbArr.length] = img;
  } }
}
//-->
</script>
</head>
<br><br>
<body  bgcolor="#F4F7F7"  link="#FFFFFF" vlink="#FFFFFF" alink="#FFCC00" onLoad="MM_preloadImages('img/b_boite1.GIF','img/b_boite2.GIF','img/b_ecrire1.GIF','img/b_ecrire2.GIF','img/b_envoye1.GIF','img/b_envoye2.GIF','img/b_accueil1.GIF','img/b_accueil2.GIF','img/b_m1.GIF','img/b_f1.GIF','img/b_a1.GIF','img/b_a2.GIF','img/b_a11.GIF','img/b_a12.GIF')">
<table border="0" cellpadding="0" cellspacing="0">
  <tr> 
    <td><img name="messagerie" src="img/b_m1.GIF" border="0" alt="" onLoad=""></td>
  </tr>
  <tr> 
    <td><a href="boite_reception.php3" target="mainFrame" onClick="MM_nbGroup('down','group1','boite','img/b_boite1.GIF',1)" onMouseOver="MM_nbGroup('over','boite','img/b_boite2.GIF','img/b_boite2.GIF',1)" onMouseOut="MM_nbGroup('out')"><img src="img/b_boite1.GIF" alt="" name="boite" width="186" height="35" border="0" onload=""></a></td>
  </tr>
  <tr> 
    <td><a href="message_nouveau.php3" target="mainFrame" onClick="MM_nbGroup('down','group1','ecrire','img/b_ecrire1.GIF',1)" onMouseOver="MM_nbGroup('over','ecrire','img/b_ecrire2.GIF','img/b_ecrire2.GIF',1)" onMouseOut="MM_nbGroup('out')"><img src="img/b_ecrire1.GIF" alt="" name="ecrire" width="186" height="35" border="0" onload=""></a></td>
  </tr>
  <tr> 
    <td><a href="message_envoye.php3" target="mainFrame" onClick="MM_nbGroup('down','group1','envoye','img/b_envoye1.GIF',1)" onMouseOver="MM_nbGroup('over','envoye','img/b_envoye2.GIF','img/b_envoye2.GIF',1)" onMouseOut="MM_nbGroup('out')"><img src="img/b_envoye1.GIF" alt="" name="envoye" width="186" height="35" border="0" onload=""></a></td>
  </tr>
  <tr> 
    <td><img name="forum" src="img/b_f1.GIF" border="0" alt="" onLoad=""></td>
  </tr>
  <tr> 
    <td><a href="index_forum.php3" target="mainFrame" onClick="MM_nbGroup('down','group1','accueil','img/b_accueil1.GIF',1)" onMouseOver="MM_nbGroup('over','accueil','img/b_accueil2.GIF','img/b_accueil2.GIF',1)" onMouseOut="MM_nbGroup('out')"><img src="img/b_accueil1.GIF" alt="" name="accueil" width="186" height="35" border="0" onload=""></a></td>
  </tr>
  <tr> 
    <td><a href="box_aj_me.php3" target="mainFrame" onClick="MM_nbGroup('down','group1','nouveau','img/b_ecrire1.GIF',1)" onMouseOver="MM_nbGroup('over','nouveau','img/b_ecrire2.GIF','img/b_ecrire2.GIF',1)" onMouseOut="MM_nbGroup('out')"><img src="img/b_ecrire1.GIF" alt="" name="nouveau" width="186" height="35" border="0" onload=""></a></td>
  </tr>
  <tr> 
    <td><img name="agenda" src="img/b_a1.GIF" border="0" alt="" onLoad=""></a></td>
  </tr>
  <tr>
    <td><a href="index_agenda.php3" target="mainFrame" onClick="MM_nbGroup('down','group1','agenda2','img/b_a11.GIF',1)" onMouseOver="MM_nbGroup('over','agenda2','img/b_a12.GIF','img/b_a12.GIF',1)" onMouseOut="MM_nbGroup('out')"><img name="agenda2" src="img/b_a11.GIF" border="0" alt="" onLoad=""></a></td>
  </tr>
</table><table align="center">
<tr>
<td>&nbsp;</td></tr>
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>
</html>
