<?php
require_once __DIR__.'/../core/migration_product_originals.php'; // Product originals 20261024
if(isset($_SERVER['SCRIPT_FILENAME']) && $_SERVER['SCRIPT_FILENAME'] == __FILE__ ) exit();

function promos_familias()
{
	$db_link=db_opendb_conection($GLOBALS['DB_host'],$GLOBALS['DB_user'],$GLOBALS['DB_pass']);
	$rs=new DataObj; $rs2=new DataObj; $rs3=new DataObj;

	$sql='
			SELECT P.ID, POL.Cabecalho as Ref,P.Peso,P.Carrinho, P.ID_Marca, P.Preco1, P.Destaque, PL.Cabecalho, PL.Texto1, PL.Texto2, PL.Texto3, PL.Texto4,PL.Cabecalho_Texto5,PL.Texto5, PL.Cor, PL.Tamanho
			FROM products AS P
			INNER JOIN products_lang AS PL ON PL.ID_PAI=P.ID
			INNER JOIN products_objs as PO ON PO.obj_type_id=P.ID
			INNER JOIN products_objs_lang as POL ON POL.ID_PAI=PO.obj_id
			WHERE
				PO.obj_promo > 0
				AND	PO.obj_promo != PO.obj_pvp
				AND	PO.obj_promo_ativo=1
				AND	PO.obj_ativo=1
				AND PL.Lang="'.$GLOBALS['site_lang'].'"
				AND POL.Lang="'.$GLOBALS['site_lang'].'"
			ORDER by P.Ordem As
		';
	$rs2->db_open($db_link,$GLOBALS['DB_name'],$sql_subFam);
}

function encontraFamiliasRecursiva_x($id_org)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new Dataobj;
	$pai=$id_org;

	$arvore[]=$id_org;
	while($pai > 0)
	{
		$id_org=$pai;
		$sql="SELECT ID_ORG FROM products_families WHERE ID=$pai";
		$rs->db_open($db_link,$DB_name,$sql);
		$arvore[]=$pai=$rs->db_data["ID_ORG"];
		$rs->db_close();
	}
	return array_values(array_filter(array_reverse($arvore)));
}

function products_objs_fam($fam_id=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$key_apagar,$m_resumo,$from,$n_enc, $enc, $shop,$site_http_url,$key_minishop_products,$site_lang,$site_http_ajax_url;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj; $rs2=new DataObj;
	$prods=get_produtc_info(0, '', 0, $fam_id);
	$return='';
	if($prods!==NULL)
	{
		$url=str_replace($site_http_url,'',seo('pages.php?page_id='.$GLOBALS['products_page_id'], $prods['prod_id'], 2));
		$return .='<div style="float:left;width:300px;cursor:pointer" onclick="window.open(\''.$url.'\',\'_self\')"><div class="produto_wrapper2" style="background:#FFF;padding:10px;height:100%">';
		$return .='<table border="0" cellpadding="0" cellspacing="0" width="100%">';
		$return .='<tr>';
		$return .='<td align="center" rowspan="2" width="150" height="120"><div class="figura"><img src="'.$prods['prd_imgm_new'].'" alt="" /></div></td>';
		$return .='<td style="padding:0 5px;">';
		$return .='<div class="titulo" style="font-size:12px;font-weight:bold !important;word-break:break-all">'.$prods['prod_nome'].'</div>';
		$return .='<div class="subtitulo" style="font-size:12px">'.$prods['prod_subtitulo'].'</div>';
		$return .='<div class="referencia" style="font-size:12px">'.$prods['prod_precos']['Modelo'].'</div>';
		$return .='</td>';
		$return .='</tr>';
		$return .='<tr>';
		$return .='<td>';
		$return .='<div width="60" class="preco">'.numberformat($prods['prod_precos']['PVP']).'</div>';
		$return .='</td>';
		$return .='</tr>';
		$return .='</table>';
		$return .='</div></div>';
	}
	return $return;
}
function produto_recomendacao()
{
	$m_nome=$_POST['m_nome'];
	$m_email=$_POST['m_email'];
	$m_nome2=$_POST['m_nome2'];
	$m_email2=$_POST['m_email2'];
	$recomendar=$_POST['recomendar'];
	if($m_nome && $m_email && $m_nome2 && $m_email2 && $recomendar)
	{
		$body=array
		(
			'[name]' => $m_nome,
			'[name2]' => $m_nome2,
			'[produto]' => $recomendar
		);
		$message=template_email($GLOBALS['template_recomedacao_prod'], $body);
		if(send_email($m_email2, $message['subject'], $message['body']))
		{
			show_alerta($msg,'msg');
		}
	}
}


function products_objs_show($prod_id=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$key_apagar,$m_resumo,$from,$n_enc, $enc, $shop,$site_http_url,$key_minishop_products,$site_lang,$site_http_ajax_url;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj; $rs2=new DataObj;
	$prods=get_produtc_info($prod_id);
	$return='';
	if($prods!==NULL)
	{
		$p_way=geraCatalogoRecursivo(intval($prods['fam_id']));
		$fam=get_family_info(intval($p_way[0]));
		// echo $fam['reparacoes'].' | '. $p_way[count($p_way)-1].' != '.intval($_GET['cat']).'<br>';
		$reparacoes=0;
		if(!empty($fam) && is_array($fam) && $fam['reparacoes'] == 1) $reparacoes=1;

		//obter a quantidade (caso exista)
		if(isset($_GET['opcoes']) && $_GET['opcoes']!='') $prod_add_opcoes=$_GET['opcoes']; else $prod_add_opcoes='';
		if(isset($_GET['opcoes_id']) && $_GET['opcoes_id']!='') $opcoes_id=$_GET['opcoes_id']; else $opcoes_id='';
		if(isset($_GET['garantia_add']) && $_GET['garantia_add'] > 0) $garantia_add=$_GET['garantia_add']; else $garantia_add=0;
		if(isset($_GET['porte_add']) && $_GET['porte_add'] > 0) $porte_add=$_GET['porte_add']; else $porte_add=0;
		if(isset($_GET['qtd']) && $_GET['qtd'] > 0) $quantidade=$_GET['qtd']; else $quantidade=1;


		$quantidade=verifica_qtd($prod_id, $quantidade);

		//adicionar o produto ao carro
		/* if($reparacoes == 1) $return .= '<script>$.get(\''.seo('pages.php?page_id='.$GLOBALS['cart_reparacoes_purchage_id']).'?prod_add_reparacoes='.$prods['prod_id'].'&prod_add_reparacoes_obj='.$prod_id.'&prod_add_reparacoes_qtd='.$quantidade.'&prod_add_reparacoes_opcoes='.$prod_add_opcoes.'&prod_combo_id='.$opcoes_id.'\').done(function(){$.get(\''.$site_http_ajax_url.'ajaxShop2.php?tipo=3\').done(function(resultado){var res=resultado.split("[spl]"); $(".itensnum2").html(res[0]);$(".itensvalue2").html(res[1]); if(res[2] > 0){$(\'#cart-bonus2\').show();}  $("#listProdsCart2").html(res[3]); });});</script>';
		else  */$return .= '<script>$.get(\''.seo('pages.php?page_id='.$GLOBALS['cart_purchage_id']).'?prod_add='.$prods['prod_id'].'&prod_add_obj='.$prod_id.'&prod_add_qtd='.$quantidade.'&prod_add_opcoes='.$prod_add_opcoes.'&prod_garantia_add='.$garantia_add.'&prod_porte_add='.$porte_add.'&prod_combo_id='.$opcoes_id.'\').done(function(){$.get(\''.$site_http_ajax_url.'ajaxShop.php?tipo=3\').done(function(resultado){var res=resultado.split("[spl]"); $(".itensnum").html(res[0]);$(".itensvalue").html(res[1]);$("#listProdsCart").html(res[2]); });});</script>';

		//percorrer o carrinho actual (sem o produto adicionado e calcular o preco)
		if($GLOBALS['n_enc'] > 0)
		{
			$i=1; $found=0;
			$portes_pagar=0;
			$total=0;
			while($i<=$GLOBALS['n_enc'] && $found==0)
			{
				$Preco=0;
				$Nome='';
				$total_desconto=0;
				$portes=0;
				$prod_id=$shop[$i][1];
				$qtd=$shop[$i][2];
				$tipo=$shop[$i][3];
				$chave=$shop[$i][4];
				$prod_obj=$shop[$i][5];
				$opcoes=$shop[$i][6];
				$opcoes_id=(isset($shop[$i][7]) ? $shop[$i][7] : 0);
				$info=get_produtc_info($prod_id);
				if($opcoes_id > 0) $info['prod_precos']=get_produtc_price_combo($prod_id, $opcoes_id);
				if($prods!==NULL)$total+=($info['prod_precos']['PVP'] * $qtd);
				$i++;
			}
		}


		$total += ($prods['prod_precos']['PVP'] * $quantidade);


		if(isset($_GET['opcoes_id']) && $_GET['opcoes_id'] > 0)  $prods['prod_precos']=get_produtc_price_combo($prods['prod_id'],  $_GET['opcoes_id']);

		$valor_portes_gratuitos=getPortesGratuitos();
		if($total>=$valor_portes_gratuitos)$faltam='Sem custos de envio!';
		else
		{
			$faltam=$valor_portes_gratuitos-$total;
			$faltam='Faltam '.numberformat($faltam).' para não ter custos de envio!';
		}
		$return .='<div class="background">';
		$return .='<div id="shoppopup" class="compraboxinner">';
		$return .= show_alerta('<span style="color:#000;font-size:13px">'.getLinguas('key_adicionado_carrinho',$GLOBALS['site_lang']).'</span>','msg'); $return .='<div class="closebutton" onclick="fecharPopupAdicionarProduto()" title="Clique para fechar a janela"></div>';
		$return .='<div class="c"></div>';
		$return .='<div class="produto_wrapper">';
		$return .='<table border="0" cellpadding="0" cellspacing="0" width="100%">';
		$return .='<tr>';
		$return .='<td width="50"><div class="figura"><img src="'.$prods['prd_imgm_cart'].'" alt=""></div></td>';
		$return .='<td style="padding:0 5px;">';
		$return .='<div class="titulo">'.((isset($prod_add_opcoes) && $prod_add_opcoes!='') ? $prods['prod_nome'].', '.$prod_add_opcoes : $prods['prod_nome']).'</div>';
		// $return .='<div class="subtitulo" style="font-size:10px">'.$prods['prod_subtitulo'].'</div>';
		// $return .='<div class="referencia">'.$prods['prod_precos']['Modelo'].'</div>';
		$return .='<div class="quantidade">'.getLinguas('key_quantidade',$GLOBALS['site_lang']).': '.$quantidade.'</div>';
		$return .='<div class="preco">'.numberformat($prods['prod_precos']['PVP']*$quantidade, 1).'</div>';
		$return .='</td>';

		$return .='</tr>';
		$return .='</table>';
		$return .='</div>';
		$return .='<div class="butoes">';
		$return .='<div class="botaocontinuar" onclick="fecharPopupAdicionarProduto()">'.getLinguas('key_adicionar_continuar_comprar',$GLOBALS['site_lang']).'</div>';
		if($reparacoes == 1)$return .='<div class="botaofinalizar" onclick="javascript:window.open(\''.seo('pages.php?page_id='.$GLOBALS['cart_reparacoes_purchage_id']).'\',\'_top\')">'.getLinguas('key_finalizar_encomenda',$GLOBALS['site_lang']).'</div>';
		else $return .='<div class="botaofinalizar" onclick="javascript:window.open(\''.seo('pages.php?page_id='.$GLOBALS['cart_purchage_id']).'\',\'_top\')">'.getLinguas('key_finalizar_encomenda',$GLOBALS['site_lang']).'</div>';
		$return .='</div>';
		$return .='</div>';
		$return .='</div>';
	}
	return $return;
}

/*
function products_objs_show($prod_id=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$key_apagar,$m_resumo,$from,$n_enc, $enc, $shop,$site_http_url,$key_minishop_products,$site_lang,$site_http_ajax_url;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj; $rs2=new DataObj;
	$prods=get_produtc_info($prod_id);
	$return='';
	if($prods!==NULL)
	{
		//obter a quantidade (caso exista)
		if(isset($_GET['qtd']) && $_GET['qtd']>0)$quantidade=$_GET['qtd'];
		else $quantidade=1;

		$quantidade=verifica_qtd($prod_id, $quantidade);

		if(isset($_GET['opcoes']) && $_GET['opcoes']!='') $opcoes=clean_var($_GET['opcoes']);
		else $opcoes='';

		//adicionar o produto ao carro
		if(isset($_GET['opcoes']) && $_GET['opcoes']!='') $return .='<script>$.get(\''.seo('pages.php?page_id='.$GLOBALS['cart_page_id']).'?prod_add='.$prods['prod_id'].'&prod_add_obj='.$prod_id.'&prod_add_qtd='.$quantidade.'&prod_add_opcoes='.$opcoes.'\').done(function(){$.get(\''.$site_http_ajax_url.'ajaxShop.php?tipo=3\').done(function(resultado){var res=resultado.split("[spl]"); $(".itensnum").html("("+res[0]+")");$(".itensvalue").html(res[1]);});});</script>';
		else $return .='<script>$.get(\''.seo('pages.php?page_id='.$GLOBALS['cart_page_id']).'?prod_add='.$prods['prod_id'].'&prod_add_obj='.$prod_id.'&prod_add_qtd='.$quantidade.'\').done(function(){$.get(\''.$site_http_ajax_url.'ajaxShop.php?tipo=3\').done(function(resultado){var res=resultado.split("[spl]"); $(".itensnum").html("("+res[0]+")");$(".itensvalue").html(res[1]);});});</script>';

		//percorrer o carrinho actual (sem o produto adicionado e calcular o preco)
		if($GLOBALS['n_enc'] > 0)
		{
			$i=1; $found=0;
			$portes_pagar=0;
			$total=0;
			while($i<=$GLOBALS['n_enc'] && $found==0)
			{
				$Preco=0;
				$Nome='';
				$total_desconto=0;
				$portes=0;
				$prod_id=$shop[$i][1];
				$qtd=$shop[$i][2];
				$tipo=$shop[$i][3];
				$chave=$shop[$i][4];
				$prod_obj=$shop[$i][5];
				$opcoes2=$shop[$i][6];
				$info=get_produtc_info($prod_id);
				if($prods!==NULL)$total+=($info['prod_precos']['PVP'] * $qtd);
				$i++;
			}
		}
		$total += ($prods['prod_precos']['PVP'] * $quantidade);
		$valor_portes_gratuitos=getPortesGratuitos();
		if($total>=$valor_portes_gratuitos)$faltam='Sem custos de envio!';
		else
		{
			$faltam=$valor_portes_gratuitos-$total;
			$faltam='Faltam '.numberformat($faltam).' para não ter custos de envio!';
		}

		$return .='<div class="background">';
		$return .='<div id="shoppopup" class="compraboxinner">';
		$return .= show_alerta('<span style="color:#000;font-size:13px">'.getLinguas('key_adicionado_carrinho',$GLOBALS['site_lang']).'</span>','msg'); $return .='<div class="closebutton" onclick="fecharPopupAdicionarProduto()" title="Clique para fechar a janela"></div>';
		$return .='<div class="c"></div>';
		$return .='<div class="produto_wrapper">';

		$return .='<table border="0" cellpadding="0" cellspacing="0" width="100%">';
		$return .='<tr>';
		$return .='<td width="50"><div class="figura"><img src="'.$prods['prd_imgm_cart'].'" alt="" /></div></td>';
		$return .='<td style="padding:0 5px">';

		$return .='<div class="titulo">'.((isset($opcoes) && $opcoes!='') ? $prods['prod_nome'].', '.$opcoes : $prods['prod_nome']).'</div>';
		$return .='<div class="subtitulo">'.$prods['prod_subtitulo'].'</div>';

		if($prods['prod_precos']['STOCK'] > 0 && $prods['prod_precos']['STOCK'] < 3)
		{
			$return .= '<div><span class="limitado">STOCK LIMITADO</span>';
		}
		else if($prods['prod_precos']['STOCK'] >= 3)
		{
			$return .= '<div><span class="disponivel">PRODUTO DISPONÍVEL</span>';
		}
		else
		{
			$return .= '<div><span class="esgotado">PRODUTO ESGOTADO</span>';
		}

		//$return .='<div class="referencia">'.$prods['prod_precos']['Modelo'].'</div>';
		$return .='<div class="quantidade">'.getLinguas('key_quantidade',$GLOBALS['site_lang']).': '.$quantidade.' unidade</div>';
		$return .='</td>';
		$return .='<td width="100">';
		$return .='<div class="preco" style="font-size:18px;width:100px">'.numberformat($prods['prod_precos']['PVP']*$quantidade).'</div>';
		$return .='</td>';
		$return .='</tr>';
		$return .='</table>';
		$return .='</div>';

		$return .='<div class="butoes">';
		$return .='<div class="botaocontinuar" onclick="$.fancybox.close()">'.getLinguas('key_adicionar_continuar_comprar',$GLOBALS['site_lang']).'</div>&nbsp;';
		$return .='<div class="botaofinalizar" onclick="javascript:window.open(\''.seo('pages.php?page_id='.$GLOBALS['cart_purchage_id']).'\',\'_top\')">'.getLinguas('key_finalizar_encomenda',$GLOBALS['site_lang']).'</div>';
		$return .='</div>';

	$return .= '<div class="msg" style="text-align:center"><span style="color:#ccc;font-size:12px">Prazo de entrega de 2 a 4 dias úteis</span></div>';


		$return .='</div>';
		$return .='</div>';
		$return .='</div>';
		$return .='</div>';
		$return .='</div>';
	}
	return $return;
} */
function products_objs_info($obj_id=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$key_apagar,$m_resumo,$from;
	global $usememorytables;$mem='';if($usememorytables==1)$mem= '_m';

	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;$rs2=new DataObj;
	$sql="SELECT * FROM products_objs".$mem." inner join products_objs_lang on products_objs_lang.ID_PAI=products_objs.obj_id WHERE obj_type='products".$mem."' AND obj_id='".$obj_id."' and Lang='".$GLOBALS['site_lang']."' and obj_ativo=1 Order by obj_pvp ASC";
	$rs->db_open($db_link, $DB_name, $sql);
	if(!$rs->EOF())
	{
		$obj_id=$rs->db_data['obj_id'];
		$obj_nome=htmlentities_memo(stripslashes($rs->db_data['Cabecalho']));
		$obj_pvp=$rs->db_data['obj_pvp'];
		$obj_promo=$rs->db_data['obj_promo'];
		$obj_promo_ativo=$rs->db_data['obj_promo_ativo'];
	}
	$rs->db_close();
	return $obj_nome;
}
function shopfams()
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$m_http_url_images,$site_http_url,$tema,$site_lang,$template;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new Dataobj;$rs2=new Dataobj;
    $sql="Select * from products_families where visivel=1 and Download=1 order by Ordem asc limit 4";
    $hRes=$rs->db_open($db_link,$DB_name,$sql);
	$i=0;
	$uri=$_SERVER['REQUEST_URI'];
	$uri=str_replace($site_http_url, "", $uri);
	$right=0; $zindex=4;
	$return='';
    while(!$rs->EOF())
	{
		$i++;
	    $IDb=$rs->db_data['ID'];
		$URL_Link=str_replace($GLOBALS['site_http_url'],'',seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$IDb,$IDb,1));
		$Largura=$rs->db_data["Largura"];
		$templates_id=explode(';', $rs->db_data['template_id']);
	    $condicao="where ID_PAI=$IDb and lang='$site_lang'";
	    $rs2->db_open($db_link,$DB_name,"Select * from products_families_lang $condicao");
	    if(!$rs2->EOF())
		{
			$nomeb=htmlentities_memo(stripslashes($rs2->db_data['Cabecalho']));
			if($i==4){ $wd=';width:254px'; $b=2;}else{ $wd=''; $b='';}
			$id_pai=get_pai($_GET['cat']);
			$return .= '<div style="font-size:15px;font-weight:bold;color:#FFF;text-align:right;line-height:21px;cursor:pointer" onClick=\'window.open("'.$URL_Link.'","_top")\'>';
			$return .=  $nomeb;
			$return .=  '</div>';
		}
		$rs->db_next();
	}
    $rs->db_close();
	if($return) return '<div class="shop-fams"><div style="margin:20px;margin-top:45px">'.$return.'</div></div>';
	else return '';
}
function searchIntoBooleanMode($stringfind,$stringreplace,$string,$secondstring='')
{
	$stringbooleanmode='';
	$vec_words=explode($stringfind, $string);
	for ($i=0; $i < migration_count($vec_words); $i++)
	{
		if($i==0) $stringbooleanmode .= $stringreplace.$vec_words[$i].$secondstring;
		else $stringbooleanmode .= ' '.$stringreplace.$vec_words[$i].$secondstring;
	}
	return $stringbooleanmode;
}
function getMediaFamilia($ID)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;
	$rs->db_open($db_link,$DB_name, "Select * from products_families where ID=$ID order by Ordem Desc");
    if($rs)
    {
		$ID_Media=$rs->db_data["ID_Media"];
		if($ID_Media>0) return show_media($ID_Media);
    }
    $rs->db_close();
}
function catalogo_produtos($tipo='')
{
	// FUNÇÃO EM /LAYOUT/PROJECTO/CODE/CATALOGO.PHP
	bloco_catalogo();
}
function get_associados($ref='', $style='font-size:14px;line-height:16px', $txt=0)
{
	global $site_http_url,$site_http_ajax_url,$site_lang,$site_shell_url;
	$db_link=db_opendb_conection($GLOBALS['DB_host'],$GLOBALS['DB_user'],$GLOBALS['DB_pass']);

	$return='';
	$sql='SELECT
				PL.Cabecalho
			FROM products AS P
				INNER JOIN products_lang AS PL ON PL.ID_PAI=P.ID
			WHERE
				P.Ref_Ass="'.$ref.'"
				AND PL.Lang="'.$GLOBALS['site_lang'].'"
				AND Aproved_ass=1
			ORDER BY
				PL.Cabecalho Asc';

	$rs=new DataObj;
	$rs->db_open($db_link,$GLOBALS['DB_name'], $sql);
	if(!$rs->EOF())
	{
		if($txt==0) $return .= '<ul style="list-style-type:square;padding-left:20px">';
		while(!$rs->EOF())
		{

			if($txt==1) $return .= $rs->db_data['Cabecalho'].'<br />';
			else $return .= '<li style="'.$style.'">'.$rs->db_data['Cabecalho'].'</li>';
			$rs->db_next();
		}
		if($txt==0) $return .= '</ul>';
	}
	$rs->db_close();

	return $return;
}
function get_metodos_prod()
{
	global $site_http_url,$site_http_ajax_url,$site_lang,$site_shell_url,$DB_name;
	$db_link=db_opendb_conection($GLOBALS['DB_host'],$GLOBALS['DB_user'],$GLOBALS['DB_pass']);

	$rs_metodos=new DataObj;
	$sql='SELECT mp.*,mpl.Cabecalho,mpl.Texto1 FROM metodos_pagamento as mp inner join metodos_pagamento_lang as mpl on mp.ID=mpl.ID_PAI WHERE mpl.Lang="'.$GLOBALS['site_lang'].'" AND Visivel=1 order by mp.Tipo ASC';
	$rs_metodos->db_open($db_link,$DB_name,$sql);
	// $num=$rs_metodos->db_rows;
	$pos=0;
	while(!$rs_metodos->EOF())
	{
		$nome 	= $rs_metodos->db_data['Cabecalho'];
		$ID_metodo		= $rs_metodos->db_data['ID'];
		$Ext	 		= $rs_metodos->db_data['img_ext'];

		if($Ext!="")
		{
			$nome_metodo='<img src="files/metodos_pagamento/'.$ID_metodo.'_1.'.$Ext.'" alt="'.$nome.'" title="'.$nome.'" />';
		}
		else
		{
			$nome_metodo=$nome;
		}
		$return .= '<div class="row" style="background:#eaeaea;margin-bottom:2px"><div class="col-xs-3 text-center">'.$nome_metodo.'</div><div class="col-xs-8 text-left" style="vertical-align:middle;line-height:22px"><span>'.$nome.'</span></div></div>';
		$pos++;
		$rs_metodos->db_next();
	}
	$rs_metodos->db_close();


	return $return;
}
function filtros_ficha_produto__($prod_id=0, $fam_id=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$obj2=new DataObj; $filtros=array();$return='';
	$sql2='
			SELECT
				fp.cat_id, fp.valor_id, fp.filtro_area
			FROM
				filters_products fp
			WHERE
				(fp.fam_id1='.$fam_id.' OR fp.fam_id2='.$fam_id.')
				AND prod_id='.$prod_id.'
				AND fp.filtros_rel2 <> ""
				AND fp.filtro_active=1
				AND (fp.filtro_area=1 OR fp.filtro_area=2)
			GROUP BY
				fp.valor_id, fp.cat_id
			Order By
				fp.filtro_id asc
			';
	// echo $sql2;
	$obj2->db_open($db_link,$DB_name,$sql2);
	$a=0;
	while(!$obj2->EOF())
	{
		$filtros[$obj2->db_data['cat_id']][]=$obj2->db_data['valor_id'];

		$obj2->db_next();
	}
	$obj2->db_close();

	foreach($filtros as $key => $value)
	{
		$cat=buscacategoriaTipoeNome($key);

		$return .= '<div class="caract" style="margin-top:20px"><div style="float:right"><select name="opcoes[]" class="opcoesprod" datacatid="'.$key.'">';
		$return .= '<option value="">'.$cat['category_name'] .'</option>';
		for($a=0;$a<migration_count($value); $a++)
		{
			$nm_value=buscavalorfiltros($value[$a]);

			$return .= '<option value="'.$cat['category_name'].': '.$nm_value.'" data-catid="'.$key.'" data-valueid="'.$value[$a].'" data-prodid="'.$prod_id.'"';

			if($_GET['op'.$i] == $value[$a]){ $return .= ' selected'; $filtros_update=1; }

			$return .= '>'.$nm_value.'</option>';
		}
		$return .= '</select></div>';
		$return .= '<div style="float:right; min-width:100px;padding-top:3px;padding-right:30px;"><span style="text-transform:uppercase;color:#808080;font-size:11px">'.getLinguas('key_guiatama',$GLOBALS['site_lang']) . '</span></div>';
		$return .= '<div class="c"></div></div>';
	}
	if($filtros_update) $return .= '<script>filtros_update();</script>';
	return $return;
}
function buscavalorfiltrosx_arr($ID)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$dados=new DataObj;
	$sql="
			SELECT
				filters_values_lang.values_name, filters_values_lang.values_colorhex, filters_values.value_ext, filters_values.value_id
			FROM
				filters_values
				INNER JOIN filters_values_lang ON filters_values_lang.values_id=filters_values.value_id
			WHERE
				filters_values_lang.values_id='$ID'
				AND filters_values_lang.values_lang='".$GLOBALS['site_lang']."'
			";
	$dados->db_open($db_link,$DB_name,$sql);
	return array('values_name' => $dados->db_data["values_name"], 'values_colorhex' => $dados->db_data["values_colorhex"], 'value_id' => $dados->db_data["value_id"], 'value_ext' => $dados->db_data["value_ext"]);
	$dados->db_close();
}

