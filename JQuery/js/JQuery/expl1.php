<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Document sans titre</title>
<link href="./css/redmond/jquery-ui-1.8.16.custom.css" type="text/css"/>
<script src="./js/jquery-1.6.2.min.js" language="javascript" type="text/javascript"> </script>
<script src="./js/jquery-ui-1.8.16.custom.min.js" language="javascript" type="text/javascript"> </script>
</head>
<style>
/* Navbar */
.topnav{margin:0;padding:0;list-style-type:none;width:auto;position:relative;display:block;height:36px;text-transform:uppercase;font-size:12px;font-weight:bold;background:transparent url("bgOFF.gif") repeat-x top left;font-family:Helvetica,Arial,Verdana,sans-serif;border-bottom:4px solid #336666;border-top:1px solid #C0E2D4;}
.topnav>li{display:block;float:left;margin:0;pading:0;}
.topnav>li>a{display:block;float:left;color:#874B46;text-decoration:none;padding:12px 20px 0 20px;height:24px;background:transparent url("bgDIVIDER.gif") no-repeat top right;}
.topnav>li>a:hover, .topnav>li:hover, .topnav .hover{background:transparent url("bgHOVER.gif") no-repeat top right;}
.topnav>li>a.current,.topnav  li a.current:hover{color:#fff;background:transparent url("bgON.gif") no-repeat top right;}
 
/* submenu */
.topnav .submenu{display:none;position:absolute;top:36px;background-color:#eee;border-top:4px solid #336666;border-bottom:2px solid #336666;z-index:10;}
.topnav .submenu ul{}
 
/* submenu_javascript styles */
.submenu_javascript{
    width:280px;
    font-size:10px;
}
.submenu_javascript ul{
    list-style: none;
    margin: 0px;
    padding: 0px;
}
 
.submenu_javascript li{
    width:100px;
    height: 40px;
    padding:10px;
    background-color: silver;
    float: left;
    margin:10px;
    -moz-border-radius: 15px;
    border-radius: 15px;
}
 
.submenu_javascript li:hover{
    background-color: lightblue;
    cursor: pointer;
}
 
.submenu_javascript li span{
    font-size:smaller;
    font-style: italic;
}
 
/* submenu_totorial styles */
.submenu_tutorial{
    width:150px;
}
.submenu_tutorial ul{
    list-style: none;
    margin: 0px;
    padding: 0px;
}
.submenu_tutorial li{
    padding:5px;
}
.submenu_tutorial li:hover{
    background-color:silver;
}
 
</style>

<script type="text/javascript" src="scriptbreaker-dropdownpanel-1.0.js"></script>
<script language="JavaScript">
    $(document).ready(function() {
        $(".topnav").dropDownPanels({
            speed: 250,
            resetTimer: 1000
        });
    });
</script>
 
<ul class="topnav">
    <li><a href="http://www.scriptbreaker.com" target="scriptbreaker" class="current">Home</a></li>
    <li><a href="#">JavaScript</a>
        <div class="submenu submenu_javascript">
            <ul>
                <li><a href="">Link title</a>
<span>Link description</span></li>
                <li><a href="">Link title</a>
<span>Link description</span></li>
                <li><a href="">Link title</a>
<span>Link description</span></li>
                <li><a href="">Link title</a>
<span>Link description</span></li>
                <li><a href="">Link title</a>
<span>Link description</span></li>
                <li><a href="">Link title</a>
<span>Link description</span></li>
            </ul>
 
        </div>
    </li>
    <li><a href="#">Tutorials</a>
        <div class="submenu submenu_tutorial">
            <ul>
                    <li><a href="#">June 2010</a><div class="submenu submenu_javascript">
						<ul>
						 	<li><a href="#">1</a></li>
                    		<li><a href="#">2</a></li>
                    		<li><a href="#">3</a></li>
						</ul>
					</div></li>
					</li>
                    <li><a href="#">May 2010</a></li>
                    <li><a href="#">April 2010</a></li>
                    <li><a href="#">March 2010</a></li>
                    <li><a href="#">February 2010</a></li>
                    <li><a href="#">January 2010</a></li>
                    <li><a href="#">December 2009</a></li>
                    <li><a href="#">November 2009</a></li>
                    <li><a href="#">October 2009</a></li>
                    <li><a href="#">September 2009</a></li>
                    <li><a href="#">August 2009</a></li>
                    <li><a href="#">July 2009</a></li>
            </ul>
        </div>
    </li>
    <li>
        <a href="http://www.scriptbreaker.com/contact/" target="_blank">Contact</a>
        <div class="submenu" style="left:50px;">
            <img src="free-icons-round-up-69.jpg">
        </div>
    </li>
    <li><a href="#">Upload script</a></li>
</ul>
<body>
<form action="">
<table width="200" border="1">
  <tr>
    <td>Login</td>
    <td><input type="text"  required ="ture"/></td>
  </tr>
  <tr>
    <td>Password</td>
    <td><input type="text" /></td>
  </tr>
</table>
<p>
  <input type="submit" value="Valider"/>
</p>
</form>
</body>
</html>
