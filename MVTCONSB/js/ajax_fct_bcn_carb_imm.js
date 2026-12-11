// fonction Ajax pour la validation du N° BM 
function ajax_valide_bm(bm)
{
	//window.location ="./crtlbcn/chk_bcn_carb_imm.php?v=0&bm="+bm;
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
			document.getElementById("msgbm").innerHTML = '<font color="'+element2+'">'+element1+'</font>';
			document.frm.errcode.value = element3;
		}
	}
	var m = 1;
	if (document.frm.mbcnseq.value == "*")	
		m = 0;	
	xmlhttp.open("GET","./crtlbcn/chk_bcn_carb_imm.php?v=0&bm="+bm+"&m="+m,false);
	xmlhttp.send();
}

// fonction Ajax pour la validation du numéro de véhicule essence 
function ajax_valide_imm(imm)
{
	document.frm.artcod.disabled =  false;
	var url = "./crtlbcn/chk_bcn_carb_imm.php?v=1&imm="+imm+"&art="+document.frm.artcod.value;
	document.frm.artcod.disabled =  true;
	//window.location =url;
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
			document.getElementById("msgimm").innerHTML = '<font color="'+element2+'">'+element1+'</font>';
			document.frm.errcode.value = element3;
		}
	}
	xmlhttp.open("GET",url,false);
	xmlhttp.send();
}

// fonction Ajax pour la validation de la quantité demandé dans le détail BCN 
function ajax_valide_qte(qte,bm,art)
{
	//	window.location ="./crtlbcn/chk_bcn_carb_imm.php?v=2&bcnqdem="+qte;
	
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
	xmlhttp.open("GET","./crtlbcn/chk_bcn_carb_imm.php?v=2&bcnqdem="+qte+"&bm="+bm+"&art="+art,false);
	xmlhttp.send();
}

// fonction Ajax pour l'ajout d'un nouveau article essence dans le détail BCN 
function ajax_add_bm(dt,mag,srv,aff,seq1,nbm,imm,qte,art)
{
	var url = "./crtlbcn/data_tbl_bcn.php?add=1&nbm="+nbm+"&bcnqdem="+qte+"&bcnseq="+seq1+
	          "&imm="+imm+"&bcndate="+dt+"&magcod="+mag+"&suticod="+srv+"&art="+art;
	//window.location = url;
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
	xmlhttp.open("GET",url,false);
	xmlhttp.setRequestHeader('Content-Type',  "text/xml");
	xmlhttp.send();
}


//fonction Ajax pour la suppression d'un article dans le détail BCN 
function ajax_del_art(seq)
{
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
	xmlhttp.open("GET","./crtlbcn/data_tbl_bcn.php?add=0&seq="+seq,false);
	xmlhttp.setRequestHeader('Content-Type',  "text/xml");
	xmlhttp.send();
}

//Affichage de la zone de saisie détail BCN
function ajax_aff_detail()
{
   //window.location ="./crtlbcn/detail_bcn_carb_imm.php";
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
	xmlhttp.open("GET","./crtlbcn/detail_bcn_carb_imm.php",false);
	xmlhttp.setRequestHeader('Content-Type',  "text/xml");
	xmlhttp.send();
}