function filtros_ficha_produto_combinacoes_kk($prod_id=0, $fam_id=0)
{
    global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$obj2=new DataObj; $return=array();
	$sql2='
			SELECT
				fp.cat_id, fp.valor_id, fp.filtro_area
			FROM
				filters_products fp
			WHERE
				(fp.fam_id1='.$fam_id.' OR fp.fam_id2='.$fam_id.' OR fp.fam_id3='.$fam_id.' OR fp.fam_id4='.$fam_id.')
				AND prod_id='.$prod_id.'
				AND fp.filtros_rel2 <> ""
				AND fp.filtro_active=1
				AND (fp.filtro_area=1 OR fp.filtro_area=2)
			GROUP BY
				fp.valor_id, fp.cat_id
			Order By
				fp.filtro_id asc
			';
	$obj2->db_open($db_link,$DB_name,$sql2);
	$a=0;
	while(!$obj2->EOF())
	{
		$cat_nome =''; $cat_nome=buscacategoriaTipoeNomex($obj2->db_data['cat_id']);
		$val_nome=''; $val_nome=buscavalorfiltrosx($obj2->db_data['valor_id']);

		if($cat_nome && $val_nome) $return[]=array('cat_id' => $obj2->db_data['cat_id'],'cat_nome' => $cat_nome['category_name'], 'valor_nome' => $val_nome, 'valor_id' => $obj2->db_data['valor_id']);

		$obj2->db_next();
	}
	$obj2->db_close();

	return $return;
}

function filtros_ficha_produto($prod_id=0, $fam_id=0)
{
    global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$obj2=new DataObj; $filtros=array();$return='';
	$sql2='
			SELECT
				fp.cat_id, fp.valor_id, fp.filtro_area
			FROM
				filters_products fp
			WHERE
				(fp.fam_id1='.$fam_id.' OR fp.fam_id2='.$fam_id.' OR fp.fam_id3='.$fam_id.' OR fp.fam_id4='.$fam_id.')
				AND prod_id='.$prod_id.'
				AND fp.filtros_rel2 <> ""
				AND fp.filtro_active=1
				AND (fp.filtro_area=1 OR fp.filtro_area=2)
			GROUP BY
				fp.valor_id, fp.cat_id
			Order By
				fp.filtro_id asc
			';
	$obj2->db_open($db_link,$DB_name,$sql2);
	$a=0;
	while(!$obj2->EOF())
	{
		$filtros[$obj2->db_data['cat_id']][]=$obj2->db_data['valor_id'];
		$obj2->db_next();
	}
	$obj2->db_close();
	$i=1;
	$filtros_update=0;
	foreach($filtros as $key => $value)
	{
		$cat=buscacategoriaTipoeNomex($key);
		$sufix=' ';

		if($cat['category_type'] == 2)
		{
			$return .= '<p style="margin-bottom:0;display:block"><label>'.$cat['category_name'] . '</label>';
			$return .= '<div id="wrap_cores_'.$key.'"">';
			for($a=0;$a<migration_count($value); $a++)
			{
				$nm_value=buscavalorfiltrosx_arr($value[$a]);
				$hex=$nm_value['values_colorhex'];
				$value_id=$nm_value['value_id'];
				$value_ext=$nm_value['value_ext'];
				$values_name=$nm_value['values_name'];
				$elementos=' id="opt_'.$key.'_'.$value[$a].'"  name="opt'.$key.'"';

				if($value_ext!='' && file_exists($GLOBALS['site_shell_url'].'files/filters/'.$value_id.'_1.'.$value_ext)) $return .= '<div class="col-xs-2 col-sm-2 col-md-2" style="padding:2px"><label  title="'.$values_name.'" class="label_check_ps" for="opt_'.$key.'_'.$value[$a].'" id="lbl'.$key.'_'.$value[$a].'"  data-catid="'.$key.'"><div class="f_color" style="background-image:url('.$GLOBALS['site_http_url'].'files/filters/'.$value_id.'_1.'.$value_ext.');border:#c0c0c0 1px solid"></div><div id="f_right"><input '.$elementos.' type="radio" class="colors" /></div><div class="c"></div></label></div>';
				else $return .= '<div class="col-xs-2 col-sm-2 col-md-2" style="padding:2px"><label title="'.$values_name.'" class="label_check_ps" for="opt_'.$key.'_'.$value[$a].'" id="lbl'.$key.'_'.$value[$a].'"  data-catid="'.$key.'"><div class="f_color" style="background-color:#'.ltrim($hex, '#').';border:#c0c0c0 1px solid"></div><div id="f_right"><input '.$elementos.' type="radio" class="colors" /></div><div class="c"></div></label></div>';
			}
			$return .= '</div><div class="clear"></div></p>';

			$return .= '<p id="wrap_'.$key.'" style="display:none">';
			$return .= '<select name="opcoes[]" class="opcoesprod" id="sel'.$key.'" datacatid="'.$key.'" style="width:150px;font-size:12px">';
			$return .= '<option value="">' . getLinguas('key_escolha') . '</option>';
			for($a=0;$a<migration_count($value); $a++)
			{
				$nm_value=buscavalorfiltrosx($value[$a]);

				$return .= '<option value="'.$cat['category_name'].': '.$nm_value.'" data-catid="'.$key.'" data-valueid="'.$value[$a].'" data-prodid="'.$prod_id.'" id="sel_lbl'.$key.'_'.$value[$a].'"';

				if(isset($_GET['op' . $i]) && $_GET['op'.$i]==$value[$a]){$return .= ' selected';$filtros_update=1;}

				$return .= '>'.$nm_value.$sufix.'</option>';
			}
			$return .= '</select>';

			$return .= '</p>';
		}
		else
		{
			if($key == 2){
				$return .= '<p id="wrap_'.$key.'"><label>'.$cat['category_name'] . '</label> <a href="files/tamanho.jpg" class="fancybox">'.getLinguas('key_produto_qualoseutamanho',$GLOBALS['site_lang']).'</a> <br>';
			}else{
				$return .= '<p id="wrap_'.$key.'"><label>'.$cat['category_name'] . '</label><br>';
			}
			$return .= '<select name="opcoes[]" class="opcoesprod" datacatid="'.$key.'" style="width:150px;font-size:12px">';
			$return .= '<option value="">' . getLinguas('key_escolha') . '</option>';
			for($a=0;$a<migration_count($value); $a++)
			{
				$nm_value=buscavalorfiltrosx($value[$a]);

				$return .= '<option value="'.$cat['category_name'].': '.$nm_value.'" data-catid="'.$key.'" data-valueid="'.$value[$a].'" data-prodid="'.$prod_id.'"';

				if(isset($_GET['op' . $i]) && $_GET['op'.$i]==$value[$a]){$return .= ' selected';$filtros_update=1;}

				$return .= '>'.$nm_value.$sufix.'</option>';
			}
			$return .= '</select>';
			$return .= '</p>';
		}
		$i++;
	}
	if($filtros_update) $return .= '<script>filtros_update();</script>';
	return $return;
}
function filtros_ficha_produto_combo($prod_id=0, $codes='')
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);

	// $sql='UPDATE products_objs_combo SET obj_combo2=concat(";", obj_combo, ";")';
	$sql='UPDATE products_objs_combo SET obj_combo2=concat(";", obj_combo, ";")';

	Runquery($db_link, $DB_name, $sql);
	// echo $sql;
	$code=explode('|', $codes);
	$and='';
	for($a=0; $a<migration_count($code); $a++)
	{
		// $and .= ' AND fp.obj_combo LIKE "%'.$code[$a].'%"';
		$and .= ' AND fp.obj_combo2 LIKE "%;'.$code[$a].';%"';
	}

	$obj2=new DataObj; $filtros=array();$return='';
	$sql2='
			SELECT
				fp.obj_id, fp.obj_pvp, fp.obj_combo
			FROM
				products_objs_combo fp
			WHERE
				fp.obj_type_id='.$prod_id.'
				'.$and.'
				AND fp.obj_pvp > 0
				AND fp.obj_ref <> ""
			';
	// echo $sql2;
	$obj2->db_open($db_link,$DB_name,$sql2);
	$a=0;
	$id_final=0;
	while(!$obj2->EOF())
	{
		$dt=explode(';', $obj2->db_data['obj_combo']);

		for($x=0; $x<migration_count($dt); $x++)
		{
			$sl=explode('-', $dt[$x]);
			$key=$sl[0];
			$val=$sl[1];

			if($cat_id!=$key) $filtros[$key][]=$val;
		}

		$id_final=$obj2->db_data['obj_id'];

		$obj2->db_next();
	}
	$obj2->db_close();



	// print_r($filtros);

	foreach($filtros as $key => $value)
	{
		$cat=buscacategoriaTipoeNomex($key);

		$sufix=' ';
		// if(substr_count(strtolower($cat['category_name']),' cm')>0) $sufix=' cm';
		// if(substr_count(strtolower($cat['category_name']),' mm')>0) $sufix=' mm';

		$sufix=''; //.date('YmdHis');

		$return .= $key.'[spl2]';
		// $return .= '<select name="opcoes[]" class="opcoesprod" datacatid="'.$key.'" style="width:150px;font-size:12px">';

		if($cat['category_type']!=2) $return .= '<p id="wrap_'.$key.'"><label>'.$cat['category_name'] . '</label><br>';

		$return .= '<select name="opcoes[]" class="opcoesprod" id="sel'.$key.'" datacatid="'.$key.'" style="width:150px;font-size:12px">';
		$return .= '<option value="">' . getLinguas('key_escolha') . '</option>';
		$array_val=array();
		for($a=0;$a<migration_count($value); $a++)
		{
			$nm_value=buscavalorfiltrosx($value[$a]);
			// $return .= '<option value="'.$key.';'.$cat['category_name'].';'.$value[$a].';'.$nm_cat.'">'.$nm_cat.'</option>';
			if(!migration_in_array($value[$a], $array_val))
			{
				// $return .= '<option value="'.$cat['category_name'].': '.$nm_value.'" data-catid="'.$key.'" data-valueid="'.$value[$a].'" data-prodid="'.$prod_id.'">'.$nm_value.$sufix.'</option>';
				$return .= '<option value="'.$cat['category_name'].': '.$nm_value.'" data-catid="'.$key.'" data-valueid="'.$value[$a].'" data-prodid="'.$prod_id.'" id="sel_lbl'.$key.'_'.$value[$a].'">'.$nm_value.$sufix.'</option>';
				$array_val[]=$value[$a];
			}
		}
		$return .= '</select>';

		if($cat['category_type']!=2)$return .= '</p>';

		$return .= '<div class="c"></div>[spl]';
	}
	// echo 'id_final:'. $id_final;
	return array('return' => $return, 'combo_id' => $id_final);
}
function filtros_ficha_produto_combo__($prod_id=0, $codes='')
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);

	$code=explode('|', $codes);
	$and='';
	for($a=0; $a<migration_count($code); $a++)
	{
		$and .= ' AND fp.obj_combo LIKE "%'.$code[$a].'%"';
	}

	$obj2=new DataObj; $filtros=array();$return='';
	$sql2='
			SELECT
				fp.obj_id, fp.obj_pvp, fp.obj_combo
			FROM
				products_objs_combo fp
			WHERE
				fp.obj_type_id='.$prod_id.'
				'.$and.'
				AND fp.obj_pvp > 0
				AND fp.obj_ref <> ""
			';
	//echo $sql2;
	$obj2->db_open($db_link,$DB_name,$sql2);
	$a=0;
	$id_final=0;
	while(!$obj2->EOF())
	{
		$dt=explode(';', $obj2->db_data['obj_combo']);

		for($x=0; $x<migration_count($dt); $x++)
		{
			$sl=explode('-', $dt[$x]);
			$key=$sl[0];
			$val=$sl[1];

			if($cat_id!=$key) $filtros[$key][]=$val;
		}

		$id_final=$obj2->db_data['obj_id'];

		$obj2->db_next();
	}
	$obj2->db_close();



	// print_r($filtros);

	foreach($filtros as $key => $value)
	{
		$cat=buscacategoriaTipoeNomex($key);

		$sufix=' ';
		if(substr_count(strtolower($cat['category_name']),' cm')>0)$sufix=' cm';
		if(substr_count(strtolower($cat['category_name']),' mm')>0)$sufix=' mm';

		$return .= $key.'[spl2]<div id="wrap_'.$key.'"><div style="float:left; min-width:100px"><span style="text-transform:uppercase;font-size:11px">'.$cat['category_name'] . ':</span></div>';
		$return .= '<div style="float:right"><select name="opcoes[]" class="opcoesprod" datacatid="'.$key.'" style="width:150px;font-size:12px">';
		$return .= '<option value="">Escolha</option>';
		$array_val=array();
		for($a=0;$a<migration_count($value); $a++)
		{
			$nm_value=buscavalorfiltrosx($value[$a]);
			// $return .= '<option value="'.$key.';'.$cat['category_name'].';'.$value[$a].';'.$nm_cat.'">'.$nm_cat.'</option>';
			if(!migration_in_array($value[$a], $array_val))
			{
				$return .= '<option value="'.$cat['category_name'].': '.$nm_value.'" data-catid="'.$key.'" data-valueid="'.$value[$a].'" data-prodid="'.$prod_id.'">'.$nm_value.$sufix.'</option>';
				$array_val[]=$value[$a];
			}
		}
		$return .= '</select></div><div class="c"></div></div><div class="c"></div>[spl]';
	}
	// echo 'id_final:'. $id_final;
	return array('return' => $return, 'combo_id' => $id_final);
}
function filtros_ficha_produto_combo_opts($prod_id=0, $familia='', $marcax='', $name='', $linkz='', $foto='')
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);


	$and='';

	$obj2=new DataObj; $filtros=array();$return='';
	$sql2='
			SELECT
				fp.obj_id, fp.obj_pvp, fp.obj_combo, fp.obj_ref, fp.obj_stock
			FROM
				products_objs_combo fp
			WHERE
				fp.obj_type_id='.$prod_id.'
				'.$and.'
				AND fp.obj_pvp > 0
				AND fp.obj_ref <> ""
			';
	//echo $sql2;
	$obj2->db_open($db_link,$DB_name,$sql2);
	$a=0;
	$id_final=0;
	$prods_tz='';
	while(!$obj2->EOF())
	{
		$dt=explode(';', $obj2->db_data['obj_combo']);
		$filtros='';
		$filtros_txt='';
		$b=0;
		for($x=0; $x<migration_count($dt); $x++)
		{
			$sl=explode('-', $dt[$x]);
			$key=$sl[0];
			$val=$sl[1];

			if($cat_id!=$key)
			{
				if($b == 0) $filtros .= '?op'.($x+1).'='.$val;
				else $filtros .= '&op'.($x+1).'='.$val;
				$filtros_txt.=' '.buscavalorfiltrosx($val);
				$b++;
			}
		}


		$ref=$obj2->db_data['obj_ref'];
		$v_portes=0; $Ref_icecat='';
		$t_stock=$obj2->db_data['obj_stock'];
		if($t_stock <= 0) $disponib='Esgotado';
		elseif($t_stock > 0)
		{
			if($t_stock <= 5) $disponib='Stock Limitado';
			else $disponib='Em Stock';
		}

		$precos=array(); $precos=get_produtc_price_combo($prod_id, $obj2->db_data['obj_id']);
		$linkz2=''; $linkz2=$linkz.$filtros;

		$prods_tz .= $familia.";".$marcax.";".$ref.";".$Ref_icecat.";".$name.$filtros_txt.";".$precos['PVP'].";".$linkz2.";".$foto.";".$disponib.";".$v_portes."\n";

		$obj2->db_next();
	}
	$obj2->db_close();

	return $prods_tz;
}
function filtros_ficha_produto_combo_opts__($prod_id=0, $familia='', $marcax='', $name='', $linkz='', $foto='')
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);


	$and='';

	$obj2=new DataObj; $filtros=array();$return='';
	$sql2='
			SELECT
				fp.obj_id, fp.obj_pvp, fp.obj_combo, fp.obj_ref, fp.obj_stock
			FROM
				products_objs_combo fp
			WHERE
				fp.obj_type_id='.$prod_id.'
				'.$and.'
				AND fp.obj_pvp > 0
				AND fp.obj_ref <> ""
			';
	//echo $sql2;
	$obj2->db_open($db_link,$DB_name,$sql2);
	$a=0;
	$id_final=0;
	$prods_tz='';
	while(!$obj2->EOF())
	{
		$dt=explode(';', $obj2->db_data['obj_combo']);
		$filtros='';
		$filtros_txt='';
		$b=0;
		for($x=0; $x<migration_count($dt); $x++)
		{
			$sl=explode('-', $dt[$x]);
			$key=$sl[0];
			$val=$sl[1];

			if($cat_id!=$key)
			{
				if($b == 0) $filtros .= '?op'.($x+1).'='.$val;
				else $filtros .= '&op'.($x+1).'='.$val;
				$filtros_txt.=' '.buscavalorfiltrosx($val);
				$b++;
			}
		}


		$ref=$obj2->db_data['obj_ref'];
		$v_portes=0; $Ref_icecat='';
		$t_stock=$obj2->db_data['obj_stock'];
		if($t_stock <= 0) $disponib='Esgotado';
		elseif($t_stock > 0)
		{
			if($t_stock <= 5) $disponib='Stock Limitado';
			else $disponib='Em Stock';
		}

		$precos=array(); $precos=get_produtc_price_combo($prod_id, $obj2->db_data['obj_id']);
		$linkz2=''; $linkz2=$linkz.$filtros;

		$prods_tz .= $familia.";".$marcax.";".$ref.";".$Ref_icecat.";".$name.$filtros_txt.";".$precos['PVP'].";".$linkz2.";".$foto.";".$disponib.";".$v_portes."\n";

		$obj2->db_next();
	}
	$obj2->db_close();

	return $prods_tz;
}




