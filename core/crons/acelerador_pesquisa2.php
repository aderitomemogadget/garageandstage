<?php

die();


//CREATE TABLE test ENGINE=MEMORY
$path = dirname( __FILE__ ) . '/../../core/';
require_once $path . 'core_files.php';

error_reporting(E_ERROR);
ini_set('display_errors',0);

header('Content-Type: text/html; charset=utf-8');
ini_set('max_execution_time','60000');
ini_set('max_input_time','60000');
ini_set('memory_limit','-1');


atualiza_acelerador_pesquisa2();

function atualiza_acelerador_pesquisa2()
{
	echo "atualiza_catalogo_produtos";
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang;
	$db_link=\db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$sql = "UPDATE acelerador_pesquisa2 set Flag=0";
	if(!Runquery($db_link,$DB_name,$sql)) echo "Data Base ERROR: " . db_error($db_link)."\n";

	$rs = new DataObj;
	$rs2 = new DataObj;

	$id_produtos = array();
	$sql = "SELECT * FROM acelerador_pesquisa";
	echo "selecting products";
	$rs->db_open( $db_link,$DB_name,$sql);
	$total_produtos = $rs->db_rows;
	$linha = 1;
	$ll = '';
	$ll2 = '';
	echo "start work";
	while(!$rs->EOF())
	{

		$ll = intval(($linha * 100 ) / $total_produtos);
		if($ll != $ll2)
		{
			$ll2 = $ll;
			echo $ll."% \n";
		}

		$ID_Prod = $rs->db_data["ID_Prod"];
		$Cabecalho = $rs->db_data["Cabecalho"];
		$Texto = $rs->db_data["EAN"].' '.$rs->db_data["Ref"].' '.$rs->db_data["Texto"];

		$palavras=explode(' ',$Texto);
		$i=0;
		$t=migration_count($palavras);
		while($i<$t)
		{
			$palavra=trim(strtolower($palavras[$i]));
			if($palavra != '')
			{
				$key=$ID_Prod.'_'.base64_encode($palavra);

	            $sql = "INSERT INTO acelerador_pesquisa2 (`Key`,ID_Prod,Cabecalho,STR,Flag) values ('$key','$ID_Prod','$Cabecalho','$palavra','1')";
	            //echo $sql."\n";
				Runquery($db_link,$DB_name,$sql);
			}
			$i++;
		}

		$linha++;
		$rs->db_next();
	}
	$rs->db_close(1);


	$db_link=\db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$sql = "delete from acelerador_pesquisa2 where Flag=0";
	if(!Runquery($db_link,$DB_name,$sql)) echo "Data Base ERROR: " . db_error($db_link)."\n";
}
?>