// fonction Ajax pour l'affichage de l'index du pompe choisi 
function ajax_index_pompe(magcod, npompe)
{
    //window.location ="./crtlbcn/index_pmp.php?magcod="+magcod+"&npompe="+npompe;
    if (window.XMLHttpRequest)
    {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    }
    else
    {
        // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
    xmlhttp.onreadystatechange = function()
    {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200)
        {
            document.frm.index1.value = xmlhttp.responseText;
            document.frm.index.value = xmlhttp.responseText;
        }
    }
    xmlhttp.open("GET", "./crtlbcn/index_pmp.php?magcod=" + magcod + "&npompe=" + npompe, false);
    xmlhttp.send();
}

// fonction Ajax pour l'affichage de la liste des srvices demandeurs suivant l'affectation du gazoil
function ajax_srv_dem(aff)
{
    //window.location ="./crtlbcn/srv_dem.php?aff="+document.frm.aff.value;
    if (window.XMLHttpRequest)
    {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    }
    else
    {
        // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }

    xmlhttp.onreadystatechange = function()
    {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200)
        {
            document.getElementById("selsrv").innerHTML = xmlhttp.responseText;
        }
    }
    xmlhttp.open("GET", "./crtlbcn/srv_dem.php?aff=" + aff, false);
    xmlhttp.send();
}

// fonction Ajax pour la validation du du num�ro de v�hicule ou code service de la d�tail de la consommation g&zoil
function ajax_valide_nbus_gaz(nbbus, aff, srv)
{
    //window.location ="./crtlbcn/chk_bcn_parc.php?v=2&nbus="+nbus+"&artcod="+artcod;
    if (window.XMLHttpRequest)
    {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    }
    else
    {
        // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
    xmlhttp.onreadystatechange = function()
    {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200)
        {
            var response = xmlhttp.responseXML.documentElement;
	    response.setContentType("text/xml");
            response.setCharacterEncoding("UTF-8");
            var element1 = response.getElementsByTagName('Msg2')[0].firstChild.nodeValue;
            var element2 = response.getElementsByTagName('couleur2')[0].firstChild.nodeValue;
            var element3 = response.getElementsByTagName('err2')[0].firstChild.nodeValue;
            document.getElementById("msgnbus").innerHTML = '<font color="' + element2 + '">' + element1 + '</font>';
            document.frm.errcode.value = element3;
        }
    }
    xmlhttp.open("GET", "./crtlbcn/chk_bcn_bus.php?v=2&nbus=" + nbus + "&artcod=" + artcod + "&type=bus", false);
    xmlhttp.send();
}
// fonction Ajax pour la validation du N� BM 
function ajax_valide_bm(bm)
{
    //	window.location ="./crtlbcn/chk_bcn_bus.php?v=1&artcod="+artcod+"&m="+m+"&nbus="+nbbus+"&type="+type;
    if (window.XMLHttpRequest)
    {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    }
    else
    {
        // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
    xmlhttp.onreadystatechange = function()
    {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200)
        {
            var response = xmlhttp.responseXML.documentElement;
	    response.setContentType("text/xml");  
     	    response.setCharacterEncoding("UTF-8");
            var element1 = response.getElementsByTagName('Msg1')[0].firstChild.nodeValue;
            var element2 = response.getElementsByTagName('couleur1')[0].firstChild.nodeValue;
            var element3 = response.getElementsByTagName('err1')[0].firstChild.nodeValue;
            document.getElementById("msgbm").innerHTML = '<font color="' + element2 + '">' + element1 + '</font>';
            document.frm.errcode.value = element3;
        }
    }
    xmlhttp.open("GET", "./crtlbcn/chk_bcn_bus.php?v=0&bm=" + bm, false);
    xmlhttp.send();
}

// fonction Ajax pour la validation du code de service 
function ajax_valide_srv(srv)
{
    //window.location ="./crtlbcn/chk_bcn_bus.php?v=7&srv="+srv;
    if (window.XMLHttpRequest)
    {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    }
    else
    {
        // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
    xmlhttp.onreadystatechange = function()
    {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200)
        {
            var response = xmlhttp.responseXML.documentElement;
		response.setContentType("text/xml");
            response.setCharacterEncoding("UTF-8");
            var element1 = response.getElementsByTagName('Msg3')[0].firstChild.nodeValue;
            var element2 = response.getElementsByTagName('couleur3')[0].firstChild.nodeValue;
            var element3 = response.getElementsByTagName('err3')[0].firstChild.nodeValue;
            document.getElementById("msgsrv").innerHTML = '<font color="' + element2 + '">' + element1 + '</font>';
            document.frm.errcode.value = element3;
        }
    }
    xmlhttp.open("GET", "./crtlbcn/chk_bcn_bus.php?v=7&srv=" + srv, false);
    xmlhttp.send();
}

