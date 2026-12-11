<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");


$exeacc = date("Y");
$dateacc = date("d/m/Y");
$dateacc1 = date("Ymd");
//$exebc=date("Y");
$code = $_REQUEST['code'];
$exebe = $_REQUEST['exebe'];
$reqbee = "select * from bedame where becod=" . $code . " and beexe=" . $exebe;
$curbee = odbc_exec($cnx, $reqbee);
$becod = odbc_result($curbee, 1);
$beexe = odbc_result($curbee, 2);

$bccod = odbc_result($curbee, 3);
$bcexe = odbc_result($curbee, 4);
$beetat = odbc_result($curbee, 5);
$bedate = substr(odbc_result($curbee, 6), 6, 2) . '/' . substr(odbc_result($curbee, 6), 4, 2) . '/' . substr(odbc_result($curbee, 6), 0, 4);
$bedaterec = substr(odbc_result($curbee, 7), 6, 2) . '/' . substr(odbc_result($curbee, 7), 4, 2) . '/' . substr(odbc_result($curbee, 7), 0, 4);
$typachat = odbc_result($curbee, 9);
$ftr = odbc_result($curbee, 10);
$fdivers = odbc_result($curbee, 11);
$totfrais = odbc_result($curbee, 12);
$numbl = odbc_result($curbee, 13);
$datebl = substr(odbc_result($curbee, 14), 6, 2) . '/' . substr(odbc_result($curbee, 14), 4, 2) . '/' . substr(odbc_result($curbee, 14), 0, 4);
$numfact = odbc_result($curbee, 15);
$datefact = odbc_result($curbee, 16);
$opecod = odbc_result($curbee, 17);
$opeexe = odbc_result($curbee, 18);
$mag = odbc_result($curbee, 19);

$reqmag = "select * from mag where magcod=" . $mag;
$curmag = odbc_exec($cnx, $reqmag);
$maglib = substr(odbc_result($curmag, 2), 0, 35);

$joucod = odbc_result($curbee, 20);
$jouexe = odbc_result($curbee, 21);
$totval = odbc_result($curbee, 22);
$selectopr = "select count(*) from operat where opecod =" . $opecod . " and opeexe=" . $opeexe . " and opetyp='m'";
$curoper = odbc_exec($cnx, $selectopr);
$row_Recordnbopr = odbc_fetch_row($curoper);
$nbopr = odbc_result($curoper, 1);
if ($nbopr == 0)
    $datem = $dateacc;
else {
    $selectopr1 = "select * from operat where opecod =" . $opecod . " and opeexe=" . $opeexe . " and opetyp='m'";
    $curoper1 = odbc_exec($cnx, $selectopr1);
    $row_Recordnbopr1 = odbc_fetch_row($curoper1);
    $date1 = odbc_result($curoper1, 2);
    $datem = substr($date1, 6, 2) . '/' . substr($date1, 4, 2) . '/' . substr($date1, 0, 4);
}
// le bon de commande
$reqbc = "select * from bcdame where bccod=" . $bccod . " and bcexe=" . $bcexe;
$curbc = odbc_exec($cnx, $reqbc);
$frscod = odbc_result($curbc, 9);

$reqnbart = "select count(*) from bedamd where becod=" . $code . " and beexe=" . $exebe;
$curnbart = odbc_exec($cnx, $reqnbart);
$nbart = odbc_result($curnbart, 1);

?>
<head>
    <title>Valorisation BE</title>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <!-- -----  la feuille de style  ------ -->
    <link href="../css/mm_style.css" rel="stylesheet" type="text/css">
    <script language="JavaScript" type="text/JavaScript">
        function JSAnnuler(cod,exe) { 
        //window.location = 'gen_be.php';
        }

        function JSRetour() { 
        window.location='ges_val_sf.php';
        }
        function Supprimer(code,exe)
        {
        resultat = confirm('Voulez-vous vraiment supprimer ce BU ?');
        if(resultat==1)
        {
        // window.location='supp_be.php?code='+code+'&exe='+exe;
        }
        else
        {
        alert('Suppression annul&eacute;e !');
        }
        }

        function JSverif() {
        
        //var cod=document.frm.code.value;
        //var exe=document.frm.exe.value; 
        var nb =document.frm.nbart.value;
        //alert(nb) ;
        var val=0;
        var var1='';
        var var2=0;
        var vall3=0;
        var vall='valtest';
        var vall1='valtottest';
        var vall2='totfr';
        vall3= document.getElementById(vall2).value/1000;

        for(i=1; i<=nb; i++)
        {	
        var1='qtrec'+i;

        var2=document.getElementById(var1).value;
      
        var3='pufact'+i;
        var4=document.getElementById(var3).value;
     


        var5='fodecfact'+i;
        var6=document.getElementById(var5).value;
    

        var7='tvafact'+i;
        var8=document.getElementById(var7).value;
     

        var9='remisefact'+i;
        var10=document.getElementById(var9).value;
       

        tht=var4*var2;
        fod=var4*var6*var2/100;
        tremise=(tht+fod)*var10/100;
        ttva=(tht-tremise+fod) * var8/100;

        val=val+ tht- tremise + ttva + fod;
        //alert('prix'+val);



        }
        //alert (val);
        //alert (vall3);

        val=val + vall3;

        document.getElementById(vall1).value=val;
        document.getElementById(vall).value=val;
        //alert (val);		

        }
    </script>
