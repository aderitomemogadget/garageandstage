<?php

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////// ATENÇÃO, NOVO SCRIPT, FAZER BACKUP ANTES DE MODIFICAR ///////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////

$path=dirname( __FILE__ ) . '/../../core/';
require_once $path . 'core_files.php';
$path2=dirname( __FILE__ ) . '/../../';
include $path2 . 'admin/products/filtros/funcoes.inc.php';
if(!isset($_GET['log'])) $log=0;
error_reporting(E_ERROR); ini_set('display_errors',1);

header('Content-Type: text/html; charset=utf-8');
ini_set('max_execution_time','60000');
ini_set('max_input_time','60000');
ini_set('memory_limit','-1');

// LER DO SETTINGS O ID DE CLIENTE NO SITE DA MACORLUX
global $id_revendedor;

$filename=$path2 . 'files/json_'.date('Ymd').'_'.$id_revendedor.'.txt';
$filename_del=$path2 . 'files/json_'.date('Ymd').'_'.$id_revendedor.'.txt';

$filename_importado=$path2 . 'files/importado/json_'.date('Ymd').'_'.$id_revendedor.'.txt';

if(file_exists($filename_importado)) exit; // CASO JÁ TENHA IMPORTADO HOJE MORRE AQUI

// SE AINDA NÃO EXISTIR, FAZ DOWNLOAD DO FICHEIRO DA MACORLUX
echo "FASE 1\n";
if(!file_exists($filename))
{

	if($json=file_get_contents('http://www.macorlux.pt/img_upload/cache/json_'.date('Ymd').'_'.$id_revendedor.'.txt'))
	{
		echo "1.2 A Fazer download do json ".'json_'.date('Ymd').'_'.$id_revendedor.".txt\n";

		if(substr_count($json, '99999999999999999999'))
		{
			echo "1.3 O ficheiro esta completo, vamos coloca-lo na pasta\n";

			file_put_contents($filename, str_replace('99999999999999999999', '', $json));
		}
		else die('1.3 O ficheiro não acabou de ser criado!');
	}
	else
	{
		echo "1.1 A Criar na macorlux json ".'http://www.macorlux.pt/img_upload/cache/json_'.date('Ymd').'_'.$id_revendedor.".txt\n";
		echo "http://www.macorlux.pt/webservice_freeplace_novo.php?small=1&user=memogadget&pass=domesticos&id_revendedor=$id_revendedor&exec=1\n";
		echo file_get_contents('http://www.macorlux.pt/webservice_freeplace_novo.php?small=1&user=memogadget&pass=domesticos&id_revendedor='.$id_revendedor.'&exec=1');
		exit;
	}
}
else
{
	echo "1.4 A importar o ficheiro $filename\n";
	$json=file_get_contents($filename);
}

$json=str_replace('99999999999999999999', '', $json);
$json=json_decode($json, true);

$cont=0; $cont2=0;
$rs=new DataObj; $rs2=new DataObj; $rs3=new DataObj;
global $DB_host,$DB_user,$DB_pass, $DB_name;
$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);

var_dump($db_link);
// VAMOS VERIFICAR SE OS CAMPOS EXISTEM TODOS NA BASE DE DADOS

// echo $DB_name,'-products_images-',$db_link."...\n";
$fields=db_list_fields($DB_name,'products',$db_link);
$columns=db_num_fields($fields);
for($i=0; $i < $columns; $i++){$field_array[]=db_field_name($fields,$i);}
if(!migration_in_array('Ref_secundaria', $field_array))$res=Runquery($db_link,$DB_name,'ALTER TABLE products ADD Ref_secundaria Varchar(255)');
if(!migration_in_array('Ref_Ean', $field_array))$res=Runquery($db_link,$DB_name,'ALTER TABLE products ADD Ref_Ean Varchar(255)');
if(!migration_in_array('u_coretiq', $field_array))$res=Runquery($db_link,$DB_name,'ALTER TABLE products ADD u_coretiq Varchar(255)');
if(!migration_in_array('u_catetiq', $field_array))$res=Runquery($db_link,$DB_name,'ALTER TABLE products ADD u_catetiq Varchar(255)');
if(!migration_in_array('u_imagetiq', $field_array))$res=Runquery($db_link,$DB_name,'ALTER TABLE products ADD u_imagetiq Varchar(255)');

