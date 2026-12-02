<?php
if(isset($_SERVER['SCRIPT_FILENAME']) && $_SERVER['SCRIPT_FILENAME'] == __FILE__ ) exit();

function multi_portes_prod($prod_id=0, $prod_valor=0)
{
    global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang,$site_http_url;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);

	$obj=new Dataobj;	$obj2=new Dataobj;	 $fam_id1=0;

	$return=array();

	$sql='
			SELECT
				fp.fam_id1, fp.fam_id2, fp.fam_id3, fp.fam_id4
			FROM
				filters_products fp

			WHERE
				fp.prod_id='.$prod_id.'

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
	if(migration_count($fam_id) > 0)
	{
		$sql='
				SELECT
					familia_id, id, promo_ativo, valor, titulo, info, bloco_ext
				FROM
					multi_portes eg
				WHERE
					(ini <= '.$prod_valor.' AND fim > '.$prod_valor.')
					AND visivel=1
					AND (';
					for($a=0; $a<migration_count($fam_id); $a++)
					{
						if($a > 0) $sql .=	' OR familia_id LIKE "%;'.$fam_id[$a].';%"';
						else $sql .= ' familia_id  LIKE "%;'.$fam_id[$a].';%"';
					}
					$sql .=	')';

		$sql .=	'ORDER BY
					valor=0, valor asc
				';
				// echo $sql;
		$obj->db_open($db_link, $DB_name, $sql);
		if(!$obj->EOF())
		{

			while(!$obj->EOF())
			{
				$id=$obj->db_data['id'];

				$sql='
					SELECT
						fp.PROD_ID
					FROM
						multi_portes_products fp
					WHERE
						fp.promo_id='.$id.'
						AND fp.PROD_ID='.$prod_id.'
					';
				// echo $sql.'<br>';
				$obj2->db_open($db_link, $DB_name, $sql);
				if($obj2->EOF())
				{
					$titulo=$obj->db_data['titulo'];
					$promo_ativo=$obj->db_data['promo_ativo'];
					$valor =$obj->db_data['valor'];
					$valor_promo =$obj->db_data['valor_promo'];
					$info =stripslashes($obj->db_data['info']);
					$bloco_ext =$obj->db_data['bloco_ext'];
					if($bloco_ext!='' && file_exists(SITE_SHELL_URL.'files/portes/'.$bloco_ext)) $termos=SITE_HTTP_URL.'files/portes/'.$bloco_ext;
					else $termos=seo('pages.php?page_id=37');

					$return[]=array('titulo' => $titulo, 'id' => $id, 'promo_ativo' => $promo_ativo, 'valor' => ($promo_ativo==1 ? $valor_promo : $valor), 'valor_antigo' => $valor, 'info' => $info, 'termos' => $termos);
				}
				$obj2->db_close();

				$obj->db_next();
			}
		}
		$obj->db_close();
	}

	return $return;
}

function get_multi_portes_prod($prod_id=0, $prod_valor=0)
{
    global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang,$site_http_url;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);

	$obj=new Dataobj;	$obj2=new Dataobj;	 $fam_id1=0;

	$return=array();

	$sql='
			SELECT
				fp.fam_id1, fp.fam_id2, fp.fam_id3, fp.fam_id4
			FROM
				filters_products fp

			WHERE
				fp.prod_id='.$prod_id.'

			';
	//echo $sql.'<br>';
	$obj->db_open($db_link, $DB_name, $sql);
	if(!$obj->EOF())
	{
		if($obj->db_data['fam_id1'] > 0) $fam_id[]=$obj->db_data['fam_id1'];
		if($obj->db_data['fam_id2'] > 0) $fam_id[]=$obj->db_data['fam_id2'];
		if($obj->db_data['fam_id3'] > 0) $fam_id[]=$obj->db_data['fam_id3'];
		if($obj->db_data['fam_id4'] > 0) $fam_id[]=$obj->db_data['fam_id4'];
	}
	$obj->db_close();
	if(migration_count($fam_id) > 0)
	{
		$sql='
				SELECT
					familia_id, id, promo_ativo, valor, titulo, info, bloco_ext
				FROM
					multi_portes eg
				WHERE
					(ini <= '.$prod_valor.' AND fim > '.$prod_valor.')
					AND visivel=1
					AND (';
					for($a=0; $a<migration_count($fam_id); $a++)
					{
						if($a > 0) $sql .=	' OR familia_id LIKE "%;'.$fam_id[$a].';%"';
						else $sql .= ' familia_id  LIKE "%;'.$fam_id[$a].';%"';
					}
					$sql .=	')';

		$sql .=	'ORDER BY
					valor=0, valor asc
				';
				// echo $sql;
		$obj->db_open($db_link, $DB_name, $sql);
		if(!$obj->EOF())
		{

			while(!$obj->EOF())
			{
				$id=$obj->db_data['id'];

				$sql='
					SELECT
						fp.PROD_ID
					FROM
						multi_portes_products fp
					WHERE
						fp.promo_id='.$id.'
						AND fp.PROD_ID='.$prod_id.'
					';
				// echo $sql.'<br>';
				$obj2->db_open($db_link, $DB_name, $sql);
				if($obj2->EOF())
				{
					$titulo=$obj->db_data['titulo'];
					$promo_ativo=$obj->db_data['promo_ativo'];
					$valor =$obj->db_data['valor'];
					$valor_promo =$obj->db_data['valor_promo'];
					$info =stripslashes($obj->db_data['info']);
					$bloco_ext =$obj->db_data['bloco_ext'];
					if($bloco_ext!='' && file_exists(SITE_SHELL_URL.'files/portes/'.$bloco_ext)) $termos=SITE_HTTP_URL.'files/portes/'.$bloco_ext;
					else $termos=seo('pages.php?page_id=37');

					//if(!$valor_promo && $valor)$valor_promo=$valor;//Por vezes o produto esta em promoção mas o cliente nao colocou valor de portes

					$return[]=array('titulo' => $titulo, 'id' => $id, 'promo_ativo' => $promo_ativo, 'valor' => ($promo_ativo==1 ? $valor_promo : $valor), 'valor_antigo' => $valor, 'info' => $info, 'termos' => $termos);
				}
				$obj2->db_close();

				$obj->db_next();
			}
		}
		$obj->db_close();
	}
	if(migration_count($return) > 0)	return $return[0];
	else return;
}

