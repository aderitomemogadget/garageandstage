<?php
if(isset($_SERVER['SCRIPT_FILENAME']) && $_SERVER['SCRIPT_FILENAME'] == __FILE__ ) exit();
function containsDecimal($value)
{
    $dec=explode('.', $value);
    if (isset($dec[1]) && $dec[1] > 0) return true;

    return false;
}

function mostra_bloco_simples($prods)
{
    $url=str_replace($GLOBALS['site_http_url'], '', seo('pages.php?page_id=' . $GLOBALS['products_page_id'], $prods['prod_id'], 2));
    $dados=cliente_logado();

    // $return ='<div class="col-md-3">';
    $return .= '<div class="prd_d">';
    $return .= '<div class="prd_img"><a style="text-decoration:none" href="' . $url . '" title="' . $prods['prod_nome'] . '"><img border="0" src="' . ($prods['prd_imgm_new'] == '' ? 'layout/' . PROJETO . '/images/no_photo.png' : $prods['prd_imgm_new']) . '" alt="..."></a></div>';
    $return .= '<div class="prd_layer">';
    $return .= '<div class="prd_title"><a target="_top" href="' . $url . '" title="' . $prods['prod_nome'] . '">' . $prods['prod_nome'] . '</a></div>';
    $return .= '<div class="clear"></div>';
    if ($prods['Ref_Ean'] != '')
	{
        $return .= '<div style="font-size:12px;color:#999">';
        $return .= $prods['Ref_Ean'];
        $return .= '</div>';
        $return .= '<div class="clear"></div>';
    }

    if ($dados) {
        if ($prods['prod_precos']['PROMOCAO'] == 1 && $prods['prod_precos']['PRECO_ANTIGO'] > 0 && $prods['prod_precos']['PRECO_ANTIGO'] > $prods['prod_precos']['PVP'])
		{
            $return .= '<div info="' . $prods['prod_id'] . '" id="precos_' . $prods['prod_id'] . '" class="prdprice_n"><div class="promo"><p>' . numberformat(($prods['prod_precos']['PRECO_ANTIGO']), 3) . '</p></div><div class="price"><p>' . numberformat($prods['prod_precos']['PVP'], 3) . '</p></div></div>';
        }
		else
		{
            $return .= '<div info="' . $prods['prod_id'] . '" id="precos_' . $prods['prod_id'] . '" class="prdprice_n"><div class="price"><p>' . numberformat(($prods['prod_precos']['PVP']), 3) . '</p></div></div>';
        }
        $return .= '<div class="clear"></div>';
    }
    $return .= '</div>';

    if ($prods['prod_precos']['PVP'] > 0 && $dados) {
        $return .= '<div class="prodby">' . getLinguas('key_adicionar') . '<input type="hidden" name="prodid" value="' . $prods['prod_id'] . '"><input type="hidden" name="prodfiltros" value=""></div>';
    }
    /* if($dados=cliente_logado())
    {
        $cli_id=$dados['cli_id'];
        if(isProductInWishList($prods['prod_id'], $cli_id))
        {
            $return .= '<div class="prd_whish HvRm produtowl'.$prods['prod_id'].'"  onclick="removeProductWishList2(\''.$prods['prod_id'].'\',\'0\');"><img src="layout/'.PROJETO.'/images/wishlist2_added.png" alt="Favorito" /></div>';
        }
        else
        {
            $return .= '<div class="prd_whish HvRm produtowl'.$prods['prod_id'].'"  onclick="addProductWishList2(\''.$prods['prod_id'].'\');"><img src="layout/'.PROJETO.'/images/wishlist2.png" alt="Favorito" /></div>';
        }
    }
    else
    {
        if(isset($_SESSION['wish_prod_'.$prods['prod_id']]))
        {
            $return .= '<div class="prd_whish HvRm produtowl'.$prods['prod_id'].'"  onclick="removeProductWishList2Offline(\''.$prods['prod_id'].'\',\'0\');"><img src="layout/'.PROJETO.'/images/wishlist2_added.png" alt="Favorito" /></div>';
        }
        else
        {
            $return .= '<div class="prd_whish HvRm produtowl'.$prods['prod_id'].'" onclick="addProductWishList2Offline(\''.$prods['prod_id'].'\');"><img src="layout/'.PROJETO.'/images/wishlist2.png" alt="Favorito" /></div>';
        }
    } */
    $return .= '</div>';
    // $return .= '</div>';

    return $return;
}



function get_personalizacao_produto($prod_id=0, $bloco_filho=0)
{

	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$obj=new DataObj;
	$ordem=0;$on=0;
	$sql2='
			SELECT
				bloco_titulo, Outros
			FROM

				products_personalizacao2 pp
				INNER JOIN personalizacao p ON (p.bloco_id=pp.bloco_id)
				INNER JOIN personalizacao_lang pl ON pl.bloco_id=p.bloco_id
			WHERE
				pp.prod_id="'.$prod_id.'"
				AND pp.Outros_on=1
				AND pp.Outros <> ""
			GROUP BY
				pp.bloco_id
			ORDER BY
				pp.ordem
			';
			 // echo $sql2.'<br>';
	$obj->db_open($db_link,$DB_name,$sql2);

	if(!$obj->EOF())
	{
		$return=''; $a=1; $b=0;
		$TOTAL=$obj->db_rows;
		$TOTAL_COLUNA=ceil($TOTAL / 2);
		//echo $TOTAL;
		$return .= '<div class="col-md-12">';
		while(!$obj->EOF())
		{
			$ordem=$obj->db_data['ordem'];
			$bloco_id=$obj->db_data['bloco_id'];
			$bloco_titulo=$obj->db_data['bloco_titulo'];
			$Outros=$obj->db_data['Outros'];
			$bloco_resumo=$obj->db_data['bloco_resumo'];
			$bloco_titulo_campo=limpa_special($obj->db_data['bloco_titulo']);
			$bloco_id_filho=$obj->db_data['bloco_id_filho'];
			$bloco_tipo=$obj->db_data['bloco_tipo'];

			$bloco_obrigatorio=$obj->db_data['obrigatorio'];
			$obrigatorio_el_id=$obj->db_data['obrigatorio_el_id'];
			$bloco_aparece=$obj->db_data['aparece'];
			$aparece_el_id=$obj->db_data['aparece_el_id'];

			$bloco_preco=$obj->db_data['bloco_preco'];

			// $atributos=get_personalizacao_produto2($prod_id, $bloco_id, $bloco_tipo, $bloco_titulo, $bloco_resumo, $bloco_titulo_campo, $bloco_obrigatorio, $bloco_preco, $obrigatorio_el_id);
			// $return1=$atributos['return'];

			// $atributos2=get_personalizacao_produto2_outros($prod_id, $bloco_id);
			// $return2=$atributos2['return'];

			// if($return1 != '' || $return2 != '')
			// {

				$return .= '<div class="clear"></div>';
				$return .= '<div class="col-md-3" style="padding-top:5px">';

				$return .= '<h5 style="margin-top:0;"><b>'.$bloco_titulo.'</b></h5>';

				$return .= '</div><div class="col-md-9" style="padding-top:5px">';
				$return .= nl2br($Outros);
				// if($return1 != '') $return .= $return1;
				// if($return2 != '') $return .= $return2;


				$return .= '</div>';
			// }
			$b++;
			$obj->db_next();
		}
		$return .='</div>';
	}
	$obj->db_close(1);

	return array('return' => $return);
}