</head>


<?php
if (isset($_POST['valider'])) {
    $login = $_SESSION['login'];
    $numfact = $_POST['numfact'];
    if (empty($_POST['numfact']))
        $numfact = 0;
    $datefact = substr($_POST["d"], 6, 4) . substr($_POST["d"], 3, 2) . substr($_POST["d"], 0, 2);
    $totfr = $_POST['totfr'];
    if (empty($_POST['totfr']))
        $totfr = 0;
    $totfr = $totfr / 1000;

    $valtot = $_POST['valtot'];
    if (empty($_POST['valtot']))
        $valtot = 0;

    $valtottest = $_POST['valtottest'];
    if (empty($_POST['valtottest']))
        $valtottest = 0;

    $valtottest1 = $valtottest + 0.005;
    $valtottest2 = $valtottest - 0.005;

    if (empty($_POST['numfact'])) {
        ?>
        <script language="JavaScript">
            alert("Veuillez v&eacute;rifier les donn&eacute;es ");
        </script>
        <?php
    } else {
        // la mise à jour du bee :
        //*********************
        // tester si la valeur totale est correcte ou non !!!
        if (($valtot > $valtottest1) || ($valtot < $valtottest2)) {
            ?>
            <script language="JavaScript">
                alert("Veuillez v&eacute;rifier la valeur total du BUE ");
            </script>
            <?php
        } else {

            //*********************
            if ($nbopr == 0)
                $reqopr = "insert into operat values(" . $opecod . " , '" . $dateacc1 . "' , 'bee' , '" . $login . "' , 'm' ," . $opeexe . ")";
            else
                $reqopr = "update operat set opedcr ='" . $dateacc1 . "' , opeusr ='" . $login . "' where opecod =" . $opecod . " and opetyp='m' and opeexe=" . $opeexe;
            //echo $reqopr;
            $curoper = odbc_exec($cnx, $reqopr);

            $requpbee = "update bedame set ETBONCOD=11 , BENFACT='" . $numfact . "' , BEDATFACT='" . $datefact . "' , BEDATEVAL='" . $dateacc1 . "', BETOTFR=" . $totfr . " , BEVALTOT=" . $valtot . " where becod=" . $becod . " and beexe=" . $beexe;
            //echo $requpbee;
     
            $curupbee = odbc_exec($cnx, $requpbee);

            // le detail ::
            if (!$curupbee) {
                echo 'la requette a echou&eacute;e! <a href="val_be.php" class="van">Essayez de nouveau</a>';
            } else {
                //cr&eacute;ation du d&eacute;tail du bulletin 
                for ($k = 1; $k <= $nbart; $k++) {
                    $codart = "art" . $k;
                    $qtrec = "qtrec" . $k;
                    $qtanom = "qtanom" . $k;
                    $qtsp = "qtsp" . $k;
                    $typanom = "typanom" . $k;
                    $puht = "pufact" . $k;
                    $fodec = "fodecfact" . $k;
                    $tva = "tvafact" . $k;
                    $remise = "remisefact" . $k;
                    //$dem="dem".$k;
                    $codart1 = $_POST[$codart];
                    $qtrec2 = $_POST[$qtrec];
                    if (empty($_POST[$qtrec]))
                        $qtrec2 = 0;
                    $qtsp2 = $_POST[$qtsp];
                    if (empty($_POST[$qtsp]))
                        $qtsp2 = 0;

                    $typanom1 = $_POST[$typanom];
                    if (empty($_POST[$typanom]))
                        $typanom1 = '';
                    $qtanom2 = $_POST[$qtanom];
                    if (empty($_POST[$qtanom]))
                        $qtanom2 = 0;

                    $puht2 = $_POST[$puht];
                    if (empty($_POST[$puht]))
                        $puht2 = 0;
                    $fodec2 = $_POST[$fodec];
                    if (empty($_POST[$fodec]))
                        $fodec2 = 0;
                    $tva2 = $_POST[$tva];
                    if (empty($_POST[$tva]))
                        $tva2 = 0;

                    $remise2 = $_POST[$remise];
                    if (empty($_POST[$remise]))
                        $remise2 = 0;

                    //la mise à jour du bue detail BETVAFAC FACFODEC BEREMFAC


                    $requpbed = "update bedamd set BEPUHTFAC=" . $puht2 . " , BETVAFAC=" . $tva2 . " , FACFODEC=" . $fodec2 . " , BEREMFAC=" . $remise2 . "  where becod=" . $becod . " and beexe=" . $beexe . " and beseq=" . $codart1;
                    //echo $requpbed;
                    $curupbed = odbc_exec($cnx, $requpbed);


                    ///////////////////////////////////////////////////////
                    ///            la mise à jour du pump de l'article 
                    ///////////////////////////////////////////////////////
                    /*
                      $reqstk="select BEQTESTK from bedamd where becod=".$becod." and beexe=".$beexe." and beseq=".$codart1;
                      $curstk= odbc_exec($cnx,$reqstk);
                      $qtestk= odbc_result($curstk,1);

                      $reqpu="select ARTPUMP, ARTDPUMP from art where artcod=".$codart1;
                      $curpu= odbc_exec($cnx,$reqpu);
                      $pumpact= odbc_result($curpu,1);
                      $datepump= odbc_result($curpu,2);
                      $pump = (($pumpact * $qtestk) + ($puht2 * $qtrec2)) / ($qtestk + $qtrec2);


                      $reqmodif2="update art set ARTPUMP=".$pump." , ARTDPUMP='".$dateacc1."'  where artcod =".$codart1;
                      $curmodif2= odbc_exec($cnx,$reqmodif2);

                      $reqseq="select max() from HISTPUMP where artcod=".$codart1;
                      $curseq= odbc_exec($cnx,$reqseq);
                      $seqpu=odbc_result($curseq,1) + 1;

                      $reqhist="insert into HISTPUMP values(".$codart1." , '".$datepump."' , ".$pumpact." , ".$qtestk." , ".$seqpu." , ".$opecod." , ".$opeexe.")";
                      $curhist= odbc_exec($cnx,$reqhist);
                     * 
                     */
                }
            }
        }
    }
//echo 'num'.$numbe;
    ?>
    <script language="Javascript">
        window.location = 'ges_val_sf.php';
    </script>
    <?php
}
?>
<body background="../images/sigle.gif">

    <form name="frm" action="" method="post">
        <table align="center" width="100%">
            <tr><td><div align="center" class="Titre_bleu"><p>Valorisation  d'une entr&eacute;e Locale sans fiche </p>
            </div><br></td></tr>
        </table>
        <!--<tr><td>-->
        <table width="90%" align="center"><tr><td width="100%">
                    <fieldset>
                        <legend>Bon de commande  : </legend>
                        <table width="100%">	
                            <tr>
                                <td width="22%"><span class="Libelle"> Num BC: </span></td>
                                <td width="20%">
                                    <input type="text" name="codebc" value="<?php echo $bccod; ?>" size="10" disabled="disabled"/>	</td><td width="5%"></td>
                                <td colspan="2"><span class="Libelle">Exercice BC :</span> </td>
                                <td width="26%">
                                    <select name="exebc" disabled="disabled">
                                        <option value="<?php echo $bcexe; ?>" selected="selected"><?php echo $bcexe; ?></option>
                                    </select>	</td>
                            </tr>
                        </table></fieldset></td></tr></table>
    </td></tr>
