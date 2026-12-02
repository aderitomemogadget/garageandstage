<?php
	$path=dirname( __FILE__ ) . '/../../core/';
	require_once $path.'core_files.php';
	require_once $path.'../admin/products/funcoes.inc.php'; //Vamos carregar as funcoes do backoffice para criar ou alterar produtos
	require_once $path.'../admin/products/filtros/funcoes.inc.php'; //Vamos carregar as funcoes do backoffice para criar ou alterar produtos
	// error_reporting(E_ALL);
	error_reporting(0);
	// ini_set('display_errors',0);
	set_time_limit(0);
	header('Content-Type: text/html; charset=utf-8');
	ini_set("max_execution_time","60000");
	ini_set("max_input_time","60000");
	ini_set("memory_limit","-1");

	$linguas_importa[]='pt';
	$Erro='';
	$Estado=1;

	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj; $rs2=new DataObj; $rs3=new DataObj;

	// VAI LER A DATA DA ULTIMA SINCRONIZAÇÃO BEM SUCEDIDA
	// $sql='SELECT max(Data) FROM sync_history where Estado=1';
	// $rs->db_open($db_link,$DB_name,$sql);
	// if(!$rs->EOF())$data_ultima_sync=$rs->db_data['Data'];
	// $rs->db_close();
	// if(!$data_ultima_sync) $data_ultima_sync='0000-00-00 00:00:00';

	// VAI LER TODOS OS PRODUTOS ALTERADOS APOS ESSA DATA
	$importar=0;
	$sql='SELECT
				REF, PVP1,
				IVA, IVA_INFO, Stock,
				Designacao,Marca,
				TaxableGroupID, ItemTax, Ref_Ean
			FROM
				products_sync
			WHERE
				(PVP1 > 0)
			';

	$rs->db_open($db_link,$DB_name,$sql);
	// $total=$rs->db_rows;
	$resto=0;


	if(!$rs->EOF())
	{
		// VAMOS COLOCAR A FLAG DE TODOS A ZERO E SÓ FINAL VAMOS COLOCAR INATIVOS AQUELES CUJO A FLAG CONTINUAR A 0, APENAS PRODUTOS DE INTEGRAÇÃO É QUE SERÃO AFETADOS
		$res = Runquery($db_link, $DB_name, 'UPDATE products SET Flag=0');
		// $res=Runquery($db_link, $DB_name, 'UPDATE products_families SET FLAG=0 WHERE data_atualizacao != "0000-00-00 00:00:00" AND ID_Integracao > 0');
		// $res=Runquery($db_link, $DB_name, 'UPDATE brands SET FLAG=0 WHERE data_atualizacao != "0000-00-00 00:00:00" AND ref_integracao != ""');

		$importar=1;
		$total=$rs->db_rows;
		$resto=$total;
		if($total < 10) die(); // SE FOR DETECTADO POUCOS PRODUTOS MORRE AQUI
		while(!$rs->EOF())
		{
			echo "\n".'['.$resto.']';
			echo $REF = $rs->db_data['REF'];
			$IVA = ($rs->db_data['IVA']-1) * 100;
			$IVA_INFO = '';//$rs->db_data['IVA_INFO'];
			echo " - ".$Designacao = $rs->db_data['Designacao'];
			$Marca = $rs->db_data['Marca'];
			$ean = $rs->db_data['Ref_Ean'];


			$prod_titulo=$Designacao;

			$TaxableGroupID = $rs->db_data['TaxableGroupID'];
			$ItemTax = $rs->db_data['ItemTax']; // JÁ CONTEM IVA

			$PVP1 = $rs->db_data['PVP1'];// * $IVA; // PVP
			$Stock_novo = $rs->db_data['Stock'];

			$marca_id_alt1=0; $marca_id_alt2=0; $marca_id_alt3=0; $marca_id_alt4=0; $marca_id_alt5=0; $marca_id_alt6=0; $marca_id_alt7=0; $marca_id_alt8=0; $marca_id_alt9=0; $marca_id_alt10=0;
			$Marcas_familia=''; $Marcas_familia2=''; $Marcas_familia3=''; $Marcas_familia4=''; $Marcas_familia5='';

			$qtd_minima_enc = 1;
			$so_atualiza =  0;

			// FAMILIA PARA CATALOGAR
			$familia_id = 293;

			// MARCAS
			if($Marca) $marca_id = detect_brand($Marca);
			else $marca_id = 81; // SEM Marca

			echo ' - '.$Marca.' - ';
			echo ' --> '.$marca_id. ' | ';

			$prod_info = detect_product($so_atualiza, $active, $familia_id, $marca_id, $REF, $prod_id, $prod_titulo, $ean);
			if(isset($prod_info['erro']))
			{
				$Erro .= '|ERRO: '.$REF;
				$Estado = 0;
			}
			elseif($prod_info['prod_id'] > 0)
			{
				if($prod_info['familia_id'] > 0) detect_famprod($prod_info['prod_id'], $prod_info['familia_id']);
				else detect_famprod($prod_info['prod_id'], $familia_id);
				// PVP
				detect_products_objs($prod_info['prod_id'], $PVP1, $qtd_minima_enc, $Stock_novo, $REF, 0, $IVA, $IVA_INFO);


				// VAMOS GERAR O PRODUTO
				// gera_produtos($prod_info['prod_id'], $familia_id, $marca_id, 1, 'pt');
			}

			$rs2->db_close();

			$resto--;

			$rs->db_next();
			$total--;
		}

		$db_link = db_opendb_conection($DB_host, $DB_user, $DB_pass);
		$res = Runquery($db_link, $DB_name, 'UPDATE products SET Aproved = 0 WHERE Flag=0');

		exec('php '.$path.'crons/acelerador_pesquisa.php > /dev/null &');
	}
	$rs->db_close();