function get_personalizacao_produto2($prod_id=0, $bloco_id_pai=0, $bloco_tipo=0, $bloco_titulo_p='', $bloco_titulo_p2='', $bloco_titulo_campo='', $bloco_obrigatorio=0, $bloco_preco=0, $obrigatorio_el_id=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$obj=new DataObj;
	$ordem=0;$on=0;
	$sql2='
			SELECT
				pp.bloco_id, pp.ordem,bloco_titulo, bloco_resumo, bloco_preco, pp.bloco_id_filho
			FROM

				products_personalizacao pp
				INNER JOIN personalizacao p ON (p.bloco_id=pp.bloco_id_filho)
				INNER JOIN personalizacao_lang pl ON pl.bloco_id=p.bloco_id
			WHERE
				pp.prod_id="'.$prod_id.'"
				AND pp.bloco_id="'.$bloco_id_pai.'"
				AND pp.Outros_on=0
				AND pl.bloco_lang="'.$GLOBALS['site_lang'].'"
			ORDER BY
				pp.ordem, pp.ordemp
			';
			// echo $sql2.'<br>';
	$obj->db_open($db_link,$DB_name,$sql2);

	if(!$obj->EOF())
	{
		$return='';


		$return2='';
		while(!$obj->EOF())
		{
			$ordem=$obj->db_data['ordem'];
			$bloco_id=$obj->db_data['bloco_id'];
			$bloco_titulo=$obj->db_data['bloco_titulo'];
			$bloco_id_filho=$obj->db_data['bloco_id_filho'];
			$bloco_preco=$obj->db_data['bloco_preco'];


			$return .= '<h5 style="margin-top:0;font-weight:normal">'.$bloco_titulo.'</h5>';

			$obj->db_next();
		}


	}
	$obj->db_close(1);

	return array('return' => $return);
}

function get_personalizacao_produto2_outros($prod_id=0, $bloco_id_pai=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$obj=new DataObj;
	$ordem=0;$on=0;
	$sql2='
			SELECT
				pp.Outros
			FROM

				products_personalizacao pp
			WHERE
				pp.prod_id="'.$prod_id.'"
				AND pp.bloco_id="'.$bloco_id_pai.'"
				AND pp.Outros_on=1
			ORDER BY
				pp.ordem
			';
			// $return .= $sql2.'<br>';
	$obj->db_open($db_link,$DB_name,$sql2);

	if(!$obj->EOF())
	{
		$return='';


		$return2='';
		while(!$obj->EOF())
		{

			$bloco_titulo=$obj->db_data['Outros'];



			$return .= '<h5 style="margin-top:0;font-weight:normal">'.str_replace("\n", '<br>', $bloco_titulo).'</h5>';

			$obj->db_next();
		}
	}
	$obj->db_close(1);

	return array('return' => $return);
}

