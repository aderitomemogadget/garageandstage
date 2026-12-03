<?php
header("Content-Type: text/html; charset=utf-8", true);
$path = '../core/';
include $path . 'core_files.php';

global $DB_host,$DB_user,$DB_pass,$DB_name;
$hConn = db_opendb_conection($DB_host,$DB_user,$DB_pass);

echo '<link rel="stylesheet" type="text/css" media="all" href="'.SITE_HTTP_URL.'layout/'.PROJETO.'/css/css_external/global_v_'.dumpcache.'.css">';

show_content($GLOBALS['termos_page_id']);