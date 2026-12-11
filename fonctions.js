//	Cette fonction formate les montant exp :15 150.300
function Montant(m)
	{ 
	if(m.indexOf(".")>0)
		{
		nbr_apres = 0;
		apres = m.substring(m.indexOf(".")+1,m.length);
		avant = m.substring(0,m.indexOf("."));
		nbr_apres = apres.length;
		
		m1 = "";
		while(avant.length>0)
			{ 
			if(avant.length>=3)
				{
				trio = avant.substring(avant.length-3,avant.length);
				m1 = trio + " " + m1;
				avant = avant.substring(0,avant.length-3);
				}
			else
				{
				m1 = avant+" "+m1;
				avant = "";
				}				
			}
		if(nbr_apres==1)	
			{return m1+"."+apres+"00"; }
		else if(nbr_apres==2)
			{return m1+"."+apres+"0";}
		else
			{return m1+"."+apres;}			
		}
	else
		{
		m1 = "";
		while(m.length>0)
			{ 
			if(m.length>=3)
				{
				trio = m.substring(m.length-3,m.length);
				m1 = trio + " " + m1;
				m = m.substring(0,m.length-3);
				}
			else
				{
				m1 = m+" "+m1;
				m = "";
				}				
			}
		return m1+".000";	
		}	
	}
//	Cette fonction enleve les espaces du montant entré en parametre	
function Montant2(m)
	{
	while(m.indexOf(" ")>0)
		{
		m = m.substring(0,m.indexOf(" "))+m.substring(m.indexOf(" ")+1,m.length);
		}	
	return m;	
	}
function Afficher_combo()
	{
	document.resdetailsform.action = "index_facturation.php";
	document.resdetailsform.submit();
	}
function Affiche_cal1(data)
	{
	document.resdetailsform.champ.value=data;
	displayCalendar(data);
	}	
function Receptionner(code,type)
	{
	if(type=="FACTURE")
		{
		window.location = "index_facturation.php?code="+code;	
		}
	else
		{
		window.open('avoir.php?code='+code,'Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=0,width=550,height=600,left=180,top=50').focus();	
		}
	}
function Valider()
	{
	if(document.resdetailsform.mlefiscale.value=="" && document.resdetailsform.adresse.value=="")
		{
		alert("Veuillez choisir un fournisseur a partir de la liste!");
		document.resdetailsform.relation.focus();
		}	
	else if(document.resdetailsform.relation.value=="")
		{
		alert("Le champ RELATION est obligatoire!");
		document.resdetailsform.relation.focus();
		}	
	else if(document.resdetailsform.n_facture.value=="")
		{
		alert("Le champ N° FACTURE est obligatoire!");
		document.resdetailsform.n_facture.focus();
		}	
	else if(document.resdetailsform.reference_bo.value=="")
		{
		alert("Le champ REFERENCE B.O est obligatoire!");
		document.resdetailsform.reference_bo.focus();
		}	
	else if(document.resdetailsform.type.value=="")
		{
		alert("Le champ TYPE est obligatoire!");
		document.resdetailsform.type.focus();
		}		
	else if(document.resdetailsform.numero_bc.value=="")
		{		
		alert("Le champ NUMERO C/BC est obligatoire!");
		document.resdetailsform.numero_bc.focus();
		}		
	else if(document.resdetailsform.journal.value=="")
		{
		alert("Le champ JOURNAL est obligatoire!");
		document.resdetailsform.journal.focus();
		}	
	else if(document.resdetailsform.libelle.value=="")
		{
		alert("Le champ LIBELLE est obligatoire!");
		document.resdetailsform.libelle.focus();
		}
	else if(document.resdetailsform.unite_concernee.value=="")
		{
		alert("Le champ UNITE CONCERNEE est obligatoire!");
		document.resdetailsform.unite_concernee.focus();
		}	
	else if((document.resdetailsform.type.value=="A") && (document.resdetailsform.echeance2.value==""))
		{
		alert("Le champ NBR JOURS ECHEANCE est obligatoire!");
		document.resdetailsform.echeance2.focus();		
		}
	else if(document.resdetailsform.reception.value=="")
		{
		alert("Le champ DATE RECEPTION B.O.C est obligatoire!");
		document.resdetailsform.reception.focus();
		}
	else if(document.resdetailsform.departureDate.value=="")
		{
		alert("Le champ DATE EMISSION FACTURE est obligatoire!");
		document.resdetailsform.departureDate.focus();
		}	
	else if(document.resdetailsform.montant_ht.value=="")
		{
		alert("Le champ MONTANT HORS TAXE est obligatoire!");
		document.resdetailsform.montant_ht.focus();
		}
	else if(document.resdetailsform.nature_tva[0].checked && document.resdetailsform.taux_tva.value=="")
		{
		alert("Le champ TAUX TVA est obligatoire!");
		document.resdetailsform.taux_tva.focus();
		}	
	else if(document.resdetailsform.nature_tva[1].checked && document.resdetailsform.montant_tva2.value=="")
		{
		alert("Le champ TAUX TVA est obligatoire!");
		document.resdetailsform.montant_tva2.focus();
		}		
	else if(document.resdetailsform.montant_ttc.value=="")
		{
		alert("Le champ MONTANT TTC est obligatoire!");
		document.resdetailsform.montant_ttc.focus();
		}
	else
		{
		ttc = parseFloat(document.resdetailsform.montant_ttc.value);
		ttc_calcule = parseFloat(Montant2(document.resdetailsform.montant_ttc_calcule.value));
		
		ecart = Math.round((ttc_calcule-ttc)*1000)/1000;
		if(ttc_calcule==ttc || (ecart<=0.002 && ecart>0))
			{	
			rep = true;
			if(ecart<=0.002 && ecart>0)
				{
				rep = confirm("Le montant TTC saisi est inférieur au montant TTC calculé par le système");
				}
			//	Enlever le formatage des montants pour la sauvegarde dans la BD
			document.resdetailsform.remise.value = Montant2(document.resdetailsform.remise.value);
			document.resdetailsform.tva2.value = Montant2(document.resdetailsform.tva2.value);
			document.resdetailsform.fodec.value = Montant2(document.resdetailsform.fodec.value);
			document.resdetailsform.tva.value = Montant2(document.resdetailsform.tva.value);
			document.resdetailsform.timbres.value = Montant2(document.resdetailsform.timbres.value);
			document.resdetailsform.net_a_payer.value = Montant2(document.resdetailsform.net_a_payer.value);
			
			//	Execution du formulaire 
			if(rep)
				{
				document.resdetailsform.action = "ajouter_facture1.php";
				document.resdetailsform.submit();						
				}
			}
		else	
			{
			alert("Veuillez verifier les montants indiqués !\nLes montants indiquées correspondent à un montant TTC de : "+Montant(ttc_calcule.toString()));
			document.resdetailsform.montant_ttc.focus();
			}		
		}		
	}	
