//Validation des zones de saisie de l'entête
function validate_ent(dt,srv)
{
	document.frm.vent.disabled=true;
	document.getElementById("msgdate").innerHTML = "";
	if(!(document.frm.bcndate.value) || (document.frm.bcndate.value.length == 0))
	{
		document.getElementById("msgdate").innerHTML = "<font color='#FF0000'>Date de B.C.N est obligatoire</font>";
		document.frm.bcndate.focus();
		return 0;
	}
	if(document.frm.suticod.value <= 0)
	{
		document.getElementById("msgsrv").innerHTML = "<font color='#FF0000'>Veuillez Choisir le service ou la section</font>";
		document.frm.suticod.focus();
		return 0;
	}
	document.frm.vent.disabled=false;
	document.frm.vent.focus();
	return 1;	 
}

//Validation de l'entête
function valid_entete(dt,srv,type)
{
	if (validate_ent(dt,srv) > 0)
	{
		ajax_aff_detail(type);
		//zones entete
		document.frm.bcndate.disabled = true;
		document.frm.suticod.disabled = true;
		document.getElementById("msgdate").innerHTML = "";
		document.getElementById("msgsrv").innerHTML = "";
		//zones détails
		document.frm.artcod.disabled = false;
		if (type != 'srv')	document.frm.nbus.disabled = false;
		document.frm.bcnqdem.disabled = false;
		//zones boutons
		document.frm.vent.disabled=true;
		document.frm.retent.disabled=false;
		document.frm.artcod.focus();
	}
}

//Validation de l'entête
function retour_entete(type)
{
	//zones entete
	document.frm.bcndate.disabled = false;
	document.frm.bcndate.focus();
	document.frm.suticod.disabled = false;
	//zones détails
	document.frm.artcod.disabled = true;
	if (type != 'srv')	document.frm.nbus.disabled = true;
	document.frm.bcnqdem.disabled = true;
	//zones boutons
	document.frm.vent.disabled=false;
	document.frm.retent.disabled=true;
	ajax_aff_detail("0");
}
 
//Validation des zones de saisie de l'entête cas du gazoil
function validate_ent_gazoil(dt,srv,art)
{
	if (validate_ent(dt,srv) > 0 )
	{
		document.frm.vent.disabled=true;
		document.getElementById("msgart").innerHTML = "";
		if(document.frm.artcod.value <= 0)
		{
			document.getElementById("msgart").innerHTML = "<font color='#FF0000'>Veuillez Choisir votre article</font>";
			document.frm.artcod.focus();
			return 0;
		}	
		document.frm.vent.disabled=false;
		document.frm.vent.focus();
		return 1;	 
	}
	return 0;
}

//Validation de l'entête cas du gazoil
function valid_entete_gazoil(dt,srv,art,type)
{
	if (validate_ent_gazoil(dt,srv,art) > 0)
	{
		ajax_aff_detail(type);
		//zones entete
		document.frm.bcndate.disabled = true;
		document.frm.suticod.disabled = true;
		document.frm.artcod.disabled = true;
		document.getElementById("msgdate").innerHTML = "";
		document.getElementById("msgsrv").innerHTML = "";
		document.getElementById("msgart").innerHTML = "";
		//zones détails
		if (type != 'srv') document.frm.nbus.disabled = false;
		document.frm.bcnqdem.disabled = false;
		//zones boutons
		document.frm.vent.disabled=true;
		document.frm.nbus.focus();
	}
}


//désactivé les touche alphanétiques du clavier
function num_key()
{
	if (event.keyCode == 27)
	{
		document.frm.joucod.focus();;
		document.frm.ent.value = 1;
		return true;
	}
	document.frm.ent.value = 0;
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
}

//Enregistrement des qtantité livrées dans la table BCNDB
function livrer(type)
{
	resultat = confirm('Voulez-vous bien enregistrer les quantités à livrer de ce demande BCN ?');
	if(resultat == 1)
	{
		document.frm.action = './crtlbcn/save_bcn.php?'+type+'=3';
		document.frm.submit();
	}
	else
	alert('Enregistrement  annulé !');
}

//Validation des zones de saisie de détail
function validate(cdart,nbbus,qte,type)
{
	if(document.frm.ent.value == 1)
		return 1;
	document.frm.ajouter.disabled=true;
	if (type == "srv") return v_srv(cdart,qte);
	if (type == "bus") return v_prc(cdart,nbbus,qte);
	if (type == "gaz") return v_gaz(cdart,nbbus,qte,"l");
	if (type == "gazi") return v_gaz(cdart,nbbus,qte,"i");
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
	ajax_valide_art(cdart, -1,'bus');
	if (document.frm.errcode.value == 1 )
	{
		document.frm.artcod.focus();
		return 0;
	}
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
}


