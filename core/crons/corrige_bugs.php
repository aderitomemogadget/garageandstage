<?php
///////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////// ATENÇÃO, NOVO SCRIPT, FAZER BACKUP ANTES DE MODIFICAR ///////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////

$path=dirname( __FILE__ ) . '/../../core/';
require_once $path.'settings.php';
require_once $path.'db_engine.php';


echo 'A iniciar script'."\n";

error_reporting(E_ERROR);
ini_set('display_errors',1);
ini_set('max_execution_time','60000');
ini_set('max_input_time','60000');
ini_set('memory_limit','-1');

$rs=new DataObj;

global $DB_host,$DB_user,$DB_pass, $DB_name;
$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);

echo "Agora vamos otimizar algumas tabelas que devem ter lixo\n";
echo "products_objs\n";
$rs->db_open($db_link, $DB_name, 'SELECT * FROM products_objs WHERE obj_type_id NOT IN (SELECT ID FROM products) ');
while(!$rs->EOF())
{
echo	$obj_id = $rs->db_data['obj_id'];
	$res=Runquery($db_link, $DB_name, 'DELETE FROM  products_objs WHERE  obj_id = '.$obj_id);
	$rs->db_next();
}
$rs->db_close();

echo "products_objs_lang\n";
$rs->db_open($db_link, $DB_name, 'SELECT * FROM products_objs_lang WHERE ID_PAI NOT IN (SELECT obj_id FROM products_objs) ');
while(!$rs->EOF())
{
echo	$ID = $rs->db_data['ID'];
	$res=Runquery($db_link, $DB_name, 'DELETE FROM  products_objs_lang WHERE ID = '.$ID);
	//delete
	$rs->db_next();
}
$rs->db_close();


echo "filters_products\n";
$rs->db_open($db_link, $DB_name, 'SELECT * FROM filters_products WHERE prod_id NOT IN (SELECT ID FROM products) ');
while(!$rs->EOF())
{
echo	$filtro_id = $rs->db_data['filtro_id'];
	$res=Runquery($db_link, $DB_name, 'DELETE FROM  filters_products WHERE filtro_id = '.$filtro_id);
	//delete
	$rs->db_next();
}
$rs->db_close();



echo "produtos_sugestoes\n";

$rs->db_open($db_link, $DB_name, 'SELECT * FROM produtos_sugestoes WHERE ID_Prod NOT IN (SELECT ID FROM products) ');
while(!$rs->EOF())
{
echo	$ID = $rs->db_data['ID'];
	$res=Runquery($db_link, $DB_name, 'DELETE FROM  produtos_sugestoes WHERE ID = '.$ID);
	//delete
	$rs->db_next();
}
$rs->db_close();



$rs->db_open($db_link, $DB_name, 'SELECT * FROM produtos_sugestoes WHERE ID_Prod2 NOT IN (SELECT ID FROM products) ');
while(!$rs->EOF())
{
echo	$ID = $rs->db_data['ID'];
	$res=Runquery($db_link, $DB_name, 'DELETE FROM  produtos_sugestoes WHERE ID = '.$ID);
	//delete
	$rs->db_next();
}
$rs->db_close();



echo "produtos_opcoes\n";

$rs->db_open($db_link, $DB_name, 'SELECT * FROM produtos_opcoes WHERE ID_Prod NOT IN (SELECT ID FROM products) ');
while(!$rs->EOF())
{
echo	$ID = $rs->db_data['ID'];
	$res=Runquery($db_link, $DB_name, 'DELETE FROM  produtos_opcoes WHERE ID = '.$ID);
	//delete
	$rs->db_next();
}
$rs->db_close();



$rs->db_open($db_link, $DB_name, 'SELECT * FROM produtos_opcoes WHERE ID_Prod2 NOT IN (SELECT ID FROM products) ');
while(!$rs->EOF())
{
echo	$ID = $rs->db_data['ID'];
	$res=Runquery($db_link, $DB_name, 'DELETE FROM  produtos_opcoes WHERE ID = '.$ID);
	//delete
	$rs->db_next();
}
$rs->db_close();



echo "encomendas_temp\n";

$rs->db_open($db_link, $DB_name, 'SELECT * FROM encomendas_temp WHERE ID_Produto NOT IN (SELECT ID FROM products) ');
while(!$rs->EOF())
{
echo	$ID = $rs->db_data['ID'];
	$res=Runquery($db_link, $DB_name, 'DELETE FROM  encomendas_temp WHERE ID = '.$ID);
	//delete
	$rs->db_next();
}
$rs->db_close();


echo "products_families_obj\n";

$rs->db_open($db_link, $DB_name, 'SELECT * FROM products_families_obj WHERE ID_PROD NOT IN (SELECT ID FROM products) ');
while(!$rs->EOF())
{
echo	$ID = $rs->db_data['ID'];
	$res=Runquery($db_link, $DB_name, 'DELETE FROM  products_families_obj WHERE ID = '.$ID);
	//delete
	$rs->db_next();
}
$rs->db_close();



echo "products_images\n";

$rs->db_open($db_link, $DB_name, 'SELECT * FROM products_images WHERE ID_ORG NOT IN (SELECT ID FROM products) ');
while(!$rs->EOF())
{
echo	$ID = $rs->db_data['ID'];
	$res=Runquery($db_link, $DB_name, 'DELETE FROM  products_images WHERE ID = '.$ID);
	//delete
	$rs->db_next();
}
$rs->db_close();





echo "logs_crons\n";
$res=Runquery($db_link, $DB_name, 'DELETE FROM logs_crons where Data < (CURRENT_DATE() - INTERVAL 1 MONTH) ');



?>