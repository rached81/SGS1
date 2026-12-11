<title>Calandrier</title>
<link href="medianet.css" rel="stylesheet" type="text/css">
<?php function getMicroTime()
{
	$microsecondes=microtime();
	list($micro,$time)=explode(' ',$microsecondes);
	return($micro+$time);
}

$mt_start=getMicroTime();

include("connexion.php");
//Couleurs
$d_bordercolor="#082800";
$d_bgcolor1="#ffffff";
$d_bgcolor2="#EBF0EA";
$selectcolor="#C3D4C0";
//Plus rien à changer


include("c_header.php");
isset($_GET['c_jour'])?$c_jour=$_GET['c_jour']:$c_jour=date("d");
isset($_GET['c_mois'])?$c_mois=$_GET['c_mois']:$c_mois=date("m");
isset($_GET['c_annee'])?$c_annee=$_GET['c_annee']:$c_annee=date("Y");

$dt="<table cellspacing=\"1\" cellpadding=\"0\" border=\"0\" bgcolor=\"$d_bgcolor1\"><tr><td bgcolor=\"$d_bgcolor2\"><table cellspacing=\"0\" cellpadding=\"2\" border=\"0\" bgcolor=\"$d_bgcolor1\">";
$ft="</table></td></tr></table>";
$dt1="<table cellspacing=\"1\" cellpadding=\"1\" border=\"0\" bgcolor=\"$d_bgcolor1\">";
$ft1="</table>";
$dr="<tr class=\"smalltexte\" bgcolor=\"$d_bgcolor1\">";
$dr1="<tr class=\"smalltexte\" bgcolor=\"$d_bgcolor1\">";
$fr="</tr>";
$st="<img src=\"invisible.gif\" width=\"10\" height=\"10\">";

$mois=array("" , "Janvier" , "F&eacute;vrier" , "Mars" , "Avril" , "Mai" , "Juin" , "Juillet" , "Ao&ucirc;t" , "Septembre" , "Octobre" , "Novembre" , "D&eacute;cembre");
$nb_jours=array("",31,28,31,30,31,30,31,31,30,31,30,31);
$jours["Mon"]="Lundi";$jours["Tue"]="Mardi";$jours["Wed"]="Mercredi";$jours["Thu"]="Jeudi";$jours["Fri"]="Vendredi";$jours["Sat"]="Samedi";$jours["Sun"]="Dimanche";


if($c_jour>$nb_jours["$c_mois"])
{$c_jour=$nb_jours["$c_mois"];}
if($c_jour<1 AND isset($c_jour))
{$c_jour=1;}


$c_jour=doubleval($c_jour);
$c_mois=doubleval($c_mois);
$c_annee=doubleval($c_annee);


if(!$c_jour)
{$c_jour=date("d");}
if(!$c_mois)
{$c_mois=date("m");}
if(!$c_annee)
{$c_annee=date("Y");}
$c_jour=round($c_jour);$c_mois=round($c_mois);$c_jour=round($c_jour);

if($c_jour>$nb_jours[$c_mois])
{$c_jour=$c_jour-$nb_jours[$c_mois];$c_mois++;}
if($c_mois>12)
{$c_mois=1;$c_annee++;}

if(($c_annee-2000)%4==0)
{$nb_jours[2]++;}

$temp=mktime(1,1,1,$c_mois,$c_jour,$c_annee);

print("<center>$dt1
$dr<td colspan=\"8\" class=\"txt6\">");
print("</td>$fr
$dr1");

for($index=date("Y")-4;$index<=date("Y")+2;$index++)
{
	print("<td align=\"center\"");
	if($index==$c_annee)
		{
		print("><a href=\"calandrier.php?c_jour=$c_jour&c_mois=$c_mois&c_annee=$index\" class=\"navref\">$index</a></td>");
		}
	else
		{	
		print("><a href=\"calandrier.php?c_jour=$c_jour&c_mois=$c_mois&c_annee=$index\" class=\"nav6\">$index</a></td>");
		}
}

print("<td bgcolor=\"$d_bgcolor1\" rowspan=\"9\" valign=\"top\"><table cellspacing=\"0\" cellpadding=\"0\" border=\"0\">");

for($index=1;$index<=12;$index++)
{
	if($index==$c_mois)
		{
		print("<tr bgcolor=\"$d_bgcolor1\" class=\"smalltexte\">");
		print("<td width=\"70\" ><a href=\"calandrier.php?c_jour=$c_jour&c_mois=$index&c_annee=$c_annee\" class=\"navref\">$mois[$index]</a></td>$fr");
		}
	else
		{
		print($dr1);
		print("<td width=\"70\" ><a href=\"calandrier.php?c_jour=$c_jour&c_mois=$index&c_annee=$c_annee\" class=\"nav6\">$mois[$index]</a></td>$fr");
		}
	
}

print("$ft1</td>$fr
$dr
<td align=\"center\" width=\"65\" class=\"txt5\"><b>Lundi</b></td>
<td align=\"center\" width=\"65\" class=\"txt5\"><b>Mardi</b></td>
<td align=\"center\" width=\"65\" class=\"txt5\"><b>Mercredi</b></td>
<td align=\"center\" width=\"65\" class=\"txt5\"><b>Jeudi</b></td>
<td align=\"center\" width=\"65\" class=\"txt5\"><b>Vendredi</b></td>
<td align=\"center\" width=\"65\" class=\"txt5\"><b>Samedi</b></td>
<td align=\"center\" width=\"65\" class=\"txt5\"><b>Dimanche</b></td>
$fr
$dr1");
for($time=mktime(1,1,1,$c_mois,1,$c_annee);date("D",$time)!="Mon";$time-=86400)
{
	print("<td bgcolor=\"$d_bgcolor1\">&nbsp;</td>");
	
	$pos++;
	$temp++;
}
$pos++;

unset($tjour);
$result=mysql_query("SELECT DISTINCT DAYOFMONTH(date) FROM vince_calendrier WHERE (MONTH(date)='$c_mois' AND YEAR(date)='$c_annee') OR (MONTH(date)='$c_mois' AND repeat='2') OR repeat='1' ORDER BY date DESC");
while($row=mysql_fetch_row($result))
{$tjour[($row[0])]=1;}

for($index=1;$index<=$nb_jours[$c_mois];"")
{
	while($pos<=7 AND $index<=$nb_jours[$c_mois])
	{
		$index<=9?$j='0'.$index:$j=$index;
		$c_mois<=9?$m='0'.$c_mois:$m=$c_mois;
		
		print("<td align=\"center\"");
		if($index==$c_jour)
			{			
			print("><a class=\"navref\" href=\"javascript:Selection('$j/$m/$c_annee');\">$index</a></td>");
			}
		elseif($tjour[$index])
			{
			print(" bgcolor=\"$d_bgcolor1\"");
			print("><a class=\"nav6\" href=\"javascript:Selection('$j/$m/$c_annee');\">$index</a></td>");
			}
		else
			{
			print("><a class=\"nav6\" href=\"javascript:Selection('$j/$m/$c_annee');\">$index</a></td>");
			}
		$index++;
		$pos++;
	}
	
	if($index>$nb_jours[$c_mois])
	{
		while($pos<=7)
		{
			print("<td bgcolor=\"$d_bgcolor1\">&nbsp;</td>");
			$index++;
			$pos++;
		}
	}
	
	$pos=1;
	print("$fr$dr1");
}

print("$fr$ft1");

$c_value=htmlentities($c_value);

ob_end_flush();
?>
<script language="javascript">
function Selection(data)
	{
	window.opener.document.recherche.date.value=data;
	window.close();
	}
</script>