function multi_portes_prod_primeiro($prod_id=0, $prod_valor=0)
{
    global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang,$site_http_url;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);

	$obj=new Dataobj;	$obj2=new Dataobj;	 $fam_id1=0;

	$return=array();

	$sql='
			SELECT
				fp.fam_id1, fp.fam_id2, fp.fam_id3, fp.fam_id4
			FROM
				filters_products fp

			WHERE
				fp.prod_id='.$prod_id.'
			';
	$obj->db_open($db_link, $DB_name, $sql);
	if(!$obj->EOF())
	{
		if($obj->db_data['fam_id1'] > 0) $fam_id[]=$obj->db_data['fam_id1'];
		if($obj->db_data['fam_id2'] > 0) $fam_id[]=$obj->db_data['fam_id2'];
		if($obj->db_data['fam_id3'] > 0) $fam_id[]=$obj->db_data['fam_id3'];
		if($obj->db_data['fam_id4'] > 0) $fam_id[]=$obj->db_data['fam_id4'];
	}
	$obj->db_close();
	if(migration_count($fam_id) > 0)
	{

		$info=get_produtc_info($prod_id);
		if ($opcoes_id > 0) $info['prod_precos']=get_produtc_price_combo($prod_id, $opcoes_id);

		$sql='
				SELECT
					familia_id, id, promo_ativo, valor, titulo, info
				FROM
					multi_portes eg
				WHERE
					(ini <= '.$prod_valor.' AND fim > '.$prod_valor.')
					AND visivel=1
					AND (';
					for($a=0; $a<migration_count($fam_id); $a++)
					{
						if($a > 0) $sql .=	' OR familia_id LIKE "%;'.$fam_id[$a].';%"';
						else $sql .= ' familia_id  LIKE "%;'.$fam_id[$a].';%"';
					}
					$sql .=	')';

		$sql .=	'ORDER BY
					valor ASC
				LIMIT 1;
				';
				// echo $sql;
		$obj->db_open($db_link, $DB_name, $sql);
		if(!$obj->EOF())
		{

			$id=$obj->db_data['id'];

			$sql='
				SELECT
					fp.PROD_ID
				FROM
					multi_portes_products fp
				WHERE
					fp.promo_id='.$id.'
					AND fp.PROD_ID='.$prod_id.'
				';
			// echo $sql.'<br>';
			$obj2->db_open($db_link, $DB_name, $sql);
			if($obj2->EOF())
			{
				$titulo=$obj->db_data['titulo'];
				$promo_ativo=$obj->db_data['promo_ativo'];
				$valor =$obj->db_data['valor'];
				$valor_promo =$obj->db_data['valor_promo'];
				$info =stripslashes($obj->db_data['info']);

				$return[]=array('titulo' => $titulo, 'id' => $id, 'promo_ativo' => $promo_ativo, 'valor' => ($promo_ativo==1 ? $valor_promo : $valor), 'valor_antigo' => $valor, 'info' => $info);
			}
			$obj2->db_close();


		}
		$obj->db_close();
	}

	return $return;
}