function ficha_produto_amp($prods)
{
	$tem_qtt=0; $label_promo='';
	$precos=$prods['prod_precos'];
	$PODE_ENCOMENDAR=$precos['PODE_ENCOMENDAR'];
    $w=322;
	$h=79;
    $tam=migration_count($prods['prd_imgs']['img_cart']);

	$return .= "<div class='container'><div class=\"header\">";
	$return .= '<div class="amp">';
    $return .= '<amp-img src="/files/modulos_config_site/1_1.png"
	    width="'.$w.'"
	    height="'.$h.'"
	    layout="responsive"
	    alt="' . rtrim($prods['prod_nome'], '-') . '"></amp-img>';
	$return .= '</div></div>';

	$return .='



      <h2 class="m1">' . rtrim($prods['prod_nome'], '-') . '</h2>';
    // if ($prods['Ref_Ean'] != '') $return .= '<h5 class="amp"><strong>EAN '.$prods['Ref_Ean'].'</strong></h5>';
	if (!substr_count($prods['prd_imgm_med'], 'no_photo'))
	{
		$w=298;
		$h=298;

		$return .= '<amp-img src="'.$prods['prd_imgs']['img_med'][0].'"
	    width="'.$w.'"
	    height="'.$h.'"
	    layout="responsive"
	    alt="' . rtrim($prods['prod_nome'], '-') . '"></amp-img>';
	}
	else
	{
		$return .= '<amp-img src="'.$prods['prd_imgm_med'].'"
	    width="'.$w.'"
	    height="'.$h.'"
	    layout="responsive"
	    alt="' . rtrim($prods['prod_nome'], '-') . '"></amp-img><br>';
	}


	$return .='

      <div class="m1">
        <amp-social-share type="twitter"
                          width="30"
                          height="22"></amp-social-share>
        <amp-social-share type="gplus"
                          width="30"
                          height="22"></amp-social-share>
        <amp-social-share type="email"
                          width="30"
                          height="22"></amp-social-share>
        <amp-social-share type="pinterest"
                          width="33"
                          height="22"></amp-social-share>
      </div>

      <p id="product-description" class="m1">'.strip_html_tagsc($prods['prod_nome'] . ' ' . $prods['prod_descricao2']);




	$return .='
	</p>


	<p class="price-description">Preço:';


	$tem_qtt=0;
	if($prods['prod_precos']['PVP'] > 0)
	{
		$pvp=$prods['prod_precos']['PVP'];
		if($prods['prod_precos']['TEM_IVA'] == 0 && $pvp) $return .= numberformat($pvp);
		else if($pvp) $return .= '<div class="amp"><strong class="amp_preco">'.numberformat($pvp).'</strong></div><br>';
	}



	$stock_txt='';
	if($precos['STOCK'] >= 3) $stock_txt='<div class="amp disponivel" title="Disponibilidade Total"> Stock : Disponibilidade Total</div>';
	elseif($precos['STOCK'] == 2) $stock_txt='<div class="amp limitado" title="Disponibilidade Reduzida"> Stock : Disponibilidade Reduzida</div>';
	elseif($precos['STOCK'] == 1) $stock_txt='<div class="amp porencomenda" title="Disponivel por Encomenda"> Stock : Disponivel por Encomenda</div>';
	else $stock_txt='<div class="amp esgotado" title="Disponivel Brevemente"> Stock : Disponivel Brevemente</div>';
	$return .= $stock_txt;

	$return .='</p>';


	$return .='

  <amp-selector role="tablist" layout="container" class="ampTabContainer ampstart-headerbar-nav" keyboard-select-mode="select">
  <div role="tab" class="tabButton h4 ampstart-nav-item" selected option="a">SOBRE</div>
  <div role="tabpanel" class="tabContent p1 p">';

	$tem_filtros=0;
    $filtros=filtros_ficha_produto($prods['prod_id'], $prods['fam_id']);
	if ($filtros) $tem_filtros=1;
	$filtros2=filtros_lista_produto($prods['prod_id'], $prods['fam_id']);
	if($filtros2)
	{
		$return .= $filtros2;
	}



	global $https;
	$canonical=str_replace('amp','p',$https.$_SERVER['HTTP_HOST'].parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ));
	$return .= '<a href="'.$canonical.'"><button class="amp amp_btn btn" type="button"><span>'.getLinguas('key_comprar').'</span></button></a>';
	$tem_qtt=1;


	$descricao_verifica=strip_html_tags($prods['prod_descricao']);
	$detalhe_verifica=strip_html_tags($prods['prod_como_funciona']);
	$ficha_verifica=strip_html_tags($prods['prod_envio']);
	$prod_video=$prods['prod_video'];
	$script=str_replace(array('http://youtu.be/', 'https://youtu.be/', 'http://www.youtube.com/watch?v=', 'https://www.youtube.com/watch?v='), '//www.youtube.com/embed/',$prod_video);


	if($descricao_verifica !='' || $detalhe_verifica != '' || $ficha_verifica != '' || $prod_video != '')
	{
		$return .= '<div class="amp">

		<div class="resp-tabs-container amp">
		'.($descricao_verifica!='' ? '<div class="amp amp_small"><p>'.nl2br(strip_html_tags_fp($prods['prod_descricao2'])).'</p></div>' : '').'
		'.($detalhe_verifica!='' ? '<div class="amp amp_small"><p>'.$prods['prod_como_funciona'].'</p></div>' : '').'
		'.($ficha_verifica!='' ? '<div class="amp amp_small"><p>'.$prods['prod_envio'].'</p></div>' : '').'
		'.($prod_video!='' ? '<div class="amp"><p><amp-youtube layout="responsive" autoplay width="480" height="270" data-videoid="'.str_replace('//www.youtube.com/embed/','',$script).'"></amp-youtube></p></div>' : '').'

		</div>
		</div>';
	}

	$return .= "</div>";



	$return .= '
	</div>

	</amp-selector>






    ';
	/*





    $tem_filtros=0;
    $filtros=filtros_ficha_produto($prods['prod_id'], $prods['fam_id']);
	if ($filtros) $tem_filtros=1;

	$return .= '<h1 itemprop="name" class="amp titulo-prod">' . rtrim($prods['prod_nome'], '-') . '</h1><br><br>';

	$filtros2=filtros_lista_produto($prods['prod_id'], $prods['fam_id']);
	if($filtros2)
	{
		$return .= '<div class="amp">'.$filtros2.'</div>';

	}
	$tem_qtt=0;
	if($prods['prod_precos']['PVP'] > 0)
	{
		$pvp=$prods['prod_precos']['PVP'];
		if($prods['prod_precos']['TEM_IVA'] == 0 && $pvp) $return .= numberformat($pvp);
		else if($pvp) $return .= '<div class="amp"><strong>'.numberformat($pvp).'</strong></div><br>';
	}
	if(($precos['STOCK'] > 0 || $PODE_ENCOMENDAR == 1)&& $prods['prod_precos']['PVP'] > 0 && $prods['prod_carrinho'] == 1)
	{
		if($tem_filtros) $return .= $filtros;
	}

	$stock_txt='';

	if($precos['STOCK'] >= 3) $stock_txt='<div class="amp disponivel" title="Disponibilidade Total"> Stock : Disponibilidade Total</div>';
	elseif($precos['STOCK'] == 2) $stock_txt='<div class="amp limitado" title="Disponibilidade Reduzida"> Stock : Disponibilidade Reduzida</div>';
	elseif($precos['STOCK'] == 1) $stock_txt='<div class="amp porencomenda" title="Disponivel por Encomenda"> Stock : Disponivel por Encomenda</div>';
	else $stock_txt='<div class="amp esgotado" title="Disponivel Brevemente"> Stock : Disponivel Brevemente</div>';

	$return .= $stock_txt;
	global $https;
	$canonical=str_replace('amp','p',$https.$_SERVER['HTTP_HOST'].parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ));
	$return .= '<a href="'.$canonical.'"><button class="amp amp_btn btn" type="button"><span>'.getLinguas('key_comprar').'</span></button></a>';
	$tem_qtt=1;


	$descricao_verifica=strip_html_tags($prods['prod_descricao']);
	$detalhe_verifica=strip_html_tags($prods['prod_como_funciona']);
	$ficha_verifica=strip_html_tags($prods['prod_envio']);
	$prod_video=$prods['prod_video'];
	$script=str_replace(array('http://youtu.be/', 'https://youtu.be/', 'http://www.youtube.com/watch?v=', 'https://www.youtube.com/watch?v='), '//www.youtube.com/embed/',$prod_video);


	if($descricao_verifica !='' || $detalhe_verifica != '' || $ficha_verifica != '' || $prod_video != '')
	{
		$return .= '<div class="amp">

		<div class="resp-tabs-container amp">
		'.($descricao_verifica!='' ? '<div class="amp amp_small"><p>'.nl2br(strip_html_tags_fp($prods['prod_descricao2'])).'</p></div>' : '').'
		'.($detalhe_verifica!='' ? '<div class="amp amp_small"><p>'.$prods['prod_como_funciona'].'</p></div>' : '').'
		'.($ficha_verifica!='' ? '<div class="amp amp_small"><p>'.$prods['prod_envio'].'</p></div>' : '').'
		'.($prod_video!='' ? '<div class="amp"><p><amp-youtube layout="responsive" autoplay width="480" height="270" data-videoid="'.str_replace('//www.youtube.com/embed/','',$script).'"></amp-youtube></p></div>' : '').'

		</div>
		</div>';
	}

	$return .= "</div>";
*/
	$return .= '<div class="amp amp_bg_dark"><a class="amp_url" href="http://amp.memogadget.com">powered by AMP memogadget.com</a></div>';

    return $return;
}

