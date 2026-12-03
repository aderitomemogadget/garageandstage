<?
	$path="../../core/";
	include $path.'core_files.php';
	include $path.'admin_globals.php';
	include "funcoes.inc.php";

	global $admin_id;
	$dados = getDadosAdministrador($admin_id);
	if(!isset($dados['Permissoes'][14])) die("Sem Permiss&otilde;es");

	// vamos verificar se os campos existem todos na base de dados
	//Vamos verificar se já foi criada a tabela
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$fields=db_list_fields($DB_name,'templates',$db_link);
	$columns=db_num_fields($fields);
	for($i=0;$i < $columns;$i++){$field_array[]=db_field_name($fields,$i);}
	if(!in_array('DateUpdate',$field_array))$res=Runquery($db_link,$DB_name,'ALTER TABLE templates ADD DateUpdate datetime NULL ');


?>