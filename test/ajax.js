function ajax_index_pompe()
{
    //window.location ="./crtlbcn/chk_bcn_parc.php?v=2&nbus="+nbus+"&artcod="+artcod;
    /*  if (window.XMLHttpRequest)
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
     alert(this.response);  
     var element1 = response.getElementsByTagName('Msg2')[0].firstChild.nodeValue;
     var element2 = response.getElementsByTagName('couleur2')[0].firstChild.nodeValue;
     var element3 = response.getElementsByTagName('err2')[0].firstChild.nodeValue;
     document.getElementById("msgnbus").innerHTML = '<font color="' + element2 + '">' + element1 + '</font>';
     document.frm.errcode.value = element3;
     }
     }
     xmlhttp.open("GET", "reponce.php", false);
     xmlhttp.send(); */

    $.ajax({
        type: "GET",
        url: "reponce.php",
        dataType: "xml",
        success: function(xml) {
            alert($(xml).find('Msg2').text());
        }
    });
}