function detect_family($XNGroupCode, $XNGroupDesc_EN, $XNGroupDesc_PT, $FAMID=0, $Ref_Integracao2='', $Marcas='')
{
	$ItemCode=trim($XNGroupCode);
	$fam_id=0;
	if($ItemCode != '')
	{
		if(substr_count($XNGroupDesc_PT,'NÃO VISIVEL') || substr_count($XNGroupDesc_PT,'NAO VISIVEL') || substr_count($XNGroupDesc_PT,'nao visivel') || substr_count($XNGroupDesc_PT,'não visivel')) $visivel=0;
		else $visivel=1;

		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$rs=new DataObj;$rs2=new DataObj;

		$sql='SELECT ID, ID_ORG FROM products_families WHERE ID_Integracao="'.$ItemCode.'" AND Ref_Integracao="'.$Ref_Integracao2.'"';

		$rs->db_open($db_link,$DB_name,$sql);
		if(!$rs->EOF())
		{
			$fam_id=$rs->db_data['ID'];

			if($FAMID > 0) $sql='UPDATE products_families SET Marcas="'.$Marcas.'", ID_ORG="'.$FAMID.'", FLAG=1, visivel='.$visivel.', data_atualizacao="'.date('Y-m-d H:i:s').'", Ref_Integracao2="'.$Ref_Integracao2.'" WHERE ID_Integracao="'.$ItemCode.'" AND Ref_Integracao="'.($Ref_Integracao2).'"';
			else $sql='UPDATE products_families SET Marcas="'.$Marcas.'", FLAG=1, visivel='.$visivel.', data_atualizacao="'.date('Y-m-d H:i:s').'", Ref_Integracao2="'.$Ref_Integracao2.'" WHERE ID_Integracao="'.$ItemCode.'" AND Ref_Integracao="'.($Ref_Integracao2).'"';

			$res=Runquery($db_link, $DB_name, $sql);

			if(trim($XNGroupDesc_PT) != '') detect_family_lang($fam_id, $XNGroupDesc_PT, 'pt');
			// if(trim($XNGroupDesc_EN) != '') detect_family_lang($fam_id, $XNGroupDesc_EN, 'en');
		}
		else
		{
			$sql='INSERT INTO products_families (Marcas, ID_ORG, visivel, ID_integracao, data_atualizacao, Ref_Integracao, Ref_Integracao2, FLAG) VALUES ( "'.$Marcas.'", "'.$FAMID.'", '.$visivel.',"'.$ItemCode.'","'.date('Y-m-d H:i:s').'", "'.($Ref_Integracao2).'", "'.$Ref_Integracao2.'", 1)';
			$res=Runquery($db_link, $DB_name, $sql);
			$fam_id=db_get_last_insert_id($db_link);
			if($fam_id > 0)
			{
				if(trim($XNGroupDesc_PT) != '') detect_family_lang($fam_id, $XNGroupDesc_PT, 'pt');
				// if(trim($XNGroupDesc_EN) != '') detect_family_lang($fam_id, $XNGroupDesc_EN, 'en');
			}
		}
		$rs->db_close();

		// echo $sql."\n";

		return array('fam_id' => $fam_id);
	}
	return array();
}

