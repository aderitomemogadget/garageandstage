<?php
	if(isset($_SERVER['SCRIPT_FILENAME']) && $_SERVER['SCRIPT_FILENAME']== __FILE__ ) exit();
	function filtros_left($tipo=0)
	{
		// $p_way=geraCatalogoRecursivo(intval($_GET['cat']));
		// $fam=get_family_info(intval($p_way[0]));
		// $reparacoes=0;
		// if(!empty($fam) && is_array($fam) && $fam['reparacoes'] == 1) $reparacoes=1;
		if(isset($_GET['cat']) && intval($_GET['cat']) > 0)
		{
			$cache='<div class="pesq_txt"><div class="pesq_txt_padding"><input placeholder="pesquisa rápida" type="text" id="search_box" name="pesquisa" class="pesq_input" value="" /></div></div>';

			$cache .= $GLOBALS['FILTROS'];
			if($GLOBALS['FILTROS'] == '')
			{
				$cache .= FILTRO_CARACTERISTICAS_NEW(intval($_GET['cat']), 0, 0, 2, $GLOBALS['site_lang']);
			}

			if($tipo == 0) echo $cache;
			else return $cache;
		}
	}
	function FILTRO_FAMILIAS_NEW($fam_id=0, $tipo=0)
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$familia=new DataObj;
		$return='';
		if((isset($_GET['filtro_marcas']) && $_GET['filtro_marcas'] > 0) || ($fam_id > 0 && $tipo==1) || ($fam_id == 0 && $tipo=='novidade') || ($fam_id == 0 && $tipo==4))
		{

			if($tipo==4)
			{
				$sql='
						SELECT
							fp.fam_id1
						FROM
							filters_products fp
							INNER JOIN products_objs po on po.obj_type_id=fp.prod_id
							INNER JOIN brands b ON b.ID=fp.marca_id
							WHERE
								fp.fam_id1 <> 0
								AND fp.filtro_active=1
								AND (po.obj_promo_ativo=1 AND po.obj_promo_data >= CURDATE())
								AND b.Visivel=1
							GROUP BY
								fp.fam_id1
						';
			}
			elseif($tipo=='novidade' && !is_int($tipo))
			{
				$sql='
						SELECT
							fp.fam_id1
						FROM
							filters_products fp
							INNER JOIN products_objs po on po.obj_type_id=fp.prod_id
							INNER JOIN brands b ON b.ID=fp.marca_id
						WHERE
							fp.fam_id1 <> 0
							AND fp.filtro_active=1
							AND (po.obj_novo=1 AND po.obj_novo_data >= CURDATE())
							AND b.Visivel=1
						GROUP BY
							fp.fam_id1
						';
			}
			elseif($fam_id > 0 && $tipo==1) $sql='SELECT fam_id1 FROM filters_products WHERE marca_id='.$fam_id.' AND filtro_active=1 GROUP BY fam_id1';
			else $sql='SELECT fam_id1 FROM filters_products WHERE marca_id='.$_GET['filtro_marcas'].' AND filtro_active=1 AND filtros_rel2 <> "" GROUP BY fam_id1';

			$familia->db_open($db_link, $DB_name, $sql);
			if(!$familia->EOF())
			{
				if($tipo==4 || ($tipo=='novidade' && !is_int($tipo))) $return .= '<ul id="f_l" style="margin-right:10px">';
				else $return .= '<ul id="f_l" style="padding:0;margin-right:3px;float:right">';
				$return .= '<select id="fam_level1" name="fam_level1" class="fam_level1 chzn-select2">';

				$return.='<option value="">Categoria</option>';
				while(!$familia->EOF())
				{
					$ID_FAMILIA=$familia->db_data['fam_id1'];
					$t=buscacabecalho_cf($ID_FAMILIA);
					$return.='<option value="'.$ID_FAMILIA.'">'.$t.'</option>';
					$familia->db_next();
				}
				$return.='</select>';
				$return.='</ul><div class="c"></div>';

			}
			$familia->db_close();
		}

		return $return;
	}
	function FILTRO_MARCAS_NEW($fam_id=0, $tipo=0)
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$marcas=new DataObj;
		$return='';
		$and='';
		$nivel=0;

		if($tipo==5)
		{
			$sql='SELECT fp.marca_id
				FROM filters_products fp
				INNER JOIN products_objs po on po.obj_type_id=fp.prod_id
				INNER JOIN brands b ON b.ID=fp.marca_id
				WHERE fp.marca_id <> 0 AND fp.filtro_active=1 AND po.obj_destaque=1 AND b.Visivel=1
				GROUP BY fp.marca_id';
		}
		else if($tipo=='outlet' && !is_int($tipo))
		{
			$sql='SELECT fp.marca_id
			FROM filters_products fp
			INNER JOIN products_objs po on po.obj_type_id=fp.prod_id
			INNER JOIN brands b ON b.ID=fp.marca_id
			WHERE fp.marca_id <> 0 AND fp.filtro_active=1 AND po.obj_outlet=1 AND b.Visivel=1
			GROUP BY fp.marca_id';
		}
		else if($tipo=='novidade' && !is_int($tipo))
		{
			$sql='
					SELECT
						fp.marca_id
					FROM
						filters_products fp
						INNER JOIN products_objs po on po.obj_type_id=fp.prod_id
						INNER JOIN brands b ON b.ID=fp.marca_id
					WHERE
						fp.marca_id <> 0
						AND fp.filtro_active=1
						AND (po.obj_novo=1 AND po.obj_novo_data >= CURDATE())
						AND b.Visivel=1
					GROUP BY
						fp.marca_id
					';
			// echo $sql;
		}
		else if($tipo==4)
		{
			$sql='
					SELECT
						fp.marca_id
					FROM
						filters_products fp
						INNER JOIN products_objs po on po.obj_type_id=fp.prod_id
						INNER JOIN brands b ON b.ID=fp.marca_id
						WHERE
							fp.marca_id <> 0
							AND fp.filtro_active=1
							AND (po.obj_promo_ativo=1 AND po.obj_promo_data >= CURDATE())
							AND b.Visivel=1
						GROUP BY
							fp.marca_id
					';
		}
		else if($tipo==3)
		{
			//pesquisa
			global $Str_pesquisar,$site_lang;
			$Str_pesquisar=strtolower($Str_pesquisar);
			$and.=' lower(pol.Cabecalho) like "%'.$Str_pesquisar.'%" ';
			$and.=' OR lower(pl.Cabecalho) like "%'.$Str_pesquisar.'%" ';
			$sql='SELECT pf.marca_id
			FROM products p
			INNER JOIN products_lang pl ON pl.ID_PAI=p.ID
			INNER JOIN filters_products pf ON pf.prod_id=p.ID
			INNER JOIN products_objs po ON po.obj_type_id=p.ID
			INNER JOIN products_objs_lang pol ON pol.ID_PAI=po.obj_id
			INNER JOIN brands b ON b.ID=p.ID_Marca
			WHERE ( '.$and.' ) AND pf.marca_id <> 0 AND pf.filtro_active=1 AND p.Aproved=1 AND pl.Lang="'.$site_lang.'" AND pol.Lang="'.$site_lang.'" AND b.Visivel=1 group by pf.marca_id';
		}
		else
		{
			$sql='SELECT fp.marca_id
			FROM filters_products fp
			INNER JOIN brands b ON b.ID=fp.marca_id
			WHERE (fp.fam_id1='.$fam_id.' OR fp.fam_id2='.$fam_id.') AND fp.marca_id <> 0 AND fp.filtro_active=1 AND b.Visivel=1
			GROUP BY fp.marca_id';
		}
		$marcas->db_open($db_link,$DB_name,$sql);
		if(!$marcas->EOF())
		{
			while(!$marcas->EOF())
			{
				$id_m=$marcas->db_data["marca_id"];
				$arr[]=array($id_m, buscacabecalho_marca($id_m), $nivel);
				$marcas->db_next();
			}
		}
		$marcas->db_close();
		$arr=sort_arr_of_obj($arr,"1","asc");
		$return='';
		$total=migration_count($arr);
		if($total > 0)
		{
			$f=$total;
			$return .= '<div class="drop">';
			$return .= '<ul>';
			$return .= '<li class="active">';
			$return .= '<h3 style="margin:0"><a class="parent" style="font-weight: bold !important" onclick="return false;" href="#">FILTRAR POR</a></h3>';
			$return .= '<ul id="m_l">';
			$f2=$f;
			for($a=0; $a<$f2; $a++)
			{
				$id_m=$arr[$a][0];
				$titulo=$arr[$a][1];
				$nivel=$arr[$a][2];

				 $class='class="active"';
				if(isset($_GET['cat']) && $_GET['cat'] == $catalogo_id) $class='class="active2"';
				// else $class='';

				$return.='<li '.$class.'><h3 style="margin:0"><label class="label_check_p" for="marca_'.$id_m.'"><div id="f_left"><span>'.$titulo.'</span></div> <div id="f_right"><input id="marca_'.$id_m.'" value="'.$id_m.'" type="checkbox"></div><div class="c"></div></label></h3></li>';
			}
			// $return.='</select></ul><div class="c"></div></div>';
			$return.='<li class="expand">EXPANDIR [+]<div class="c"></div></li>';
			$return.='</ul></li></ul><div class="c"></div></div>';
		}
		return $return;
	}
	function roundTo($n,$t)
	{
		return round($n/$t,0)*$t;
	}
	function FILTRO_PRECOS_NEW($precos=array())
	{
		global $txt_preco,$site_lang;
		$return='';
		$titulo='';
		if(!empty($precos))
		{
			sort($precos);
			$min=$precos[0];
			$max=$precos[migration_count($precos)-1];
			if($max>0 && $min!=$max)
			{
				$total=ceil((ceil($max)-intval($min))/10);
				// echo $total;
				if($total>1)
				{
					if ($total>5) $total=5;
					$distancia=((ceil($max)-intval($min))/$total); // vamos calcular a distancia que deverao ter os intervalos
					$return.='<div class="filtro"><div class="filtro_titulo "><span>'. $txt_preco[$site_lang].'</span></div><ul id="price_list">';
					$i=1;
					while($i<=$total)
					{
						if($i==1){ $intervalo1=intval($min);  $intervalo2=round($min+$distancia*$i);}
						elseif($i==$total){  $intervalo1=round($min+$distancia*($i-1)); $intervalo2=ceil($max);}
						else{ $intervalo1=round($min+$distancia*($i-1)); $intervalo2=round($min+$distancia*$i);}
						$intervalo=$intervalo1.'-'.$intervalo2;
						if($i==1) $return.='<li><div id="rel_preco_'.$intervalo.'" class="t" title="'.$titulo.'"><LABEL class="label_check_p" for="preco_'. $intervalo.'"><div id="f_left"><span>'.MOEDA.' '.$intervalo1.' - '.MOEDA.' '.$intervalo2.'</span></div> <div id="f_right"><input id="preco_' . $intervalo . '" value="'.$intervalo.'" type="checkbox"></div><div class="c"></div></LABEL></div></li>';
						elseif($i==$total) $return.='<li><div id="rel_preco_'.$intervalo.'" class="t" title="'.$titulo.'"><LABEL class="label_check_p" for="preco_'. $intervalo.'"><div id="f_left"><span>'.MOEDA.' '.$intervalo1.' - '.MOEDA.' '.$intervalo2.'</span></div> <div id="f_right"><input id="preco_'. $intervalo.'" value="'.$intervalo.'" type="checkbox"></div><div class="c"></div></LABEL></div></li>';
						else  $return.='<li><div id="rel_preco_'.$intervalo.'" class="t" title="'.$titulo.'"><LABEL class="label_check_p" for="preco_'. $intervalo.'"><div id="f_left"><span>'.MOEDA.' '.$intervalo1.' - '.MOEDA.' '.$intervalo2.'</span></div> <div id="f_right"><input id="preco_'. $intervalo.'" value="'.$intervalo.'" type="checkbox"></div><div class="c"></div></LABEL></div></li>';
						$i++;
					}
					$return.='</ul><div class="c"></div></div>';
				}
			}
		}
		return $return;
	}
	function getniv($fam_id)
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$obj=new DataObj;
		$obj->db_open($db_link,$DB_name,'SELECT ID_ORG FROM products_families WHERE ID="'.$fam_id.'"');
		if(!$obj->EOF())
		{
			$id_org=$obj->db_data['ID_ORG'];
			if($id_org > 0) return '2';
			else  return '1';
		}
		$obj->db_close();
	}
	function get_filtros_rep2($cat_id,$valor_id,$fam_id)
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$familia=new DataObj;
		$familia->db_open($db_link,$DB_name,'SELECT filtros_rel2 FROM filters_products WHERE (fam_id1='.$fam_id.' OR fam_id2='.$fam_id.') AND cat_id='.$cat_id.' AND valor_id='.$valor_id);
		$flt='';
		while(!$familia->EOF())
		{
			$flt.=$familia->db_data['filtros_rel2'];
			$familia->db_next();
		}
		$familia->db_close();
		return $flt;
	}
	function aasort (&$array,$key)
	{
		$sorter=array();
		$ret=array();
		if(is_array($array))
		{
			reset($array);
			foreach ($array as $i=> $va)$sorter[$i]=$va[$key];
		}
		asort($sorter);
		foreach ($sorter as $i=> $va)$ret[$i]=$array[$i];
		$array=$ret;
	}

	function FILTRO_CARACTERISTICAS_NEW_PESQUISA($fam_id=0,$tipo=0,$fam_id2=0,$nivelforced=0)
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;

		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$familia=new DataObj;
		if($fam_id2)$nivel=getniv($fam_id2);
		elseif($_GET['cat']) $nivel=getniv($fam_id);
		elseif($_GET['tipo_catalogo']) $nivel=2;
		elseif($_GET['filtro_marcas']) $nivel=2;
		elseif($_GET['filtro_pesquisa']) $nivel=2;
		elseif($nivelforced>0) $nivel=$nivelforced;

		global $Str_pesquisar,$site_lang;
		$and.=' pol.Cabecalho like "%'.$Str_pesquisar.'%" ';
		$and.=' OR pl.Cabecalho like "%'.$Str_pesquisar.'%" ';
		$sql='SELECT fp.cat_id,fp.valor_id,fp.filtros_rel2,fp.marca_id,fp.fam_ordem1,fp.fam_ordem2,fp.v_fam_ordem1,fp.v_fam_ordem2,fp.fam_id1,fp.fam_id2,fc.category_order,fv.value_order
		FROM products p
		INNER JOIN products_lang pl ON pl.ID_PAI=p.ID
		INNER JOIN filters_products fp ON fp.prod_id=p.ID
		INNER JOIN filters_categories fc ON fc.category_id=fp.cat_id
		INNER JOIN filters_values fv ON fv.value_id=fp.valor_id
		INNER JOIN products_objs po ON po.obj_type_id=p.ID
		INNER JOIN products_objs_lang pol ON pol.ID_PAI=po.obj_id
		INNER JOIN brands b ON b.ID=p.ID_Marca
		WHERE ( '.$and.' ) AND fp.filtro_active=1 AND p.Aproved=1 AND pl.Lang="'.$site_lang.'" AND pol.Lang="'.$site_lang.'"  AND b.Visivel=1
		GROUP BY fp.fam_id2';
		$filtros='';
		$familia->db_open($db_link,$DB_name,$sql);
		if(!$familia->EOF())
		{
			$return='<div class="filtro" style="height:20px;padding:0"><div class="filtro_titulo " ><span>'.$GLOBALS['txt_f_filterby'][$GLOBALS['gera_lingua']].' '.$GLOBALS['txt_caracteristicas'][$GLOBALS['gera_lingua']].'</span></div><div class="c"></div></div>';
			while(!$familia->EOF())
			{
				$filtros.= FILTRO_CARACTERISTICAS_NEW($familia->db_data['fam_id2'],3);

				$familia->db_next();
			}
		}
		$familia->db_close();

		return $return.$filtros;
	}
	// $marca_id,1,0,2
	function FILTRO_CARACTERISTICAS_NEW($fam_id=0, $tipo=0, $fam_id2=0, $nivelforced=0, $lingua='')
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$and='';
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$familia=new DataObj;

		if($fam_id2)$nivel=getniv($fam_id2);
		elseif(isset($_GET['cat'])) $nivel=getniv($fam_id);
		elseif(isset($_GET['tipo_catalogo'])) $nivel=2;
		elseif(isset($_GET['filtro_marcas'])) $nivel=2;
		elseif(isset($_GET['filtro_pesquisa'])) $nivel=2;
		elseif(isset($_GET['ALLPRODUCTS'])) $nivel=2;
		elseif($nivelforced > 0) $nivel=$nivelforced;

		if($lingua == '')
		{
			if(isset($_SERVER['REQUEST_URI']) && substr_count($_SERVER['REQUEST_URI'], '/admin/')) $lingua=$GLOBALS['admin_lang'];
			else $lingua=$GLOBALS['site_lang'];
		}

		if($nivel > 0)
		{
			if($fam_id2 > 0)
			{
				$sql='SELECT fp.cat_id,fp.valor_id,fp.filtros_rel2,fp.marca_id,fp.fam_ordem1,fp.fam_ordem2,fp.v_fam_ordem1,fp.v_fam_ordem2,fp.fam_id1,fp.fam_id2,fc.category_order,fv.value_order,fv.value_ext
				FROM filters_products fp
				INNER JOIN products p ON p.ID=fp.prod_id
				INNER JOIN filters_categories fc ON fc.category_id=fp.cat_id
				INNER JOIN filters_values fv ON fv.value_id=fp.valor_id
				INNER JOIN brands b ON b.ID=p.ID_Marca
				WHERE (fp.fam_id1='.$fam_id2.' OR fp.fam_id2='.$fam_id2.') AND fp.marca_id='.$fam_id.' AND  fp.filtros_rel2<>"" AND  fp.filtro_active=1 AND b.Visivel=1 AND fv.value_active=1 AND fc.category_active=1';
				$sql .= ' AND fp.filtro_area<>1 AND fp.filtro_area<>3';
			}
			elseif($tipo == 5)
			{
				$sql='SELECT fp.cat_id,fp.valor_id,fp.filtros_rel2,fp.marca_id,fp.fam_ordem1,fp.fam_ordem2,fp.v_fam_ordem1,fp.v_fam_ordem2,fp.fam_id1,fp.fam_id2,fc.category_order,fv.value_order,fv.value_ext
				FROM filters_products fp
				INNER JOIN products_objs po on po.obj_type_id=fp.prod_id
				INNER JOIN products p ON p.ID=fp.prod_id
				INNER JOIN filters_categories fc ON fc.category_id=fp.cat_id
				INNER JOIN filters_values fv ON fv.value_id=fp.valor_id
				INNER JOIN brands b ON b.ID=p.ID_Marca
				WHERE po.obj_destaque=1 AND fp.filtro_active=1 AND b.Visivel=1 AND fv.value_active=1 AND fc.category_active=1';
				$sql .= ' AND fp.filtro_area<>1 AND fp.filtro_area<>3';
				$sql .= ' GROUP BY fp.valor_id';
			}
			elseif($tipo == 'outlet' && !is_int($tipo))
			{
				$sql='SELECT fp.cat_id,fp.valor_id,fp.filtros_rel2,fp.marca_id,fp.fam_ordem1,fp.fam_ordem2,fp.v_fam_ordem1,fp.v_fam_ordem2,fp.fam_id1,fp.fam_id2,fc.category_order,fv.value_order,fv.value_ext
				FROM filters_products fp
				INNER JOIN products_objs po on po.obj_type_id=fp.prod_id
				INNER JOIN products p ON p.ID=fp.prod_id
				INNER JOIN filters_categories fc ON fc.category_id=fp.cat_id
				INNER JOIN filters_values fv ON fv.value_id=fp.valor_id
				INNER JOIN brands b ON b.ID=p.ID_Marca
				WHERE po.obj_outlet=1 AND fp.filtro_active=1 AND b.Visivel=1 AND fv.value_active=1 AND fc.category_active=1';
				$sql .= ' AND fp.filtro_area<>1 AND fp.filtro_area<>3';
				$sql .= ' GROUP BY fp.valor_id';
			}
			elseif($tipo == 4)
			{
				$sql='SELECT fp.cat_id,fp.valor_id,fp.filtros_rel2,fp.marca_id,fp.fam_ordem1,fp.fam_ordem2,fp.v_fam_ordem1,fp.v_fam_ordem2,fp.fam_id1,fp.fam_id2,fc.category_order,fv.value_order,fv.value_ext
				FROM filters_products fp
				INNER JOIN products_objs po on po.obj_type_id=fp.prod_id
				INNER JOIN products p ON p.ID=fp.prod_id
				INNER JOIN filters_categories fc ON fc.category_id=fp.cat_id
				INNER JOIN filters_values fv ON fv.value_id=fp.valor_id
				INNER JOIN brands b ON b.ID=p.ID_Marca
				WHERE po.obj_promo_ativo=1 AND fp.filtro_active=1 AND b.Visivel=1 AND fv.value_active=1 AND fc.category_active=1';
				$sql .= ' AND fp.filtro_area<>1 AND fp.filtro_area<>3';
				$sql .= ' GROUP BY fp.valor_id';
			}
			elseif($tipo == 3)
			{
				global $Str_pesquisar,$site_lang;
				$and.=' pol.Cabecalho like "%'.$Str_pesquisar.'%" ';
				$and.=' OR pl.Cabecalho like "%'.$Str_pesquisar.'%" ';
				$sql='
						SELECT fp.cat_id,fp.valor_id,fp.filtros_rel2,fp.marca_id,fp.fam_ordem1,fp.fam_ordem2,fp.v_fam_ordem1,fp.v_fam_ordem2,fp.fam_id1,fp.fam_id2,fc.category_order,fv.value_order,fv.value_ext
						FROM products p
						INNER JOIN products_lang pl ON pl.ID_PAI=p.ID
						INNER JOIN filters_products fp ON fp.prod_id=p.ID
						INNER JOIN filters_categories fc ON fc.category_id=fp.cat_id
						INNER JOIN filters_values fv ON fv.value_id=fp.valor_id
						INNER JOIN products_objs po ON po.obj_type_id=p.ID
						INNER JOIN products_objs_lang pol ON pol.ID_PAI=po.obj_id
						INNER JOIN brands b ON b.ID=p.ID_Marca
						WHERE ( '.$and.' ) AND (fp.fam_id1='.$fam_id.' OR fp.fam_id2='.$fam_id.' OR fp.fam_id3='.$fam_id.' OR fp.fam_id4='.$fam_id.') AND fp.filtro_active=1 AND p.Aproved=1';

						$sql .= ' AND fp.filtro_area<>1 AND fp.filtro_area<>3';
						$sql .= ' AND pl.Lang="'.$lingua.'" AND pol.Lang="'.$lingua.'"';

				$sql .= 'AND b.Visivel=1 AND fv.value_active=1 AND fc.category_active=1
				GROUP BY fp.valor_id';
			}
			elseif($tipo == 1)
			{
				$sql='SELECT fp.cat_id,fp.valor_id,fp.filtros_rel2,fp.marca_id,fp.fam_ordem1,fp.fam_ordem2,fp.v_fam_ordem1,fp.v_fam_ordem2,fp.fam_id1,fp.fam_id2,fc.category_order,fv.value_order,fv.value_ext
				FROM filters_products fp
				INNER JOIN products p ON p.ID=fp.prod_id
				INNER JOIN filters_categories fc ON fc.category_id=fp.cat_id
				INNER JOIN filters_values fv ON fv.value_id=fp.valor_id
				INNER JOIN brands b ON b.ID=p.ID_Marca
				WHERE marca_id='.$fam_id.' AND fp.filtro_active=1 AND b.Visivel=1 AND fv.value_active=1 AND fc.category_active=1';
				$sql .= ' AND fp.filtro_area<>1 AND fp.filtro_area<>3';
				$sql .= ' GROUP BY fp.valor_id';
			}
			elseif($tipo == 'all' && !is_int($tipo))
			{
				$sql='SELECT fp.cat_id,fp.valor_id,fp.filtros_rel2,fp.marca_id,fp.fam_ordem1,fp.fam_ordem2,fp.v_fam_ordem1,fp.v_fam_ordem2,fp.fam_id1,fp.fam_id2,fc.category_order,fv.value_order,fv.value_ext
				FROM filters_products fp
				INNER JOIN products p ON p.ID=fp.prod_id
				INNER JOIN filters_categories fc ON fc.category_id=fp.cat_id
				INNER JOIN filters_values fv ON fv.value_id=fp.valor_id
				INNER JOIN brands b ON b.ID=p.ID_Marca
				WHERE (fp.fam_id1 >0 OR fp.fam_id2 > 0) AND fp.filtros_rel2<>"" AND fp.filtro_active=1 AND b.Visivel=1';
				$sql .= ' AND fp.filtro_area<>1 AND fp.filtro_area<>3';
			}
			else
			{
				$sql='SELECT fp.cat_id,fp.valor_id,fp.filtros_rel2,fp.marca_id,fp.fam_ordem1,fp.fam_ordem2,fp.v_fam_ordem1,fp.v_fam_ordem2,fp.fam_id1,fp.fam_id2,fc.category_order,fv.value_order,fv.value_ext
				FROM filters_products fp
				INNER JOIN products p ON p.ID=fp.prod_id
				INNER JOIN filters_categories fc ON fc.category_id=fp.cat_id
				INNER JOIN filters_values fv ON fv.value_id=fp.valor_id
				INNER JOIN brands b ON b.ID=p.ID_Marca
				WHERE (fp.fam_id1='.$fam_id.' OR fp.fam_id2='.$fam_id.' OR fp.fam_id3='.$fam_id.' OR fp.fam_id4='.$fam_id.' ) AND fp.filtros_rel2<>"" AND fp.filtro_active=1 AND b.Visivel=1';
				$sql .= ' AND fp.filtro_area<>1 AND fp.filtro_area<>3';
			}
			// echo $sql.'<br>';

			// $myFile=$GLOBALS['site_shell_url']."files/sql".$tipo.".txt";
			// $fh=fopen($myFile, 'w');
			// fwrite($fh, $sql);
			// fclose($fh);

			// echo $sql;

			$familia->db_open($db_link,$DB_name,$sql);
			$contador=0;
			if(!$familia->EOF())
			{
				$old_cat_id=array(''); $valor_id_old=array(''); $valor_id_old2=array('');
				$c=0;
				while(!$familia->EOF())
				{
					$ordem=$familia->db_data['category_order'];
					$ordem_val=$familia->db_data['value_order'];
					$value_ext=''; $value_ext=$familia->db_data['value_ext'];
					// echo  $value_ext.'xxx<br>';
					$cat_id=$familia->db_data['cat_id'];
					$cat_nome=buscacategoriafiltros($cat_id, $lingua);
					$category_type=buscacategoriaTipofiltros($cat_id);
					if(!migration_in_array($cat_id, $old_cat_id))
					{
						if($cat_nome) $arr_categorias_x[]=array($cat_id, $cat_nome, $ordem, $category_type);
						$old_cat_id[]=$cat_id;
					}
					$filtros_rel2='';
					$valor_id=$familia->db_data['valor_id'];
					$valor_nome=buscavalorfiltros($valor_id, $lingua);
					$filtros_rel=$familia->db_data['filtros_rel2'];
					if($valor_nome && $cat_nome)
					{
						if($fam_id2)
						{
							if( !migration_in_array($valor_id,$valor_id_old[$cat_id]))
							{
								$fl=explode(";",get_filtros_rep($cat_id,$valor_id,$fam_id,$fam_id2));
								$fl=array_unique($fl);
								$fl=migration_implode(";",$fl);
								$arr_valores_x[$cat_id][]=array($valor_id, $valor_nome, $fl, $ordem_val, $value_ext);
							}
							$valor_id_old[$cat_id][]=$valor_id;
						}
						else
						{
							if( !migration_in_array($valor_id,$valor_id_old[$cat_id]))
							{
								$fl=explode(";",get_filtros_rep2($cat_id,$valor_id,$fam_id));
								$fl=array_unique($fl);
								$fl=migration_implode(";",$fl);
								$arr_valores_x[$cat_id][]=array($valor_id, $valor_nome, $fl, $ordem_val, $value_ext);
							}
							$valor_id_old[$cat_id][]=$valor_id;
						}
					}
					$familia->db_next();
				}
			}
			$familia->db_close();
			aasort($arr_categorias_x, 1);
			foreach($arr_categorias_x as $key=> $new_array){$arr_categorias[]=array($new_array[0],$new_array[1],$new_array[3]);}
			$return='';	$total=0;
			if(isset($arr_categorias)) $total=migration_count($arr_categorias);
			if($total > 0)
			{
				$return .= '<div class="c"></div><div id="muda_c" class="filtro"><!--div class="filtro_titulo" id="cl_t"><span>Filtrar por</span></div--><div class="c"></div><div class="drop2">';
				$return .= '<ul id="c_l">';

				for($a=0; $a < $total; $a++)
				{
					$cat_id=$arr_categorias[$a][0];
					$cat_nome=$arr_categorias[$a][1];
					$cat_type=$arr_categorias[$a][2];


					if($cat_type == 0)
					{
						$return .= '<li class="f_ativos3" id="f'.$cat_id.'"><h3 style="margin:0"><a href="#" class="parent" onclick="return false;">';

						if(migration_count($arr_valores_x[$cat_id]) > 0) $return .= '<span id="f_ativos3">'.$cat_nome.'</span>';
						$return .= '</a></h3><ul>';
						aasort($arr_valores_x[$cat_id],1);
						$tipo_input=0; $range_min=0; $range_max=0;
						$arr_val=array();

						$style="none";

						foreach($arr_valores_x[$cat_id] as $key=> $new_array)
						{
							$arr_valores[$cat_id][]=array($new_array[0], $new_array[1], $new_array[2], $new_array[4]);
						}
						$f=migration_count($arr_valores[$cat_id]);
						$f2=$f;
						for($b=0; $b < $f2; $b++)
						{
							$valor_id=$arr_valores[$cat_id][$b][0];
							$valor_nome=$arr_valores[$cat_id][$b][1];
							$arr_val[]=$valor_nome;
							$filtros_rel=$arr_valores[$cat_id][$b][2];
							$img_ext=''; $img_ext=$arr_valores[$cat_id][$b][3];

							if($img_ext && file_exists($GLOBALS['site_shell_url'].'files/filters/'.$valor_id.'_1.'.$img_ext)) $return .= '<li class="filtros-sel" style="display:'.$style.'"><div id="rel_category_'.$cat_id.'_'.$valor_id.'" class="t" title="'.$valor_nome.'"><label class="label_check_p" for="category_'.$cat_id.'_'.$valor_id.'"><div id="f_left"><span><img src="'.$GLOBALS['site_http_url'].'files/filters/'.$valor_id.'_1.'.$img_ext.'" alt="" width="30" border="0" /></span></div> <div id="f_right"><input valor="'.$valor_nome.'" id="category_'.$cat_id.'_'.$valor_id.'" value="'.$cat_id.'_'.$valor_id.'" name="'.$cat_id.'" data="'.$filtros_rel.'" type="checkbox"></div><div class="c"></div></label></div></li>';
							else $return .= '<li class="filtros-sel" style="display:'.$style.'"><div id="rel_category_'.$cat_id.'_'.$valor_id.'" class="t" title="'.$valor_nome.'"><label class="label_check_p" for="category_'.$cat_id.'_'.$valor_id.'"><div id="f_left"><span>'.$valor_nome.'</span></div> <div id="f_right"><input valor="'.$valor_nome.'" id="category_'.$cat_id.'_'.$valor_id.'" value="'.$cat_id.'_'.$valor_id.'" name="'.$cat_id.'"  data="'.$filtros_rel.'" type="checkbox"></div><div class="c"></div></label></div></li>';
						}
						sort($arr_val);
						$return.='<div class="c"></div></ul></li>';

					}
					else if($cat_type==2)
					{
						$return .= '<li class="f_ativos3"><h3><a href="#" class="parent" onclick="return false;">';
						if(migration_count($arr_valores_x[$cat_id]) > 0)$return .= '<span id="f_ativos3">'.$cat_nome.'</span>';
						$return .= '</a></h3><ul>';
						aasort($arr_valores_x[$cat_id],3);
						$range_min=0;
						$range_max=0;
						$arr_val=array();
						$style="none";
						foreach($arr_valores_x[$cat_id] as $key=> $new_array)
						{
							$arr_valores[$cat_id][]=array($new_array[0],$new_array[1],$new_array[2], $new_array[4]);
						}
						$f=migration_count($arr_valores[$cat_id]);
						$cores=new DataObj;



						for($b=0; $b < $f; $b++)
						{
							$valor_id=$arr_valores[$cat_id][$b][0];
							$valor_nome=$arr_valores[$cat_id][$b][1];
							$arr_val[]=$valor_nome;
							$filtros_rel=$arr_valores[$cat_id][$b][2];
							$img_ext=$img_ext= $arr_valores[$cat_id][$b][3];
							$sql6='SELECT fv.values_colorhex FROM filters_values_lang fv WHERE fv.values_id='.$valor_id;
							$cores->db_open($db_link,$DB_name,$sql6);
							$hex='';
							if(!$cores->EOF()) $hex=$cores->db_data['values_colorhex'];
							$cores->db_close();
							if($hex != '')
							{
								$return .= '<li class="filtros-sel"><div id="rel_category_'.$cat_id.'_'.$valor_id.'" style="padding:0px;" title="'.$valor_nome.'"><LABEL class="color_check round" style="background-color:#'.ltrim($hex, '#').'"  for="category_'.$cat_id.'_'.$valor_id.'" ><div style="width:23px;height:23px"></div><input valor="'.$valor_nome.'" id="category_'.$cat_id.'_'.$valor_id.'" value="'.$cat_id.'_'.$valor_id.'" data="'.$filtros_rel.'" type="checkbox"></LABEL></div></li>';
							}
						}
						$return.='<div class="c"></div></ul></li>';
					}
				}
				$return .= '<div class="c"></div></div></div>';
			}
			return $return;
		}
		else return '';
	}
	function getPrecosblocos($fam=0, $tipo=0)
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$dados=new DataObj; $dados2=new DataObj;

		$listagem2=BuscarProdutosFiltros_NOVO($fam,$tipo);

		$return='';
		if(!$listagem2->EOF())
		{
			while(!$listagem2->EOF())
			{
				$ID=$listagem2->db_data['prod_id'];

				if($ID)
				{
					$ar_precos=get_produtc_price($ID);
					$precopromo=floatval(str_replace(",", "", numberformat($ar_precos['PVP'],4)));
					$precos_bloco[]=$precopromo;
				}
				$listagem2->db_next();
			}
			return $precos_bloco;
		}
		$listagem2->db_close();
	}
	function BuscarProdutosFiltros_NOVO($fam_id=0,$tipo=0)
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$obj=new DataObj;

		if(!$tipo)
		{
			$sql='SELECT fp.* FROM filters_products fp INNER JOIN products p ON p.ID=fp.prod_id INNER JOIN brands b ON b.ID=p.ID_Marca WHERE(fp.fam_id1='.$fam_id.' OR fp.fam_id2='.$fam_id.') AND fp.filtro_active=1 AND b.Visivel=1 GROUP BY fp.prod_id';
		}
		else
		{
			if($tipo==2)	$sql='SELECT fp.* FROM filters_products fp INNER JOIN products p ON p.ID=fp.prod_id INNER JOIN brands b ON b.ID=p.ID_Marca WHERE fp.filtro_active=1 AND b.Visivel=1 Group by fp.prod_id';
			elseif($tipo==1)$sql='SELECT fp.* FROM filters_products fp INNER JOIN products p ON p.ID=fp.prod_id INNER JOIN brands b ON b.ID=p.ID_Marca WHERE fp.marca_id='.$fam_id.' AND fp.filtro_active=1 AND b.Visivel=1 GROUP BY fp.prod_id';
			elseif($tipo==3)//pesquisa
			{
				global $Str_pesquisar,$site_lang;
				$sql='SELECT pf.* FROM products p INNER JOIN products_lang pl ON pl.ID_PAI=p.ID INNER JOIN filters_products pf ON pf.prod_id=p.ID INNER JOIN products_objs po ON po.obj_type_id=p.ID INNER JOIN products_objs_lang pol ON pol.ID_PAI=po.obj_id INNER JOIN brands b ON b.ID=p.ID_Marca WHERE ( pol.Cabecalho like "%'.$Str_pesquisar.'%" OR pl.Cabecalho like "%'.$Str_pesquisar.'%" ) AND pf.filtro_active=1 AND p.Aproved=1 AND pl.Lang="'.$site_lang.'" AND pol.Lang="'.$site_lang.'" AND b.Visivel=1 GROUP BY pf.prod_id';
			}
			elseif($tipo==4)$sql='SELECT fp.* FROM filters_products fp INNER JOIN products_objs po on po.obj_type_id=fp.prod_id INNER JOIN products p ON p.ID=fp.prod_id INNER JOIN brands b ON b.ID=p.ID_Marca WHERE fp.filtro_active=1 AND po.obj_promo_ativo=1 AND b.Visivel=1 GROUP BY  fp.prod_id';
			elseif($tipo=='outlet' && !is_int($tipo))$sql='SELECT fp.* FROM filters_products fp INNER JOIN products_objs po on po.obj_type_id=fp.prod_id INNER JOIN products p ON p.ID=fp.prod_id INNER JOIN brands b ON b.ID=p.ID_Marca WHERE fp.filtro_active=1 AND po.obj_outlet=1 AND b.Visivel=1 GROUP BY  fp.prod_id';
			elseif($tipo==5)$sql='SELECT fp.* FROM filters_products fp INNER JOIN products_objs po on po.obj_type_id=fp.prod_id INNER JOIN products p ON p.ID=fp.prod_id INNER JOIN brands b ON b.ID=p.ID_Marca WHERE fp.filtro_active=1 AND po.obj_destaque=1 AND b.Visivel=1 GROUP BY fp.prod_id';
		}
		if(isset($sql)) $obj->db_open($db_link,$DB_name,$sql);
		// echo $sql;
		return $obj;
	}
	function buscavalorfiltros($ID, $lingua='')
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$dados=new DataObj;

		if($lingua == '')
		{
			if(isset($_SERVER['REQUEST_URI']) && substr_count($_SERVER['REQUEST_URI'], '/admin/')) $lingua=$GLOBALS['admin_lang'];
			else $lingua=$GLOBALS['site_lang'];
		}

		$sql="SELECT values_name, values_name2 from filters_values_lang where values_id='$ID' and values_lang='".$lingua."'";
		$dados->db_open($db_link,$DB_name,$sql);
		return ($dados->db_data["values_name2"] != '' ? $dados->db_data["values_name2"] : $dados->db_data["values_name"]);
		$dados->db_close();
	}
	function buscacategoriafiltros($ID, $lingua='')
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$dados=new DataObj;

		if($lingua == '')
		{
			if(isset($_SERVER['REQUEST_URI']) && substr_count($_SERVER['REQUEST_URI'], '/admin/')) $lingua=$GLOBALS['admin_lang'];
			else $lingua=$GLOBALS['site_lang'];
		}

		 $sql="SELECT category_name, category_name2 from filters_categories_lang where category_id='$ID' and category_lang='".$lingua."'";
		// echo $sql;
		$dados->db_open($db_link,$DB_name,$sql);
		return ($dados->db_data["category_name2"] != '' ? $dados->db_data["category_name2"] : $dados->db_data["category_name"]);
		$dados->db_close();
	}
	function buscacategoriaTipofiltros($ID)
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$dados=new DataObj;
		$sql="SELECT category_type from filters_categories where category_id='$ID'";
		$dados->db_open($db_link,$DB_name,$sql);
		return $dados->db_data["category_type"];
		$dados->db_close();
	}
	function buscacategoriaTipoeNome($ID, $lingua='')
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$dados=new DataObj;

		if($lingua == '')
		{
			if(isset($_SERVER['REQUEST_URI']) && substr_count($_SERVER['REQUEST_URI'], '/admin/')) $lingua=$GLOBALS['admin_lang'];
			else $lingua=$GLOBALS['site_lang'];
		}


		$sql="
				SELECT
					filters_categories.category_type, filters_categories_lang.category_name, filters_categories_lang.category_name2
				FROM
					filters_categories INNER JOIN filters_categories_lang ON filters_categories_lang.category_id=filters_categories.category_id
				WHERE
					filters_categories.category_id='$ID'
					AND filters_categories_lang.category_lang='".$lingua."'
					";
		// echo $sql;
		$dados->db_open($db_link,$DB_name,$sql);
		$dados->db_close();

		return array('category_type' => $dados->db_data["category_type"], 'category_name' => ($dados->db_data["category_name2"] != '' ? $dados->db_data["category_name2"] : $dados->db_data["category_name"]));

	}
	function buscacabecalho_marca($ID=0, $lingua='')
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$dados=new DataObj;

		if($lingua == '')
		{
			if(isset($_SERVER['REQUEST_URI']) && substr_count($_SERVER['REQUEST_URI'], '/admin/')) $lingua=$GLOBALS['admin_lang'];
			else $lingua=$GLOBALS['site_lang'];
		}

		$sql="SELECT Nome from brands_lang where ID_PAI='$ID' and Lang='".$lingua."'";
		$dados->db_open($db_link,$DB_name,$sql);
		return $dados->db_data["Nome"];
		$dados->db_close();
	}
	function sort_arr_of_obj($array, $sortby, $direction='asc')
	{
		$sortedArr=array();
		$tmp_Array=array();
		foreach($array as $k=> $v) { $tmp_Array[]=strtolower($v[$sortby]);}
		if($direction=='asc') asort($tmp_Array);
		else arsort($tmp_Array);
		foreach($tmp_Array as $k=>$tmp){$sortedArr[]=$array[$k];}
		return $sortedArr;
	}
	function getNivelFiltros($fam_id=0)
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$obj=new DataObj;
		$sql='
				SELECT
					fam_id1, fam_id2
				FROM
					filters_products
				WHERE
					(
						fam_id1='.$fam_id.'
						OR fam_id2='.$fam_id.'
					)

					AND filtro_active=1
					AND filtros_rel2 <> ""
				LIMIT 1
				';
		$obj->db_open($db_link,$DB_name,$sql);
		if(!$obj->EOF())
		{
			if($obj->db_data['fam_id1']==$fam_id) return '1';
			elseif($obj->db_data['fam_id2']==$fam_id) return '2';
		}
		$obj->db_close();
	}
	function buscacabecalho_cf($ID, $lingua='')
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$rs=new DataObj;

		if($lingua == '')
		{
			if(isset($_SERVER['REQUEST_URI']) && substr_count($_SERVER['REQUEST_URI'], '/admin/')) $lingua=$GLOBALS['admin_lang'];
			else $lingua=$GLOBALS['site_lang'];
		}

		$rs->db_open($db_link,$DB_name,'SELECT Cabecalho FROM products_families_lang WHERE ID_PAI="'.$ID.'" AND Lang="'.$lingua.'"');
		$str=$rs->db_data["Cabecalho"];
		$rs->db_close();
		return $str;
	}
	function FamilyLevel($field='',$fam_id=0,$nivel=0)
	{
		global $ss_revend;
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$familia=new DataObj;

		$sql='
				SELECT
					fam_id1
				FROM
					filters_products
				WHERE
					filtro_active=1
					AND filtros_rel2 <> ""
				GROUP BY
					fam_id1
				';

		$value=nivel_anterior2($_GET['cat']);
		if($value=='') $value=$_GET['cat'];

		$familia->db_open($db_link,$DB_name,$sql);
		if(!$familia->EOF())
		{
			$return.='<div class="filtro">

						<div class="filtro_titulo "><span>'.$GLOBALS['txt_rp_familias'][$GLOBALS['site_lang']].'</span></div>
						<ul id="f_l">
						';

			$return.='<select name="fam_id1" class="styled2" onchange="if(this.value!=\'\') window.open(this.value,\'_self\')">';
			$return.='<option value="">Escolha uma Familia</option>';
			while(!$familia->EOF())
			{
				$ID_FAMILIA=$familia->db_data['fam_id1'];
				$t=buscacabecalho_cf($ID_FAMILIA);
				$way=seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$ID_FAMILIA,$ID_FAMILIA,1);

				$return.='<option value="'.$way.'"';
				if($value==$ID_FAMILIA) $return.=' selected="selected" ';
				$return.='>'.$t.'</option>';
				$familia->db_next();
			}

			$return.='</select>';
			$return.='</ul></div>';
		}
		$familia->db_close();
		return $return;
	}
	function FamilyLevel2($nivel,$field='',$fam_id=0,$s=0)
	{
		global $ss_revend;
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$familia=new DataObj;
		$idd=nivel_anterior2($_GET['cat']);
		if($idd=='') $idd=$_GET['cat'];
		$sql='SELECT '.$field.' FROM filters_products WHERE fam_id'.$nivel.'= "'.$idd.'" AND '.$field.' > 0 GROUP BY '.$field;
		$familia->db_open($db_link,$DB_name,$sql);
		if(!$familia->EOF())
		{
			$return.='<div class="filtro"><div class="filtro_titulo "><span>SUB-'.$GLOBALS['txt_rp_familias'][$GLOBALS['site_lang']].'</span></div>
			<ul id="f_l">
			';
			$value=$_GET['cat'];
			$pp=buscacabecalho_cf($idd);
			$return.='<select name="'.$field.'" class="styled2" onchange="if(this.value!=\'\') window.open(this.value,\'_self\')">';
			$way=seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$idd,$idd,1);
			if($value!=$idd) $return.='<option value="'.$way.'">Voltar a '.$pp.'</option>';
			else $return.='<option value="'.$way.'">Escolha uma Sub-Familia</option>';
			while(!$familia->EOF())
			{
				$ID_FAMILIA=$familia->db_data[$field];
				$t=buscacabecalho_cf($ID_FAMILIA);
				$way=seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$ID_FAMILIA,$ID_FAMILIA,1);
				$return.='<option value="'.$way.'"';
				if($value==$ID_FAMILIA) $return.=' selected="selected" ';
				$return.='>'.$t.'</option>';
				$familia->db_next();
			}
			$return.='</select>';
			$return.='</ul></div>';
		}
		$familia->db_close();
		return $return;
	}
	function nivel_anterior2($nivel)
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$familia=new DataObj;
		$sql='SELECT ID_ORG FROM products_families WHERE ID='.$_GET['cat'];
		$familia->db_open($db_link,$DB_name,$sql);
		if($familia->db_data['ID_ORG']) return $familia->db_data['ID_ORG'];
		else return '';
		$familia->db_close();
	}

	// FUNÇOES DO IMPORTADOR ------------------------------------------------------------------------
	function filtros_atualiza($prod_id=0, $IDCategoria=0, $Categoria='', $IDValor=0, $Valor='', $brand=0)
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$rs=new DataObj;

		$sql_ref='SELECT category_id FROM filters_categories WHERE category_id_import="'.$IDCategoria.'" AND brand="'.$brand.'"';
		$rs->db_open($db_link,$DB_name,$sql_ref);
		if(!$rs->EOF())
		{
			$category_id=$rs->db_data['category_id'];

			$sql='
					UPDATE filters_categories
					SET
						category_type=0,
						category_active=1,
						category_flag=1
					WHERE
						category_id_import="'.$IDCategoria.'"
						AND
						category_id="'.$category_id.'"
						AND
						brand="'.$brand.'"
					';
			$res=Runquery($db_link,$DB_name,$sql);

			$sql='
					UPDATE filters_categories_lang
					SET
						category_name="'.$Categoria.'",
						category_lang="pt"
					WHERE
						category_id_import="'.$IDCategoria.'"
						AND
						category_id="'.$category_id.'"
					';
			$res2=Runquery($db_link,$DB_name,$sql);

		}
		else
		{

			$sql='
					INSERT INTO filters_categories
						(
							category_type,
							category_active,
							category_flag,
							category_id_import,
							brand
						)
						VALUES
						(
							"0",
							"1",
							"1",
							"'.$IDCategoria.'",
							"'.$brand.'"
						)
					';
			$res=Runquery($db_link,$DB_name,$sql);
			$category_id=db_get_last_insert_id($db_link);

			if($category_id > 0)
			{

				$sql='
						INSERT INTO filters_categories_lang
							(
								category_id,
								category_name,
								category_lang,
								category_id_import
							)
							VALUES
							(
								"'.$category_id.'",
								"'.$Categoria.'",
								"pt",
								"'.$IDCategoria.'"
							)';
				$res2=Runquery($db_link,$DB_name,$sql);
			}
		}

		if($res && $res2 && $category_id > 0)
		{
			$value_id=filtros_valores_atualiza($prod_id, $IDCategoria, $Categoria, $IDValor, $Valor, $category_id);
		}

		return array('category_id'=> $category_id, 'value_id'=> $value_id);
	}

	function filtros_valores_atualiza($prod_id=0, $IDCategoria=0, $Categoria='', $IDValor=0, $Valor='', $category_id=0)
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$rs=new DataObj;

		$sql_ref='SELECT value_id, category_id FROM filters_values WHERE category_id_import="'.$IDCategoria.'" AND value_id_import="'.$IDValor.'"';
		$rs->db_open($db_link,$DB_name,$sql_ref);
		if(!$rs->EOF())
		{
			$value_id=$rs->db_data['value_id'];
			$category_id=$rs->db_data['category_id'];

			$sql='
					UPDATE filters_values
					SET
						value_order=0,
						value_active=1,
						value_flag=1
					WHERE
						category_id_import="'.$IDCategoria.'"
						AND
						value_id_import="'.$IDValor.'"
						AND
						category_id="'.$category_id .'"
					';
			$res=Runquery($db_link,$DB_name,$sql);

			$sql='
					UPDATE filters_values_lang
					SET
						values_name="'.$Valor.'",
						values_lang="pt"
					WHERE
						category_id_import="'.$IDCategoria.'"
						AND
						value_id_import="'.$IDValor.'"
					';
			$res=Runquery($db_link,$DB_name,$sql);
		}
		else
		{

			$sql='
					INSERT INTO filters_values
						(
							value_order,
							value_active,
							value_flag,
							category_id_import,
							value_id_import,
							category_id
						)
						VALUES
						(
							"0",
							"1",
							"1",
							"'.$IDCategoria.'",
							"'.$IDValor.'",
							"'.$category_id .'"
						)
					';
			$res=Runquery($db_link,$DB_name,$sql);
			$value_id=db_get_last_insert_id($db_link);
			if($value_id > 0)
			{
				$sql='
						INSERT INTO filters_values_lang
							(
								values_id,
								values_name,
								values_lang,
								category_id_import,
								value_id_import
							)
							VALUES
							(
								"'.$value_id.'",
								"'.$Valor.'",
								"pt",
								"'.$IDCategoria.'",
								"'.$IDValor.'"
							)';
				$res=Runquery($db_link,$DB_name,$sql);
			}
		}

		return $value_id;
	}