function Valider_montant()
	{	
	if(document.resdetailsform.montant_ht.value=="")
		{
		alert("Le champ MONTANT HORS TAXE est obligatoire!");
		document.resdetailsform.montant_ht.focus();
		}
	else if(document.resdetailsform.taux_tva.value=="")
		{
		alert("Le champ TAUX TVA est obligatoire!");
		document.resdetailsform.taux_tva.focus();
		}					
	else if(document.resdetailsform.montant_ttc.value=="")
		{
		alert("Le champ MONTANT TTC est obligatoire!");
		document.resdetailsform.montant_ttc.focus();
		}
	else
		{
		ttc = parseFloat(document.resdetailsform.montant_ttc.value);
		ttc_calcule = parseFloat(Montant2(document.resdetailsform.montant_ttc_calcule.value));
		
		if(ttc_calcule!=ttc)
			{
			alert("Veuillez verifier les montants indiques !\nLes montants indiquées correspondent a un montant TTC de : "+Montant(ttc_calcule.toString()));
			document.resdetailsform.montant_ttc.focus();
			}
		else
			{
			//	Enlever le formatage des montants pour la sauvegarde dans la BD
			document.resdetailsform.remise.value = Montant2(document.resdetailsform.remise.value);
			document.resdetailsform.tva2.value = Montant2(document.resdetailsform.tva2.value);
			document.resdetailsform.fodec.value = Montant2(document.resdetailsform.fodec.value);
			document.resdetailsform.tva.value = Montant2(document.resdetailsform.tva.value);
			document.resdetailsform.timbres.value = Montant2(document.resdetailsform.timbres.value);
			document.resdetailsform.net_a_payer.value = Montant2(document.resdetailsform.net_a_payer.value);
			
			//	Execution du formulaire 
			document.resdetailsform.action = "saisie_montant_maj.php";
			document.resdetailsform.submit();			
			}	
		}		
	}		
function Importer_fournisseur()
	{
	window.open('selection_fournisseur.php?code='+document.resdetailsform.relation.value+'&designation='+document.resdetailsform.designation.value,'Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=0,width=550,height=450,left=180,top=50').focus();
	}
function Importer_fournisseur_ca()
	{
	window.open('selection_fournisseur_ca.php?code='+document.resdetailsform.relation.value,'Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=0,width=550,height=450,left=180,top=50').focus();
	}	
function Importer_fournisseur_bo()
	{ 
	window.open('selection_fournisseur_bo.php?code='+document.resdetailsform.fournisseur.value,'Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=0,width=550,height=450,left=180,top=50').focus();
	}
function Importer_fournisseur_bo2()
	{
	window.open('selection_fournisseur_bo2.php','Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=0,width=550,height=450,left=180,top=50').focus();
	}
function Importer_fournisseur_solder()
	{
	window.open('selection_fournisseur_solder.php?code='+document.resdetailsform.relation.value,'Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=0,width=550,height=450,left=180,top=50').focus();
	}	
function Importer_compte(data,compte,charge)
	{
	switch(data)
		{
		case 1 : rech = document.resdetailsform.compte1.value;break;
		case 2 : rech = document.resdetailsform.compte2.value;break;
		case 3 : rech = document.resdetailsform.compte8.value;break;
		case 4 : rech = document.resdetailsform.compte10.value;break;
		}
	window.open('selection_compte.php?code='+data+'&compte='+compte+'&charge='+charge+'&recherche='+rech,'Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=1,width=550,height=450,left=180,top=50').focus();		
	}
function Importer_compte_av(i,data,compte,charge)
	{
	rech = document.getElementById("compte1"+i).value;
	window.open('selection_compte_av2.php?i='+i+'&code='+data+'&compte='+compte+'&charge='+charge+'&recherche='+rech,'Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=1,width=550,height=450,left=180,top=50').focus();		
	}	
function Importer_journal()
	{
	window.open('selection_journal.php','Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=0,width=550,height=450,left=180,top=50').focus();
	}
function Importer_journal_nd(i)
	{
	window.open('selection_journal_nd2.php?i='+i,'Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=0,width=550,height=450,left=180,top=50').focus();
	}
function Importer_journal_nd2(i)
	{
	window.open('selection_journal_nd3.php?i='+i,'Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=0,width=550,height=450,left=180,top=50').focus();
	}
function Importer_journal_av(i)
	{
	window.open('selection_journal_av.php?i='+i,'Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=0,width=550,height=450,left=180,top=50').focus();
	}	
function Importer_journal_tresorerie()
	{
	window.open('selection_journal_tresorerie.php','Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=0,width=550,height=450,left=180,top=50').focus();
	}
function Importer_mode_paiement()
	{
	window.open('selection_mode_paiement.php','Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=0,width=350,height=450,left=180,top=50').focus();
	}		
function Importer_libelle()
	{
	window.open('selection_libelle.php','Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=0,width=350,height=450,left=180,top=50').focus();
	}
function Rechercher_fournisseur(acteur)
	{
	window.open('rechercher_fournisseur.php?acteur='+acteur,'Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=0,width=450,height=250,left=180,top=50').focus();
	}	
function Rechercher_facture()
	{
	if(document.selectionner.rech_facture.value=="" && document.selectionner.rech_code_facture.value=="")
		{
		alert("Veuillez saisir le numero de la facture !");	
		}
	else
		{
		window.location = "liste_factures.php?rech_exercice="+document.selectionner.rech_exercice.value+"&rech_facture="+document.selectionner.rech_facture.value+"&rech_fournisseur="+document.selectionner.rech_fournisseur.value+"&rech_code_facture="+document.selectionner.rech_code_facture.value;	
		}
	}	
function Rechercher(ou,quoi,selection,critere)
	{
	if(ou=="EXE")
		{
		window.location = "liste_factures.php?rech_exe="+quoi+"&selection="+selection+"&critere="+critere;	
		}
	else
		{
		window.location = "liste_factures.php?rech_etat="+quoi;	
		}
	}
function Evenement(data,critere)
	{
	window.location = "liste_factures.php?evenement="+data+"&critere="+critere;	
	}
	
