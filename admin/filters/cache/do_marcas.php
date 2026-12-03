<?php 
header('Content-Type: text/html; charset=utf-8'); set_time_limit(0); ini_set('memory_limit','500M');$gera_lingua = 'pt';$filtro_ordem = '';	$pagina = ''; $ss_pagina = '';
   
   	// $path = '/home/www/domesticos.pt/public_html/core/';
	// $path2 = "/home/www/domesticos.pt/public_html/admin/filters/cache/";
		
	$path = '/var/www/dev/casalves/core/';
	$path2 = "/var/www/dev/casalves/admin/filters/cache/";
		
	require_once $path.'core_files.php';
	require_once $path2."funcoes.inc.php";
	global $site_shell_url,$DB_host,$DB_user,$DB_pass,$DB_name;	

	
	$target_on = $site_shell_url . 'files/filtros/marcas.temp';	
	
	if(file_exists($target_on))
	{
		$cache_life = 60*60*3; //caching time, in seconds
		$filemtime = filemtime($target_on);		
		if (!$filemtime or (time() - $filemtime >= $cache_life))unlink($target_on);
	}
	
	if(!file_exists($target_on))
	{
		$fp2 = fopen($target_on, "w");
		fwrite($fp2, 1);
		fclose($fp2);	
		
		if(!is_dir($GLOBALS['site_shell_url'].'files/filtros_marcas_tmp/')) mkdir($GLOBALS['site_shell_url'].'files/filtros_marcas_tmp/', 0777, true);
		if(!is_dir($GLOBALS['site_shell_url'].'files/filtros_marcas/')) mkdir($GLOBALS['site_shell_url'].'files/filtros_marcas/', 0777, true);
				
		$db_link = db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$obj = new DataObj;
		$sql = 'SELECT marca_id FROM filters_products WHERE marca_id  AND Flag=1 AND filtro_active=1 GROUP BY marca_id';
		$obj->db_open($db_link, $DB_name, $sql);
		if(!$obj->EOF())
		{
			while(!$obj->EOF())
			{				
				gera_marcas($obj->db_data['marca_id']);			
				$obj->db_next();
			}
		}
		$obj->db_close();
		@unlink($target_on);
		
		if(is_dir($GLOBALS['site_shell_url'].'files/filtros_marcas_tmp/'))
		{
			if(rename($GLOBALS['site_shell_url'].'files/filtros_marcas/', $GLOBALS['site_shell_url'].'files/filtros_marcas_bk/'))
			{
				if(is_dir($GLOBALS['site_shell_url'].'files/filtros_marcas_bk/'))
				{
					if(rename($GLOBALS['site_shell_url'].'files/filtros_marcas_tmp/', $GLOBALS['site_shell_url'].'files/filtros_marcas/'))  deleteDir($GLOBALS['site_shell_url'].'files/filtros_marcas_bk/'); 
				}
			}
		}
	}
?>