function detect_family_lang($fam_id, $XNGroupDesc, $lingua)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs2=new DataObj;

	$sql='SELECT ID FROM products_families_lang WHERE ID_PAI="'.$fam_id.'" AND Lang="'.$lingua.'"';
	// echo $sql.'<br>';
	$rs2->db_open($db_link,$DB_name,$sql);
	if(!$rs2->EOF())
	{
		$sql='UPDATE products_families_lang SET Cabecalho="'.addslashes($XNGroupDesc).'" WHERE ID_PAI="'.$fam_id .'" and Lang="'.$lingua.'"';
		$res=Runquery($db_link, $DB_name, $sql);
	}
	else
	{
		$sql='INSERT INTO products_families_lang (ID_PAI,Cabecalho,Lang) VALUES ("'.$fam_id.'", "'.addslashes($XNGroupDesc).'", "'.$lingua.'")';
		// echo $sql.'<br>';
		$res=Runquery($db_link, $DB_name, $sql);
	}
	$rs2->db_close();
}
// FUNÇÃO PARA INSERIR O PRODUTO
function detect_product($so_atualiza=0, $active, $prod_fam_id, $marca_id, $ItemCode, $ItemCodeID, $ItemDesc_PT, $ean='')
{
	$prod_id = 0; $ID_ORG = $prod_fam_id;
	if($ItemCode != '')
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$rs=new DataObj;$rs2=new DataObj;

		$sql='SELECT ID, ID_ORG,ID_Marca FROM products WHERE Ref="'.$ItemCode.'"';
		$rs->db_open($db_link,$DB_name,$sql);
		if(!$rs->EOF())
		{
			$prod_id = $rs->db_data['ID'];
			$ID_ORG = $rs->db_data['ID_ORG'];
			$ID_Marca= $rs->db_data['ID_Marca'];
			if(($ID_Marca && $ID_Marca != 81) || !$marca_id)$marca_id = $ID_Marca;

			echo '-U-';

			// $sql='UPDATE products SET Data_fim="'.date('Y-m-d H:i:s').'", Carrinho=1, ID_ORG="'.$prod_fam_id.'", ID_Marca="'.$marca_id.'", Aproved="'.$active.'", Flag=1 WHERE Ref="'.$ItemCode.'"';
 			$sql='UPDATE products SET Aproved=1,Flag=1,ID_Marca='.$marca_id.', Ref_Ean="'.$ean.'" WHERE Ref="'.$ItemCode.'"';
			$res=Runquery($db_link, $DB_name, $sql);

			detect_product_lang($prod_id, $ItemDesc_PT, $ExtDesc_PT, $ExtDesc_PT2, 'pt');
		}
		elseif($so_atualiza == 0)
		{
			echo '-I-';
			$ItemCodeID=1999;
			$sql = 'INSERT INTO products(Ref, ID_ORG, ID_Marca, Data_criacao, Aproved, Flag, ID_Integracao, Carrinho, Ref_Ean) VALUES ("'.$ItemCode.'", "'.$prod_fam_id.'", "'.$marca_id.'", "'.date('Y-m-d H:i:s').'", "0", 1, "'.$ItemCodeID.'", 1, "'.$ean.'" )';
			$res = Runquery($db_link, $DB_name, $sql);
			$prod_id = db_get_last_insert_id($db_link);
			if($prod_id > 0)
			{
				detect_product_lang($prod_id, $ItemDesc_PT, $ExtDesc_PT, $ExtDesc_PT2, 'pt');
			}
		}
		$rs->db_close();

		return array('prod_id' => $prod_id, 'familia_id' => $ID_ORG);
	}

	return array('erro' => 'REFERÊNCIA DO PRODUTO VAZIA');
}