// fonction Ajax pour la validation du num�ro de v�hicule essence 
function ajax_valide_imm(imm)
{
    //window.location ="./crtlbcn/chk_bcn_bus.php?v=8&imm"+imm;
    if (window.XMLHttpRequest)
    {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    }
    else
    {
        // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
    xmlhttp.onreadystatechange = function()
    {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200)
        {
            var response = xmlhttp.responseXML.documentElement;
            var element1 = response.getElementsByTagName('Msg3')[0].firstChild.nodeValue;
            var element2 = response.getElementsByTagName('couleur3')[0].firstChild.nodeValue;
            var element3 = response.getElementsByTagName('err3')[0].firstChild.nodeValue;
            document.getElementById("msgimm").innerHTML = '<font color="' + element2 + '">' + element1 + '</font>';
            document.frm.errcode.value = element3;
        }
    }
    xmlhttp.open("GET", "./crtlbcn/chk_bcn_bus.php?v=8&imm=" + imm, false);
    xmlhttp.send();
}

// fonction Ajax pour la validation du code article dans le d�tail BCN 
function ajax_valide_art(artcod, nbbus, type)
{
    //	window.location ="./crtlbcn/chk_bcn_bus.php?v=1&artcod="+artcod+"&m="+m+"&nbus="+nbbus+"&type="+type;
    if (window.XMLHttpRequest)
    {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    }
    else
    {
        // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
    xmlhttp.onreadystatechange = function()
    {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200)
        {
            var response = xmlhttp.responseXML.documentElement;
            var element1 = response.getElementsByTagName('Msg1')[0].firstChild.nodeValue;
            var element2 = response.getElementsByTagName('couleur1')[0].firstChild.nodeValue;
            var element3 = response.getElementsByTagName('err1')[0].firstChild.nodeValue;
            document.getElementById("msgart").innerHTML = '<font color="' + element2 + '">' + element1 + '</font>';
            document.frm.errcode.value = element3;
        }
    }
    var m = 1;
    if (document.frm.mbcnseq.value == "*")
        m = 0;
    xmlhttp.open("GET", "./crtlbcn/chk_bcn_bus.php?v=1&artcod=" + artcod + "&m=" + m + "&nbus=" + nbbus + "&type=" + type, false);
    xmlhttp.send();
}

// fonction Ajax pour la validation du num�ro de bus demand� dans le d�tail BCN 
function ajax_valide_nbus(nbus, artcod)
{
    //window.location ="./crtlbcn/chk_bcn_parc.php?v=2&nbus="+nbus+"&artcod="+artcod;
    if (window.XMLHttpRequest)
    {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    }
    else
    {
        // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
    xmlhttp.onreadystatechange = function()
    {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200)
        {
            var response = xmlhttp.responseXML.documentElement;
            var element1 = response.getElementsByTagName('Msg2')[0].firstChild.nodeValue;
            var element2 = response.getElementsByTagName('couleur2')[0].firstChild.nodeValue;
            var element3 = response.getElementsByTagName('err2')[0].firstChild.nodeValue;
            document.getElementById("msgnbus").innerHTML = '<font color="' + element2 + '">' + element1 + '</font>';
            document.frm.errcode.value = element3;
        }
    }
    xmlhttp.open("GET", "./crtlbcn/chk_bcn_bus.php?v=2&sutil=" + document.frm.suticod.value + "&nbus=" + nbus + "&artcod=" + artcod + "&type=bus", false);
    xmlhttp.send();
}

