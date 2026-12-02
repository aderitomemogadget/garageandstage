<?php
$path=dirname( __FILE__ ) . '/../core/';
require_once $path."core_files.php";	
error_reporting(E_ALL);
ini_set('display_errors',0);
header('Content-Type: text/html; charset=utf-8');
ini_set("max_execution_time","60000");
ini_set("max_input_time","60000");
ini_set("memory_limit","-1");

if(isset($_GET['ref_upd']) && $_GET['ref_upd']!='')
{
	
	global $DB_host,$DB_user,$DB_pass,$DB_name,$prev,$online_edit;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	
	$rs=new DataObj;
	
	$sql='SELECT ID FROM products WHERE Ref="'.$_GET['ref_upd'].'"';
	// echo $sql;
	$rs->db_open($db_link,$DB_name,$sql);
	if(!$rs->EOF())
	{
		$produto_id=$rs->db_data['ID'];
		$sql='
				UPDATE products_objs 
				SET
					obj_pvp=obj_pvp2 
				WHERE 
					obj_type_id="'.$produto_id.'"
		';
		$res=Runquery($db_link,$DB_name,$sql);
		if($res) echo $_GET['ref_upd'].' - ATUALIZADA';
		else echo $_GET['ref_upd'].' - ERRO';
	}
	$rs->db_close();
}
elseif(isset($_GET['filtr_upd']) && $_GET['filtr_upd']==1)
{	
	passthru('(php '.$GLOBALS['site_shell_url'].'admin/filters/cache/do_familias.php  > /dev/null &)&&(php '.$GLOBALS['site_shell_url'].'admin/filters/cache/do_marcas.php  > /dev/null &)');	
}
elseif(isset($_GET['filtr_upd']) && $_GET['filtr_upd']==2)
{	
	
	global $DB_host,$DB_user,$DB_pass,$DB_name,$prev,$online_edit;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$sql='
			UPDATE products_objs 
			SET
				obj_pvp=obj_pvp2 
			WHERE 
				obj_pvp2 < obj_pvp
				AND obj_pvp2 > 0
		';
	$res=Runquery($db_link,$DB_name,$sql);
	
	if($res) passthru('(php '.$GLOBALS['site_shell_url'].'admin/filters/cache/do_familias.php  > /dev/null &)&&(php '.$GLOBALS['site_shell_url'].'admin/filters/cache/do_marcas.php  > /dev/null &)');	
}
?>