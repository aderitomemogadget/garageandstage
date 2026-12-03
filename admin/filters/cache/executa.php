cuta<?php 
	$path="../../../core/";
	include $path.'core_files.php';
	include "funcoes.inc.php";
	global $site_shell_url;	
	if(isset($_GET['metodo']) && $_GET['metodo']=='familias')
	{
		$exe_file = $GLOBALS['site_shell_url'] . "admin/filters/cache/do_familias.php";		
		exec('php '.$exe_file.' > /dev/null &');
	}
	elseif(isset($_GET['metodo']) && $_GET['metodo']=='marcas')
	{
		$exe_file = $GLOBALS['site_shell_url'] . "admin/filters/cache/do_marcas.php";		
		exec('php '.$exe_file.' > /dev/null &');
	}
	/* elseif(isset($_GET['metodo']) && $_GET['metodo']=='menu')
	{
		include 'do_menu.php';
	} */
?>