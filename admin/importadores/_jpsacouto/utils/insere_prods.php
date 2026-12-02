<?php
	header('Content-Type: text/html; charset=utf-8');
	$path = dirname( __FILE__ ) . '/../../../../core/';
	require_once $path . 'core_files.php';
	require_once dirname( __FILE__ ).'/../../../../admin/products/funcoesfiltros.inc.php';
	require_once dirname( __FILE__ ).'/../../../../admin/products/filtros/funcoes.inc.php';

	error_reporting(E_ALL);
	ini_set('display_errors', 1);
	ini_set('display_startup_errors',1);

	error_reporting(0);
	set_time_limit(0);
	// ini_set("max_execution_time","360000");
	
	ini_set("post_max_size","8M");
	ini_set("upload_max_filesize","8M");

	ini_set('max_execution_time','0');
	ini_set('memory_limit','-1');


	$familia_novas = 0; // TODAS AS FAMILIAS NOVAS VÃO PARA ESTAS
	$category_id_import = 0;

	$linguas_importa[] = 'pt';

	$estados_stock['Sem_Stock'] = 0;
	$estados_stock['Por_encomenda'] = 1;
	$estados_stock['Brevemente'] = 0;
	$estados_stock['Imediata'] = 3;


	$campos = array("Ref","Ref_Fabricante","Designacao","Preco_Final","Stock","Unidade_Negocio","Linha_Produto","Familia","Sub-Familia","Categoria","Marca","Data_modificacao","Descricao","Imagem","URL_Imagem","ean","Preco_Unitario","Taxa","Peso");


	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link = db_opendb_conection($GLOBALS['DB_host'], $GLOBALS['DB_user'], $GLOBALS['DB_pass']);
	$rs = new DataObj;
	$rs2 = new DataObj;


	$fields=db_list_fields($DB_name,'products',$db_link);
	$columns=db_num_fields($fields);
	for ($i=0;$i < $columns;$i++){$field_array[]=db_field_name($fields,$i);}
	if(!migration_in_array('fornecedor_importacao',$field_array)) $res=Runquery($db_link,$DB_name,'ALTER TABLE products ADD fornecedor_importacao varchar(255) NOT NULL');


	define('FORNECEDOR_IMPORTACAO', 'jpsacouto');
	define('FAMILIA_TEMP', 14);

	$separator = ';'; $separator2 = '';

	$file_path = dirname( __FILE__ )."/../../../../files/importar/export_CL005837.csv";
	$file_path_done = dirname( __FILE__ )."/../../../../files/importado/export_CL005837.csv";


	$myFile = dirname( __FILE__ )."/../../../../files/importar/atualizar_jpsacouto.txt";
	$fh = fopen($myFile, 'a+');
	// fwrite($fh, "ON\n");
	// chmod($myFile, 0755);

	// PARA SABER O TOTAL DE LINHAS
	$total_produtos = 0;
	$fp = fopen($file_path, "r");


	/*while (($line = fgetcsv($fp)) !== FALSE) {	  $total_produtos ++;	}*/
	// while($data = fgetcsv($fp, filesize($file_path), $separator, $separator2)){$total_produtos ++;}
	
	
	$total_produtos = 0;	
	$file = new SplFileObject($file_path, 'r');
	$file->seek(PHP_INT_MAX);
	$total_produtos = $file->key();
	
	

	if($total_produtos > 0)
	{
		$sql='UPDATE products SET Flag=0 WHERE fornecedor_importacao="'.FORNECEDOR_IMPORTACAO.'"';
		$res=Runquery($db_link, $DB_name, $sql);
	}
	
	echo 'total_produtos: '.$total_produtos."\n";
	/*fclose($fp);
	

	$fp = fopen($file_path, "r");
	if($fp == null || ($data = fgetcsv($fp, filesize($file_path), $separator, $separator2)) === false)
	{
		// print_r($data);
		log_error('Ocorreu um erro na leitura do ficheiro');
		exit;
	}
	*/
	// $total_produtos = count($data);
	/*$names = array();
	foreach($data as $field) $names[] = trim($field);
	// print_r($names);

	if(empty($names)){ log_error('Não foi especificadas nome das colunas'); exit; }
	*/
	$linha = 1;
	$ll = '';
	$ll2 = '';
	$total_produtos_ativos = array();
	$total_produtos_inativos = array();
	$total_produtos2 = 1;
	//while($data = fgetcsv($fp, filesize($file_path), $separator, $separator2))
	while(($data = fgetcsv($fp,'',';')) !== FALSE)
	{
		if($linha==1)
		{
			$names = array();
			foreach($data as $field) $names[] = trim($field);
			if(empty($names)){ log_error('Não foi especificadas nome das colunas'); exit; }
		}
		else
		{

			$Ref = ''; $Ref_Fabricante = ''; $Designacao = ''; $Preco_Final = ''; $Stock2 = $Stock = ''; $Unidade_Negocio = ''; $Linha_Produto = ''; $Familia = ''; $Sub_Familia = '';  $Categoria = '';
			$Marca = ''; $Data_modificacao = ''; $Imagem = ''; $URL_Imagem = ''; $ean = ''; $Preco_Unitario = ''; $Taxa = ''; $Peso = '';

			if(migration_in_array('Ref', $names)){ $Ref = devolvevalor($data,"Ref");}
			
			
			$ll = intval(($linha * 100 ) / $total_produtos);
			if($ll != $ll2)
			{
				// fwrite($fh, $ll."%\n");
				$ll2 = $ll;
				
				echo $ll."% \n";
			}
			
			if(!file_exists($myFile)) die();


			$data_tmp=$data;
			$data_tmp[11]='';
			//Temp file
			$tmp_file = $site_shell_url.'files/tmp/prod_jp_'.base64_encode($Ref).'.tmp';
			$last_file = $site_shell_url.'files/tmp/prod_jp_'.base64_encode($Ref).'.last';
			file_put_contents($tmp_file, var_export($data_tmp, TRUE));
			$equal=0;
			if(file_exists($last_file))
			{
				//Vamos comparar os 2
				if(md5_file($tmp_file) === md5_file($last_file))
				{
					$equal=1;
				}
				else file_put_contents($last_file, var_export($data_tmp, TRUE));// VOU ATUALIZAR O LAST FILE COM A INFORMAÇAO DE HOJE
			}
			else file_put_contents($last_file, var_export($data_tmp, TRUE));


			if(migration_in_array("Ref_Fabricante", $names)){ $Ref_Fabricante = devolvevalor($data,"Ref_Fabricante"); }
			if(migration_in_array("Designacao", $names)){ $Designacao = devolvevalor($data,"Designacao"); }
			if(migration_in_array("Preco_Final", $names)){ $Preco_Final = devolvevalor($data,"Preco_Final"); }
			if(migration_in_array("Stock", $names)){ $Stock = devolvevalor($data, "Stock"); $Stock = str_replace(' ', '_', $Stock); $Stock2 = $estados_stock[$Stock]; }
			if(migration_in_array("Unidade_Negocio", $names)){ $Unidade_Negocio = devolvevalor($data,"Unidade_Negocio"); }
			if(migration_in_array("Linha_Produto", $names)){ $Linha_Produto = devolvevalor($data,"Linha_Produto"); }
			if(migration_in_array("Familia", $names)){ $Familia = devolvevalor($data,"Familia"); }
			if(migration_in_array("Sub-Familia", $names)){ $Sub_Familia = devolvevalor($data,"Sub-Familia"); }
			if(migration_in_array("Categoria", $names)){ $Categoria = devolvevalor($data,"Categoria"); }
			if(migration_in_array("Marca", $names)){ $Marca = devolvevalor($data,"Marca"); }
			if(migration_in_array("Data_modificacao", $names)){ $Data_modificacao = devolvevalor($data,"Data_modificacao"); }
			if(migration_in_array("Descricao", $names)){ $Descricao = devolvevalor($data,"Descricao"); }
			if(migration_in_array("Imagem", $names)){ $Imagem = devolvevalor($data,"Imagem"); }
			if(migration_in_array("URL_Imagem", $names)){ $URL_Imagem = devolvevalor($data,"URL_Imagem"); }
			if(migration_in_array("ean", $names)){ $ean = devolvevalor($data,"ean"); }
			if(migration_in_array("Preco_Unitario", $names)){ $Preco_Unitario = devolvevalor($data,"Preco_Unitario"); }
			if(migration_in_array("Taxa", $names)){ $Taxa = devolvevalor($data,"Taxa"); }
			if(migration_in_array("Peso", $names)){ $Peso = devolvevalor($data,"Peso"); }

			echo $Preco_Final." | ";


			$Preco_Unitario=$Preco_Unitario*1.23;
			$Preco_Final=$Preco_Final*1.23;
			$Preco_Unitario_reven=$Preco_Final;

			echo $Preco_Final;

			if($Ref!='' && $Stock2 == 3)
			{
				/* FAMILIAS */
				// LINGUAS A IMPORTAR
				$fam_id_p = 0; $fam_id = 0; $subfam_id = 0; $subfam_id2 = 0; $prod_fam_id = 0;



				/* $Titulos_fam_p[] = array('titulo' => $Unidade_Negocio, 'descricao' => '', 'lingua' => 'pt');
				$prod_fam_p = detect_family($Unidade_Negocio, $Titulos_fam_p, $familia_novas, $Unidade_Negocio);
				if($prod_fam_p['fam_id'] > 0)
				{

					unset($Titulos_fam_p); $Titulos_fam_p = array();
					$Titulos_fam[] = array('titulo' => $Linha_Produto, 'descricao' => '', 'lingua' => 'pt');

					$fam_id_p = $prod_fam_p['fam_id'];
					$prod_fam = detect_family($Linha_Produto, $Titulos_fam, $fam_id_p, $Unidade_Negocio.'_'.$Linha_Produto);
					if($prod_fam['fam_id'] > 0)
					{
						unset($Titulos_fam); $Titulos_fam = array();
						$Titulos_fam2[] = array('titulo' => $Familia, 'descricao' => '', 'lingua' => 'pt');

						$fam_id = $prod_fam['fam_id'];
						$prod_subfam = detect_family($Familia, $Titulos_fam2, $fam_id, $Unidade_Negocio.'_'.$Linha_Produto.'_'.$Familia);
						if($prod_subfam['fam_id'] > 0)
						{
							unset($Titulos_fam2); $Titulos_fam2 = array();
							$Titulos_fam3[] = array('titulo' => $Sub_Familia, 'descricao' => '', 'lingua' => 'pt');

							$subfam_id = $prod_subfam['fam_id'];
							$prod_subfam2 = detect_family($Sub_Familia, $Titulos_fam3, $subfam_id, $Unidade_Negocio.'_'.$Linha_Produto.'_'.$Familia.'_'.$Sub_Familia);
							$subfam_id2 = $prod_subfam2['fam_id'];

							unset($Titulos_fam3);$Titulos_fam3 = array();
						}
					}
				}

				if($subfam_id2 > 0) $prod_fam_id = $subfam_id2; elseif($subfam_id > 0) $prod_fam_id = $subfam_id; else $prod_fam_id = $fam_id;*/

				$prod_fam_id = 0;
				/* MARCAS */
				$marca_id = 0;
				if($Marca != '')
				{
					$prod_marca = detect_brand($Marca);
					$marca_id = $prod_marca['marca_id'];
				}

				/* PRODUTOS */
				$t_pt = '';$d_pt = '';
				if($Descricao!='') $Titulos[] = array('titulo' => $Designacao, 'descricao' => $Descricao, 'lingua' => 'pt');
				else $Titulos[] = array('titulo' => $Designacao, 'lingua' => 'pt');

				/*echo "antes".$Ref;*/

				$prod_info = detect_product($prod_fam_id, $marca_id, $Ref, $ean, $Titulos, $Peso);

				if($equal)
				{
					//Não vamos fazer mais nada porque este produto nao sofreu alteracoes mas vamos alterar na mesma a flag
					$sql='UPDATE products SET Flag=1,udtime="'.date("Y-m-d H:m:s").'" WHERE ID="'.$prod_info['prod_id'].'"';
					$res=Runquery($db_link, $DB_name, $sql);
				}
				elseif($prod_info['prod_id'] > 0)
				{
					unset($Titulos);
					$Titulos = array();

					// Para a familia de extensao de garantias, queremos sempre stock positivo
					if($prod_info['prod_fam_id'] == 184) $Stock2=100;


					detect_famprod($prod_info['prod_id'], $prod_info['prod_fam_id']);
					detect_products_objs($prod_info['prod_id'], 0, $Stock2, $Preco_Final);
					detect_products_objs($prod_info['prod_id'], 0, $Stock2, $Preco_Unitario_reven, 2);
					// detect_filter_products($prod_info['prod_id'], $prod_info['prod_fam_id'], $marca_id, 0, 0);

					$sql = 'UPDATE filters_products SET FLAG=0 WHERE prod_id="'.$prod_info['prod_id'].'"';
					$res = Runquery($db_link, $DB_name, $sql);
					$cria_vazio = 0;


					if($marca_id > 0)
					{
						$category_id_import_1 = 1; $value_id_import_1 = 0;
						if($Marca != '') $value_id_import_1 = detect_filter_values(0, $category_id_import_1, $Marca, 'pt', $Marca);
						if($value_id_import_1 > 0 && $Marca != '') detect_filter_products($prod_info['prod_id'], $prod_info['prod_fam_id'], $marca_id, $category_id_import_1, $value_id_import_1, 0);

						$cria_vazio = 1;
					}

					if($cria_vazio == 0) detect_filter_products($prod_info['prod_id'], $familia_id, $marca_id, 0, 0, 0);

					$sql = 'DELETE FROM filters_products WHERE FLAG=0 and prod_id="'.$prod_info['prod_id'].'"';
					$res = Runquery($db_link, $DB_name, $sql);



					$url = $URL_Imagem;
					if($URL_Imagem !='')
					{
						$ext = pathinfo($URL_Imagem, PATHINFO_EXTENSION);
						$url_new = dirname( __FILE__ ).'/../../../../files/products/'.$prod_info['prod_id'].'_1.'.$ext;

						copy($url, $url_new);
						$res=Runquery($db_link,$DB_name,'UPDATE products SET img_ext="'.$ext.'" WHERE ID="'.$prod_info['prod_id'].'"');
						$res=Runquery($db_link,$DB_name,'DELETE FROM products_images WHERE ID_ORG="'.$prod_info['prod_id'].'" AND Ordem=1');
						$res=Runquery($db_link,$DB_name,'INSERT INTO products_images (ID_ORG,img_ext,Ordem) VALUES ("'.$prod_info['prod_id'].'","'.$ext.'",1)');
						@unlink($url);
					}


					if($prod_info['prod_fam_id'] > 0 && $marca_id > 0)
					{
						gera_produtos($prod_info['prod_id'], $prod_info['prod_fam_id'], $marca_id, 1, 'pt');
						fwrite($fh, $ll.'% - '.$Ref.': IMPORTADO E ATIVO NO WEBSITE - '.number_format($Preco_Final,2)." \n");
						$total_produtos_ativos[] = $prod_info['prod_id'].' - '.$Ref.': '.number_format($Preco_Final,2)."\n";
					}
					else
					{
						fwrite($fh, $ll.'% - '.$Ref.': '.$NOME_PRODUTO."(Produto Sem familia ou marca)\n");
						$total_produtos_inativos[] = $prod_info['prod_id'].' - '.$Ref.': '.$NOME_PRODUTO." - ".number_format($Preco_Final,2)."\n";
					}
				}

				// echo $Ref.'|';

				// fwrite($fh, $Ref." | ");
				// if(!file_exists($myFile)) die();
			}
			else
			{
				fwrite($fh, $ll.'% - '.$Ref.': '.$NOME_PRODUTO."(STOCK INFERIOR A 3)\n");		
				// $log_error .= "LINHA ".$linha.", Um dos seguintes campos não existem: REFERENCIA(".$REFERENCIA.")\n";
			}
			echo '-'.$Ref.': '.$ll."% \n";
			// echo $total_produtos2."\n";
			$total_produtos2++;
		}

		$linha++;
	}

	if(!file_exists($myFile)) die();

	$sql='UPDATE products SET Aproved=0 WHERE fornecedor_importacao="'.FORNECEDOR_IMPORTACAO.'" AND Flag=0';
	$res = Runquery($db_link, $DB_name, $sql);	
	
	if($res) fwrite($fh, "Colocou produtos inativos que não vinham no ficheiro ".FORNECEDOR_IMPORTACAO."\n\n");
	else fwrite($fh, "O update falhou ".$sql."\n\n");
	
	fwrite($fh, "100% - Importacao chegou ao fim\n\n");
	fwrite($fh, "\nTotal de produtos Ativos no website: ".migration_count($total_produtos_ativos)."\n\n");
	
	fwrite($fh, "\nTotal de produtos que precisam de ser catalogados: ".migration_count($total_produtos_inativos).": \n");
	for($a=0; $a<migration_count($total_produtos_ativos); $a++)
	{
		fwrite($fh, "&nbsp;&nbsp; - ".$total_produtos_inativos[$a]."\n");
	}
	fclose($fh);
	
	
	/* foreach (glob($GLOBALS['site_shell_url']."files/filtros/*_p*.php") as $filename)
	{
		$fl = explode('_p',$filename);
		$prod_id = str_replace(array('_en.php', '_pt.php', '_es.php', '_de.php', '_fr.php'), '', $fl[1]);

		$sql = 'SELECT products.ID FROM products WHERE products.ID="'.$prod_id.'" AND Aproved=1 AND fornecedor_importacao="'.FORNECEDOR_IMPORTACAO.'"';
		$rs->db_open($db_link, $DB_name, $sql);
		if($rs->EOF())
		{
			@unlink($filename);
		}
		$rs->db_close();

		// $sql = 'SELECT obj_type_id FROM products_objs WHERE obj_type_id="'.$prod_id.'" AND obj_stock=3';
		// $rs->db_open($db_link, $DB_name, $sql);
		// if($rs->EOF())
		// {
			// @unlink($filename);
		// }
		// $rs->db_close();
	} */

	fclose($fp);
	fclose($fh);

	if(copy($myFile, str_replace('importar/', 'importado/', str_replace('atualizar_jpsacouto.txt', 'atualizar_jpsacouto_OK_'.date('YmdHis').'.txt', $myFile))))
	{
		@unlink($myFile);
	}
	
	// FICHEIRO DE IMPORPORTAÇAO
	if(copy($file_path, $file_path_done)) @unlink($file_path);
	
	// FICHEIRO DE LOG
	// VAMOS REMOVER FICHEIROS QUE TENHAM MAIS DE 3 DIAS
	$now  = time();
	foreach (glob($GLOBALS['site_shell_url']."files/importado/atualizar_jpsacouto_OK_*.txt") as $filename)
	{
		if (is_file($filename))
		{
			if ($now - filemtime($filename) >= 60 * 60 * 24 * 3) 
			{
				if(substr_count($filename, '.txt')) @unlink($filename);
			}
		}
	}
	// gera_produtos_filtros('pt');

	// if(isset($log_error) && $log_error != '') log_error($log_error);
	// log_ok();