<tr><td width="100%" align="center">
        <table width="90%" align="center"><tr><td width="100%">
                    <fieldset>
                        <legend>Bon d'entr&eacute;e  : </legend>
                        <table width="100%"><tr>
                                <td width="20%" align="left"><span class="Libelle"> Num&eacute;ro BE: </span></td>
                                <td width="13%" align="left">
                                    <input type="text" name="numbe1" value="<?php echo $becod; ?>" size="10" disabled="disabled"/>
                                <td width="2%">&nbsp;</td>
                                <td width="13%" align="left"><span class="Libelle"> Exercice:</span></td>
                                <td width="18%" align="left"><input type="text" name="beexe" value="<?php echo $beexe; ?>" disabled="disabled"  size="10"/></td>
                                <td width="13%" align="left"><span class="Libelle">Date de r&eacute;ception  :</span></td>
                                <td width="21%" align="left"><input type="text" name="d1" disabled="disabled" value="<?php echo $bedaterec; ?>" size="9"/>
                                    <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d', 'calendrier', 'width=350,height=160,scrollbars=0').focus();"></a> </td>
                            </tr>
                            <tr>
                                <td align="left"><span class="Libelle">Date de cr&eacute;ation: </span></td>
                                <td align="left"><input type="text" name="datbe" value="<?php echo $bedate; ?>"  size="10" disabled="disabled"/></td>
                                <td>&nbsp;</td>
                                <td align="left"><span class="Libelle">Journal :</span></td>
                                <td align="left"><select name="jou" disabled="disabled"/>

                            <option value="<?php echo $codj; ?>" selected="selected"><?php echo $joucod; ?> </option>
                            </select>		</td>
                            <td align="left"><span class="Libelle"> Fournisseur: </span></td>
                            <td align="left"><select name="frs" disabled="disabled">
