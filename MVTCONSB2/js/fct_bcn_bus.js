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

//Compare date % date système
function passe_date(dt)
{
	var	year = dt.substring(6,10);
	var today = new Date();
	if (year != today.getFullYear())
		return true;
	return false;
}

//Validation des zones de saisie de l'entête
function validate_ent(bm,dt,srv)
{
	document.frm.vent.disabled=true;
	document.getElementById("msgbm").innerHTML = "";
	document.getElementById("msgdate").innerHTML = "";
	document.getElementById("msgsrv").innerHTML = "";
	ajax_valide_bm(bm);
	if(document.frm.errcode.value > 0)
	{
		document.frm.bm.focus();
		return 0;
	}
	if(!(document.frm.bcndate.value) || (document.frm.bcndate.value.length == 0))
	{
		document.getElementById("msgdate").innerHTML = "<font color='#FF0000'>Date de B.C.N est obligatoire</font>";
		document.frm.bcndate.focus();
		return 0;
	}
	if(!(is_date(dt)))
	{
		document.getElementById("msgdate").innerHTML = "<font color='#FF0000'>Date de B.C.N doit &ecirc;tre sous forme jj/mm/aaaa</font>";
		document.frm.bcndate.focus();
		return 0;
	}
	if (futur_date(dt))
	{
		document.getElementById("msgdate").innerHTML = "<font color='#FF0000'>Date de B.C.N est superieur a la date systeme</font>";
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
function valid_entete(bm,dt,srv,type)
{
	if (validate_ent(bm,dt,srv) > 0)
	{
		ajax_aff_detail(type);
		//zones entete
		document.frm.bm.disabled = true;
		document.frm.bcndate.disabled = true;
		$('.date-pick').dpSetDisabled(true);
		document.frm.suticod.disabled = true;
		document.getElementById("msgbm").innerHTML = "";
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
	document.frm.bm.disabled = false;
	document.frm.bcndate.disabled = false;
	document.frm.suticod.disabled = false;
		
	//zones détails
	document.frm.artcod.disabled = true;
	if (type != 'srv')	document.frm.nbus.disabled = true;
	document.frm.bcnqdem.disabled = true;
	//zones boutons
	document.frm.vent.disabled=false;
	document.frm.retent.disabled=true;
	
	//focus zone date
	document.frm.bcndate.focus();
	$('.date-pick').dpSetDisabled(false);
	ajax_aff_detail("0");
}
 
//Validation des zones de saisie de l'entête cas du gazoil
function validate_ent_gazoil(bm,dt,srv,art)
{
	if (validate_ent(bm,dt,srv) > 0 )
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
function valid_entete_gazoil(bm,dt,srv,art,type)
{
	if (validate_ent_gazoil(bm,dt,srv,art) > 0)
	{
		ajax_aff_detail(type);
		//zones entete
		document.frm.bm.disabled = true;
		document.frm.bcndate.disabled = true;
		document.frm.suticod.disabled = true;
		document.frm.artcod.disabled = true;
		document.frm.rajout.disabled = true;
		document.getElementById("msgbm").innerHTML = "";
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

//Validation des zones de saisie de l'entête cas du essence
function validate_ent_ess(dt)
{
	if (futur_date(dt))
	{
		document.getElementById("msgdate").innerHTML = "<font color='#FF0000'>Date de B.C.N est superieur a la date systeme</font>";
		document.frm.bcndate.focus();
		return 0;
	}
	
	if (passe_date(dt))
	{
		document.getElementById("msgdate").innerHTML = "<font color='#FF0000'>Date de B.C.N est inferieur a l'annee d'exercie</font>";
		document.frm.bcndate.focus();
		return 0;
	}
	document.frm.vent.disabled=true;
	document.getElementById("msgdate").innerHTML = "";
	document.frm.vent.disabled=false;
	document.frm.vent.focus();
	return 1;	 
}

//Validation de l'entête cas de l'éssence
function valid_entete_ess(dt)
{
	if (validate_ent_ess(dt) > 0)
	{
		ajax_aff_detail("ess");
		//zones entete
		
		document.frm.bcndate.disabled = true;
		document.getElementById("msgdate").innerHTML = "";
		document.frm.vent.disabled=true;
		//zones détails
		document.frm.nbm.focus();
	}
}


//Validation des zones de saisie de  la consommation gazoil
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
		document.frm.suticod.focus();
		return 0;
	}
	document.getElementById("msgpmp").innerHTML = "";
	ajax_index_pompe(document.frm.magcod.value,pmp);
	document.frm.vent.disabled=false;
	document.frm.vent.focus();
	return 1;	 
}

//Validation des zones de saisie de  la consommation gazoil
function valid_ent_consom_gaz()
{
	ajax_aff_detail("consgaz");
	document.frm.nbus.focus();
	return 1;	 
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
		document.frm.bm.disabled = false;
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
	if (type == "cpt") return v_cpt(cdart,nbbus,qte);
	if (type == "gazv") return v_gaz(cdart,nbbus,qte,"v");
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
		//document.frm.artcod.focus();
		return 0;
	}
	document.frm.valider.disabled = true;
	ajax_valide_nbus(nbbus.toUpperCase(),cdart);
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

//Validation des zones de saisie de détail cas de compte
function v_cpt(cdart,ncpt,qte)
{
	ajax_valide_art(cdart, ncpt,'cpt');
	if (document.frm.errcode.value == 1 )
	{
		document.frm.artcod.focus();
		return 0;
	}
	document.frm.valider.disabled = true;
	ajax_valide_ncpt(ncpt.toUpperCase(),cdart);
	if (document.frm.errcode.value > 0 )
	{
		document.frm.nbus.focus();
		return 0;
	}
	ajax_valide_qte(qte,cdart,'cpt');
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
	if(nature == "v")
		ajax_valide_imm(nbbus);
	else
		ajax_valide_nbus_gaz(nbbus,nature);
	if (document.frm.errcode.value == 2 )
	{
		//document.frm.nbus.focus();
		return 0;
	}
	document.frm.valider.disabled = true;
	ajax_valide_qte(qte,cdart,'bus');
	if (document.frm.errcode.value == 3 )
	{
		//document.frm.bcnqdem.focus();
		return 0;
	}
	document.frm.ajouter.disabled=false;
	document.frm.ajouter.focus();
	return 1;	
}

function v_ess(nbm,imm,qte)
{
	ajax_valide_bm(nbm);
	if (document.frm.errcode.value > 0 )
		return 0;
	ajax_valide_imm(imm);
	if (document.frm.errcode.value > 0 )
		return 0;
	ajax_valide_qte(qte,24820094,'bus');
	if (document.frm.errcode.value > 0 )
		return 0;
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

// fonction pour la modifcation d'une ligne dans le détail BCN 
function upd_art_gaz(seq,nbbus,qte)
{
	document.frm.mbcnseq.value = seq;
	document.frm.nbus.value = nbbus;
	document.frm.bcnqdem.value = qte;
	document.frm.nbus.focus();
}


// fonction pour la modifcation d'une ligne dans le détail BCN gazoil
function upd_gazoil(seq,nbbus,qte)
{
	document.frm.mbcnseq.value = seq;
	document.frm.nbus.value = nbbus;
	document.frm.bcnqdem.value = qte;
	document.frm.bcnqdem.focus();
}

//ajout article 
function add_bm(seq, nbm,imm,qte)
{
	var seq1 = seq;
	var nextseq = document.frm.bcnseq.value;
	if (document.frm.mbcnseq.value != "*")	
		seq1 = document.frm.mbcnseq.value;	
	if (v_ess(nbm,imm,qte) > 0)
		ajax_add_bm(seq1,nbm,imm,qte);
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

// Validation de la quantité retourné dans le détail BCN déjà livré
function valide_qte_ret(artcod,qteliv,qteret,seq)
{
	//alert("eeeee");
	var elt = "msgqte_"+seq;
	var inp = "qteret_"+seq;
	if (qteliv < qteret)
	{
		document.getElementById(elt).innerHTML = '<font color="#FF0000">La qte retournee doit etre inferieure ou egale a la qte livree</font>';
		document.frm.valider.disabled = true;
		document.getElementById(inp).focus();
	}
	else
	{
		document.getElementById(elt).innerHTML = '';
		document.frm.valider.disabled = false;
	}

}