function Afficher(data)
	{
	/* Verification des valeurs pour les champs vides */
	if(document.resdetailsform.timbres.value=="")
		{timbres = 0;}
	else
		{timbres = parseFloat(Montant2(document.resdetailsform.timbres.value));}	
	if(document.resdetailsform.montant_ht2.value=="")
		{montant_ht2 = 0;}
	else
		{montant_ht2 = parseFloat(Montant2(document.resdetailsform.montant_ht2.value));}	
	if(document.resdetailsform.taux_tva2.value=="")
		{taux_tva2 = 0;}
	else
		{taux_tva2 = parseFloat(Montant2(document.resdetailsform.taux_tva2.value));}		
	if(document.resdetailsform.retenu_avance.value=="")
		{retenu_avance = 0;}
	else
		{retenu_avance = parseFloat(Montant2(document.resdetailsform.retenu_avance.value));}		
	if(document.resdetailsform.retenu_garantie.value=="")
		{retenu_garantie = 0;}
	else
		{retenu_garantie = parseFloat(Montant2(document.resdetailsform.retenu_garantie.value));}	
	
	/* Montant ht = la base de tous les calcus futurs */
	if(document.resdetailsform.montant_ht.value!="")
		{ht = parseFloat(Montant2(document.resdetailsform.montant_ht.value));}
	else
		{ht = 0;}
		
	/* Calcul du montant de la remise */
	if(document.resdetailsform.taux_remise.value!="")
		{			
		taux_remise = parseFloat(document.resdetailsform.taux_remise.value);
		remise = (ht*taux_remise)/100;
		/* arrondissement */
		remise = Math.round(remise*1000)/1000;
		document.resdetailsform.remise.value = Montant(remise.toString());
		}
	else if(document.resdetailsform.remise2.value!="")
		{
		remise = parseFloat(document.resdetailsform.remise2.value);	
		}
	else	
		{
		remise = 0;
		document.resdetailsform.remise.value = "0.000";
		}	
	/* Calcul du montant du FODEC */	
	if(document.resdetailsform.taux_fodec.value!="")
		{
		taux_fodec = parseFloat(document.resdetailsform.taux_fodec.value);
		fodec = ((ht-remise)*taux_fodec)/100;
		/* arrondissement */
		fodec = Math.round(fodec*1000)/1000;
		document.resdetailsform.fodec.value = Montant(fodec.toString());
		}
	else
		{
		fodec = 0;
		document.resdetailsform.fodec.value = "0.000";
		}	
	/* Calcul du montant de la TVA */	
	if(document.resdetailsform.taux_tva.value!="")
		{ 
		taux_tva = parseFloat(document.resdetailsform.taux_tva.value);
		tva = taux_tva*(ht-remise+fodec)/100;
		/* arrondissement */
		tva = Math.round(tva*1000)/1000;
		document.resdetailsform.tva.value = Montant(tva.toString()); 
		}
	else if(document.resdetailsform.montant_tva2.value!="")
		{
		tva = parseFloat(document.resdetailsform.montant_tva2.value);	
		}	
	else
		{
		tva = 0;
		document.resdetailsform.tva.value = "0.000";
		}	
		
	/*******************************/	
	/*********** montant ht ********/				
	/*******************************/
	if(data==1) 
		{
		/* Calcul du TTC */							
		le_ttc = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100);
		/* arrondissement */						
		le_ttc = Math.round(le_ttc*1000)/1000;		
		document.resdetailsform.montant_ttc_calcule.value = Montant(le_ttc.toString());	
		
		/* Calcul du net a payer */							
		net_a_payer = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100)-retenu_avance-retenu_garantie;
		/* arrondissement */						
		net_a_payer = Math.round(net_a_payer*1000)/1000;		
		document.resdetailsform.net_a_payer.value = Montant(net_a_payer.toString()); 					
		}
	
	/*******************************/
	/********** Remise *************/
	/*******************************/
	else if(data==2)
		{
		if(document.resdetailsform.montant_ht.value=="")	
			{
			alert("Veuillez saisir le montant hors taxes!");
			document.resdetailsform.montant_ht.focus();
			}
		else
			{
			if(document.resdetailsform.taux_remise.value!="")
				{
				/* 1-   Calcul du montant de la remise */
				taux_remise = parseFloat(document.resdetailsform.taux_remise.value);
				remise = (ht*taux_remise)/100;
				/* arrondissement */
				remise = Math.round(remise*1000)/1000;
				document.resdetailsform.remise.value = Montant(remise.toString());
				
				/* Calcul du TTC */							
				le_ttc = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100);
				/* arrondissement */						
				le_ttc = Math.round(le_ttc*1000)/1000;		
				document.resdetailsform.montant_ttc_calcule.value = Montant(le_ttc.toString());	
		
				/* 3-   Calcul du net a payer */				
				net_a_payer = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100)-retenu_avance-retenu_garantie;
				/* arrondissement */
				net_a_payer = Math.round(net_a_payer*1000)/1000;		
				document.resdetailsform.net_a_payer.value = Montant(net_a_payer.toString()); 
				}	
			else if(document.resdetailsform.remise2.value!="")
				{ 
				remise = parseFloat(document.resdetailsform.remise2.value);	
				
				/* Calcul du TTC */							
				le_ttc = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100);
				/* arrondissement */						
				le_ttc = Math.round(le_ttc*1000)/1000;		
				document.resdetailsform.montant_ttc_calcule.value = Montant(le_ttc.toString());	
				
				/* 2-   Calcul du net a payer */				
				net_a_payer = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100)-retenu_avance-retenu_garantie;
				/* arrondissement */
				net_a_payer = Math.round(net_a_payer*1000)/1000;		
				document.resdetailsform.net_a_payer.value = Montant(net_a_payer.toString()); 
				}	
			else
				{
				/* 1-   Calcul du montant de la remise */	
				document.resdetailsform.remise.value = "0.000";
				
				/* Calcul du TTC */							
				le_ttc = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100);
				/* arrondissement */						
				le_ttc = Math.round(le_ttc*1000)/1000;		
				document.resdetailsform.montant_ttc_calcule.value = Montant(le_ttc.toString());	
				
				/* 2-   Calcul du net a payer */				
				net_a_payer = ht-fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100)-retenu_avance-retenu_garantie;
				/* arrondissement */
				net_a_payer = Math.round(net_a_payer*1000)/1000;		
				document.resdetailsform.net_a_payer.value = Montant(net_a_payer.toString()); 
				}
			}
		}
	/*******************************/
	/********** FODEC *************/
	/*******************************/
	else if(data==3)
		{
		if(document.resdetailsform.montant_ht.value=="")	
			{
			alert("Veuillez saisir le montant hors taxes!");
			document.resdetailsform.montant_ht.focus();
			}
		else
			{
			if(document.resdetailsform.taux_fodec.value!="")
				{
				/* 1-   Calcul du montant du fodec */
				taux_fodec = parseFloat(document.resdetailsform.taux_fodec.value);
				fodec = ((ht-remise)*taux_fodec)/100;
				/* arrondissement */
				fodec = Math.round(fodec*1000)/1000;
				document.resdetailsform.fodec.value = Montant(fodec.toString());
				
				/* Calcul du TTC */							
				le_ttc = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100);
				/* arrondissement */						
				le_ttc = Math.round(le_ttc*1000)/1000;		
				document.resdetailsform.montant_ttc_calcule.value = Montant(le_ttc.toString());	
				
				/* 3-   Calcul du net a payer */				
				net_a_payer = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100)-retenu_avance-retenu_garantie;
				/* arrondissement */
				net_a_payer = Math.round(net_a_payer*1000)/1000;		
				document.resdetailsform.net_a_payer.value = Montant(net_a_payer.toString()); 
				}	
			else
				{
				/* 1-   Calcul du montant du fodec */	
				document.resdetailsform.fodec.value = "0.000";
				
				/* Calcul du TTC */							
				le_ttc = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100);
				/* arrondissement */						
				le_ttc = Math.round(le_ttc*1000)/1000;		
				document.resdetailsform.montant_ttc_calcule.value = Montant(le_ttc.toString());	
				
				/* 2-   Calcul du net a payer */				
				net_a_payer = ht-remise+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100)-retenu_avance-retenu_garantie;
				/* arrondissement */
				net_a_payer = Math.round(net_a_payer*1000)/1000;		
				document.resdetailsform.net_a_payer.value = Montant(net_a_payer.toString()); 
				}
			}
		}	
	/*******************************/
	/********** TVA *************/
	/*******************************/
	else if(data==4)
		{
		if(document.resdetailsform.montant_ht.value=="")	
			{
			alert("Veuillez saisir le montant hors taxes!");
			document.resdetailsform.montant_ht.focus();
			}
		else
			{
			if(document.resdetailsform.taux_tva.value!="")
				{
				/* 1-   Calcul du montant de la tva */
				taux_tva = parseFloat(document.resdetailsform.taux_tva.value);
				tva = taux_tva*(ht-remise+fodec)/100;
				/* arrondissement */
				tva = Math.round(tva*1000)/1000;
				document.resdetailsform.tva.value = Montant(tva.toString()); 
				
				/* Calcul du TTC */							
				le_ttc = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100);
				/* arrondissement */						
				le_ttc = Math.round(le_ttc*1000)/1000;		
				document.resdetailsform.montant_ttc_calcule.value = Montant(le_ttc.toString());	
				
				/* 3-   Calcul du net a payer */				
				net_a_payer = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100)-retenu_avance-retenu_garantie;
				/* arrondissement */
				net_a_payer = Math.round(net_a_payer*1000)/1000;		
				document.resdetailsform.net_a_payer.value = Montant(net_a_payer.toString()); 
				}	
			else
				{
				/* 1-   Calcul du montant de la tva */	
				document.resdetailsform.tva.value = "0.000";
				
				/* Calcul du TTC */							
				le_ttc = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100);
				/* arrondissement */						
				le_ttc = Math.round(le_ttc*1000)/1000;		
				document.resdetailsform.montant_ttc_calcule.value = Montant(le_ttc.toString());	
				
				/* Calcul du net a payer */							
				net_a_payer = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100)-retenu_avance-retenu_garantie;
				/* arrondissement */						
				net_a_payer = Math.round(net_a_payer*1000)/1000;		
				document.resdetailsform.net_a_payer.value = Montant(net_a_payer.toString()); 	
				}
			}
		}		
	/*******************************/
	/********** Timbres *************/
	/*******************************/
	else if(data==5)
		{
		if(document.resdetailsform.montant_ht.value=="")	
			{
			alert("Veuillez saisir le montant hors taxes!");
			document.resdetailsform.montant_ht.focus();
			}
		else
			{
			if(document.resdetailsform.timbres.value!="")
				{
					
				/* Calcul du TTC */							
				le_ttc = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100);
				/* arrondissement */						
				le_ttc = Math.round(le_ttc*1000)/1000;		
				document.resdetailsform.montant_ttc_calcule.value = Montant(le_ttc.toString());	
					
				/* 2-   Calcul du net a payer */				
				net_a_payer = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100)-retenu_avance-retenu_garantie;
				/* arrondissement */
				net_a_payer = Math.round(net_a_payer*1000)/1000;		
				document.resdetailsform.net_a_payer.value = Montant(net_a_payer.toString()); 	
				}
			else
				{
				/* Calcul du TTC */							
				le_ttc = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100);
				/* arrondissement */						
				le_ttc = Math.round(le_ttc*1000)/1000;		
				document.resdetailsform.montant_ttc_calcule.value = Montant(le_ttc.toString());	
					
				/* 2-   Calcul du net a payer */				
				net_a_payer = ht-remise+fodec+tva+montant_ht2+((montant_ht2*taux_tva2)/100)-retenu_avance-retenu_garantie;
				/* arrondissement */
				net_a_payer = Math.round(net_a_payer*1000)/1000;		
				document.resdetailsform.net_a_payer.value = Montant(net_a_payer.toString()); 	
				}
			}
		}
	/*******************************/
	/********** Montant ht2 *************/
	/*******************************/
	else if(data==6)
		{
		if(document.resdetailsform.montant_ht.value=="")	
			{
			alert("Veuillez saisir le montant hors taxes!");
			document.resdetailsform.montant_ht.focus();
			}
		else
			{
			if(document.resdetailsform.montant_ht2.value!="")
				{				
				if(document.resdetailsform.taux_tva2.value!="")	
					{						
					/* 1-   Calcul du montant de la tva2 */
					taux_tva2 = parseFloat(document.resdetailsform.taux_tva2.value);
					tva2 = (taux_tva2*montant_ht2)/100;
					/* arrondissement */
					tva2 = Math.round(tva2*1000)/1000;
					document.resdetailsform.tva2.value = Montant(tva2.toString());	
					}
				
				/* Calcul du TTC */							
				le_ttc = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100);
				/* arrondissement */						
				le_ttc = Math.round(le_ttc*1000)/1000;		
				document.resdetailsform.montant_ttc_calcule.value = Montant(le_ttc.toString());	
					
				/* 2-   Calcul du net a payer */				
				net_a_payer = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100)-retenu_avance-retenu_garantie;
				/* arrondissement */
				net_a_payer = Math.round(net_a_payer*1000)/1000;		
				document.resdetailsform.net_a_payer.value = Montant(net_a_payer.toString()); 	
				}
			else
				{
				/* 1-   Calcul du montant de la tva2 */				
				document.resdetailsform.tva2.value = "0.000";	
				
				/* Calcul du TTC */							
				le_ttc = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100);
				/* arrondissement */						
				le_ttc = Math.round(le_ttc*1000)/1000;		
				document.resdetailsform.montant_ttc_calcule.value = Montant(le_ttc.toString());	
				
				/* 2-   Calcul du net a payer */				
				net_a_payer = ht-remise+fodec+tva+montant_ht2+((montant_ht2*taux_tva2)/100)-retenu_avance-retenu_garantie;
				/* arrondissement */
				net_a_payer = Math.round(net_a_payer*1000)/1000;		
				document.resdetailsform.net_a_payer.value = Montant(net_a_payer.toString()); 	
				}
			}
		}
	/*******************************/
	/************ TVA2 *************/
	/*******************************/
	else if(data==7)
		{
		if(document.resdetailsform.montant_ht.value=="")	
			{
			alert("Veuillez saisir le montant hors taxes!");
			document.resdetailsform.montant_ht.focus();
			}
		else
			{
			if(document.resdetailsform.montant_ht2.value!="")
				{
				if(document.resdetailsform.taux_tva2.value!="")	
					{
					/* 1-   Calcul du montant de la tva2 */
					taux_tva2 = parseFloat(document.resdetailsform.taux_tva2.value);
					tva2 = (taux_tva2*montant_ht2)/100;
					/* arrondissement */
					tva2 = Math.round(tva2*1000)/1000;
					document.resdetailsform.tva2.value = Montant(tva2.toString());	
					}
				else
					{
					document.resdetailsform.tva2.value = "0.000";		
					}
				/* Calcul du TTC */							
				le_ttc = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100);
				/* arrondissement */						
				le_ttc = Math.round(le_ttc*1000)/1000;		
				document.resdetailsform.montant_ttc_calcule.value = Montant(le_ttc.toString());	
					
				/* 2-   Calcul du net a payer */				
				net_a_payer = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100)-retenu_avance-retenu_garantie;
				/* arrondissement */
				net_a_payer = Math.round(net_a_payer*1000)/1000;		
				document.resdetailsform.net_a_payer.value = Montant(net_a_payer.toString()); 	
				}
			else
				{
				alert("Veuillez saisir le montant hors taxes 2 !");
				document.resdetailsform.montant_ht2.focus();
				}
			}
		}		
	/**********************************************************/
	/************ Retenue de garantie et d'avance *************/
	/**********************************************************/
	else if((data==8) || (data==9))
		{
		if(document.resdetailsform.montant_ht.value=="")	
			{
			alert("Veuillez saisir le montant hors taxes!");
			document.resdetailsform.montant_ht.focus();
			}
		else
			{			
			/* Calcul du TTC */							
			le_ttc = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100);
			/* arrondissement */						
			le_ttc = Math.round(le_ttc*1000)/1000;		
			document.resdetailsform.montant_ttc_calcule.value = Montant(le_ttc.toString());	
				
			/* 2-   Calcul du net a payer */				
			net_a_payer = ht-remise+fodec+tva+timbres+montant_ht2+((montant_ht2*taux_tva2)/100)-retenu_avance-retenu_garantie;
			/* arrondissement */
			net_a_payer = Math.round(net_a_payer*1000)/1000;		
			document.resdetailsform.net_a_payer.value = Montant(net_a_payer.toString()); 				
			}
		}		
	}	
