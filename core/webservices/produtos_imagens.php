<?php
header('Content-Type: text/html; charset=utf-8');
ini_set("max_execution_time","0");
ini_set("max_input_time","60000");
ini_set("memory_limit","-1");

// exit;
set_time_limit(0);
$path=dirname( __FILE__ ).'/../../core/';
require_once $path.'settings.php';
require_once $path.'db_engine.php';
error_reporting(E_ERROR | E_WARNING);
ini_set('display_errors',0);
global $site_http_url,$DB_host,$DB_user,$DB_pass,$DB_name,$site_shell_url;

if(isset($_POST) && !empty($_POST))
{
	$file_t = $site_shell_url.'files/post_log_produtos_imagens_'.date('Y_m_d_H_i_s').'.txt';
	file_put_contents($file_t, print_r($_POST,true));
}
elseif(isset($_GET) && !empty($_GET))
{
	$file_t = $site_shell_url.'files/get_log_produtos_imagens_'.date('Y_m_d_H_i_s').'.txt';
	file_put_contents($file_t, print_r($_GET,true));
}

$file=$site_shell_url.'files/produtos_'.date('Y_m_d').'.json';
if(isset($_POST['prod']) && $_POST['prod']!='')
{
	// $json_str=rtrim($_POST['prod']);
	// if(file_put_contents($file,$json_str))
	// {
	// 	exec('php '.$path.'webservices/produtos.php 1 > /dev/null &');
	// 	echo 'POST RECEBIDO';
	// }
	// else
	// {
	// 	echo 'PROBLEMA COM POST';
	// }
	// exit;
}
elseif(isset($_GET['ref']) && !empty($_GET['ref']))
{
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;
	$ref = $_GET['ref'];
	$return = '';
	$sql ="SELECT p.ID, pi.img_ext, pi.Ordem FROM products p INNER JOIN products_images pi ON pi.ID_ORG = p.ID WHERE p.ref LIKE '%".$ref."%'";
	// var_dump($sql);
	$rs->db_open($db_link,$DB_name,$sql);
	if(!$rs->EOF())
	{
		while (!$rs->EOF()) 
		{
			$ID = $rs->db_data['ID'];;
			$ext = $rs->db_data['img_ext'];
			$Ordem = $rs->db_data['Ordem'];

			$filename = $site_shell_url.'files/products/'.$ID.'_'.$Ordem.'.'.$ext;
			// var_dump($filename);
			if(file_exists($filename))
			{
				$img = $site_http_url.'files/products/'.$ID.'_'.$Ordem.'.'.$ext;
				$return .=$img.';';
			}

			$rs->db_next();
		}
	}
	$rs->db_close();
	echo $return;
}
else
{
	echo 'Nao tem permissoes para aceder a este ficheiro.';
}
?>