$fields=db_list_fields($DB_name,'products_images',$db_link);
$columns=db_num_fields($fields);
for($i=0; $i < $columns; $i++){$field_array[]=db_field_name($fields,$i);}
if(!migration_in_array('URL_Source', $field_array))$res=Runquery($db_link,$DB_name,'ALTER TABLE products_images ADD URL_Source Varchar(255)');

$fields=db_list_fields($DB_name,'menus_filtros',$db_link);
$columns=db_num_fields($fields);
for($i=0; $i < $columns; $i++){$field_array[]=db_field_name($fields,$i);}
if(!migration_in_array('menu_data', $field_array))$res=Runquery($db_link,$DB_name,'ALTER TABLE menus_filtros ADD menu_data DATETIME NOT NULL DEFAULT \'0000-00-00 00:00:00\'');
if(!migration_in_array('ID_Integracao', $field_array))$res=Runquery($db_link,$DB_name,'ALTER TABLE menus_filtros ADD ID_Integracao INT(11)');

$fields=db_list_fields($DB_name,'products_families',$db_link);
$columns=db_num_fields($fields);
for($i=0; $i < $columns; $i++){$field_array[]=db_field_name($fields,$i);}
if(!migration_in_array('FLAG', $field_array))$res=Runquery($db_link,$DB_name,'ALTER TABLE products_families ADD `FLAG` TINYINT(1) NOT NULL ;');
if(!migration_in_array('data_atualizacao', $field_array))$res=Runquery($db_link,$DB_name,'ALTER TABLE products_families ADD data_atualizacao DATETIME NOT NULL DEFAULT \'0000-00-00 00:00:00\'');

$fields=db_list_fields($DB_name,'brands',$db_link);
$columns=db_num_fields($fields);
for($i=0; $i < $columns; $i++){$field_array[]=db_field_name($fields,$i);}
if(!migration_in_array('FLAG', $field_array))$res=Runquery($db_link,$DB_name,'ALTER TABLE brands ADD `FLAG` TINYINT(1) NOT NULL ;');
if(!migration_in_array('data_atualizacao', $field_array))$res=Runquery($db_link,$DB_name,'ALTER TABLE brands ADD data_atualizacao DATETIME NOT NULL DEFAULT \'0000-00-00 00:00:00\'');

// PARA TORNAR A IMPORTAÇÃO MAIS RAPIDA, VAMOS CARREGAR PARA UM ARRAY TODOS OS PRODUTOS QUE ESTAO EM BASE DE DADOS
$rs->db_open($db_link, $DB_name, 'SELECT ID, ID_ORG, ID_Integracao, Ref, preco_revenoff, Sync FROM products');
while(!$rs->EOF())
{
	$prod_refs[$rs->db_data['Ref']]=$rs->db_data['ID'];
	$prod_dados[$rs->db_data['ID']][0]=$rs->db_data['ID_ORG'];
	$prod_dados[$rs->db_data['ID']][1]=$rs->db_data['preco_revenoff'];
	$prod_dados[$rs->db_data['ID']][2]=$rs->db_data['ID_Integracao'];
	$prod_dados[$rs->db_data['ID']][3]=$rs->db_data['Sync'];
	$rs->db_next();
}
$rs->db_close();

echo "1.3 Produtos carregados para a memoria\n";