function get_produtc_price_combo($prod_id, $obj_id)
{
	$db_link=db_opendb_conection($GLOBALS['DB_host'],$GLOBALS['DB_user'],$GLOBALS['DB_pass']);
	$rs=new DataObj;$rs2=new DataObj;
	if(isset($prod_id) && $prod_id > 0)
	{
		$sql='SELECT
					p.PrecoPromoMargem,p.descontopreco,poc.obj_iva,poc.obj_pvp,poc.obj_promo,poc.obj_promo_ativo,poc.obj_stock,poc.obj_ref,poc.obj_destaque,poc.obj_travelsize,poc.obj_novo,poc.obj_outlet
				FROM
					products_objs_combo poc
					INNER JOIN products p on p.ID=poc.obj_type_id
				WHERE
					poc.obj_type="products" AND poc.obj_type_id="'.$prod_id.'" AND poc.obj_id="'.$obj_id.'"
				ORDER BY poc.obj_pvp ASC LIMIT 1
				';
		// echo $sql;
		$rs->db_open($db_link,$GLOBALS['DB_name'], $sql);
		if(!$rs->EOF())
		{
			//Vamos aplicar um desconto de 4% aos produtos que venham da macorlux

			$valor_pvp=$rs->db_data['obj_pvp'];
			$valor_final_pvp=$valor_pvp;
			$valor_pvp_promo=$rs->db_data['obj_promo'];
			$valor_final_pvp_promo=$valor_pvp_promo;



			//Vamos adicionar 10 euros de portes
			$preco 		= ($valor_final_pvp );
			$precopromo=($valor_final_pvp_promo);

			// $preco 	  =($rs->db_data['obj_pvp'] + 10);
			// $precopromo=($rs->db_data['obj_promo'] + 10);

			// NECESSITAMOS DE SABER O ID_ORG DO PRODUTO
			$sql='SELECT pfo.ID_ORG FROM products p INNER JOIN products_families_obj pfo ON p.ID=pfo.ID_PROD WHERE p.ID='.$prod_id;
			$rs2->db_open($db_link,$GLOBALS['DB_name'],$sql);
			if(!$rs2->EOF()) $cat=$rs2->db_data['ID_ORG'];
			$rs2->db_close();

			// VAMOS VERIFICAR SE AS FAMILIAS DO PRODUTO TEM ALGUMA MARGEM
			$margem=get_product_families($cat);
			//echo "*****************".$margem;
			//Falta ir buscar a pertentagem

			// VAMOS COLOCAR MARGEM no preco
			if($margem != 0 && $preco > 0) $preco=$preco + ($preco * ($margem / 100));
			if($margem != 0 && $precopromo > 0) $precopromo=$precopromo + ($precopromo * ($margem / 100));

			// echo $margem.' / '.$preco.'<br>';

			if($rs->db_data['obj_promo'] > 0 && $preco > $precopromo)
			{
				return array(
							'Modelo' 			=> htmlentities_memo(stripslashes($rs->db_data['obj_ref'])),
							'Medida' 			=> '',
							'PVP' 				=> $precopromo,
							'PRECO_ANTIGO' 		=> $preco,
							'STOCK' 			=> $rs->db_data['obj_stock'],
							'PROMOCAO' 			=> $rs->db_data['obj_promo_ativo'],
							'DESTAQUE' 			=> $rs->db_data['obj_destaque'],
							'OUTLET' 			=> $rs->db_data['obj_outlet'],
							'TRAVELSIZE' 		=> $rs->db_data['obj_travelsize'],
							'NOVO' 				=> $rs->db_data['obj_novo'],
							'IVA' 				=> $rs->db_data['obj_iva']
							);
			}
			else
			{
				return array(
							'Modelo' 			=> htmlentities_memo(stripslashes($rs->db_data['obj_ref'])),
							'Medida' 			=> '',
							'PVP' 				=> $preco,
							'PRECO_ANTIGO' 		=> 0,
							'STOCK' 			=> $rs->db_data['obj_stock'],
							'PROMOCAO' 			=> $rs->db_data['obj_promo_ativo'],
							'DESTAQUE' 			=> $rs->db_data['obj_destaque'],
							'OUTLET' 			=> $rs->db_data['obj_outlet'],
							'TRAVELSIZE' 		=> $rs->db_data['obj_travelsize'],
							'NOVO' 				=> $rs->db_data['obj_novo'],
							'IVA' 				=> $rs->db_data['obj_iva']
							);
			}
		}
		$rs->db_close();
	}
	return;
}
function filtros_array($prod_id=0, $fam_id=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang;

	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$obj2=new DataObj; $filtros=array();$return='';
	$sql2='
			SELECT
				fp.cat_id, fp.valor_id, fp.filtro_area
			FROM
				filters_products fp
			WHERE
				(fp.fam_id1='.$fam_id.' OR fp.fam_id2='.$fam_id.')
				AND prod_id='.$prod_id.'
				AND fp.filtros_rel2 <> ""
				AND fp.filtro_active=1

			GROUP BY
				fp.valor_id, fp.cat_id
			Order By
				fp.filtro_id asc
			';
	$obj2->db_open($db_link,$GLOBALS['DB_name'],$sql2);
	$a=0;
	while(!$obj2->EOF())
	{
		$filtros[$obj2->db_data['cat_id']]=buscavalorfiltros($obj2->db_data['valor_id']);
		$obj2->db_next();
	}
	$obj2->db_close();
	return $filtros;
}
/* END */

function filtros_lista_produto($prod_id=0, $fam_id=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$obj2=new DataObj; $filtros=array();$return='';
	$sql2='
			SELECT
				fp.cat_id, fp.valor_id, fp.filtro_area
			FROM
				filters_products fp
			WHERE
				(fp.fam_id1='.$fam_id.' OR fp.fam_id2='.$fam_id.')
				AND prod_id='.$prod_id.'
				AND fp.filtros_rel2 <> ""
				AND fp.filtro_active=1
				AND fp.filtro_area=0
			GROUP BY
				fp.valor_id, fp.cat_id
			Order By
				fp.filtro_id asc
			';
	// echo $sql2;
	$obj2->db_open($db_link,$GLOBALS['DB_name'],$sql2);
	$a=0;
	while(!$obj2->EOF())
	{
		$filtros[$obj2->db_data['cat_id']][]=$obj2->db_data['valor_id'];

		$obj2->db_next();
	}
	$obj2->db_close();

	foreach($filtros as $key => $value)
	{
		$cat=buscacategoriaTipoeNome($key);
		if($cat['category_name'] != '')
		{
			$return .= ''.$cat['category_name'] . ': ';
			$return .= '';

			for($a=0;$a<migration_count($value); $a++)
			{
				$nm_value=buscavalorfiltros($value[$a]);
				$return .=  '<span>'.$nm_value.'</span>';
			}
			$return .= '<br />';
		}
	}

	return $return;
}

