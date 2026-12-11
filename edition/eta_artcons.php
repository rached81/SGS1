<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$choix = 0;
if (!empty($_GET['grp']))
    $grp = $_GET['grp'];
else
    $grp = '';
if (!empty($_GET['sgrp']))
    $sgrp = $_GET['sgrp'];
else
    $sgrp = '';
?>
<head>
    <title>D&eacute;tail des articles</title>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <!-- -----  la feuille de style  ------ -->
    <link href="../css/mm_style.css" rel="stylesheet" type="text/css">

    <script language="Javascript">

        function JSAnnuler() {
            window.location = 'eta_artcons.php';
        }
        function JSRetour() {
            window.location = 'eta_art.php';
        }
        function JSsougroupe() {
            var grp = document.ajout.grp.value;

            window.location = 'eta_artcons.php?grp=' + grp;
        }
    </script>
</head>
<body background="../images/sigle.gif">
    <form name="ajout" action="" method="post">
        <table align="center" width="100%"><tr><td colspan="5"> <div align="center" class="Titre_bleu">
                        <p>D&eacute;tail des articles </p>
                        <p>&nbsp;</p>
                    </div></td></tr>
            <tr><td colspan="5" align="center">

                    <table width="70%" border="1" align="center" cellpadding="1" cellspacing="0" >
                        <tr><td>
                                <table width="100%">
                                    <td width="19%"><span class="Libelle">Groupe :</span> </td>
                                    <td width="30%"><select name="grp" onChange="javascript:JSsougroupe();"/>
                                    <option value=""/>  
                                    <?php
                                    //echo $datesys;
                                    $numarticle = array();   //tableau du code article
                                    $req = "select * from grp where ETATCOD = 1 order by grpcod";
                                    $cur = odbc_exec($cnx, $req);
                                    while (odbc_fetch_row($cur)) {
                                        $codg = odbc_result($cur, 1);
                                        $nomg = odbc_result($cur, 2);
                                        $dcrg = odbc_result($cur, 3);
                                        if ($codg == $grp) {
                                            $grpparc = odbc_result($cur, 7);
                                            echo "<option value=\"{$codg}\" selected=\"selected\">" . $codg . " - " . $nomg . "</option>";
                                        } else
                                            echo "<option value=\"{$codg}\">" . $codg . " - " . $nomg . "</option>";
                                    }
                                    ?>	</td>    
                            <td width="21%"><span class="Libelle">Sous groupe :</span></td>
                            <td width="30%"><select name="sgrp"/>
                        <option value=""/>  
                        <?php
                        if ($grp != null) {
                            $numarticle[2] = $grp % 10;
                            $numarticle[1] = ($grp - $numarticle[2]) / 10;
                            $reqsgrp = "select * from sgrp where grpcod =" . $grp . " order by sgrcod";
                            $curs = odbc_exec($cnx, $reqsgrp);
                            while (odbc_fetch_row($curs)) {
                                $cods = odbc_result($curs, 1);
                                $noms = odbc_result($curs, 2);
                                $dcrs = odbc_result($curs, 3);
                                if ($sgrp == $cods)
                                    echo "<option value=\"{$cods}\" selected=\"selected\">" . $cods . " - " . $noms . "</option>";
                                else
                                    echo "<option value=\"{$cods}\">" . $cods . " - " . $noms . "</option>";
                            }
                        }
                        echo "</td></tr>";
//echo $reqsgrp;
                        ?></table></td></tr>
        </table>
        <tr>
            <td width="20%">&nbsp;</td>
            <td><input type="submit" name="consult" value="Consulter"/></td>
            <td><input type="button" name="annuler" value="Annuler"  onClick="Javascript:JSAnnuler();"/></td>
            <td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
            <td width="20%">&nbsp;</td>
        </tr></table>
    </font>
</form>

<?php
$back_color3 = "#E1E1E1";
$back_color4 = "#F2F2F2";
$bgcolor = $back_color4;