function ficha_produto($prods)
{
	if(isset($_GET['amp']) && intval($_GET['amp']) == 1) return ficha_produto_amp($prods);

    $dados_cliente=cliente_logado();

	$return='<link rel="stylesheet" href="layout/'.PROJETO.'/css/css_external/product_v_'.filemtime('layout/'.PROJETO.'/css/css_external/product.css').'.css" media="all"/> ';

	$return .= '<script>quantityAvailable=9999;</script>';
	$return .= '<script type="text/javascript" src="layout/'.PROJETO.'/css/css_external/product.js"></script> ';
    $return .= BREADCRUMBS(1, intval($prods['fam_id']));


	$tem_qtt=0; $label_promo='';
	$precos=$prods['prod_precos'];
	$PODE_ENCOMENDAR=$precos['PODE_ENCOMENDAR'];
	if ((($precos['STOCK'] > 0 || $PODE_ENCOMENDAR == 1) && $prods['prod_precos']['PVP'] > 0 && $prods['prod_carrinho'] == 1))
	{
		if ($prods['prod_precos']['PROMOCAO'] == 1 && $prods['prod_precos']['PRECO_ANTIGO'] > 0 && $prods['prod_precos']['PRECO_ANTIGO'] > $prods['prod_precos']['PVP'])
		{
			// $label_promo='<div class="ribbon-wrapper2"><img src="layout/'.PROJETO.'/images_gerado/promo.png" alt="" /></div>';
		}
	}

    // $return .= $prods['fam_id'];
    $return .= '<div class="primary_block row"><div class="container"><div class="top-hr"></div></div>';
    $return .= '<div class="pb-left-column col-xs-12 col-sm-12 col-md-6">';
    $tam=migration_count($prods['prd_imgs']['img_cart']);

	// $p_way=geraCatalogoRecursivo(intval($prods['fam_id']));
	// $fam=get_family_info(intval($p_way[0]));
	// $reparacoes=0;
	// if(!empty($fam) && is_array($fam) && $fam['reparacoes'] == 1) $reparacoes=1;

	// echo 'xxx'.$prods['prod_coree'];
	if($prods['u_catetiq'] )
	{
		if($prods['u_imagetiq'] != '')
		{
			$temp=explode(".",$prods['u_imagetiq']);
			if(strtolower(end($temp)) == "pdf")
			{
				$return .= '<a href="'.$prods['u_imagetiq'].'" target="_blank" class="eenergia" style="background-color:'.$prods['u_coretiq'].'; border-right-color:'.$prods['u_coretiq'].'">'.$prods['u_catetiq'].'</a>';
			}
			else
			{
				$return .= '<a class="eenergia fancybox" style="background-color:'.$prods['u_coretiq'].'; border-right-color:'.$prods['u_coretiq'].';cursor:pointer;" href="'.$prods['u_imagetiq'].'">'.$prods['u_catetiq'].'</a>';
			}
		}
		else
		{
			$return .= '<div class="eenergia" style="background-color:'.$prods['u_coretiq'].'; border-right-color:'.$prods['u_coretiq'].'">'.$prods['u_catetiq'].'</div>';
		}

	}



	$return .= "<div class='product-gallery-block resp1'>";
	$return .= '<div class="campanhas-prods" style="display:none;position:absolute;top:0;z-index:9999"></div>';
	$return .= "<ul class='product-gallery'>";

	if (!substr_count($prods['prd_imgm_med'], 'no_photo'))
	{
		for ($figi=0; $figi < $tam; $figi++)
		{
			if($_GET['log']==1) var_dump($prods['prd_imgs']['img'][$figi]);

		if($figi==0)
		{
			if($_GET['log']==1) var_dump($prods['prd_imgs']['img'][$figi]);
			$return .= '<li class="item active" data-thumb="' . $prods['prd_imgs']['img_med'][$figi] . '">';
			$return .= $label_promo;
			$return .= '<span class="helper"></span>';
			if($tam>1)$return .= '<a href="'.$prods['prd_imgs']['img'][$figi].'" target="_blank" class="fancybox" id="big'.$figi.'" data-fancybox-group="gallery"><img class="zoom" src="' . $prods['prd_imgs']['img_med'][$figi] . '" alt="' . rtrim($prods['prod_nome'], '-') . '" border="0" /></a>';
			else $return .= '<a href="'.$prods['prd_imgs']['img'][$figi].'" target="_blank" class="fancybox" id="big'.$figi.'" data-fancybox="gallery"><img class="zoom" src="' . $prods['prd_imgs']['img_med'][$figi] . '" alt="' . rtrim($prods['prod_nome'], '-') . '" border="0" /></a>';
			$return .= '</li>';
		}
		else
		{
			$return .= '<li class="item" data-thumb="' . $prods['prd_imgs']['img_med'][$figi] . '">'.$label_promo.'<span class="helper"></span><a href="'.$prods['prd_imgs']['img'][$figi].'" target="_blank" class="fancybox" id="big'.$figi.'" data-fancybox-group="gallery"><img src="' . $prods['prd_imgs']['img_med'][$figi] . '" alt="' . rtrim($prods['prod_nome'], '-') . '" border="0" /></a></li>';}
		}
	}
	else
	{
		$return .= '<li class="item active"  data-thumb="' . $prods['prd_imgs']['img_med'][$figi] . '">'.$label_promo.'<span class="helper"></span><img src="' . $prods['prd_imgm_med'] . '" alt="' . rtrim($prods['prod_nome'], '-') . '" border="0" /></li>';
	}

	$return .= '</ul>';





	$return .= "</div>";
	$return .= "<div class='product-gallery-block resp2'>";
	$return .= '<div class="campanhas-prods" style="display:none;position:relative;z-index:9999"></div>';
	$return .= "<ul class='product-gallery-resp'>";

	if (!substr_count($prods['prd_imgm_med'], 'no_photo'))
	{
		for ($figi=0; $figi < $tam; $figi++)
		{
		if($figi==0) {$return .= '<li class="item active" data-thumb="' . $prods['prd_imgs']['img_med'][$figi] . '">'.$label_promo.'<span class="helper"></span><a href="'.$prods['prd_imgs']['img'][$figi].'" target="_blank" class="fancybox" id="big'.$figi.'" data-fancybox-group="gallery"><img src="' . $prods['prd_imgs']['img_med'][$figi] . '" alt="' . rtrim($prods['prod_nome'], '-') . '" border="0" /></a></li>';}
		else {$return .= '<li class="item" data-thumb="' . $prods['prd_imgs']['img_med'][$figi] . '">'.$label_promo.'<span class="helper"></span><a href="'.$prods['prd_imgs']['img'][$figi].'" target="_blank" class="fancybox" id="big'.$figi.'" data-fancybox-group="gallery"><img src="' . $prods['prd_imgs']['img_med'][$figi] . '" alt="' . rtrim($prods['prod_nome'], '-') . '" border="0" /></a></li>';}
		}
	}
	else
	{
		$return .= '<li class="item active"  data-thumb="' . $prods['prd_imgs']['img_med'][$figi] . '">'.$label_promo.'<span class="helper"></span><img src="' . $prods['prd_imgm_med'] . '" alt="' . rtrim($prods['prod_nome'], '-') . '" border="0" /></li>';
	}

	$return .= '</ul>';
	$return .= '</div>';


    $tem_filtros=0;
    $filtros = filtros_ficha_produto($prods['prod_id'], $prods['fam_id']);

	if ($filtros) $tem_filtros=1;



/* 	<p>
	<i class="fa fa-credit-card"></i> <b data-toggle="tooltip" title="Por Multibanco ou transferência bancária">Diferentes métodos de pagamento</b>
	<div class="hidden-md hidden-lg">Por Multibanco ou transferência bancária.</div>
	</p>
	<p>
	<i class="fa fa-cart-arrow-down"></i> <b data-toggle="tooltip" title="Estamos orgulhosos dos nossos preços, conferimos todos os dias os preços dos nossos produtos no mercado, e tentamos oferecer sempre o melhor preço para os nossos clientes.">Garantia de preço Baixos</b>
	<div class="hidden-md hidden-lg">Estamos orgulhosos dos nossos preços, conferimos todos os dias os preços dos nossos produtos no mercado, e tentamos oferecer sempre o melhor preço para os nossos clientes.</div>
	</p>
 */
	$return .= '<div class="clearfix"></div>';

	/*$return .= '

		<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
			<div class="panel panel-default sidebar-prod">
		    	<div class="panel-heading" role="tab" id="heading-vantages">
		      		<h4 class="panel-title">
		        		<a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse-vantages" aria-expanded="false" aria-controls="collapse-vantages">
		          			<i class="fa fa-check-circle"></i> As nossas vantagens
	                    </a>
		      		</h4>
		    	</div>
		    	<div id="collapse-vantages" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-vantages">
		      		<div class="panel-body" style="background-color: whitesmoke">
		      			<p>
				            <i class="fa fa-truck"></i> <b data-toggle="tooltip" title="*apenas em Portugal Continental">Envios grátis para encomendas superiores a 75,00€ </b>
				            <div class="hidden-md hidden-lg">*apenas em Portugal Continental</div>
				        </p>
				        <p>
				            <i class="fas fa-ship"></i> <b data-toggle="tooltip" title="*Enviar email para geral@garageandstage.com">Para Açores e Madeira contactar a nossa loja</b>
				            <div class="hidden-md hidden-lg">*Enviar email para geral@garageandstage.com</div>
				        </p>
				        <p>
				            <i class="fa fa-calendar-alt"></i> <b data-toggle="tooltip" title="A garantia de todos os produtos comprados em nossa loja online é de 24 meses.">24 meses de garantia</b>
				            <div class="hidden-md hidden-lg">A garantia de todos os produtos comprados em nossa loja online é de 24 meses.</div>
				        </p>
				        <p>
				            <i class="fa fa-exchange-alt"></i> <b data-toggle="tooltip" title="Você pode devolver os artigos comprados no prazo de 14 dias. Os produtos devem estar em condições normais e na embalagem original do fábrica.">Trocas e devoluções </a> - <a href="p22-trocas-e-devolucoes-pt"> Ver Condições</a></b>
				            <div class="hidden-md hidden-lg">Você pode devolver os artigos comprados no prazo de 14 dias. Os produtos devem estar em condições normais e na embalagem original do fábrica.</div>
				        </p>

		      		</div>
		    	</div>
		  	</div>
		  	<div class="panel panel-default sidebar-prod">
				<div class="panel-heading" role="tab" id="heading-payment">
		      		<h4 class="panel-title">
		        		<a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse-payment" aria-expanded="false" aria-controls="collapse-payment">
		          			<i class="fa fa-credit-card"></i> Opções de Pagamento
		        		</a>
		      		</h4>
		    	</div>
		    	<div id="collapse-payment" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-payment">
		      		<div class="panel-body" style="background-color: whitesmoke">
				    	<p>Referência Multibanco</p>
				    	<p>Transferência Bancária</p>
		      		</div>
		    	</div>
		  	</div>
		</div>';*/

	$return .= '</div>';
	$return .= '<div class="pb-right-column col-xs-12 col-sm-12  col-md-1"></div>';

	$return .= '<div class="pb-center-column col-xs-12 col-sm-12 col-md-5">
	<div class="row ">

	<div class="col-sm-12">
	<h1 itemprop="name" class="titulo-prod">' . rtrim($prods['prod_nome'], '-') . '</h1>';
	// if ($prods['Ref_Ean'] != '') $return .= '<h5 style="margin-top:0"><strong>EAN '.$prods['Ref_Ean'].'</strong></h5>';

	$return .= '<div class="inputs">';

	$filtros2 = filtros_lista_produto($prods['prod_id'], $prods['fam_id']);
	if($filtros2)
	{
		$return .= '<div class="descricao">';
		$return .= $filtros2;
		$return .= '</div>';
	}

	/* if (strip_html_tags($prods['prod_descricao']) != '')
	{

		$return .= '
		<div class="descricao">
		<p>'.nl2br(strip_html_tags_fp($prods['prod_descricao'])) . '</p>
		</div>';
	} */

	$return .= '</div></div></div><div class="clear"></div>';
	$return .= '<div class="box-info-product">';

	$tem_qtt=0;
	/*if (($precos['STOCK'] > 0 && $prods['prod_precos']['PVP'] > 0 && $prods['prod_carrinho'] == 1))
	{*/
		$return .= '<div class="content_prices clearfix">';

		$return .= '<div class="price" id="pricechange">';


		if ($prods['prod_precos']['PROMOCAO'] == 1 && $prods['prod_precos']['PRECO_ANTIGO'] > 0 && $prods['prod_precos']['PRECO_ANTIGO'] > $prods['prod_precos']['PVP'])
		{
			$return .= '<div class="tag tag-promocao" style="font-size:16px;line-height:28px">';
			$return .= 'Antes: '.numberformat($prods['prod_precos']['PRECO_ANTIGO']).'<br>';
			$return .= '</div>';
		}
		/* elseif ($prods['prod_precos']['PROMOCAO'] == 2 && $prods['prod_precos']['PRECO_ANTIGO'] > 0 && $prods['prod_precos']['PRECO_ANTIGO'] > $prods['prod_precos']['PVP'])
		{
			$return .= '<div class="tag tag-promocao" style="font-size:16px;line-height:28px">';
			$return .= '<span style="text-decoration:line-through;;color:#FF0000">'.numberformat($prods['prod_precos']['PRECO_ANTIGO']).'</span><br>';
			$return .= '</div>';
		}	 */

/*
		if($GLOBALS['admin_id'] != 0)
		{
			$return .= 'PC='.$prods['prod_precos']['PC'].'<br>';
			$return .= 'GANHO='.($prods['prod_precos']['PVP']-$prods['prod_precos']['PC']).'<br>';
			$return .= 'UDTIME='.$prods['prod_precos']['UDTIME'].'<br>';
			$return .= 'Fornecedor='.$prods['prod_precos']['fornecedor_importacao'].'<br>';

		}*/
		//$return .= '<img width="150" border="0" src="layout/' . PROJETO . '/images/on4tech-balloon.svg" alt="...">';

		$return .= '<p class="our_price_display" itemtype="http://schema.org/Offer" itemscope="" itemprop="offers">';
		if($prods['prod_precos']['PVP'] > 0)
		{
			$pvp=$prods['prod_precos']['PVP'];
			$iva=intval($prods['prod_precos']['IVA']);

			if($prods['prod_precos']['TEM_IVA'] == 0 && $pvp)
			{
				$return .= number_format($pvp,2,',','.').' &euro;';
				if($iva)$return .=' acresce IVA à taxa legal em vigor';
				//if($iva)$return .=' acresce IVA à taxa ('.$iva.'%)';
			}
			else
			{
				if($pvp) $return .= number_format($pvp,2,',','.').' &euro;';
				if($iva)$return .=' <span style="font-size:10px">inclui IVA à taxa legal em vigor</span>';
				//if($iva)$return .=' <span style="font-size:10px">inclui IVA à taxa ('.$iva.'%)</span>';
			}
		}

		$return .= '</p></div>';

		$return .= '</div>';

		/*
		if(($precos['STOCK'] > 0 || $PODE_ENCOMENDAR == 1)&& $prods['prod_precos']['PVP'] > 0 && $prods['prod_carrinho'] == 1)
		{
			if($tem_filtros) $return .= $filtros;
			if(isset($_GET['sel']))
			{
				$return .= '<script>
				function optionExists(val) { return $("select.opcoesprod option[value=\"" + val + "\"]").length !== 0;}
				$(function() {

					if(optionExists("'.strip_html_tags($_GET['sel']).'"))
					{
						$("select.opcoesprod").val("'.strip_html_tags($_GET['sel']).'").trigger(\'change\');
						filtros_update();
					}
					});</script>';
			}
		}
		*/

		$garantia=extensao_garantia_prod($prods['prod_id'], $prods['prod_precos']['PVP']);
		if(!empty($garantia))
		{
			$return .= '<div class="clear"></div><div class="blocos_escolha"><h3 style="font-size:16px">Extensão de Garantia</h3><div>';
			$return .= '<div class="cont" style="padding-bottom:5px"><div class="prdprice_n" style="font-size:11px;text-align:left"><label class="lbl_radio" for="prod_garantia" style="width:auto;padding:0;padding-left:25px;text-align:left">Sem Garantia Extra<input type="radio" name="prod_garantia" id="prod_garantia" value="0" checked="checked" /></label></div><div class="clear"></div></div>';
			$return .= '<div class="clear"></div>';

			for($a=0; $a<migration_count($garantia); $a++)
			{
				$return .= '<div class="cont"><div class="prdprice_n floatleft"><label class="lbl_radio" for="prod_garantia_'.$garantia[$a]['id'].'" style="width:auto;padding:0;padding-left:25px">Garantia Extra de '.$garantia[$a]['anos'].($garantia[$a]['anos'] > 1 ? ' anos' : ' ano' ).'&nbsp; '.($garantia[$a]['info'] != '' ? '<i class="fa fa-info-circle tooltip" title="'.htmlentities($garantia[$a]['info']).'" aria-hidden="true" style="opacity:0.8"></i>' : '').' <input type="radio" name="prod_garantia" id="prod_garantia_'.$garantia[$a]['id'].'" value="'.$garantia[$a]['id'].'" /></label>
				<span class="termos"><a href="'.$garantia[$a]['termos'].'" target="_blank"><u>'.getLinguas('key_termos',$GLOBALS['site_lang']).'</u></a></span><div class="clear"></div>
				</div>';

				$return .= '<div class="prdprice_n floatright" >';
				$return .= ($garantia[$a]['promo_ativo'] == 1 ? '<span style="text-decoration: line-through; font-size:11px;color:#333333">'.numberformat($garantia[$a]['valor_antigo']).'</span>&nbsp; <span style="font-size:12px">'.($garantia[$a]['valor'] > 0 ? 'Agora: ' : '').'</span>&nbsp;' : '&nbsp; ').''.($garantia[$a]['valor'] > 0 ? '+ '.numberformat($garantia[$a]['valor']) : 'Gratuíto');
				$return .= '</div><div class="clear"></div></div><div class="clear"></div>';
			}
			$return .='</div>';
			$return .='</div>';
		}
		$portes=multi_portes_prod($prods['prod_id'], $prods['prod_precos']['PVP']);
		if(!empty($portes))
		{
			$return .= '<div class="clear"></div><div class="blocos_escolha"><h3 style="font-size:16px;">Entrega</h3><div>';

			$return .= '<div class="clear"></div>';

			for($a=0; $a<migration_count($portes); $a++)
			{
				$return .= '<div class="cont"><div class="prdprice_n floatleft" style="font-size:11px;text-align:left"><label class="lbl_radio" for="prod_porte_'.$portes[$a]['id'].'" style="width:auto;padding:0;padding-left:25px">'.$portes[$a]['titulo'].'&nbsp; '.($portes[$a]['info'] != '' ? '<i class="fa fa-info-circle tooltip" title="'.htmlentities($portes[$a]['info']).'" aria-hidden="true" style="opacity:0.8"></i>' : '').'  <input type="radio" name="prod_porte" id="prod_porte_'.$portes[$a]['id'].'" value="'.$portes[$a]['id'].'" /></label>
				<span class="termos"><a href="'.$garantia[$a]['termos'].'" target="_blank"><u>'.getLinguas('key_termos',$GLOBALS['site_lang']).'</u></a></span><div class="clear"></div>
				</div>';
				$return .= '<div class="prdprice_n floatright">';
				$return .= ($portes[$a]['promo_ativo'] == 1 ? '<span style="text-decoration: line-through; font-size:11px;color:#333333">'.numberformat($portes[$a]['valor_antigo']).'</span>&nbsp; <span style="font-size:12px">'.($portes[$a]['valor'] > 0 ? 'Agora: ' : '').'</span>&nbsp;' : '&nbsp; ').''.($portes[$a]['valor'] > 0 ? '+ '.numberformat($portes[$a]['valor']) : 'Gratuíto');
				$return .= '</div><div class="clear"></div></div>';
			}

			$return .='</div></div>';
		}



		$return .= '<div class="product_attributes clearfix">';

		if(($precos['STOCK'] > 0 || $PODE_ENCOMENDAR == 1) && $prods['prod_precos']['PVP'] > 0 && $prods['prod_carrinho'] == 1)
		{
			$return .= '<p id="quantity_wanted_p">
			<label>'.getLinguas('key_quantidade',$GLOBALS['site_lang']).':</label>
			<input type="text" value="1" class="text" id="quantity_wanted" name="qty" style="border: 1px solid rgb(189, 194, 201);">
			<a class="btn btn-default button-minus product_quantity_down" data-field-qty="qty" href="#">
			<span>
			<i class="fa fa-minus"></i>
			</span>
			</a>
			<a class="btn btn-default button-plus product_quantity_up" data-field-qty="qty" href="">
			<span>
			<i class="fa fa-plus"></i>
			</span>
			</a>
			<span class="clearfix"></span>
			</p>';
		 }

	//}

		$stock_txt='';

		if($precos['STOCK'] >= 3) $stock_txt='<span class="disponivel" title="Disponibilidade Total" > Temos em Stock</span>';
		elseif($precos['STOCK'] == 2) $stock_txt='<span class="limitado" title="Disponibilidade Reduzida"> Stock Reduzido</span>';
		elseif($precos['STOCK'] == 1) $stock_txt='<span class="porencomenda" title="Disponivel por Encomenda"> Por Encomenda</span>';
		else $stock_txt='<span class="esgotado" title="Disponivel Brevemente"> Disponivel Brevemente</span>';

		// if($precos['STOCK'] >= 1) $stock_txt='<span class="limitado">Stock <img src="layout/'.PROJETO.'/images/status_away.png" /></span>';
		// elseif($precos['STOCK'] == 1) $stock_txt='<span class="limitado">Stock <img src="layout/'.PROJETO.'/images/status_away.png" /></span>';
		// else if($precos['STOCK'] > 1) $stock_txt='<span class="disponivel">Stock <img src="layout/'.PROJETO.'/images/status.png" /></span>';
		// else $stock_txt='<span class="esgotado">Stock <img src="layout/'.PROJETO.'/images/status_busy.png" /></span>';


		$wish=''; $res=0;
		if($dados_cliente)
		{
			$cli_id=$dados_cliente['cli_id'];
			if(isProductInWishList($prods['prod_id'], $cli_id, $_SESSION['CLIENTE_ID_TEMP'])) $res=1;
			else $res=0;
		}
		elseif($_SESSION['CLIENTE_ID_TEMP'] != '')
		{
			if(isProductInWishList($prods['prod_id'], 0, $_SESSION['CLIENTE_ID_TEMP'])) $res=1;
			else $res=0;
		}

		if($res == 1) $wish='<a class="icon-coracao produtowl'.$prods['prod_id'].'" href="#" onclick="removeProductWishList(\''.$prods['prod_id'].'\', 0);return false;"><span title="'.getLinguas('key_wishlist_rem').'"><i class="fas fa-star" aria-hidden="true"></i>'.getLinguas('key_wishlist_rem').'</span></a>';
		else $wish='<a class="icon-coracao produtowl'.$prods['prod_id'].'" href="#" onclick="addProductWishList(\''.$prods['prod_id'].'\');return false;"><span title="'.getLinguas('key_wishlist_add').'"><i class="far fa-star" aria-hidden="true"></i>'.getLinguas('key_wishlist_add').'</span></a>';

		$return .= '</div>';




		$return .= '<div class="box-cart-bottom">';



		$return .= '<div class="buttons_bottom_block no-print" id="add_to_cart">';
		$return .= $wish;
		$return .= '<div class="clear"></div>';
		$return .= $stock_txt;
		$return .= '<div class="clear"></div>';

		if((($precos['STOCK'] == 0  || $precos['STOCK'] == 1) && $PODE_ENCOMENDAR == 1) && $prods['prod_precos']['PVP'] > 0 && $prods['prod_carrinho'] == 1)
		{
			$return .= '<button  class="btn btn-default ajax_add_to_cart_product_button fp_comprar" onclick="adicionarCarrinhoProdutoOpcoes('.$prods['prod_id'].',$(\'#quantity_wanted\').val());" type="button"><span>'.getLinguas('key_comprar').'</span></button>';
			$return .= '<br> <br> <button class="fp_comprar_esgotado fancy_stock" href="'.$GLOBALS['site_http_ajax_url'].'setNotificacaoProduto.php?idprod='.$prods['prod_id'].'">Alerta de Stock</button>';
		}
		elseif($precos['STOCK'] > 0 && $prods['prod_precos']['PVP'] > 0 && $prods['prod_carrinho'] == 1) $return .= '<button  class="btn btn-default ajax_add_to_cart_product_button fp_comprar" onclick="adicionarCarrinhoProdutoOpcoes('.$prods['prod_id'].',$(\'#quantity_wanted\').val());" type="button"><span>'.getLinguas('key_comprar').'</span></button>';
		else $return .= '<button class="fp_comprar_esgotado fancy_stock" href="'.$GLOBALS['site_http_ajax_url'].'setNotificacaoProduto.php?idprod='.$prods['prod_id'].'">Alerta de Stock</button>';

		$return .= '<div class="clear"></div>
		</div>';


		$return .= '
		<div class="clearfix"></div>
		<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
			<div class="panel panel-default sidebar-prod">
		    	<div class="panel-heading" role="tab" id="heading-vantages">
		      		<h4 class="panel-title">
		          		<i class="fa fa-check-circle"></i> As nossas vantagens
		      		</h4>
		    	</div>
		    	<div id="collapse-vantages" class="panel-collapse" aria-labelledby="heading-vantages">
		      		<div class="panel-body" style="background-color: whitesmoke">
		      			<p>
				            <i class="fa fa-truck"></i> <b data-toggle="tooltip" title="*apenas em Portugal Continental">Envios grátis para encomendas superiores a 75,00€ </b>
				            <div class="hidden-md hidden-lg">*apenas em Portugal Continental</div>
				        </p>
				        <p>
				            <i class="fas fa-ship"></i> <b data-toggle="tooltip" title="*Enviar email para geral@garageandstage.com">Para Açores e Madeira contactar a nossa loja</b>
				            <div class="hidden-md hidden-lg">*Enviar email para geral@garageandstage.com</div>
				        </p>
				        <p>
				            <i class="fa fa-calendar-alt"></i> <b data-toggle="tooltip" title="A garantia de todos os produtos comprados em nossa loja online é de 24 meses.">24 meses de garantia</b>
				            <div class="hidden-md hidden-lg">A garantia de todos os produtos comprados em nossa loja online é de 24 meses.</div>
				        </p>
				        <p>
				            <i class="fa fa-exchange-alt"></i> <b data-toggle="tooltip" title="Você pode devolver os artigos comprados no prazo de 14 dias. Os produtos devem estar em condições normais e na embalagem original do fábrica.">Trocas e devoluções </a> - <a href="p22-trocas-e-devolucoes-pt"> Ver Condições</a></b>
				            <div class="hidden-md hidden-lg">Você pode devolver os artigos comprados no prazo de 14 dias. Os produtos devem estar em condições normais e na embalagem original do fábrica.</div>
				        </p>

		      		</div>
		    	</div>
		  	</div>
		  	<div class="panel panel-default sidebar-prod">
				<div class="panel-heading" role="tab" id="heading-payment">
		      		<h4 class="panel-title">
		          		<i class="fa fa-credit-card"></i> Opções de Pagamento
		      		</h4>
		    	</div>
		    	<div id="collapse-payment" class="panel-collapse" role="tabpanel" aria-labelledby="heading-payment">
		      		<div class="panel-body" style="background-color: whitesmoke">
				    	<p>Referência Multibanco</p>
				    	<p>Transferência Bancária</p>
		      		</div>
		    	</div>
		  	</div>
		</div>';

		/*$return .= '<img  border="0" src="layout/' . PROJETO . '/images/entregas.svg" alt="entregas">';*/

		//$return .= '<object id="entregas" type="image/svg+xml" data="layout/' . PROJETO . '/images/entregas.svg">Your browser does not support SVG</object>';

		/*$return .= '<style>.BackgroundImage {
		        background: url("layout/' . PROJETO . '/images/entregas.svg") no-repeat scroll left top;
		        width: 241px;
		        height: 29px;
		}</style>
		<div class="BackgroundImage"></div>';*/


		//if($precos['STOCK'] > 1)$return .= '<br><div style="font-size:10px">Tudo faremos para que o produto chegue até si no dia seguinte à compra, se comprar até às 14:00 produtos em stock e por multibanco. Contudo somos alheios a problemas com transportes e eventuais erros de informação de stock.</div>';


		$return .= '<div class="clear"></div></div>';

		$tem_qtt=1;


    $return .= '</div><div class="clear"></div>';
	$return .= '</div>';


	$return .= '</div>';


	$descricao_verifica = strip_html_tags($prods['prod_descricao']);
	$detalhe_verifica = strip_html_tags($prods['prod_como_funciona']);
	$ficha_verifica = strip_html_tags($prods['prod_envio']);
	$prod_video = $prods['prod_video'];
	$script=str_replace(array('http://youtu.be/', 'https://youtu.be/', 'http://www.youtube.com/watch?v=', 'https://www.youtube.com/watch?v='), '//www.youtube.com/embed/',$prod_video);
	// $prod_campanhas = $prods['prod_video'];

	if($descricao_verifica !='' || $detalhe_verifica != '' || $ficha_verifica != '' || $prod_video != '')
	{

		$prod_descricao2=strip_html_tags_fp($prods['prod_descricao2']);
		$prod_descricao2=str_replace("\n\n","<br><br>",$prod_descricao2);
		$prod_descricao2=str_replace("\n","<br>\n» ",$prod_descricao2);


		$return .= '<div class="horizontalTab">
		<ul class="resp-tabs-list">
		'.($descricao_verifica!='' ? '<li>'.getLinguas('txt_descricao',$GLOBALS['site_lang']).'</li>' : '').'
		'.($detalhe_verifica!='' ? '<li>'.getLinguas('key_detalhes',$GLOBALS['site_lang']).'</li>' : '').'
		'.($ficha_verifica!='' ? '<li>'.getLinguas('key_ficha_tecnica',$GLOBALS['site_lang']).'</li>' : '').'
		'.($prods['prod_ee'] != '' || $prods['prod_ue'] != '' || $prods['prod_dt'] != '' ? '<li>'.getLinguas('key_outros_fxs',$GLOBALS['site_lang']).'</li>' : '').'
		'.($prod_video != '' ? '<li>'.getLinguas('key_video',$GLOBALS['site_lang']).'</li>' : '').'
		'.($prod_video != '' ? '<li>'.getLinguas('key_video',$GLOBALS['site_lang']).'</li>' : '').'
		</ul>
		<div class="resp-tabs-container">

		'.($descricao_verifica!='' ? '<div><p>'.$prod_descricao2.'</p></div>' : '').'
		'.($detalhe_verifica!='' ? '<div><p>'.str_replace('´´','"',str_replace('|','<br>',str_replace('. ','.<br>',$prods['prod_como_funciona']))).'</p></div>' : '').'
		'.($ficha_verifica!='' ? '<div><p>'.$prods['prod_envio'].'</p></div>' : '').'
		'.($prods['prod_ee'] != '' || $prods['prod_ue'] != ''  || $prods['prod_dt'] != '' ? '<div><p>' : '').'
		'.($prods['prod_ee'] != '' ? '<a style="color:#666;text-decoration:none;text-transform:uppercase;font-weight:bold" href="'.$prods['prod_ee'].'" target="_blank">&#9658;&nbsp;&nbsp;'.getLinguas('key_etiqueta_energ',$GLOBALS['site_lang']).'</a><br>' : '').'
		'.($prods['prod_ue'] != '' ? '<a style="color:#666;text-decoration:none;text-transform:uppercase;font-weight:bold" href="'.$prods['prod_ue'].'" target="_blank">&#9658;&nbsp;&nbsp;'.getLinguas('key_fx_produto_ue',$GLOBALS['site_lang']).'</a><br>' : '').'
		'.($prods['prod_dt'] != '' ? '<a style="color:#666;text-decoration:none;text-transform:uppercase;font-weight:bold" href="'.$prods['prod_dt'].'" target="_blank">&#9658;&nbsp;&nbsp;'.getLinguas('key_desenho_tecnico',$GLOBALS['site_lang']).'</a>' : '').'
		'.($prods['prod_ee'] != '' || $prods['prod_ue'] != '' || $prods['prod_dt'] != '' ? '</p></div>' : '').'
		'.($prod_video!='' ? '<div><p><iframe width="100%" height="450" src="'.$script.'" frameborder="0" allowfullscreen></iframe></p></div>' : '').'

		</div>';
	}





	$produtosrelacionados=hasProdutosRelacionados($_GET['prod_id']);
	if ($produtosrelacionados > 0)
	{
		$return .= '<div class="relacionados_wp col-md-12"><div class="titulo_a">'.getLinguas('txt_relacionados',$GLOBALS['site_lang']).'</div>';
		$return .= '<div class="clear"></div>';
		$return .= bloco_catalogo_fp() . '</div>';
	}

    return $return;
}