// fonction Ajax pour la validation du num�ro de compte demand� dans le d�tail BCN 
function ajax_valide_ncpt(ncpt, artcod)
{
    //window.location ="./crtlbcn/chk_bcn_bus.php?v=6&ncpt="+ncpt+"&artcod="+artcod+"&type=cpt"
    if (window.XMLHttpRequest)
    {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    }
    else
    {
        // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
    xmlhttp.onreadystatechange = function()
    {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200)
        {
            var response = xmlhttp.responseXML.documentElement;
            var element1 = response.getElementsByTagName('Msg2')[0].firstChild.nodeValue;
            var element2 = response.getElementsByTagName('couleur2')[0].firstChild.nodeValue;
            var element3 = response.getElementsByTagName('err2')[0].firstChild.nodeValue;
            document.getElementById("msgnbus").innerHTML = '<font color="' + element2 + '">' + element1 + '</font>';
            document.frm.errcode.value = element3;
        }
    }
    xmlhttp.open("GET", "./crtlbcn/chk_bcn_bus.php?v=6&ncpt=" + ncpt + "&artcod=" + artcod + "&type=cpt", false);
    xmlhttp.send();
}

// fonction Ajax pour la validation du num�ro de bus du  consommation gazoil 
//nature = local ou inter bureau
function ajax_valide_nbus_gaz(nbus, nature)
{
    //window.location ="./crtlbcn/chk_bcn_parc.php?v=2&nbus="+nbus+"&artcod="+artcod;
    if (window.XMLHttpRequest)
    {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    }
    else
    {
        // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
    xmlhttp.onreadystatechange = function()
    {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200)
        {
            var response = xmlhttp.responseXML.documentElement;
            var element1 = response.getElementsByTagName('Msg2')[0].firstChild.nodeValue;
            var element2 = response.getElementsByTagName('couleur2')[0].firstChild.nodeValue;
            var element3 = response.getElementsByTagName('err2')[0].firstChild.nodeValue;

            document.getElementById("msgnbus").innerHTML = '<font color="' + element2 + '">' + element1 + '</font>';
            document.frm.errcode.value = element3;
        }
    }

    var m = 1;
    if (document.frm.mbcnseq.value == "*")
        m = 0;
    /*if(m== 1)
     window.location ="./crtlbcn/chk_bcn_bus.php?v=5&m="+m+"&nbus="+nbus+"&nature="+nature+"&type=gaz";*/
    xmlhttp.open("GET", "./crtlbcn/chk_bcn_bus.php?v=5&m=" + m + "&nbus=" + nbus + "&nature=" + nature + "&type=gaz", false);
    xmlhttp.send();
}

// fonction Ajax pour la validation de la quantit� demand� dans le d�tail BCN 
function ajax_valide_qte(qte, artcod, type)
{
    //	window.location ="./crtlbcn/chk_bcn_bus.php?v=3&bcnqdem="+qte+"&artcod="+artcod+"&type="+type;

    if (window.XMLHttpRequest)
    {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    }
    else
    {
        // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
    xmlhttp.onreadystatechange = function()
    {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200)
        {
            var response = xmlhttp.responseXML.documentElement;
            var element1 = response.getElementsByTagName('Msg3')[0].firstChild.nodeValue;
            var element2 = response.getElementsByTagName('couleur3')[0].firstChild.nodeValue;
            var element3 = response.getElementsByTagName('err3')[0].firstChild.nodeValue;
            document.getElementById("msgqte").innerHTML = '<font color="' + element2 + '">' + element1 + '</font>';
            document.frm.errcode.value = element3;
        }
    }
    xmlhttp.open("GET", "./crtlbcn/chk_bcn_bus.php?v=3&bcnqdem=" + qte + "&artcod=" + artcod + "&type=" + type, false);
    xmlhttp.send();
}