function produto_google_breadcrums()
{
	$result='';
	$str='';
	if(isset($_GET['cat'])) $cat=$_GET['cat'];
	global $DB_host,$DB_user,$DB_pass,$DB_name,$m_http_url_images,$site_http_url,$tema,$site_lang;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new Dataobj;
	if(isset($_GET['prod_id']) && $_GET['prod_id'] > 0){
		$sql='select pfo.ID_ORG, pl.Cabecalho from products p inner join products_lang pl on p.ID=pl.ID_PAI inner join products_families_obj pfo on p.ID=pfo.ID_PROD where pl.Lang="'.$GLOBALS['site_lang'].'" and p.ID='.$_GET['prod_id'];
		$rs->db_open($db_link,$DB_name,$sql);
		if(!$rs->EOF()) {
			$cat=$rs->db_data['ID_ORG'];
			$nome_prod=htmlentities_memo(stripslashes(mb_strtolower($rs->db_data['Cabecalho'],"UTF-8")));
		}
		$rs->db_close();
	}
	if(isset($cat) && $cat > 0) {
		$p_seo=seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$cat,$cat,1);
		$sql='select pf.ID, pf.ID_ORG, pfl.Cabecalho, pfl.Cabecalho2 from products_families pf inner join products_families_lang pfl on (pf.ID=pfl.ID_PAI) where pf.visivel=1 and pfl.Lang="'.$GLOBALS['site_lang'].'" and pf.ID='.$cat;
		$rs->db_open($db_link,$DB_name,$sql);
		if(!$rs->EOF()){
			$p_seo=seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$rs->db_data['ID'],$rs->db_data['ID'],1);
			if($rs->db_data['ID_ORG']!=0){
				$str=produto_google_breadcrums_recursivo($rs->db_data['ID_ORG'],0);
				if($rs->db_data['Cabecalho2'])  $str .= '&nbsp;&gt;&nbsp;'.htmlentities_memo(stripslashes(mb_strtolower($rs->db_data['Cabecalho2'],"UTF-8"))).'';
				else $str .= '&nbsp;&gt;&nbsp;'.htmlentities_memo(stripslashes(mb_strtolower($rs->db_data['Cabecalho'],"UTF-8"))).'';
			}
		}
	}

	$result.=$str;
	return $result;
}
function produto_google_breadcrums_recursivo($id_pai,$pp)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$m_http_url_images,$site_http_url,$tema,$site_lang;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new Dataobj;
    $sql='select pf.ID, pf.ID_ORG, pfl.Cabecalho from products_families pf inner join products_families_lang pfl on (pf.ID=pfl.ID_PAI) where pf.visivel=1  and pfl.Lang="'.$GLOBALS['site_lang'].'" and pf.ID='.$id_pai;
    $rs->db_open($db_link,$DB_name,$sql);
    $str='';
    if(!$rs->EOF())
	{
    	$p_seo=str_replace($GLOBALS['site_http_url'],'',seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$rs->db_data['ID'],$rs->db_data['ID'],1));
		if($rs->db_data['ID_ORG']==0)
		{
			if($pp==0) $str=htmlentities_memo(stripslashes(mb_strtolower($rs->db_data['Cabecalho'],"UTF-8"))).''.$str;
			else  $str='&nbsp;&gt;&nbsp;'.htmlentities_memo(stripslashes(mb_strtolower($rs->db_data['Cabecalho'],"UTF-8"))).''.$str;
		}
		else
		{
			if($pp==0) $str=htmlentities_memo(stripslashes(mb_strtolower($rs->db_data['Cabecalho'],"UTF-8"))).''.$str;
			else  $str='&nbsp;&gt;&nbsp;'.htmlentities_memo(stripslashes(mb_strtolower($rs->db_data['Cabecalho'],"UTF-8"))).''.$str;

    		$pp++;
			$str=produto_google_breadcrums_recursivo($rs->db_data['ID_ORG'],$pp).$str;
		}
	}
	$rs->db_close();
	return $str;
}
function produto_google_rich_snippets($prods)
{
	if($_GET['amp']==1)return '';

	global $site_http_url;
	$code='';
	$code.='<div class="richsnippets" itemscope itemtype="http://data-vocabulary.org/Product">';

	if($prods['prod_marca']['marca_nome']!='') $code.='<span itemprop="brand">'.$prods['prod_marca']['marca_nome'].'</span>';
	if($prods['prod_nome']!='') $code.='<span itemprop="name">'.$prods['prod_nome'].'</span>';
	if(!substr_count($prods['prd_imgm_med'],'no_photo')) $code.='<img itemprop="image" alt="'.$prods['prod_nome'].'" src="'.$site_http_url.$prods['prd_imgm_med'].'" />';
	if(rtrim(strip_tags($prods['prod_features']))!="") $code.='<span itemprop="description">'.rtrim(ltrim(strip_tags(str_replace(array('<br />','<br>'),' | ', html_entity_decode($prods['prod_features'], ENT_QUOTES, "UTF-8"))))).'</span>';

	// if(rtrim(strip_tags($prods['prod_features']))!="") $code.='<span itemprop="description">'.strip_tags($prods['prod_features']).'</span>';

	$ppath=produto_google_breadcrums();
	$code.='<span itemprop="category" content="'.$ppath.'">'.$ppath.'</span>';
	$code.='<span itemprop="offerDetails" itemscope itemtype="http://data-vocabulary.org/Offer">';
		$code.='<meta itemprop="currency" content="'.MOEDA_ISO.'" />';
		$code.='<span itemprop="price">'.str_replace(',','.',str_replace(array('.','&euro;',' '),'',numberformat($prods['prod_precos']['PVP'],2,'.',''))).'</span>';
		$code.='<span itemprop="condition" content="new">Novo</span>';

		if($prods['prod_precos']['STOCK'] > 0 && $prods['prod_precos']['STOCK'] < 3)
			$code.='<span itemprop="availability" content="in_stock">Produto Limitado</span>';
		else if($prods['prod_precos']['STOCK'] >= 3)
			$code.='<span itemprop="availability" content="in_stock">Produto disponível</span>';
		else
			$code.='<span itemprop="availability" content="out_of_stock">Produto esgotado</span>';

	$code.='</span>';
	$code.='</div>';

	return $code;
}
function produto()
{
	global $site_http_url,$site_http_ajax_url,$site_lang,$site_shell_url;
	$db_link=db_opendb_conection($GLOBALS['DB_host'],$GLOBALS['DB_user'],$GLOBALS['DB_pass']);
	$prods=get_produtc_info($_GET['prod_id']);
	if($prods !== NULL)
	{
		$rs_metodos=new DataObj;
		if($dados=cliente_logado()) inserirProdutoVisita($dados['cli_id'], $prods['prod_id']);

		$sql='update products set visitas=visitas+1 where ID='.$_GET['prod_id'];
		$res=Runquery($db_link,$GLOBALS['DB_name'],$sql);
		$return='';

		$return .= produto_google_rich_snippets($prods);
		// $cache_filename=$site_shell_url.'files/cache/prod_'.$_GET['prod_id'].'_'.$site_lang.'.txt';
		// $time_expire=time() - 1*60*1; // Expire Time (1 minute)
		$gerar='';
		// if(isset($_GET['gerar'])) $gerar=$_GET['gerar'];
		// $gerar=1;
		/* if($gerar!=1 && file_exists($cache_filename) && filectime($cache_filename) > $time_expire && !isset($_GET['site_country'])) $return=file_get_contents($cache_filename);
		else
		{ */
			$return .= ficha_produto($prods);
			// $fh=fopen($cache_filename, 'w');
			// fwrite($fh, $return);
			// fclose($fh);
			// chmod($cache_filename, 0755);
		// }
	}
	else
	{
		echo show_alerta2('Produto não existe ou encontra-se indisponível.');
	}
	return $return;
}
function produto_novidade()
{
	$return='';
	$prods=get_produtc_new('novidade');
	if($prods!='')
	{
		$return ='<div class="novidade" onclick="window.open(\''.seo('pages.php?page_id='.$GLOBALS['products_page_id'].'&prod_id='.$prods['prod_id'], $prods['prod_id'], 2).'\',\'_top\')">';
		$return .= '<div class="title">';
		$return .= getLinguas('key_ultimasnovidades',$GLOBALS['site_lang']);
		$return .= '</div>';
		$return .= '<div class="image">';
		$return .= '<img src="'.$prods['prd_imgm_new'].'" alt="" title="'.$prods['prod_nome'].'" align="left" />'.$prods['prod_descricao'];
		$return .= '</div>';
		$return .= '</div>';
	}
	return $return;
}
function produto_destaque()
{
	$dados=cliente_logado();
	global $DB_host,$DB_user,$DB_pass,$DB_name,$key_apagar,$m_resumo,$from;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;$rs2=new DataObj;
	$t=2;
	$t2=0;
	for($b=1;$b<=migration_count($bloco_fam);$b++)
	{
		$stl='';
		if($t==$t2)$t2=0;
		if($t2>0) $stl=';margin-left:2px';
		if($bloco_fam[$b]['FAM']==0)$return .= show_lista_noticias_last(8,$stl);
		else
		{
			$info=get_family_info($bloco_fam[$b]['FAM']);
			$return .= '<div class="destaques destaques-curto" style="float:left;border:#000 0px solid;margin-bottom:5px;width:454px;height:225px'.$stl.'"><div class="destaques-titulo">'.getLinguas('key_destaques',$GLOBALS['site_lang']).' - '.$info['fam_nome'].'<span></span></div><div class="destaques-produtos">';
				$prodsx=get_produtc_new('destaque', 2, 2, $bloco_fam[$b]['FAM']);
				for($a=0;$a<migration_count($prodsx['prod_id']);$a++)
				{
					if($a==0) $style='destaques-produto-item destaques-produto-item-first';
					else $style='destaques-produto-item';
					$idx=$prodsx['prod_id'][$a];
					if($dados)
					{
						if($prodsx['prod_precos'][$a]['PRECO_ANTIGO'] > 0) $return .= '<div class="old-pvp">'.numberformat($prodsx['prod_precos'][$a]['PRECO_ANTIGO']).'</div>';
					}
					$url=seo('pages.php?page_id='.$GLOBALS['products_page_id'], $idx, 2);
					$return .= '<div class="'.$style.'" style="width:224px">';
					if($prodsx['prod_precos'][$a]['PRECO_ANTIGO'] > 0 && $dados=cliente_logado()) $return .= '<div class="old-pvp">'.getLinguas('key_antes',$GLOBALS['site_lang']).' <span>'.numberformat($prodsx['prod_precos'][$a]['PRECO_ANTIGO']).'</span></div>';
					$return .= '<div class="destaques-nome">'.$prodsx['prod_nome'][$a].'</div>';
					$return .= '<div class="destaques-img" style="text-align:center"><a href="'.$url.'"><img src="'.$prodsx['prd_imgm_new'][$a].'" alt="" title="'.$prodsx['prod_nome'][$a].'" /></a></div>';
					$return .= '<div class="floatRight">';
					if($dados=cliente_logado())
					{
						$return .= '<div class="destaques-preco">'.getLinguas('key_desde',$GLOBALS['site_lang']).' ';
						$return .= numberformat($prodsx['prod_precos'][$a]['PVP']);
						$return .= '</div>';
					}
					$return .= '<div class="destaques-vermais"><a href="'.$url.'">'.getLinguas('key_ver',$GLOBALS['site_lang']).' +</a></div>';
					$return .= '</div>';
					$return .= '</div>';
				}
			$return .= '</div></div>';
		}
		$t2++;
	}
	$return .= '<div class="c"></div>';
	return $return;
}
function get_produtc_info($prod_id, $prod_obj_id='', $gera_images=1, $id_fam=0, $lingua='')
{
	if($lingua == '')
	{
		if(isset($_SERVER['REQUEST_URI']) && substr_count($_SERVER['REQUEST_URI'], '/admin/')) $lingua=$GLOBALS['admin_lang'];
		else $lingua=$GLOBALS['site_lang'];
	}

	$prods=NULL;
	if(isset($prod_id) && $prod_id > 0 || isset($id_fam) && $id_fam > 0)
	{
		if(isset($GLOBALS['site_prev']) && $GLOBALS['site_prev']==1)
		{
			if($id_fam > 0) $and .= ' AND PFO.ID_ORG='.$id_fam;
			else $and=' P.ID='.$prod_id;
		}
		else
		{
			$and =' P.Aproved=1 AND PF.visivel=1 ';
			if($id_fam > 0) $and .= ' AND PFO.ID_ORG='.$id_fam;
			else $and .= ' AND P.ID='.$prod_id;
		}
		//
		$sql='
				SELECT
					P.ID, P.Ordem, P.fornecedor_importacao, P.Ref as Ref_Original, P.Ref_secundaria as Ref, P.Ref_Ean,  P.Peso,P.peso_cliente,P.Carrinho, P.ID_Marca, P.Preco1, P.personalizacao, P.encomenda_sem_stock,
					P.Video, P.corEE, P.ee_ext, P.ue_ext, P.dt_ext, P.u_catetiq, P.u_coretiq, P.u_imagetiq, P.estados_produto,
					PL.Cabecalho, PL.Texto1, PL.Texto2, PL.Texto3, PL.Texto4, PL.Cabecalho_Texto5, PL.Texto5, PL.Cor, PL.Tamanho, PL.Subtitulo, PL.tempo_entrega,
					PFO.ID_ORG,
					PO.obj_destaque, PO.obj_outlet, PO.obj_iva, PO.obj_iva_txt
				FROM
					products AS P
					INNER JOIN products_lang AS PL ON PL.ID_PAI=P.ID
					INNER JOIN products_families_obj as PFO ON P.ID=PFO.ID_PROD
					INNER JOIN products_families as PF ON PF.ID=PFO.ID_ORG
					INNER JOIN products_objs as PO ON PO.obj_type_id=P.ID
				WHERE
					'.$and.'
					AND PL.Lang="'.$lingua.'"
			';
		if($id_fam > 0) $sql .= ' ORDER by RAND() Asc LIMIT 1';
		else $sql .= ' ORDER by P.Ordem Asc';

		// echo $sql;

		$db_link=db_opendb_conection($GLOBALS['DB_host'], $GLOBALS['DB_user'], $GLOBALS['DB_pass']);
		$rs=new DataObj;
		$rs->db_open($db_link,$GLOBALS['DB_name'], $sql);
		if(!$rs->EOF())
		{
			$P_CONF=unserialize(PROD_CONF);

			if (defined('CARRINHO_CONF')) $carrinho_conf=unserialize(CARRINHO_CONF); else $carrinho_conf=array();

			$prod_id=$rs->db_data['ID'];
			$prod_ordem=$rs->db_data['Ordem'];
			$fam_id=$rs->db_data['ID_ORG'];
			$obj_iva_txt=$rs->db_data['obj_iva_txt'];
			$obj_iva=$rs->db_data['obj_iva'];
			$peso=$rs->db_data['Peso'];
			$peso_cliente=$rs->db_data['peso_cliente'];
			$ref=($rs->db_data['Ref']=='' ? $rs->db_data['Ref_Original'] : $rs->db_data['Ref']);
			$Ref_Ean=$rs->db_data['Ref_Ean'];
			$marca=$rs->db_data['ID_Marca'];
			$carrinho=$rs->db_data['Carrinho'];
			$estados_produto = $rs->db_data['estados_produto'];
			$encomenda_sem_stock=(isset($carrinho_conf['tem_enc_sem_stock']) && $carrinho_conf['tem_enc_sem_stock'] == 1 ? 1 : $rs->db_data['encomenda_sem_stock']);
			$personalizacao=explode(';', $rs->db_data['personalizacao']);

			$arr_imagens=get_product_images($prod_id);

			if(migration_count($arr_imagens) > 0)
			{
				$i_small=unserialize(IMG_SMALL);
				$i_thum=unserialize(IMG_THUM);
				$i_prod=unserialize(IMG_PROD);

				for ($i=0; $i < migration_count($arr_imagens); $i++)
				{
					$ext=$arr_imagens[$i]['img_ext'];
					$ordem=$arr_imagens[$i]['Ordem'];
					$img_file='files/products/'.$prod_id.'_'.$ordem.'.'.$ext;
					if(!file_exists($GLOBALS['site_shell_url'].$img_file) && $ext!='')
					{
						if($ext=='png')$ext='jpg';
						$img_file='files/products/'.$prod_id.'_'.$ordem.'.'.$ext;
					}

					$img_file_small='files/products/'.$prod_id.'_'.$ordem.'_small.png';
					$img_file_thum='files/products/'.$prod_id.'_'.$ordem.'_thum.png';
					$img_file_prod=migration_product_full_image_path('files/products/' . $prod_id . '_' . $ordem . '.png');

					// VAMOS PRIMEIRO GERADAR
					if($i_small['ativo'] == 1)	geraimagens($img_file, $img_file_small, $i_small['w'], $i_small['h'], $i_small['crop'], $i_small['m_trans'], $i_small['c_white']);
					if($i_thum['ativo'] == 1) 	geraimagens($img_file, $img_file_thum,  $i_thum['w'], $i_thum['h'], $i_thum['crop'], $i_thum['m_trans'], $i_thum['c_white']);
					if($i_prod['ativo'] == 1)	migration_product_original_only();

					$img_file_small_cache='';
					$img_file_thum_cache='';
					$img_file_prod_cache='';

					// VAMOS PASSAR A USAR APENAS 3 TAMANHOS, PEQUENA, MEDIA, E FICHA DE PRODUTO

					if(file_exists($GLOBALS['site_shell_url'].$img_file_small) && $ext!='') $img_file_small_cache='files/products/'.$prod_id.'_'.$ordem.'_small.png?dp='.filemtime($GLOBALS['site_shell_url'].$img_file_small);
					if(file_exists($GLOBALS['site_shell_url'].$img_file_thum) && $ext!='') $img_file_thum_cache='files/products/'.$prod_id.'_'.$ordem.'_thum.png?dp='.filemtime($GLOBALS['site_shell_url'].$img_file_thum);
					if(file_exists($GLOBALS['site_shell_url'].$img_file_prod ) && $ext!='') $img_file_prod_cache=migration_product_full_image_url($img_file_prod);

					if(file_exists($GLOBALS['site_shell_url'].$img_file_small) && $ext!='') $img_file_small=$img_file_small_cache; else $img_file_small=$GLOBALS['site_http_url'].'layout/'.PROJETO.'/images/no_photo_cart.png';
					if(file_exists($GLOBALS['site_shell_url'].$img_file_thum) && $ext!='') $img_file_thum=$img_file_thum_cache; else $img_file_thum=$GLOBALS['site_http_url'].'layout/'.PROJETO.'/images/no_photo.png';
					if(file_exists($GLOBALS['site_shell_url'].$img_file_prod) && $ext!='') $img_file_prod=$img_file_prod_cache; else $img_file_prod=$GLOBALS['site_http_url'].'layout/'.PROJETO.'/images/no_photo2.png';

					if($ext)
					{
//****************************** WEBP ***************************************************************/
						// $img_file_small=str_replace('.png','.png2',$img_file_small);
						// $img_file_prod=str_replace('.png','.png2',$img_file_prod);
						// $img_file_thum=str_replace('.png','.png2',$img_file_thum);

						//$img_file=str_replace('.png','.png2',$img_file);
//****************************** WEBP ***************************************************************/
//
						$arr_img[]=$GLOBALS['site_http_url'].$img_file;

						$arr_img_cart[]=$img_file_small;
						$arr_img_med[]=$img_file_prod;
						$arr_img_new[]=$img_file_thum;
						// echo file_exists($GLOBALS['site_shell_url'].$img_file_thum).' | '.$ext.' | '. $img_file_thum_cache."\n";

						$arr_img_news[]=$img_file_thum;
						$arr_img_fb[]  =$img_file_prod;
					}
					else
					{
						$arr_img[]=$GLOBALS['site_http_url'].'layout/'.PROJETO.'/images/no_photo.png';
						$arr_img_cart[]=$GLOBALS['site_http_url'].'layout/'.PROJETO.'/images/no_photo_cart.png';
						$arr_img_med[]=$GLOBALS['site_http_url'].'layout/'.PROJETO.'/images/no_photo2.png';
						$arr_img_new[]=$GLOBALS['site_http_url'].'layout/'.PROJETO.'/images/no_photo.png';
						$arr_img_news[]=$GLOBALS['site_http_url'].'layout/'.PROJETO.'/images/no_photo_cart.png';
						$arr_img_fb[]=$GLOBALS['site_http_url'].'layout/'.PROJETO.'/images/no_photo.png';
					}
				}
			}
			else
			{
				$arr_img[0]=$GLOBALS['site_http_url'].'layout/'.PROJETO.'/images/no_photo.png';
				$arr_img_cart[0]=$GLOBALS['site_http_url'].'layout/'.PROJETO.'/images/no_photo_cart.png';
				$arr_img_med[0]=$GLOBALS['site_http_url'].'layout/'.PROJETO.'/images/no_photo2.png';
				$arr_img_new[0]=$GLOBALS['site_http_url'].'layout/'.PROJETO.'/images/no_photo.png';
				$arr_img_news[0]=$GLOBALS['site_http_url'].'layout/'.PROJETO.'/images/no_photo_cart.png';
				if($i_fb['ativo'] == 1) $arr_img_fb[0]=$GLOBALS['site_http_url'].'layout/'.PROJETO.'/images/no_photo_cart.png';
			}
			$prods['prod_id']=$prod_id;
			$prods['prod_ordem']=$prod_ordem;
			$prods['prod_carrinho']=$carrinho;
			$prods['prod_peso']=((isset($peso_cliente) && $peso_cliente > 0) ? $peso_cliente : $peso);
			$prods['fam_id']=$fam_id;
			$prods['prod_ref']=$ref;
			$prods['prod_destaque']=$rs->db_data['obj_destaque'];
			$prods['prod_outlet']=$rs->db_data['obj_outlet'];
			$prods['fornecedor_importacao']=$rs->db_data['fornecedor_importacao'];
			$prods['prod_iva']=$obj_iva;
			$prods['prod_iva_txt']=$obj_iva_txt;
			$prods['prod_enc_sem_stock']=$encomenda_sem_stock;
			$prods['Ref_Ean'] = $Ref_Ean;
			$prods['estados_produto'] = $estados_produto;

			$prods['prd_imgm']=$arr_img[0];

			// echo 'arr_img_new:'.print_r($arr_img_new,true)."\n";
			$prods['prd_imgm_new']=$arr_img_new[0];
			$prods['prd_imgm_news']=$arr_img_news[0];
			$prods['prd_imgm_cart']=$arr_img_cart[0];
			$prods['prd_imgm_med']=$arr_img_med[0];
			$prods['prd_imgm_fb']=$arr_img_fb[0];
			$prods['prod_nome']=htmlentities_memo(stripslashes($rs->db_data['Cabecalho']));
			$prods['prod_subtitulo']=htmlentities_memo(stripslashes($rs->db_data['Subtitulo']));

			$prods['prod_descricao']=converterPontoParaTraco(limpa_editor_lixo(stripslashes(strlen($rs->db_data['Texto1']) > 300 ? html_cut($rs->db_data['Texto1'],297)."... " : $rs->db_data['Texto1'])));
			$prods['prod_precos']=get_produtc_price($prod_id);
			$prods['prod_descricao2']=converterPontoParaTraco($rs->db_data['Texto1']);

			$prods['prod_features']=converterPontoParaTraco($rs->db_data['Texto1']);
			$prods['prod_tempo_entrega']=converterPontoParaTraco($rs->db_data['tempo_entrega']);

			$prods['prod_garantia']=limpa_editor_lixo(stripslashes($rs->db_data['Tamanho']));
			$prods['prod_como_funciona']=converterPontoParaTraco($rs->db_data['Texto3']);
			$prods['prod_envio']=converterPontoParaTraco($rs->db_data['Texto4']);
			$prods['prod_customizado_titulo']=htmlentities_memo(stripslashes($rs->db_data['Cabecalho_Texto5']));
			$prods['prod_customizado']=converterPontoParaTraco($rs->db_data['Texto5']);
			// $prods['prod_tabelas']=limpa_editor_lixo(stripslashes($rs->db_data['Cor']));
			$prods['prod_id_marca']=$marca;
			$prods['prod_marca']=get_produtc_brand($marca);
			$prods['prd_imgs']=array('img' => $arr_img, 'img_cart' => $arr_img_cart, 'img_med' => $arr_img_med, 'img_new' => $arr_img_new, 'img_news' => $arr_img_news, 'img_fb' => $arr_img_fb);

			/* ETIQUETAS ENERGETICAS */
			// if(isset($P_CONF) && $P_CONF['tem_etiquetas_energeticas'] == 1)
			// {
				$prods['u_catetiq']=$rs->db_data['u_catetiq'];
				$prods['u_coretiq']=$rs->db_data['u_coretiq'];
				if($rs->db_data['u_imagetiq'] != '' && file_exists($GLOBALS['site_shell_url'].'files/products/EE/'.$rs->db_data['u_imagetiq'])) $prods['u_imagetiq']=SITE_HTTP_URL.'files/products/EE/'.$rs->db_data['u_imagetiq'];
				else $prods['u_imagetiq']='';

				$prods['prod_video']=$rs->db_data['Video'];
				$prods['prod_coree'] =$rs->db_data['corEE'];

				if($rs->db_data['ee_ext'] && file_exists($GLOBALS['site_shell_url'].'files/products/EE/'.$prod_id.'_1.'.$rs->db_data['ee_ext'])) $prods['prod_ee'] =$GLOBALS['site_http_url'].'files/products/EE/'.$prod_id.'_1.'.$rs->db_data['ee_ext'];
				else if($rs->db_data['ee_ext'] && file_exists($GLOBALS['site_shell_url'].'files/products/EE/'.$prod_id.'_1.lnk')) $prods['prod_ee'] =SITE_HTTP_URL.'files/EE/'.$prod_id.'_1.'.$rs->db_data['ee_ext'];

				if($rs->db_data['ue_ext'] && file_exists($GLOBALS['site_shell_url'].'files/products/UE/'.$prod_id.'_1.'.$rs->db_data['ue_ext'])) $prods['prod_ue'] =$GLOBALS['site_http_url'].'files/products/UE/'.$prod_id.'_1.'.$rs->db_data['ue_ext'];
				else if($rs->db_data['ue_ext'] && file_exists($GLOBALS['site_shell_url'].'files/products/UE/'.$prod_id.'_1.lnk')) $prods['prod_ue'] =SITE_HTTP_URL.'files/UE/'.$prod_id.'_1.'.$rs->db_data['ue_ext'];
				if($rs->db_data['dt_ext'] && file_exists($GLOBALS['site_shell_url'].'files/products/DT/'.$prod_id.'_1.'.$rs->db_data['dt_ext'])) $prods['prod_dt']=$GLOBALS['site_http_url'].'files/products/DT/'.$prod_id.'_1.'.$rs->db_data['dt_ext'];
				else if($rs->db_data['dt_ext'] && file_exists($GLOBALS['site_shell_url'].'files/products/DT/'.$prod_id.'_1.lnk')) $prods['prod_dt'] =SITE_HTTP_URL.'files/DT/'.$prod_id.'_1.'.$rs->db_data['dt_ext'];
			// }

			/* BONUS */
			if(isset($P_CONF) && $P_CONF['tem_bonus'] == 1) $prods['BONUS']=show_prod_points($prod_id, $prods['prod_precos']);

			/* PERSONALIZACAO PRODUTO */
			if(isset($P_CONF) && $P_CONF['tem_personalizacao'] == 1) $prods['PERSONALIZACAO']=show_personalizao($personalizacao);
		}
		$rs->db_close();
	}
	return $prods;
}
function filtros_ficha_produto_verifica($prod_id=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$obj2=new DataObj; $filtros=array();$return='';
	$sql2='
			SELECT
				fp.cat_id, fp.valor_id, fp.filtro_area
			FROM
				filters_products fp
			WHERE
				prod_id='.$prod_id.'
				AND fp.filtros_rel2 <> ""
				AND fp.filtro_active=1
				AND (fp.filtro_area=1 OR fp.filtro_area=2)
			GROUP BY
				fp.valor_id, fp.cat_id
			Order By
				fp.filtro_id asc
			';

	$obj2->db_open($db_link,$DB_name,$sql2);
	$a=0;
	if(!$obj2->EOF()) $a=1;
	$obj2->db_close();
	return $a;
}