function getProdutosAlternativos($id_marca, $prod_id=0)
{
    global $DB_host,$DB_user,$DB_pass, $DB_name;

    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new DataObj;

    $result='';
// produtos_alternativos
    $sql='
			SELECT
				ID AS idprod
			FROM
				products
			WHERE
				ID_ORG=' . $id_marca . '
				AND ID<>' . $prod_id . '
			ORDER BY RAND()
			LIMIT 50

		';
    // echo $sql;
    $rs->db_open($db_link, $GLOBALS['DB_name'], $sql);

    if (!$rs->EOF()) {
        $i=0;
        $z=0;

        while (!$rs->EOF()) {
            $i++;
            $prod_id=$rs->db_data['idprod'];
            $prods=get_produtc_info($prod_id);
            if ($prods && !substr_count($prods['prd_imgm_new'], 'no_photo') && $z <= 3) {
                $result .= '<li>' . mostra_bloco_simples($prods) . '</li>';

                $z++;
            }
            $rs->db_next();
        }


    }
    $rs->db_close();
    return $result;
}

function getProdutosColecao($id_marca, $prod_id)
{
    global $DB_host,$DB_user,$DB_pass, $DB_name;

    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new DataObj;

    $result='';
// produtos_alternativos
    $sql='
			SELECT
				ID_Prod2 AS idprod
			FROM
				produtos_alternativos
			WHERE
				ID_Prod=' . $prod_id . '
				AND ID_Prod2<>' . $prod_id . '
			GROUP BY
				ID_Prod2

		';
    // echo $sql;
    $rs->db_open($db_link, $GLOBALS['DB_name'], $sql);

    if (!$rs->EOF()) {
        $i=0;
        $z=0;

        while (!$rs->EOF()) {
            $i++;
            $prod_id=$rs->db_data['idprod'];
            $prods=get_produtc_info($prod_id);
            if ($prods) {
                $result .= '<li>' . mostra_bloco_simples($prods) . '</li>';
            }
            $rs->db_next();
        }

        // $result.='<div class="clear"></div>';

    }
    $rs->db_close();
    return $result;
}