function detect_product_lang($prod_id, $ItemDesc, $ExtDesc='',  $ExtDesc2='', $lingua='pt')
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs2=new DataObj;

	$sql='SELECT ID FROM products_lang WHERE ID_PAI="'.$prod_id.'" AND Lang="'.$lingua.'"';
	$rs2->db_open($db_link,$DB_name,$sql);
	if(!$rs2->EOF())
	{
		// $sql='UPDATE products_lang SET Cabecalho="'.addslashes($ItemDesc).'", Texto1="'.addslashes($ExtDesc).'", Texto3="'.addslashes($ExtDesc).'" WHERE ID_PAI="'.$prod_id .'" and Lang="'.$lingua.'"';
		//$sql='UPDATE products_lang SET Cabecalho="'.addslashes($ItemDesc).'" WHERE ID_PAI="'.$prod_id .'" and Lang="'.$lingua.'"';
		//$res=Runquery($db_link, $DB_name, $sql);
	}
	else
	{
		// $sql='INSERT INTO products_lang (ID_PAI, Cabecalho, Texto1, Texto3, Lang) VALUES ("'.$prod_id.'", "'.addslashes($ItemDesc).'", "'.addslashes($ExtDesc).'", "'.addslashes($ExtDesc).'", "'.$lingua.'")';
		$sql='INSERT INTO products_lang (ID_PAI, Cabecalho, Lang) VALUES ("'.$prod_id.'", "'.addslashes($ItemDesc).'", "'.$lingua.'")';
		$res=Runquery($db_link, $DB_name, $sql);
	}
	$rs2->db_close();
}
// PRODUTO NA FAMILIA
function detect_famprod($ID_PROD=0, $ID_ORG=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;$rs2=new DataObj;

	$sql='SELECT ID_PROD, ID_ORG FROM products_families_obj WHERE ID_PROD="'.$ID_PROD.'" AND ID_ORG="'.$ID_ORG.'" ';
	$rs->db_open($db_link,$DB_name,$sql);
	if(!$rs->EOF())
	{
		$sql='UPDATE products_families_obj SET ID_ORG="'.$ID_ORG.'" WHERE ID_PROD="'.$ID_PROD.'"  ';
		$res=Runquery($db_link, $DB_name, $sql);
	}
	else
	{
		$sql='INSERT INTO products_families_obj (ID_PROD, ID_ORG) VALUES ("'.$ID_PROD.'", "'.$ID_ORG.'")';
		$res=Runquery($db_link, $DB_name, $sql);
	}

	if($ID_ORG > 0)
	{
		$sql='DELETE FROM products_families_obj WHERE  ID_PROD="'.$ID_PROD.'" AND ID_ORG<>"'.$ID_ORG.'"';
		$res=Runquery($db_link, $DB_name, $sql);
	}

	$rs->db_close();
}

// TABELAS DE EQUIVALENTES
function detect_products_equivalentes($ID_PROD=0, $equivalentes=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;$rs2=new DataObj;

	$equivalentes_arr=explode('||', ltrim(rtrim($equivalentes, '|'), '|'));

	$sql='DELETE FROM produtos_opcoes WHERE ID_Prod='.$ID_PROD;
	$res=Runquery($db_link, $DB_name, $sql);

	for($a=0; $a<migration_count($equivalentes_arr); $a++)
	{
		$sql='SELECT ID FROM products WHERE Ref="'.$equivalentes_arr[$a].'"';
		$rs->db_open($db_link,$DB_name,$sql);
		if(!$rs->EOF())
		{
			$sql='INSERT INTO produtos_opcoes (ID_Prod, ID_Prod2) VALUES ("'.$ID_PROD.'","'.$rs->db_data['ID'].'")';
			$res=Runquery($db_link, $DB_name, $sql);
		}
		$rs->db_close();
	}
}