// PARA TORNAR A IMPORTAÇÃO MAIS RAPIDA, VAMOS CARREGAR PARA UM ARRAY TODOS OS PRODUTOS QUE ESTAO EM BASE DE DADOS.
$rs->db_open($db_link, $DB_name, 'SELECT ID,ID_Integracao FROM products_families');
while(!$rs->EOF())
{
	$fams_dados[$rs->db_data['ID_Integracao']]=$rs->db_data['ID'];
	$fams_dados_preco[$rs->db_data['ID']]=$rs->db_data['preco_revenoff'];
	$rs->db_next();
}
$rs->db_close();


echo "1.7 Precos carregadas para a memoria\n";


$email_txt='';
global $iva_default;
$filtros_rel2='';
$xz=0;


// echo '++++'.count($json);
// exit;

$small=1;

foreach($json as $produtos)
{
	$t=migration_count($produtos);
	foreach($produtos as $prod)
	{
		if(!$db_link) $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);

		echo $t.'|';$t--;

		// INICIALIZA VARIAVEIS
		$preco_revenoff_marca=0;
		$preco_revenoff_fam=0;
		$preco_revenoff_prod=0;
		$prod_id=0;
		$outlet=0;
		$val_p2=0;
		$news_l=0;
		$val_promo=0;
		$Ref_Ean='';

		if($small==1)
		{
			$prod_ID=					$prod['1'];
	 		$prod_Referencia=			$prod['2'];
	 		$prod_Preco=				$prod['16'];
	 		$prod_Preco_Promo=			$prod['17'];
	 		$prod_Preco_Original=		$prod['18'];
	 		$prod_ProdAss=				$prod['20'];
	 		$Ref_Ean=					$prod['31'];
	 	}
		else
		{
			$prod_ID=					$prod['ID'];
	 		$prod_Referencia=			$prod['Referencia'];
	 		$prod_Preco=				$prod['Preco'];
	 		$prod_Preco_Promo=			$prod['Preco_Promo'];
	 		$prod_Preco_Original=		$prod['Preco_Original'];
	 		$prod_ProdAss=				$prod['ProdAss'];
	 		$Ref_Ean=					$prod['Ean'];
	 	}


		// VERIFICA SE JÁ EXISTE A REFERÊNCIA NA BD
		if($produto_id=$prod_refs[$prod_Referencia]) // JA EXISTE
		{
			$ID_ORG=$prod_dados[$produto_id][0];
			$preco_revenoff_prod=$prod_dados[$produto_id][1];
			$sync=$prod_dados[$produto_id][3];


			if($prod_ProdAss == '')
			{
				// TEM PRODUTOS ACESSORIOS
				$obj_pvp_old=0;
				$obj_pvp_old=floatval($precos_dados[$produto_id]);

				// VOLTA A INSERIR AS LINHAS DE PRODUCTS_OBJ E LANG
				if($preco_revenoff_prod == 1) $val_p=floatval(aplicarIVA($prod_Preco_Original));
				elseif($preco_revenoff_fam==1) $val_p=floatval(aplicarIVA($prod_Preco_Original));
				elseif($preco_revenoff_marca==1) $val_p=floatval(aplicarIVA($prod_Preco_Original));
				else $val_p=floatval(aplicarMargem($prod_Preco));

				$Data_ultimo_desconto='0000-00-00';
				$Desconto_percentagem=0;
				$perc_verfica=((($obj_pvp_old - $val_p ) / ($obj_pvp_old)) * 100);

				if($id_revendedor > 0)
				{
					$news_l=1;
					$val_promo=0;
				}
				else
				{
					if($val_p < $obj_pvp_old && $perc_verfica > 60)
					{
						$val_p2=$val_p;
						$val_p=$obj_pvp_old;
						$val_promo=0;
					}
					elseif($val_p < $obj_pvp_old && $val_p > 0 && $perc_verfica <= 60) //  && $perc_verfica <= 20
					{
						$news_l=1;
						$val_promo=$val_p;
						$val_p=$obj_pvp_old;
						$Data_ultimo_desconto=date('Y-m-d');
						$Desconto_percentagem=$perc_verfica;
					}
					else $news_l=1;
				}

				if($val_promo != $val_p && $val_promo > 0) $promo=1; else $promo=0;
			}

			// SE VIA BACKOFFICE TIRARMOS A SINCRONISAÇÃO ESTA FLAG FICA IGUAL A 1
			if($sync == 0)
			{
				if($prod_dados[$produto_id][1] == 0)
				{
					// SE O PRODUTO JA FOI INSERIDO NAO DEVEMOS ALTERAR CERTAS FLAGS
					$sql='UPDATE LOW_PRIORITY products SET Preco1="'.$prod_Preco.'", MargemCli="'.aplicarMargem_ret($prod_Preco).'", Preco2="'.ValorPagarMargens($prod_Preco).'", Data_ultimo_desconto="'.$Data_ultimo_desconto.'", Desconto_percentagem="'.$Desconto_percentagem.'" WHERE ID="'.$produto_id.'"';
					$res=Runquery($db_link,$DB_name,$sql);
				}
				else
				{
					if($prod_ProdAss != '') $sql='UPDATE LOW_PRIORITY products SET Preco1="'.$prod_Preco.'", MargemCli="'.aplicarMargem_ret($prod_Preco).'", Preco2="'.ValorPagarMargens($prod_Preco).'", Data_ultimo_desconto="'.$Data_ultimo_desconto.'", Desconto_percentagem="'.$Desconto_percentagem.'" WHERE ID="'.$produto_id.'"';
					else $sql='UPDATE LOW_PRIORITY products SET Preco1="'.$prod_Preco.'", MargemCli="'.aplicarMargem_ret($prod_Preco).'", Preco2="'.ValorPagarMargens($prod_Preco).'", Data_ultimo_desconto="'.$Data_ultimo_desconto.'", Desconto_percentagem="'.$Desconto_percentagem.'"  WHERE ID="'.$produto_id.'"';
					$res=Runquery($db_link,$DB_name,$sql);
				}



			}
			$cont++;
		}
		else
		{
			//Nao faz nada
		}

		if($produto_id > 0 && $sub_fam_id > 0 && $prod_Marca_id > 0) gera_produtos($produto_id, $sub_fam_id, $prod_Marca_id, 1);
	}


	echo 'Total Prods: ' . $total_p.'<br />';
	echo 'Removeu: ' . $del.'<br />';
	echo 'Fez '.$cont2.' INSERTS e '.$cont.' UPDATES Total de '.($cont+$cont2)."\n";

	// VAMOS LIMPAR TODOS OS FICHEIRO NA PASTA IMPORTADO
	foreach (glob($GLOBALS['site_shell_url']."files/importado/*.txt") as $filename_imp)
	{
		@unlink($filename_imp);
	}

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


	if($res && $fam_id1 > 0 && ($fam_ordem1 > 0 || $v_fam_ordem1 > 0)) filtros_menus($cat_id, $value_id, $fam_id1, $fam_ordem1, $v_fam_ordem1, $f_ativo);
	if($res && $fam_id2 > 0 && ($fam_ordem2 > 0 || $v_fam_ordem2 > 0)) filtros_menus($cat_id, $value_id, $fam_id2, $fam_ordem2, $v_fam_ordem2, $f_ativo);
}