function niveis_fams_f($id_org=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;$pai=$id_org;
    while($pai > 0)
	{
		$sql='SELECT ID,ID_ORG FROM products_families WHERE ID="'.$pai.'"';
		$rs->db_open($db_link,$DB_name,$sql);
		$pai=$rs->db_data['ID_ORG'];
		$pai2=$rs->db_data['ID'];
		$nivel[]=$pai2;
	}
	for($a=(migration_count($nivel)-1); $a>=0; $a--)
	{
		$nivel2[]=$nivel[$a];
	}
	return $nivel2;
}
function filtros_produtos_atualiza_imp($cat_id=0, $value_id=0, $prod_id=0, $fam_id1=0, $fam_id2=0, $prod_Marca_id=0, $filtros_rel2='', $fam_ordem1, $fam_ordem2, $v_fam_ordem1, $v_fam_ordem2, $f_ativo)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;

	$sql_ref='
				SELECT
					cat_id, valor_id, prod_id, fam_id1, fam_id2, marca_id, filtros_rel2
				FROM
					filters_products
				WHERE
					cat_id="'.$cat_id.'"
					AND valor_id="'.$value_id.'"
					AND prod_id="'.$prod_id.'"
					AND
					(
						fam_id1="'.$fam_id1.'"
						OR
						fam_id2="'.$fam_id2.'"
					)
				';
	$rs->db_open($db_link,$DB_name,$sql_ref);
	if(!$rs->EOF())
	{
		$sql='
				UPDATE filters_products
				SET
					cat_id="'.$cat_id.'",
					valor_id="'.$value_id.'",
					fam_id1="'.$fam_id1.'",
					fam_id2="'.$fam_id2.'",
					marca_id="'.$prod_Marca_id.'",
					fam_ordem1="'.$fam_ordem1.'",
					fam_ordem2="'.$fam_ordem2.'",
					v_fam_ordem1="'.$v_fam_ordem1.'",
					v_fam_ordem2="'.$v_fam_ordem2.'",
					FLAG=1,
					filtro_active=1,
					data_atualizacao="'.date('Y-m-d H:i:s').'"
				WHERE
					cat_id="'.$cat_id.'"
					AND valor_id="'.$value_id.'"
					AND prod_id="'.$prod_id.'"
					AND
					(
						fam_id1="'.$fam_id1.'"
						OR
						fam_id2="'.$fam_id2.'"
					)
				';
		$res=Runquery($db_link,$DB_name,$sql);
	}
	else
	{
		$sql='
				INSERT INTO filters_products
				(
					cat_id, valor_id, prod_id, fam_id1, fam_id2, marca_id, FLAG, filtro_active, data_atualizacao,fam_ordem1,fam_ordem2,v_fam_ordem1,v_fam_ordem2
				)
				VALUES
				(
					"'.$cat_id.'", "'.$value_id.'", "'.$prod_id.'", "'.$fam_id1.'", "'.$fam_id2.'", "'.$prod_Marca_id.'", "1", "1", "'.date('Y-m-d H:i:s').'","'.$fam_ordem1.'","'.$fam_ordem2.'","'.$v_fam_ordem1.'","'.$v_fam_ordem2.'"
				)
				';
		$res=Runquery($db_link,$DB_name,$sql);
	}
}
function log_error($txt)
{
	// if(copy($GLOBALS['file_path'], $GLOBALS['file_path_done']))
	// {
		// @unlink($GLOBALS['file_path']);
	// }
	@unlink(dirname( __FILE__ )."/../../../../files/importar/atualizar_jpsacouto.txt");

	$myFile = dirname( __FILE__ )."/../../../../files/importar/log_error_".date('YmdHis').".txt";
	$fh = fopen($myFile, 'w');
	fwrite($fh, $txt);
	fclose($fh);
}
function log_ok()
{

	/* if(copy($GLOBALS['file_path'], str_replace('.csv', date('YmdHis').'.csv', $GLOBALS['file_path_done'])))
	{
		@unlink($GLOBALS['file_path']);
	} */
	@unlink(dirname( __FILE__ )."/../../../../files/importar/atualizar_jpsacouto.txt");

	// $path = dirname( __FILE__ ) . '/../admin/products/filtros/run.php';
	// $exe_file = "php ".$path." > /dev/null &";
	// exec($exe_file);
	// $path = dirname( __FILE__ ) . '/../admin/products/filtros/geraprods.php';
	// $exe_file = "php ".$path." > /dev/null &";
	// exec($exe_file);
}
/* function backup_db()
{
	$table = 'products_objs';
	$res = ExecQuery($hConn,$DBName, "DROP TABLE IF EXISTS ".$table."_bk;");
	$res = ExecQuery($hConn,$DBName, "CREATE TABLE ".$table."_bk LIKE ".$table.";");
	$res = ExecQuery($hConn,$DBName, "INSERT ".$table."_bk SELECT * FROM ".$table.";");

	$table = 'products';
	$res = ExecQuery($hConn,$DBName, "DROP TABLE IF EXISTS ".$table."_bk;");
	$res = ExecQuery($hConn,$DBName, "CREATE TABLE ".$table."_bk LIKE ".$table.";");
	$res = ExecQuery($hConn,$DBName, "INSERT ".$table."_bk SELECT * FROM ".$table.";");

	$table = 'products_lang';
	$res = ExecQuery($hConn,$DBName, "DROP TABLE IF EXISTS ".$table."_bk;");
	$res = ExecQuery($hConn,$DBName, "CREATE TABLE ".$table."_bk LIKE ".$table.";");
	$res = ExecQuery($hConn,$DBName, "INSERT ".$table."_bk SELECT * FROM ".$table.";");

	$table = 'brands';
	$res = ExecQuery($hConn,$DBName, "DROP TABLE IF EXISTS ".$table."_bk;");
	$res = ExecQuery($hConn,$DBName, "CREATE TABLE ".$table."_bk LIKE ".$table.";");
	$res = ExecQuery($hConn,$DBName, "INSERT ".$table."_bk SELECT * FROM ".$table.";");

	$table = 'brands_lang';
	$res = ExecQuery($hConn,$DBName, "DROP TABLE IF EXISTS ".$table."_bk;");
	$res = ExecQuery($hConn,$DBName, "CREATE TABLE ".$table."_bk LIKE ".$table.";");
	$res = ExecQuery($hConn,$DBName, "INSERT ".$table."_bk SELECT * FROM ".$table.";");

} */
function devolvevalor($data, $campo, $tipo="")
{
	// global $names;
	$valor = $data[array_search($campo, $GLOBALS['names'])];
	if($tipo=="dt") $valor = convert_data($valor);
	elseif($tipo=="num")
	{
		$valor = str_replace("€","",$valor);
		$valor = convert_number($valor);
	}
	elseif($tipo == "perc") $valor = str_replace("%", "", $valor);

	$valor = rtrim($valor); // tira espaços no fim
	$valor = trim($valor,"'"); // tira a plica do início do texto

	if($tipo=="num" && $valor=="") $valor = 0;

	return $valor;
}
function detect_products_objs($ID_PROD=0, $obj_qtdmin=0, $obj_stock=0, $obj_pvp=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link = db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs = new DataObj;$rs2 = new DataObj;

	$sql = 'SELECT obj_type_id FROM products_objs WHERE obj_type_id = "'.$ID_PROD.'"';
	$rs->db_open($db_link,$DB_name,$sql);
	if(!$rs->EOF())
	{
		$sql = 'UPDATE products_objs SET obj_ativo=1, obj_pvp="'.$obj_pvp.'", obj_stock="'.$obj_stock.'", obj_qtdmin="'.$obj_qtdmin.'" WHERE obj_type_id="'.$ID_PROD.'"';
		$res = Runquery($db_link, $DB_name, $sql);
	}
	else
	{
		$sql = 'INSERT INTO products_objs (obj_type, obj_type_id, obj_ativo, obj_pvp, obj_stock, obj_qtdmin) VALUES ("products","'.$ID_PROD.'", 1, "'.$obj_pvp.'", "'.$obj_stock.'", "'.$obj_qtdmin.'")';
		$res = Runquery($db_link, $DB_name, $sql);
		$obj_id = db_get_last_insert_id($db_link);

		for($a = 0; $a<migration_count($GLOBALS['linguas_importa']); $a++)
		{
			$sql = 'INSERT INTO products_objs_lang (ID_PAI, Lang) VALUES ("'.$obj_id.'", "'.$GLOBALS['linguas_importa'][$a].'")';
			$res = Runquery($db_link, $DB_name, $sql);
		}
	}
	$rs->db_close();
}
function detect_famprod($ID_PROD=0, $ID_ORG=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link = db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs = new DataObj;$rs2 = new DataObj;

	$sql = 'SELECT ID_PROD, ID_ORG FROM products_families_obj WHERE ID_PROD = "'.$ID_PROD.'" AND ID_ORG = "'.$ID_ORG.'" ';
	$rs->db_open($db_link,$DB_name,$sql);
	if(!$rs->EOF())
	{

	}
	else
	{
		$sql = 'INSERT INTO products_families_obj (ID_PROD, ID_ORG) VALUES ("'.$ID_PROD.'", "'.$ID_ORG.'")';
		$res = Runquery($db_link, $DB_name, $sql);


	}
	$rs->db_close(1);
}
function detect_family($XNGroupCode, $Titulos=array(), $FAMID=0, $Ref_Integracao2='')
{
	$ItemCode = trim($XNGroupCode);
	$fam_id = 0;
	if($ItemCode != '')
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link = db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$rs = new DataObj;$rs2 = new DataObj;

		$sql = 'SELECT ID, ID_ORG FROM products_families WHERE Ref_Integracao2="'.limpa_special($Ref_Integracao2).'"';

		$rs->db_open($db_link,$DB_name,$sql);
		if(!$rs->EOF())
		{
			$fam_id = $rs->db_data['ID'];
			// echo $sql."\n";

			//if($FAMID > 0) $sql = 'UPDATE products_families SET visivel=1, ID_ORG="'.$FAMID.'", FLAG=1, data_atualizacao="'.date('Y-m-d H:i:s').'" WHERE Ref_Integracao2="'.limpa_special($Ref_Integracao2).'"';
			if($FAMID > 0) $sql = 'UPDATE products_families SET visivel=1, ID_ORG="'.$FAMID.'", FLAG=1, data_atualizacao="'.date('Y-m-d H:i:s').'" WHERE ID="'.$fam_id.'"';
			else $sql = 'UPDATE products_families SET visivel=1, FLAG=1, data_atualizacao="'.date('Y-m-d H:i:s').'" WHERE ID="'.$fam_id.'"';

			$res = Runquery($db_link, $DB_name, $sql);

			for($a=0; $a<migration_count($Titulos); $a++)
			{
				detect_family_lang($fam_id, $Titulos[$a]['titulo'], $Titulos[$a]['lingua']);
			}
		}
		else
		{
			$sql = 'INSERT INTO products_families (ID_ORG, visivel, data_atualizacao, Ref_Integracao, Ref_Integracao2, FLAG) VALUES ("'.$FAMID.'", 1,"'.date('Y-m-d H:i:s').'", "'.limpa_special($Titulos[0]['titulo']).'", "'.limpa_special($Ref_Integracao2).'", 1)';
			$res = Runquery($db_link, $DB_name, $sql);
			$fam_id = db_get_last_insert_id($db_link);
			if($fam_id > 0)
			{
				for($a=0; $a<migration_count($Titulos); $a++)
				{
					detect_family_lang($fam_id, $Titulos[$a]['titulo'], $Titulos[$a]['lingua']);
				}
			}
		}
		$rs->db_close(1);

		return array('fam_id' => $fam_id);
	}
	return array();
}

