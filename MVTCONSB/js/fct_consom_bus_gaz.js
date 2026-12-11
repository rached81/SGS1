
//Validation des zones de saisie de l'entête de la consommation gazoil
function v_ent_consom_gaz(dt,pmp)
{
	document.frm.vent.disabled=true;
	document.getElementById("msgdate").innerHTML = "";
	if(!(document.frm.bcndate.value) || (document.frm.bcndate.value.length == 0))
	{
		document.getElementById("msgdate").innerHTML = "<font color='#FF0000'>Date de B.C.N est obligatoire</font>";
		document.frm.bcndate.focus();
		return 0;
	}
	document.getElementById("msgdate").innerHTML = "";
	if(document.frm.npompe.value <= 0)
	{
		document.getElementById("msgpmp").innerHTML = "<font color='#FF0000'>Veuillez Choisir le N° de pompe</font>";
		document.frm.npompe.focus();
		return 0;
	}
	document.getElementById("msgpmp").innerHTML = "";
	ajax_index_pompe(document.frm.magcod.value,pmp);
	document.frm.vent.disabled=false;
	document.frm.vent.focus();
	return 1;	 
}

//Passage de la partie entête vers la partie détail de la consommation gazoil
function valid_ent_consom_gaz()
{
	ajax_aff_detail("consgaz");
	document.frm.vent.disabled=true;
	//zones entete
	document.frm.bcndate.disabled = true;
	document.frm.npompe.disabled = true;
	$('.date-pick').dpSetDisabled(true);
	return 1;	 
}

//Désactivé les touche alphanétiques du clavier
function num_key()
{
	if(event.keyCode == 110)
		return true;
	if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) 
	{ 
		event.returnValue = false;
	} 
	if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47))
	{ 
		return false;
	}
}
/*
//Suppression de BCN de la base de données 
function supprimer(type)
{
	resultat = confirm('Voulez-vous vraiment supprimer cette Demande de BCN ?');
	if(resultat == 1)
	{
		document.frm.action = './crtlbcn/save_bcn.php?'+type+'=2';
		document.frm.submit();
	}
	else
		alert('Suppression annulée !');
}


//Enregistrement dans la base de données (Création ou Modification)
function save(type)
{
	resultat = confirm('Voulez-vous bien enregistrer cette demande de BCN ?');
	if(resultat == 1)
	{
		//zones entete
		document.frm.bcndate.disabled = false;
		document.frm.suticod.disabled = false;
		document.frm.joucod.disabled = false;
		//zones détails
		document.frm.artcod.disabled = false;
		if (type != 'srv')	document.frm.nbus.disabled = false;
		document.frm.bcnqdem.disabled = false;
		
		document.frm.action = './crtlbcn/save_bcn.php?'+type+'=1';
		document.frm.submit();
	}
	else
		alert('Enregistrement  annulée !');
}

//Annulation de l'opération de saisie
function cancel(type)
{
	if(type == 'gaz')
	{
		document.frm.nbus.value = "";
		document.getElementById("msgnbus").innerHTML = "";
		document.frm.bcnqdem.value = "";
		document.getElementById("msgqte").innerHTML = "";
		document.frm.nbus.focus();	
	}
	if(type == 'srv')
	{
		document.frm.artcod.value = "";
		document.getElementById("msgart").innerHTML = "";
		document.frm.bcnqdem.value = "";
		document.getElementById("msgqte").innerHTML = "";
		document.frm.artcod.focus();
	}
	if(type == 'bus')
	{
		document.frm.artcod.value = "";
		document.getElementById("msgart").innerHTML = "";
		document.frm.nbus.value = "";
		document.getElementById("msgnbus").innerHTML = "";
		document.frm.bcnqdem.value = "";
		document.getElementById("msgqte").innerHTML = "";
		document.frm.artcod.focus();
	}
	document.frm.mbcnseq.value = "*";
	document.frm.valider.disabled = false;
}

//Enregistrement des qtantité livrées dans la table BCNDB
function livrer(type)
{
	resultat = confirm('Voulez-vous bien enregistrer les quantites a livrer de cette demande BCN ?');
	if(resultat == 1)
	{
		document.frm.action = './crtlbcn/save_bcn.php?'+type+'=3';
		document.frm.submit();
	}
	else
	alert('Enregistrement  annulé !');
}
*/
//Validation des zones de saisie de détail
function validate(nbbus,pmpidx,aff,srv)
{
	document.frm.ajouter.disabled=true;
	ajax_valide_nbus_gaz(nbbus,aff,srv);
	if (document.frm.errcode.value > 0 )
	{
		document.frm.nbus.focus();
		return 0;
	}
}

