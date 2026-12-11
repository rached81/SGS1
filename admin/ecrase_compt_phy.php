<?php
 die();
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
require_once("../pdo_connect.php");

//CALCUL DU NOUVEAU STOCK INITIAL (STK JOINTUTRE AVEC RDSSTK)										
?>
<head>
    <title>Ecrasement du stock comptable par le physique</title>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <!-- -----  la feuille de style  ------ -->
    <style type="text/css" title="currentStyle">
        @import "../css/mm_style.css";
    </style>  
</head> 
<body>  
    <p>   
    <div align="center" class="Titre_bleu">Ecrasement du stock comptable par le physique</div></p>
<form name="frm" id="frm" action="" method="POST">
    <table width="80%" align="center">
        <tr>
            <td width="30%"><div align="right"><span class="Libelle">Articles :</span></div></td>

            <td width="30%"><textarea   name="article" rows="6"><?php
                    if (isset($_GET["mags"]) && isset($_GET["dat"])) {
                        
                        $mags = $_GET["mags"];
                        $dates = $_GET["dat"];
                        $stkreqa = "SELECT ARTCOD FROM SGSFIC.RDSSTK WHERE RDSEXE = 2013 AND MAGCOD = $mags AND BCNDATE = $dates";
                        $stmta = $dbsgs->prepare($stkreqa);
                        $stmta->execute();
                    
                        $rowss = $stmta->fetchAll();
                        foreach ($rowss as $item){
                           echo $item["ARTCOD"].";";  
                        }
                                
                    }  
                    ?></textarea></td>
            <td width="30%">
                Magasin : <select name="mag">
                    <option value=""></option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="4610">4610</option>
                    <option value="4620">4620</option>
                    <option value="4625">4625</option>
                    <option value="4630">4630</option>
                    <option value="4640">4640</option>
                    <option value="4650">4650</option>
                    <option value="4660">4660</option>
                    <option value="4670">4670</option>
                    <option value="4680">4680</option>
                </select>

            </td>

            <td width="40%"><input type="submit" value="Ecraser" /></td>
        </tr>
    </table>
</form>
<?php
//Access � la page pour la 1ere fois
if (isset($_POST["article"]) && isset($_POST["mag"])) {

    if (empty($_POST["article"]) && empty($_POST["article"])) {
        echo "Veuillez verfrifiez les informations";
        exit();
    }

    $art = $_POST["article"];
    $mag = $_POST["mag"];
    $exe = 2014;
    $exepres = 2013;
    $tableart = explode(";", $art);
    $i = 0;
    foreach ($tableart as $artic) {
        if (!empty($artic)) {
            $stkreq = "select STKACT from SGSFIC.STK where ARTCOD = $artic and MAGCOD = $mag and STKEXE = $exepres";
            echo $stkreq . "<br/>";
            $stmt = $dbsgs->prepare($stkreq);
            $stmt->execute();
            $row = $stmt->fetch();


            $stkreqs = "update SGSFIC.STK set STKINIT = $row[0]  where ARTCOD = $artic and MAGCOD = $mag and STKEXE = $exe";
            echo $stkreqs . "<br/><br/>";
            $stmts = $dbsgs->prepare($stkreqs);
            $stmts->execute();

            echo "----------------------";
            echo "<br/>";
            $i++;
        }
    }
    echo "NB totale : " . $i;
}
?>
</body>