function detect_family_lang($fam_id, $XNGroupDesc, $lingua)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link = db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs2 = new DataObj;

	$sql = 'SELECT ID FROM products_families_lang WHERE ID_PAI = "'.$fam_id.'" AND Lang="'.$lingua.'"';
	// echo $sql.'<br>';
	$rs2->db_open($db_link,$DB_name,$sql);
	if(!$rs2->EOF())
	{
		$sql = 'UPDATE LOW_PRIORITY products_families_lang SET Cabecalho="'.addslashes($XNGroupDesc).'" WHERE ID_PAI="'.$fam_id .'" and Lang="'.$lingua.'"';
		$res = Runquery($db_link, $DB_name, $sql);
	}
	else
	{
		$sql = 'INSERT INTO products_families_lang (ID_PAI,Cabecalho,Lang) VALUES ("'.$fam_id.'", "'.addslashes($XNGroupDesc).'", "'.$lingua.'")';
		// echo $sql.'<br>';
		$res = Runquery($db_link, $DB_name, $sql);
	}
	$rs2->db_close(1);
}

function detect_brand($brand='')
{
	$ItemCode = trim($brand);
	$marca_id = 0;
	if($ItemCode != '')
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link = db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$rs = new DataObj;$rs2 = new DataObj;

		$sql = 'SELECT ID FROM brands WHERE ref_integracao = "'.addslashes(limpa_special($ItemCode)).'"';
		$rs->db_open($db_link,$DB_name,$sql);
		if(!$rs->EOF())
		{
			$marca_id = $rs->db_data['ID'];

			$sql = 'UPDATE brands SET data_atualizacao="'.date('Y-m-d H:i:s').'", FLAG=1 WHERE ref_integracao = "'.addslashes(limpa_special($ItemCode)).'"';
			$res = Runquery($db_link, $DB_name, $sql);

			detect_brand_lang($marca_id, $ItemCode, 'pt');
			detect_brand_lang($marca_id, $ItemCode, 'en');
		}
		else
		{
			$sql = 'INSERT INTO brands (visivel, ref_integracao, data_atualizacao, FLAG) VALUES (1, "'.addslashes(limpa_special($ItemCode)).'", "'.date('Y-m-d H:i:s').'", 1)';
			$res = Runquery($db_link, $DB_name, $sql);
			$marca_id = db_get_last_insert_id($db_link);
			if($marca_id > 0)
			{
				detect_brand_lang($marca_id, $ItemCode, 'pt');
				detect_brand_lang($marca_id, $ItemCode, 'en');
			}
		}
		$rs->db_close(1);

		return array('marca_id' => $marca_id);
	}
	return array();
}

