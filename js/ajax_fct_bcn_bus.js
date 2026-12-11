//	fonction ajax
// fonction Ajax pour la validation du code article dans le détail BCN 
function ajax_valide_art(artcod,nbbus,type)
{
	//window.location ="./crtlbcn/chk_bcn_bus.php?v=1&artcod="+artcod+"&m="+0+"&nbus="+nbbus+"&type="+type;
	if (window.XMLHttpRequest)
  	{
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp=new XMLHttpRequest();
	}
	else
	{
		// code for IE6, IE5
		xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
	}
	xmlhttp.onreadystatechange=function()
	{
	 	if (xmlhttp.readyState==4 && xmlhttp.status==200)
		{
			var response = xmlhttp.responseXML.documentElement;
    		var element1 = response.getElementsByTagName('Msg1')[0].firstChild.nodeValue;
    		var element2 = response.getElementsByTagName('couleur1')[0].firstChild.nodeValue;
    		var element3 = response.getElementsByTagName('err1')[0].firstChild.nodeValue;
			document.getElementById("msgart").innerHTML = '<font color="'+element2+'">'+element1+'</font>';
			document.frm.errcode.value = element3;
		}
	}
	var m = 1;
	if (document.frm.mbcnseq.value == "*")	
		m = 0;	
	xmlhttp.open("GET","./crtlbcn/chk_bcn_bus.php?v=1&artcod="+artcod+"&m="+m+"&nbus="+nbbus+"&type="+type,false);
	xmlhttp.send();
}

// fonction Ajax pour la validation du numéro de bus demandé dans le détail BCN 
function ajax_valide_nbus(nbus,artcod)
{
	//window.location ="./crtlbcn/chk_bcn_parc.php?v=2&nbus="+nbus+"&artcod="+artcod;
	if (window.XMLHttpRequest)
  	{
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp=new XMLHttpRequest();
	}
	else
	{
		// code for IE6, IE5
		xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
	}
	xmlhttp.onreadystatechange=function()
	{
	 	if (xmlhttp.readyState==4 && xmlhttp.status==200)
		{
			var response = xmlhttp.responseXML.documentElement;
    		var element1 = response.getElementsByTagName('Msg2')[0].firstChild.nodeValue;
    		var element2 = response.getElementsByTagName('couleur2')[0].firstChild.nodeValue;
    		var element3 = response.getElementsByTagName('err2')[0].firstChild.nodeValue;
			document.getElementById("msgnbus").innerHTML = '<font color="'+element2+'">'+element1+'</font>';
			document.frm.errcode.value = element3;
		}
	}
	xmlhttp.open("GET","./crtlbcn/chk_bcn_bus.php?v=2&nbus="+nbus+"&artcod="+artcod+"&type=bus",false);
	xmlhttp.send();
}


// fonction Ajax pour la validation du numéro de bus du  consommation gazoil 
//nature = local ou inter bureau
function ajax_valide_nbus_gaz(nbus,nature)
{
	//window.location ="./crtlbcn/chk_bcn_parc.php?v=2&nbus="+nbus+"&artcod="+artcod;
	if (window.XMLHttpRequest)
  	{
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp=new XMLHttpRequest();
	}
	else
	{
		// code for IE6, IE5
		xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
	}
	xmlhttp.onreadystatechange=function()
	{
	 	if (xmlhttp.readyState==4 && xmlhttp.status==200)
		{
			var response = xmlhttp.responseXML.documentElement;
    		var element1 = response.getElementsByTagName('Msg2')[0].firstChild.nodeValue;
    		var element2 = response.getElementsByTagName('couleur2')[0].firstChild.nodeValue;
    		var element3 = response.getElementsByTagName('err2')[0].firstChild.nodeValue;
			document.getElementById("msgnbus").innerHTML = '<font color="'+element2+'">'+element1+'</font>';
			document.frm.errcode.value = element3;
		}
	}
	xmlhttp.open("GET","./crtlbcn/chk_bcn_bus.php?v=5&nbus="+nbus+"&nature="+nature+"&type=gaz",false);
	xmlhttp.send();
}

// fonction Ajax pour la validation de la quantité demandé dans le détail BCN 
function ajax_valide_qte(qte,artcod,type)
{
	//window.location ="./crtlbcn/chk_bcn_parc.php?v=2&bcnqdem="+qte+"&artcod="+artcod;
	if (window.XMLHttpRequest)
  	{
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp=new XMLHttpRequest();
	}
	else
	{
		// code for IE6, IE5
		xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
	}
	xmlhttp.onreadystatechange=function()
	{
	 	if (xmlhttp.readyState==4 && xmlhttp.status==200)
		{
			var response = xmlhttp.responseXML.documentElement;
    		var element1 = response.getElementsByTagName('Msg3')[0].firstChild.nodeValue;
    		var element2 = response.getElementsByTagName('couleur3')[0].firstChild.nodeValue;
    		var element3 = response.getElementsByTagName('err3')[0].firstChild.nodeValue;
			document.getElementById("msgqte").innerHTML = '<font color="'+element2+'">'+element1+'</font>';
			document.frm.errcode.value = element3;
		}
	}
	xmlhttp.open("GET","./crtlbcn/chk_bcn_bus.php?v=3&bcnqdem="+qte+"&artcod="+artcod+"&type="+type,false);
	xmlhttp.send();
}

