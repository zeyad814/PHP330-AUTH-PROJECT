<?php 


function showMessage(&$session)
{

	if(is_array($session))
	{
		foreach($session as $error)
		{
			echo "<div class='alert alert-danger' role='alert'>" .$error. "</div>";
		}
	}


	$session = null;
}