function detect_brand_lang($marca_id, $ItemCode, $lingua)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link = db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs2 = new DataObj;

	$sql = 'SELECT ID FROM brands_lang WHERE ID_PAI = "'.$marca_id.'" AND Lang="'.$lingua.'"';
	$rs2->db_open($db_link,$DB_name,$sql);
	if(!$rs2->EOF())
	{
		$sql = 'UPDATE LOW_PRIORITY brands_lang SET Nome="'.addslashes($ItemCode).'" WHERE ID_PAI="'.$marca_id .'" and Lang="'.$lingua.'"';
		$res = Runquery($db_link, $DB_name, $sql);
	}
	else
	{
		$sql = 'INSERT INTO brands_lang (ID_PAI, Nome, Lang) VALUES ("'.$marca_id.'", "'.addslashes($ItemCode).'", "'.$lingua.'")';
		$res = Runquery($db_link, $DB_name, $sql);
	}
	$rs2->db_close(1);
}

function detect_product($prod_fam_id, $marca_id, $ItemCode, $EAN, $Titulos=array(), $Peso=0)
{

	$prod_id = 0;
	if($ItemCode != '')
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link = db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$rs = new DataObj;$rs2 = new DataObj;

		$sql = 'SELECT ID, ID_ORG FROM products WHERE (Ref = "'.$ItemCode.'" AND fornecedor_importacao="'.FORNECEDOR_IMPORTACAO.'")';
		$rs->db_open($db_link,$DB_name,$sql);
		if(!$rs->EOF())
		{
			$prod_id = $rs->db_data['ID'];
			$prod_fam_id = $rs->db_data['ID_ORG'];

			// $sql = 'UPDATE products SET ID_ORG="'.$prod_fam_id.'", ID_Marca="'.$marca_id.'", Ref_Ean="'.$EAN.'", Carrinho=1, FLAG=1 WHERE Ref = "'.$ItemCode.'"';
			$sql = 'UPDATE products SET ID_Marca="'.$marca_id.'", Ref_Ean="'.$EAN.'", Carrinho=1, Flag=1, fornecedor_importacao="'.FORNECEDOR_IMPORTACAO.'", udtime="'.date('Y-m-d H:i:s').'", Peso="'.$Peso.'" WHERE Ref = "'.$ItemCode.'" AND fornecedor_importacao="'.FORNECEDOR_IMPORTACAO.'"';
			$res = Runquery($db_link, $DB_name, $sql);

			for($a=0; $a<migration_count($Titulos); $a++)
			{
				detect_product_lang($prod_id, $Titulos[$a]['titulo'], $Titulos[$a]['descricao'], $Titulos[$a]['lingua']);
			}
		}
		else
		{
			if($prod_fam_id > 0) $sql = 'INSERT INTO products(Ref, ID_ORG, ID_Marca, Data_criacao, Aproved, Flag, Ref_Ean, Carrinho, fornecedor_importacao, idtime, Peso) VALUES ("'.$ItemCode.'", "'.FAMILIA_TEMP.'", "'.$marca_id.'", "'.date('Y-m-d H:i:s').'", 1, 1, "'.$EAN.'",1,"'.FORNECEDOR_IMPORTACAO.'", "'.date('Y-m-d H:i:s').'", "'.$Peso.'")';
			else $sql = 'INSERT INTO products(Ref, ID_ORG, ID_Marca, Data_criacao, Aproved, Flag, Ref_Ean, Carrinho, fornecedor_importacao, idtime, Peso) VALUES ("'.$ItemCode.'", "'.FAMILIA_TEMP.'", "'.$marca_id.'", "'.date('Y-m-d H:i:s').'", 0, 1, "'.$EAN.'",1,"'.FORNECEDOR_IMPORTACAO.'", "'.date('Y-m-d H:i:s').'","'.$Peso.'")';
			$prod_fam_id = FAMILIA_TEMP;


			$res = Runquery($db_link, $DB_name, $sql);
			$prod_id = db_get_last_insert_id($db_link);
			if($prod_id > 0)
			{
				for($a=0; $a<migration_count($Titulos); $a++)
				{
					detect_product_lang($prod_id, $Titulos[$a]['titulo'], $Titulos[$a]['descricao'], $Titulos[$a]['lingua']);
				}
			}
		}
		$rs->db_close(1);

		return array('prod_id' => $prod_id, 'prod_fam_id' => $prod_fam_id);
	}

	return array();
}