function getProdutosRelacionados2($prod_id)
{
    global $DB_host,$DB_user,$DB_pass, $DB_name;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new DataObj;
    // $prods=get_produtc_info($prod_id);
    // $idfam=$prods['fam_id'];

    $result='';
    $sql='
			SELECT
				ID_Prod2 AS idprod
			FROM
				produtos_opcoes
			WHERE
				ID_Prod=' . $prod_id . '
				AND ID_Prod2<>' . $prod_id . '
			GROUP BY
				ID_Prod2

		';
    // echo $sql;
    $rs->db_open($db_link, $GLOBALS['DB_name'], $sql);

    if (!$rs->EOF()) {
        $i=0;
        $z=0;

        while (!$rs->EOF()) {
            $i++;
            $prod_id=$rs->db_data['idprod'];
            $prods=get_produtc_info($prod_id);
            if ($prods) {
                $result .= '<li>' . mostra_bloco_simples($prods) . '</li>';
            }
            $rs->db_next();
        }

        // $result.='<div class="clear"></div>';

    }
    $rs->db_close();


    return $result;
}

function filtros_lista_produto2($prod_id=0, $fam_id=0)
{
    global $DB_host,$DB_user,$DB_pass, $DB_name, $site_lang;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $obj2=new DataObj;
    $cores=new DataObj;
    $filtros=array();
    $return='';
    $sql2='
			SELECT
				fp.cat_id, fp.valor_id, fp.filtro_area
			FROM
				filters_products fp
			WHERE
				prod_id=' . $prod_id . '
				AND fp.filtros_rel2 <> ""
				AND fp.filtro_active=1
				AND  (fp.filtro_area=0)
			GROUP BY
				fp.valor_id, fp.cat_id
			ORDER BY
				fp.valor_id DESC
			';

    $obj2->db_open($db_link, $DB_name, $sql2);
    $a=0;
    while (!$obj2->EOF()) {
        $filtros[$obj2->db_data['cat_id']][]=$obj2->db_data['valor_id'];

        $obj2->db_next();
    }
    $obj2->db_close();

    foreach ($filtros as $key => $value) {
        $cat=buscacategoriaTipoeNome($key);
        $category_type=buscacategoriaTipofiltros($key);

        $return .= '<div class="spacing"><span class="car">' . $cat['category_name'] . ': </span>';

        for ($a=0; $a < migration_count($value); $a++) {
            $nm_value=buscavalorfiltros_arr($value[$a]);
            $return .= '<span class="car2">' . $nm_value['values_name'] . '</span>';
        }

        $return .= '</div>';
    }

    return $return;
}

