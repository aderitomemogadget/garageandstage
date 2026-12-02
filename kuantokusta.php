<?php
header('Content-Type: text/html; charset=utf-8');
$includes_path = dirname( __FILE__ ).'/core/';
include $includes_path.'core_files.php';
$site_lang='pt';


		// ini_set('display_errors', 1);
		// ini_set('display_startup_errors', 1);
		// error_reporting(-1);

global $DB_host,$DB_user,$DB_pass,$DB_name,$site_http_url,$site_shell_url;
$hConn=db_opendb_conection($DB_host,$DB_user,$DB_pass);
$obj=new Dataobj;
$rec=new Dataobj;
$rec2=new Dataobj;
$rec3=new Dataobj;
function unhtmlentities($string)
{
	$trans_tbl=get_html_translation_table (HTML_ENTITIES);
	$trans_tbl=array_flip ($trans_tbl);
	return strtr ($string, $trans_tbl);
}
function show_breadcrums_recursivo_on($id_pai)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$m_http_url_images,$site_http_url,$tema,$site_lang;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new Dataobj;
	$sql='select pf.ID, pf.ID_ORG, pfl.Cabecalho from products_families pf inner join products_families_lang pfl on (pf.ID=pfl.ID_PAI) where pf.visivel=1  and pfl.Lang="'.$GLOBALS['site_lang'].'" and pf.ID='.$id_pai;
	$rs->db_open($db_link,$DB_name,$sql);
	if(!$str) $str='-';
	else $str='';
	if(!$rs->EOF())
	{
		if($rs->db_data['ID_ORG']==0)$str=htmlentities_memo(stripslashes(($rs->db_data['Cabecalho']))).$str;
		else
		{
			$str=htmlentities_memo(stripslashes($rs->db_data['Cabecalho'])).$str;
			$str=show_breadcrums_recursivo_on($rs->db_data['ID_ORG']).$str;
		}
	}
	$rs->db_close();
	return $str;
}

/* RESTRIÇÃO DE FAMILIAS */
/**
* Vai buscar todas as subfamilias da familia escolhida para um array
**/
function get_familia_recursiva($familia_id, $return = null)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$hConn=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$obj=new Dataobj;

	$obj->db_open($hConn, $DB_name, "SELECT ID FROM products_families WHERE ID_ORG = $familia_id");
	while(!$obj->EOF()) {
		$return[] = $obj->db_data['ID'];
		$temp = get_familia_recursiva($obj->db_data['ID'], $return);
		$obj->db_next();
	}
	$obj->db_close();

	return $return;
}

/* POR ALGUMA RAZÃO O ARRAY_MERGE DO PHP NÃO ESTÁ FUNCIONAR POR ISSO TIVE DE FAZER UM ARRAY_MERGE MANUAL */
function array_merge_custom()
{
	$return = null;
	$arg_list = func_get_args();
	for ($i = 0; $i < migration_count($arg_list); $i++) {
		for($j = 0; $j < migration_count($arg_list[$i]); $j++) {
			$return[] = $arg_list[$i][$j];
		}
	}

	return $return;
}

$familias_restritas = array();
if(migration_count($GLOBALS['kuantokusta_familias_interditas'])) {
	for($i = 0; $i < migration_count($GLOBALS['kuantokusta_familias_interditas']); $i++) {
		$familias_restritas[] = $GLOBALS['kuantokusta_familias_interditas'][$i];
		$temp = get_familia_recursiva($GLOBALS['kuantokusta_familias_interditas'][$i]);
		$familias_restritas = array_merge_custom($familias_restritas, $temp);
	}
}

$sql_restricao = null;
if(migration_count($familias_restritas))
	$sql_restricao = "AND p.ID_ORG NOT IN (".migration_implode(',', $familias_restritas).")";

/* END RESTRIÇÃO FAMILIAS */

$sql = '
		SELECT
			p.ID
		FROM
			products p
			INNER JOIN products_lang pl ON pl.ID_PAI= p.ID
		WHERE
			p.Aproved=1
			AND pl.Cabecalho <> ""
			AND pl.Lang="pt"
			'.$sql_restricao.'
		';