function detect_product_lang($prod_id, $ItemDesc, $ExtDesc, $lingua)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link = db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs2 = new DataObj;

	$sql = 'SELECT ID FROM products_lang WHERE ID_PAI = "'.$prod_id.'" AND Lang="'.$lingua.'"';
	$rs2->db_open($db_link,$DB_name,$sql);
	if(!$rs2->EOF())
	{
		$cond = array();

		if($ItemDesc!='') $cond[] = 'Cabecalho="'.addslashes($ItemDesc).'"';
		if($ExtDesc!='') $cond[] = 'Texto1=""';
		if($ExtDesc!='') $cond[] = 'Texto3="'.addslashes($ExtDesc).'"';


		if(!empty($cond))
		{
			$sql = 'UPDATE LOW_PRIORITY products_lang SET '.migration_implode(',', $cond).' WHERE ID_PAI="'.$prod_id .'" and Lang="'.$lingua.'"';
			$res = Runquery($db_link, $DB_name, $sql);
		}
	}
	else
	{
		$cond = array();

		if($ItemDesc!=''){ $cond[] = 'Cabecalho';  $cond2[] = '"'.addslashes($ItemDesc).'"'; }
		if($ExtDesc!=''){ $cond[] = 'Texto1';  $cond2[] = '""'; }
		if($ExtDesc!=''){ $cond[] = 'Texto3';  $cond2[] = '"'.addslashes($ExtDesc).'"'; }

		$sql = 'INSERT INTO products_lang (ID_PAI, Lang'.(!empty($cond) ? ','.migration_implode(',', $cond) : '').') VALUES ("'.$prod_id.'", "'.$lingua.'" '.(!empty($cond2) ? ','.migration_implode(',', $cond2) : '').')';
		$res = Runquery($db_link, $DB_name, $sql);
	}
	$rs2->db_close(1);
}


