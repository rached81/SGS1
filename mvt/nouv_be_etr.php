<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$exeacc = date("Y");
$dateacc = date("d/m/Y");
$dateacc1 = date("Ymd");
$exebc = date("Y");
//$exedp= $_SESSION['exe'];
//echo $dateacc;

$req03 = "select * from util where utilog='" . $_SESSION['login'] . "'";
//echo $req2;
$cur03 = odbc_exec($cnx, $req03);
$prof = odbc_result($cur03, 9);
$svc = odbc_result($cur03, 8);

//recherche des magasin :
$reqnbmag = "select count(*) from svcmag where SUTICOD=" . $svc;
$curnbmag = odbc_exec($cnx, $reqnbmag);
$nbmag = odbc_result($curnbmag, 1);

$tabmag = array();
$reqmag = "select * from svcmag where SUTICOD=" . $svc . " order by magcod";
$curmag = odbc_exec($cnx, $reqmag);
$j = 1;
while (odbc_fetch_row($curmag)) {
    $tabmag[1][$j] = odbc_result($curmag, 2);
    $tabmag[2][$j] = odbc_result($curmag, 3);
    $j = $j + 1;
}
///////////////////////////////////////

$chercher = 0;

if (isset($_POST['valider'])) {
    $login = $_SESSION['login'];
    $codbc = $_POST['codebc'];
    $numbe = $_POST['numbe'];
    $exebc = $_POST['exebc'];
    $nbart = $_POST['nbart'];
    $fr = $_POST['frscod'];
    $numbl = $_POST['numbl'];
    $numfact = $_POST['numfact'];

    $datebl2 = $_POST['datebl'];
//--
    $aa2 = substr($datebl2, 6, 4);
    $mm2 = substr($datebl2, 3, 2);
    $jj2 = substr($datebl2, 0, 2);
    $datebl1 = $aa2 . $mm2 . $jj2;

    $datefac2 = $_POST['datefac'];
//--
    $aa1 = substr($datefac2, 6, 4);
    $mm1 = substr($datefac2, 3, 2);
    $jj1 = substr($datefac2, 0, 2);
    $datefac1 = $aa1 . $mm1 . $jj1;

    $mag = $_POST['mag'];
    $transp = $_POST['transp'];
    $drecep = $_POST['d'];
    if (empty($_POST['d']))
        $drecep = $dateacc1;
    $divers = $_POST['divers'];
    $totfrais = $_POST['totfrais'];
    $joucod = $_POST['jou'];

    $dtransit = $_POST['dt'];

    if (empty($_POST['dt']))
        $dtransit = 0;
//$qtfrs1=$_POST[$qtfrs];
    if (empty($_POST['divers']))
        $divers = 0;
    if (empty($_POST['transp']))
        $transp = 0;
    if (empty($_POST['totfrais']))
        $totfrais = 0;
    if (empty($_POST['numbl']))
        $numbl = '0';
    if (empty($_POST['numfact']))
        $numfact = '0';

    $drecep1 = substr($drecep, 6, 4) . substr($drecep, 3, 2) . substr($drecep, 0, 2);
    if (empty($drecep) || (empty($numbl) && empty($numfact))) {
        ?>
        <script language="JavaScript">
            alert("Veuillez v&eacute;rifier les donn&eacute;es ");
        </script>
    <?php
    } else {

        $reqopr = "select max(OPECOD) from OPERAT where opeexe=" . $_SESSION['exe'];
        $curopr = odbc_exec($cnx, $reqopr);
        $codop = odbc_result($curopr, 1);
        $codop = $codop + 1;

//cr&eacute;ation d'une operation
        $reqopr = "insert into operat values(" . $codop . ", '" . $dateacc1 . "','beetre','" . $login . "', 'a' ," . $_SESSION['exe'] . ")";
        //echo $reqopr;
        $curoper = odbc_exec($cnx, $reqopr);

        //cr&eacute;ation de l'entr&eacute;e
        $reqin = "insert into beetre values (" . $numbe . " , " . $_SESSION['exe'] . " , " . $codbc . " , " . $exebc . ", 1 , '" . $dateacc1 . "' , '" . $drecep1 . "' , '' , 1 , 0 , " . $transp . " , 0 , 0 , " . $dtransit . " , " . $divers . " , " . $totfrais . " , '" . $numbl . " ' , '" . $datebl1 . "' , '" . $numfact . " ' , '" . $datefac1 . "' , " . $codop . " , " . $_SESSION['exe'] . " , " . $mag . " , '" . $joucod . "' , " . $_SESSION['exe'] . ", 0 , 0 , 0 , 0 , 0 , 0 , 0 , '')";

        echo $reqin; //--
        $cur = odbc_exec($cnx, $reqin);
        if (!$cur) {
            echo 'la requette a echou&eacute;e! <a href="nouv_be_etr.php" class="van">Essayez de nouveau</a>';
        } else {
            //cr&eacute;ation du d&eacute;tail de l'offre
            for ($k = 1; $k <= $nbart; $k++) {
                $codart = "art" . $k;
                $qtrec = "qtrec" . $k;
                $qtanom = "qtanom" . $k;
                $qtdem = "qtedem" . $k;
                $qtsur = "qtesur" . $k;
                $typanom = "typanom" . $k;
                $puht11 = "puht" . $k;
                //$marque="marque".$k;
                //$dl="dl".$k;
                $rec = "rec" . $k;

                $codart1 = $_POST[$codart];
                $qtrec1 = $_POST[$qtrec];
                $qtrec2 = $_POST[$rec];
                $qtdem1 = $_POST[$qtdem];
                //$qtsur1=$_POST[$qtsur];
                if (empty($_POST[$qtsur]))
                    $qtsur1 = 0;
                else
                    $qtsur1 = $_POST[$qtsur];

                if (empty($_POST[$qtrec]))
                    $qtrec1 = 0;
                $qtanom1 = $_POST[$qtanom];
                if (empty($_POST[$qtanom]))
                    $qtanom1 = 0;
                $typanom1 = $_POST[$typanom];
                $puht12 = $_POST[$puht11];
                //if(empty($_POST[$dl])) $dl1=0;
                //$marque1=$_POST[$marque];
                $etat = 01;
                if ($qtrec1 >= $qtdem1)
                    $etat = 04;
                if ($qtrec1 == 0)
                    $etat = 01;
                if ($qtrec1 < $qtdem1)
                    $etat = 03;

                /*
                  //il faut verifier si la quantite deja re&ccedil;u + la quantit&eacute; conforme <= quantite demand&eacute;
                  if ($qtrec2 > $qtdem1)
                  {
                  ?>
                  <script language="JavaScript">
                  alert("Quantit&eacute; r&eacute;&ccedil;ue &eacute;rron&eacute;e ");
                  </script>

                  <?php
                  }
                  else
                  {
                 */

                if (($qtrec1 == 0) && ($qtanom1 == 0)) {
                    //il ne faut pas ajouter une quantit&eacute; nulle
                    $etat = 01;
                } else {
                    //verifier le stockage de article 
                    $reqverifmag = "select count(*) from artmag where artcod=" . $codart1 . " and magcod=" . $mag;
                    $curverifmag = odbc_exec($cnx, $reqverifmag);
                    $nbmag1 = odbc_result($curverifmag, 1);

                    if ($nbmag1 >= 1) {

                        $reqstk = "select sum(STKACT) from stk where artcod=" . $codart1 . " and STKEXE=" . $_SESSION['exe'];
                        $curstk = odbc_exec($cnx, $reqstk);

                        $qtstk = odbc_result($curstk, 1);
                        $reqart = "insert into beetrd values (" . $numbe . " , " . $_SESSION['exe'] . " , " . $k . " , " . $codart1 . " , " . $qtrec1 . " , " . $qtsur1 . " ,  " . $qtanom1 . " , '" . $typanom1 . "' ," . $qtstk . ", 0)";
                        $curart = odbc_exec($cnx, $reqart);
                        //echo $reqart;	//--
                        /////////////////////////////////////////////////////////
                        ///          mettre à jour l historique de l alerte 
                        ///        Modifier le 22 10 2010
                        ///////////////////////////////////////////////////////	
                        $somme = $nbst + $qtrec2;
                        $reqhist = "select ARTSA from art where artcod=" . $codart1;
                        $curhist = odbc_exec($cnx, $reqhist);
                        $artsa = odbc_result($curhist, 1);
                        if ($somme > $artsa) {
                            $reqhist1 = "update HISTALERT  set ETATCOD=3  where artcod=" . $codart1;
                            $curhist1 = odbc_exec($cnx, $reqhist1);
                        }

                        //mise à jour du BC et de la DAPP
                        //la mise à jour de l'etat du BC et de la DAPP detail pour chaque article solder ou non 
                        $reqmodif1 = "update bcetrd  set ETATCOD=" . $etat . "  where bcexe = " . $exebc . " and bccod=" . $codbc . " and artcod =" . $codart1;
                        //echo $reqmodif1;
                        $curmodif1 = odbc_exec($cnx, $reqmodif1);

                        // DP
                        $reqdap1 = 'select dpcod, dpexe from bcetre where bcexe = ' . $exebc . ' and bccod=' . $codbc;
                        $curdap1 = odbc_exec($cnx, $reqdap1);
                        $dpcod = odbc_result($curdap1, 1);
                        $dpexe = odbc_result($curdap1, 2);
                        //echo "dp".$dpcod."exe".$dpexe;
                        //DAPP
                        $reqdap = 'select dapcod, dapexe from dpetrd where dpexe = ' . $dpexe . ' and dpcod=' . $dpcod . ' and  artcod=' . $codart1;
                        //echo $reqdap;
                        $curdap = odbc_exec($cnx, $reqdap);
                        $dapcod = odbc_result($curdap, 1);
                        $dapexe = odbc_result($curdap, 2);
                        //////////
                        $reqdap0 = 'select QTELIV from dapd where dapexe = ' . $dapexe . ' and dapcod=' . $dapcod . ' and  artcod=' . $codart1;
                        $curdap0 = odbc_exec($cnx, $reqdap0);
                        $qteliv = odbc_result($curdap0, 1);
                        $qteliv = $qteliv + $qtrec1;

                        // la mise à jour de DAPP detail
                        $reqmodif = "update dapd  set ETBONCOD=" . $etat . " , QTELIV=" . $qteliv . "  where dapexe = " . $dapexe . " and dapcod=" . $dapcod . " and artcod =" . $codart1;
                        //echo $reqmodif;
                        $curmodif = odbc_exec($cnx, $reqmodif);

                        // la mise à jour de DAPP ent&ecirc;te

                        $reqdape = "select count(*) from dapd  where dapexe = " . $dapexe . " and dapcod=" . $dapcod;
                        $curdape = odbc_exec($cnx, $reqdape);
                        $nbdape = odbc_result($curdape, 1);

                        $reqbcetre = "select count(*) from bcetrd  where bcexe = " . $exebc . " and bccod=" . $codbc;
                        $curbcetre = odbc_exec($cnx, $reqbcetre);
                        $nbbcetre = odbc_result($curbcetre, 1);

                        $reqdape1 = "select count(*) from dapd  where ETBONCOD = 4 and dapexe = " . $dapexe . " and dapcod=" . $dapcod;
                        $curdape1 = odbc_exec($cnx, $reqdape1);
                        $nbdape1 = odbc_result($curdape1, 1);

                        $reqbcetre1 = "select count(*) from bcetrd  where ETATCOD = 4 and bcexe = " . $exebc . " and bccod=" . $codbc;
                        $curbcetre1 = odbc_exec($cnx, $reqbcetre1);
                        $nbbcetre1 = odbc_result($curbcetre1, 1);

                        $reqdape2 = "select count(*) from dapd  where ETBONCOD = 3 and dapexe = " . $dapexe . " and dapcod=" . $dapcod;
                        $curdape2 = odbc_exec($cnx, $reqdape2);
                        $nbdape2 = odbc_result($curdape2, 1);

                        $reqbcetre2 = "select count(*) from bcetrd  where ETATCOD = 3 and bcexe = " . $exebc . " and bccod=" . $codbc;
                        $curbcetre2 = odbc_exec($cnx, $reqbcetre2);
                        $nbbcetre2 = odbc_result($curbcetre2, 1);

                        if ($nbdape2 > 0)
                            $reqmodif = "update dape  set ETBONCOD=3  where dapexe = " . $dapexe . " and dapcod=" . $dapcod;
                        if ($nbdape1 == $nbdape)
                            $reqmodif = "update dape  set ETBONCOD=4  where dapexe = " . $dapexe . " and dapcod=" . $dapcod;

                        //echo $reqmodif;
                        $curmodif = odbc_exec($cnx, $reqmodif);

                        if ($nbbcetre2 > 0)
                            $reqmodifbc = "update bcetre  set ETATCOD=3  where bcexe = " . $exebc . " and bccod=" . $codbc;

                        if ($nbbcetre1 == $nbbcetre)
                            $reqmodifbc = "update bcetre  set ETATCOD=4  where bcexe = " . $exebc . " and bccod=" . $codbc;

                        //echo $reqmodifbc;
                        $curmodifbc = odbc_exec($cnx, $reqmodifbc);

                        // la mise à jour du delais de livraison 
                        $reqdl = 'select DAPDAT from dape where dapexe = ' . $dapexe . ' and dapcod=' . $dapcod;
                        $curdl = odbc_exec($cnx, $reqdl);
                        $mm1 = substr(odbc_result($curdl, 1), 4, 2);
                        $jj1 = substr(odbc_result($curdl, 1), 6, 2);
                        $aa1 = substr(odbc_result($curdl, 1), 0, 4);
                        $date1 = ($aa1 * 365) + ($mm1 * 30) + $jj1;
                        $aa2 = substr($dateacc1, 0, 4);
                        $mm2 = substr($dateacc1, 4, 2);
                        $jj2 = substr($dateacc1, 6, 2);
                        $date2 = ($aa2 * 365) + ($mm2 * 30) + $jj2;
                        $nbjour = $date2 - $date1;

                        // Mise à jour du PUMP et PUinit de l'article
                        // la mise à jour du pump sera dans la validation du BUE par la Comptabilit&eacute; tiers !!!
                        // le calcul du PUMP

                        $reqpu = "select ARTPUMP, artdl from art where artcod=" . $codart1;
                        $curpu = odbc_exec($cnx, $reqpu);
                        $puact = odbc_result($curpu, 1);
                        $dlact = odbc_result($curpu, 2);
                        $pump = (($puact * $qtstk) + ($puht12 * $qtrec1)) / ($qtstk + $qtrec1);
                        // la mise à jour du pump sera dans la valorisation 
                        // le nouveau delais de livraison ;
                        $dlnouv = (int) (($nbjour + $dlact) / 2);
                        //$reqmodif2="update art   set ARTPU=".$puht12." , ARTDPU='".$dateacc1."' , ARTPUMP =".$pump." , ARTDPUMP='".$dateacc1."' , artdl=".$dlnouv." where artcod =".$codart1;
                        ///////////////////////////////////////
                        //            modifier le 26 10 2010 
                        //         la mise à jour du puht se fais à la valorisation pour le calcul du cours 
                        //$reqmodif2="update art   set ARTPU=".$puht12." , ARTDPU='".$dateacc1."' , artdl=".$dlnouv." where artcod =".$codart1;
                        $reqmodif2 = "update art   set  artdl=" . $dlnouv . " where artcod =" . $codart1;
                        //echo $reqmodif2;
                        $curmodif2 = odbc_exec($cnx, $reqmodif2);

                        // mise à jour du stock
                        if ($qtrec1 > 0) {
                            $reqstk1 = "select STKENT, STKACT from stk where artcod=" . $codart1 . " and STKEXE=" . $_SESSION['exe'] . " and MAGCOD=" . $mag;
                            $curstk1 = odbc_exec($cnx, $reqstk1);
                            $qtee = odbc_result($curstk1, 1);
                            $qteact = odbc_result($curstk1, 2);
                            $qtee1 = $qtee + $qtrec1;
                            $qteact = $qteact + $qtrec1;
                            $reqmodif3 = "update stk set STKENT=" . $qtee1 . " , STKACT=" . $qteact . " where artcod =" . $codart1 . " and STKEXE=" . $_SESSION['exe'] . " and MAGCOD=" . $mag;

                            //echo $reqmodif3;
                            $curmodif3 = odbc_exec($cnx, $reqmodif3);

                            /// --------------------------------------------------------
                            //          la mise à jour du p2indc10 et l'ajout dans fbuc10
                        }
                    }
                }
            }

            $reqverif = "select count(*) from beetre where becod=" . $numbe . " and beexe=" . $_SESSION['exe'];
            $curverif = odbc_exec($cnx, $reqverif);
            $nbbee = odbc_result($curverif, 1);

            $reqverif2 = "select count(*) from beetrd where becod=" . $numbe . " and beexe=" . $_SESSION['exe'];
            $curverif2 = odbc_exec($cnx, $reqverif2);
            $nbbed = odbc_result($curverif2, 1);
            if (($nbbee > 0) && ($nbbed == 0)) {
                $reqverif3 = "delete from beetre where becod=" . $numbe . " and beexe=" . $_SESSION['exe'];
                $curverif3 = odbc_exec($cnx, $reqverif3);
            }
            //////////////////////////////////////////
            //////////////////////////////////////////
            //       maj le 04 07 2010
            // 		 mettre a jour l entete du bc
            $nbbcd = 0;
            $nbbcd4 = 0;
            $nbbcd3 = 0;
            $reqverif22 = "select count(*) from bcetrd where bccod=" . $codbc . " and bcexe=" . $exebc;
            $curverif22 = odbc_exec($cnx, $reqverif22);
            $nbbcd = odbc_result($curverif22, 1);

            $reqverif24 = "select count(*) from bcetrd where bccod=" . $codbc . " and bcexe=" . $exebc . " and  ETATCOD=4";
            $curverif24 = odbc_exec($cnx, $reqverif24);
            $nbbc4 = odbc_result($curverif24, 1);

            $reqverif23 = "select count(*) from bcetrd where bccod=" . $codbc . " and bcexe=" . $exebc . " and  ETATCOD=3";
            $curverif23 = odbc_exec($cnx, $reqverif23);
            $nbbc3 = odbc_result($curverif23, 1);

            $reqmodif12 = "update bcetre  set ETATCOD=1 where bcexe = " . $exebc . " and bccod=" . $codbc;
            if (($nbbc4 == $nbbcd) && ($nbbc4 > 0))
                $reqmodif12 = "update bcetre  set ETATCOD=4 where bcexe = " . $exebc . " and bccod=" . $codbc;
            else if (($nbbc4 < $nbbcd) && ($nbbc3 > 0))
                $reqmodif12 = "update bcetre  set ETATCOD=3 where bcexe = " . $exebc . " and bccod=" . $codbc;
            //else if(($nbbc3>0))
            //$reqmodif12="update bcetre  set ETATCOD=3 where bcexe = ".$exebc." and bccod=".$codbc;
            $curbcup = odbc_exec($cnx, $reqmodif12);
            ////////////////////////////////////////////
            ?>
            <script language="JavaScript">
                window.location = 'gen_be_etr.php';
            </script>
        <?php
        }
    }
}
?>
<head>
    <title>Ajout be</title>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <!-- -----  la feuille de style  ------ -->
    <link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