<?php
$reqfrs1 = "select frsnom from frs where frscod =" . $frscod;
//echo $reqfrs1;
$curfrs1 = odbc_exec($cnx, $reqfrs1);
$nomfr = substr(trim(odbc_result($curfrs1, 1)), 0, 20);
echo '<option value="' . $frscod . '" select="selected">' . $frscod . ' - ' . $nomfr . '</option>';
?>
                                </select></td>
                            <input type="hidden" name="frscod" value="<?php echo frscod; ?>"/>
                            </tr>
                            <tr>
                                <td align="left"><span class="Libelle">Num&eacute;ro Bon de livraison:</span></td>
                                <td align="left"><input type="text" name="numbl" value="<?php echo $numbl; ?>" disabled="disabled" size="10"/></td>
                                <td>&nbsp;</td>
                                <td align="left"><span class="Libelle">Date BL:</span></td>
                                <td align="left"><input type="text" name="datebl" value="<?php echo $datebl; ?>" size="10" disabled="disabled" /></td>
                                <td align="left"><span class="Libelle">Magasin: </span></td>
                                <td align="left"><select name="mag" disabled="disabled">
                                        <option value="<?php echo $mag; ?>" selected="selected"><?php echo $mag . ' : ' . $maglib; ?></option>
                                    </select>        </td>
                            </tr>
                            <tr>
                                <td align="left"><span class="Libelle">Num&eacute;ro Facture:</span></td>
                                <td align="left"><input type="text" name="numfact" value="" size="10" maxlength="10" /></td>
                                <td>&nbsp;</td>
                                <td align="left"><span class="Libelle">Date Facture:</span></td>
                                <td align="left"><input type="text" name="d" readonly="readonly" size="10"/>
                                    <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d', 'calendrier', 'width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a>			</td>
                                <td align="left"><span class="Libelle">Frais total:</span></td>
                                <td align="left"><input type="text" name="totfr" onChange="Javascript:JSverif();" id="totfr" value="" size="10" maxlength="10" onKeyPress="if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                        event.returnValue = false;
                    }
                    if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                        return false;
                    }"/></td>
                            </tr>
                        </table>
                    </fieldset></td></tr></table></td></td>
<tr><td width="100%">
        <table width="100%" align="center"><tr><td width="100%">
                    <fieldset>
                        <legend>D&eacute;tail B.E: </legend>

                        <table width="100%" border="1" cellpadding="0" cellspacing="0">
                            <tr align="center"><td width="3%" rowspan="2" align="center"><span class="Libelle"> N&deg;</span></td>
                              
                                <td width="12%" rowspan="2" align="center"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
                                <td width="20%" rowspan="2"><span class="Libelle">D&eacute;singation</span></td>
                                <td width="5%" rowspan="2" align="center"><span class="Libelle">U.D</span></td>
                                <td width="5%" rowspan="2" align="center"><span class="Libelle">Qte comm </span></td>
                                <td width="5%" rowspan="2" align="center"><span class="Libelle">Qte r&eacute;&ccedil;ue </span></td>
                                <td width="3%" rowspan="2" align="center"><span class="Libelle">Qte Sp</span></td>
                                <td width="3%" rowspan="2" align="center"><span class="Libelle">Qte anom</span></td>
                                <td width="3%" rowspan="2" align="center"><span class="Libelle">Type anom </span></td>
                                <td colspan="6" align="center"><span class="Libelle">Prix Unitaires</span></td>
                                <td width="2%" rowspan="2" align="center"><span class="Libelle">Taux remise</span></td>
                                <td width="3%" rowspan="2" align="center"><span class="Libelle">Taux remise Fact </span></td>
                            </tr>
                            <tr>
                                <td width="3%" align="center"><span class="Libelle">PUHT</span></td>
                                <td width="3%" align="center"><span class="Libelle">PUHT Fact </span></td>
                                <td width="3%" align="center"><span class="Libelle">Fodec</span></td>
                                <td width="3%" align="center"><span class="Libelle">Fodec Fact</span></td>
                                <td width="3%" align="center"><span class="Libelle">Taux TVA</span></td>
                                <td width="3%" align="center"><span class="Libelle">Taux TVA Fact </span></td>
                            </tr>
