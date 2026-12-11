<?php //@session_start();
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$dateacc1 =date("Ymd");
$cod=$_REQUEST['cod'];
?>
<head>
<title>Ouverture exe</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body>
<?php $mm=$_GET['mag'];
echo 'mm'.$mm;
if ($mag==null)
{
$mag=4610;
//echo 'mag'.$mag;
}
echo 'mag'.$mag;
$req="update exercice set EXECLO = 3 where execod=".$cod;
//echo $req;
$cur= odbc_exec($cnx,$req );
//reste à mettre à jour l'op&eacute;ration !!!!!!!!

if(!$cur)
{
echo 'la requette a echou&eacute;e! <a href="ges_exe.php" class="van">essayer de nouveau</a>';
}
else
{
	$reqverif="select count(*) from STK where STKEXE=".$cod." and magcod=".$mm;
	$curverif= odbc_exec($cnx,$reqverif);
	$verif=odbc_result($curverif,1);
	if($verif==0)
	{
		// la cr&eacute;ation des enregistrements dans STK des articles
		$reqmag="select * from artmag  where magcod=".$mm." order by artcod";
		//echo 'req1'.$reqmag;
		$curmag= odbc_exec($cnx,$reqmag );
		while (odbc_fetch_row($curmag))     
		{
				$codar =odbc_result($curmag,1);
				$requd="select * from art where artcod =".$codar;
				$curud= odbc_exec($cnx,$requd );
				$codud =odbc_result($curud,6);
				$exe1=$cod-1;
				$reqexist="select * from STK where STKEXE=".$exe1." and magcod=".$mm."  and artcod=".$codar;
				$curexist= odbc_exec($cnx,$reqexist);
				$ini=odbc_result($curexist,8);
							
				$reqstk="insert into stk values (".$codar." , ".$mm." , ".$cod." , ".$ini." , '".$dateacc1."' , 0 , 0 , ".$ini." , ".$codud.")";
				//echo 'req'.$reqstk;
				$curstk= odbc_exec($cnx,$reqstk);		
		}
	}
	if($mm==4610)	
	$mag1=4620;
	
	if($mm==4620)	
	$mag1=4630;
	
	if($mm==4630)	
	$mag1=4640;
	
	if($mm==4640)	
	$mag1=4650;
	
	if($mm==4650)	
	$mag1=4660;
	
	if($mm==4660)	
	$mag1=4670;	
	
	if($mm==4670)	
	$mag1=4671;
	
	if($mm==4671)	
	$mag1=4680;
	
	
	if($mm==4680)	
	$mag1=01;	
	
	if($mm==1)	
	$mag1=02;	
	
	if($mm==02)	
	{
		?>
		<script language="javascript">
		window.location = 'ges_exe.php';
		</script>
		<?php }
	else
	{	
		?>
		<script language="javascript">
		alert("mag1 ok ! ");
		window.location = 'ouv_exe.php?cod='+<?php echo $cod;?>+'&mag='+<?php echo $mag1;?>;
		</script>
		<?php }
}	
?>
</body>
</html>