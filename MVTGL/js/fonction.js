// JavaScript Document
//test du format date
function is_date(d)
{
	// Cette fonction permet de vérifier la validité d'une date au format jj/mm/aaaa
	// Par Romuald
	if (d == "") // si la variable est vide on retourne faux
	return false;
	e = new RegExp("^[0-9]{2}[/]{1}[0-9]{2}[/]{1}[0-9]{4}$","g");
	if (!e.test(d)) // On teste l'expression régulière pour valider la forme de la date
	return false; // Si pas bon, retourne faux
	// On sépare la date en 3 variables pour vérification, parseInt() converti du texte en entier
	j = parseInt(d.split("/")[0], 10); // jour
	m = parseInt(d.split("/")[1], 10); // mois
	a = parseInt(d.split("/")[2], 10); // année
	// Si l'année n'est composée que de 2 chiffres on complète automatiquement
	if (a < 1000) {
	if (a < 89) a+=2000; // Si a < 89 alors on ajoute 2000 sinon on ajoute 1900
	else a+=1900;
	}
	// Définition du dernier jour de février
	// Année bissextile si annnée divisible par 4 et que ce n'est pas un siècle, ou bien si divisible par 400
	if (a%4 == 0 && a%100 !=0 || a%400 == 0) fev = 29;
	else fev = 28;
	// Nombre de jours pour chaque mois
	nbJours = new Array(31,fev,31,30,31,30,31,31,30,31,30,31);
	// Enfin, retourne vrai si le jour est bien entre 1 et le bon nombre de jours, idem pour les mois, sinon retourn faux
	return ( m >= 1 && m <=12 && j >= 1 && j <= nbJours[m-1] );
}
//Compare date % date système
function futur_date(dt)
{
	var day = dt.substring(0,2);
	var month = dt.substring(3,5);
	var	year = dt.substring(6,10);
	var today = new Date();
	var dt1 = new Date();
	dt1.setDate(day);
	dt1.setMonth(month - 1);
	dt1.setFullYear(year);
	if (dt1.getTime() > today.getTime())
		return true;
	return false;
}

function total_qterec()
{
	 var tot = 0;
   	for( i= 1; i<= document.frm.nbligne.value ;i++)
		tot+= document.frm.elements["qtrec"+i].value;
	 return tot;
}

function jsValider(){

	document.frm.btn.disabled = true;
	
	if(document.frm.d.value == "")
	{
		alert('Date de reception est obligatoire');
		return 0;
	}
	
	if(!(is_date(document.frm.d.value)))
	{
		alert("Date de reception doit &ecirc;tre sous forme jj/mm/aaaa");
		return 0;
	}
	if (futur_date(document.frm.d.value))
	{
		alert("Date de reception est superieur a la date systeme");
		return 0;
	}
	
	
	if(document.frm.numbl.value > 0 )
	{
		ajax_existe_bl();
		if (document.frm.datebl.value == "") 
		{
			alert('Date de bon de livraison est obligatoire');
			return 0;
		}
		
		if(!(is_date(document.frm.datebl.value)))
		{
			alert("Date de reception doit &ecirc;tre sous forme jj/mm/aaaa");
			return 0;
		}
		if (futur_date(document.frm.datebl.value))
		{
			alert("Date de reception est superieur a la date systeme");
			return 0;
		}
	}
	else
	{
		if(document.frm.numfact.value > 0 )
		{
			ajax_existe_fact();
			if (document.frm.datefac.value == "")
			{
				alert('Date de bon de la facture est obligatoire');
				return 0;
			}
				if(!(is_date(document.frm.datefac.value)))
			{
				alert("Date de reception doit &ecirc;tre sous forme jj/mm/aaaa");
				return 0;
			}
			if (futur_date(document.frm.datefac.value))
			{
				alert("Date de reception est superieur a la date systeme");
				return 0;
			}
		}
		else
		{
			alert('Numero de bon de livraison ou le numero de facture est obligatoir');
			return 0;
		}
	}
	//document.frm.btn.disabled = false;
	return 1;	
}


function ajax_verifier_qte(qteartrec,qtrec,qtanom,qtecom,codecont,execont,codeol,exeol,nummag,codart)
{
//	window.location = 'test_cons.php?qteartrec='+qteartrec+'&qtrec='+qtrec+'&qtanom='+qtanom+'&qtecom='+qtecom+'&codart='+codart+'&nummag='+nummag;
	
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
			var response = xmlhttp.responseXML.documentElement;
    		var element = response.getElementsByTagName('Msg')[0].firstChild.nodeValue;
			if(element != '0')
			{	
				alert(element);
				//document.frm.qtrec.focus();
			}
			if (total_qterec() <= 0)
				document.frm.btn.disabled = true;
			else 
				document.frm.btn.disabled = false;
		}
	}
	xmlhttp.open("GET",'test_cons.php?qteartrec='+qteartrec+'&qtrec='+qtrec+'&qtanom='+qtanom+'&qtecom='+qtecom+'&codart='+codart+'&nummag='+nummag,false);
	xmlhttp.setRequestHeader('Content-Type',  "text/xml");
	xmlhttp.send();
}

function ajax_existe_bl()
{
	//window.location = "is_double.php?bl=1&numbl="+document.frm.numbl.value;
	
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
			var response = xmlhttp.responseXML.documentElement;
    		var element = response.getElementsByTagName('Msg')[0].firstChild.nodeValue;
			if(element != '0')
			{	
				alert(element);
				document.frm.numbl.focus();
			}
			if (total_qterec() <= 0)
				document.frm.btn.disabled = true;
			else 
				document.frm.btn.disabled = false;
		}
	}
	xmlhttp.open("GET",'is_double.php?bl=1&numbl='+document.frm.numbl.value,false);
	xmlhttp.setRequestHeader('Content-Type',  "text/xml");
	xmlhttp.send();
}

function ajax_existe_fact()
{
//	window.location = 'test_cons.php?qteartrec='+qteartrec+'&qtrec='+qtrec+'&qtanom='+qtanom+'&qtecom='+qtecom+'&codart='+codart+'&nummag='+nummag;
	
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
			var response = xmlhttp.responseXML.documentElement;
    		var element = response.getElementsByTagName('Msg')[0].firstChild.nodeValue;
			if(element != '0')
			{	
				alert(element);
				document.frm.numfact.focus();
			}
			if (total_qterec() <= 0)
				document.frm.btn.disabled = true;
			else 
				document.frm.btn.disabled = false;
		}
	}
	xmlhttp.open("GET",'is_double.php?fact=1&nfact='+document.frm.numfact.value,false);
	xmlhttp.setRequestHeader('Content-Type',  "text/xml");
	xmlhttp.send();
}