// fonction Ajax pour la validation de la quantit� � livr�e dans le d�tail BCN 
function ajax_valide_qte_liv(artcod, qtedem, qteliv, seq)
{
    document.frm.valider.disabled = true;
    //window.location ="./crtlbcn/chk_bcn_bus.php?v=4&bcnqdem="+qtedem+"&artcod="+artcod+"&bcnqliv="+qteliv+"&type=0";
    if (window.XMLHttpRequest)
    {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    }
    else
    {
        // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
    xmlhttp.onreadystatechange = function()
    {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200)
        {
            var response = xmlhttp.responseXML.documentElement;
            var element1 = response.getElementsByTagName('Msg2')[0].firstChild.nodeValue;
            var element2 = response.getElementsByTagName('couleur2')[0].firstChild.nodeValue;
            var element3 = response.getElementsByTagName('err2')[0].firstChild.nodeValue;
            var qteliv = document.getElementById("qteliv_" + seq);
            document.getElementById("msgqte" + seq).innerHTML = '<font color="' + element2 + '">' + element1 + '</font>';
            document.frm.errcode.value = element3;
            if (document.frm.errcode.value != "0")
            {
                //qteliv.focus();
                document.frm.valider.disabled = true;
            }
            else
                document.frm.valider.disabled = false;
        }
    }
    xmlhttp.open("GET", "./crtlbcn/chk_bcn_bus.php?v=4&bcnqdem=" + qtedem + "&artcod=" + artcod + "&bcnqliv=" + qteliv + "&type=0", false);
    xmlhttp.send();
}
// fonction Ajax pour l'ajout d'un nouveau article essence dans le d�tail BCN 
function ajax_add_ess(qte, nbus)
{
    var url = "./crtlbcn/data_tbl_bcnd.php?add=1&artcod=24820094&bcnqdem=" + qte + "&bcnseq=0&nbus=" + nbus + "&type=ess";
    //window.location = url;
    if (window.XMLHttpRequest)
    {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    }
    else
    {
        // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
    /*xmlhttp.onreadystatechange = function()
     {
     if (xmlhttp.readyState==4 && xmlhttp.status==200)
     {
     document.getElementById("tbldetail").innerHTML=xmlhttp.responseText;
     }
     }*/
    xmlhttp.open("GET", url, false);
    xmlhttp.setRequestHeader('Content-Type', "text/xml");
    xmlhttp.send();
}

// fonction Ajax pour l'ajout d'un nouveau article dans le d�tail BCN 
function ajax_add_art(seq, artcod, qte, nbus, srv, type)
{
    var url = "./crtlbcn/data_tbl_bcnd.php?add=1&artcod=" + artcod + "&bcnqdem=" + qte + "&bcnseq=" + seq + "&nbus=" + nbus + "&suticod=" + srv + "&m=" + m + "&type=" + type;
    if ((type == "gaz") || (type == "gazi"))
        url = url + "&rajout=" + document.frm.rajout.checked;
    //window.location = url;
    if (window.XMLHttpRequest)
    {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    }
    else
    {
        // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
    xmlhttp.onreadystatechange = function()
    {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200)
        {
            document.getElementById("tbldetail").innerHTML = xmlhttp.responseText;
        }
    }
    var m = 1;
    if (document.frm.mbcnseq.value == "*")
        m = 0;
    xmlhttp.open("GET", url, false);
    xmlhttp.setRequestHeader('Content-Type', "text/xml");
    xmlhttp.send();
}


// fonction Ajax pour la suppression d'un article dans le d�tail BCN 
function ajax_del_art(seq, type)
{
    //window.location ="./crtlbcn/chk_bcn_parc.php?v=3&artcod="+artcod+"&bcnqdem="+qte;
    if (window.XMLHttpRequest)
    {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    }
    else
    {
        // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
    xmlhttp.onreadystatechange = function()
    {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200)
        {
            document.getElementById("tbldetail").innerHTML = xmlhttp.responseText;
            nbart = document.frm.bcnseq.value;
            nbart--;
            nbart = document.frm.bcnseq.value = nbart;
            if (nbart > 0)
                document.frm.valider.disabled = false;
            else
                document.frm.valider.disabled = true;
        }
    }
    xmlhttp.open("GET", "./crtlbcn/data_tbl_bcnd.php?add=0&suticod=0&nbus=0&seq=" + seq + "&type=" + type, false);
    xmlhttp.setRequestHeader('Content-Type', "text/xml");
    xmlhttp.send();
}

//Affichage de la zone de saisie d�tail BCN
function ajax_aff_detail(type)
{
    //window.location ="./crtlbcn/detail_bcn.php?type="+type;
    if (window.XMLHttpRequest)
    {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    }
    else
    {
        // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
    xmlhttp.onreadystatechange = function()
    {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200)
        {
            document.getElementById("detail").innerHTML = xmlhttp.responseText;
        }
    }
    xmlhttp.open("GET", "./crtlbcn/detail_bcn.php?type=" + type, false);
    xmlhttp.setRequestHeader('Content-Type', "text/xml");
    xmlhttp.send();
}

