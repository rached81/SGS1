//	fonction ajax
// fonction Ajax pour l'affichage de l'index du pompe choisi 
function ajax_index_pompe(magcod,npompe)
{
	//window.location ="./crtlbcn/index_pmp.php?magcod="+magcod+"&npompe="+npompe;
	if (window.XMLHttpRequest)
  	{
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp=new XMLHttpRequest();
	}
	else
	{
		// code for IE6, IE5
		xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
	}
	xmlhttp.onreadystatechange=function()
	{
	 	if (xmlhttp.readyState==4 && xmlhttp.status==200)
		{
			document.frm.index1.value = xmlhttp.responseText;
			document.frm.index.value = xmlhttp.responseText;
		}
	}
	xmlhttp.open("GET","./crtlbcn/index_pmp.php?magcod="+magcod+"&npompe="+npompe,false);
	xmlhttp.send();
		
}