// TABELAS DE PREÇOS
function detect_products_objs($ID_PROD=0, $obj_pvp=0, $obj_qtdmin=0, $obj_stock=0, $obj_ref='', $tipo_pvp=0, $obj_iva=0, $obj_iva_txt='', $REF='')
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;$rs2=new DataObj;

	// if($obj_stock<=0) $obj_stock=1;

	$sql='SELECT obj_id FROM products_objs WHERE obj_type_id="'.$ID_PROD.'" AND obj_val2="'.$tipo_pvp.'"';
	$rs->db_open($db_link,$DB_name,$sql);
	if(!$rs->EOF())
	{
		$obj_id= $rs->db_data['obj_id'];

		$sql='UPDATE products_objs SET obj_type="products", obj_pvp="'.$obj_pvp.'", obj_qtdmin="'.$obj_qtdmin.'", obj_stock="'.$obj_stock.'", obj_iva="'.$obj_iva.'", obj_iva_txt="'.$obj_iva_txt.'" WHERE obj_type_id="'.$ID_PROD.'" AND obj_val2="'.$tipo_pvp.'"';
		//echo 'ID_PROD: '.$obj_ref.' | '.$sql."<br>";
		$res=Runquery($db_link, $DB_name, $sql);

		$sql='UPDATE products_objs_lang SET Cabecalho="'.$obj_ref.'" WHERE ID_PAI="'.$obj_id.'" AND Lang="pt"';
		$res=Runquery($db_link, $DB_name, $sql);
	}
	else
	{
		$sql='INSERT INTO products_objs (obj_type_id, obj_ativo, obj_pvp, obj_qtdmin, obj_stock, obj_type, obj_val2, obj_iva, obj_iva_txt) VALUES ("'.$ID_PROD.'", 1, "'.$obj_pvp.'", "'.$obj_qtdmin.'", "'.$obj_stock.'", "products", "'.$tipo_pvp.'","'.$obj_iva.'","'.$obj_iva_txt.'")';
		$res=Runquery($db_link, $DB_name, $sql);
		//echo 'ID_PROD: '.$obj_ref.' | '.$sql."<br>";
		$obj_id=db_get_last_insert_id($db_link);

		$sql='INSERT INTO products_objs_lang (Cabecalho, ID_PAI, Lang) VALUES ("'.$obj_ref.'", "'.$obj_id.'", "pt")';
		$res=Runquery($db_link, $DB_name, $sql);
	}
	$rs->db_close();
}

function getCategoriesRecursive($id_org)
{
	$hConn=db_opendb_conection($GLOBALS['DB_host'],$GLOBALS['DB_user'],$GLOBALS['DB_pass']);
	$obj=new DataObj;
	$arvore2=array();
	$pai=$id_org;
	while($pai > 0)
	{
		$id_org=$pai;
		$sql="SELECT ID, ID_ORG FROM products_families WHERE ID=$pai";
		$obj->db_open($hConn,$GLOBALS['DB_name'],$sql);
		$pai=$obj->db_data["ID_ORG"];
		$arvore2[]=$obj->db_data["ID"];
	}

	if(empty($arvore2)) $arvore2[]=$id_org;

	$output="";
	$t=(migration_count($arvore2)-1);
	for($a=0;$a<migration_count($arvore2);$a++)
	{
		$output[$t]=$arvore2[$a];
		$t--;
	}
	ksort($output);
	$obj->db_close(1);
	return $output;
}

