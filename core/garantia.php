<?php
if(isset($_SERVER['SCRIPT_FILENAME']) && $_SERVER['SCRIPT_FILENAME'] == __FILE__ ) exit();

function extensao_garantia_prod($prod_id=0, $prod_valor=0)
{
    global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang,$site_http_url;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);

	$obj=new Dataobj;	 $fam_id1=0;

	$return=array();

	$sql='
			SELECT
				fam_id1, fam_id2, fam_id3, fam_id4
			FROM
				filters_products
			WHERE
				prod_id='.$prod_id.'
			';
	// echo $sql.'<br>';
	$obj->db_open($db_link, $DB_name, $sql);
	if(!$obj->EOF())
	{
		if($obj->db_data['fam_id1'] > 0) $fam_id[]=$obj->db_data['fam_id1'];
		if($obj->db_data['fam_id2'] > 0) $fam_id[]=$obj->db_data['fam_id2'];
		if($obj->db_data['fam_id3'] > 0) $fam_id[]=$obj->db_data['fam_id3'];
		if($obj->db_data['fam_id4'] > 0) $fam_id[]=$obj->db_data['fam_id4'];
	}
	$obj->db_close();

	$sql='
			SELECT
				familia_id, garantia_id, garantia_n_anos, bloco_ext, garantia_valor, promo_ativo, valor_promo, info
			FROM
				extensao_garantia eg
			WHERE
				(garantia_ini <= '.$prod_valor.' AND garantia_fim > '.$prod_valor.')
				AND garantia_visivel=1';
		if(migration_count($fam_id) > 0)
		{
			$sql .=	' AND (';
			for($a=0; $a<migration_count($fam_id); $a++)
			{
				if($a > 0) $sql .=	' OR familia_id="'.$fam_id[$a].'"';
				else $sql .= ' familia_id="'.$fam_id[$a].'"';
			}
			$sql .=	')';
		}
	$sql .=	'ORDER BY
				garantia_n_anos ASC
			';
			// echo $sql;
	$obj->db_open($db_link, $DB_name, $sql);
	if(!$obj->EOF())
	{

		while(!$obj->EOF())
		{
			$id=$obj->db_data['garantia_id'];
			// echo '-'.$id.'<br>';

			$titulo=$obj->db_data['titulo'];
			$n_anos=$obj->db_data['garantia_n_anos'];
			$valor =$obj->db_data['garantia_valor'];
			$promo_ativo =$obj->db_data['promo_ativo'];
			$valor_promo =$obj->db_data['valor_promo'];
			$info =stripslashes($obj->db_data['info']);
			$bloco_ext =$obj->db_data['bloco_ext'];
			if($bloco_ext!='' && file_exists(SITE_SHELL_URL.'files/garantia/'.$bloco_ext)) $termos=SITE_HTTP_URL.'files/garantia/'.$bloco_ext;
			else $termos=seo('pages.php?page_id=37');

			// $return[]=array('familia_id' => $titulo, 'id' => $id, 'anos' => $n_anos, 'valor' => $valor);

			$return[]=array('familia_id' => $titulo, 'id' => $id,  'anos' => $n_anos,'promo_ativo' => $promo_ativo, 'valor' => ($promo_ativo==1 ? $valor_promo : $valor), 'valor_antigo' => $valor, 'info' => $info, 'termos' => $termos);

			$obj->db_next();
		}
	}
	$obj->db_close();

	return $return;
}

function BuscarArvoreFams_G($id_org)
{
	$hConn=db_opendb_conection($GLOBALS['DB_host'],$GLOBALS['DB_user'],$GLOBALS['DB_pass']);
	$obj=new DataObj;

	$pai=$id_org;
	while($pai > 0)
	{
		$id_org=$pai;
		$sql="SELECT ID, ID_ORG FROM products_families WHERE ID=$pai";
		$obj->db_open($hConn,$GLOBALS['DB_name'],$sql);
		$pai=$obj->db_data["ID_ORG"];
		$arvore2[]=$obj->db_data["ID"];
	}
	$output='';
	$t=(migration_count($arvore2)-1);
	for($a=0; $a<migration_count($arvore2); $a++)
	{
		$output[$t]=$arvore2[$a];
		$t--;
	}
	ksort($output);
	$obj->db_close();


	return $output;
}