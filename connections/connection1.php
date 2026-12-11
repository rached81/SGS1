<link href="medianet.css" rel="stylesheet" type="text/css">
<body  bgcolor="#333333">

<?php
$cnx = odbc_connect('sgsfic','ABO17278','ABO17278');
$req = 'SELECT  * FROM art';
$cur= odbc_exec($cnx,$req );
?>
<center>
<input type="button" value="Ajouter un article" onClick="window.location='ajouter.php'"><br>
<table border="0" class="txtpage">
	<tr>
		<td>Code article</td>		
		<td>Nom</td>
		<td><p>Date creation </p>	    </td>
		<td>Groupe</td>
		<td>Sous groupe </td>
		<td>Stock alert </td>
		<td>Stock securit&eacute;</td>
		
		
	</tr>	
	<tr>
		<td colspan="11"><img src="ligne.gif" width="100%" height="1"></td>
	</tr>
<?php $i=0;
while (odbc_fetch_row($cur))     
{
	$i++;
 	 $v1 =odbc_result($cur,1);
     $v2 =odbc_result($cur,4);
     $v3 =odbc_result($cur,3);
	 $v4 =odbc_result($cur,22);
	 $v5 =odbc_result($cur,23);
	 $v6 =odbc_result($cur,14);
	 $v7 =odbc_result($cur,15);

	 $tot = $v3+$v4+$v5+$v6+$v7+$v8+$v9+$v10;	 
	 echo '
	 <tr>
	 	<td>'.$v1.'</td>		
		<td>'.$v2.'</td>
		<td>'.$v3.'</td>
		<td>'.$v4.'</td>
		<td>'.$v5.'</td>
		<td>'.$v6.'</td>
		<td>'.$v7.'</td>
	
	 if($tot<$v2)	
	 	{
		echo '<td class="txtpage2">'.$tot.'</td>';		
		}
	 else
	 	{
		echo '<td class="txtpage">'.$tot.'</td>';		
		}	
	 echo '<td class="txtpage3">'.$v2.'</td>
	 	<td>
			<a href="javascript:Modifier('.$v1.');"><img src="images/b_modifier.gif" border="0"></a>
			<a href="javascript:Supprimer('.$v1.');"><img src="images/b_supprimer.gif" border="0"></a>			
		</td>
	 </tr>
	 <tr>
		<td colspan="11"><img src="ligne.gif" width="100%" height="1"></td>
	 </tr>';
}
echo '<font class="txtpage">Total : </font><font class="txtpage2">'.$i.'</font><font class="txtpage"> articles</font>';
?>
</table>
</center>
<script language="javascript">
function Supprimer(data)
	{
	window.location='supprimer.php?code='+data;
	}
function Modifier(data)
	{
	window.location='modifier.php?code='+data;
	}
	
</script>