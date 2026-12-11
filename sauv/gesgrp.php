<?php @session_start();?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Gestion des Ressources Humaines - SONEDE</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="suivi/medianet.css" rel="stylesheet" type="text/css">
<style type="text/css">
<!--
.Style1 {
	font-size: 18px;
	font-weight: bold;
	color: #EC7600;
}
-->
</style>
</head>

<body  bgcolor="#F4F7F7"  background="suivi/bg.gif" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
<div align="center">
<table width="778" height="100%" border="0" cellpadding="0" cellspacing="0">
    <tr>
      <td width="4" background="suivi/images/bg_left.gif">&nbsp;</td>
      <td valign="top" bgcolor="#FFFFFF"><div align="center">
          <table width="770" height="100%" border="0" cellpadding="0" cellspacing="0">
            <tr> 
              <td height="26" valign="top"><img src="suivi/images/top.gif" width="770" height="26"></td>
            </tr>
            <tr> 
              <td height="25" valign="top"> <table width="770" border="0" cellpadding="0" cellspacing="0">
                  <tr> 
                    <td width="15"><img src="suivi/images/top_left.gif" width="15" height="25"></td>
                    <td width="564" bgcolor="#ffffff" class="txinfomoins">
					<?php echo '&nbsp;Bienvenue : '.$_SESSION['prenom1'].' '.$_SESSION['nom1'];
					?>
					</td>
                    <td width="176" bgcolor="#ffffff" class="txinfomoins">&nbsp;</td>
                    <td width="15"><img src="suivi/images/top_right.gif" width="15" height="25"></td>
                  </tr>
                </table></td>
            </tr>            
            <tr> 
              <td height="200"><table width="770" height="200" border="0" cellpadding="0" cellspacing="0">
                  <tr> 
                    <td width="15" valign="top" background="suivi/images/bg_b_left.gif"><img src="suivi/images/top_left3.gif" width="15" height="19"></td>
                    <td height="200">
<div align="center">
<img src="suivi/images/contact3.jpg" width="740" height="200">
</div>
                      </td>
                    <td width="15" valign="top" background="suivi/images/bg_b_right.gif"><img src="suivi/images/top_right3.gif" width="15" height="19"></td>
                  </tr>
                </table></td>
            </tr>
            <tr>
              <td valign="top">
<table width="770" border="0" cellpadding="0" cellspacing="0">
                  <tr> 
                    <td width="16" rowspan="8" valign="top" background="suivi/images/bg_b_left.gif">&nbsp;</td>
                    <td width="739" height="2" align="center" valign="middle" background="suivi/bg_recherche.gif"></td>
                    <td width="15" rowspan="8" valign="top" background="suivi/images/bg_b_right.gif">&nbsp;</td>
                  </tr>
                  <tr>
                    <td height="16" valign="top" align="center"><span class="Style1">GESTION DES GROUPES </span></td>

                  </tr>
                  <tr>
                    <td height="145" valign="top">
						<table border="1" width="739" class="txtpage" height="467" cellspacing="0" cellpadding="0">							
							<tr>
								<td valign="middle">
								<!-- debut code decomposition en pages de 10 lignes -->
								

<?php
$cnx = odbc_connect('sgsfic','ABO17278','ABO17278');
$req = 'SELECT  * FROM grp';
$cur= odbc_exec($cnx,$req );
?>

								<!-- fin decomposition en pages de 10 lignes -->
								<br>
								<table>
									<tr>
										<td>Code groupe</td>		
										<td>Nom</td>
										<td>Date creation</td>
										<td>Date de mise à jour</td>
										<td>Etat</td>
										</tr>
										
								
								</table>
								</td>
							</tr>													
							<tr>
								<td background="suivi/images/entete2.png" height="20"></td>
							</tr>
					  </table>						
					</td>
                  </tr>                         
                </table></td> </tr>
<tr> <td height="40"><img src="suivi/images/bottom2.gif" width="770" height="40"></td> </tr>
          </table>
        </div></td>
      <td width="4" background="suivi/images/bg_right.gif">&nbsp;</td>
    </tr>
  </table>
</div><table align="center">
<tr>
<td>&nbsp;</td></tr>
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>
</html>
<script language="javascript">
function Valider()
	{
	if(document.employe.matricule.value=="")
		{
		alert('Le champ MATRICULE est obligatoire');
		document.employe.matricule.focus();
		}
	else if(document.employe.service.value=="")
		{
		alert('Le champ SERVICE est obligatoire');
		document.employe.service.focus();
		}	
	else if(document.employe.le_nom.value=="")
		{
		alert('Le champ NOM est obligatoire');
		document.employe.le_nom.focus();
		}
	else if(document.employe.le_prenom.value=="")
		{
		alert('Le champ PRENOM est obligatoire');
		document.employe.le_prenom.focus();
		}		
	else
		{	
		document.employe.submit();
		}
	}
</script>