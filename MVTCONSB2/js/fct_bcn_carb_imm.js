//Validation des zones de saisie de l'entête cas du carburant par immatriculation
function validate_ent()
{

	if (!is_date(document.frm.bcndate.value))
	{
		document.getElementById("msgdate").innerHTML = "<font color='#FF0000'>Date de B.C.N est obligatoire</font>";
		document.frm.bcndate.focus();
		return 0;
	}
	if (futur_date(document.frm.bcndate.value))
	{
		document.getElementById("msgdate").innerHTML = "<font color='#FF0000'>Date de B.C.N est superieur a la date systeme</font>";
		document.frm.bcndate.focus();
		return 0;
	}
	document.frm.artcod.focus();
	if (document.frm.artcod.value == 0)
	{
		document.getElementById("msgart").innerHTML = "<font color='#FF0000'>l'article est obligatoire</font>";
		document.frm.artcod.focus();
		return 0;
	}
	document.frm.vent.disabled=true;
	document.getElementById("msgdate").innerHTML = "";
	document.getElementById("msgart").innerHTML = "";
	document.frm.vent.disabled=false;
	document.frm.vent.focus();
	return 1;	 
}

//Validation de l'entête cas du carburant par immatriculation
function valid_entete()
{
	if (validate_ent() > 0)
	{
		ajax_aff_detail();
		document.frm.bcndate.disabled = true;
		document.frm.artcod.disabled = true;
		document.getElementById("msgdate").innerHTML = "";
		document.getElementById("msgart").innerHTML = "";
		document.frm.vent.disabled = true;
		document.frm.nbm.focus();
	}
}

//Validation _détail essence
function v_ess(nbm,imm,qte,art)
{
	ajax_valide_bm(nbm);
	if (document.frm.errcode.value > 0 )
	{
		document.frm.nbm.focus();
		return 0;
	}
	ajax_valide_imm(imm);
	if (document.frm.errcode.value > 0 )
	{
		document.frm.imm.focus();
		return 0;
	}
	ajax_valide_qte(qte,nbm,art);
	if (document.frm.errcode.value > 0 )
	{
		document.frm.bcnqdem.focus();
		return 0;
	}
	document.frm.ajouter.disabled = false;
	document.frm.ajouter.focus(); 
	return 1;
}

//ajout article 
function add_bm(seq,nbm,imm,qte,art)
{
	var seq1 = seq;
	var nextseq = document.frm.bcnseq.value;
	var dt  = document.frm.bcndate.value;
	var mag = document.frm.magcod.value;
	var srv = document.frm.suticod.value;
	var aff = document.frm.aff.value;
	document.frm.valider.disabled=true;
	if (document.frm.mbcnseq.value != "*")	
		seq1 = document.frm.mbcnseq.value;	
	if (v_ess(nbm,imm,qte,art) > 0)
		ajax_add_bm(dt,mag,srv,aff,seq1,nbm,imm,qte,art);
	document.frm.nbm.value = "";
	document.frm.imm.value = "";
	document.frm.bcnqdem.value = "";
	document.getElementById("msgbm").innerHTML = "";
	document.getElementById("msgimm").innerHTML = "";
	document.getElementById("msgqte").innerHTML = "";
	if(seq > 0)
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

//Enregistrement dans la base de données (Création ou Modification)
function save()
{
	resultat = confirm('Voulez-vous bien enregistrer la liste des comsommations essence?');
	if(resultat == 1)
	{
		document.frm.action = './crtlbcn/save_bcn_carb_imm.php';
		document.frm.submit();
	}
	else
		alert('Enregistrement  annulée !');
}

//Annulation de l'opération de saisie
function cancel()
{
	document.frm.mbcnseq.value = "*";
	document.frm.nbm.value = "";
	document.frm.imm.value = "";
	document.frm.bcnqdem.value = "";
	document.frm.nbm.focus();
	document.frm.valider.disabled = true;
}


// fonction pour la modifcation d'une ligne dans le détail BCN 
function upd_bm(seq,bm,imm,qte)
{
	document.frm.mbcnseq.value = seq;
	document.frm.nbm.value = bm;
	document.frm.imm.value = imm;
	document.frm.bcnqdem.value = qte;
	document.frm.nbm.focus();
}