function detect_filter_products($prod_id, $id_org=0, $marca_id=0, $category_id_import=0, $value_id_import=0, $mostra='1')
{
	if($prod_id > 0)
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$rs2=new DataObj;

		if($category_id_import==0 && $value_id_import==0) $sql='SELECT prod_id FROM filters_products WHERE prod_id="'.$prod_id.'"';
		else $sql='SELECT prod_id FROM filters_products WHERE prod_id="'.$prod_id.'" AND cat_id="'.$category_id_import.'" AND valor_id="'.$value_id_import.'"';


		$fams=getCategoriesRecursive($id_org);
		// print_r($fams);
		if(isset($fams[0])) $fam_id1=$fams[0]; else $fam_id1=$id_org;
		if(isset($fams[1])) $fam_id2=$fams[1]; else $fam_id2=0;
		if(isset($fams[2])) $fam_id3=$fams[2]; else $fam_id3=0;
		if(isset($fams[3])) $fam_id4=$fams[3]; else $fam_id4=0;

		$rs2->db_open($db_link,$DB_name,$sql);
		if(!$rs2->EOF())
		{

			$sql ='UPDATE filters_products SET FLAG=1, filtro_area="'.$mostra.'", filtros_rel2="'.$category_id_import.';'.$value_id_import.'",  fam_id1="'.$fam_id1.'", fam_id2="'.$fam_id2.'", fam_id3="'.$fam_id3.'", marca_id="'.$marca_id.'" where prod_id="'.$prod_id.'" AND cat_id="'.$category_id_import.'" AND valor_id="'.$value_id_import.'"';
			$res=Runquery($db_link, $DB_name, $sql);
		}
		else
		{
			$sql='
						INSERT INTO filters_products
						(
							cat_id, valor_id, prod_id, fam_id1, fam_id2, fam_id3, marca_id, filtros_rel2, FLAG, filtro_active, filtro_area
						)
						VALUES
						(
							"'.$category_id_import.'", "'.$value_id_import.'", "'.$prod_id.'", "'.$fam_id1.'", "'.$fam_id2.'", "'.$fam_id3.'", "'.$marca_id.'", "'.$category_id_import.';'.$value_id_import.'", 1, 1, "'.$mostra.'"
						)
					';
			$res=Runquery($db_link, $DB_name, $sql);
		}

		// echo $sql."\n";
		$rs2->db_close(1);
	}
}
function detect_filter_values($ordem2=0, $category_id_import=0, $value_id_import='', $lingua='pt', $filter='')
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs2=new DataObj;

	$value_id=0;

	// echo 'xx2:'.$category_id_import.'|'.$value_id_import."\n";

	if(trim($filter) != '')
	{
		// if($filter == 'I') $filter='INVERNO';
		// elseif($filter == 'V') $filter='VERÃO';
		// elseif($filter == 'P') $filter='PERMANENTE';

		$sql='
				SELECT
					value_id
				FROM
					filters_values
				WHERE
					value_id_import_ref="'.limpa_special($value_id_import).'"
				';
			// echo $sql."\n";
		$rs2->db_open($db_link,$DB_name, $sql);
		if(!$rs2->EOF())
		{
			$value_id=$rs2->db_data['value_id'];
			// $sql='UPDATE filters_values SET value_order="'.$ordem2.'", category_id='.$category_id_import.',values_name="'.addslashes($filter).'", value_active=1, value_flag=1 WHERE value_id_import_ref="'.limpa_special($value_id_import).'"';
			$sql='UPDATE filters_values SET category_id='.$category_id_import.', value_active=1, value_flag=1, data="'.date('Y-m-d H:i:s').'" WHERE value_id_import_ref="'.limpa_special($value_id_import).'"';
			$res=Runquery($db_link, $DB_name, $sql);

			// for($a=0; $a<count($GLOBALS['linguas_importa']); $a++)
			// {
				// $lingua=$GLOBALS['linguas_importa'][$a];
				// $sql='UPDATE filters_values_lang SET values_name="'.addslashes($filter).'" WHERE category_id_import='.$category_id_import.' AND value_id_import_ref="'.limpa_special($value_id_import).'" AND values_lang="'.$lingua.'"';
				// $res=Runquery($db_link, $DB_name, $sql);
			// }
		}
		else
		{
			$sql='INSERT INTO filters_values(value_order, category_id, value_active, value_flag, category_id_import, value_id_import_ref, data) VALUES('.$ordem2.', '.$category_id_import.', 1, 1, '.$category_id_import.', "'.limpa_special($value_id_import).'", "'.date('Y-m-d H:i:s').'")';
			$res=Runquery($db_link, $DB_name, $sql);
			$value_id=db_get_last_insert_id($db_link);
			for($a=0; $a<migration_count($GLOBALS['linguas_importa']); $a++)
			{
				$lingua=$GLOBALS['linguas_importa'][$a];
				$sql='INSERT INTO filters_values_lang(values_id, values_name, values_lang, category_id_import, value_id_import_ref) VALUES( '.$value_id.', "'.addslashes($filter).'", "'.$lingua.'", '.$category_id_import.', "'.limpa_special($value_id_import).'")';
				// echo $sql."\n";
				$res=Runquery($db_link, $DB_name, $sql);
			}
		}
		$rs2->db_close(1);
	}
	return $value_id;
}
// TABELAS DE FILTROS
function detetect_product_filters($fam_id=0, $prod_id=0, $marca_id=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);

	$fams=getCategoriesRecursive_sync($fam_id);

	if(isset($fams[0])) $fam_id1=$fams[0]; else $fam_id1=$fam_id;
	if(isset($fams[1])) $fam_id2=$fams[1]; else $fam_id2=0;
	if(isset($fams[2])) $fam_id3=$fams[2]; else $fam_id3=0;

	$rs3=new DataObj;
	$rs3->db_open($db_link,$DB_name,'SELECT prod_id FROM filters_products WHERE prod_id="'.$prod_id.'"');
	if($rs3->EOF())
	{

		$sql='
				INSERT INTO filters_products
				(
					cat_id, valor_id, prod_id, fam_id1, fam_id2, fam_id3, marca_id, filtros_rel2, FLAG, filtro_active
				)
				VALUES
				(
					"0", "0", "'.$prod_id.'", "'.$fam_id1.'", "'.$fam_id2.'", "'.$fam_id3.'", "'.$marca_id.'", "", 1, 1
				)
			';

		$res=Runquery($db_link, $GLOBALS['DB_name'], $sql);
	}
	else
	{
		$sql ='UPDATE filters_products SET fam_id1="'.$fam_id1.'", fam_id2="'.$fam_id2.'", fam_id2="'.$fam_id3.'", marca_id="'.$marca_id.'" where prod_id="'.$prod_id.'"';
		$res=Runquery($db_link, $GLOBALS['DB_name'], $sql);
	}
}
function getCategoriesRecursive_sync($id_org)
{
	$hConn=db_opendb_conection($GLOBALS['DB_host'],$GLOBALS['DB_user'],$GLOBALS['DB_pass']);
	$obj=new DataObj;
	$arvore2=array();
	$pai=$id_org;
	while($pai > 0)
	{
		$id_org=$pai;
		$sql="SELECT ID, ID_ORG FROM products_families WHERE ID=$pai";
		$obj->db_open($hConn,$GLOBALS['DB_name'],$sql);
		$pai=$obj->db_data["ID_ORG"];
		$arvore2[]=$obj->db_data["ID"];
	}

	if(empty($arvore2)) $arvore2[]=$id_org;

	$output="";
	$t=(migration_count($arvore2)-1);
	for($a=0;$a<migration_count($arvore2);$a++)
	{
		$output[$t]=$arvore2[$a];
		$t--;
	}
	ksort($output);
	$obj->db_close();
	return $output;
}