//Validation des zones de saisie de détail cas de service
function v_srv(cdart,qte)
{
	ajax_valide_art(cdart, -1,'srv');
	if (document.frm.errcode.value == 1 )
	{
		document.frm.artcod.focus();
		return 0;
	}
	document.frm.valider.disabled = true;
	ajax_valide_qte(qte,cdart,'srv');
	if (document.frm.errcode.value == 3 )
	{
		document.frm.bcnqdem.focus();
		return 0;
	}
	document.frm.ajouter.disabled=false;
	document.frm.ajouter.focus();

	return 1;	
}
//Validation des zones de saisie de détail cas de parc
function v_prc(cdart,nbbus,qte)
{
	ajax_valide_art(cdart, nbbus,'bus');
	if (document.frm.errcode.value == 1 )
	{
		document.frm.artcod.focus();
		return 0;
	}
	document.frm.valider.disabled = true;
	ajax_valide_nbus(nbbus,cdart);
	if (document.frm.errcode.value > 0 )
	{
		document.frm.nbus.focus();
		return 0;
	}
	ajax_valide_qte(qte,cdart,'bus');
	if (document.frm.errcode.value == 3 )
	{
		document.frm.bcnqdem.focus();
		return 0;
	}
	document.frm.ajouter.disabled=false;
	document.frm.ajouter.focus();
	return 1;	
}
//Validation des zones de saisie de détail cas de carburant & lubrifiant
function v_gaz(cdart,nbbus,qte,nature)
{
	ajax_valide_nbus_gaz(nbbus,nature);
	if (document.frm.errcode.value == 2 )
	{
		document.frm.nbus.focus();
		return 0;
	}
	document.frm.valider.disabled = true;
	ajax_valide_qte(qte,cdart,'bus');
	if (document.frm.errcode.value == 3 )
	{
		document.frm.bcnqdem.focus();
		return 0;
	}
	document.frm.ajouter.disabled=false;
	document.frm.ajouter.focus();
	return 1;	
}

//ajout article 
function add_art(seq, cdart, qte, nbbus,srv,type)
{
	var seq1 = seq;
	var nextseq = document.frm.bcnseq.value;
	if (document.frm.mbcnseq.value != "*")	
		seq1 = document.frm.mbcnseq.value;	
	if (validate(cdart,nbbus,qte,type) > 0)
		ajax_add_art(seq1,cdart,qte,nbbus,srv,type);
	if((type != "gaz") && (type != "gazi"))
	{
		document.frm.artcod.value = "";
		document.getElementById("msgart").innerHTML = "";
		document.frm.artcod.focus();
	}
	if(type != "srv")
	{
		document.frm.nbus.value = "";
		document.getElementById("msgnbus").innerHTML = "";
		if((type == "gaz") || (type == "gazi")) 
			document.frm.nbus.focus();
	}
	document.frm.bcnqdem.value = "";
	document.getElementById("msgqte").innerHTML = "";
	document.frm.nbart.value = seq;
	document.frm.valider.disabled=false;
	if (seq1 == seq)
	{
		nextseq ++;
		document.frm.bcnseq.value = nextseq;
		nextseq ++;
	}
	document.frm.mbcnseq.value = "*";
	document.frm.ajouter.disabled=true;
	document.frm.valider.disabled = false;
}

// fonction pour la modifcation d'une ligne dans le détail BCN 
function upd_art(seq,cdart,nbbus,qte)
{
	document.frm.mbcnseq.value = seq;
	document.frm.artcod.value = cdart;
	if(nbbus != -1) document.frm.nbus.value = nbbus;
	document.frm.bcnqdem.value = qte;
	document.frm.artcod.focus();
}

// fonction pour la modifcation d'une ligne dans le détail BCN gazoil
function upd_gazoil(seq,nbbus,qte)
{
	document.frm.mbcnseq.value = seq;
	document.frm.nbus.value = nbbus;
	document.frm.bcnqdem.value = qte;
	document.frm.bcnqdem.focus();
}*/


