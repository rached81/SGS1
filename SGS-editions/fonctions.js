// JavaScript Document
// JavaScript Document
function setPointer(couleur , theCells, theAction, theDefaultColor, thePointerColor, theMarkColor)
{
    // 1. Pointer and mark feature are disabled or the browser can't get the
    //    row -> exits
    if ((thePointerColor == '' && theMarkColor == '')
        || typeof(theCells.style) == 'undefined') {
        return false;
    }
   
    // 3. Gets the current color...
    var rowCellsCnt  = 1;   
    var domDetect    = null;
    var currentColor = null;
    var newColor     = null;
    // 3.1 ... with DOM compatible browsers except Opera that does not return
    //         valid values with "getAttribute"

    currentColor = theCells.style.backgroundColor;
    domDetect    = false;
    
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
    else if (currentColor.toLowerCase() == thePointerColor.toLowerCase()) 
		{
        if (theAction == 'out') 
			{
            newColor = theDefaultColor;					
        	}
        else if (theAction == 'click' && theMarkColor != '') 
			{
            newColor = theMarkColor;
			//document.frmPlanification.elements["check"+ligne].checked=false;
			
        	}
    	}
    // 4.1.3 Current color is the marker one
    else if (currentColor.toLowerCase() == theMarkColor.toLowerCase()) 
		{
        if (theAction == 'click') 
			{
            newColor = (thePointerColor != '')
                     ? thePointerColor
                     : theDefaultColor;
			//document.frmPlanification.elements["check"+ligne].checked=true;		 
        	}
    	} // end 4
		
    // 5. Sets the new color...
    if (newColor) {
        var c = null;
        // 5.1 ... with DOM compatible browsers except Opera
        if (domDetect) {
            theCells.setAttribute('bgcolor', newColor, 0);
			theCells.style.color = "#333333";
        }
        // 5.2 ... with other browsers
        else {
            theCells.style.backgroundColor = newColor;
        }
    } // end 5
	
	if(theAction == 'out')  
		{		
		var c = null;
        // 5.1 ... with DOM compatible browsers except Opera
        if (domDetect) 
			{
            
				if(couleur==1)
					{
					theCells.style.color = "#333333";
					}
				else 
					{ 
					if(newColor)
						{
						theCells.style.color = "#FFFFFF";	
						}
					else
						{
						theCells.style.color = "#333333";		
						}
					}
            	
        	}
		}
    return true;
}
function setPointer_tr(couleur , theRow, theAction, theDefaultColor, thePointerColor, theMarkColor)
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
   
        currentColor = theCells[0].style.backgroundColor;
        domDetect    = false;
   

    // 4. Defines the new color
    // 4.1 Current color is the default one

    if (currentColor == ''
        || currentColor.toLowerCase() == theDefaultColor.toLowerCase()) 
		{
        if (theAction == 'over' && thePointerColor != '') 
			{
            newColor = thePointerColor;
        	}
        else if (theAction == 'click' && theMarkColor != '') 
			{
            newColor = theMarkColor; 		
        	}
    	}
    // 4.1.2 Current color is the pointer one
    else if (currentColor.toLowerCase() == thePointerColor.toLowerCase()) 
		{
        if (theAction == 'out') 
			{
            newColor = theDefaultColor;					
        	}
        else if (theAction == 'click' && theMarkColor != '') 
			{
            newColor = theMarkColor;			
        	}
    	}
    // 4.1.3 Current color is the marker one
    else if (currentColor.toLowerCase() == theMarkColor.toLowerCase()) 
		{
        if (theAction == 'click') 
			{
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
function Cocher2(jour,id_user)
	{
	if(document.frmPlanification.elements["jour"+jour].value==0)
		{document.frmPlanification.elements["jour"+jour].value=1}
	else
		{document.frmPlanification.elements["jour"+jour].value=0}	
		
	document.frmPlanification.action = "index.php?id_user="+id_user+"&param=2";	
	document.frmPlanification.submit();	
	}
function Cocher3(i)
	{
	if(document.frmPlanification.elements["val"+i].value==0)
		{document.frmPlanification.elements["val"+i].value=1}
	else
		{document.frmPlanification.elements["val"+i].value=0}		
	}
function Cocher4(champ,i)
	{
	if(document.frmPlanification.elements[champ+i].value==0)
		{document.frmPlanification.elements[champ+i].value=1}
	else
		{document.frmPlanification.elements[champ+i].value=0}		
	}	
function Cocher_1(jour,id_user)
	{
	if(document.frmPlanification.elements["jour_1_"+jour].value==0)
		{document.frmPlanification.elements["jour_1_"+jour].value=1}
	else
		{document.frmPlanification.elements["jour_1_"+jour].value=0}		
	
	document.frmPlanification.action = "index.php?id_user="+id_user+"&param=2";
	document.frmPlanification.submit();	
	}
function Cocher_2(jour,id_user)
	{
	if(document.frmPlanification.elements["jour_2_"+jour].value==0)
		{document.frmPlanification.elements["jour_2_"+jour].value=1}
	else
		{document.frmPlanification.elements["jour_2_"+jour].value=0}
		
	document.frmPlanification.action = "index.php?id_user="+id_user+"&param=2";	
	document.frmPlanification.submit();	
	}
function Cocher_3(c,theCell,id_user,bg)
	{
	if(document.frmPlanification.elements["plan"+c].value==0)
		{
		document.frmPlanification.elements["plan"+c].value=1
		theCell.style.background = "#ADE36A";
		}
	else
		{
		document.frmPlanification.elements["plan"+c].value=0
		theCell.style.background = bg;
		}
		
	//document.frmPlanification.action = "index.php?id_user="+id_user+"&param=6";	
	//document.frmPlanification.submit();	
	}	
function Cocher_employer(jour)
	{
	if(document.frmPlanification.elements["employer"+jour].value==0)
		{document.frmPlanification.elements["employer"+jour].value=1}
	else
		{document.frmPlanification.elements["employer"+jour].value=0}
	document.frmPlanification.submit();	
	}
function Cocher_employer_parametre(id_user,i,param)
	{
	if(document.frmPlanification.elements["employer"+i].value==0)
		{document.frmPlanification.elements["employer"+i].value=1}
	else
		{document.frmPlanification.elements["employer"+i].value=0}		
	
	document.frmPlanification.onglet.value = 3;
	document.frmPlanification.action = "index.php?id_user="+id_user+"&param="+param;
	document.frmPlanification.submit();
	}
function Cocher_departement(id_user,i)
	{
	if(document.frmPlanification.elements["employer"+i].value==0)
		{document.frmPlanification.elements["employer"+i].value=1}
	else
		{document.frmPlanification.elements["employer"+i].value=0}		
	}	
function Cocher_departement_parametre(id_user,i,param)
	{
	if(document.frmPlanification.elements["employer"+i].value==0)
		{document.frmPlanification.elements["employer"+i].value=1}
	else
		{document.frmPlanification.elements["employer"+i].value=0}		
	
	document.frmPlanification.action = "index.php?id_user="+id_user+"&param="+param+"&modifier=1";
	document.frmPlanification.submit();
	}	
function Cocher_activite_parametre(id_user,i,param)
	{
	if(document.frmPlanification.elements["employer"+i].value==0)
		{document.frmPlanification.elements["employer"+i].value=1}
	else
		{document.frmPlanification.elements["employer"+i].value=0}		
	
	document.frmPlanification.action = "index.php?id_user="+id_user+"&param="+param+"&modifier=1";
	document.frmPlanification.submit();
	}	
function Supprimer_planification_par_lot(nbr)
	{
	var liste_dates = "";
	var liste_code_emp = "";
	var liste_code_mission = "";
	
	cpt=0;
	for(j=0;j<nbr;j++)
		{
		if(document.frmPlanification.elements["plan"+j].value==1)
			{			
			liste_dates += document.frmPlanification.elements["date_plan"+j].value+";";
			liste_code_emp += document.frmPlanification.elements["code_emp_plan"+j].value+";";
			liste_code_mission += document.frmPlanification.elements["code_mission_plan"+j].value+";";
			cpt++;
			}
		}
	
	if(cpt>0)
		{
		//	ouverture de la popUp pour la suppression
		var fichier = '../planification/suppression.php?liste_dates='+liste_dates+'&liste_code_emp='+liste_code_emp+'&liste_code_mission='+liste_code_mission+'&nbr='+nbr;
		var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=500, height=300";	
		window.open(fichier,"liste",config).focus();
		}
	else
		{
		alert("Veuillez choisir les planifications à supprimer");	
		}
	}
function Supprimer_conflit_par_lot(nbr)
	{
	rep =confirm("Confirmer la suppression?");
	if(rep)
		{
		var liste = "";
		
		cpt=0;
		for(j=0;j<nbr;j++)
			{
			if(document.frmPlanification.elements["check"+j].checked)
				{			
				liste += document.frmPlanification.elements["check"+j].value+";";
				cpt++;
				}
			}
		
		if(cpt>0)
			{
			//	ouverture de la popUp pour la suppression
			var fichier = '../rapports/suppression.php?liste='+liste;
			var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=100, height=100";	
			window.open(fichier,"liste",config).focus();
			}
		else
			{
			alert("Veuillez choisir les conflits à supprimer");	
			}
		}
	}	
function Consulter_employer(id_user,code_emp)
	{
	window.location = "index.php?id_user="+id_user+"&code_emp="+code_emp+"&param=3";	
	}
function Consulter_departement(id_user,code_departement)
	{
	window.location = "index.php?id_user="+id_user+"&code_departement="+code_departement+"&param=19";	
	}	
function Consulter_mission(id_user,code_mission)
	{
	window.location = "index.php?id_user="+id_user+"&code_mission="+code_mission+"&param=21";	
	}		
function Consulter_saison(id_user,code_saison)
	{
	window.location = "index.php?id_user="+id_user+"&code_saison="+code_saison+"&param=16";	
	}	
function Consulter_grade(id_user,code_emp)
	{
	window.location = "index.php?id_user="+id_user+"&code_grade="+code_emp+"&param=7";	
	}	
function Consulter_client(id_user,code_client)
	{
	window.location = "index.php?id_user="+id_user+"&code_client="+code_client+"&param=10";	
	}
function Consulter_activite(id_user,code_activite)
	{
	window.location = "index.php?id_user="+id_user+"&code_activite="+code_activite+"&param=13";	
	}	
function Consulter_sous_activite(id_user,code_sous_activite)
	{
	window.location = "index.php?id_user="+id_user+"&code_sous_activite="+code_sous_activite+"&param=25";	
	}		
function Liste_employers(frm,ch1,ch2,recharger)
	{
	var fichier = '../listes/liste_employers.php?frm='+frm+'&ch1='+ch1+'&ch2='+ch2+'&recharger='+recharger;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=500, height=300";	
	window.open(fichier,"liste",config).focus();
	}
function Liste_employers_multi_check(frm,ch1,ch2,recharger)
	{
	var fichier = '../listes/Liste_employers_multi_check.php?frm='+frm+'&ch1='+ch1+'&ch2='+ch2+'&code_grade='+document.frmPlanification.rech_grade.value+'&recharger='+recharger;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=yes, menubar=no, width=500, height=300";	
	window.open(fichier,"liste",config).focus();
	}	
function Liste_employers_multi_check2(frm,ch1,ch2,recharger,liste_codes)
	{
	var fichier = '../listes/Liste_employers_multi_check.php?frm='+frm+'&ch1='+ch1+'&ch2='+ch2+'&recharger='+recharger+'&code_grade=&liste_codes='+liste_codes;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=yes, menubar=no, width=500, height=300";	
	window.open(fichier,"liste",config).focus();
	}
function Liste_missions_multi_check(frm,ch1,recharger,liste_codes,liste_emp,rea_pla)
	{
	var fichier = '../listes/Liste_missions_multi_check.php?frm='+frm+'&ch1='+ch1+'&recharger='+recharger+'&liste_codes='+liste_codes+'&liste_emp='+liste_emp+'&rea_pla='+rea_pla;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=yes, menubar=no, width=500, height=300";	
	window.open(fichier,"liste",config).focus();
	}
function Liste_departements_multi_check(frm,ch1,ch2,recharger,liste_codes,liste_emp,rea_pla)
	{
	var fichier = '../listes/Liste_departements_multi_check.php?frm='+frm+'&ch1='+ch1+'&recharger='+recharger+'&liste_codes='+liste_codes+'&liste_emp='+liste_emp+'&rea_pla='+rea_pla;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=yes, menubar=no, width=500, height=300";	
	window.open(fichier,"liste",config).focus();
	}
function Liste_clients_multi_check(frm,ch1,ch2,recharger,liste_codes,liste_emp,rea_pla)
	{
	var fichier = '../listes/Liste_clients_multi_check.php?frm='+frm+'&ch1='+ch1+'&recharger='+recharger+'&liste_codes='+liste_codes+'&liste_emp='+liste_emp+'&rea_pla='+rea_pla;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=yes, menubar=no, width=500, height=300";	
	window.open(fichier,"liste",config).focus();
	}	
function Liste_subordonnees(frm,ch1,ch2,recharger)
	{
	var fichier = '../listes/liste_subordonnees.php?frm='+frm+'&ch1='+ch1+'&ch2='+ch2+'&recharger='+recharger;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=500, height=300";	
	window.open(fichier,"liste",config).focus();
	}	
function Liste_clients(frm,ch1,ch2,recharger)
	{
	var fichier = '../listes/liste_clients.php?frm='+frm+'&ch1='+ch1+'&ch2='+ch2+'&recharger='+recharger;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=500, height=300";	
	window.open(fichier,"liste",config).focus();
	}
function Liste_departements(frm,ch1,ch2,recharger)
	{
	var fichier = '../listes/liste_departements.php?frm='+frm+'&ch1='+ch1+'&ch2='+ch2+'&recharger='+recharger;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=500, height=300";	
	window.open(fichier,"liste",config).focus();
	}	
function Liste_saisons(frm,ch,recharger)
	{
	var fichier = '../listes/liste_saisons.php?frm='+frm+'&ch1='+ch+'&recharger='+recharger;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=500, height=100";	
	window.open(fichier,"liste",config).focus();
	}	
function Liste_missions(frm,ch1,recharger)
	{
	var fichier = '../listes/liste_missions.php?frm='+frm+'&ch1='+ch1+"&recharger="+recharger;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=800, height=400";	
	window.open(fichier,"liste",config).focus();
	}
function Liste_missions2(frm,ch1,recharger)
	{
	if(document.frmPlanification.code_client.value!="")
		{
		var fichier = '../listes/liste_missions.php?frm='+frm+'&ch1='+ch1+"&recharger="+recharger+"&client="+document.frmPlanification.code_client.value;
		var config = "menubar=no, status=no, scrollbars=yes, resizable=yes, menubar=no, width=800, height=200";	
		window.open(fichier,"liste",config).focus();
		}
	else
		{
		alert("Veuillez choisir un client");	
		}
	}
function Liste_missions3(frm,ch1,nbr_col,recharger)
	{
	var fichier = '../listes/liste_missions2.php?frm='+frm+'&ch1='+ch1+'&nbr_col='+nbr_col+"&recharger="+recharger;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=yes, menubar=no, width=800, height=400";	
	window.open(fichier,"liste",config).focus();
	}
function Liste_motifs(frm,ch1,ch2,recharger)
	{
	var fichier = '../listes/liste_motifs.php?frm='+frm+'&ch1='+ch1+'&ch2='+ch2+'&recharger='+recharger;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=400, height=200";	
	window.open(fichier,"liste",config).focus();
	}	
function Liste_activite(frm,ch1,ch2)
	{
	if(document.frmPlanification.code_departement.value=="")
		{
		alert("Veuillez choisir un département");
		}
	else
		{	
		var fichier = '../listes/liste_activite.php?frm='+frm+'&ch1='+ch1+'&ch2='+ch2+'&code_departement='+document.frmPlanification.code_departement.value;
		var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=300, height=200, top=100, left=200";	
		window.open(fichier,"liste",config).focus();
		}
	}
	
function Liste_activite2(frm,ch1,ch2)
	{	
	var fichier = '../listes/liste_activite.php?frm='+frm+'&ch1='+ch1+'&ch2='+ch2+'&code_departement=';
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=300, height=200, top=100, left=200";	
	window.open(fichier,"liste",config).focus();		
	}	
function Valider()
	{
	if(document.frmPlanification.nom_emp.value=="")
		{
		alert("Le champ COLLABORATEUR est obligatoire!");
		document.frmPlanification.nom_emp.focus();
		}
	else if(document.frmPlanification.date_planification.value=="")
		{
		alert("Le champ DATE est obligatoire!");
		document.frmPlanification.date_planification.focus();
		}
	else if(document.frmPlanification.nom_mission.value=="")
		{
		alert("Le champ MISSION est obligatoire!");
		document.frmPlanification.nom_mission.focus();
		}
	else if(document.frmPlanification.libelle_activite.value=="")
		{
		alert("Le champ ACTIVITE est obligatoire!");
		document.frmPlanification.libelle_activite.focus();
		}
	else
		{
		document.frmPlanification.submit();
		}		
	}
function Valider_planning()
	{
	if(document.frmPlanification.date1.value=="")
		{
		alert("Le champ Date debut est obligatoire!");
		document.frmPlanification.date1.focus();
		}
	else if(document.frmPlanification.date2.value=="")
		{
		alert("Le champ Date fin est obligatoire!");
		document.frmPlanification.date2.focus();
		}
	else
		{
		document.frmPlanification.submit();
		}		
	}
function Valider_anomalie()
	{
	if(document.frmPlanification.date1.value=="")
		{
		alert("Le champ Date debut est obligatoire!");
		document.frmPlanification.date1.focus();
		}
	else if(document.frmPlanification.date2.value=="")
		{
		alert("Le champ Date fin est obligatoire!");
		document.frmPlanification.date2.focus();
		}
	else
		{
		document.frmPlanification.submit();
		}		
	}	
function Valider_intervalle()
	{
	if(document.frmPlanification.date1.value!='' && document.frmPlanification.date2.value=='') 
		alert('Veuillez saisir la date de fin!'); 
	else 
		document.frmPlanification.submit();	
	}
function Valider_par_periode(id_user,param)
	{
	if(document.frmPlanification.date_planification1.value=="")
		{
		alert("Le champ DATE DE DEBUT est obligatoire!");
		document.frmPlanification.date_planification1.focus();
		}
	else if(document.frmPlanification.date_planification2.value=="")
		{
		alert("Le champ DATE DE FIN est obligatoire!");
		document.frmPlanification.date_planification2.focus();
		}
	else
		{
		document.frmPlanification.action = "index.php?id_user="+id_user+"&param="+param;
		document.frmPlanification.methode="POST";
		document.frmPlanification.submit();
		}		
	}	
function Valider_grade()
	{
	if(document.frmPlanification.code_grade.value=="")
		{
		alert("Le champ CODE est obligatoire!");
		document.frmPlanification.code_grade.focus();
		}
	else if(document.frmPlanification.designation.value=="")
		{
		alert("Le champ DESIGNATION est obligatoire!");
		document.frmPlanification.designation.focus();
		}
	else
		{
		document.frmPlanification.action = "../principal.php?param=ajouter_grade";
		document.frmPlanification.methode="POST";
		document.frmPlanification.submit();
		}		
	}
function Valider_modifier_grade()
	{
	if(document.frmPlanification.code_grade.value=="")
		{
		alert("Le champ CODE est obligatoire!");
		document.frmPlanification.code_grade.focus();
		}
	else if(document.frmPlanification.designation.value=="")
		{
		alert("Le champ DESIGNATION est obligatoire!");
		document.frmPlanification.designation.focus();
		}
	else
		{
		document.frmPlanification.action = "../principal.php?param=modifier_grade";
		document.frmPlanification.methode="POST";
		document.frmPlanification.submit();
		}		
	}	
function Supprimer_grade()
	{
	rep = confirm('Confirmer la suppression');
	
	if(rep)
		{
		document.frmPlanification.action = "../principal.php?param=supprimer_grade";
		document.frmPlanification.methode="POST";
		document.frmPlanification.submit();
		}
	}
function Valider_mission()
	{
	if(document.frmPlanification.code_client.value=="")
		{
		alert("Le champ CLIENT est obligatoire!");
		document.frmPlanification.code_client.focus();
		}
	else if(document.frmPlanification.code_saison.value=="")
		{
		alert("Le champ SAISON est obligatoire!");
		document.frmPlanification.code_saison.focus();
		}
	else if(document.frmPlanification.code_departement.value=="")
		{
		alert("Le champ DEPARTEMENT est obligatoire!");
		document.frmPlanification.code_departement.focus();
		}
	else if(document.frmPlanification.manager_responsable.value=="")
		{
		alert("Le champ MANAGER est obligatoire!");
		document.frmPlanification.manager_responsable.focus();
		}	
	else
		{
		document.frmPlanification.action = "../principal.php?param=ajouter_mission";
		document.frmPlanification.methode="POST";
		document.frmPlanification.submit();
		}		
	}	
function Valider_modifier_mission()
	{
	if(document.frmPlanification.code_mission.value=="")
		{
		alert("Le champ CODE MISSION est obligatoire!");
		document.frmPlanification.code_mission.focus();
		}
	else if(document.frmPlanification.code_client.value=="")
		{
		alert("Le champ CLIENT est obligatoire!");
		document.frmPlanification.code_client.focus();
		}
	else if(document.frmPlanification.code_saison.value=="")
		{
		alert("Le champ SAISON est obligatoire!");
		document.frmPlanification.code_saison.focus();
		}
	else if(document.frmPlanification.code_departement.value=="")
		{
		alert("Le champ DEPARTEMENT est obligatoire!");
		document.frmPlanification.code_departement.focus();
		}
	else
		{
		document.frmPlanification.action = "../principal.php?param=modifier_mission";
		document.frmPlanification.methode="POST";
		document.frmPlanification.submit();
		}		
	}	
function Supprimer_mission()
	{
	rep = confirm('Confirmer la suppression');
	
	if(rep)
		{
		document.frmPlanification.action = "../principal.php?param=supprimer_mission";
		document.frmPlanification.methode="POST";
		document.frmPlanification.submit();
		}
	}	
function Supprimer_saison()
	{
	rep = confirm('Confirmer la suppression');
	
	if(rep)
		{
		document.frmPlanification.action = "../principal.php?param=supprimer_saison";
		document.frmPlanification.methode="POST";
		document.frmPlanification.submit();
		}
	}
function Supprimer_activite()
	{
	rep = confirm('Confirmer la suppression');
	
	if(rep)
		{
		document.frmPlanification.action = "../principal.php?param=supprimer_activite";
		document.frmPlanification.methode="POST";
		document.frmPlanification.submit();
		}
	}
function Supprimer_sous_activite()
	{
	rep = confirm('Confirmer la suppression');
	
	if(rep)
		{
		document.frmPlanification.action = "../principal.php?param=supprimer_sous_activite";
		document.frmPlanification.methode="POST";
		document.frmPlanification.submit();
		}
	}	
function Valider_saison()
	{
	if(document.frmPlanification.code_saison.value=="")
		{
		alert("Le champ CODE DE LA SAISON est obligatoire!");
		document.frmPlanification.code_saison.focus();
		}
	else if(document.frmPlanification.date_debut.value=="")
		{
		alert("Le champ DATE DEBUT est obligatoire!");
		document.frmPlanification.date_debut.focus();
		}
	else if(document.frmPlanification.date_fin.value=="")
		{
		alert("Le champ DATE FIN est obligatoire!");
		document.frmPlanification.date_fin.focus();
		}
	else
		{
		document.frmPlanification.action = "../principal.php?param=ajouter_saison";
		document.frmPlanification.methode="POST";
		document.frmPlanification.submit();
		}		
	}
function Valider_modifier_saison()
	{
	if(document.frmPlanification.code_saison.value=="")
		{
		alert("Le champ CODE DE LA SAISON est obligatoire!");
		document.frmPlanification.code_saison.focus();
		}
	else if(document.frmPlanification.date_debut.value=="")
		{
		alert("Le champ DATE DEBUT est obligatoire!");
		document.frmPlanification.date_debut.focus();
		}
	else if(document.frmPlanification.date_fin.value=="")
		{
		alert("Le champ DATE FIN est obligatoire!");
		document.frmPlanification.date_fin.focus();
		}
	else
		{
		document.frmPlanification.action = "../principal.php?param=modifier_saison";
		document.frmPlanification.methode="POST";
		document.frmPlanification.submit();
		}		
	}	
function Valider_departement()
	{
	if(document.frmPlanification.libelle.value=="")
		{
		alert("Le champ LIBELLE est obligatoire!");
		document.frmPlanification.libelle.focus();
		}
	else
		{
		document.frmPlanification.action = "../principal.php?param=ajouter_departement";
		document.frmPlanification.methode="POST";
		document.frmPlanification.submit();
		}		
	}	
function Valider_modifier_departement()
	{
	if(document.frmPlanification.libelle.value=="")
		{
		alert("Le champ LIBELLE est obligatoire!");
		document.frmPlanification.libelle.focus();
		}
	else
		{
		document.frmPlanification.action = "../principal.php?param=modifier_departement";
		document.frmPlanification.methode="POST";
		document.frmPlanification.submit();
		}		
	}		
function Valider_planification()
	{
	if(document.frmPlanification.onglet.value=="1" && document.frmPlanification.code_mission.value=="")
		{
		alert("Le champ MISSION est obligatoire!");
		document.frmPlanification.code_mission.focus();
		}
	else if(document.frmPlanification.onglet.value=="2" && document.frmPlanification.code_motif.value=="")
		{
		alert("Le champ MOTIF est obligatoire!");
		document.frmPlanification.code_motif.focus();
		}	
	else
		{
		//	controle sur les dates
		var jour_ok = false; 
		for(j=1;j<=parseInt(document.frmPlanification.dernierJour.value);j++)
			{
			if(document.frmPlanification.elements["jour"+j].value==1)
				jour_ok = true;
			}
			
		//	mois n-1	
		for(j=parseInt(document.frmPlanification.nbr_jour_1.value);j>0;j--)
			{
			if(document.frmPlanification.elements["jour_1_"+j].value==1)
				jour_ok = true;
			}
		
		//	mois n+1
		if(parseInt(document.frmPlanification.nbr_jour_2.value)>0)
			{
			for(j=0;j<parseInt(document.frmPlanification.nbr_jour_2.value);j++)
				{
				if(document.frmPlanification.elements["jour_2_"+j].value==1)
					jour_ok = true;
				}	
			}
		//	controle sur les employers
		var liste = document.frmPlanification.liste_employers.value;
		var emploter_ok = false;
		if(liste!="")
			{						
			var reg = new RegExp("[;]+", "g");
			var tableau = liste.split(reg);
		
			for(e=0;e<tableau.length;e++)
				{
				if(document.frmPlanification.elements["employer"+tableau[e]].value==1)
					emploter_ok = true;
				}
			}
			
		if(jour_ok==false && emploter_ok==false)	
			{
			alert("Veuillez choisir les collaborateurs et les dates");
			}
		else if(jour_ok==true && emploter_ok==false)
			{
			alert("Veuillez choisir les collaborateurs");	
			}
		else if(jour_ok==false && emploter_ok==true)
			{
			alert("Veuillez choisir les dates");	
			}	
		else if(jour_ok==true && emploter_ok==true)
			{
			document.frmPlanification.action = "../principal.php?param=ajouter_planification";
			document.frmPlanification.submit();	
			}
		}		
	}
function Valider_activite(nbr)
	{
	if(document.frmPlanification.libelle.value=="")
		{
		alert("Le champ LIBELLE est obligatoire!");
		document.frmPlanification.libelle.focus();
		}
	else
		{
		var ok = false;
		for(i=0;i<nbr;i++)
			{
			if(document.frmPlanification.elements["employer"+i].value==1)
				ok = true;
			}
			
		if(ok)	
			{
			document.frmPlanification.action = "../principal.php?param=ajouter_activite";
			document.frmPlanification.submit();
			}
		else
			{
			alert("Veuillez choisir au moin un département");	
			}
		}		
	}
function Valider_sous_activite(nbr)
	{
	if(document.frmPlanification.libelle.value=="")
		{
		alert("Le champ LIBELLE est obligatoire!");
		document.frmPlanification.libelle.focus();
		}
	else
		{
		var ok = false;
		for(i=0;i<nbr;i++)
			{
			if(document.frmPlanification.elements["employer"+i].value==1)
				ok = true;
			}
			
		if(ok)	
			{
			document.frmPlanification.action = "../principal.php?param=ajouter_sous_activite";
			document.frmPlanification.submit();
			}
		else
			{
			alert("Veuillez choisir au moin une activité");	
			}
		}		
	}	
function Valider_modifier_activite(nbr)
	{
	if(document.frmPlanification.libelle.value=="")
		{
		alert("Le champ LIBELLE est obligatoire!");
		document.frmPlanification.libelle.focus();
		}
	else
		{
		var ok = false;
		for(i=0;i<nbr;i++)
			{
			if(document.frmPlanification.elements["employer"+i].value==1)
				ok = true;
			}
			
		if(ok)	
			{
			document.frmPlanification.action = "../principal.php?param=modifier_activite";
			document.frmPlanification.submit();
			}
		else
			{
			alert("Veuillez choisir au moin un département");	
			}
		}		
	}
function Valider_modifier_sous_activite(nbr)
	{
	if(document.frmPlanification.libelle.value=="")
		{
		alert("Le champ LIBELLE est obligatoire!");
		document.frmPlanification.libelle.focus();
		}
	else
		{
		var ok = false;
		for(i=0;i<nbr;i++)
			{
			if(document.frmPlanification.elements["employer"+i].value==1)
				ok = true;
			}
			
		if(ok)	
			{
			document.frmPlanification.action = "../principal.php?param=modifier_sous_activite";
			document.frmPlanification.submit();
			}
		else
			{
			alert("Veuillez choisir au moin un département");	
			}
		}		
	}	
function Valider_client()
	{
	var format_mail1 = new RegExp("^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$","g");
	var format_mail2 = new RegExp("^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$","g");
	if(document.frmPlanification.nom.value=="")
		{
		alert("Le champ NOM CLIENT est obligatoire!");
		document.frmPlanification.nom.focus();
		}
	else if(document.frmPlanification.code.value=="")
		{
		alert("Le champ CODE est obligatoire!");
		document.frmPlanification.code.focus();
		}
	else if(document.frmPlanification.activite.value=="")
		{
		alert("Le champ ACTIVITE est obligatoire!");
		document.frmPlanification.activite.focus();
		}	
	else if(document.frmPlanification.ville.value=="")
		{
		alert("Le champ VILLE est obligatoire!");
		document.frmPlanification.ville.focus();
		}
	else if(document.frmPlanification.nom_prenom_interlocuteur.value=="")
		{
		alert("Le champ NOM ET PRENOM DE L\'INTERLOCUTEUR est obligatoire!");
		document.frmPlanification.nom_prenom_interlocuteur.focus();
		}
	else if(document.frmPlanification.fonction_interlocuteur.value=="")
		{
		alert("Le champ FONCTION DE L\'INTERLOCUTEUR est obligatoire!");
		document.frmPlanification.fonction_interlocuteur.focus();
		}	
	else if(document.frmPlanification.email.value!="" && !format_mail1.test(document.frmPlanification.email.value))
		{
		alert('L\'adresse mail que vous avez entré n\'est pas une adresse valide');
		document.frmPlanification.email.focus();
		}
	else if(document.frmPlanification.email_interlocuteur.value!="" && !format_mail2.test(document.frmPlanification.email_interlocuteur.value))
		{
		alert('L\'adresse mail que vous avez entré n\'est pas une adresse valide');
		document.frmPlanification.email_interlocuteur.focus();
		}	
	else
		{
		document.frmPlanification.action = "../principal.php?param=ajouter_client";
		document.frmPlanification.submit();
		}		
	}	
function Valider_modifier_client()
	{
	var format_mail1 = new RegExp("^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$","g");
	var format_mail2 = new RegExp("^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$","g");
	if(document.frmPlanification.nom.value=="")
		{
		alert("Le champ NOM CLIENT est obligatoire!");
		document.frmPlanification.nom.focus();
		}
	else if(document.frmPlanification.activite.value=="")
		{
		alert("Le champ ACTIVITE est obligatoire!");
		document.frmPlanification.activite.focus();
		}
	else if(document.frmPlanification.ville.value=="")
		{
		alert("Le champ VILLE est obligatoire!");
		document.frmPlanification.ville.focus();
		}
	else if(document.frmPlanification.nom_prenom_interlocuteur.value=="")
		{
		alert("Le champ NOM ET PRENOM DE L\'INTERLOCUTEUR est obligatoire!");
		document.frmPlanification.nom_prenom_interlocuteur.focus();
		}
	else if(document.frmPlanification.fonction_interlocuteur.value=="")
		{
		alert("Le champ FONCTION DE L\'INTERLOCUTEUR est obligatoire!");
		document.frmPlanification.fonction_interlocuteur.focus();
		}	
	else if(document.frmPlanification.email.value!="" && !format_mail1.test(document.frmPlanification.email.value))
		{
		alert('L\'adresse mail que vous avez entré n\'est pas une adresse valide');
		document.frmPlanification.email.focus();
		}
	else if(document.frmPlanification.email_interlocuteur.value!="" && !format_mail2.test(document.frmPlanification.email_interlocuteur.value))
		{
		alert('L\'adresse mail que vous avez entré n\'est pas une adresse valide');
		document.frmPlanification.email_interlocuteur.focus();
		}	
	else
		{
		document.frmPlanification.action = "../principal.php?param=modifier_client";
		document.frmPlanification.submit();
		}		
	}		
function Valider_employer(onglet)
	{
	if(document.frmPlanification.nom.value=="")
		{
		alert("Le champ NOM est obligatoire!");
		document.frmPlanification.nom.focus();
		}
	else if(document.frmPlanification.prenom.value=="")
		{
		alert("Le champ PRENOM est obligatoire!");
		document.frmPlanification.prenom.focus();
		}
	else if(document.frmPlanification.login.value=="")
		{
		alert("Le champ LOGIN est obligatoire!");
		document.frmPlanification.login.focus();
		}
	else if(document.frmPlanification.mot_de_passe.value=="")
		{
		alert("Le champ MOT DE PASSE est obligatoire!");
		document.frmPlanification.mot_de_passe.focus();
		}
	else if(document.frmPlanification.mot_de_passe.value!=document.frmPlanification.mot_de_passe2.value)
		{
		alert("Mot de passe erronné!");
		document.frmPlanification.mot_de_passe.focus();
		}	
	else if(document.frmPlanification.grade.value=="")
		{
		alert("Le champ GRADE est obligatoire!");
		document.frmPlanification.grade.focus();
		}			
	else
		{
		// verifier qu'il y a au moins un droit coché
		var ok = false;
		
		if(onglet==2)
			{
			for(i=1;i<55;i++)
				{
				if(document.frmPlanification.elements["droit"+i].checked)	
					ok = true;	
				}
			}
		else
			{
			for(i=1;i<55;i++)
				{
				if(document.frmPlanification.elements["droit"+i].value==i)	
					ok = true;	
				}
			}
			
		if(!ok)
			alert("Aucun droit d\'accès n\' a été défini!");
		else	
			{			
			document.frmPlanification.action = "../principal.php?param=ajouter_employer";
			document.frmPlanification.submit();
			}
		}		
	}	
function Valider_modification(onglet)
	{
	if(document.frmPlanification.nom.value=="")
		{
		alert("Le champ NOM est obligatoire!");
		document.frmPlanification.nom.focus();
		}
	else if(document.frmPlanification.prenom.value=="")
		{
		alert("Le champ PRENOM est obligatoire!");
		document.frmPlanification.prenom.focus();
		}
	else if(document.frmPlanification.login.value=="")
		{
		alert("Le champ LOGIN est obligatoire!");
		document.frmPlanification.login.focus();
		}
	else if(document.frmPlanification.mot_de_passe.value=="")
		{
		alert("Le champ MOT DE PASSE est obligatoire!");
		document.frmPlanification.mot_de_passe.focus();
		}
	else if(document.frmPlanification.grade.value=="")
		{
		alert("Le champ GRADE est obligatoire!");
		document.frmPlanification.grade.focus();
		}			
	else
		{
		// verifier qu'il y a au moins un droit coché
		var ok = false;
		
		if(onglet==2)
			{
			for(i=1;i<55;i++)
				{
				if(document.frmPlanification.elements["droit"+i].checked)	
					ok = true;	
				}
			}
		else
			{
			for(i=1;i<55;i++)
				{
				if(document.frmPlanification.elements["droit"+i].value==i)	
					ok = true;	
				}
			}
			
		if(!ok)
			alert("Aucun droit d\'accès n\' a été défini!");
		else	
			{			
			document.frmPlanification.action = "../principal.php?param=modifier_employer";
			document.frmPlanification.submit();
			}
		}		
	}	
function Supprimer_collaborateur()
	{			
	rep = confirm("Confirmer la suppression!");
	if(rep)
		{
		document.frmPlanification.action = "../principal.php?param=supprimer_employer";
		document.frmPlanification.submit();
		}
	}
function Supprimer_departement()
	{			
	rep = confirm("Confirmer la suppression!");
	if(rep)
		{
		document.frmPlanification.action = "../principal.php?param=supprimer_departement";
		document.frmPlanification.submit();
		}
	}	
function Supprimer_client()
	{			
	rep = confirm("Confirmer la suppression!");
	if(rep)
		{
		document.frmPlanification.action = "../principal.php?param=supprimer_client";
		document.frmPlanification.submit();
		}
	}	
function Ajouter_planification(id_user,annee,mois,jour,code_emp,nom_emp,grade_emp,code_mission)
	{
	document.frmPlanification.annee.value = annee;
	document.frmPlanification.mois.value = mois;
	document.frmPlanification.jour_plan.value = jour;
	document.frmPlanification.code_emp.value = code_emp;
	document.frmPlanification.nom_emp.value = nom_emp;
	document.frmPlanification.grade_emp.value = grade_emp;
	document.frmPlanification.code_mission.value = code_mission;

	document.frmPlanification.action = "index.php?id_user="+id_user+"&param=2";
	document.frmPlanification.submit();
	}
function Ajouter_planification2(id_user,annee,mois,jour,code_emp,nom_emp,grade_emp,code_mission,nom_client,code_client)
	{
	document.frmPlanification.annee.value = annee;
	document.frmPlanification.mois.value = mois;
	document.frmPlanification.jour_plan.value = jour;
	document.frmPlanification.code_emp.value = code_emp;
	document.frmPlanification.nom_emp.value = nom_emp;
	document.frmPlanification.grade_emp.value = grade_emp;
	document.frmPlanification.code_mission.value = code_mission;
	document.frmPlanification.code_client.value = code_client;
	document.frmPlanification.nom_client.value = nom_client;
	document.frmPlanification.onglet.value = 1;

	document.frmPlanification.action = "index.php?id_user="+id_user+"&param=2";
	document.frmPlanification.submit();
	}
function Ajouter_planification3(id_user,annee,mois,jour,code_emp,nom_emp,grade_emp,code_motif,libelle_motif,onglet)
	{
	document.frmPlanification.annee.value = annee;
	document.frmPlanification.mois.value = mois;
	document.frmPlanification.jour_plan.value = jour;
	document.frmPlanification.code_emp.value = code_emp;
	document.frmPlanification.nom_emp.value = nom_emp;
	document.frmPlanification.grade_emp.value = grade_emp;
	document.frmPlanification.code_motif.value = code_motif;
	document.frmPlanification.libelle_motif.value = libelle_motif;
	document.frmPlanification.onglet.value = onglet;
	

	document.frmPlanification.action = "index.php?id_user="+id_user+"&param=2";
	document.frmPlanification.submit();
	}	
function Reset()
	{
	document.frmPlanification.code_emp.value="";
	document.frmPlanification.nom_emp.value="";
	document.frmPlanification.date_planification1.value="";
	document.frmPlanification.date_planification2.value="";
	document.frmPlanification.code_mission.value="";
	document.frmPlanification.type_mission.value="";
	document.frmPlanification.nom_mission.value="";
	document.frmPlanification.code_emp.value="";
	document.frmPlanification.code_manager.value="";
	document.frmPlanification.nom_manager.value="";
	document.frmPlanification.lieu[0].checked = false;
	document.frmPlanification.lieu[1].checked = false;
	}		
function Consulter_planification(id_user,code_client,date_planification,code_emp,code_mission)
	{
	document.frmPlanification.action = "index.php?id_user="+id_user+"&param=1&code_client="+code_client+"&date_planification="+date_planification+"&code_emp="+code_emp+"&code_mission="+code_mission;
	document.frmPlanification.submit();
	}	
function Ajouter_realisation(teri5,id_user,preview,jour_debut)
	{
	document.frmPlanification.action = "index.php?id_user="+id_user+"&param=1&preview="+preview+"&teri5="+teri5+"&jour_debut="+jour_debut;
	document.frmPlanification.submit();
	}	
function Option_affichage(id_user,option,param)
	{
	document.frmPlanification.action = "index.php?id_user="+id_user+"&option="+option+"&param="+param;
	document.frmPlanification.submit();
	}
function Option_affichage_planification(id_user,param)
	{
	document.frmPlanification.action = "index.php?id_user="+id_user+"&param="+param;
	document.frmPlanification.submit();
	}	
function deloitteVisible(name)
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
function deloitteInvisible(name)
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
function Supprimer_planification(code,param)
	{
	rep = confirm("Confirmer la suppression?");
	if(rep)
		{
		document.frmPlanification.action="../principal.php?param=supprimer_planification&code_planification="+code+"&precedent="+param;
		document.frmPlanification.submit();
		}
	}
function Supprimer_collaborateur_planifie(code_mission,code_emp,param)
	{
	rep = confirm("Confirmer la suppression?");
	if(rep)
		{
		document.frmPlanification.action="../principal.php?param=Supprimer_collaborateur_planifie&code_mission="+code_mission+"&code_emp="+code_emp+"&precedent="+param;
		document.frmPlanification.submit();
		}
	}	
function Supprimer_mission_planifiee(code,param)
	{
	rep = confirm("Confirmer la suppression?");
	if(rep)
		{
		document.frmPlanification.action="../principal.php?param=supprimer_mission_planifiee&code_mission="+code+"&precedent="+param;
		document.frmPlanification.submit();
		}
	}	
function Supprimer_conflit(id_user,code)
	{
	rep = confirm("Confirmer la suppression?");
	if(rep)
		{
		document.frmPlanification.action="../principal.php?param=supprimer_conflit&code_planification="+code+"&id_user="+id_user;
		document.frmPlanification.submit();
		}
	}	
function Afficher_mission(id_user,code,suivant)	
	{
	document.frmPlanification.code_mission.value=code;
	
	document.frmPlanification.action  = "index.php?id_user="+id_user+"&param="+suivant; 
	document.frmPlanification.methode = "post";
	document.frmPlanification.submit();
	}
function Afficher_employer(id_user,code,nom,suivant)	
	{
	document.frmPlanification.code_emp.value=code;
	document.frmPlanification.nom_emp.value=nom;
	
	document.frmPlanification.action  = "index.php?id_user="+id_user+"&param="+suivant; 
	document.frmPlanification.methode = "post";
	document.frmPlanification.submit();
	}	
function Onglet(code,id_user)
	{
	document.frmPlanification.onglet.value = code;
	document.frmPlanification.action = "index.php?id_user="+id_user+"&param=1";
	document.frmPlanification.submit();
	}
function Onglet2(code,id_user)
	{
	document.frmPlanification.onglet.value = code;
	document.frmPlanification.action = "index.php?id_user="+id_user+"&param=2";
	document.frmPlanification.submit();
	}	
function Onglet_parametre(code,id_user,param)
	{
	document.frmPlanification.onglet.value = code;
	document.frmPlanification.action = "index.php?id_user="+id_user+"&param="+param;
	document.frmPlanification.submit();
	}	
function Activier_checkbox(code)
	{
	if(document.frmPlanification.elements["droit"+code].checked)
		action = false;
	else
		action = true;
		
	if(code==1)		//	Module Planification
		{	
		if(!document.frmPlanification.elements["droit"+code].checked)
			{
			for(i=2;i<=12;i++)
				{
				document.frmPlanification.elements["droit"+i].checked = !action;	
				document.frmPlanification.elements["droit"+i].disabled = action;
				}
			}
		else
			{
			document.frmPlanification.elements["droit2"].disabled = action;
			document.frmPlanification.elements["droit3"].disabled = action;
			document.frmPlanification.elements["droit5"].disabled = action;
			document.frmPlanification.elements["droit7"].disabled = action;
			document.frmPlanification.elements["droit9"].disabled = action;
			document.frmPlanification.elements["droit10"].disabled = action;
			}
		}
	else if(code==3)	//	Consulter les Planifications par client
		{
		document.frmPlanification.elements["droit4"].disabled = action;
		
		if(!document.frmPlanification.elements["droit"+code].checked)
			{
			document.frmPlanification.elements["droit4"].checked = !action;
			}
		}
	else if(code==5)	//	Consulter les Planifications par mission
		{
		document.frmPlanification.elements["droit6"].disabled = action;
		
		if(!document.frmPlanification.elements["droit"+code].checked)
			{
			document.frmPlanification.elements["droit6"].checked = !action;
			}
		}
	else if(code==7)	//	Consulter les Planifications par collaborateur
		{
		document.frmPlanification.elements["droit8"].disabled = action;
		
		if(!document.frmPlanification.elements["droit"+code].checked)
			{
			document.frmPlanification.elements["droit8"].checked = !action;
			}
		}	
	else if(code==9)	//	Consulter le calendrier mensuel
		{
		document.frmPlanification.elements["droit11"].disabled = action;
		document.frmPlanification.elements["droit12"].disabled = action;
		
		if(!document.frmPlanification.elements["droit"+code].checked)
			{
			document.frmPlanification.elements["droit11"].checked = !action;
			document.frmPlanification.elements["droit12"].checked = !action;
			}
		}		
	else if(code==13)	//	Module timesheet
		{
		for(i=14;i<=26;i++)
			{
			document.frmPlanification.elements["droit"+i].disabled = action;
			}
		for(i=56;i<=59;i++)
			{
			document.frmPlanification.elements["droit"+i].disabled = action;
			}	
		document.frmPlanification.elements["droit66"].disabled = action;
		
		if(!document.frmPlanification.elements["droit"+code].checked)
			for(i=14;i<=26;i++)
				{
				document.frmPlanification.elements["droit"+i].checked = !action;
				}
		if(!document.frmPlanification.elements["droit"+code].checked)
			{
			for(i=56;i<=59;i++)
				{
				document.frmPlanification.elements["droit"+i].checked = !action;
				}		
			document.frmPlanification.elements["droit66"].checked = !action;	
			}
		}
	else if(code==60)	//	Module rapports
		{
		for(i=61;i<=65;i++)
			{
			document.frmPlanification.elements["droit"+i].disabled = action;
			}
		for(i=61;i<=65;i++)
			{
			document.frmPlanification.elements["droit"+i].disabled = action;
			}
		}
	else if(code==27)	//	Module administration
		{	
		if(!document.frmPlanification.elements["droit"+code].checked)
			{
			for(i=28;i<=55;i++)
				{
				document.frmPlanification.elements["droit"+i].checked = !action;	
				document.frmPlanification.elements["droit"+i].disabled = action;
				}
			}
		else
			{
			document.frmPlanification.elements["droit28"].disabled = action;
			document.frmPlanification.elements["droit32"].disabled = action;
			document.frmPlanification.elements["droit36"].disabled = action;
			document.frmPlanification.elements["droit40"].disabled = action;
			document.frmPlanification.elements["droit44"].disabled = action;
			document.frmPlanification.elements["droit48"].disabled = action;
			document.frmPlanification.elements["droit52"].disabled = action;
			}
		}
	else if(code==28)	//	Consulter les Planifications par collaborateur
		{
		document.frmPlanification.elements["droit29"].disabled = action;
		document.frmPlanification.elements["droit30"].disabled = action;
		document.frmPlanification.elements["droit31"].disabled = action;
		
		if(!document.frmPlanification.elements["droit"+code].checked)
			{
			document.frmPlanification.elements["droit29"].checked = !action;
			document.frmPlanification.elements["droit30"].checked = !action;	
			document.frmPlanification.elements["droit31"].checked = !action;	
			}
		}	
	else if(code==32)	//	Consulter les Planifications par collaborateur
		{
		document.frmPlanification.elements["droit33"].disabled = action;
		document.frmPlanification.elements["droit34"].disabled = action;
		document.frmPlanification.elements["droit35"].disabled = action;
		
		if(!document.frmPlanification.elements["droit"+code].checked)
			{
			document.frmPlanification.elements["droit33"].checked = !action;
			document.frmPlanification.elements["droit34"].checked = !action;	
			document.frmPlanification.elements["droit35"].checked = !action;	
			}
		}		
	else if(code==36)	//	Consulter les Planifications par collaborateur
		{
		document.frmPlanification.elements["droit37"].disabled = action;
		document.frmPlanification.elements["droit38"].disabled = action;
		document.frmPlanification.elements["droit39"].disabled = action;
		
		if(!document.frmPlanification.elements["droit"+code].checked)
			{
			document.frmPlanification.elements["droit37"].checked = !action;
			document.frmPlanification.elements["droit38"].checked = !action;	
			document.frmPlanification.elements["droit39"].checked = !action;	
			}
		}		
	else if(code==40)	//	Consulter les Planifications par collaborateur
		{
		document.frmPlanification.elements["droit41"].disabled = action;
		document.frmPlanification.elements["droit42"].disabled = action;
		document.frmPlanification.elements["droit43"].disabled = action;
		
		if(!document.frmPlanification.elements["droit"+code].checked)
			{
			document.frmPlanification.elements["droit41"].checked = !action;
			document.frmPlanification.elements["droit42"].checked = !action;	
			document.frmPlanification.elements["droit43"].checked = !action;	
			}
		}		
	else if(code==44)	//	Consulter les Planifications par collaborateur
		{
		document.frmPlanification.elements["droit45"].disabled = action;
		document.frmPlanification.elements["droit46"].disabled = action;
		document.frmPlanification.elements["droit47"].disabled = action;
		
		if(!document.frmPlanification.elements["droit"+code].checked)
			{
			document.frmPlanification.elements["droit45"].checked = !action;
			document.frmPlanification.elements["droit46"].checked = !action;	
			document.frmPlanification.elements["droit47"].checked = !action;	
			}
		}		
	else if(code==48)	//	Consulter les Planifications par collaborateur
		{
		document.frmPlanification.elements["droit49"].disabled = action;
		document.frmPlanification.elements["droit50"].disabled = action;
		document.frmPlanification.elements["droit51"].disabled = action;
		
		if(!document.frmPlanification.elements["droit"+code].checked)
			{
			document.frmPlanification.elements["droit49"].checked = !action;
			document.frmPlanification.elements["droit50"].checked = !action;	
			document.frmPlanification.elements["droit51"].checked = !action;	
			}
		}		
	else if(code==52)	//	Consulter les Planifications par collaborateur
		{
		document.frmPlanification.elements["droit53"].disabled = action;
		document.frmPlanification.elements["droit54"].disabled = action;
		document.frmPlanification.elements["droit55"].disabled = action;
		
		if(!document.frmPlanification.elements["droit"+code].checked)
			{
			document.frmPlanification.elements["droit53"].checked = !action;
			document.frmPlanification.elements["droit54"].checked = !action;	
			document.frmPlanification.elements["droit55"].checked = !action;	
			}
		}		
	}
function Selection(var1,var2)
	{
	if(var1==1)
		{
		action = true;
		if(var2==1)	
			{
			for(i=1;i<=12;i++)
				{
				document.frmPlanification.elements["droit"+i].disabled = !action;
				document.frmPlanification.elements["droit"+i].checked = action;			
				}	
			}
		else 
			{
			document.frmPlanification.elements["droit1"].checked = !action;
			for(i=2;i<=12;i++)
				{
				document.frmPlanification.elements["droit"+i].disabled = action;
				document.frmPlanification.elements["droit"+i].checked = !action;			
				}	
			}	
		}
	else if(var1==2)
		{
		action = true;
		if(var2==1)	
			{
			for(i=13;i<=26;i++)
				{
				document.frmPlanification.elements["droit"+i].disabled = !action;
				document.frmPlanification.elements["droit"+i].checked = action;			
				}	
			for(i=56;i<=59;i++)
				{
				document.frmPlanification.elements["droit"+i].disabled = !action;
				document.frmPlanification.elements["droit"+i].checked = action;			
				}		
			document.frmPlanification.elements["droit66"].disabled = !action;
			document.frmPlanification.elements["droit66"].checked = action;		
			}
		else 
			{
			document.frmPlanification.elements["droit13"].checked = !action;
			for(i=14;i<=26;i++)
				{
				document.frmPlanification.elements["droit"+i].disabled = action;
				document.frmPlanification.elements["droit"+i].checked = !action;			
				}
			document.frmPlanification.elements["droit13"].checked = !action;
			for(i=56;i<=59;i++)
				{
				document.frmPlanification.elements["droit"+i].disabled = action;
				document.frmPlanification.elements["droit"+i].checked = !action;			
				}	
			document.frmPlanification.elements["droit66"].disabled = action;
			document.frmPlanification.elements["droit66"].checked = !action;		
			}	
		}
	else if(var1==3)
		{
		action = true;
		if(var2==1)	
			{
			for(i=27;i<=55;i++)
				{
				document.frmPlanification.elements["droit"+i].disabled = !action;
				document.frmPlanification.elements["droit"+i].checked = action;			
				}	
			}
		else 
			{
			document.frmPlanification.elements["droit27"].checked = !action;
			for(i=28;i<=55;i++)
				{
				document.frmPlanification.elements["droit"+i].disabled = action;
				document.frmPlanification.elements["droit"+i].checked = !action;			
				}	
			}	
		}
	else if(var1==4)
		{
		action = true;
		if(var2==1)	
			{
			for(i=60;i<=65;i++)
				{
				document.frmPlanification.elements["droit"+i].disabled = !action;
				document.frmPlanification.elements["droit"+i].checked = action;			
				}		
			}
		else 
			{
			document.frmPlanification.elements["droit60"].checked = !action;
			for(i=61;i<=65;i++)
				{
				document.frmPlanification.elements["droit"+i].disabled = action;
				document.frmPlanification.elements["droit"+i].checked = !action;			
				}	
			}	
		}	
	}
function Choix(id_user,i)
	{
	if(document.frmPlanification.elements["grade"+i].value==1)
		document.frmPlanification.elements["grade"+i].value=0;
	else
		document.frmPlanification.elements["grade"+i].value=1;
		
	document.frmPlanification.action = "index.php?id_user="+id_user+"&param=2";	
	document.frmPlanification.submit();
	}
function Pop2()
	{
	if(document.frmPlanification.date1.value=='')
		alert('Veuillez choisir la date de debut');
	else 
		window.open('../pop2.php?frm=frmPlanification&ch=date2&date1='+document.frmPlanification.date1.value,'frmPlanification','width=350,height=180,scrollbars=0,resizable=yes,status=yes').focus();	
	}	
function Incrimenter_tab(var1,var2)
	{
	if(var1=="nbr_col")
		{	
		if(var2=='add')		
			{
			if(parseInt(document.frmPlanification.elements[var1].value)<6)	
				document.frmPlanification.elements[var1].value = parseInt(document.frmPlanification.elements[var1].value) + 1; 	
			else
				document.frmPlanification.elements[var1].value = parseInt(document.frmPlanification.elements[var1].value) + 6; 	
			}
		else
			{
			if(parseInt(document.frmPlanification.elements[var1].value)>6)		
				document.frmPlanification.elements[var1].value = parseInt(document.frmPlanification.elements[var1].value) - 6;
			else if(parseInt(document.frmPlanification.elements[var1].value)>1)		
				document.frmPlanification.elements[var1].value = parseInt(document.frmPlanification.elements[var1].value) - 1;
			}
		}
	else
		{
		if(var2=='add')		
			document.frmPlanification.elements[var1].value++; 	
		else
			document.frmPlanification.elements[var1].value--;	
		}
	document.frmPlanification.submit();	
	}
function PopUp_planification(frm,ch1,ch2,ch3,ch4,recharger)
	{
	var fichier = '../listes/PopUp_planification.php?frm='+frm+'&ch1='+ch1+'&ch2='+ch2+'&ch3='+ch3+'&ch4='+ch4+'&recharger='+recharger;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=500, height=200";	
	window.open(fichier,"liste",config).focus();	
	}
function Valider_planiing(nbr,nbr_col,nbr_lig)
	{
	// verification des dates
	pass0 = true;	
	for(i=0;i<nbr_col;i++)
		{
		if(document.frmPlanification.elements["date_planification"+i].value=="")
			pass0=false;
		}
		
	//	verification des missions
	pass1 = true;	
	for(i=0;i<nbr;i++)
		{
		if(document.frmPlanification.elements["code_mission"+i].value=="")
			pass1=false;
		}
	
	//	verification des motifs
	pass2 = true;	
	for(i=0;i<nbr;i++)
		{
		if(document.frmPlanification.elements["code_motif"+i].value=="")
			pass2=false;
		}
		
	//	verification des collaborateurs
	pass3 = true;	
	for(i=0;i<=nbr_lig;i++)
		{
		if(document.frmPlanification.elements["code_emp"+i].value=="")
			pass3=false;
		}	
	
	if(!pass0)
		{
		alert("Veuillez saisir toutes les dates");	
		}
	else if(!pass1)
		{
		alert("Veuillez saisir toutes les missions");	
		}
	else if(!pass2)
		{
		alert("Veuillez saisir tous les motifs");	
		}
	else if(!pass3)
		{
		alert("Veuillez saisir tous les collaborateurs");	
		}	
	else
		{
		document.frmPlanification.action = "../principal.php?param=ajouter_planification2";
		document.frmPlanification.methode="POST";
		document.frmPlanification.submit();
		}
	}
function Reset_planification(k,cpt,nbr_col)
	{
	document.frmPlanification.elements["code_emp"+k].value = "";
	document.frmPlanification.elements["nom_emp"+k].value = "";

	for(i=cpt;i<(parseInt(cpt)+parseInt(nbr_col));i++)
		{
		document.frmPlanification.elements["facturable"+i].value = "1";
		if(document.frmPlanification.elements["code_motif"+i].value != "*")
			document.frmPlanification.elements["code_motif"+i].value = "";
		if(document.frmPlanification.elements["libelle_motif"+i].value != "*")
			document.frmPlanification.elements["libelle_motif"+i].value = "";	
		if(document.frmPlanification.elements["code_mission"+i].value != "*")
			document.frmPlanification.elements["code_mission"+i].value = "";		
		document.frmPlanification.elements["nbr_heures"+i].value = "9";	
		}
	}
function Valider_transfert(nbr)
	{
	var liste_codes = "";
	var liste_noms = "";
	for(i=0;i<nbr;i++)
		{
		if(document.frmPlanification.elements["checkbox"+i].checked)
			{
			liste_codes += document.frmPlanification.elements["checkbox"+i].value+";";
			liste_noms += document.frmPlanification.elements["nom"+i].value+";";
			}
		}
	window.opener.document.frmPlanification.liste_codes.value = liste_codes;
	window.opener.document.frmPlanification.liste_noms.value = liste_noms;
	window.opener.document.frmPlanification.submit();
	window.close();
	}
function Valider_transfert_missions(nbr)
	{
	var liste_codes = "";
	for(i=0;i<nbr;i++)
		{
		if(document.frmPlanification.elements["checkbox"+i].checked)
			{
			liste_codes += document.frmPlanification.elements["checkbox"+i].value+";";
			}
		}
	
	window.opener.document.frmPlanification.liste_codes_missions.value = liste_codes;
	window.opener.document.frmPlanification.submit();
	window.close();
	}
function Valider_transfert_departement(nbr)
	{
	var liste_codes = "";
	var liste_noms = "";
	for(i=0;i<nbr;i++)
		{
		if(document.frmPlanification.elements["checkbox"+i].checked)
			{
			liste_codes += document.frmPlanification.elements["checkbox"+i].value+";";
			liste_noms += document.frmPlanification.elements["nom"+i].value+";";
			}
		}
	window.opener.document.frmPlanification.liste_code_departement.value = liste_codes;
	window.opener.document.frmPlanification.liste_nom_departement.value = liste_noms;
	window.opener.document.frmPlanification.submit();
	window.close();
	}
function Valider_transfert_client(nbr)
	{
	var liste_codes = "";
	var liste_noms = "";
	for(i=0;i<nbr;i++)
		{
		if(document.frmPlanification.elements["checkbox"+i].checked)
			{
			liste_codes += document.frmPlanification.elements["checkbox"+i].value+";";
			liste_noms += document.frmPlanification.elements["nom"+i].value+";";
			}
		}
	window.opener.document.frmPlanification.liste_code_client.value = liste_codes;
	window.opener.document.frmPlanification.liste_nom_client.value = liste_noms;
	window.opener.document.frmPlanification.submit();
	window.close();
	}	
function Fixe_barre(tableau)
	{
	if(tableau.style.position=="fixed")
		tableau.style.position="absolute";
	else
		tableau.style.position="fixed";
	}
function Imprimer_planning_client(code_client)
	{
	var fichier = '../impression/index.php?param=1&code_client='+code_client;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=1200, height=800, left=50, top=50";	
	window.open(fichier,"liste",config).focus();	
	}
function Imprimer_planning_mission(code_mission)
	{
	var fichier = '../impression/index.php?param=2&code_mission='+code_mission;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=1200, height=800, left=50, top=50";	
	window.open(fichier,"liste",config).focus();	
	}
function Imprimer_planning_emp(code_emp,nom_emp,date1,date2)
	{
	var fichier = '../impression/index.php?param=3&date1='+date1+'&date2='+date2+'&code_emp='+code_emp+'&nom_emp='+nom_emp;	
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=1200, height=800, left=50, top=50";	
	window.open(fichier,"liste",config).focus();	
	}	
function Imprimer_planning_mensuel(option_affichage,annee,mois)	
	{
	var fichier = '../impression/index.php?param=4&option_affichage='+option_affichage+'&annee='+annee+'&mois='+mois;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=1200, height=800, left=50, top=50";	
	window.open(fichier,"liste",config).focus();	
	}	
function Imprimer_planning_mensuel2(annee,mois)
	{
	var fichier = '../impression/index.php?param=5&annee='+annee+'&mois='+mois;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=1200, height=800, left=50, top=50";	
	window.open(fichier,"liste",config).focus();		
	}
function Imprimer_planning_mensuel3(date1,date2)
	{
	var fichier = '../impression/index.php?param=6&date1='+date1+'&date2='+date2;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=1200, height=800, left=50, top=50";	
	window.open(fichier,"liste",config).focus();		
	}	
function Imprimer_conflits(date1,date2,rech_grade,liste_codes,liste_noms)
	{
	var fichier = '../impression/index.php?param=7&date1='+date1+'&date2='+date2+'&rech_grade='+rech_grade+'&liste_codes='+liste_codes+'&liste_noms='+liste_noms;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=1200, height=800, left=50, top=50";	
	window.open(fichier,"liste",config).focus();		
	}
function Imprimer_non_affectes(date1,date2,rech_grade,liste_codes)
	{
	var fichier = '../impression/index.php?param=8&date1='+date1+'&date2='+date2+'&rech_grade='+rech_grade+'&liste_codes='+liste_codes;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=1200, height=800, left=50, top=50";	
	window.open(fichier,"liste",config).focus();		
	}
function Imprimer_anomalies(date1,date2,rech_grade,liste_codes)
	{
	var fichier = '../impression/index.php?param=9&date1='+date1+'&date2='+date2+'&rech_grade='+rech_grade+'&liste_codes='+liste_codes;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=1200, height=800, left=50, top=50";	
	window.open(fichier,"liste",config).focus();		
	}	
function Imprimer_volume_horaire1()
	{
	var fichier = '../impression/index.php?param=10';
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=1200, height=800, left=50, top=50";	
	window.open(fichier,"liste",config).focus();		
	}
function Imprimer_volume_horaire1_2(liste_codes_missions,liste_codes)
	{
	var fichier = '../impression/index.php?param=11&liste_codes_missions='+liste_codes_missions+'&liste_codes='+liste_codes;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=1200, height=800, left=50, top=50";	
	window.open(fichier,"liste",config).focus();		
	}
function Imprimer_volume_horaire1_3(liste_code_departement,liste_nom_departement,liste_codes)
	{
	var fichier = '../impression/index.php?param=12&liste_code_departement='+liste_code_departement+'&liste_nom_departement='+liste_nom_departement+'&liste_codes='+liste_codes;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=1200, height=800, left=50, top=50";	
	window.open(fichier,"liste",config).focus();		
	}
function Imprimer_volume_horaire1_4(liste_code_client,liste_nom_client,liste_codes)
	{
	var fichier = '../impression/index.php?param=13&liste_code_client='+liste_code_client+'&liste_nom_client='+liste_nom_client+'&liste_codes='+liste_codes;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=1200, height=800, left=50, top=50";	
	window.open(fichier,"liste",config).focus();		
	}	
function Imprimer_volume_horaire1_5(liste_codes_missions,liste_code_departement,liste_nom_departement)
	{
	var fichier = '../impression/index.php?param=14&liste_codes_missions='+liste_codes_missions+'&liste_code_departement='+liste_code_departement+'&liste_nom_departement='+liste_nom_departement;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=1200, height=800, left=50, top=50";	
	window.open(fichier,"liste",config).focus();		
	}
function Imprimer_volume_horaire1_6(liste_code_departement,liste_nom_departement,liste_code_client,liste_nom_client)
	{
	var fichier = '../impression/index.php?param=15&liste_code_departement='+liste_code_departement+'&liste_nom_departement='+liste_nom_departement+'&liste_code_client='+liste_code_client+'&liste_nom_client='+liste_nom_client;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=1200, height=800, left=50, top=50";	
	window.open(fichier,"liste",config).focus();		
	}	
function Imprimer_volume_horaire2()
	{
	var fichier = '../impression/index.php?param=16';
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=1200, height=800, left=50, top=50";	
	window.open(fichier,"liste",config).focus();		
	}
function Imprimer_volume_horaire2_2(liste_codes_missions,liste_codes)
	{
	var fichier = '../impression/index.php?param=17&liste_codes_missions='+liste_codes_missions+'&liste_codes='+liste_codes;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=1200, height=800, left=50, top=50";	
	window.open(fichier,"liste",config).focus();		
	}
function Imprimer_volume_horaire2_3(liste_code_departement,liste_nom_departement,liste_codes)
	{
	var fichier = '../impression/index.php?param=18&liste_code_departement='+liste_code_departement+'&liste_nom_departement='+liste_nom_departement+'&liste_codes='+liste_codes;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=1200, height=800, left=50, top=50";	
	window.open(fichier,"liste",config).focus();		
	}
function Imprimer_volume_horaire2_4(liste_code_client,liste_nom_client,liste_codes)
	{
	var fichier = '../impression/index.php?param=19&liste_code_client='+liste_code_client+'&liste_nom_client='+liste_nom_client+'&liste_codes='+liste_codes;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=1200, height=800, left=50, top=50";	
	window.open(fichier,"liste",config).focus();		
	}	
function Imprimer_volume_horaire2_5(liste_codes_missions,liste_code_departement,liste_nom_departement)
	{
	var fichier = '../impression/index.php?param=20&liste_codes_missions='+liste_codes_missions+'&liste_code_departement='+liste_code_departement+'&liste_nom_departement='+liste_nom_departement;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=1200, height=800, left=50, top=50";	
	window.open(fichier,"liste",config).focus();		
	}
function Imprimer_volume_horaire2_6(liste_code_departement,liste_nom_departement,liste_code_client,liste_nom_client)
	{
	var fichier = '../impression/index.php?param=21&liste_code_departement='+liste_code_departement+'&liste_nom_departement='+liste_nom_departement+'&liste_code_client='+liste_code_client+'&liste_nom_client='+liste_nom_client;
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=1200, height=800, left=50, top=50";	
	window.open(fichier,"liste",config).focus();		
	}		
function Valider_non_affectes(id_user)
	{
	if(document.frmPlanification.date1.value=="")
		{
		alert("La date de début et obligatoire!");
		document.frmPlanification.date1.focus();
		}
	else if(document.frmPlanification.date2.value=="")
		{
		alert("La date de fin et obligatoire!");
		document.frmPlanification.date2.focus();
		}	
	else
		{
		document.frmPlanification.action='index.php?id_user='+id_user+'&param=6&valider=valider';
		document.frmPlanification.submit();	
		}
	}
function boutton_incrementer(code)
	{
	if(code=="+")	
		document.frm.nbr.value = parseInt(document.frm.nbr.value)+1;
	else
		document.frm.nbr.value = parseInt(document.frm.nbr.value)-1;
		
	document.frm.action = "liste_rib.php";	
	document.frm.methode = "post";
	document.frm.submit();	
	}		