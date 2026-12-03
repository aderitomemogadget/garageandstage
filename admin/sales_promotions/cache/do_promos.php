<?php	
header('Content-Type: text/html; charset=utf-8'); 
set_time_limit(0); 
ini_set('memory_limit','-1');
$gera_lingua = 'pt';
$filtro_ordem = '';
$pagina = ''; 
$ss_pagina = '';   		
$path = dirname( __FILE__ ) .'/../../../core/';	
$path2 = dirname( __FILE__ ) .'/../../../admin/sales_promotions/cache/';	
// $path2 = "/var/www/lojas/cosmeticdelivery.com/admin/sales_promotions/cache/";		
// $path = '/var/www/html/core/';	// $path2 = "/var/www/html/admin/sales_promotions/cache/";		
require_once $path.'core_files.php';	
require_once $path2."funcoes.inc.php";	
global $site_shell_url,$DB_host,$DB_user,$DB_pass,$DB_name;		


gera_promos();
?>