function show_personalizao($personalizacao=array())
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$dados=new DataObj;
	$return=array();

	// print_r($personalizacao);
	if(!empty($personalizacao))
	{
		$OR=''; $sql_or='';
		for($a=0; $a<(migration_count($personalizacao)-1); $a++)
		{
			if($a > 0) $OR .= ' OR pa.bloco_id='.$personalizacao[$a];
			else  $OR .= ' pa.bloco_id='.$personalizacao[$a];
		}
		if($OR!='') $sql_or='('.$OR.')';


		$sql='
			SELECT
				pa.bloco_id, pa.zona_id, pal.bloco_titulo, pal.bloco_morada
			FROM
				personalizacao pa
				INNER JOIN personalizacao_lang pal ON pal.bloco_id=pa.bloco_id
			WHERE
				';
		$sql .= $sql_or;
		$sql .= '
				AND bloco_ativo=1
				AND pal.bloco_lang="'.$GLOBALS['admin_lang'].'"

			';
			// echo $sql;
		$dados->db_open($db_link,$DB_name,$sql);
		if(!$dados->EOF())
		{
			while(!$dados->EOF())
			{
				$return[$dados->db_data['zona_id']]=array('id' => $dados->db_data['bloco_id'], 'nome' => $dados->db_data['bloco_titulo'], 'descricao' => $dados->db_data['bloco_morada']);

				$dados->db_next();
			}
		}
		$dados->db_close();
	}
	return $return;
}



function converterPontoParaTraco($campo)
{
	$campo=limpa_editor_lixo(stripslashes($campo));

	$campo=str_replace('QUALIDADE DE IMAGEM:','<b>QUALIDADE DE IMAGEM:</b>',$campo);
	$campo=str_replace('QUALIDADE DE SOM','<b>QUALIDADE DE SOM</b>',$campo);
	$campo=str_replace('Acessórios Incluidos:','<b>Acessórios Incluidos:</b>',$campo);
	$campo=str_replace('QUALIDADE DE IMAGEM:','<b>QUALIDADE DE IMAGEM:</b>',$campo);


	return $campo;
}
function get_produtc_new($tipo='', $limit=0, $rel=0, $fam=0)
{
	$db_link=db_opendb_conection($GLOBALS['DB_host'],$GLOBALS['DB_user'],$GLOBALS['DB_pass']);
	$rs=new DataObj;
	if($rel==1)
	{
		$sql='SELECT PO.ID_Prod2 as ID, P.Ref, P.ID_ORG, P.img_ext, P.Preco1, P.Destaque, PL.Cabecalho, PL.Texto1, PL.Texto2, PL.Texto3, PL.Cor as Trailer
		FROM products AS P
		INNER JOIN products_lang AS PL ON PL.ID_PAI=P.ID
		INNER JOIN produtos_opcoes AS PO ON PO.ID_Prod2=P.ID ';
	}
	else
	{
		$sql='SELECT P.ID, P.Ref, P.ID_ORG, P.img_ext, P.Preco1, P.Destaque, PL.Cabecalho, PL.Texto1, PL.Texto2, PL.Texto3, PL.Cor as Trailer
		FROM products AS P
		INNER JOIN products_lang AS PL ON PL.ID_PAI=P.ID';
	}
	$sql .= ' WHERE P.Aproved=1 AND PL.Lang="'.$GLOBALS['site_lang'].'"';
	if($fam > 0)$sql .= ' AND P.ID_ORG="'.$fam.'"';
	if($tipo == 'novidade')$sql .= ' AND P.Novidade=1 ';
	elseif($tipo == 'destaque')$sql .= ' AND P.Home=1 ';
	if($rel==1)$sql .= ' GROUP BY PO.ID_Prod2 ';
	if($limit > 0)$sql .= ' limit '.$limit.' ';
	$rs->db_open($db_link,$GLOBALS['DB_name'], $sql);
	if(!$rs->EOF())
	{
		$prods=array();
		$i=0;
		while(!$rs->EOF())
		{
			$prod_id=$rs->db_data['ID'];
			$fam_id=$rs->db_data['ID_ORG'];
			$I1=$rs->db_data['img_ext'];
			$ref=$rs->db_data['Ref'];
			$img_file='files/products/'.$prod_id.'_1.'.$I1;
			$img_file_cart='files/products/'.$prod_id.'_1_cart.png';
			$img_file_med='files/products/'.$prod_id.'_1_med.png';
			$img_file_new='files/products/'.$prod_id.'_1_new.png';

			$img_file_cart_cache='files/products/'.$prod_id.'_'.$ordem.'_small_v_'.filemtime($GLOBALS['site_shell_url'].$img_file_cart).'.png';
			$img_file_med_cache='files/products/'.$prod_id.'_'.$ordem.'_thum_v_'.filemtime($GLOBALS['site_shell_url'].$img_file_med).'.png';
			$img_file_new_cache=$img_file_new.'?dp='.filemtime($GLOBALS['site_shell_url'].$img_file_new);

			if(file_exists($GLOBALS['site_shell_url'].$img_file)) $original=date('Y-m-d H:i:s',filemtime($GLOBALS['site_shell_url'].$img_file)); // data/hora em que foi modificada/criada
			if(file_exists($GLOBALS['site_shell_url'].$img_file_cart)) $cart=date('Y-m-d H:i:s',filemtime($GLOBALS['site_shell_url'].$img_file_cart)); //data/hora em que foi modificada/criada
			if(file_exists($GLOBALS['site_shell_url'].$img_file_med)) $med=date('Y-m-d H:i:s',filemtime($GLOBALS['site_shell_url'].$img_file_med)); //data/hora em que foi modificada/criada
			if(file_exists($GLOBALS['site_shell_url'].$img_file_new)) $new=date('Y-m-d H:i:s',filemtime($GLOBALS['site_shell_url'].$img_file_new)); //data/hora em que foi modificada/criada

			if((!file_exists($GLOBALS['site_shell_url'].$img_file_cart) || $cart<$original) && file_exists($GLOBALS['site_shell_url'].$img_file))
			{
				crop_white_space($GLOBALS['site_shell_url'],$img_file,$img_file_cart);
				if(redimencionaImagem($GLOBALS['site_shell_url'],$img_file_cart,50,50,$img_file_cart)){make_transparent($GLOBALS['site_shell_url'],$img_file_cart,$img_file_cart);}
			}
			if((!file_exists($GLOBALS['site_shell_url'].$img_file_med) || $med<$original) && file_exists($GLOBALS['site_shell_url'].$img_file))
			{
				crop_white_space($GLOBALS['site_shell_url'],$img_file,$img_file_med);
				if(redimencionaImagem($GLOBALS['site_shell_url'],$img_file_med,298,298,$img_file_med)){make_transparent($GLOBALS['site_shell_url'],$img_file_med,$img_file_med);}
			}
			if((!file_exists($GLOBALS['site_shell_url'].$img_file_new) || $prd<$original) && file_exists($GLOBALS['site_shell_url'].$img_file))
			{
				crop_white_space($GLOBALS['site_shell_url'],$img_file,$img_file_new);
				if(redimencionaImagem($GLOBALS['site_shell_url'],$img_file_new,140,140,$img_file_new)){make_transparent($GLOBALS['site_shell_url'],$img_file_new,$img_file_new);}
			}

			if(file_exists($GLOBALS['site_shell_url'].$img_file_cart) && $I1!='') $img_file_cart=$GLOBALS['site_http_url'].$img_file_cart_cache;
			else $img_file_cart=$GLOBALS['site_http_url'].'layout/'.PROJETO.'/images/no_photo_cart.png';
			if(file_exists($GLOBALS['site_shell_url'].$img_file_med) && $I1!='') $img_file_med=$GLOBALS['site_http_url'].$img_file_med_cache;
			else $img_file_med=$GLOBALS['site_http_url'].'layout/'.PROJETO.'/images/no_photo2.png';
			if(file_exists($GLOBALS['site_shell_url'].$img_file_new) && $I1!='') $img_file_new=$GLOBALS['site_http_url'].$img_file_new_cache;
			else $img_file_new=$GLOBALS['site_http_url'].'layout/'.PROJETO.'/images/no_photo.png';

			$prods['prod_id'][$i]=$prod_id;
			$prods['fam_id'][$i]=$fam_id;
			$prods['prod_ref'][$i]=$ref;
			$prods['prd_imgm'][$i]=$img_file_cart;
			$prods['prd_imgm_med'][$i]=$img_file_med;
			$prods['prd_imgm_new'][$i]=$img_file_new;
			$prods['prod_nome'][$i]=htmlentities_memo(stripslashes($rs->db_data['Cabecalho']));
			$prods['prod_descricao'][$i]=str_replace(". ",'.<br>',str_replace("\n",'<br>',limpa_editor_lixo(stripslashes(strlen($rs->db_data['Texto1']) > 195 ? substr($rs->db_data['Texto1'],0,192) : $rs->db_data['Texto1']))));
			$prods['prod_descricao2'][$i]=str_replace(". ",'.<br>',str_replace("\n",'<br>',limpa_editor_lixo(stripslashes($rs->db_data['Texto1']))));
			$prods['prod_features'][$i]=str_replace(". ",'.<br>',str_replace("\n",'<br>',limpa_editor_lixo(stripslashes($rs->db_data['Texto3']))));
			$prods['prod_precos'][$i]=get_produtc_price($prod_id);
			$rs->db_next();
			$i++;
		}
	}
	$rs->db_close();
	return $prods;
}
function show_brands()
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new Dataobj;
	$sql_enc="SELECT b.ID, b.img_ext2, bl.Nome FROM brands b INNER JOIN brands_lang bl ON bl.ID_PAI=b.ID WHERE Visivel=1";
	$rs->db_open($db_link,$DB_name,$sql_enc);
	$seo=seo('pages.php?page_id='.$GLOBALS['catalog_page_id']);
	$brand_list ='';
	while(!$rs->EOF())
	{
		$target='?brand='.$rs->db_data['ID'];
		 $brand_list .='<a href="m-'.$rs->db_data['ID'].'-'.limpa_special($rs->db_data['Nome']).'-'.$GLOBALS['site_lang'].'"><div style="float:left; padding:5px"><img alt="" title="" src="'.$GLOBALS['site_http_url'].'files/brands/'.$rs->db_data['ID'].'_2.'.$rs->db_data['img_ext2'].'" ></div></a>';

		$rs->db_next();
	}
	$rs->db_close();
	return $brand_list;
}
function get_family_info($fam_id)
{
	$db_link=db_opendb_conection($GLOBALS['DB_host'],$GLOBALS['DB_user'],$GLOBALS['DB_pass']);
	$rs=new DataObj;
	if(isset($fam_id) && $fam_id > 0)
	{
		$and=' AND P.ID='.$fam_id;
		$sql='
				SELECT
					P.ID,
					P.ID_ORG,
					P.Download,
					PL.Cabecalho,
					PL.Cabecalho2
				FROM
					products_families AS P
					INNER JOIN products_families_lang AS PL ON PL.ID_PAI=P.ID
				WHERE
					P.visivel=1 '.$and.'
					AND PL.Lang="'.$GLOBALS['site_lang'].'"
				ORDER by P.Ordem Asc';
		$rs->db_open($db_link,$GLOBALS['DB_name'], $sql);
		if(!$rs->EOF())
		{
			$fam_id=$rs->db_data['ID'];
			$fam_parent=$rs->db_data['ID_ORG'];
			if($rs->db_data['Cabecalho2']) $fam_nome=htmlentities_memo(stripslashes($rs->db_data['Cabecalho2']));
			else $fam_nome=htmlentities_memo(stripslashes($rs->db_data['Cabecalho']));
			$fams['fam_id']=$fam_id;
			$fams['fam_parent']=$fam_parent;
			$fams['fam_nome']=limpa_editor_lixo(stripslashes($fam_nome));
			$fams['reparacoes']=$rs->db_data['Download'];
		}
		$rs->db_close();
	}
	return $fams;
}
function get_product_families($id_pai)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$m_http_url_images,$site_http_url,$tema,$site_lang;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new Dataobj; $margem=0;
    $sql='SELECT pf.ID, pf.ID_ORG, pf.MargemCli FROM products_families pf WHERE pf.visivel=1 AND pf.ID='.$id_pai;
    $rs->db_open($db_link,$DB_name,$sql);
    if(!$rs->EOF())
	{
		if($rs->db_data['MargemCli'] != 0) $margem=$rs->db_data['MargemCli'];
		else $margem=get_product_families($rs->db_data['ID_ORG']);
    }
    $rs->db_close();
	return $margem;
}
function retiraiva($valor_original=0, $iva_p=0)
{
	$valor_final=$valor_original;
	if($valor_original > 0)
	{
		if($iva_p > 0) $iva=$iva_p;
		else $iva=$GLOBALS['iva_default'];
		$valor=$valor_original;
		$perc=1 + ($iva / 100);
		$valor_final=$valor / $perc;
	}
	return $valor_final;
}
function get_produtc_price($prod_id, $prod_obj_id='')
{
	$db_link=db_opendb_conection($GLOBALS['DB_host'],$GLOBALS['DB_user'],$GLOBALS['DB_pass']);
	$rs=new DataObj;$rs2=new DataObj;
	if(isset($prod_id) && $prod_id > 0)
	{
		$dados_cliente=array(); $revenda='';

		if(isset($_SERVER['REQUEST_URI']) && !substr_count($_SERVER['REQUEST_URI'], '/admin/'))
		{
			$dados_cliente=cliente_logado();
			if(is_array($dados_cliente) && !empty($dados_cliente)) $revenda=$dados_cliente['Grupo'];
		}


		if (defined('CARRINHO_CONF')) $carrinho_conf=unserialize(CARRINHO_CONF); else $carrinho_conf=array();

		// print_r($carrinho_conf);

		$preco_revenda = 0;

		$sql_rev='
				SELECT
					obj_pvp
				FROM
					products_objs
					INNER JOIN products on products.ID=products_objs.obj_type_id
				WHERE
					obj_type="products"
					AND obj_type_id="'.$prod_id.'"
					';

		$sql_rev .= ' AND obj_val2="2" ';
		$sql_rev .=' AND products_objs.obj_pvp > 0';
		if($prod_obj_id > 0) $sql_rev .=' AND products_objs.obj_id="'.$prod_obj_id.'"';
		$sql_rev .= '
				ORDER BY
					products_objs.obj_pvp ASC
				LIMIT 1
				';
		$rs->db_open($db_link,$GLOBALS['DB_name'], $sql_rev);
		if(!$rs->EOF())
		{
			$preco_revenda = $rs->db_data['obj_pvp'];

		}
		$rs->db_close();



		$sql='
				SELECT
					products.encomenda_sem_stock, obj_iva, obj_iva_txt, obj_pvp, obj_promo, obj_promo_ativo, obj_promo_data,
					obj_stock, products.Ref as Cabecalho, products.udtime, obj_destaque, obj_destaque_data, obj_travelsize, obj_novo, obj_novo_data, obj_outlet,
					obj_outlet_data, obj_dia, obj_dia_data, estados_produto, grau, fornecedor_importacao
				FROM
					products_objs
					INNER JOIN products on products.ID=products_objs.obj_type_id
				WHERE
					obj_type="products"
					AND obj_type_id="'.$prod_id.'"
					';
				if($revenda > 0)
				{
					$sql .= ' AND obj_val2="'.$revenda.'" ';
				}
				else
				{
					$sql .= ' AND obj_val2=0';
				}

		$sql .=' AND products_objs.obj_pvp > 0';
		if($prod_obj_id > 0) $sql .=' AND products_objs.obj_id="'.$prod_obj_id.'"';

		$sql .= '
				ORDER BY
					products_objs.obj_pvp ASC
				LIMIT 1
				';
		$rs->db_open($db_link,$GLOBALS['DB_name'], $sql);
		if($rs->EOF())
		{
			$rs->db_close();

			$sql='
				SELECT
					products.encomenda_sem_stock, obj_iva, obj_iva_txt, obj_pvp, obj_promo, obj_promo_ativo, obj_promo_data,
					obj_stock, products.Ref as Cabecalho, products.udtime, obj_destaque, obj_destaque_data, obj_travelsize, obj_novo, obj_novo_data, obj_outlet,
					obj_outlet_data, obj_dia, obj_dia_data, estados_produto, grau, fornecedor_importacao
				FROM
					products_objs
					INNER JOIN products on products.ID=products_objs.obj_type_id
				WHERE
					obj_type="products"
					AND obj_type_id="'.$prod_id.'"
					';

			$sql .= ' AND obj_val2=0';

			if($prod_obj_id > 0) $sql .=' AND products_objs.obj_id="'.$prod_obj_id.'"';

			$rs->db_open($db_link,$GLOBALS['DB_name'], $sql);

			$sql .= '
				ORDER BY
					products_objs.obj_pvp ASC
				LIMIT 1
				';

		}

		if(!$rs->EOF())
		{



			$preco 		= $rs->db_data['obj_pvp'];
			$precopromo = $rs->db_data['obj_promo'];
			$encomenda_sem_stock = $rs->db_data['encomenda_sem_stock'];
			$fornecedor_importacao = $rs->db_data['fornecedor_importacao'];
			$obj_iva = 0; $obj_iva = $rs->db_data['obj_iva'];
			$obj_iva_txt = ''; $obj_iva_txt = $rs->db_data['obj_iva_txt'];
			$tem_iva = 0;
			if($rs->db_data['obj_iva'] <= 0  && $rs->db_data['obj_iva_txt'] !='' && $fornecedor_importacao == 'dotbright')
			{

			}
			else
			{
				$tem_iva = 1;

			}

			if($fornecedor_importacao == 'dotbright')
			{
				if($preco_revenda > 0 && $preco_revenda < $preco) $preco = ($preco_revenda + 4)*1.10;


				/*if($preco_revenda > $preco) $preco_final = $preco;
				else
				{
					$preco_final = ($preco_revenda + 4);

					if(isset($_GET['test']))
					{
						// echo 'sql: '.$sql_rev.'<br>';
						echo 'preco revenda: '.$preco_revenda.'<br>';
						echo 'preco publico: '.$preco.'<br>';
						echo 'preco_revenda + 4: '.$preco_final.'<br>';
					}
					if($preco_final < $preco) {}
					else $preco = $preco_final;
				}*/

			}
			else
			{

				if($fornecedor_importacao == 'jpsacouto')
				{
					$preco = $preco+(5*1.23);//valor de portes
					if($precopromo>0)$precopromo = $precopromo+(5*1.23);//valor de portes
				}

				// echo 'tem_iva: '.($fornecedor_importacao !='dotbright' && $rs->db_data['obj_iva'] == 0 ? $GLOBALS['iva_default'] : $rs->db_data['obj_iva']).'<br>';

				// estados_produto
				/* $tem_iva=0;
				if($rs->db_data['estados_produto'] == 2) // USADO
				{
					$preco 		= retiraiva($rs->db_data['obj_pvp'], $rs->db_data['obj_iva']);
					$precopromo=retiraiva($rs->db_data['obj_promo'], $rs->db_data['obj_iva']);
				}
				elseif($rs->db_data['estados_produto'] == 1) // SEMI-NOVO
				{
					$preco 		= retiraiva($rs->db_data['obj_pvp'], $rs->db_data['obj_iva']);
					$precopromo=retiraiva($rs->db_data['obj_promo'], $rs->db_data['obj_iva']);
				}
				else
				{
					$preco 		= $rs->db_data['obj_pvp'];
					$precopromo=$rs->db_data['obj_promo'];
					$tem_iva=1;
				} */




				// NECESSITAMOS DE SABER O ID_ORG DO PRODUTO
				$sql='select pfo.ID_ORG from products p inner join products_families_obj pfo on p.ID=pfo.ID_PROD where p.ID='.$prod_id;
				$rs2->db_open($db_link,$GLOBALS['DB_name'],$sql);
				if(!$rs2->EOF()) $cat=$rs2->db_data['ID_ORG'];
				$rs2->db_close();

				// VAMOS VERIFICAR SE AS FAMILIAS DO PRODUTO TEM ALGUMA MARGEM
				$margem=get_product_families($cat);

				// VAMOS COLOCAR MARGEM
				$pc=$preco;
				if($margem != 0 && $preco > 0) $preco=$preco + ($preco * ($margem / 100));
				if($margem != 0 && $precopromo > 0) $precopromo=$precopromo + ($precopromo * ($margem / 100));

			}
			// echo 'obj_iva: '.($fornecedor_importacao !='dotbright' ? $GLOBALS['iva_default'] : $obj_iva);

			if($rs->db_data['obj_promo'] > 0 && $rs->db_data['obj_promo_ativo']==1) // && $preco > $precopromo
			{
				return array(
							'Modelo' 			=> htmlentities_memo(stripslashes($rs->db_data['Cabecalho'])),
							'Medida' 			=> '',//htmlentities_memo(stripslashes($rs->db_data['Texto1'])),
							'PVP' 				=> $precopromo,
							'PC' 				=> $pc,
							'PRECO_ANTIGO' 		=> $preco,
							'STOCK' 			=> $rs->db_data['obj_stock'],
							'PROMOCAO' 			=> $rs->db_data['obj_promo_ativo'],
							'PROMOCAODT' 		=> $rs->db_data['obj_promo_data'],
							'DESTAQUE' 			=> $rs->db_data['obj_destaque'],
							'DESTAQUEDT' 		=> $rs->db_data['obj_destaque_data'],
							'OUTLET' 			=> $rs->db_data['obj_outlet'],
							'OUTLETDT' 			=> $rs->db_data['obj_outlet_data'],
							'DODIA' 			=> $rs->db_data['obj_dia'],
							'DODIADT' 			=> $rs->db_data['obj_dia_data'],
							'NOVO' 				=> $rs->db_data['obj_novo'],
							'NOVODT' 			=> $rs->db_data['obj_novo_data'],
							'IVA' 				=> ($obj_iva ==0 ? $GLOBALS['iva_default'] : $obj_iva),
							'IVA_TXT' 			=> $rs->db_data['obj_iva_txt'],
							'GRAU' 				=> $rs->db_data['grau'],
							'UDTIME'			=> $rs->db_data['udtime'],
							'TEM_IVA' 			=> $tem_iva,
							'PODE_ENCOMENDAR' 	=> (isset($carrinho_conf['tem_enc_sem_stock']) && $carrinho_conf['tem_enc_sem_stock'] == 1 ? 1 : $encomenda_sem_stock),
							'fornecedor_importacao' =>$fornecedor_importacao
							);
			}
			elseif($preco_mercado > 0 && $preco_mercado > $preco) // && $preco > $precopromo
			{
				return array(
							'Modelo' 			=> htmlentities_memo(stripslashes($rs->db_data['Cabecalho'])),
							'Medida' 			=> '',//htmlentities_memo(stripslashes($rs->db_data['Texto1'])),
							'PC' 				=> $pc,
							'PVP' 				=> $preco,
							'PRECO_ANTIGO' 		=> $preco_mercado,
							'STOCK' 			=> $rs->db_data['obj_stock'],
							'PROMOCAO' 			=> 2,
							'PROMOCAODT' 		=> $rs->db_data['obj_promo_data'],
							'DESTAQUE' 			=> $rs->db_data['obj_destaque'],
							'DESTAQUEDT' 		=> $rs->db_data['obj_destaque_data'],
							'OUTLET' 			=> $rs->db_data['obj_outlet'],
							'OUTLETDT' 			=> $rs->db_data['obj_outlet_data'],
							'DODIA' 			=> $rs->db_data['obj_dia'],
							'DODIADT' 			=> $rs->db_data['obj_dia_data'],
							'NOVO' 				=> $rs->db_data['obj_novo'],
							'NOVODT' 			=> $rs->db_data['obj_novo_data'],
							'IVA' 				=> ($obj_iva ==0 ? $GLOBALS['iva_default'] : $obj_iva),
							'IVA_TXT' 			=> $rs->db_data['obj_iva_txt'],
							'GRAU' 				=> $rs->db_data['grau'],
							'UDTIME'			=> $rs->db_data['udtime'],
							'TEM_IVA' 			=> $tem_iva,
							'PODE_ENCOMENDAR' 	=> (isset($carrinho_conf['tem_enc_sem_stock']) && $carrinho_conf['tem_enc_sem_stock'] == 1 ? 1 : $encomenda_sem_stock),
							'fornecedor_importacao' =>$fornecedor_importacao
							);
			}
			else
			{
				return array(
							'Modelo' 			=> htmlentities_memo(stripslashes($rs->db_data['Cabecalho'])),
							'Medida' 			=> '',//htmlentities_memo(stripslashes($rs->db_data['Texto1'])),
							'PC' 				=> $pc,
							'PVP' 				=> $preco,
							'PRECO_ANTIGO' 		=> 0,
							'STOCK' 			=> $rs->db_data['obj_stock'],
							'PROMOCAO' 			=> $rs->db_data['obj_promo_ativo'],
							'PROMOCAODT' 		=> $rs->db_data['obj_promo_data'],
							'DESTAQUE' 			=> $rs->db_data['obj_destaque'],
							'DESTAQUEDT' 		=> $rs->db_data['obj_destaque_data'],
							'OUTLET' 			=> $rs->db_data['obj_outlet'],
							'OUTLETDT' 			=> $rs->db_data['obj_outlet_data'],
							'DODIA' 			=> $rs->db_data['obj_dia'],
							'DODIADT' 			=> $rs->db_data['obj_dia_data'],
							'NOVO' 				=> $rs->db_data['obj_novo'],
							'NOVODT' 			=> $rs->db_data['obj_novo_data'],
							'IVA' 				=> ($obj_iva ==0 ? $GLOBALS['iva_default'] : $obj_iva),
							'IVA_TXT' 			=> $rs->db_data['obj_iva_txt'],
							'GRAU' 				=> $rs->db_data['grau'],
							'UDTIME'			=> $rs->db_data['udtime'],
							'TEM_IVA' 			=> $tem_iva,
							'PODE_ENCOMENDAR' 	=> (isset($carrinho_conf['tem_enc_sem_stock']) && $carrinho_conf['tem_enc_sem_stock'] == 1 ? 1 : $encomenda_sem_stock),
							'fornecedor_importacao' =>$fornecedor_importacao
							);
			}
		}
		$rs->db_close();
	}
	return;
}