function Griser()
	{
	if(document.resdetailsform.nature_remise[0].checked)
		{
		document.resdetailsform.taux_remise.disabled=false;
		document.resdetailsform.remise.disabled=false;		
		document.resdetailsform.remise2.disabled=true;
		document.resdetailsform.remise2.value=0;
		}
	else
		{
		document.resdetailsform.taux_remise.disabled=true;
		document.resdetailsform.remise.disabled=true;
		document.resdetailsform.remise2.disabled=false;
		document.resdetailsform.taux_remise.value="";
		document.resdetailsform.remise.value=0;
		}	
	Afficher(2);	
	}	
function Griser_tva()
	{
	if(document.resdetailsform.nature_tva[0].checked)
		{
		document.resdetailsform.taux_tva.disabled=false;
		document.resdetailsform.tva.disabled=false;		
		document.resdetailsform.montant_tva2.disabled=true;
		document.resdetailsform.montant_tva2.value=0;
		}
	else
		{
		document.resdetailsform.taux_tva.disabled=true;
		document.resdetailsform.tva.disabled=true;
		document.resdetailsform.montant_tva2.disabled=false;
		document.resdetailsform.taux_tva.value="";
		document.resdetailsform.tva.value=0;
		}	
	Afficher(4);	
	}		
/*****************************************/
/********** CODE APPERCU *****************/
/*****************************************/
function xt_clic(page,url,nvlle)
{
 hsh = new Date();
 hsd = document;
 xt_img = new Image();
 hsi = 'http://logc5.xiti.com/hit.xiti?s=63390';
 hsi += '&p='+page+'&clic=S&hl=' + hsh.getHours() + 'x' + hsh.getMinutes() + 'x' + hsh.getSeconds();
 if(parseFloat(navigator.appVersion)>=4)
 {Xiti_s=screen;hsi += '&r=' + Xiti_s.width + 'x' + Xiti_s.height + 'x' + Xiti_s.pixelDepth + 'x' + Xiti_s.colorDepth;}
  hsi += '&ref=' + parent.document.referrer.replace(/&/g, '$');
  xt_img.src = hsi;
  if (url != null)
  { if ((nvlle=='')||(nvlle==null)) { hsd.location = url;} else {xfen = window.open(url,'xfen',''); xfen.focus();}}
  else
  {return;}
}