<script language="JavaScript" type="text/JavaScript">
    function JSAnnuler() { 
    window.location = 'nouv_be_etr.php';
    }
    function JSRetour() { 
    window.location='gen_be_etr.php';
    }
</script>
</head>

<body background="../images/sigle.gif">
    <form name="frm" action="" method="post">
<?php
if (isset($_POST['chercher'])) {
    $login = $_SESSION['login'];
    $codebc = $_POST['codebc'];
    $exebc = $_POST['exebc'];
    $chercher = 1;

    if (empty($codebc) || empty($exebc)) {
        $chercher = 0;
        ?>
                <script language="JavaScript">
                    alert("Veuillez v&eacute;rifier les donn&eacute;es ");
                    window.location = 'nouv_be_etr.php';
                </script>
            <?php
            } else {
//echo 'recherche';
//echo $chercher;
                $reqbc = "select count(*) from bcetre where bccod =" . $codebc . " and bcexe=" . $exebc;
                $curbc = odbc_exec($cnx, $reqbc);
                $nbbc = odbc_result($curbc, 1);
                if ($nbbc < 1) {
                    ?>
                    <script language="JavaScript">
                        alert(" Bon de Commande inexistant ! ");
                        window.location = 'nouv_be_etr.php';
                    </script>
                <?php
                } else {
                    //////////////////////////
                    //nombre des B E d&eacute;ja r&eacute;&ccedil;u pour ce BC
                    $reqbe = "select count(*) from beetre where bccod =" . $codebc . " and bcexe=" . $exebc;
                    $curbe = odbc_exec($cnx, $reqbe);
                    $nbbe = odbc_result($curbe, 1);
                    //echo $reqbe;
                    // si BC est sold&eacute; => impossible de recevoir d'autre entr&eacute;es
                    $reqbc = "select etatcod  from bcetre where bccod =" . $codebc . " and bcexe=" . $exebc;
                    $curbc = odbc_exec($cnx, $reqbc);
                    $etatbc = odbc_result($curbc, 1);
                }
                if ($etatbc == 4) {
                    ?>
                    <script language="JavaScript">
                        alert("Ce Bon de Commande a &eacute;t&eacute; sold&eacute; impossible de cr&eacute;er une autre entr&eacute;e ! ");
                        window.location = 'nouv_be_etr.php';
                    </script>
                <?php
                } else {
                    //-------BC Annul&eacute;e-------//
                    if ($etatbc == 6) {
                        ?>
                        <script language="JavaScript">
                            alert("Ce Bon de Commande Non Valide / Annul&eacute;e ! ");
                            window.location = 'nouv_be_etr.php';
                        </script>
                        <?php
                    }
                    if ($etatbc == 2) {
                        ?>
                        <script language="JavaScript">
                            alert("Ce Bon de Commande n'est pas valid&eacute; impossible de cr&eacute;er entr&eacute;e ! ");
                            window.location = 'nouv_be_etr.php';
                        </script>
                        <?php
                    } else {
                        $reqbc1 = "select * from bcetre where bccod =" . $codebc . " and bcexe=" . $exebc;
                        $curbc1 = odbc_exec($cnx, $reqbc1);
                        $frscod = odbc_result($curbc1, 9);
                        //echo 'frs'.$frscod;
                        $bcdliv = odbc_result($curbc1, 11);
                        $reqbe1 = "select max(becod) from beetre where beexe =" . $_SESSION['exe'];
                        $curbe1 = odbc_exec($cnx, $reqbe1);
                        $codbe = odbc_result($curbe1, 1) + 1;
                        $exebe = $_SESSION['exe'];
                    }
                }
            }
        }
        ?>
        <table align="center" width="100%">
            <tr><td><div align="center" class="Titre_bleu"><p>Prise en charge d'une entr&eacute;e Etrang&egrave;re</p></div><br></td></tr>
        </table>
        <!--<tr><td>-->
        <table width="90%" align="center"><tr><td width="100%">
                    <fieldset>
                        <legend>Lettre  de commande  :</legend>
                        <table width="100%">	
                            <tr>
                                <td width="22%"><span class="Libelle"> Num LC: </span></td>
                                <td width="20%">
        <?php
        if ($chercher == 0) {
            ?>
                                        <input type="text" name="codebc" value="" size="10" onKeyPress="if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                        event.returnValue = false;
                    }
                    if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                        return false;
                    }"/>
    <?php
} else {
    ?>
                                        <input type="text" name="codebc1" value="<?php echo $codebc; ?>" size="10" disabled="disabled"/>
                                        <input type="hidden" name="codebc" value="<?php echo $codebc; ?>" size="10"/>
    <?php
}
?>
                                </td><td width="5%"></td>
                                <td colspan="2"><span class="Libelle">Exercice LC :</span> </td>
                                <td width="26%">
                                    <select name="exebc">
                                    <?php
                                    if ($_SESSION['exe'] < $exeacc) {
                                        if ($chercher == 0) {
                                            // on n'a pas encors lancer la recherche
                                            ?>
                                                <option value="<?php echo $_SESSION['exe']; ?>" selected="selected"><?php echo $_SESSION['exe']; ?></option>
                                                <option value="<?php echo $_SESSION['exe'] + 1; ?>"><?php echo $_SESSION['exe'] + 1; ?></option></select>	
                                        <?php
                                        } else {
                                            ?>
                                    <option value="<?php echo $exebc - 2; ?>"><?php echo $exebc - 2; ?></option>	
                                    <option value="<?php echo $exebc - 1; ?>"><?php echo $exebc - 1; ?></option>	
                                    <option value="<?php echo $exebc; ?>" selected="selected"><?php echo $exebc; ?></option>
    <?php
    }
} else {
    if ($chercher == 0) {
        ?>
                                    <option value="<?php echo $exeacc - 7; ?>"><?php echo $exeacc - 7; ?></option>
                                    <option value="<?php echo $exeacc - 6; ?>"><?php echo $exeacc - 6; ?></option>
                                    <option value="<?php echo $exeacc - 5; ?>"><?php echo $exeacc - 5; ?></option>
                                    <option value="<?php echo $exeacc - 4; ?>"><?php echo $exeacc - 4; ?></option>
                                    <option value="<?php echo $exeacc - 3; ?>"><?php echo $exeacc - 3; ?></option>
                                    <option value="<?php echo $exeacc - 2; ?>"><?php echo $exeacc - 2; ?></option>
                                    <option value="<?php echo $exeacc - 1; ?>"><?php echo $exeacc - 1; ?></option>
                                    <option value="<?php echo $exeacc; ?>" selected="selected"><?php echo $exeacc; ?></option></select>		
                                            <?php
                                            } else {
                                                ?>
                                    <option value="<?php echo $exebc - 2; ?>"><?php echo $exebc - 2; ?></option>	
                                    <option value="<?php echo $exebc - 1; ?>"><?php echo $exebc - 1; ?></option>	
                                    <option value="<?php echo $exebc; ?>" selected="selected"><?php echo $exebc; ?></option>
                                        <?php
                                        }
                                    }
                                    ?>
                            </select>
                            </td>
                            </tr>
                            <?php
                            if ($chercher == 0) {
                                ?>
                                <tr><td colspan="6">
                                        <table align="center" width="100%"><tr align="center">
                                                <td><input type="submit" name="chercher" value="Chercher"/></td>
                                                <td><input type="button" name="annuler1" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
                                                <td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
                                            </tr></table>
                                    </td>
                                </tr>
                            </table>
                        </fieldset></td></tr></table></td></tr>
                            <?php
                            } else {
                                ?>
    </table></fieldset></td></tr></table>
    </td></tr>
    <tr><td width="100%" align="center">
            <table width="90%" align="center"><tr><td width="100%">
                        <fieldset>
                            <legend>Bon d'entr&eacute;e  : </legend>
                            <table width="100%"><tr>
                                    <td width="20%" align="left"><span class="Libelle"> Num&eacute;ro BE: </span></td>
                                    <td width="13%" align="left">
                                        <input type="text" name="numbe1" value="<?php echo $codbe; ?>" size="10" disabled="disabled"/>

                                        <input type="hidden" name="numbe" value="<?php echo $codbe; ?>"/></td>
                                    <td width="2%">&nbsp;</td>
                                    <td width="13%" align="left"><span class="Libelle"> Exercice:</span></td>
                                    <td width="18%" align="left"><input type="text" name="exebe" value="<?php echo $_SESSION['exe']; ?>" disabled="disabled"  size="10"/></td>
                                    <td width="13%" align="left"><span class="Libelle">Date de r&eacute;ception  :</span></td>
                                    <td width="21%" align="left"><input type="text" name="d" readonly="readonly" size="9"/>
                                        <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d', 'calendrier', 'width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a> </td>
                                </tr>
                                <tr>
                                    <td align="left"><span class="Libelle">Date de cr&eacute;ation: </span></td>
                                    <td align="left"><input type="text" name="datbe" value="<?php echo $dateacc; ?>"  size="10" disabled="disabled"/></td>
                                    <td>&nbsp;</td>
                                    <td align="left"><span class="Libelle">Journal :</span></td>
                                    <td align="left"><select name="jou"/>
    <?php
    $req = "select * from jour where jouclo <> 1 and joutyp ='e' and jouexe=" . $_SESSION['exe'];
    //echo $req;
    $curjou = odbc_exec($cnx, $req);
    if (odbc_fetch_row($curjou) != null) {
        $codj = odbc_result($curjou, 1);
        echo"<option value=\"{$codj}\">" . $codj . " </option>";
    }
    while (odbc_fetch_row($curjou)) {
        $cod = odbc_result($curjou, 1);
        echo"<option value=\"{$cod}\">" . $cod . " </option>";
    }
    ?></td>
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
                                    <td align="left"><input type="text" name="numbl" value="" maxlength="10" size="10"/></td>
                                    <td>&nbsp;</td>
                                    <td align="left"><span class="Libelle">Date Bon de livraison:</span></td>
                                    <td align="left"><input type="text" name="datebl" value="" maxlength="8" size="10"/> <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=datebl', 'calendrier', 'width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" alt=" " border="0"/></a></td>
                                    <td align="left"><span class="Libelle">Magasin: </span></td>
                                    <td align="left"><select name="mag">
                                        <?php
                                        for ($i = 1; $i <= $nbmag; $i++) {
                                            ?>
                                                <option value="<?php echo $tabmag[1][$i]; ?>"><?php echo $tabmag[1][$i]; ?></option>
                                            <?php
                                        }
                                        ?>
                                        </select></td>
                                </tr>
                                <tr>
                                    <td align="left"><span class="Libelle">Num&eacute;ro Facture:</span></td>
                                    <td align="left"><input type="text" name="numfact" value="" maxlength="10" size="10" /></td>
                                    <td>&nbsp;</td>
                                    <td align="left"><span class="Libelle">Date  Facture:</span></td>
                                    <td align="left"><input type="text" name="datefac" value="" maxlength="8" size="10" /> <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=datefac', 'calendrier', 'width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" alt=" " border="0"/></a></td>
                                    <td align="left"><span class="Libelle">D.Transit:</span></td>
                                    <td align="left"><input name="dt" type="text" value="" size="8" maxlength="8" onKeyPress="if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                            event.returnValue = false;
                        }
                        if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                            return false;
                        }"/></td>
                                </tr>
                                <tr>
                                    <td align="left"><span class="Libelle">LTA/Maritine:</span></td>
                                    <td align="left"><input name="transp" type="text" onKeyPress="if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                            event.returnValue = false;
                        }
                        if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                            return false;
                        }" value="" size="8" maxlength="10"/></td>
                                    <td>&nbsp;</td>
                                    <td align="left"><span class="Libelle">Magasinage:</span></td>
                                    <td align="left"><input name="divers" type="text" onKeyPress="if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                        event.returnValue = false;
                    }
                    if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                        return false;
                    }" value="" size="8" maxlength="10"/></td>
                                    <td align="left">&nbsp;</td>
                                    <td align="left">&nbsp;</td>
                                </tr>
                                <tr>
                                    <td align="left"><span class="Libelle">Devise:</span></td>
                                    <td align="left"><input name="dev" type="text" onKeyPress="if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                            event.returnValue = false;
                        }
                        if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                            return false;
                        }" value="" size="8" maxlength="10"/></td>
                                    <td>&nbsp;</td>
                                    <td align="left"><span class="Libelle">Cour:</span></td>
                                    <td align="left"><input name="cour" type="text" onKeyPress="if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                            event.returnValue = false;
                        }
                        if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                            return false;
                        }" value="" size="8" maxlength="10"/></td>
                                    <td align="left"><span class="Libelle">Total frais :</span></td>
                                    <td align="left"><input name="totfrais" type="text" onKeyPress="if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                            event.returnValue = false;
                        }
                        if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                            return false;
                        }" value="" size="8" maxlength="10"/></td>
                                </tr>
                            </table>
                        </fieldset></td></tr></table></td></td>
    <tr><td width="100%">
            <table width="100%"><tr><td width="100%">
                        <fieldset>
                            <legend>D&eacute;tail B.E: </legend>

                            <table width="100%" border="1" cellpadding="0" cellspacing="0">
                                <tr align="center">
                                    <td width="3%"><span class="Libelle"> N&deg;</span></td>
                                    <td width="3%"><span class="Libelle"> N&deg; DApp</span></td>
                                    <td width="3%"><span class="Libelle"> Exercice DApp</span></td>
                                    <td width="6%"><span class="Libelle"> Code</span></td>
                                    <td width="14%"><span class="Libelle"> R&eacute;f&eacute;rence</span></td>
                                    <td width="25%"><span class="Libelle"> D&eacute;singation</span></td>
                                    <td width="5%"><span class="Libelle"> U.D</span></td>
                                    <td width="5%"><span class="Libelle"> Qte comm</span></td>
                                    <td width="5%"><span class="Libelle"> Qte d&eacute;jas r&eacute;&ccedil;ue</span></td>
                                    <td width="5%"><span class="Libelle"> Qte r&eacute;&ccedil;ue</span></td>
                                    <td width="5%"><span class="Libelle"> Qte sur plus</span></td>
                                    <td width="5%"><span class="Libelle"> Qte anomalie</span></td>
                                    <td width="5%"><span class="Libelle"> Type anomalie</span></td>
                                    <td width="5%"><span class="Libelle"> P.U.H.T</span></td>
                                </tr>
                                    <?php
                                    $const = array();
                                    $reqart = 'select * from bcetrd where bcexe = ' . $exebc . ' and bccod=' . $codebc . ' order by bcseq';
                                    $curart = odbc_exec($cnx, $reqart);
                                    $nart = 0;
                                    while (odbc_fetch_row($curart)) {
                                        $codart = odbc_result($curart, 3);
                                        $udart = odbc_result($curart, 6);
                                        $seqart = odbc_result($curart, 4);
                                        $qteart = odbc_result($curart, 5);
                                        $puht = odbc_result($curart, 7);
                                        $dl = odbc_result($curart, 9);
                                        $dev = odbc_result($curart, 13);
                                        //$refart=odbc_result($curart,9);
                                        $nart = $nart + 1;
                                        $reqlib = "select * from art where artcod =" . $codart;
                                        $curlib = odbc_exec($cnx, $reqlib);
                                        $row_Recordsetlib = odbc_fetch_row($curlib);
                                        if ($row_Recordsetlib != null) {
                                            $artlib = substr(trim(odbc_result($curlib, 24)), 0, 25);
                                        }

                                        //devise 
                                        $cours = 01;
                                        $reqdev = "select * from devise where devcod =" . $dev;
                                        $curdev = odbc_exec($cnx, $reqdev);
                                        $row_Recordsetdev = odbc_fetch_row($curdev);
                                        if ($row_Recordsetdev != null) {
                                            $devcod = odbc_result($curdev, 1);
                                            $cours = odbc_result($curdev, 7);
                                        }
                                        $putdnt = $puht * $cours;
                                        // la quantit&eacute; d&eacute;jas recue !!
                                        $reqbe = "select becod, beexe from beetre where bcexe = " . $exebc . " and bccod=" . $codebc;
                                        $curbe = odbc_exec($cnx, $reqbe);
                                        //echo $reqbe;
                                        $qterec = 0;
                                        $qteanom = 0;
                                        while (odbc_fetch_row($curbe)) {
                                            $becod = odbc_result($curbe, 1);
                                            $beexe = odbc_result($curbe, 2);
                                            $reqrec = 'select sum(BEQTE) from beetrd where beexe = ' . $beexe . ' and becod=' . $becod . ' and artcod=' . $codart;
                                            //echo '         '.$reqrec;
                                            $currec = odbc_exec($cnx, $reqrec);
                                            $qterec = $qterec + odbc_result($currec, 1);
                                            //echo 'qte   '.$qterec;
                                            // il faut compter encore les quantit&eacute; anomalie
                                            $reqanom = 'select sum(BEQTANOM) from beetrd where beexe = ' . $beexe . ' and becod=' . $becod . ' and artcod=' . $codart;
                                            $curanom = odbc_exec($cnx, $reqanom);
                                            $qteanom = $qteanom + odbc_result($curanom, 1);
                                            //echo 'anomalie'.$reqanom.' qte '.$qteanom; 
                                        }
                                        $qteartrec = $qterec + $qteanom;
                                        //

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
                                        //echo 'cc'.$nbct;
                                        // la selection des DAPP par article :
                                        $reqdap1 = 'select dpcod, dpexe from bcetre where bcexe = ' . $exebc . ' and bccod=' . $codebc;
                                        $curdap1 = odbc_exec($cnx, $reqdap1);
                                        $dpcod = odbc_result($curdap1, 1);
                                        $dpexe = odbc_result($curdap1, 2);
                                        //echo "dp".$dpcod."exe".$dpexe;
                                        //DAPP
                                        $reqdap = 'select dapcod, dapexe from dpetrd where dpexe = ' . $dpexe . ' and dpcod=' . $dpcod . ' and  artcod=' . $codart;
                                        $curdap = odbc_exec($cnx, $reqdap);
                                        $dapcod = odbc_result($curdap, 1);
                                        $dapexe = odbc_result($curdap, 2);
                                        ?>
                                    <input type="hidden" name="art<?php echo $nart; ?>" value="<?php echo $codart; ?>"/>
                                    <input type="hidden" name="nbart" value="<?php echo $nart; ?>"/>
                                    <tr><td align="center"><?php echo $seqart; ?></td><td><?php echo $dapcod; ?></td><td><?php echo $dapexe; ?></td>
                                        <td><?php echo $codart; ?></td><td><table>
                                    <?php
                                    for ($i = 1; $i <= $nbct; $i++) {
                                        echo '<tr><td>' . $const[$i][1] . ' : ' . $const[$i][2] . '</td></tr>';
                                    }
                                    ?>
                                            </table>
                                        </td>
                                        <td><?php echo $artlib; ?></td><td align="center"><?php echo $ud . '-' . $tail; ?></td>
                                        <td align="right"><?php echo number_format($qteart, 0, ',', '.'); ?></td>
                                    <input type="hidden" name="qtedem<?php echo $nart; ?>" value="<?php echo $qteart; ?>"/>
                                    <td align="right"><?php echo number_format($qteartrec, 0, ',', '.'); ?></td>
                                    <input type="hidden" name="rec<?php echo $nart; ?>" value="<?php echo $qteartrec; ?>"/>

                                    <td><input type="text" name="qtrec<?php echo $nart; ?>" value="" size="5" align="right" onKeyPress="if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                            event.returnValue = false;
                        }
                        if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                            return false;
                        }"/></td>
                                    <td><input type="text" name="qtsur<?php echo $nart; ?>" value="" size="4" align="right" onKeyPress="if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                            event.returnValue = false;
                        }
                        if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                            return false;
                        }"/></td>
                                    <td><input type="text" name="qtanom<?php echo $nart; ?>" value="" size="5" align="right" onKeyPress="if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                            event.returnValue = false;
                        }
                        if ((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) {
                            return false;
                        }"/></td>
                                    <td align="right"><select name="typanom<?php echo $nart; ?>">
                                            <option value=""></option>
                                            <option value="A">Avari</option>
                                            <option value="M">Manquant</option>
                                            <option value="N">Non conforme</option>
                                        </select>	</td>
                                    <td align="right"><?php echo number_format($putdnt, 3, ',', '.'); ?></td>
                                    <input type="hidden" name="puht<?php echo $nart; ?>" value="<?php echo $putdnt; ?>"/>
                                    </tr>
                                            <?php
                                            }


                                            /* $reqcode="select max(becod) from bee where offexe=".$_SESSION['exe'];
                                              $curcode= odbc_exec($cnx,$reqcode);
                                              //$becod =odbc_result($curcode,1);
                                              $offcod=$offcod+1;
                                              echo "<input type=\"hidden\" name=\"offcod\" value=\"{$offcod }\"/>"; */
                                            ?>
                            </table>
                        </fieldset></td></tr>

            </table></td></td>
    <tr><td align="center"><table width="50%">
                <tr align="center">
                    <td><input type="submit" name="valider" value="Valider"/></td>
                    <td><input type="button" name="annuler" value="Annuler"  onClick="Javascript:JSAnnuler();"></td>
                    <td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
                </tr></table></td></tr>
                            <?php }
                            ?>

</table>
</td></tr></table>
</form>
<table align="center">
    <tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>