function buscacategoriaTipoeNomex($ID)
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$dados=new DataObj;
		$sql="SELECT filters_categories.category_type, filters_categories_lang.category_name FROM filters_categories INNER JOIN filters_categories_lang ON filters_categories_lang.category_id=filters_categories.category_id  WHERE filters_categories.category_id='$ID'";
		// echo $sql;
		$dados->db_open($db_link,$DB_name,$sql);
		$dados->db_close();

		return array('category_type' => $dados->db_data["category_type"] , 'category_name' => $dados->db_data["category_name"]);
	}

	function buscavalorfiltrosx($ID)
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$dados=new DataObj;
		$sql="SELECT values_name from filters_values_lang where values_id='$ID' and values_lang='".$GLOBALS['site_lang']."'";
		$dados->db_open($db_link,$DB_name,$sql);
		return $dados->db_data["values_name"];
		$dados->db_close();
	}

function get_produtc_brand($marca_id)
{
	$db_link=db_opendb_conection($GLOBALS['DB_host'],$GLOBALS['DB_user'],$GLOBALS['DB_pass']);
	$rs=new DataObj;
	if(isset($marca_id) && $marca_id > 0)
	{
		$sql='SELECT
					brands.ID, brands.img_ext, brands.img_ext2, brands_lang.Nome
				FROM
					brands
					INNER JOIN brands_lang on brands_lang.ID_PAI=brands.ID
				WHERE
					brands.ID="'.$marca_id.'"
					AND
					brands.Visivel=1';

		$rs->db_open($db_link,$GLOBALS['DB_name'], $sql);
		if(!$rs->EOF())
		{
			$I1=$rs->db_data['img_ext'];
			$I2=$rs->db_data['img_ext2'];

			if($I1 != '')
			{

				$img_file='files/brands/'.$marca_id.'_1.'.$I1;
				$img_file_new='files/brands/'.$marca_id.'_1_new.'.$I1;
				$img_file_shop='files/brands/'.$marca_id.'_1_shop.'.$I1;
				$img_file_small='files/brands/'.$marca_id.'_1_small.'.$I1;


				if(file_exists($GLOBALS['site_shell_url'].$img_file)) $original=date('Y-m-d H:i:s',filemtime($GLOBALS['site_shell_url'].$img_file)); // data/hora em que foi modificada/criada
				if(file_exists($GLOBALS['site_shell_url'].$img_file_new)) $new=date('Y-m-d H:i:s',filemtime($GLOBALS['site_shell_url'].$img_file_new)); //data/hora em que foi modificada/criada
				if(file_exists($GLOBALS['site_shell_url'].$img_file_shop)) $shop=date('Y-m-d H:i:s',filemtime($GLOBALS['site_shell_url'].$img_file_shop)); //data/hora em que foi modificada/criada
				if(file_exists($GLOBALS['site_shell_url'].$img_file_small)) $small=date('Y-m-d H:i:s',filemtime($GLOBALS['site_shell_url'].$img_file_small)); //data/hora em que foi modificada/criada

				if((!file_exists($GLOBALS['site_shell_url'].$img_file_new) || $new<$original) && file_exists($GLOBALS['site_shell_url'].$img_file)){if(redimencionaImagem($GLOBALS['site_shell_url'],$img_file,84,46,$img_file_new)){ cropImage($GLOBALS['site_shell_url'].$img_file_new,$GLOBALS['site_shell_url'].$img_file_new,84,46, 0, '#FFFFFF');}}
				if((!file_exists($GLOBALS['site_shell_url'].$img_file_shop) || $shop<$original) && file_exists($GLOBALS['site_shell_url'].$img_file)){if(redimencionaImagem($GLOBALS['site_shell_url'],$img_file,154,60,$img_file_shop)){ cropImage($GLOBALS['site_shell_url'].$img_file_shop,$GLOBALS['site_shell_url'].$img_file_shop,154,60, 0, '#FFFFFF');}}
				if((!file_exists($GLOBALS['site_shell_url'].$img_file_small) || $small<$original) && file_exists($GLOBALS['site_shell_url'].$img_file)){if(redimencionaImagem($GLOBALS['site_shell_url'],$img_file,80,43,$img_file_small)){ cropImage($GLOBALS['site_shell_url'].$img_file_small,$GLOBALS['site_shell_url'].$img_file_small,80,43, 0, '#FFFFFF');}}

				$vec['marca_img']=$img_file;
				$vec['marca_img_new']=$img_file_new;
				$vec['marca_img_shop']=$img_file_shop;
				$vec['marca_img_small']=$img_file_small;
				$vec['marca_nome']=$rs->db_data['Nome'];
				$vec['marca_id']=$rs->db_data['ID'];


				if($I2 != '')
				{
					$img_file='files/brands/'.$marca_id.'_2.'.$I2;
					$img_file_new='files/brands/'.$marca_id.'_2_new.'.$I2;
					$img_file_shop='files/brands/'.$marca_id.'_2_shop.'.$I2;
					$img_file_small='files/brands/'.$marca_id.'_2_small.'.$I2;

					if(file_exists($GLOBALS['site_shell_url'].$img_file)) $original=date('Y-m-d H:i:s',filemtime($GLOBALS['site_shell_url'].$img_file)); // data/hora em que foi modificada/criada
					if(file_exists($GLOBALS['site_shell_url'].$img_file_new)) $new=date('Y-m-d H:i:s',filemtime($GLOBALS['site_shell_url'].$img_file_new)); //data/hora em que foi modificada/criada
					if(file_exists($GLOBALS['site_shell_url'].$img_file_shop)) $shop=date('Y-m-d H:i:s',filemtime($GLOBALS['site_shell_url'].$img_file_shop)); //data/hora em que foi modificada/criada
					if(file_exists($GLOBALS['site_shell_url'].$img_file_small)) $small=date('Y-m-d H:i:s',filemtime($GLOBALS['site_shell_url'].$img_file_small)); //data/hora em que foi modificada/criada

					if((!file_exists($GLOBALS['site_shell_url'].$img_file_new) || $new<$original) && file_exists($GLOBALS['site_shell_url'].$img_file)){if(redimencionaImagem($GLOBALS['site_shell_url'],$img_file,84,46,$img_file_new)){ cropImage($GLOBALS['site_shell_url'].$img_file_new,$GLOBALS['site_shell_url'].$img_file_new,84,46, 0, '#FFFFFF');}}
					if((!file_exists($GLOBALS['site_shell_url'].$img_file_shop) || $shop<$original) && file_exists($GLOBALS['site_shell_url'].$img_file)){if(redimencionaImagem($GLOBALS['site_shell_url'],$img_file,154,60,$img_file_shop)){ cropImage($GLOBALS['site_shell_url'].$img_file_shop,$GLOBALS['site_shell_url'].$img_file_shop,154,60, 0, '#FFFFFF');}}
					if((!file_exists($GLOBALS['site_shell_url'].$img_file_small) || $small<$original) && file_exists($GLOBALS['site_shell_url'].$img_file)){if(redimencionaImagem($GLOBALS['site_shell_url'],$img_file,80,43,$img_file_small)){ cropImage($GLOBALS['site_shell_url'].$img_file_small,$GLOBALS['site_shell_url'].$img_file_small,80,43, 0, '#FFFFFF');}}

					$vec['marca_img2']=$img_file;
					$vec['marca_img_new2']=$img_file_new;
					$vec['marca_img_shop2']=$img_file_shop;
					$vec['marca_img_small2']=$img_file_small;
					$vec['marca_nome2']=$rs->db_data['Nome'];
					$vec['marca_id2']=$rs->db_data['ID'];
				}
				else // CASO NAO EXISTA IMAGEM _2 VAMOS COLOCAR A IMAGEM DA PRIMEIRA
				{
					$vec['marca_img2']=$img_file;
					$vec['marca_img_new2']=$img_file_new;
					$vec['marca_img_shop2']=$img_file_shop;
					$vec['marca_img_small2']=$img_file_small;
					$vec['marca_nome2']=$rs->db_data['Nome'];
					$vec['marca_id2']=$rs->db_data['ID'];
				}
			}
			else
			{
				$vec['marca_img']='';
				$vec['marca_img_new']='';
				$vec['marca_img_shop']='';
				$vec['marca_img_small']='';
				$vec['marca_nome']=$rs->db_data['Nome'];
				$vec['marca_id']=$rs->db_data['ID'];

				$vec['marca_img2']='';
				$vec['marca_img_new2']='';
				$vec['marca_img_shop2']='';
				$vec['marca_img_small2']='';
				$vec['marca_nome2']=$rs->db_data['Nome'];
				$vec['marca_id2']=$rs->db_data['ID'];
			}

			return $vec;
		}
		else
		{
			$vec['marca_img']='';
			$vec['marca_img_new']='';
			$vec['marca_img_shop']='';
			$vec['marca_img_small']='';
			$vec['marca_nome']='';
			$vec['marca_id']=0;
			$vec['marca_img2']='';
			$vec['marca_img_new2']='';
			$vec['marca_img_shop2']='';
			$vec['marca_img_small2']='';
			$vec['marca_nome2']='';
			$vec['marca_id2']=0;
			return $vec;
		}
		$rs->db_close();
	}
	return;
}
function show_random_novidade()
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$m_http_url_images,$site_http_url,$tema,$site_lang;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new Dataobj;
	$sql='SELECT P.ID, P.Ref, P.ID_ORG, P.img_ext, P.Preco1, PL.Cabecalho FROM products AS P INNER JOIN products_lang AS PL ON PL.ID_PAI=P.ID WHERE P.Aproved=1 AND P.Home=1 AND PL.Lang="'.$GLOBALS['site_lang'].'" ORDER by RAND() LIMIT 1';
	$rs->db_open($db_link,$DB_name,$sql);
	if(!$rs->EOF())
	{
		$prods=get_produtc_info($rs->db_data['ID']);
		if($prods != NULL)
		{
			$imgs=$prods['prd_imgs_small'];
			$precos=$prods['prod_precos'];
			echo '<a href="'.seo('pages.php?page_id='.$GLOBALS['products_page_id'].'&prod_id='.$rs->db_data['ID'], $rs->db_data['ID'], 2).'">';
			if($imgs['img1_med']) $img=$imgs['img1_med'];
			elseif($imgs['img2_med']) $img=$imgs['img2_med'];
			elseif($imgs['img3_med']) $img=$imgs['img3_med'];
			elseif($imgs['img4_med']) $img=$imgs['img4_med'];
			else $img=$GLOBALS['site_http_url'].'layout/'.PROJETO.'/images/no_photo.png';
			echo '<img src="'.$img.'" width="160" title="'.$rs->db_data['Cabecalho'].'"><br>';
			echo  htmlentities_memo(stripslashes($rs->db_data['Cabecalho'])).'<br>';
			echo '<div class="newProdsideboxPrice">&euro;&nbsp;'.number_format($rs->db_data['Preco1'],2,'.',' ').'</div></a>';
		}
	}
	$rs->db_close();
}

function show_breadcrums()
{
	$zindex=50;
	$zindex2=51;
	$result='';
	$nome_prod='';
	$str='';
	$p_seo='#';
	if(isset($_GET['cat'])) $cat=$_GET['cat'];
	global $DB_host,$DB_user,$DB_pass,$DB_name,$m_http_url_images,$site_http_url,$tema,$site_lang;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new Dataobj;
	if(isset($_GET['prod_id']) && $_GET['prod_id'] > 0)
	{
		$sql='select pfo.ID_ORG, (pl.Cabecalho) from products p inner join products_lang pl on p.ID=pl.ID_PAI inner join products_families_obj pfo on p.ID=pfo.ID_PROD where pl.Lang="'.$GLOBALS['site_lang'].'" and p.ID='.$_GET['prod_id'];
		$rs->db_open($db_link,$DB_name,$sql);
		if(!$rs->EOF())
		{
			$cat=$rs->db_data['ID_ORG'];
			$nome_prod=htmlentities_memo(stripslashes(upper_str($rs->db_data['Cabecalho'])));
		}
		$rs->db_close();
	}
	if(isset($cat) && $cat > 0)
	{
		$p_seo=seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$cat,$cat,1);
		$sql='select pf.ID, pf.ID_ORG, (pfl.Cabecalho), (pfl.Cabecalho2) from products_families pf inner join products_families_lang pfl on (pf.ID=pfl.ID_PAI) where pf.visivel=1 and pfl.Lang="'.$GLOBALS['site_lang'].'" and pf.ID='.$cat;
		// echo $sql.'<br />';
		$rs->db_open($db_link,$DB_name,$sql);
		if(!$rs->EOF())
		{
			$p_seo=seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$rs->db_data['ID'],$rs->db_data['ID'],1);
			if($rs->db_data['ID_ORG'] != 0)
			{
				$str=show_breadcrums_recursivo($rs->db_data['ID_ORG'],($zindex+1));
				$zindex2=$zindex++;

				if($nome_prod) $cl='';
				else $cl='color:#000';

				if($rs->db_data['Cabecalho2'])  $str .= '<li>  <a onclick="clean_filters();return true;" style="z-index:'.$zindex2.';'.$cl.'" href="'.$p_seo.'">'.htmlentities_memo(stripslashes(upper_str($rs->db_data['Cabecalho2']))).'</a></li>';
				else $str .= '<li>  <a onclick="clean_filters();return true;" style="z-index:'.$zindex2.';'.$cl.'" href="'.$p_seo.'">'.htmlentities_memo(stripslashes(upper_str($rs->db_data['Cabecalho']))).'</a></li>';
			}
			else
			{
				$zindex2=$zindex++;

				if($rs->db_data['Cabecalho2'])  $str='<li>  <a onclick="clean_filters();return true;" class="HvRm" href="'.$p_seo.'">'.htmlentities_memo(stripslashes(upper_str($rs->db_data['Cabecalho2']))).'</a></li>';
				else $str='<li>  <a onclick="clean_filters();return true;" style="z-index:'.$zindex2.'" href="'.$p_seo.'">'.htmlentities_memo(stripslashes(upper_str($rs->db_data['Cabecalho']))).'</a></li>';
			}

		}
	}

	$result.='<ul class="crumbs">';
	$result.='<li class="first"><a href="'.$GLOBALS['site_http_url'].'" style="z-index:52"><span></span>'.upper_str(getLinguas('key_inicio',$GLOBALS['site_lang'])).'</a></li>';

	$result.=$str;
	if(isset($_GET['tipo_catalogo']) && $_GET['tipo_catalogo']=='novidade') $result.='<li>  <a style="z-index:'.($zindex2).'" href="'.$p_seo.'" onclick="return false;">NOVIDADES</a></li>';
	elseif(isset($_GET['tipo_catalogo']) && $_GET['tipo_catalogo']=='promocao') $result.='<li>  <a style="z-index:'.($zindex2).'" href="'.$p_seo.'" onclick="return false;">PROMOÇÔES</a></li>';
	if($nome_prod) $result.= '<li>  <a style="z-index:'.($zindex2-1).';color:#000" href="'.$p_seo.'" onclick="return false;">'.$nome_prod.'</a></li>';
	$result.='</ul>';

	return $result;
}