function getCategoriesRecursive($id_org)
{
	$hConn=db_opendb_conection($GLOBALS['DB_host'],$GLOBALS['DB_user'],$GLOBALS['DB_pass']);
	$obj = new DataObj;
	$arvore2 = array();
	$pai = $id_org;
	while($pai > 0)
	{
		$id_org=$pai;
		$sql="SELECT ID, ID_ORG FROM products_families WHERE ID=$pai";
		$obj->db_open($hConn,$GLOBALS['DB_name'],$sql);
		$pai=$obj->db_data["ID_ORG"];
		$arvore2[]=$obj->db_data["ID"];
	}

	if(empty($arvore2)) $arvore2[] = $id_org;

	$output="";
	$t = (migration_count($arvore2)-1);
	for($a=0;$a<migration_count($arvore2);$a++)
	{
		$output[$t] = $arvore2[$a];
		$t--;
	}
	ksort($output);
	$obj->db_close();
	return $output;
}


function detect_filter_products($prod_id, $id_org=0, $marca_id=0, $category_id_import=0, $value_id_import=0)
{
	if($prod_id > 0)
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link = db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$rs2 = new DataObj;

		$sql = 'SELECT prod_id FROM filters_products WHERE prod_id = "'.$prod_id.'"';
		$rs2->db_open($db_link,$DB_name,$sql);
		if(!$rs2->EOF())
		{
			$fams = getCategoriesRecursive($id_org);
			if(isset($arr_fams[0])) $fam_id1 = $fams[0]; else $fam_id1 = $id_org;
			if(isset($arr_fams[1])) $fam_id2 = $fams[1]; else $fam_id2 = 0;
			if(isset($arr_fams[2])) $fam_id3 = $fams[2]; else $fam_id3 = 0;
			// if(isset($arr_fams[3])) $fam_id4 = $fams[3]; else $fam_id4 = 0;

			$sql ='UPDATE filters_products SET filtro_area=0, filtros_rel2="'.$category_id_import.';'.$value_id_import.'", cat_id="'.$category_id_import.'",valor_id="'.$value_id_import.'",fam_id1="'.$fam_id1.'", fam_id2="'.$fam_id2.'", fam_id3="'.$fam_id3.'", marca_id="'.$marca_id.'" where prod_id = "'.$prod_id.'"';
			$res = Runquery($db_link, $DB_name, $sql);
		}
		else
		{
			$sql = '
						INSERT INTO filters_products
						(
							cat_id, valor_id, prod_id, fam_id1, fam_id2, fam_id3, marca_id, filtros_rel2, FLAG, filtro_active, filtro_area
						)
						VALUES
						(
							"'.$category_id_import.'", "'.$value_id_import.'", "'.$prod_id.'", "'.$fam_id1.'", "'.$fam_id2.'", "'.$fam_id3.'", "'.$marca_id.'", "'.$category_id_import.';'.$value_id_import.'", 1, 1, 0
						)
					';
			$res = Runquery($db_link, $DB_name, $sql);
		}
		$rs2->db_close(1);
	}
}

