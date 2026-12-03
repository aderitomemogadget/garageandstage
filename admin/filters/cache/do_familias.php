<?php 
	header('Content-Type: text/html; charset=utf-8'); set_time_limit(0); ini_set('memory_limit','500M');$gera_lingua = 'pt';$filtro_ordem = '';	$pagina = ''; $ss_pagina = '';
   	
	// $path = '/home/www/domesticos.pt/public_html/core/';
	// $path2 = "/home/www/domesticos.pt/public_html/admin/filters/cache/";
	
	$path = '/var/www/dev/casalves/core/';
	$path2 = "/var/www/dev/casalves/admin/filters/cache/";
	
	require_once $path.'core_files.php';
	require_once $path2."funcoes.inc.php";
	global $site_shell_url,$DB_host,$DB_user,$DB_pass,$DB_name;	

	$target_on = $site_shell_url . 'files/filtros/familias.temp';
	
	if(file_exists($target_on))
	{
		$cache_life = 60*60*3; //caching time, in seconds
		$filemtime = filemtime($target_on);		
		if (!$filemtime or (time() - $filemtime >= $cache_life))unlink($target_on);
	}

	if(!file_exists($target_on) || $dev==1)
	{
		
		$fp2 = fopen($target_on, "w");
		fwrite($fp2, 1);
		fclose($fp2);
		
		if(!is_dir($GLOBALS['site_shell_url'].'files/filtros_familias_tmp/')) mkdir($GLOBALS['site_shell_url'].'files/filtros_familias_tmp/', 0777, true);
		if(!is_dir($GLOBALS['site_shell_url'].'files/filtros_familias/')) mkdir($GLOBALS['site_shell_url'].'files/filtros_familias/', 0777, true);
		
		$db_link = db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$obj = new DataObj;	
		
		$fam = 1;
		$sql = 'SELECT fam_id'.$fam.' FROM filters_products WHERE fam_id'.$fam.' > 0 AND Flag=1 AND filtro_active=1 GROUP BY fam_id'.$fam;
		$obj->db_open($db_link,$DB_name,$sql);
		if(!$obj->EOF())
		{
			while(!$obj->EOF())
			{			

				gera_familias($obj->db_data['fam_id'.$fam]);			
				$obj->db_next();
			}
		}
		$obj->db_close();
		$fam = 2;
		$sql = 'SELECT fam_id'.$fam.' FROM filters_products WHERE fam_id'.$fam.' > 0 AND Flag=1 AND filtro_active=1 GROUP BY fam_id'.$fam;
		$obj->db_open($db_link,$DB_name,$sql);
		if(!$obj->EOF())
		{
			while(!$obj->EOF())
			{			
				gera_familias($obj->db_data['fam_id'.$fam]);			
				$obj->db_next();
			}
		}
		$obj->db_close();
		
		@unlink($target_on);
		
		if(is_dir($GLOBALS['site_shell_url'].'files/filtros_familias_tmp/'))
		{
			if(rename($GLOBALS['site_shell_url'].'files/filtros_familias/', $GLOBALS['site_shell_url'].'files/filtros_familias_bk/'))
			{
				if(is_dir($GLOBALS['site_shell_url'].'files/filtros_familias_bk/'))
				{
					if(rename($GLOBALS['site_shell_url'].'files/filtros_familias_tmp/', $GLOBALS['site_shell_url'].'files/filtros_familias/')) deleteDir($GLOBALS['site_shell_url'].'files/filtros_familias_bk/'); 
				}
			}
		}
	}
?>