if (isset($_POST['consult'])) {
    $grp = $_POST["grp"];
    $sgrp = $_POST["sgrp"];
    $const = array();
    if (empty($grp)) {
        ?>
        <script language="JavaScript">
            alert("Veuillez choisir le groupe des artciles � consulter ");
        </script>
        <?php
    } else {
        if (empty($sgrp))
            $choix1 = "";
        else
            $choix1 = " and sgrcod =" . $sgrp;

        $reqnb = "select count(*) from art  where etatcod <> 3 and grpcod =" . $grp . $choix1;
        //echo $reqnb;
        $curnb = odbc_exec($cnx, $reqnb);
        $nbart = odbc_result($curnb, 1);

        echo 'Nobre d article actif =' . $nbart;

        if ($nbart > 0) {
            echo'<table border="1" align="center" cellpadding="1" cellspacing="0" width="90%" ><tr><td width="100%"><table border=0 width="100%">';
            echo'<tr align="center">
		<td width="7%"><span class="Libelle">Code</span></td>
		<td width="7%"><span class="Libelle">Etat</span></td>
		<td width="30%"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
		<td width="10%"><span class="Libelle">Date de cr&eacute;ation</span></td>
		<td width="7%"><span class="Libelle">U.D</span></td>
		<td width="35%"><span class="Libelle">Libelle</span></td>
		
		<td><span class="Libelle">Qt&eacute; Consomm&eacute;e</span></td>';

            echo '</tr>';
            $reqart = "select * from art  where etatcod <> 3 and grpcod =" . $grp . $choix1 . " order by artcod";
            //echo $reqart;
            $curart = odbc_exec($cnx, $reqart);
            $i = 1;
            while (odbc_fetch_row($curart)) {
                $codar = odbc_result($curart, 1);
                $etatcod = odbc_result($curart, 2);
                $artlib = odbc_result($curart, 24);
                //$artdcr =odbc_result($curart,25);
                $artdcr = substr(odbc_result($curart, 25), 6, 2) . '/' . substr(odbc_result($curart, 25), 4, 2) . '/' . substr(odbc_result($curart, 25), 0, 4);
                $typart = odbc_result($curart, 26);
                $bgcolor == $back_color4 ? $bgcolor = $back_color3 : $bgcolor = $back_color4;
                // libelle de l'etat
                $reqetat = "select etatlib from etat where etatcod=" . $etatcod;
                $curetat = odbc_exec($cnx, $reqetat);
                $etatlib = odbc_result($curetat, 1);
                // libelle du type 
                //echo 'typ'.$typart;
//-------------
               /* switch ($grp) {
                    case 90:
                    case 91:
                    case 92:
                    case 93:
                    case 94:
                    case 95:
                    case 10: $req_qt = "select SUM(STKSORT) from STK where artcod=" . $codar . " and magcod BETWEEN 1 and 2 and stkexe =" . $_SESSION['exe'];
                        break;
                    default : $req_qt = "select SUM(STKSORT) from STK where artcod=" . $codar . " and magcod BETWEEN 4620 and 4690 and stkexe =" . $_SESSION['exe'];
                        break;
                }*/
$req_qt = "select SUM(STKSORT) from STK where artcod=" . $codar . "  and stkexe =" . $_SESSION['exe'];
                $res_qt = odbc_exec($cnx, $req_qt);
                $qt_cons = odbc_result($res_qt, 1);

//-------------

                switch ($typart) {
                    case 1: $typelib = "Organe";
                        break;
                    case 2: $typelib = "Kit";
                        break;
                    case 3: $typelib = "Pièce";
                        break;
                }
                $ct = 1;
                $reqconst = "select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=" . $codar . " and refart.etatcod=1";
                //echo $reqconst;
                $curconst = odbc_exec($cnx, $reqconst);
                $row_Recordsetconst = odbc_fetch_row($curconst);
                if ($row_Recordsetconst != null) {
                    $const[$ct][1] = odbc_result($curconst, 2);
                    $const[$ct][2] = odbc_result($curconst, 3);
                    $ct = $ct + 1;
                    //$tail = odbc_result($curud,4);
                }
                //echo $const[1][1];
                //Fabriquant
                $reqconst1 = "select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=" . $codar . " and refart.etatcod=1";
                //
                $curconst1 = odbc_exec($cnx, $reqconst1);

                while (odbc_fetch_row($curconst1)) {
                    $const[$ct][1] = odbc_result($curconst1, 2);
                    $const[$ct][2] = odbc_result($curconst1, 3);
                    $ct++;
                    //echo $const[$ct][1];
                }
                $nbct = $ct - 1;
                $i +=1;
                echo '<tr bgcolor="' . $bgcolor . '"><td>' . $codar . '</td><td>' . $etatlib . '</td>';
                echo '<td><table>';
                for ($i = 1; $i <= $nbct; $i++) {
                    if ($const[$i][1] != NULL)
                        echo '<tr><td>' . $const[$i][1] . ' : ' . $const[$i][2] . '</td></tr>';
                }
                echo '</table></td>';
                echo '<td>' . $artdcr . '</td><td>' . $typelib . '</td><td>' . $artlib . '</td>';

                echo '<td align="right">' . $qt_cons . '</td>';
                echo '</tr>';
            }
            echo '<tr><td>&nbsp;</td><td>&nbsp;</td><td align="center"><table><tr>';
            //echo '<td rowspan="2"><input type="button" name="annuler1" value="Annuler"  onClick="Javascript:JSAnnuler();"/></td>';
            //echo '<td align="center"><a href="edit_artdet.php?grp='.$grp.'&sgrp='.$sgrp.'" target="_blank">Imprimer</a></td></tr><tr>';
            //echo '<td align="center"><a href="edit_artdet.php?grp='.$grp.'&sgrp='.$sgrp.'"" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></td></tr></table></td><td>&nbsp;</td></tr></table></td></tr></table>';
        }

        else {
            ?>
            <table align="center"><tr><td align="center"><span class="Libelle"> Liste vide !</span></td></tr></table>
                        <?php
                    }
                }
            }
            ?>
</html>