function detect_filter_values($ordem2=0, $category_id_import=0, $value_id_import='', $lingua='pt', $filter='')
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link = db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs2 = new DataObj;

	$sql = '
			SELECT
				value_id
			FROM
				filters_values
			WHERE
				category_id_import='.$category_id_import.'
				AND value_id_import_ref="'.limpa_special($value_id_import).'"
			';
	$rs2->db_open($db_link,$DB_name, $sql);
	if(!$rs2->EOF())
	{
		$value_id = $rs2->db_data['value_id'];
		$sql = 'UPDATE filters_values SET value_order="'.$ordem2.'", category_id=1, value_active=1, value_flag=1 WHERE category_id_import='.$category_id_import.' AND value_id_import_ref="'.limpa_special($value_id_import).'"';
		$res = Runquery($db_link, $DB_name, $sql);
		$sql = 'UPDATE filters_values_lang SET values_name="'.addslashes($filter).'", values_lang="'.$lingua.'" WHERE category_id_import='.$category_id_import.' AND value_id_import_ref="'.limpa_special($value_id_import).'"';
		$res = Runquery($db_link, $DB_name, $sql);
	}
	else
	{
		$sql = 'INSERT INTO filters_values(value_order, category_id, value_active, value_flag, category_id_import, value_id_import_ref) VALUES('.$ordem2.', 1, 1, 1, '.$category_id_import.', "'.limpa_special($value_id_import).'")';
		$res = Runquery($db_link, $DB_name, $sql);
		$value_id = db_get_last_insert_id($db_link);
		$sql = 'INSERT INTO filters_values_lang(values_id, values_name, values_lang, category_id_import, value_id_import_ref) VALUES( '.$value_id.', "'.addslashes($filter).'", "'.$lingua.'", '.$category_id_import.', "'.limpa_special($value_id_import).'")';
		$res = Runquery($db_link, $DB_name, $sql);
	}
	$rs2->db_close(1);

	return $value_id;
}