function detect_brand($brand='')
{
	$ItemCode=trim($brand);
	$marca_id=0;
	if($ItemCode != '')
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$rs=new DataObj;$rs2=new DataObj;

		$sql='SELECT ID FROM brands WHERE ref_integracao="'.addslashes(limpa_special($ItemCode)).'"';
		$rs->db_open($db_link,$DB_name,$sql);
		if(!$rs->EOF())
		{
			$marca_id=$rs->db_data['ID'];

			$sql='UPDATE brands SET data_atualizacao="'.date('Y-m-d H:i:s').'", FLAG=1 WHERE ref_integracao="'.addslashes(limpa_special($ItemCode)).'"';
			$res=Runquery($db_link, $DB_name, $sql);

			detect_brand_lang($marca_id, $ItemCode, 'pt');
			detect_brand_lang($marca_id, $ItemCode, 'en');
		}
		else
		{
			$sql='INSERT INTO brands (visivel, ref_integracao, data_atualizacao, FLAG) VALUES (1, "'.addslashes(limpa_special($ItemCode)).'", "'.date('Y-m-d H:i:s').'", 1)';
			$res=Runquery($db_link, $DB_name, $sql);
			$marca_id=db_get_last_insert_id($db_link);
			if($marca_id > 0)
			{
				detect_brand_lang($marca_id, $ItemCode, 'pt');
				// detect_brand_lang($marca_id, $ItemCode, 'en');
			}
		}
		$rs->db_close();


return $marca_id;

//		return array('marca_id' => $marca_id);
	}
	return array();
}

function detect_brand_lang($marca_id, $ItemCode, $lingua)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs2=new DataObj;

	$sql='SELECT ID FROM brands_lang WHERE ID_PAI="'.$marca_id.'" AND Lang="'.$lingua.'"';
	$rs2->db_open($db_link,$DB_name,$sql);
	if(!$rs2->EOF())
	{
		$sql='UPDATE brands_lang SET Nome="'.addslashes($ItemCode).'" WHERE ID_PAI="'.$marca_id .'" and Lang="'.$lingua.'"';
		$res=Runquery($db_link, $DB_name, $sql);
	}
	else
	{
		$sql='INSERT INTO brands_lang (ID_PAI, Nome, Lang) VALUES ("'.$marca_id.'", "'.addslashes($ItemCode).'", "'.$lingua.'")';
		$res=Runquery($db_link, $DB_name, $sql);
	}
	$rs2->db_close();
}
?>