/*
	Page pour regoupper toutes les fonctions de control qui pourront etre utiliser dans L'appliaction Gestion des Stock

*/

function JSTest() {
JSMess();
}

function JSTest_text(champ) {
	var regex = /^([a-zA-Z0-9]+)$/;
//var regex = /[abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789]/;
//   var regex = /[0-9]$/;
//   var regex = /[^é]/;
	   if(!regex.test(champ.value)&&champ.value!="")
   {
		JSError_text();
		return false;
   }
   else
   {
		JSOk_text()
		return true;
   }

}

/* pas encore utilisée*/
function JSAff(aff)
{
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
			document.getElementById("selsrv").innerHTML = xmlhttp.responseText;
		}
	}
	xmlhttp.open("GET","./crtlbcn/srv_dem.php?aff="+aff,false);
	xmlhttp.send();
}

function JSMess()
{
		document.getElementById("msg_mess").innerHTML = "";
		document.getElementById("msg_mess").innerHTML = "<font color='#FF0000'>Message B.C.N </font>";
//		document.frm.bcndate.focus();
		return 0;
}

function JSError_text()
{
//		document.getElementById("msg_error").innerHTML = "";
		document.getElementById("msg_error").innerHTML = "<font color='#FF0000'>Vous ne devez pas utiliser des caract&egraveres sp&eacuteciaux</font>";
		return 0;
}
function JSOk_text()
{
		document.getElementById("msg_error").innerHTML = "";
//		document.getElementById("msg_error").innerHTML = "<font color='#FF0000'>Vous ne devez pas utiliser des caract&egraveres sp&eacuteciaux</font>";
		return 0;
}