function xt_med(type,section,page,x1,x2,x3,x4,x5)
{xt_img = new Image();
xtdate = new Date();
xts = screen;
xt_ajout = (type=='F') ? '' : (type=='M') ? '&a='+x1+'&m1='+x2+'&m2='+x3+'&m3='+x4+'&m4='+x5 : '&clic='+x1;
Xt_im = 'http://logc5.xiti.com/hit.xiti?s=63370&s2='+section;
Xt_im += '&p='+page+xt_ajout+'&hl=' + xtdate.getHours() + 'x' + xtdate.getMinutes() + 'x' + xtdate.getSeconds();
if(parseFloat(navigator.appVersion)>=4)
{Xt_im += '&r=' + xts.width + 'x' + xts.height + 'x' + xts.pixelDepth + 'x' + xts.colorDepth;}
xt_img.src = Xt_im;
if ((x2 != null)&&(x2!=undefined)&&(type=='C'))
{ if ((x3=='')||(x3==null)) { document.location = x2} else {xfen = window.open(x2,'xfen',''); xfen.focus();}}
else
{return;}}

function MM_swapImgRestore() 
	{ 
    var i,x,a=document.MM_sr; for(i=0;a&&i<a.length&&(x=a[i])&&x.oSrc;i++) x.src=x.oSrc;
	}

function MM_findObj(n, d) { 
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && d.getElementById) x=d.getElementById(n); return x;
}

function MM_swapImage() { 
  var i,j=0,x,a=MM_swapImage.arguments; document.MM_sr=new Array; for(i=0;i<(a.length-2);i+=3)
   if ((x=MM_findObj(a[i]))!=null){document.MM_sr[j++]=x; if(!x.oSrc) x.oSrc=x.src; x.src=a[i+2];}
}

function medianetvisible(name)
{
	Navigateur = navigator.appName; 
	if (Navigateur == 'Netscape')
	{ 
		if 	(parseInt(navigator.appVersion) >= 5 ){
			document.getElementById(eval("name")).style.visibility="visible";
			}
		else{
			document.layers[eval("name")].visibility="show";}
	} 
	if (Navigateur == 'Microsoft Internet Explorer') 
	{ 
		document.all[eval("name")].style.visibility="visible";
	} 
}
function medianetinvisible(name)
{
	Navigateur = navigator.appName; 
	if (Navigateur == 'Netscape')
	{ 
		if 	(parseInt(navigator.appVersion) >= 5 ){
			document.getElementById(eval("name")).style.visibility="hidden";
			}
		else{
			document.layers[eval("name")].visibility="hide";}
	} 
	if (Navigateur == 'Microsoft Internet Explorer') 
	{ 
		document.all[eval("name")].style.visibility="hidden";
	} 
}
function Valider_bo()
	{
	if(document.resdetailsform.code_facture.value=="")
		{
		alert("Le champ CODE FACTURE est obligatoire!");
		document.resdetailsform.code_facture.focus();
		}
	else if(document.resdetailsform.reference.value=="")
		{
		alert("Le champ REFERENCE est obligatoire!");
		document.resdetailsform.reference.focus();
		}	
	else if(document.resdetailsform.numero_facture.value=="")
		{
		alert("Le champ NUMERO FACTURE est obligatoire!");
		document.resdetailsform.numero_facture.focus();
		}	
	else if(document.resdetailsform.montant_ttc.value=="")
		{
		alert("Le champ MONTANT TTC est obligatoire!");
		document.resdetailsform.montant_ttc.focus();
		}	
	else if(document.resdetailsform.fournisseur.value=="")
		{
		alert("Le champ FOURNISSEUR est obligatoire!");
		document.resdetailsform.fournisseur.focus();
		}	
	else if((!document.resdetailsform.type[0].checked) && (!document.resdetailsform.type[1].checked))
		{
		alert("Le champ TYPE est obligatoire!");
		}	
	else 
		{		
		document.resdetailsform.submit();
		}	
	}
function Modifier(id)
	{
	window.open('modifier_facture_bo.php?code='+id,'Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=0,width=650,height=200,left=180,top=50').focus();	
	}
function MAJ_bo()
	{
	document.resdetailsform.submit();	
	}
function Selectionner(nbr)
	{
	if(document.factures_bo.gmara.value==2)
		{
		for(i=0;i<nbr-1;i++)	
			{
			document.getElementById("check"+i).checked=false;	
			}
		document.factures_bo.tout.src="./images/s_okay.png";
		document.factures_bo.gmara.value = 1
		}
	else
		{
		for(i=0;i<nbr-1;i++)	
			{
			document.getElementById("check"+i).checked=true;	
			}
		document.factures_bo.tout.src="./images/s_error.png";		
		document.factures_bo.gmara.value = 2;
		}	
	}
