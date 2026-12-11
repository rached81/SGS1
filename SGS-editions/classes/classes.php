<?php
class classes 
{
function classes()
{
}
///////////////////////////////////////////////////////////////////////////////////////////////////////////
function recherche_tab($element,$tableau)
	{
	$pos = 13;
	for($i=0;$i<count($tableau);$i++)
		{
		if($element==$tableau[$i])
			$pos = $i;
		}
	return $pos;
	}
}
?>