function filtros_menus($cat_id, $value_id, $fam_id, $fam_ordem, $v_fam_ordem, $f_ativo)
{
	global $DB_host,$DB_user,$DB_pass, $DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;

	$sql='SELECT menu_fam_id FROM menus_filtros WHERE menu_fam_id="'.$fam_id.'" AND menu_cat_id="'.$cat_id.'" AND menu_valor_id=0';
	$rs->db_open($db_link, $DB_name, $sql);
	if(!$rs->EOF())
	{
		$sql ='UPDATE menus_filtros SET menu_data="'.date('Y-m-d H:i:s').'", ID_Integracao="'.$cat_id.'", menu_flag=1, menu_ordem="'.$fam_ordem.'", menu_cat_nome="'.buscacategoriafiltros($cat_id).'", menu_visivel="1" WHERE menu_fam_id="'.$fam_id.'" AND menu_cat_id="'.$cat_id.'" AND menu_valor_id=0';
		$res=Runquery($db_link, $GLOBALS['DB_name'], $sql);
	}
	else
	{
		$sql ='INSERT INTO menus_filtros(ID_Integracao, menu_fam_id, menu_ordem, menu_cat_id, menu_cat_nome, menu_visivel, menu_flag, menu_data) VALUES("'.$cat_id.'", "'.$fam_id.'", "'.$fam_ordem.'", "'.$cat_id.'", "'.buscacategoriafiltros($cat_id).'", "'.$f_ativo.'", 1, "'.date('Y-m-d H:i:s').'")';
		$res=Runquery($db_link, $GLOBALS['DB_name'], $sql);
	}
	$rs->db_close();


	$sql='SELECT menu_fam_id FROM menus_filtros WHERE menu_fam_id="'.$fam_id.'" AND menu_cat_id="'.$cat_id.'" AND menu_valor_id="'.$value_id.'"';
	$rs->db_open($db_link, $DB_name, $sql);
	if(!$rs->EOF())
	{
		$sql ='UPDATE menus_filtros SET menu_data="'.date('Y-m-d H:i:s').'", ID_Integracao="'.$value_id.'", menu_flag=1, menu_ordem="'.$v_fam_ordem.'", menu_cat_nome="'.buscacategoriafiltros($cat_id).'", menu_valor_nome="'.buscavalorfiltros($value_id).'", menu_visivel="'.$f_ativo.'" WHERE  menu_fam_id="'.$fam_id.'" AND menu_cat_id="'.$cat_id.'" AND menu_valor_id="'.$value_id.'"';
		$res=Runquery($db_link, $GLOBALS['DB_name'], $sql);
	}
	else
	{
		$sql ='INSERT INTO menus_filtros(ID_Integracao, menu_fam_id, menu_ordem, menu_cat_id, menu_cat_nome, menu_valor_id, menu_valor_nome, menu_visivel, menu_flag,menu_data) VALUES("'.$value_id.'", "'.$fam_id.'", "'.$v_fam_ordem.'", "'.$cat_id.'", "'.buscacategoriafiltros($cat_id).'", "'.$value_id.'", "'.buscavalorfiltros($value_id).'", "'.$f_ativo.'", 1, "'.date('Y-m-d H:i:s').'")';
		$res=Runquery($db_link, $GLOBALS['DB_name'], $sql);
	}
	$rs->db_close();
}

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
function getBrandsimg($prod_Marca_id=0, $prod_Marca_id_macor=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);

	if($prod_Marca_id > 0 && $prod_Marca_id_macor > 0)
	{
		$ext='';

		$url='http://www.macorlux.pt/img_upload/marcas/'.$prod_Marca_id_macor.'_2.jpg';
		$imageArray=@getimagesize($url);
		if(!$imageArray[0])
		{
			$url='http://www.macorlux.pt/img_upload/marcas/'.$prod_Marca_id_macor.'_2.png';
			$imageArray=@getimagesize($url);
			if(!$imageArray[0])
			{
				$url='http://www.macorlux.pt/img_upload/marcas/'.$prod_Marca_id_macor.'_2.gif';
				$imageArray=@getimagesize($url);
			}
		}

		if(!empty($imageArray[0]))
		{
			$ext=pathinfo($url, PATHINFO_EXTENSION);
			$img=$GLOBALS['site_shell_url'].'files/brands/'.$prod_Marca_id.'_1.'.$ext;

			if(!file_exists($img)) file_put_contents($img, file_get_contents($url));
			$sql='UPDATE LOW_PRIORITY brands SET img_ext="'.$ext.'" WHERE ID="'.$prod_Marca_id .'"';
			$res=Runquery($db_link, $DB_name, $sql);
		}
	}
}
function aplicarIVA($preco_revendedor)
{
	// global $iva_default;
	// $iva=1+(floatval($iva_default)/100);
	// $preco_revendedor *= $iva; //PRECO C/IVA
	return $preco_revendedor;
}
function aplica_margens_valor($valor=0)
{
	// +7% nos produtos de valor entre 198.01€ e 298€
	// +6% nos produtos entre 298.01€ e 498 €
	// +4% entre 498.01€ e 998€
	// +5%  de 998.01€ a 1498€
	// +4% e 3% acima de qualquer  produto  de valor superior a 1498.01€.

	if($valor >= 1498.01){$valor *= 1.03;}
	elseif($valor >= 998.01 && $valor < 1498) $valor *= 1.05;
	elseif($valor >= 498.01 && $valor < 998) $valor *= 1.04;
	elseif($valor >= 298.01 && $valor < 498) $valor *= 1.06;
	elseif($valor >= 198.01 && $valor < 298) $valor *= 1.07;
	else $valor *= 1.08;

	return $valor;
}
function aplicarMargem($preco_revendedor)
{
	global $iva_default;
	// if($preco_revendedor>=1000)
	// {
		// $preco_revendedor *= 1.01;
		// $preco_revendedor *= 1.005;
	// }
	// else
	// {
		// $preco_revendedor *= 1.02;
		// $preco_revendedor *= 1.01;
	// }
	$iva=1+(floatval($iva_default)/100);
	// $preco_revendedor *= 1.02; //Margem cliente
	$preco_revendedor *= $iva; //PRECO C/IVA
	return $preco_revendedor;
}