function AjouterPanier(ini,page,critere,selection,recherche,nbr,tri,reseau,rech_four,rech_fac,rech_exe,rech_etat,evenement,rech_exercice,rech_facture,rech_fournisseur,rech_ordonnancement,pec_comptable,piece_paiement,rech_avoir_fac,rech_avoir_exe,rech_avoir_exe,rech_code_facture)
	{ 
	v = "";	
	cpt = 0;
	
	for(i=0;i<nbr;i++)
		{
		if(document.getElementById("check"+i).checked==true)
			{
			if(cpt==0)
				{v = document.getElementById("check"+i).value;}
			else
				{v = v + ";" + document.getElementById("check"+i).value;}
			
			cpt++;
			}
		}	
	v = v + ";";		
	window.location = "liste_factures.php?num_p="+page+'&factures='+v+"&critere="+critere+"&selection="+selection+"&rech="+recherche+"&initials="+ini+"&tri="+tri+"&reseau="+reseau+"&rech_four="+rech_four+"&rech_fac="+rech_fac+"&rech_exe="+rech_exe+"&rech_etat="+rech_etat+"&evenement="+evenement+"&rech_exercice="+rech_exercice+"&rech_facture="+rech_facture+"&rech_fournisseur="+rech_fournisseur+"&rech_ordonnancement="+rech_ordonnancement+"&pec_comptable="+pec_comptable+"&piece_paiement="+piece_paiement+"&rech_avoir_fac="+rech_avoir_fac+"&rech_avoir_exe="+rech_avoir_exe+"&rech_avoir_exe="+rech_avoir_exe+"&rech_code_facture="+rech_code_facture;
	}	
function AjouterPanier2(ini,critere,selection,recherche,nbr,tri,reseau,rech_four,rech_fac,rech_exe,rech_etat,evenement,rech_exercice,rech_facture,rech_fournisseur,rech_ordonnancement,pec_comptable,piece_paiement,rech_avoir_fac,rech_avoir_exe,rech_avoir_exe,rech_code_facture)
	{ 
	v = "";	
	cpt = 0;
	
	for(i=0;i<nbr;i++)
		{
		if(document.getElementById("check"+i).checked==true)
			{
			if(cpt==0)
				{v = document.getElementById("check"+i).value;}
			else
				{v = v + ";" + document.getElementById("check"+i).value;}
			
			cpt++;
			}
		}	
	v = v + ";";			
	window.location = "liste_factures.php?num_p="+(parseInt(document.getElementById("num_page").value)-1)+'&factures='+v+"&critere="+critere+"&selection="+selection+"&rech="+recherche+"&initials="+ini+"&tri="+tri+"&reseau="+reseau+"&rech_four="+rech_four+"&rech_fac="+rech_fac+"&rech_exe="+rech_exe+"&rech_etat="+rech_etat+"&evenement="+evenement+"&rech_exercice="+rech_exercice+"&rech_facture="+rech_facture+"&rech_fournisseur="+rech_fournisseur+"&rech_ordonnancement="+rech_ordonnancement+"&pec_comptable="+pec_comptable+"&piece_paiement="+piece_paiement+"&rech_avoir_fac="+rech_avoir_fac+"&rech_avoir_exe="+rech_avoir_exe+"&rech_avoir_exe="+rech_avoir_exe+"&rech_code_facture="+rech_code_facture;
	}		
function Naviguer_banque(page)
	{ 
	window.location = "banque_journal.php?num_p="+page;
	}		
function Valider_journal()
	{
	if(document.resdetailsform.compte1.value=="")
		{
		alert("Numéro de compte obligatoire  !");	
		document.resdetailsform.compte1.focus();
		}
	else if(document.resdetailsform.compte2.value=="")
		{
		alert("Numéro de compte obligatoire  !");	
		document.resdetailsform.compte2.focus();
		}
	else if(document.resdetailsform.compte8.value=="")
		{
		alert("Numéro de compte obligatoire  !");	
		document.resdetailsform.compte8.focus();
		}
	else if(document.resdetailsform.compte10.value=="")
		{
		alert("Numéro de compte obligatoire  !");	
		document.resdetailsform.compte10.focus();
		}
	
	else
		{
		//	Identification des differents montants du debit	
		ht = parseFloat(Montant2(document.resdetailsform.montant1.value));	
		ht2 = parseFloat(Montant2(document.resdetailsform.montant2.value));	
		tva = parseFloat(Montant2(document.getElementById("montant3").value));	
		c_vide = false;
		for(cpt=0;cpt<parseInt(document.resdetailsform.nbr.value);cpt++)
			{
			if(document.getElementById("montant3"+cpt).value=="")	
				c_vide = true;								  	
			tva += parseFloat(document.getElementById("montant3"+cpt).value);
			}
				
		timbres = parseFloat(Montant2(document.resdetailsform.montant4.value));
		tva2 = parseFloat(Montant2(document.resdetailsform.montant5.value));
		debit = ht+ht2+tva+timbres+tva2;
		debit = Math.round(debit*1000)/1000;		
		credit = parseFloat(Montant2(document.resdetailsform.montant6.value));				
		if(c_vide)
			{
			alert("Veuillez saisir tous les montants!");	
			}
		else if(debit==credit)
			{
			ok = 1;	
			/*if(parseInt(document.resdetailsform.nbr_nd.value)>0)
				{
				for(i=1;i<=parseInt(document.resdetailsform.nbr_nd.value);i++)	
					{
					if(document.getElementById("code_journal2"+i).value=="")
						{ok = 0;}
					}
				}
			else */if(parseInt(document.resdetailsform.nbr_av.value)>0)
				{
				for(i=1;i<=parseInt(document.resdetailsform.nbr_av.value);i++)	
					{
					if(document.getElementById("code_journal_av2"+i).value=="" || document.getElementById("compte_avoir3"+i).value=="")
						{ok = 0;}
					}	
				}
			if(ok==0)
				{
				alert("Le choix du journal et des comptes est obligatoire");	
				}
			else
				{
				document.resdetailsform.action = "maj_generale.php";
				document.resdetailsform.submit();	
				}
			}
		else
			{			
			alert("Le journal n'est pas équilibré!");	
			}
		}
	}
function Modifier_journal(verif)
	{
	if(verif==0)
		{
		if(document.resdetailsform.compte1.value=="")
			{
			alert("Numéro de compte obligatoire  !");	
			document.resdetailsform.compte1.focus();
			}
		else if(document.resdetailsform.compte2.value=="")
			{
			alert("Numéro de compte obligatoire  !");	
			document.resdetailsform.compte2.focus();
			}
		else if(document.resdetailsform.compte8.value=="")
			{
			alert("Numéro de compte obligatoire  !");	
			document.resdetailsform.compte8.focus();
			}
		else if(document.resdetailsform.compte10.value=="")
			{
			alert("Numéro de compte obligatoire  !");	
			document.resdetailsform.compte10.focus();
			}	
		else
			{
			//	Identification des differents montants du debit	
			ht = parseFloat(Montant2(document.resdetailsform.montant1.value));	
			ht2 = parseFloat(Montant2(document.resdetailsform.montant2.value));				
			
			tva = 0;
			for(cpt=0;cpt<parseInt(document.resdetailsform.nbr.value);cpt++)
				{			
				tva += parseFloat(document.getElementById("montant3"+cpt).value);
				}
					
			timbres = parseFloat(Montant2(document.resdetailsform.montant4.value));
			tva2 = parseFloat(Montant2(document.resdetailsform.montant5.value));
			debit = ht+ht2+tva+timbres+tva2;
			debit = Math.round(debit*1000)/1000;		
			credit = parseFloat(Montant2(document.resdetailsform.montant6.value));	
			alert(Montant2(document.resdetailsform.montant6.value)+1000);	
			
			if(debit==credit)
				{
				document.resdetailsform.action = "maj_journal.php";
				//document.resdetailsform.submit();
				}			
			}
		}
	else
		{
		alert("Piece déjà existante!");	
		}
	}	
