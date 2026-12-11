<?php

function menu($dbsgs, $path, $login) {
    $requtil = "SELECT PROFCOD FROM UTIL WHERE UTILOG ='$login'";
    $stmt = $dbsgs->prepare($requtil);
    $stmt->execute();
    if ($row_util = $stmt->fetch())
        $prof = $row_util[0];

    $req_menu = "SELECT B.IDMENU, B.LBMENU, B.MODULE, B.SMODULE, B.PROG 
 			     FROM DROIT1 A JOIN MENU B ON A.APPLICOD = B.IDMENU 
	             WHERE A.PROFCOD = $prof 
				 ORDER BY B.IDMENU";
    $stmt = $dbsgs->prepare($req_menu);
    $stmt->execute();
    $i = 0;
    $j = 0;
    $k = 0;
    while ($row = $stmt->fetch()) {
        //Chargement des modules
        if ($row[2] == 0) {
            $module[$i]["ID"] = $row[0];
            $module[$i]["LB"] = $row[1];
            $i++;
            continue;
        }
        //Chargement des sous modules
        if ($row[3] == 0) {
            $smodule[$j]["MD"] = $row[2];
            $smodule[$j]["ID"] = $row[0];
            $smodule[$j]["LB"] = $row[1];
            $smodule[$j]["PR"] = $row[4];
            $j++;
            continue;
        }
        //Chargement des items
        $menu[$k]["MD"] = $row[2];
        $menu[$k]["SM"] = $row[3];
        $menu[$k]["ID"] = $row[0];
        $menu[$k]["LB"] = $row[1];
        $menu[$k]["PR"] = $row[4];
        $k++;
    }

    //print_r($smodule);


//        $mdl = str_replace("/SGS/", "", $_SERVER["PHP_SELF"]);
//        
//        $smdl = array();
//
//        foreach ($smodule as $mdls) {
//            array_push($smdl, trim($mdls["PR"]));
//        }
//
//        if (empty($_SERVER["HTTP_REFERER"])) {
//
//            if (!(in_array($mdl, $smdl))) {
//                if ($mdl != "acceuil/index1.php") {
//                    header("location: http://".$_SERVER["HTTP_HOST"] . "/" .  "SGS" . "/" .  "acceuil/index1.php");
//                }
//            }
//            
//        }
    

    print "<div id=\"smoothmenu1\" class=\"ddsmoothmenu\">
				<ul class=\"topnav\">
					<li><a href=\"" . $path . "acceuil/index1.php\">Accueil</a></li>";
    for ($m = 0; $m < sizeof($module); $m++) {
        echo "<li><a href='#'>" . $module[$m]["LB"] . "</a><ul>";
        for ($sm = 0; $sm < sizeof($smodule); $sm++) {
            if ($smodule[$sm]["MD"] == $module[$m]["ID"]) {
                if (substr($smodule[$sm]["PR"], 0, 1) == "*") {
                    echo "<li><a href='#'>" . $smodule[$sm]["LB"] . "</a><ul>";
                    for ($mn = 0; $mn < sizeof($menu); $mn++)
                        if ($menu[$mn]["SM"] == $smodule[$sm]["ID"])
                            echo"<li><a href='" . $path . $menu[$mn]["PR"] . "'>" . $menu[$mn]["LB"] . "</a></li>";
                    echo "</ul>";
                } else
                    echo"<li><a href='" . $path . $smodule[$sm]["PR"] . "'>" . $smodule[$sm]["LB"] . "</a></li>";
            }
        }
        echo "</ul>";
    }
    print "<li><a href=\"" . $path . "deconnecter.php\">Déconnexion</a></li></ul></div>";
}

?>