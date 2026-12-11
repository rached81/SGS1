//Supprission des espaces en début et fin de chaîne
function trim (myString)
{
return myString.replace(/^\s+/g,'').replace(/\s+$/g,'')
} 

//Désactiver les touches alphanétiques du clavier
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