// Margem da memogadget
function aplicarMargem_ret($preco_revendedor)
{
	// if($preco_revendedor>=1000)
	// {
		// $preco_revendedor=1.005;
	// }
	// else
	// {
		// $preco_revendedor=1.01;
	// }
	return $preco_revendedor;
}
function ValorPagarMargens($valor)
{
	// 1 - valor + margem memogadget------------------
	$valor_memo=$valor * aplicarMargem_ret($valor);
	// 2 - valor + margem cliente + margem memogadget------------------
	// MARGEM CLIENTE
	// $valor *= 1.02;
	// MARGEM MEMOGADGET
	$valor *= aplicarMargem_ret($valor);
	// valor a pagar
	if($valor==$valor_memo) $valor_pagar=($valor_memo * (aplicarMargem_ret($valor)-1));
	else $valor_pagar=($valor - $valor_memo);
	return $valor_pagar;
}
/**
 * Converte o PDF num ficheiro mais pequeno
 * @param  string $input caminho completo do ficheiro a ser convertido
 */
function convertePDF($input){
	/***** COVERTE O PDF NUM MAIS PEQUENO *****/
	$output=$input.'.temp';
	exec('gs -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dPDFSETTINGS=/screen -dNOPAUSE -dQUIET -dBATCH -sOutputFile='.$output.' '.$input, $temp);
	unlink($input);
	rename($output, $input);
}

/**
 * Converts a PDF to a Jpeg
 * @param  string $input  path of the file to be converted
 * @param  string $output converted file path
 * @return bool           if it was converted with success;
 */
function createJPGfromPDF($input, $output){
    $quality=80;
    $res='150x150';
    exec("'gs' '-dNOPAUSE' '-sDEVICE=jpeg' '-dUseCIEColor' '-dTextAlphaBits=4' '-dGraphicsAlphaBits=4' '-o$output' '-r$res' '-dJPEGQ=$quality' '$input'",$output);
    if(migration_count($output)){
    	return true;
    }
    return false;
}
?>