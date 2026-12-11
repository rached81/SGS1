<style>
* { font-family:Arial; }
h2 { padding:0 0 5px 5px; }
h2 a { color: #224f99; }
a { color:#999; text-decoration: none; font-size:16px; }
a:hover { color:#802727; }
p { padding:0 0 0 0;left:0px;border:0px solid red;text-align:left; }	
input { padding:5px; border:1px solid #999; border-radius:4px; -moz-border-radius:4px; -web-kit-border-radius:4px; -khtml-border-radius:4px; }?

a.back{
	width:256px;
	height:73px;
	position:fixed;
	bottom:15px;
	right:15px;
	background:#fff url(../../codrops_back.png) no-repeat top left;
	z-index:1;
	cursor:pointer;
}
a.activator2{
	width:153px;
	height:150px;
	position:absolute;
	top:0px;
	left:0px;
	z-index:1;
	cursor:pointer;
}
/* Style for overlay and box */
.overlay2{
	background:transparent url(images/overlay.png) repeat top left;
	position:fixed;
	top:0px;
	bottom:0px;
	left:0px;
	right:0px;
	z-index:100;
}
.box2{
	position:fixed;
	top:-700px;
	left:15%;
	right:15%;
	height:400px;
	background-color:#fff;
	color:#7F7F7F;
	padding:20px;
	border:2px solid #ccc;
	-moz-border-radius: 20px;
	-webkit-border-radius:20px;
	-khtml-border-radius:20px;
	-moz-box-shadow: 0 1px 5px #333;
	-webkit-box-shadow: 0 1px 5px #333;
	z-index:101;
}
.box2 h1{
	border-bottom: 1px dashed #7F7F7F;
	margin:-20px -20px 0px -20px;
	padding:10px;
	background-color:#003366;
	color:#ffffff;
	-moz-border-radius:20px 20px 0px 0px;
	-webkit-border-top-left-radius: 20px;
	-webkit-border-top-right-radius: 20px;
	-khtml-border-top-left-radius: 20px;
	-khtml-border-top-right-radius: 20px;
}
a.boxclose2{
	float:right;
	width:26px;
	height:26px;
	background:transparent url(images/cancel.png) repeat top left;
	margin-top:-30px;
	margin-right:-30px;
	cursor:pointer;
}

</style>
<?php

require_once("classes/STK.php");
$stk = new STK();

$arg = array();
$nbr = intval($_POST["nbr"]);
for($i=0;$i<$nbr;$i++){
	if(isset($_POST["operateur".$i."1"])){
		$arg[$i][0] = $_POST["jonction".$i];
		$arg[$i][1] = $_POST["table".$i];
		$arg[$i][2] = $_POST["operande".$i];
		$arg[$i][3] = $_POST["operateur".$i."1"];
		$arg[$i][4] = $_POST["operateur".$i."2"];
		//echo 
	}
}

$tab = $stk->select_multi_critere($arg);
?>
<form name="frm" id="frm" method="post" action="index2.php">
<input type="hidden" name="nbr" id="nbr" value="1" />
<table width="100%" border="0" class="titre">
	<tr height="68">
		<td colspan="6">
			<table width="100%" cellpadding="0" cellspacing="0" class="titre" dir="rtl">
				<tr>
								
					<td height="70" align="center" background="images/tableaux/vide.jpg" style="background-repeat:repeat-x"><a href="#" id="activator2" class="nav">Formulaire de recherche</a></td>
				</tr>
			</table>
		</td>			
	</tr>
	
	<!--	debut : formulaire de recherche	-->
	<tr>
		<td colspan="6" align="center">			
			<div class="overlay2" id="overlay2" style="display:none;"></div>
			<div class="box2" id="box2">
				<a class="boxclose2" id="boxclose2">Ajout</a>
				<h1 align="center">Formulaire de recherche</h1>

				<div style="overflow:hidden; overflow-x: hidden;overflow-y: auto; height:350px; ">	
					<h2><a href="#" id="addScnt">Nouveau critere</a></h2>

					<div id="p_scents">
						<p>
							<label for="p_scnts">
								<table border="0" cellpadding="0" cellspacing="0">
									<tr>									
										<td width="10%">&nbsp;</td>
										<td width="15%">
											<select name="table1" id="table1">
												<option value="1">Article</option>
												<option value="2">Groupe</option>
												<option value="3">Sous groupe</option>
												<option value="4">Exercice</option>
												<option value="5">Magasin</option>
											</select>
										</td>
										<td width="20%">
											<select name="operande1" id="operande1" onchange="javascript:Choix_operande(1);">
												<option value="1">Egale à</option>
												<option value="2">Différent de</option>
												<option value="3">Supérieur à</option>
												<option value="4">Inférieur à</option>
												<option value="5">Compris entre</option>
												<option value="6">Non compris</option>
												<option value="7">Dans la liste suivante</option>	
											</select>
										</td>
										<td width="10%"><input type="text" name="operateur11" id="operateur11" /></td>
										<td width="5%" align="left"><input type="button" value="Liste" id="liste1" onclick="javascript:Pop(1,'frm','operateur11');" style="visibility:hidden" /></td>
										<td width="10%"><input type="text" id="label1" value="et : " style="visibility:hidden; border:none" readonly="yes" /></td>
										<td width="10%"><input type="text" name="operateur12" id="operateur12" style="visibility:hidden" /></td>
										<td width="20%">&nbsp;</td>
									</tr>
								</table>
							</label>
						</p>
					</div>
					<h2><a href="#" id="valider">Valider</a></h2>
				</div>
			</div>
		</td>
	</tr>
	<!--	fin : formulaire de recherche	-->
</table>
</form>
	
<!-- The JavaScript -->
<script type="text/javascript" src="jquery-1.3.2.js"></script>

<script type="text/javascript">
$(function() {
		var scntDiv = $('#p_scents');
		var i = $('#p_scents p').size() + 1;
				
		$("#valider").click(function(){
			
			pass = true;
			
			for(j=1;j<i;j++){
				var operande = $("#operande"+j+" :selected").val();
				
				if($("#operateur"+j+"1").val() == "")	pass = false;
				
				if(operande=="5" || operande=="6"){
					if($("#operateur"+j+"2").val() == "")	pass = false;
				}
			}
			if(pass){
				document.frm.action = "index.php";
				document.frm.method = "post"; 
				document.frm.submit();
			}
			else{
				alert("Veuillez remplir tous les champs du formulaire!");
			}
		});
		
		$('#addScnt').live('click', function() {
				$('<p><label for="p_scnts"><table border="0" cellpadding="0" cellspacing="0"><tr><td width="10%"><select name="jonction' + i +'"><option value="ET">ET</option><option value="OU">OU</option></select></td><td width="15%"><select name="table' + i +'" id="table' + i +'"><option value="1">Article</option><option value="2">Groupe</option><option value="3">Sous groupe</option><option value="4">Exercice</option><option value="5">Magasin</option></select></td><td width="20%"><select name="operande' + i +'" id="operande' + i +'" onchange="javascript:Choix_operande(' + i +');"><option value="1">Egale à</option><option value="2">Différent de</option><option value="3">Supérieur à</option><option value="4">Inférieur à</option><option value="5">Compris entre</option><option value="6">Non compris</option><option value="7">Dans la liste suivante</option>	</select></td><td width="10%"><input type="text" name="operateur' + i +'1" id="operateur' + i +'1" /></td><td align=left width="5%"><input type="button" value="Liste" id="liste' + i +'" onclick="javascript:Pop(' + i + ',\'frm\',\'operateur' + i +'1\');" style="visibility:hidden" /></td><td width="10%"><input type="text" id="label' + i +'" value="et : " style="visibility:hidden; border:none" readonly="yes" /></td><td width="10%"><input type="text" name="operateur' + i +'2" id="operateur' + i +'2" style="visibility:hidden" /></td><td width="20%">&nbsp;<a href="#" id="remScnt">Annuler</a></td></tr></table></label></p>').appendTo(scntDiv);
				i++;
				document.frm.nbr.value = i;
				return false;
		});
		
		$('#remScnt').live('click', function() { 
				if( i > 2 ) {
						$(this).parents('p').remove();
				}
				return false;
		});
});

</script>

<script type="text/javascript">
	$(function() {
		$('#activator2').click(function(){
			$('#overlay2').fadeIn('fast',function(){
				$('#box2').animate({'top':'100px'},700);
			});
		});
		$('#boxclose2').click(function(){
			$('#box2').animate({'top':'-600px'},1000,function(){
				$('#overlay2').fadeOut('fast');
			});
		});

	});
</script>

<script language="javascript">
function Choix_operande(i){
	var operande = document.frm.elements["operande"+i].value;
	
	if(operande=="1" || operande=="2" || operande=="3" || operande=="4"){
		document.frm.elements["liste"+i].style.visibility = "hidden";
		document.frm.elements["label"+i].style.visibility = "hidden";
		document.frm.elements["operateur"+i+"2"].style.visibility = "hidden";
	}
	else if(operande=="5" || operande=="6"){
		document.frm.elements["liste"+i].style.visibility = "hidden";
		document.frm.elements["label"+i].style.visibility = "visible";
		document.frm.elements["operateur"+i+"2"].style.visibility = "visible";
	}
	else{
		document.frm.elements["liste"+i].style.visibility = "visible";
		document.frm.elements["label"+i].style.visibility = "hidden";
		document.frm.elements["operateur"+i+"2"].style.visibility = "hidden";
	}
}				

function Pop(i,frm,ch){
	var table  = document.frm.elements["table"+i].value;
	var liste  = document.frm.elements["operateur"+i+"1"].value;
		
	switch(table){
		case "1" : var fichier = 'listes/article.php?liste='+liste;break;
		case "2" : var fichier = 'listes/groupe.php?liste='+liste;break;
		case "3" : var fichier = 'listes/sous_groupe.php?liste='+liste;break;
		case "4" : var fichier = 'listes/exercice.php?liste='+liste;break;
		case "5" : var fichier = 'listes/magasin.php?liste='+liste;break;
	}
	
	var config = "menubar=no, status=no, scrollbars=yes, resizable=no, menubar=no, width=500, height=300";	
	window.open(fichier+"&frm="+frm+"&ch="+ch,"liste",config).focus();
}

function Valider_recherche()
	{
	var j = $('#p_scents p').size() + 1;
	pass = true;
	
	for(c=1;c<j-1;c++){
		var operande = document.frm.elements["operande"+j].value;
		alert(operande);
		if(operande=="1" || operande=="2" || operande=="3" || operande=="4"){
			if(document.frm.elements["operateur"+j+"1"].value = "")	pass = false;
		}
		else if(operande=="5" || operande=="6"){
			if(document.frm.elements["operateur"+j+"1"].value = "")	pass = false;
			if(document.frm.elements["operateur"+j+"2"].value = "")	pass = false;
		}
		else{
			if(document.frm.elements["operateur"+j+"1"].value = "")	pass = false;
		}
	}
	alert(pass);
	document.frm.action = "index_patients2.php";	
	document.frm.methode = "post";
	//document.frm.submit();
	}
</script>
		