function Valider_journal_avoir()
	{
	if(document.resdetailsform.compte10.value=="")
		{
		alert("Numéro de compte obligatoire  !");	
		document.resdetailsform.compte10.focus();
		}	
	else
		{
		document.resdetailsform.method = "POST";	
		document.resdetailsform.action = "maj_journal_avoir.php";
		document.resdetailsform.submit();
		}	
	}
function Modifier_journal_avoir()
	{
	if(document.resdetailsform.compte10.value=="")
		{
		alert("Numéro de compte obligatoire  !");	
		document.resdetailsform.compte10.focus();
		}	
	else
		{
		document.resdetailsform.method = "POST";	
		document.resdetailsform.action = "modifier_journal_avoir2.php";
		document.resdetailsform.submit();
		}	
	}	
function Calcul_net(net)
	{
	if(document.resdetailsform.retenu_impot.value!="")
		{impot = parseFloat(document.resdetailsform.retenu_impot.value);}
	else
		{impot = 0;}
	
	if(document.resdetailsform.retenu_tva.value!="")
		{tva = parseFloat(document.resdetailsform.retenu_tva.value);}
	else
		{tva = 0;}
	
	document.resdetailsform.net_a_payer.value = parseFloat(net) - impot - tva;
	}
function Valider_et_imprimer(id)
	{
	if(document.resdetailsform.retenu_impot.value!="")
		{impot = parseFloat(document.resdetailsform.retenu_impot.value);}
	else
		{impot = 0;}
	
	if(document.resdetailsform.retenu_tva.value!="")
		{tva = parseFloat(document.resdetailsform.retenu_tva.value);}
	else
		{tva = 0;}
		
	net = parseFloat(document.resdetailsform.net_a_payer.value);
	retenue = parseFloat(document.resdetailsform.reteneue_divers.value);
	observation = document.resdetailsform.observation.value;
	
	window.open('imprimer_fiche_liquidation.php?id_facture='+id+'&net='+net+'&impot='+impot+'&tva='+tva+'&observation='+observation+'&retenue='+retenue,'Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=0,width=900,height=700,left=180,top=50').focus();	
	
	}
function Valider_et_imprimer_avoir(id)
	{			
	observation = document.resdetailsform.observation.value;
	
	window.open('imprimer_fiche_liquidation_avoir.php?id_facture='+id+'&observation='+observation,'Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=0,width=900,height=700,left=180,top=50').focus();	
	
	}	
function Impoter_fiche_liquidation(data)
	{
	window.open('impoter_fiche_liquidation.php?action='+data,'Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=0,width=450,height=350,left=180,top=50').focus();		
	}
function Importer_doc(i)
	{	
	window.open('banque_impoter_doc.php?i='+i,'Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=0,width=450,height=350,left=280,top=250').focus();		
	}
function Importer_nature(i)
	{
	window.open('banque_impoter_nature.php?i='+i,'Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=0,width=450,height=350,left=280,top=250').focus();		
	}
function Impoter_virement(bnq,i)
	{
	window.open('banque_impoter_virement.php?bnq='+bnq+'&i='+i,'Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=0,width=850,height=550,left=180,top=150').focus();		
	}
function Impoter_traites(bnq,i)
	{
	window.open('banque_impoter_traites.php?bnq='+bnq+'&i='+i,'Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=0,width=850,height=550,left=180,top=150').focus();		
	}	
function Choix()
	{
	document.fiche.selection.value = "";
	document.fiche.submit();
	}
function Valider_paiement()
	{
	if((document.fiche.mode.value!="O.V") && (document.fiche.reference.value==""))
		{
		alert("Veuillez saisir la reference!");	
		document.fiche.reference.focus();
		}
	else
		{
		document.fiche.action = "maj_paiement.php";	
		document.fiche.submit();	
		}
	}
function Modifier_paiement()
	{
	if((document.fiche.mode.value=="CHEQUE") && (document.fiche.reference.value==""))
		{
		alert("Veuillez saisir la reference!");	
		document.fiche.reference.focus();
		}
	else if((document.fiche.mode.value=="CHEQUE" || document.fiche.mode.value=="O.V") && (document.fiche.banque.value==""))
		{
		alert("Veuillez choisir la banque!");			
		}	
	else
		{	
		document.fiche.action = "modifier_paiement.php";	
		document.fiche.submit();
		}
	}

function Solder(ordvid,ordid,total,four,i,etat)
	{
	if(etat==0)
		{
		//	Verifier que le paiement n'est pas choisit une deuxieme foi	
		var exist = true;
		var nbr_lignes = (window.opener.document.forms["frm"].elements.length-2)/11;
		var c=1;
		
		while(c<=nbr_lignes)
			{		
			if((ordvid==window.opener.document.getElementById("ordre_virement"+c).value) && (ordid==window.opener.document.getElementById("ordre_paiement"+c).value))
				{exist=false;}
			c++;
			}
		if(exist==true)	
			{
			window.opener.document.getElementById("ordre_paiement"+i).value = ordid;
			window.opener.document.getElementById("ordre_virement"+i).value = ordvid;
			window.opener.document.getElementById("montant"+i).value = total;
			window.opener.document.getElementById("libelle"+i).value = ("REGL "+four+" /VIR").substring(0,30);
			//window.close();
			}
		else
			{alert("Ordre de paiement déja choisit!");}
		}
	else
		{
		alert("Ordre de paiement déja choisit!");	
		}
	}
function Solder_cheque(ordid,total,four,i,ref,etat)
	{
	if(etat==0)
		{	
		//	Verifier que le paiement n'est pas choisit une deuxieme foi	
		var exist = true;
		var nbr_lignes = (window.opener.document.forms["frm"].elements.length-2)/11;
		var c=1;
		
		while(c<=nbr_lignes)
			{		
			if(ordid==window.opener.document.getElementById("ordre_paiement"+c).value)
				{exist=false;}
			c++;
			}
		if(exist==true)	
			{
			window.opener.document.getElementById("ordre_paiement"+i).value = ordid;
			//window.opener.document.getElementById("ordre_virement"+i).value = ordvid;
			window.opener.document.getElementById("montant"+i).value = total;
			window.opener.document.getElementById("libelle"+i).value = ("REGL "+four+" /CH "+ref).substring(0,30);
			window.close();
			}
		else
			{alert("Cheque déja choisit!");}
		}
	else
		{
		alert("Cheque déja choisit!");	
		}
	}