<?php
/////////////////////////////////////////////////////////////
///    Detail du BE : liste des articles re&ccedil;us !!! //////////
/////////////////////////////////////////////////////////////
$const = array();
$reqart = 'select * from bedamd where beexe = ' . $beexe . ' and becod=' . $becod . ' order by beseq';
$curart = odbc_exec($cnx, $reqart);
$nart = 0;
$val = 0;
while (odbc_fetch_row($curart)) {
    $codart = odbc_result($curart, 4);
    $seqart = odbc_result($curart, 3);
    $qtrec = odbc_result($curart, 5);
    $qtsp = odbc_result($curart, 6);
    $qtanom = odbc_result($curart, 7);
    $typanom = odbc_result($curart, 8);
    $qtestk = odbc_result($curart, 9);
    //echo "qte".$qterec;
    // les info du BC ::
    $reqartbc = "select * from bcdamd where bcexe = " . $bcexe . " and bccod=" . $bccod . " and artlib='" . $codart . "'";

    $curartbc = odbc_exec($cnx, $reqartbc);

    $udart = odbc_result($curartbc, 6);
    $puht = odbc_result($curartbc, 7);
    $tva = odbc_result($curartbc, 8);
    $remise = odbc_result($curartbc, 10);
    $fodec = odbc_result($curartbc, 12);
    //if($fodec==1) $puht=$puht-($puht*1/100);
    $tht = $puht * $qtrec;

    $fodek1 = $fodec * $puht * $qtrec / 100;
    $trem = ($tht + $fodek1) * $remise / 100;
    $ttva = ($tht - $trem + $fodek1) * $tva / 100;

    $val = $val + $tht - $trem + $ttva + $fodek1;
    $dl = odbc_result($curartbc, 9);
    $qteart = odbc_result($curartbc, 5);
    $nart=$nart+1; 
//

    $artlib = $codart;

    $requd = "select * from udist where udcod =" . $udart;
    $curud = odbc_exec($cnx, $requd);
    $row_Recordsetud = odbc_fetch_row($curud);
    if ($row_Recordsetud != null) {
        $ud = odbc_result($curud, 2);
        $tail = odbc_result($curud, 4);
    }
    // constructeur  /  fabriquant
    //Constructeur
    $ct = 1;
    $reqconst = "select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=" . $codart . " and refart.etatcod=1";

    $curconst = odbc_exec($cnx, $reqconst);
    $row_Recordsetconst = odbc_fetch_row($curconst);
    if ($row_Recordsetconst != null) {
        $const[$ct][1] = odbc_result($curconst, 2);
        $const[$ct][2] = odbc_result($curconst, 3);
        $ct = $ct + 1;
        //$tail = odbc_result($curud,4);
    }
    //Fabriquant
    $reqconst1 = "select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=" . $codart . " and refart.etatcod=1";
    //
    $curconst1 = odbc_exec($cnx, $reqconst1);

    while (odbc_fetch_row($curconst1)) {
        $const[$ct][1] = odbc_result($curconst1, 2);
        $const[$ct][2] = odbc_result($curconst1, 3);
        $ct++;
        //echo $const[$ct][1];
    }
    $nbct = $ct - 1;
    //echo 'nb'.$nart;
    ?>
                                <input type="hidden" name="art<?php echo $nart; ?>" value="<?php echo $seqart; ?>"/>

                                <tr><td align="center"><?php echo $seqart; ?></td>
                                   <td><table>
                                <?php
                                for ($i = 1; $i <= $nbct; $i++) {
                                    echo '<tr><td>' . $const[$i][1] . ' : ' . $const[$i][2] . '</td></tr>';
                                }
                                ?>
                                        </table>
                                    </td>
                                    <td><?php echo $artlib; ?></td>
                                    <td align="center"><?php echo $ud . '-' . $tail; ?></td>
                                    <td align="right"><?php echo (int) $qteart; ?></td>
                                    <td align="right"><?php echo number_format($qtrec, 0, ',', ''); ?><input type="hidden" name="qtrec<?php echo $nart; ?>" id="qtrec<?php echo $nart; ?>" value="<?php echo $qtrec; ?>" /></td>
                                    <td align="right"><?php echo number_format($qtsp, 0, ',', ''); ?><input type="hidden" name="qtsp<?php echo $nart; ?>" value="<?php echo $qtsp; ?>" /></td>
                                    <td align="right"><?php echo $qtanom; ?><input type="hidden" name="qtanom<?php echo $nart; ?>" value="<?php echo $qtanom; ?>" /></td>
                                <input type="hidden" name="typanom<?php echo $nart; ?>" value="<?php echo $typanom; ?>"/>
                                <td align="right"><select name="typanom_a" disabled="disabled">
    <?php
    switch ($typanom) {
        case '':
            echo '<option value=""></option>';
            break;
        case 'A':
            echo '<option value="A">Avari</option>';
            break;
        case 'M':
            echo '<option value="M">Manquant</option>';
            break;
        case 'N':
            echo '<option value="N">Non conforme</option>';
            break;
        case 'S':
            echo '<option value="S">Sur plus</option>';
            break;
    }
    ?>
                                    </select></td>
                                <td align="right"><?php echo number_format($puht, 3, ',', '.'); ?></td>
                                <td align="right"><input type="text" name="pufact<?php echo $nart; ?>" id="pufact<?php echo $nart; ?>" value="<?php echo $puht; ?>" size="7" maxlength="12" onKeyPress="if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                        event.returnValue = false;
                    }
                    if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                        return false;
                    }" onChange="Javascript:JSverif();" /></td>
                                <td align="right"><?php echo $fodec; ?></td>
                                <td align="right"><input type="text" name="fodecfact<?php echo $nart; ?>" id="fodecfact<?php echo $nart; ?>" value="<?php echo $fodec; ?>" size="1" maxlength="2" onKeyPress="if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                        event.returnValue = false;
                    }
                    if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                        return false;
                    }" onChange="Javascript:JSverif();" /></td>
                                <td align="right"><?php echo $tva; ?></td>
                                <td align="right"><input type="text" name="tvafact<?php echo $nart; ?>" id="tvafact<?php echo $nart; ?>" value="<?php echo $tva; ?>" size="1" maxlength="2" onKeyPress="if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                        event.returnValue = false;
                    }
                    if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                        return false;
                    }" onChange="Javascript:JSverif();" /></td>
                                <td align="right"><?php echo $remise ?></td>
                                <td align="right"><input type="text" name="remisefact<?php echo $nart; ?>" id="remisefact<?php echo $nart; ?>" value="<?php echo $remise; ?>" size="1" maxlength="2" onKeyPress="if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                        event.returnValue = false;
                    }
                    if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                        return false;
                    }" onChange="Javascript:JSverif();" /></td>
                                </tr>
                                <?php
                            }
                            ?>
                            <input type="hidden" name="nbart" value="<?php echo $nart; ?>"/>
                            <tr><td colspan="6"> <span class="Libelle"><strong>Valeure totale Bulletin de reception :</strong></span></td><td colspan="8" align="right"><input type="text" name="valtest" id="valtest" disabled="disabled" value="<?php echo number_format($val, 3, ',', '.'); ?>"/>&nbsp;</td>
                            <input type="hidden" name="valtottest" id="valtottest" value="<?php echo number_format($val, 3, ',', '.'); ?>"/>
                            <td colspan="3" align="right" ><input type="text" name="valtot" value="" maxlength="12" size="10" onKeyPress="if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
            event.returnValue = false;
        }
        if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
            return false;
        }"/></td></tr>
                        </table>
                    </fieldset></td></tr>
        </table></td></td>
<tr><td align="center">
        <table width="50%">
            <tr align="center">
                <td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
                <td align="center"><input type="submit" name="valider" value="Valider" /></td>
            </tr>
        </table></td></tr>
<tr>
    <td align="center">&nbsp;</td>
</tr>
</table>
</td></tr></table>

</form>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>