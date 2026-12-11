<?php

ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$data_ent = null;

//Fournisseur
function Get_Frs($dbsgs, $exe, $tblc, $bccod, $bcexe) {
    if ($tblc == "CONTE")
        $req = "SELECT FRSCOD FROM CONTE WHERE CONTCOD = $bccod AND CONTEXE = $bcexe";
    else
        $req = "SELECT FRSCOD FROM $tblc WHERE BCCOD = $bccod AND BCEXE = $bcexe";
    //echo $req;
    $stmt = $dbsgs->prepare($req);
    $stmt->execute();
    if ($row = $stmt->fetch())
        return $row[0];
    return 0;
}

function Get_Frs_nom($dbsgs, $frscod) {

    $req = "SELECT FRSNOM FROM FRS WHERE FRSCOD = $frscod ";
    $stmt = $dbsgs->prepare($req);
    $stmt->execute();
    if ($row = $stmt->fetch())
        return $row[0];
    return 0;
}

function Get_artlib($dbsgs, $artcod) {

    $req = "SELECT ARTLIB FROM ART WHERE ARTCOD = $artcod ";
    $stmt = $dbsgs->prepare($req);
    $stmt->execute();
    if ($row = $stmt->fetch())
        return $row[0];
    return 0;
}

//Unit� distribution
function Get_UD($dbsgs, $art) {
    $requd = "SELECT B.UDLIB, B.UDTAILLE, B.UDCOD FROM ART A LEFT JOIN UDIST B ON A.UDCOD = B.UDCOD
	          WHERE A.ARTCOD = $art";
    $stmt = $dbsgs->prepare($requd);
    $stmt->execute();
    if ($row = $stmt->fetch())
        return $row[0] . " " . $row[1] . " " . $row[2];
    return "ind�fini";
}

//Cour devise
function Get_Devise($dbsgs, $dev) {
    $reqdev = "SELECT DEVCOUR FROM BEETRE WHERE BECOD = $dev ";
    $stmt = $dbsgs->prepare($reqdev);
    $stmt->execute();
    if ($row = $stmt->fetch())
        return $row[0];
    return 0;
}

//ENTREES BE
function Cal_BE($dbsgs, &$data_ent, $exe, $tbl, $tblc) {
    if ($tblc == "CONTE")
        $bc = "A.CONTCOD, A.CONTEXE";
    else
        $bc = "A.BCCOD, A.BCEXE";

    $entreq = "SELECT  B.BESEQ, A.BECOD, A.BENFACT, B.ARTCOD,  B.BEPUHTFAC, A.BEDATREC,
	                 (B.BEQTE + B.BEQTSP - B.BEQTANOM) AS QTE, $bc 
			   FROM   " . $tbl . "E A LEFT JOIN " . $tbl . "D B 
			   ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE
			   WHERE A.BEEXE = $exe";
    if ($_POST["art"] > 0)
        $entreq = $entreq . " AND B.ARTCOD = " . $_POST["art"];
    else
    if ($_POST["grp"] > 0)
        $entreq = $entreq . " AND SUBSTR(DIGITS(B.ARTCOD), 1, 2) = " . $_POST["grp"];
    $entreq .= " ORDER BY B.ARTCOD";
    //echo $entreq;

    $stmt = $dbsgs->prepare($entreq);
    $stmt->execute();
    $i = 0;
    while ($row = $stmt->fetch()) {
        $data_ent[$i]["BESEQ"] = $row[0];
        $data_ent[$i]["BECOD"] = $row[1];
        $data_ent[$i]["BENFACT"] = $row[2];
        $data_ent[$i]["ARTCOD"] = $row[3];
        $data_ent[$i]["UD"] = Get_UD($dbsgs, $row[3]);
        $data_ent[$i]["BEPUHTFAC"] = $row[4];
        $data_ent[$i]["BEDATREC"] = $row[5];
        $data_ent[$i]["FRS"] = Get_Frs($dbsgs, $exe, $tblc, $row[7], $row[8]);
        $data_ent[$i]["QTE"] = $row[6];
        $data_ent[$i]["VALEUR"] = $row[6] * $row[4];
        $data_ent[$i]["BCCOD"] = $row[7];


        if ($tbl == 'BEETR')
            $data_ent[$i]["DEVCOUR"] = Get_Devise($dbsgs, $row[1]);
        else
            $data_ent[$i]["DEVCOUR"] = 0;
        $i++;
    }
}

$grp = 0;
$exe = $_SESSION['exe'];
$art = 0;
 
//ENTREES BE
//BE (LOCAL)
Cal_BE($dbsgs, &$data_ent, $exe, "BE", "BCE");
//BEETR (ETRANGER)
Cal_BE($dbsgs, &$data_ent, $exe, "BEETR", "BCETRE");
//BEMARCHE (MARCHE)
Cal_BE($dbsgs, &$data_ent, $exe, "BEMARCHE", "CONTE");

$delhistprix = $dbsgs->prepare("DELETE FROM HISTPRIX where STKEXE = ".$exe);
$delhistprix->execute();



for ($i = 0; $i < sizeof($data_ent); $i++) {
    $dt = $data_ent[$i]["BEDATREC"];
    if (fmod($i, 2) == 0)
        $class = "radeA";
    else
        $class = "gradeB";


    $tot += $data_ent[$i]["VALEUR"];

    $bccod = $data_ent[$i]["BCCOD"];
    $frscod = $data_ent[$i]["FRS"];
    $frsnom = Get_Frs_nom($dbsgs, $frscod);
    $artlib = Get_artlib($dbsgs, $data_ent[$i]["ARTCOD"]);
    $date = substr($dt, 0, 4) . substr($dt, 4, 2) . substr($dt, 6, 2);
    $qte = $data_ent[$i]["QTE"];
    $pu = $data_ent[$i]["BEPUHTFAC"];


    $histprix = null;

    $hisreq = "INSERT INTO HISTPRIX
	              (STKEXE, ARTCOD, ARTLIB, FRSCOD, FRSNOM, BEDATREC, BEQTE, BCCOD, BEPUHTFAC)
                      VALUES 
	              ('$exe','" . $data_ent[$i]["ARTCOD"] . "' , '$artlib','$frscod' , '$frsnom', '$date','$qte' ,'$bccod' ,'$pu' )";

    $histprix = $dbsgs->prepare($hisreq);

    if ($histprix) {
        $histprix->execute();
    }
}

echo "fin de calcule du HISPRIX";