function Solder_traites(ordid,total,four,i,ref,etat)
	{
	if(etat==0)
		{	
		//	Verifier que le paiement n'est pas choisit une deuxieme foi	
		var exist = true;
		var nbr_lignes = (window.opener.document.forms["frm"].elements.length-2)/11;
		var c=1;
		
		while(c<=nbr_lignes)
			{		
			if(ordid==window.opener.document.getElementById("ordre_paiement"+c).value)
				{exist=false;}
			c++;
			}
		if(exist==true)	
			{
			window.opener.document.getElementById("ordre_paiement"+i).value = ordid;
			//window.opener.document.getElementById("ordre_virement"+i).value = ordvid;
			window.opener.document.getElementById("montant"+i).value = total;
			window.opener.document.getElementById("libelle"+i).value = "REGL EFFET "+four.substring(0,9)+" "+ref;
			window.close();
			}
		else
			{alert("Traite déja choisit!");}
		}
	else
		{
		alert("Traite déja choisit!");	
		}
	}	
	
function setPointer(couleur , ligne , theRow, theAction, theDefaultColor, thePointerColor, theMarkColor)
{
    var theCells = null;

    // 1. Pointer and mark feature are disabled or the browser can't get the
    //    row -> exits
    if ((thePointerColor == '' && theMarkColor == '')
        || typeof(theRow.style) == 'undefined') {
        return false;
    }

    // 2. Gets the current row and exits if the browser can't get it
    if (typeof(document.getElementsByTagName) != 'undefined') {
        theCells = theRow.getElementsByTagName('td');
    }
    else if (typeof(theRow.cells) != 'undefined') {
        theCells = theRow.cells;
    }
    else {
        return false;
    }

    // 3. Gets the current color...
    var rowCellsCnt  = theCells.length;
    var domDetect    = null;
    var currentColor = null;
    var newColor     = null;
    // 3.1 ... with DOM compatible browsers except Opera that does not return
    //         valid values with "getAttribute"
    if (typeof(window.opera) == 'undefined'
        && typeof(theCells[0].getAttribute) != 'undefined') {
        currentColor = theCells[0].getAttribute('bgcolor');
        domDetect    = true;
    }
    // 3.2 ... with other browsers
    else {
        currentColor = theCells[0].style.backgroundColor;
        domDetect    = false;
    } // end 3

    // 4. Defines the new color
    // 4.1 Current color is the default one
    if (currentColor == ''
        || currentColor.toLowerCase() == theDefaultColor.toLowerCase()) {
        if (theAction == 'over' && thePointerColor != '') {
            newColor = thePointerColor;
        }
        else if (theAction == 'click' && theMarkColor != '') 
			{
            newColor = theMarkColor; 		
        	}
    }
    // 4.1.2 Current color is the pointer one
    else if (currentColor.toLowerCase() == thePointerColor.toLowerCase()) {
        if (theAction == 'out') 
			{
            newColor = theDefaultColor;					
        	}
        else if (theAction == 'click' && theMarkColor != '') 
			{
            newColor = theMarkColor;
			document.getElementById("check"+ligne).checked=false;
			//	Cocher/Decocher le checkBox			
			/*if(document.getElementById("check"+ligne).checked)
				{document.getElementById("check"+ligne).checked=false;}
			else
				{document.getElementById("check"+ligne).checked=true;}*/
        	}
    }
    // 4.1.3 Current color is the marker one
    else if (currentColor.toLowerCase() == theMarkColor.toLowerCase()) {
        if (theAction == 'click') 
			{
            newColor = (thePointerColor != '')
                     ? thePointerColor
                     : theDefaultColor;
			document.getElementById("check"+ligne).checked=true;		 
        	}
    } // end 4
		
    // 5. Sets the new color...
    if (newColor) {
        var c = null;
        // 5.1 ... with DOM compatible browsers except Opera
        if (domDetect) {
            for (c = 0; c < rowCellsCnt; c++) {
                theCells[c].setAttribute('bgcolor', newColor, 0);
				theCells[c].style.color = "#333333";
            } // end for
        }
        // 5.2 ... with other browsers
        else {
            for (c = 0; c < rowCellsCnt; c++) {
                theCells[c].style.backgroundColor = newColor;
            }
        }
    } // end 5
	
	if(theAction == 'out')  {		
		var c = null;
        // 5.1 ... with DOM compatible browsers except Opera
        if (domDetect) {
            for (c = 0; c < rowCellsCnt; c++) {                
				if(couleur==1){
				theCells[c].style.color = "#333333";
				}
				else { 
					if(newColor){
					theCells[c].style.color = "#FFFFFF";	
					}
					else{
					theCells[c].style.color = "#333333";		
					}
				}
            } // end for
        }
	}
	
    return true;
}	

function setPointer2(couleur , ligne , theRow, theAction, theDefaultColor, thePointerColor, theMarkColor)
{
    var theCells = null;

	theRow.style.cursor="url('handno.cur')";
	
    // 1. Pointer and mark feature are disabled or the browser can't get the
    //    row -> exits
    if ((thePointerColor == '' && theMarkColor == '')
        || typeof(theRow.style) == 'undefined') {
        return false;
    }

    // 2. Gets the current row and exits if the browser can't get it
    if (typeof(document.getElementsByTagName) != 'undefined') {
        theCells = theRow.getElementsByTagName('td');
    }
    else if (typeof(theRow.cells) != 'undefined') {
        theCells = theRow.cells;
    }
    else {
        return false;
    }

    // 3. Gets the current color...
    var rowCellsCnt  = theCells.length;
    var domDetect    = null;
    var currentColor = null;
    var newColor     = null;
    // 3.1 ... with DOM compatible browsers except Opera that does not return
    //         valid values with "getAttribute"
    if (typeof(window.opera) == 'undefined'
        && typeof(theCells[0].getAttribute) != 'undefined') {
        currentColor = theCells[0].getAttribute('bgcolor');
        domDetect    = true;
    }
    // 3.2 ... with other browsers
    else {
        currentColor = theCells[0].style.backgroundColor;
        domDetect    = false;
    } // end 3

    // 4. Defines the new color
    // 4.1 Current color is the default one
    if (currentColor == ''
        || currentColor.toLowerCase() == theDefaultColor.toLowerCase()) {
        if (theAction == 'over' && thePointerColor != '') {
            newColor = thePointerColor;
        }
        else if (theAction == 'click' && theMarkColor != '') {
            newColor = theMarkColor;
        }
    }
    // 4.1.2 Current color is the pointer one
    else if (currentColor.toLowerCase() == thePointerColor.toLowerCase()) {
        if (theAction == 'out') {
            newColor = theDefaultColor;
        }
        else if (theAction == 'click' && theMarkColor != '') {
            newColor = theMarkColor;
        }
    }
    // 4.1.3 Current color is the marker one
    else if (currentColor.toLowerCase() == theMarkColor.toLowerCase()) {
        if (theAction == 'click') {
            newColor = (thePointerColor != '')
                     ? thePointerColor
                     : theDefaultColor;
        }
    } // end 4

    // 5. Sets the new color...
    if (newColor) {
        var c = null;
        // 5.1 ... with DOM compatible browsers except Opera
        if (domDetect) {
            for (c = 0; c < rowCellsCnt; c++) {
                theCells[c].setAttribute('bgcolor', newColor, 0);
            } // end for
        }
        // 5.2 ... with other browsers
        else {
            for (c = 0; c < rowCellsCnt; c++) {
                theCells[c].style.backgroundColor = newColor;
            }
        }
    } // end 5

    return true;
} 