function show_breadcrums_recursivo($id_pai, $zindex=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$m_http_url_images,$site_http_url,$tema,$site_lang;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new Dataobj;
    $sql='select pf.ID, pf.ID_ORG, (pfl.Cabecalho) from products_families pf inner join products_families_lang pfl on (pf.ID=pfl.ID_PAI) where pf.visivel=1  and pfl.Lang="'.$GLOBALS['site_lang'].'" and pf.ID='.$id_pai;
	// echo $sql.'<br />';
    $rs->db_open($db_link,$DB_name,$sql);
    $str='';
    if(!$rs->EOF())
	{
    	$p_seo=str_replace($GLOBALS['site_http_url'],'',seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$rs->db_data['ID'],$rs->db_data['ID'],1));
		if($rs->db_data['ID_ORG']==0)
		{
			$str='<li>  <a onclick="clean_filters();return true;" style="z-index:'.$zindex.'" href="'.$p_seo.'">'.htmlentities_memo(stripslashes(upper_str($rs->db_data['Cabecalho'],"UTF-8"))).'</a></li>'.$str;
		}
		else
		{
			$str='<li>  <a onclick="clean_filters();return true;" style="z-index:'.$zindex.'" href="'.$p_seo.'">'.htmlentities_memo(stripslashes(upper_str($rs->db_data['Cabecalho'],"UTF-8"))).'</a></li>'.$str;
			$str=show_breadcrums_recursivo($rs->db_data['ID_ORG'], ($zindex+1)).$str;
		}
	}
	$rs->db_close();
	return $str;
}
function upper_str($str)
{
  $str=str_replace("á","Á",$str);  $str=str_replace("à","À",$str);  $str=str_replace("â","Â",$str);  $str=str_replace("ä","Ä",$str); $str=str_replace("ã","Ã",$str);
  $str=str_replace("é","É",$str);  $str=str_replace("è","È",$str);  $str=str_replace("ê","Ê",$str);  $str=str_replace("ë","Ë",$str);
  $str=str_replace("í","Í",$str);  $str=str_replace("ì","Ì",$str);  $str=str_replace("î","Î",$str);  $str=str_replace("ï","Ï",$str);
  $str=str_replace("ó","Ó",$str);  $str=str_replace("ò","Ò",$str);  $str=str_replace("ô","Ô",$str);  $str=str_replace("ö","Ö",$str); $str=str_replace("õ","Õ",$str);
  $str=str_replace("ú","Ú",$str);  $str=str_replace("ù","Ù",$str);  $str=str_replace("û","Û",$str);  $str=str_replace("ü","Ü",$str);
  $str=str_replace("ç","Ç",$str);
  return mb_strtoupper(ltrim(rtrim($str)));
}
function encontraFamiliasRecursiva($id_pai){
	global $DB_host,$DB_user,$DB_pass,$DB_name,$m_http_url_images,$site_http_url,$tema,$site_lang;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new Dataobj;
    $sql='select pf.ID, pf.ID_ORG, pfl.Cabecalho from products_families pf inner join products_families_lang pfl on (pf.ID=pfl.ID_PAI) where pf.visivel=1 and Download=1 and pfl.Lang="'.$GLOBALS['site_lang'].'" and pf.ID_ORG='.$id_pai;
    $rs->db_open($db_link,$DB_name,$sql);
    while(!$rs->EOF()){
    	$array[]=encontraFamiliasRecursiva($rs->db_data['ID']);
    	$array[]=$rs->db_data['ID'];
    	$rs->db_next();
    }
    $rs->db_close();
    return $array;
}
function getProdutosDestaques()
{
	global $site_shell_url,$site_http_url_internal;
	$produtos_destaque='files/produtosdestaque_'.$_SESSION['ss_site_country'].'.php';
	$time_expire=time() - 1*60*1; // Expire Time (1 minute)
	$gerar='';
	if(isset($_GET['gerar']))$gerar=$_GET['gerar'];
	if(($gerar!=1) && ((file_exists($site_shell_url.$produtos_destaque) && filectime($site_shell_url.$produtos_destaque) > $time_expire)))  echo file_get_contents2($site_http_url_internal.$produtos_destaque);
	else
	{
		$destaques=GERA_PRODUTOS_DESTAQUES();
		$file_name=$site_shell_url.$produtos_destaque;
		$fh=fopen($file_name,'w');
		fwrite($fh,$destaques);
		fclose($fh);
		if(file_exists($site_shell_url.$produtos_destaque)) echo file_get_contents2($site_http_url_internal.$produtos_destaque);
	}
}

function getProdutosPromocoes(){
	global $site_shell_url,$site_http_url_internal;
	$produtos_promocao='files/produtospromocao_'.$_SESSION['ss_site_country'].'.php';

	$time_expire=time() - 1*60*1; // Expire Time (1 minute)

	if(file_exists($site_shell_url.$produtos_promocao) && filectime($site_shell_url.$produtos_promocao) > $time_expire)  echo file_get_contents2($site_http_url_internal.$produtos_promocao);
	else
	{
		$promos=GERA_PRODUTOS_PROMOCAO();

		$file_name=$site_shell_url.$produtos_promocao;
		$fh=fopen($file_name,'w');
		fwrite($fh,$promos);
		fclose($fh);
		if(file_exists($site_shell_url.$produtos_promocao)) echo file_get_contents2($site_http_url_internal.$produtos_promocao);
	}
}
function getListaMarcas()
{
	global $site_shell_url,$site_http_url_internal;
	$marcas_destaque='files/marcasdestaque.php';

	$time_expire=time() - 1*60*1; // Expire Time (1 minute)

	if(isset($_GET['gerar']))$gerar=$_GET['gerar'];
	if(($gerar!=1) && ((file_exists($site_shell_url.$marcas_destaque) && filectime($site_shell_url.$marcas_destaque) > $time_expire)))  echo file_get_contents2($site_http_url_internal.$marcas_destaque);
	else
	{
		$marcas=GERA_MARCAS_DESTAQUE();
		$file_name=$site_shell_url.$marcas_destaque;
		$fh=fopen($file_name,'w');
		fwrite($fh,$marcas);
		fclose($fh);
		if(file_exists($site_shell_url.$marcas_destaque)) echo file_get_contents2($site_http_url_internal.$marcas_destaque);
	}
}
function GERA_MARCAS_DESTAQUE()
{
	$result=''; $i=0;
	global $site_http_url,$site_lang;
	$db_link=db_opendb_conection($GLOBALS['DB_host'],$GLOBALS['DB_user'],$GLOBALS['DB_pass']);
	$rs=new DataObj;
	$sql='
			SELECT
				brands.ID,brands.img_ext,brands_lang.Nome
				FROM
					brands
					INNER JOIN brands_lang ON brands.ID=brands_lang.ID_PAI
					INNER JOIN products p ON p.ID_Marca=brands.ID
			WHERE
				brands.Visivel=1
				AND p.Aproved=1
			GROUP BY
				brands.ID
			ORDER BY
				brands.Ordem ASC';

	$rs->db_open($db_link,$GLOBALS['DB_name'], $sql);
	if(!$rs->EOF())
	{
		$result .= '<link rel="stylesheet"  href="external_api/brandslider/css/lightslider.css?dp='.dumpcache.'" /><script src="external_api/brandslider/js/lightslider.js?dp='.dumpcache.'"></script>';
		$result .= '<script>$(document).ready(function() {$("#brand-slider").lightSlider({loop:true,keyPress:true});});</script>';
		$result .= '<div class="brand-item"><ul id="brand-slider" class="brand-slider">';

		while(!$rs->EOF())
		{
			$i++;
			$brand_id=$rs->db_data['ID'];
			$brand_name=$rs->db_data['Nome'];
			$I1=$rs->db_data['img_ext'];
			$img_file=$img_file_new=$img_file_shop=$img_file_small='';
			if($I1 != '')
			{
				$img_file='files/brands/'.$brand_id.'_1.'.$I1;
				$img_file_new='files/brands/'.$brand_id.'_1_new.'.$I1;
				$img_file_shop='files/brands/'.$brand_id.'_1_shop.'.$I1;
				$img_file_small='files/brands/'.$brand_id.'_1_small.'.$I1;

				$img_file_new_cache='files/brands/'.$brand_id.'_1_new_v_'.filemtime($GLOBALS['site_shell_url'].$img_file_new).'.'.$I1;

				if(file_exists($GLOBALS['site_shell_url'].$img_file)) $original=date('Y-m-d H:i:s',filemtime($GLOBALS['site_shell_url'].$img_file)); // data/hora em que foi modificada/criada
				if(file_exists($GLOBALS['site_shell_url'].$img_file_new)) $new=date('Y-m-d H:i:s',filemtime($GLOBALS['site_shell_url'].$img_file_new)); //data/hora em que foi modificada/criada
				if(file_exists($GLOBALS['site_shell_url'].$img_file_shop)) $shop=date('Y-m-d H:i:s',filemtime($GLOBALS['site_shell_url'].$img_file_shop)); //data/hora em que foi modificada/criada
				if(file_exists($GLOBALS['site_shell_url'].$img_file_small)) $small=date('Y-m-d H:i:s',filemtime($GLOBALS['site_shell_url'].$img_file_small)); //data/hora em que foi modificada/criada
				if((!file_exists($GLOBALS['site_shell_url'].$img_file_new) || $new<$original) && file_exists($GLOBALS['site_shell_url'].$img_file))
				{

					geraimagens($img_file,$img_file_new, 70, 27, 0, 0, 1);
					list($width, $height)=getimagesize($GLOBALS['site_shell_url'].$img_file_new);
					cropImage($GLOBALS['site_shell_url'].$img_file_new, $GLOBALS['site_shell_url'].$img_file_new, $width, 27, 0, '#FFFFFF');

					/* if(redimencionaImagem($GLOBALS['site_shell_url'],$img_file,70,27,$img_file_new))
					{
						 list($width, $height)=getimagesize($GLOBALS['site_shell_url'].$img_file_new);

						cropImage($GLOBALS['site_shell_url'].$img_file_new, $GLOBALS['site_shell_url'].$img_file_new, $width, 27, 0, '#FFFFFF');
					} */
				}
				if((!file_exists($GLOBALS['site_shell_url'].$img_file_shop) || $shop<$original) && file_exists($GLOBALS['site_shell_url'].$img_file)){if(redimencionaImagem($GLOBALS['site_shell_url'],$img_file,154,60,$img_file_shop)){ cropImage($GLOBALS['site_shell_url'].$img_file_shop,$GLOBALS['site_shell_url'].$img_file_shop,154,60, 0, '#FFFFFF');}}
				if((!file_exists($GLOBALS['site_shell_url'].$img_file_small) || $small<$original) && file_exists($GLOBALS['site_shell_url'].$img_file)){if(redimencionaImagem($GLOBALS['site_shell_url'],$img_file,80,43,$img_file_small)){ cropImage($GLOBALS['site_shell_url'].$img_file_small,$GLOBALS['site_shell_url'].$img_file_small,80,43, 0, '#FFFFFF');}}

				if(file_exists($GLOBALS['site_shell_url'].$img_file_new) && $img_file_new !='' && $I1!='')
				{
					$img_file_new=$img_file_new_cache;

					$url= 'm-'.$brand_id.'-'. str_replace(' ','',limpa_special($brand_name)).'-'.$site_lang;
					if($img_file_new)
					{
						$result .= '<li><a href="'.$url.'" title="'.$brand_name.'"><img src="'.$img_file_new.'" id="mc_imgload'.$i.'" datasrc="'.$img_file_new.'" alt="'.addslashes($brand_name).'" /></a></li>';
					}
				}
			}
			$rs->db_next();
		}
		$result.= '</ul></div>';
	}
	$rs->db_close();
	return $result;
}

function blocohtml()
{

}