$rec->db_open($hConn, $DB_name, $sql);
$prods_tz = '';
while(!$rec->EOF())
{
	$prod_id = $rec->db_data['ID'];
	$prods = get_produtc_info($prod_id);
	if($prods !== NULL)
	{

		$fam_id = html_entity_decode($prods['fam_id']);
		$prod_nome = htmlspecialchars_decode($prods['prod_nome']);
		$prod_foto = $prods['prd_imgm'];
		$ref = $prods['prod_ref'];
		$EAN = $prods['Ref_Ean'];
		$marcax = $prods['prod_marca']['marca_nome'];
		$familia = rtrim(show_breadcrums_recursivo_on($prods['fam_id']), '-');
		$familia = str_replace('&amp;', '', $familia);
		$preco = $prods['prod_precos']['PVP'];
		$t_stock = $prods['prod_precos']['STOCK'];
		$prod_url = $site_http_url.seo('pages.php?page_id='.$GLOBALS['products_page_id'], $prod_id, 2);
		// $peso_total = $prods['prod_peso'];

		if($t_stock >= 3) $disponib = 'Disponibilidade Total';
		elseif($t_stock == 2) $disponib = 'Disponibilidade Reduzida';
		elseif($t_stock == 0) $disponib = 'Disponivel por Encomenda';
		else $disponib = 'Disponivel Brevemente';


		$v_portes = 0;

		$res = '';
		$res = filtros_ficha_produto_combinacoes_kk($prod_id, $fam_id);

		if($res)
		{
			for($a=0; $a<migration_count($res); $a++)
			{
				$code = $res[$a]['cat_id'].'-'.$res[$a]['valor_id'];
				$preco_novo = 0;
				$sql2 = 'SELECT
							fp.obj_id, fp.obj_pvp, fp.obj_combo
						FROM
							products_objs_combo fp
						WHERE
							fp.obj_type_id="'.$prod_id.'"
							AND fp.obj_pvp > 0
							AND fp.obj_ref <> ""
							AND fp.obj_combo2 LIKE "%;'.$code.';%"
						';
				$rec2->db_open($hConn, $DB_name, $sql2);
				if(!$rec2->EOF()) $preco_novo = $rec2->db_data['obj_pvp'];
				$rec2->db_close();

				if($GLOBALS['carrinho_conf']['tem_multiportes'] == 1)$v_portes = get_multi_portes_prod($prod_id, ($preco_novo > 0 ? $preco_novo : $preco));

				if($v_portes['valor'])$portes=$v_portes['valor'];
				else $portes=getPortesArtigo(8,165,$prod_id);
				$portes = str_replace('.', ',', $portes);


				if($t_stock>0)$prods_tz .= $familia.';'.$marcax.';'.$ref.';'.$EAN.';'.$prod_nome.' '.$res[$a]['cat_nome'].' '.$res[$a]['valor_nome'].';'.($preco_novo > 0 ? $preco_novo : $preco).';'.$prod_url.'?sel='.urlencode($res[$a]['cat_nome'].': '.$res[$a]['valor_nome']).';'.$prod_foto.';'.$t_stock.';'.$v_portes['valor']."\n";
			}
		}
		else
		{
			if($GLOBALS['carrinho_conf']['tem_multiportes'] == 1)$v_portes = get_multi_portes_prod($prod_id, $preco);

			if($v_portes['valor'])$portes=$v_portes['valor'];
			else $portes=getPortesArtigo(8,165,$prod_id);
			$portes = str_replace('.', ',', $portes);

			if($t_stock>0)$prods_tz .= $familia.';'.$marcax.';'.$ref.';'.$EAN.';'.$prod_nome.' '.$res[$a]['cat_nome'].' '.$res[$a]['valor_nome'].';'.$preco.';'.$prod_url.';'.$prod_foto.';'.$t_stock.';'.$portes."\n";

		}

	}
	$rec->db_next();
}
$rec->db_close();
// echo '<style>body{font-size:11px;font-family:arial}</style>';
// echo nl2br($prods_tz);

// exit;
if($prods_tz)
{
	$dt=date('Y-m-d');
	$dt_ontem=date('Y-m-d', strtotime($dt . "+1 days"));
	$myFile=$site_shell_url."files/kk".$dt.".txt";
	$myFilegz=$site_shell_url."files/kuantokusta.tar.gz";
	if(file_exists($myFile)) unlink($myFile);
	if(file_exists($file_exists)) unlink($file_exists);
	$myFile_ontem=$site_shell_url."files/kk".$dt_ontem.".txt";
	$fh=fopen($myFile,'w') or die("can't open file");
	$stringData=$prods_tz;
	fwrite($fh, $stringData);
	fclose($fh);
	if(file_exists($myFile)) exec('cd '.$site_shell_url.'files/; tar -cf kuantokusta.tar.gz kk'.$dt.'.txt');
	if(file_exists($myFile_ontem)) unlink($myFile_ontem);
}