// fonction Ajax pour la validation de la quantité à livrée dans le détail BCN 
function ajax_valide_qte_liv(artcod,qtedem,qteliv,seq)
{
	//window.location ="./crtlbcn/chk_bcn_parc.php?v=4&bcnqdem="+qtedem+"&artcod="+artcod+"&bcnqliv="+qteliv;
	if (window.XMLHttpRequest)
  	{
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp=new XMLHttpRequest();
	}
	else
	{
		// code for IE6, IE5
		xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
	}
	xmlhttp.onreadystatechange=function()
	{
	 	if (xmlhttp.readyState==4 && xmlhttp.status==200)
		{
			var response = xmlhttp.responseXML.documentElement;
    		var element1 = response.getElementsByTagName('Msg2')[0].firstChild.nodeValue;
    		var element2 = response.getElementsByTagName('couleur2')[0].firstChild.nodeValue;
    		var element3 = response.getElementsByTagName('err2')[0].firstChild.nodeValue;
			document.getElementById("msgqte"+seq).innerHTML = '<font color="'+element2+'">'+element1+'</font>';
			document.frm.errcode.value = element3;
		}
	}
	xmlhttp.open("GET","./crtlbcn/chk_bcn_bus.php?v=4&bcnqdem="+qtedem+"&artcod="+artcod+"&bcnqliv="+qteliv,false);
	xmlhttp.send();
}

// fonction Ajax pour l'ajout d'un nouveau article dans le détail BCN 
function ajax_add_art(seq,artcod,qte,nbus,srv,type)
{
	//window.location ="./crtlbcn/data_tbl_bcnd.php?add=1&artcod="+artcod+"&bcnqdem="+qte+"&bcnseq="+seq+"&nbus="+nbus+"&suticod="+srv+"&m="+m+"&type="+type;
	if (window.XMLHttpRequest)
  	{
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp=new XMLHttpRequest();
	}
	else
	{
		// code for IE6, IE5
		xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
	}
	xmlhttp.onreadystatechange = function()
	{
	 	if (xmlhttp.readyState==4 && xmlhttp.status==200)
		{
			document.getElementById("tbldetail").innerHTML=xmlhttp.responseText;
		}
	}
	var m = 1;
	if (document.frm.mbcnseq.value == "*")	
		m = 0;	
	xmlhttp.open("GET","./crtlbcn/data_tbl_bcnd.php?add=1&artcod="+artcod+"&bcnqdem="+qte+"&bcnseq="+seq+"&nbus="+nbus+"&suticod="+srv+"&m="+m+"&type="+type,false);
	xmlhttp.setRequestHeader('Content-Type',  "text/xml");
	xmlhttp.send();
}


// fonction Ajax pour la suppression d'un article dans le détail BCN 
function ajax_del_art(seq,type)
{
	//window.location ="./crtlbcn/chk_bcn_parc.php?v=3&artcod="+artcod+"&bcnqdem="+qte;
	if (window.XMLHttpRequest)
  	{
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp=new XMLHttpRequest();
	}
	else
	{
		// code for IE6, IE5
		xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
	}
	xmlhttp.onreadystatechange = function()
	{
	 	if (xmlhttp.readyState==4 && xmlhttp.status==200)
		{
			document.getElementById("tbldetail").innerHTML=xmlhttp.responseText;
			nbart = document.frm.bcnseq.value;
			nbart --; 
			nbart = document.frm.bcnseq.value = nbart;
			if (nbart > 0)
				document.frm.valider.disabled=false;
			else
				document.frm.valider.disabled=true;
		}
	}
	xmlhttp.open("GET","./crtlbcn/data_tbl_bcnd.php?add=0&suticod=0&nbus=0&seq="+seq+"&type="+type,false);
	xmlhttp.setRequestHeader('Content-Type',  "text/xml");
	xmlhttp.send();
}

//Affichage de la zone de saisie détail BCN
function ajax_aff_detail(type)
{
//window.location ="./crtlbcn/detail_bcn.php?type="+type;
	if (window.XMLHttpRequest)
  	{
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp=new XMLHttpRequest();
	}
	else
	{
		// code for IE6, IE5
		xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
	}
	xmlhttp.onreadystatechange = function()
	{
	 	if (xmlhttp.readyState==4 && xmlhttp.status==200)
		{
			document.getElementById("detail").innerHTML=xmlhttp.responseText;
		}
	}
	xmlhttp.open("GET","./crtlbcn/detail_bcn.php?type="+type,false);
	xmlhttp.setRequestHeader('Content-Type',  "text/xml");
	xmlhttp.send();
}