function GERA_PRODUTO_PROMOCAO()
{
	global $site_http_url,$usememorytables;

	$s='';
	$db_link=db_opendb_conection($GLOBALS['DB_host'],$GLOBALS['DB_user'],$GLOBALS['DB_pass']);
	$rs=new DataObj;
	$sql='
			SELECT P.ID
			FROM
				products AS P
				INNER JOIN brands AS BR ON P.ID_Marca=BR.ID
				INNER JOIN products_objs as PO ON PO.obj_type_id=P.ID
			WHERE
				P.Aproved=1
				AND PO.obj_promo_ativo=1
				AND BR.Visivel=1
				AND P.img_ext<>""
				AND P.Ref<>""
			ORDER BY
				RAND()
			LIMIT 1
			';

	$rs->db_open($db_link,$GLOBALS['DB_name'], $sql);
	if(!$rs->EOF())
	{
		while(!$rs->EOF())
		{
			$prod_id=$rs->db_data['ID'];
			$prods=get_produtc_info($prod_id);
			if($prods != NULL)
			{
				$s.= mostra_bloco($prods);
			}
			$rs->db_next();
		}
	}
	$rs->db_close();


	$rs=new DataObj;
	$sql='
			SELECT P.ID
			FROM
				products AS P
				INNER JOIN brands AS BR ON P.ID_Marca=BR.ID
				INNER JOIN products_objs as PO ON PO.obj_type_id=P.ID
			WHERE
				P.Aproved=1
				AND PO.obj_outlet=1
				AND BR.Visivel=1
				AND P.img_ext<>""
				AND P.Ref<>""
			ORDER BY
				RAND()
			LIMIT 1
			';
	$rs->db_open($db_link,$GLOBALS['DB_name'], $sql);
	if(!$rs->EOF())
	{
		while(!$rs->EOF())
		{
			$prod_id=$rs->db_data['ID'];
			$prods=get_produtc_info($prod_id);
			if($prods != NULL)
			{
				$s .= mostra_bloco($prods);
			}
			$rs->db_next();
		}
	}
	$rs->db_close();

	return $s;
}
function GERA_PRODUTOS_PROMOCAO($limit=0, $order='')
{
	global $site_http_url,$usememorytables;$mem='';if($usememorytables==1)$mem= '_m';

	$result='';
	$db_link=db_opendb_conection($GLOBALS['DB_host'],$GLOBALS['DB_user'],$GLOBALS['DB_pass']);
	$rs=new DataObj;
	$sql='
			SELECT P.ID
			FROM
				products AS P
				INNER JOIN brands AS BR ON P.ID_Marca=BR.ID
				INNER JOIN products_objs as PO ON PO.obj_type_id=P.ID
				INNER JOIN products_promocoes as PP ON PP.ID_Prod=P.ID
			WHERE
				P.Aproved=1 AND PO.obj_promo_ativo=1 AND BR.Visivel=1
			ORDER BY
				PP.Ordem ASC
			';
	$rs->db_open($db_link,$GLOBALS['DB_name'], $sql);
	if(!$rs->EOF())
	{
		$numprods=$rs->db_rows;
		if($numprods>4) $style="display:block";
		else $style="display:none";
		$result.= '<div class="promowrap">';
		$result.= '<div class="promo_header">';
		$result.= '<div class="promo_title HvLt">'.getLinguas('key_promocoes',$GLOBALS['site_lang']).'</div>';
		$result.= '<div class="promo_more HvLt"><a href="'.str_replace($site_http_url,'',seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&tipo_catalogo=promocao','promocao',5)).'">'.getLinguas('key_catalogo_ver_promocoes',$GLOBALS['site_lang']).'</a>&nbsp;<img src="layout/'.PROJETO.'/images/grey_triangle.png" alt=""></div>';
		$result.= '</div>';
		$result.= '<div class="c"></div>';
		$result.= '<div class="arrowleft" style="'.$style.'" onclick="promocoesScrollLeft();"><img src="layout/'.PROJETO.'/images/homesliderarrowleft.png" alt=""></div>';
		$result.= '<div id="promocoesinnerslider" class="slidwrap">';
		$result.= '<div class="slidinner">';

		while(!$rs->EOF())
		{
			$prod_id=$rs->db_data['ID'];
			$prods=get_produtc_info($prod_id);
			$url=str_replace($site_http_url,'',seo('pages.php?page_id='.$GLOBALS['products_page_id'], $prods['prod_id'], 2));
			$result.= '<div class="prd_prom">';
			if($dados=cliente_logado())
			{
				$cli_id=$dados['cli_id'];
				if(isProductInWishList($prods['prod_id'],$cli_id))
				{
					$result.= '<div class="prd_whish produtowl'.$prods['prod_id'].'" title="O produto foi removido com sucesso dos seus favoritos" onclick="removeProductWishList(\''.$prods['prod_id'].'\',\'0\');"><img src="layout/'.PROJETO.'/images/wishlist_added.png" alt=""></div>';
				}
				else
				{
					$result.= '<div class="prd_whish produtowl'.$prods['prod_id'].'" title="O produto foi adicionado com sucesso aos seus favoritos" onclick="addProductWishList(\''.$prods['prod_id'].'\');"><img src="layout/'.PROJETO.'/images/wishlist.png" alt=""></div>';
				}
			}
			else
			{
				if(isset($_SESSION['wish_prod_'.$prods['prod_id']]))
				{
					$result.= '<div class="prd_whish produtowl'.$prods['prod_id'].'" title="O produto foi removido com sucesso dos seus favoritos" onclick="removeProductWishListOffline(\''.$prods['prod_id'].'\',\'0\');"><img src="layout/'.PROJETO.'/images/wishlist_added.png" alt=""></div>';
				}
				else
				{
					$result.= '<div class="prd_whish produtowl'.$prods['prod_id'].'" title="O produto foi adicionado com sucesso aos seus favoritos" onclick="addProductWishListOffline(\''.$prods['prod_id'].'\');"><img src="layout/'.PROJETO.'/images/wishlist.png" alt=""></div>';
				}
			}
			$result.= '<div class="prd_img"><a title="'.$prods['prod_nome'].'" href="'.$url.'"><img src="'.$prods['prd_imgm_new'].'" alt=""></a></div>';
			$result.= '<div class="prd_title"><a title="'.$prods['prod_nome'].'" href="'.$url.'">'.mb_strtolower($prods['prod_nome'],"UTF-8").'</a></div>';
			$result.= '<div class="prd_subtitle">Ref.: '.$prods['prod_ref'].'</div>';

			if($prods['prod_precos']['STOCK']>0 && $prods['prod_precos']['STOCK']<3)
			{
				$result.='<div style="text-align:center">Stock: <img src="layout/'.PROJETO.'/images/status_away.png" /></div>';
			}
			else if($prods['prod_precos']['STOCK']>=3)
			{
				$result.='<div style="text-align:center">Stock: <img src="layout/'.PROJETO.'/images/status.png" /></div>';
			}
			else
			{
				$result.='<div style="text-align:center">Stock: <img src="layout/'.PROJETO.'/images/status_busy.png" /></div>';
			}
			if($prods['prod_precos']['PROMOCAO']==1 && $prods['prod_precos']['PRECO_ANTIGO']>0 && $prods['prod_precos']['PRECO_ANTIGO'] > $prods['prod_precos']['PVP'])
			{
				$result.= '<div class="prdprice_ant HvRm">'.numberformat($prods['prod_precos']['PRECO_ANTIGO']).'</div>';
				$percdesconto=getDescontoAplicado($prods['prod_precos']['PRECO_ANTIGO'],$prods['prod_precos']['PVP']);
				$result.= '<div class="prd_tagdiscount HvBd">-'.$percdesconto.'%</div>';
			}
			else
			{
				$result.= '<div class="prdprice_ant HvRm"></div>';
			}
			if($prods['prod_precos']['PROMOCAO']==0 && $prods['prod_precos']['TRAVELSIZE']==1)
			{
				$result.= '<div class="prd_tagship HvBd"></div>';
			}
			if($prods['prod_precos']['PROMOCAO']==0 && $prods['prod_precos']['NOVO']==1 && $prods['prod_precos']['TRAVELSIZE']==0)
			{
				$result.= '<div class="prdtag_new HvBd">'.getLinguas('key_prdtag_new',$GLOBALS['site_lang']).'</div>';
			}
			if($prods['prod_precos']['PVP']>0)
			{
				$result.= '<div class="prdprice_n">'.numberformat($prods['prod_precos']['PVP']).'</div>';
			}
			else
			{
				$result.= '<div class="prdprice_n"></div>';
			}
			// if($prods['prod_precos']['STOCK']>0 && $prods['prod_precos']['PVP']>0 && $prods['prod_carrinho']==1)
			if($prods['prod_precos']['PVP']>0 && $prods['prod_carrinho']==1)
			{
				$result.= '<div class="prodby HvRm none"><input type="hidden" value="'.$prods['prod_id'].'" name="prodid"/>'.getLinguas('key_catalogo_comprar',$GLOBALS['site_lang']).'</div>';
			}
			else
			{
				$result.= '<div class="prodby_disabled HvRm none" onclick="window.open(\''.$url.'\',\'_self\')">'.getLinguas('key_catalogo_comprar',$GLOBALS['site_lang']).'</div>';
			}
			$result.= '</div>';
			$rs->db_next();
		}
		$result.= '</div>';
		$result.= '</div>';
		$result.= '<div class="arrowright" style="'.$style.'" onclick="promocoesScrollRight();"><img src="layout/'.PROJETO.'/images/homesliderarrowright.png" alt=""></div>';
		$result.= '</div>';
		$widthnova=236*$numprods;
		// $result.= '<script>$("#promocoesinnerslider > .slidinner").width('.$widthnova.');$("#promocoesinnerslider").scrollLeft(0);</script>';
	}
	$rs->db_close();

	return $result;
}
function getDescontoAplicado($precoantigo,$preconovo,$round=0){	return number_format((100-($preconovo/$precoantigo)*100), 2);}
function get_product_images($prod_id)
{
	$db_link=db_opendb_conection($GLOBALS['DB_host'],$GLOBALS['DB_user'],$GLOBALS['DB_pass']);
	$rs=new DataObj;
	$result=array();
	if(isset($prod_id) && $prod_id > 0)
	{
		$sql='SELECT * FROM products_images WHERE ID_ORG='.$prod_id.' ORDER BY Ordem Asc';
		// echo $sql;
		$pos=0;
		$rs->db_open($db_link,$GLOBALS['DB_name'], $sql);
		if(!$rs->EOF())
		{
			while(!$rs->EOF())
			{
				$result[$pos]['img_ext'] 	= $rs->db_data['img_ext'];
				$result[$pos]['Ordem'] 		= $rs->db_data['Ordem'];
				$pos++;
				$rs->db_next();
			}
		}
		$rs->db_close();
	}
	return $result;
}
function showTestemunhosProduto($prod_id)
{
	global $key_testemunhos_title,$key_testemunhos_giveopinion,$key_testemunhos_nodata,$site_lang,$site_http_ajax_url,$site_http_url;
	$testemunhos 	= getTestemunhosProduto($prod_id);
	$tam 			= migration_count($testemunhos);
	$result='';
	if($tam>0){
		$result.='<div class="testemunhos_wrapper">';
		$result.='<div class="testemunhos_header">';
		$result.='<div class="testemunhos_title HvLt">'.$key_testemunhos_title[$site_lang].'</div>';
		$result.='<div class="testemunhos_more"><img src="layout/'.PROJETO.'/images/pencilicon.png" alt=""> <a id="fancy_testemunho" href="'.$site_http_ajax_url.'ajaxTestemunho.php?idprod='.$prod_id.'" target="_blank" data-fancybox-type="iframe">'.$key_testemunhos_giveopinion[$site_lang].'</a></div>';
		$result.='</div>';
		$result.='<div class="c"></div>';
		$result.='<div class="conteudo">';

		if($tam !=0)
		{
			$result.='<table border="0" cellspacing="0" cellpadding="0">';
			for($i=0;$i<$tam;$i++)
			{
				$result.='<tr>';
				$result.='<td class="HvRm">';
				$result.='<span>'.$testemunhos[$i]['Nome'].'</span>, '.$testemunhos[$i]['Pais'].'<br><br>';
				$result.='</td>';
				$result.='</tr>';
				$result.='<tr>';
				$result.='<td class="HvRm" style="color:#6E6E6E;font-size:12px;">';
				$result.=nl2br($testemunhos[$i]['Texto']);
				$result.='</td>';
				$result.='</tr>';
				if($tam>1 && ($i+1)!=$tam) $result.='<tr><td colspan="2"><hr></td></tr>';
			}
			$result.='</table>';
		}
		$result.='</div>';
		$result.='</div>';
	}
	else
	{
		$result.='<div class="testemunhos_wrapper">';
		$result.='<div class="testemunhos_header">';
		$result.='<div class="testemunhos_more"><img src="layout/'.PROJETO.'/images/pencilicon.png" alt=""> <a id="fancy_testemunho" href="'.$site_http_ajax_url.'ajaxTestemunho.php?idprod='.$prod_id.'" target="_blank" data-fancybox-type="iframe">'.$key_testemunhos_giveopinion[$site_lang].'</a></div>';
		$result.='</div>';
		$result.='<div class="c"></div>';
		$result.='<div class="conteudo">';
		$result.='</div>';
		$result.='</div>';
	}
	return $result;
}

function getTestemunhosProduto($prod_id){
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_http_url;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;
	$pos=0;
	$resultado=array();
	$sql='SELECT Nome, Local, Pais, Texto FROM products_testemunhos WHERE Visivel=1 and  ID_PROD='.$prod_id.' ORDER BY DATA DESC';
	$rs->db_open($db_link,$DB_name, $sql);
	while(!$rs->EOF()){
		$resultado[$pos]['Nome']		= $rs->db_data['Nome'];
		$resultado[$pos]['Local'] 		= $rs->db_data['Local'];
		$resultado[$pos]['Pais']		= $rs->db_data['Pais'];
		$resultado[$pos]['Texto'] 		= $rs->db_data["Texto"];
		$pos++;
		$rs->db_next();
	}
	$rs->db_close();
	return $resultado;
}


function getProdutosRelacionadosCarrinho($prod_id)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;
	$prods=get_produtc_info($prod_id);
	$idfam=$prods['fam_id'];

	$result='';


	$sql='
			SELECT
			pfo.ID_Prod2 as idprod
			FROM
			products p
			INNER JOIN produtos_opcoes pfo
			on p.ID=pfo.ID_Prod
			WHERE
			pfo.ID_Prod='.$prod_id.'
			group by pfo.ID_Prod2
			ORDER BY RAND()
			LIMIT 2
		';
	if($_GET['log_rel']) echo $sql;
	$rs->db_open($db_link,$GLOBALS['DB_name'], $sql);
	if($rs->EOF()){
		$sql='
			SELECT
			pfo.ID_Prod as idprod
			FROM
			products p
			INNER JOIN products_families_obj pfo
			on p.ID=pfo.ID_Prod
			WHERE
			pfo.ID_ORG='.$idfam.'
			AND pfo.ID_Prod!='.$prod_id.'
			group by pfo.ID_Prod
			ORDER BY RAND()
			LIMIT 2
		';
		$rs->db_open($db_link,$GLOBALS['DB_name'], $sql);
	}


	if(!$rs->EOF())
	{
		$i=0; $z=0;

		$result .= '<div class="equiv_wrap">';
		// $result .= '<div id="equivalentesinnerslider" class="slidwrap">';

		while(!$rs->EOF())
		{
			$i++;
			$prod_id=$rs->db_data['idprod'];
			$prods=get_produtc_info($prod_id);
			if($prods && !substr_count($prods['prd_imgm_new'], 'no_photo') && $z<=4)
			{
				$result.= mostra_bloco_carrinho($prods);
				$z++;
			}

			$rs->db_next();
		}

		$result.='<div class="c"></div></div>';

	}
	$rs->db_close();


	return $result;
}
function hasProdutosSugestoes($prod_id)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;
	$sql='SELECT count(po.ID_Prod2) as Tam
			FROM produtos_sugestoes po
			INNER JOIN products p
				ON po.ID_Prod2=p.ID
			WHERE
				po.ID_Prod='.$prod_id.'
			ORDER BY
				po.ID_Prod ASC';
	$rs->db_open($db_link,$GLOBALS['DB_name'], $sql);
	$tam=$rs->db_data['Tam'];
	$rs->db_close();

	return $tam;
}
function hasProdutosRelacionados($prod_id='')
{
	$prods=get_produtc_info($prod_id);
	$tam='';
	if($prods != NULL && $idfam=$prods['fam_id'])
	{
		global $DB_host,$DB_user,$DB_pass,$DB_name;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$rs=new DataObj;
		$rs->db_open($db_link,$GLOBALS['DB_name'],'SELECT p.ID FROM products p INNER JOIN products_families_obj pfo on p.ID=pfo.ID_Prod WHERE pfo.ID_ORG='.$idfam.' AND p.Aproved=1 group by pfo.ID_Prod');
		$tam=$rs->db_rows;
		$rs->db_close();
	}
	return $tam;
}
function getProdutosSugestoes($prod_id)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;

	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;

	$result='';

	$sql='SELECT
				po.ID_Prod2 as idprod
			FROM
				produtos_sugestoes po
				INNER JOIN products p
				ON po.ID_Prod2=p.ID
			WHERE
				po.ID_Prod='.$prod_id.'
			ORDER BY RAND()
			LIMIT 10';

	$rs->db_open($db_link,$GLOBALS['DB_name'], $sql);
	if(!$rs->EOF())
	{
		$result.='<div id="sugestoesinnerslider" class="slidwrap">';


		while(!$rs->EOF())
		{
			$i++;
			$prod_id=$rs->db_data['idprod'];
			$prods=get_produtc_info($prod_id);
			if($prods && !substr_count($prods['prd_imgm_new'], 'no_photo') && $z<=4)
			{

				$result.= mostra_bloco($prods);

				$z++;
			}

			$rs->db_next();
		}
		$result.='<div class="c"></div></div>';
	}
	$rs->db_close();
	return $result;
}


function addRemoveWishList($idprod, $tipo)
{
    global $DB_host,$DB_user,$DB_pass, $DB_name, $admin_lang;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);

    $dados=cliente_logado();

	$cli_id=$dados['cli_id'];
	$cli_id_temp=$_SESSION['CLIENTE_ID_TEMP'];

   if ($tipo == 'add')
	{
		if(!isProductInWishList($idprod, $cli_id, $cli_id_temp))
		{
			$sql='INSERT INTO clientes_wishlist (PROD_ID, CLIENT_ID, CLIENTE_ID_TEMP) VALUES ("' . $idprod . '", "' . $cli_id . '", "' . $cli_id_temp . '")';
			$res=Runquery($db_link, $DB_name, $sql);

			if (!$res) echo "-1";
			else echo getLinguas('key_wishlist_rem');
		}
		else
		{
			echo getLinguas('key_wishlist_rem');
		}
	}
	else if ($tipo == 'remove')
	{
		if($client_id > 0 && $client_id_temp != '') $sql='DELETE FROM `clientes_wishlist` WHERE PROD_ID="' . $idprod . '" AND (CLIENT_ID="' . $cli_id . '" OR CLIENTE_ID_TEMP="' . $cli_id_temp . '")';
		else $sql='DELETE FROM `clientes_wishlist` WHERE PROD_ID="' . $idprod . '" AND CLIENTE_ID_TEMP="' . $cli_id_temp . '"';

		$res=Runquery($db_link, $DB_name, $sql);

		if (!$res) echo "-1";
		else echo getLinguas('key_wishlist_add');
	}
}

function showAfiliados()
{

}


function isProductInWishList($prodid, $client_id, $client_id_temp)
{
    global $DB_host,$DB_user,$DB_pass, $DB_name;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new DataObj;
    $result=false;
    if($client_id > 0 && $client_id_temp != '') $sql='SELECT ID FROM clientes_wishlist WHERE (CLIENT_ID="' . $client_id . '" OR CLIENTE_ID_TEMP="' . $client_id_temp . '") AND PROD_ID="' . $prodid . '"';
	else $sql='SELECT ID FROM clientes_wishlist WHERE CLIENTE_ID_TEMP="' . $client_id_temp . '" AND PROD_ID="' . $prodid . '"';
	// echo $sql.'<br>';
    $rs->db_open($db_link, $DB_name, $sql);
    if (!$rs->EOF()) $result=true;
    $rs->db_close();
    return $result;
}

function showWishList()
{
	global $site_lang,$site_http_url;
	global $key_wishlist_title,$key_wishlist_subtitle,$key_wishlist_notloggedin,$key_wishlist_semprodutos,$key_wishlist_addallproducts;
	echo '<div class="titulo_pagina">'.$key_wishlist_title[$site_lang].'</div>';
    echo '<br>';
	echo '<div style="font-size:20px;color:#6E6E6E">'.$key_wishlist_subtitle[$site_lang].'</div>';
	echo '<div style="font-size:13px;color:#6E6E6E"></div>';
	echo '<br>';
	echo '<br>';
	echo '<div class="wish_wrap">';

	echo '<a href="javascript:;" onclick="AddAllWishlist(\''.seo("pages.php?page_id=".$GLOBALS['cart_purchage_id']).'\');" class="HvMd AddAllWishlist">'.$key_wishlist_addallproducts[$site_lang].'</a>';
	echo '<br /><br /><hr class="line2"><br />';

	catalogo_produtos();

	echo'<div class="c"></div>';
	echo '</div>';

}

function getWishListCliente($client_id=0, $client_id_temp='')
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;

	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;
	$result=array();
	$pos=0;
	if($client_id > 0 && $client_id_temp!='') $sql='SELECT cw.PROD_ID FROM clientes_wishlist cw WHERE (cw.CLIENT_ID="'.$client_id.'" OR cw.CLIENTE_ID_TEMP="'.$client_id_temp.'") ORDER BY cw.ID DESC';
	else $sql='SELECT cw.PROD_ID FROM clientes_wishlist cw WHERE (cw.CLIENTE_ID_TEMP="'.$client_id_temp.'") ORDER BY cw.ID DESC';

	$rs->db_open($db_link,$DB_name, $sql);
	if(!$rs->EOF())
	{
		while(!$rs->EOF())
		{
			$result[]=$rs->db_data['PROD_ID'];

			$rs->db_next();
		}
	}
	$rs->db_close();
	return $result;
}

function productCategoryHasProducts($family_id){
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;
	$result=0;
	$pos=0;
	$sql='SELECT ID FROM products_families WHERE ID_ORG='.$family_id;
	$rs->db_open($db_link,$DB_name, $sql);
	while(!$rs->EOF()){
		$idsubfam=$rs->db_data['ID'];
		if(productSubCategoryHasProducts($idsubfam)){
			$result=1;
			break;
		}
		$rs->db_next();
	}
	$rs->db_close();
	return $result;
}

function productSubCategoryHasProducts($family_id){
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;
	$result=0;
	$pos=0;
	$sql='SELECT ID_PROD FROM products_families_obj WHERE ID_ORG='.$family_id;
	$rs->db_open($db_link,$DB_name, $sql);
	if(!$rs->EOF()) $result=1;
	$rs->db_close();
	return $result;
}

function productfiltersfams($family_id)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;
	$result=0;
	$pos=0;
	$sql='
			SELECT count(prod_id) as total
			FROM
				filters_products
			WHERE
				(fam_id1='.$family_id.' OR fam_id2='.$family_id.')
				AND filtros_rel2 <> ""
				AND filtro_active=1
				AND prod_id > 0
			';
	// echo $sql;
	$rs->db_open($db_link,$DB_name, $sql);
	if(!$rs->EOF() && $rs->db_data['total'] > 0) $result=1;
	$rs->db_close();
	return $result;
}

function inserirNovoTestemunho(){
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_http_url;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);

	$idprod 	= addslashes($_POST['idprod']);
	$nome 		= addslashes($_POST['testemunho_nome']);
	$local 		= addslashes($_POST['testemunho_local']);
	$pais 		= addslashes($_POST['testemunho_pais']);
	$texto 		= addslashes($_POST['testemunho_mensagem']);
	$data 		= date("Y-m-d H:i:s");

	$sql='INSERT INTO products_testemunhos(ID_PROD, Nome, Local, Pais, Texto, Visivel, Data) VALUES ("'.$idprod.'","'.$nome.'","'.$local.'","'.$pais.'","'.$texto.'",0,"'.$data.'")';
	$res=Runquery($db_link,$DB_name,$sql);
	$new_id=db_get_last_insert_id($db_link);

	$sql='INSERT INTO mensagens(Data,Assunto,Mensagem,ID_Cliente) VALUES ("'.$data.'","Novo Testemunho","Novo Testemunho, <a href=\''.$site_http_url.'admin/testemunhos/pagina.php?ID='.$new_id.'\' target=\'_top\'>Ver Testemunho</a>",0)';
	$res=Runquery($db_link,$DB_name,$sql);
	return $res;
}

function getProductsExtraShop()
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang;

	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;

	$result=array();

	$sql='SELECT
                P.ID
            FROM
                products_extraloja AS PEL
                INNER JOIN products AS P
                ON PEL.ID_Prod=P.ID
                INNER JOIN brands AS BR
                ON P.ID_Marca=BR.ID
            WHERE
                P.Aproved=1
                AND BR.Visivel=1
			Order by
				RAND()
			Limit 0,6';
	$rs->db_open($db_link,$GLOBALS['DB_name'], $sql);
	while(!$rs->EOF()){
				$prod_id=$rs->db_data['ID'];
				$prods=get_produtc_info($prod_id);

				$result[]=$prods;
				$rs->db_next();
			}
		$rs->db_close();

		return $result;
}

function getBrandsOffersShop(){
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;

	$result=array();

	$sql='SELECT
				b.ID,
				b.img_ext,
				bo.*
			FROM
				brands b
				inner join brands_offers bo on bo.ID_Brand=b.ID

			order by
				bo.Ordem ASC
			LIMIT 0,6';
	$rs->db_open($db_link,$GLOBALS['DB_name'], $sql);
	while(!$rs->EOF()){
		$brand_id=$rs->db_data['ID'];
		$brands=get_produtc_brand($brand_id);
		$brands['brand_id']=$brand_id;
		$result[]=$brands;
		$rs->db_next();
	}
	$rs->db_close();

	return $result;
}
function MOSTRA_FAMILIAS($ID_ORG=0,$n=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$m_http_url_images,$site_http_url,$tema,$site_lang;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new Dataobj;$rs2=new Dataobj;

	$sql="Select pf.ID,pfl.Cabecalho from products_families pf inner join products_families_lang pfl on pfl.ID_PAI=pf.ID where pf.ID_ORG=".$ID_ORG." and pfl.lang='$site_lang' and visivel=1";
	// $sql="Select pf.ID,pfl.Cabecalho from products_families pf inner join products_families_lang pfl on pfl.ID_PAI=pf.ID where pf.ID_ORG=".$ID_ORG." and pfl.lang='$site_lang'";
	$rs->db_open($db_link,$DB_name,$sql);
	if($ID_ORG==0) echo '<div class="fams-right"><div><b>CATÁLOGO COMPLETO</b></div>';
	$i=0;
	$s='';
	while($i<$n)
	{
		$i++;
		$s='style="margin-left:15px"';
	}
	while(!$rs->EOF())
	{
		$nomeb=$rs->db_data["Cabecalho"];
		$fam_id=$rs->db_data["ID"];
		$URL_Link='';
		$URL_Link=seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$fam_id,$fam_id,1);
		$URL_Link=seo(str_replace($site_http_url,'',$URL_Link));
		// if($ID_ORG==0) echo '<b>';

		echo '<div '.$s.' class="fams">&middot; <a class="default" href="'.$URL_Link.'">'.$nomeb.'</a></div>';

		// if($ID_ORG==0) echo '</b>';
		MOSTRA_FAMILIAS($fam_id,$n+1);
		$rs->db_next();
	}
	$rs->db_close();
	if($ID_ORG==0) echo '</div>';

}