function filtros_lista_produto3($prod_id=0, $fam_id=0)
{
    global $DB_host,$DB_user,$DB_pass, $DB_name, $site_lang;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $obj2=new DataObj;
    $cores=new DataObj;
    $filtros=array();
    $return='';
    $sql2='
			SELECT
				fp.cat_id, fp.valor_id, fp.filtro_area
			FROM
				filters_products fp
			WHERE
				prod_id=' . $prod_id . '
				AND fp.filtros_rel2 <> ""
				AND fp.filtro_active=1
				AND  (fp.filtro_area=2 OR fp.filtro_area=1)
			GROUP BY
				fp.valor_id, fp.cat_id
			ORDER BY
				fp.valor_id DESC
			';
    $obj2->db_open($db_link, $DB_name, $sql2);
    $a=0;
    while (!$obj2->EOF()) {
        $filtros[$obj2->db_data['cat_id']][]=$obj2->db_data['valor_id'];

        $obj2->db_next();
    }
    $obj2->db_close();

    foreach ($filtros as $key => $value) {
        $cat=buscacategoriaTipoeNome($key);
        $category_type=buscacategoriaTipofiltros($key);

        // $return .= '<div class="spacing"><span class="car">'.$cat['category_name'].': </span>';

        for ($a=0; $a < migration_count($value); $a++) {
            $nm_value=buscavalorfiltros_arr($value[$a]);
            $return .= ', ' . $nm_value['values_name'] . '';
        }


    }

    return $return;
}