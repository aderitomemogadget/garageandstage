<?php
	if($_GET['testar']==1)	$path=dirname( __FILE__ ).'/core_2/';
	else 	$path=dirname( __FILE__ ).'/core/';
	include $path.'core_files.php';
	if($page_locked || ((defined('MODO_OFFLINE') && MODO_OFFLINE == 1) && empty($GLOBALS['admin_id']) && empty($ss_token)))
	{
		header('HTTP/1.1 503 Service Unavailable');
		header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
		header('Retry-After: 3600');
		echo showLandingPage();
		exit();
	}
	if(isset($_GET['error'])) {echo showLandingPage404();die();}

	global $tem_produtos_visualizados, $headers_adicionais;

	if(isset($_GET['page_id'])) $page_id=intval($_GET['page_id']);
	$db_link=db_opendb_conection($GLOBALS['DB_host'],$GLOBALS['DB_user'],$GLOBALS['DB_pass']);
	$rs=new DataObj;

	// VERIFICAR SE EXISTE SEO PARA ESTE CONTEUDO
	if(!$page_id) // VAI CARREGAR A DEFAULT HOME
	{
		$rs->db_open($db_link,$DB_name,'SELECT ID,img_ext2 FROM pages WHERE DefaultHome=1');
		if(!$rs->EOF())
		{
			if(!defined('is_home')) define('is_home',1);
			$page_id=$rs->db_data['ID'];
			if($rs->db_data['img_ext2']) $imagem_fundo2='files/pages/'.$rs->db_data['ID'].'_2.'.$rs->db_data['img_ext2'];
		}
		$rs->db_close();
	}
	// ********************************************************
	// SE FOR PAGINA
	// ********************************************************
	if($page_id)
	{
		$rs->db_open($db_link,$DB_name,'SELECT ID,Template,Tipo,sim,img_ext2,PageEnter,DefaultHome2 FROM pages WHERE ID='.$page_id);
		if(!$rs->EOF())
		{
			$GLOBALS['template']=$rs->db_data['Template'];
			$page_tipo=$rs->db_data['Tipo'];
			$GLOBALS['ocultar_titulo']=$rs->db_data['sim'];
			if($rs->db_data['img_ext2']) $imagem_fundo2='files/pages/'.$rs->db_data['ID'].'_2.'.$rs->db_data['img_ext2'];
			if($GLOBALS['template'] == -1) {if($GLOBALS['site_template']) $GLOBALS['template']=$GLOBALS['site_template'];}
			elseif($GLOBALS['template'] > 0) $_SESSION['ss_site_template']=$GLOBALS['template'];

			$PageEnter=$rs->db_data['PageEnter'];
			$DefaultHome=$rs->db_data['DefaultHome2'];
			if($page_id == 1 || $DefaultHome == 1)
			{
				if(!defined('is_home')) define('is_home',1);
			}
		}
		$rs->db_close();


		$rs->db_open($db_link,$DB_name,'SELECT SEO_title,SEO_description,Cabecalho,Texto,Texto2,Lang FROM pages_lang WHERE ID_PAI='.$page_id.' AND Lang="'.$GLOBALS['site_lang'].'"');
		if(!$rs->EOF())
		{
			$SEO_title=strip_html_tagsc(stripslashes($rs->db_data['SEO_title']));
			$SEO_description=strip_html_tagsc(stripslashes($rs->db_data['SEO_description']));
			$page_name=stripslashes($rs->db_data['Cabecalho']);
			grava_visita($page_name);
			if(!$SEO_title) $SEO_title=strip_html_tagsc(stripslashes($rs->db_data['Cabecalho']));
			if(!$SEO_description) $SEO_description=strip_html_tagsc(stripslashes($rs->db_data['Texto2']));
			if(!$SEO_description) $SEO_description=strip_html_tagsc(stripslashes($rs->db_data['Texto']));
		}
		$rs->db_close();

		$SEO_title.=' - '.$_SERVER['HTTP_HOST'];
	}
	// ********************************************************
	// SE FOR FAMILIA DE PRODUTO
	// ********************************************************
	if ($page_id == $GLOBALS['catalog_page_id'])
	{
		if (isset($_GET['cat']))
		{
			$fam_info=get_family_info(intval($_GET['cat']));
			$fam_parent=$fam_info['fam_parent'];
			$SEO_title=strip_html_tagsc($fam_info['fam_nome']);
			$SEO_title=strip_html_tagsc(str_replace('<br>',' ',$SEO_title));
			$SEO_title=strip_html_tagsc(str_replace('<font class="menu_sub_text">',' ',$SEO_title));
			$SEO_title=strip_html_tagsc(str_replace('</font>',' ',$SEO_title));

			while($fam_parent != 0)
			{
				$fam_info=get_family_info(intval($fam_parent));
				$fam_parent=$fam_info['fam_parent'];

				$SEO_title2=strip_html_tagsc($fam_info['fam_nome']);
				$SEO_title2=strip_html_tagsc(str_replace('<br>',' ',$SEO_title2));
				$SEO_title2=strip_html_tagsc(str_replace('<font class="menu_sub_text">',' ',$SEO_title2));
				$SEO_title2=strip_html_tagsc(str_replace('</font>',' ',$SEO_title2));

				$SEO_title=$SEO_title2.' - '.$SEO_title;
			}

			$SEO_title.=' - '.$_SERVER['HTTP_HOST'];

			$SEO_description=$SEO_title.' '.$SEO_DESCRIPTION;

			$page_name=$fam_info['fam_nome'];
		}
	}
	// ********************************************************
	// SE FOR PRODUTO
	// ********************************************************
	if ($page_id == $GLOBALS['products_page_id'])
	{
		$prods=get_produtc_info($_GET['prod_id']);
		if(!$prods)
		{
			header("HTTP/1.0 404 Not Found");
		}

		// LER DADOS DA FAMILIA
		$fam_info=get_family_info(intval($prods['fam_id']));
		$brand=get_produtc_brand(intval($prods['prod_id_marca']));

		$SEO_title=strip_html_tagsc($prods['prod_nome'].' - '.$brand['marca_nome'].' - '.$fam_info['fam_nome'].' - '.$_SERVER['HTTP_HOST']);
		$SEO_description=strip_html_tagsc($prods['prod_nome'].','.$brand['marca_nome'].','.$fam_info['fam_nome'].','.$prods['prod_descricao2']);

		$page_name=$prods['prod_nome'];
		$imgfb=$prods['prd_imgm_fb'];
		$tem_video=0;
		if($prods['prod_video']) $tem_video=1;
	}
	// ********************************************************
	// SE FOR PAGINA DE MARCA
	// ********************************************************
	if (isset($_GET['s_marca']) && $_GET['s_marca'] > 0 && isset($_GET['c']) && $_GET['c'] > 0)
	{
		$fam_info=get_family_info(intval($_GET['c']));
		$brand=get_produtc_brand(intval($_GET['s_marca']));
		$SEO_title=strip_html_tagsc($fam_info['fam_nome'].' - '.$brand['marca_nome'].' - '.$_SERVER['HTTP_HOST']);
		$SEO_description=strip_html_tagsc($fam_info['fam_nome'].','.$brand['marca_nome']);
		$page_name=$brand['marca_nome'];
	}
	elseif(isset($_GET['s_marca']) && $_GET['s_marca'] > 0)
	{
		$brand=get_produtc_brand($_GET['s_marca']);
		$SEO_title=strip_html_tagsc($brand['marca_nome'].' - '.$_SERVER['HTTP_HOST']);
		$SEO_description=strip_html_tagsc($brand['marca_nome']);
		$page_name=$brand['marca_nome'];
	}
	// ********************************************************
	// SE FOR PESQUISA
	// ********************************************************
	if (substr_count($_SERVER['SCRIPT_FILENAME'],'find.php') && isset($_GET['pesquisa']) && $_GET['pesquisa'] != '')
	{
		$SEO_title='Pesquisa por: '.strip_html_tagsc($_GET['pesquisa'].' - '.$_SERVER['HTTP_HOST']);
		$SEO_description='Pesquisa por: '.strip_html_tagsc($_GET['pesquisa']);
		$page_name='Pesquisa';
	}
	// ********************************************************
	// Se for novidades ou promoções:
	// ********************************************************
	if (isset($_GET['tipo_catalogo']))
	{
		if ($_GET['tipo_catalogo'] == 'novidade')
		{
			$SEO_title='Novidades'.' - '.$_SERVER['HTTP_HOST'];
			$SEO_description='Novidades';
			$page_name='Novidades';
		}
		if ($_GET['tipo_catalogo'] == 'promocao')
		{
			$SEO_title='Promoções'.' - '.$_SERVER['HTTP_HOST'];
			$SEO_description='Promoções';
			$page_name='Promoções';
		}
	}
	if(!$SEO_description)$SEO_description=$SEO_DESCRIPTION;
	$SEO_description=substr($SEO_description,0,156);

	// ********************************************************
	// GERAR FICHEIROS DE JSON
	// ********************************************************
	// SE FOR A HOME PAGE
	// ********************************************************
	if(defined('is_home'))
	{
		$time_expire=time() - 60*60*1; // Expire Time (60 minutes)
		$f_original=$GLOBALS['site_shell_url'].'files/f_json_destaque.txt';
		if((file_exists($f_original) && filesize($f_original) > 0 && filectime($f_original) > $time_expire) && (!isset($GLOBALS['gerar'])  ||  (isset($GLOBALS['gerar']) && $GLOBALS['gerar']!=1)    ))
		{
			$myFile=$f_original;
			$fh=fopen($myFile, 'r');
			$f_json_destaque=(migration_fread($fh, filesize($myFile)));
			fclose($fh);
			$f_json_destaque=json_decode($f_json_destaque,true);
			// $f_json_destaque=json_decode( preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $f_json_destaque), true );
		}
		else
		{
			$f_json_destaque=getGenFiles(array('tipo_catalogo' => 'destaque','PRODS_SHOW' => 1,'site_country' => $_SESSION['ss_site_country'],'nojson' => 1,'PRODS_LIMIT' => 20));
			$f_json_destaque='{"Produtos":['.$f_json_destaque.']}';
			//$f_json_destaque=iconv('UTF-8','UTF-8//IGNORE',$f_json_destaque);

			$myFile=$f_original;
			$fh=fopen($myFile, 'w');
			fwrite($fh, $f_json_destaque);
			fclose($fh);

			$f_json_destaque=json_decode($f_json_destaque,true);
			// $f_json_destaque=json_decode( preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $f_json_destaque), true );
		}

		$f_original=$GLOBALS['site_shell_url'].'files/f_json_promocao.txt';
		if((file_exists($f_original) && filesize($f_original) > 0 && filectime($f_original) > $time_expire) && (!isset($GLOBALS['gerar'])  ||  (isset($GLOBALS['gerar']) && $GLOBALS['gerar']!=1)    ))
		{
			$myFile=$f_original;
			$fh=fopen($myFile, 'r');
			$f_json_promocao=(migration_fread($fh, filesize($myFile)));
			fclose($fh);
			$f_json_promocao=json_decode($f_json_promocao,true);
			// $f_json_promocao=json_decode( preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $f_json_promocao), true );

		}
		else
		{
			$f_json_promocao=getGenFiles(array('tipo_catalogo' => 'promocao','PRODS_SHOW' => 1,'site_country' => $_SESSION['ss_site_country'],'nojson' => 1,'PRODS_LIMIT' => 20));
			$f_json_promocao='{"Produtos":['.$f_json_promocao.']}';
			//$f_json_promocao=iconv('UTF-8','UTF-8//IGNORE',$f_json_promocao);

			$myFile=$f_original;
			$fh=fopen($myFile, 'w');
			fwrite($fh, $f_json_promocao);
			fclose($fh);

			$f_json_promocao=json_decode($f_json_promocao,true);
			// $f_json_promocao=json_decode( preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $f_json_promocao), true );
		}


		$f_original=$GLOBALS['site_shell_url'].'files/f_json_maisvendido.txt';
		if((file_exists($f_original) && filesize($f_original) > 0 && filectime($f_original) > $time_expire) && (!isset($GLOBALS['gerar'])  ||  (isset($GLOBALS['gerar']) && $GLOBALS['gerar']!=1)    ))
		{
			$myFile=$f_original;
			$fh=fopen($myFile, 'r');
			$f_json_maisvendido=(migration_fread($fh, filesize($myFile)));
			fclose($fh);
			$f_json_maisvendido=json_decode($f_json_maisvendido,true);
			// $f_json_maisvendido=json_decode( preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $f_json_maisvendido), true );
		}
		else
		{
			$f_json_maisvendido=getGenFiles(array('tipo_catalogo' => 'maisvendido','PRODS_SHOW' => 1,'site_country' => $_SESSION['ss_site_country'],'nojson' => 1,'PRODS_LIMIT' => 20));
			$f_json_maisvendido='{"Produtos":['.$f_json_maisvendido.']}';
			$f_json_maisvendido=iconv('UTF-8','UTF-8//IGNORE',$f_json_maisvendido);

			$myFile=$f_original;
			$fh=fopen($myFile, 'w');
			fwrite($fh, $f_json_maisvendido);
			fclose($fh);

			$f_json_maisvendido=json_decode($f_json_maisvendido,true);
			// $f_json_maisvendido=json_decode( preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $f_json_maisvendido), true );
		}

		/*$f_json_destaque=getGenFiles(array('tipo_catalogo' => 'destaque','PRODS_SHOW' => 1,'site_country' => $_SESSION['ss_site_country'],'nojson' => 1,'PRODS_LIMIT' => 20));
		$f_json_destaque='{"Produtos":['.$f_json_destaque.']}';
		$f_json_destaque=iconv('UTF-8','UTF-8//IGNORE',$f_json_destaque);
		$f_json_destaque=json_decode($f_json_destaque,true);

		$f_json_promocao=getGenFiles(array('tipo_catalogo' => 'promocao','PRODS_SHOW' => 1,'site_country' => $_SESSION['ss_site_country'],'nojson' => 1,'PRODS_LIMIT' => 20));
		$f_json_promocao='{"Produtos":['.$f_json_promocao.']}';
		$f_json_promocao=iconv('UTF-8','UTF-8//IGNORE',$f_json_promocao);
		$f_json_promocao=json_decode($f_json_promocao,true);

		$f_json_maisvendido=getGenFiles(array('tipo_catalogo' => 'maisvendido','PRODS_SHOW' => 1,'site_country' => $_SESSION['ss_site_country'],'nojson' => 1,'PRODS_LIMIT' => 20));
		$f_json_maisvendido='{"Produtos":['.$f_json_maisvendido.']}';
		$f_json_maisvendido=iconv('UTF-8','UTF-8//IGNORE',$f_json_maisvendido);
		$f_json_maisvendido=json_decode($f_json_maisvendido,true);*/
	}
	elseif(isset($_GET['prod_id']) && $_GET['prod_id'] > 0)
	{
		$f_json=getGenFiles(array('fam_id' => intval($GLOBALS['familia_ativa']),'prod_id' => intval($_GET['prod_id']),'site_country' => $_SESSION['ss_site_country'],'relacionados' => 1));
		$f_json= str_replace('var products=[,','var products=[',$f_json);
		$gera_cache=gera_cache('files/filtros/json_rel_'.intval($_GET['prod_id']).'_'.$GLOBALS['site_lang'].'.js','',$f_json);
	}
	elseif((isset($_GET['cat']) && $_GET['cat'] > 0) || (isset($_GET['page_id']) && $_GET['page_id'] > 0 && $_GET['page_id'] != $GLOBALS['pesquisa_page_id']))
	{
		$tipo_catalogo='';
		if($_GET['page_id'] == $GLOBALS['destaque_page_id']) $tipo_catalogo='destaque';
		elseif($_GET['page_id'] == $GLOBALS['outlet_page_id']) $tipo_catalogo='outlet';
		elseif($_GET['page_id'] == $GLOBALS['promocao_page_id']) $tipo_catalogo='promocao';
		elseif($_GET['page_id'] == $GLOBALS['novidade_page_id']) $tipo_catalogo='novidade';
		elseif($_GET['page_id'] == $GLOBALS['dodia_page_id']) $tipo_catalogo='dodia';
		if(isset($_GET['cat']) && $_GET['cat'] > 0)
		{
			$id_org_gerador=isset($_GET['cat']) ? $_GET['cat'] : (isset($_GET['c']) && $_GET['c'] > 0 ? $_GET['c'] : $fam_id_cf); // FAMILIAS
			$f_json=getGenFiles(array('cat' => intval($id_org_gerador),'PRODS_SHOW' => 1,'site_country' => $_SESSION['ss_site_country']));
			$f_json=preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $f_json);
			$gera_cache=gera_cache('files/filtros/json_'.$id_org_gerador.'_'.$GLOBALS['site_lang'].'.js','',$f_json);
			$FILTROS=getGenFiles(array('cat' => intval($id_org_gerador),'FILTROS_SHOW' => 1,'site_country' => $_SESSION['ss_site_country']));
		}
		elseif($tipo_catalogo != '')
		{
			$f_json=getGenFiles(array('tipo_catalogo' => urlencode($tipo_catalogo),'PRODS_SHOW' => 1,'site_country' => $_SESSION['ss_site_country']));
			$gera_cache=gera_cache('files/filtros/json_'.urlencode($tipo_catalogo).'_'.$GLOBALS['site_lang'].'.js','',$f_json);
			$FILTROS=getGenFiles(array('tipo_catalogo' => urlencode($tipo_catalogo),'FILTROS_SHOW' => 1,'site_country' => $_SESSION['ss_site_country']));
		}
		elseif((isset($_GET['page_id']) && $_GET['page_id'] > 0 && $_GET['page_id'] == $GLOBALS['catalog_page_id']) && !isset($_GET['cat']))
		{
			$f_json=getGenFiles(array('ALLPRODUCTS' => 1,'PRODS_SHOW' => 1,'site_country' => $_SESSION['ss_site_country']));
			$gera_cache=gera_cache('files/filtros/json_'.urlencode($tipo_catalogo).'_'.$GLOBALS['site_lang'].'.js','',$f_json);
			$FILTROS=getGenFiles(array('ALLPRODUCTS' => 1,'FILTROS_SHOW' => 1,'site_country' => $_SESSION['ss_site_country']));
		}
		elseif((isset($_GET['page_id']) && $_GET['page_id'] > 0 && ($_GET['page_id'] == $GLOBALS['registo_page_id'] || $_GET['page_id'] == $GLOBALS['wishlist_page_id'])) && isset($_GET['show_wishlist']) &&  $_GET['show_wishlist'] == 1)
		{
			$dados=cliente_logado() ;

			if($dados) $cli_id=$dados['cli_id']; else $cli_id=0;
			$prods=getWishListCliente($cli_id,$_SESSION['CLIENTE_ID_TEMP']);
			$f_json=getGenFiles(array('filtro_wishlist' => 1,'session_p' => migration_implode(';',$prods),'site_country' => $_SESSION['ss_site_country']));
			$gera_cache=gera_cache('files/filtros/json_wishlist_'.uniqid().'_'.$GLOBALS['site_lang'].'.js','',$f_json);
		}
	}
	elseif(isset($_GET['s_marca']))
	{
		$id_org_gerador=(isset($_GET['c']) && $_GET['c'] > 0 ? $_GET['c'] : 0);
		$f_json=getGenFiles(array('filtro_fam' => $id_org_gerador,'filtro_marcas' => intval($_GET['s_marca']),'PRODS_SHOW' => 1));
		$gera_cache=gera_cache('files/filtros/json_m_'.intval($_GET['s_marca']).'_'.$GLOBALS['site_lang'].'.js','',$f_json);
		$FILTROS=getGenFiles(array('filtro_fam' => $id_org_gerador,'filtro_marcas' => intval($_GET['s_marca']),'FILTROS_SHOW' => 1));
	}
	elseif(isset($_GET['pesquisa']) )
	{
		$pesquisa=strip_html_tags($_GET['pesquisa']);
		$f_json=getGenFiles(array('pesquisa' => urlencode($pesquisa),'filtro_pesquisa' => 1,'PRODS_SHOW' => 1,'PRODS_LIMIT' => 300));
		if(substr_count($f_json,'window.location.href')){ echo $f_json;exit;}
		$pesquisaTxt= '<script>'.$f_json.'</script>';
	}
	// OBTER TITULOS DAS PÁGINAS // TODO
	// $page_info=getPageInfo();

	if($SEO_title)$SEO_title=str_replace('"',' ',html_entity_decode($SEO_title,ENT_QUOTES,"UTF-8"));
	if($SEO_description)$SEO_description=str_replace('"',' ',html_entity_decode($SEO_description,ENT_QUOTES,"UTF-8"));


	if($_GET['amp']==1)include 'index_amp.php';
	else
	{


?><!DOCTYPE html>
<html lang="<?php echo $GLOBALS['site_lang']?>">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="robots" content="INDEX,FOLLOW,ARCHIVE">
    <meta name="viewport" content="width=device-width,initial-scale=1">
	<link rel="canonical" href="<?php echo $https.$_SERVER['HTTP_HOST'].parse_url( $_SERVER['REQUEST_URI'],PHP_URL_PATH ); ?>" />
	<link rel="alternate" hreflang="<?php echo $GLOBALS['site_lang'];?>-<?php echo $GLOBALS['site_lang'];?>" href="<?php echo $http.$_SERVER['HTTP_HOST'].parse_url( $_SERVER['REQUEST_URI'],PHP_URL_PATH ); ?>" />
	<link rel="dns-prefetch" href="//fonts.googleapis.com"/>
	<link rel="dns-prefetch" href="//www.google-analytics.com"/>
	<meta property="og:title" content="<?php echo (isset($page_info) && $page_info['title'] !='' ? $page_info['title'] : $SEO_title); ?>">
	<meta property="og:url" content="<?php echo $GLOBALS['site_lang'];?>" href="<?php echo $http.$_SERVER['HTTP_HOST'].parse_url( $_SERVER['REQUEST_URI'],PHP_URL_PATH ); ?>">
	<meta property="og:type" content="website">
	<meta property="og:description" content="<?php echo (isset($page_info) && $page_info['description'] !='' ? $page_info['description'] : $SEO_description); ?>">
	<?php if(isset($imgfb) && $imgfb){?>
	<link rel="image_src" href="<?php echo $GLOBALS['site_http_url'].$imgfb?>" />
	<meta property="og:image" content="<?php echo $GLOBALS['site_http_url'].$imgfb?>" />
	<? }?>
	<meta name="twitter:card" content="summary_large_image"/>
	<meta name="twitter:description" content="<?php echo (isset($page_info) && $page_info['description'] !='' ? $page_info['description'] : $SEO_description); ?>"/>
	<meta name="twitter:title" content="<?php echo (isset($page_info) && $page_info['title'] !='' ? $page_info['title'] : $SEO_title); ?>"/>
	<meta name="twitter:site" content="@<?php echo $TAG_EMPRESA?>"/>
	<meta name="twitter:image" content="<?php echo $GLOBALS['site_http_url'].$imgfb?>"/>
	<meta name="twitter:creator" content="@<?php echo $TAG_EMPRESA?>"/>
    <meta name="description" content="<?php echo (isset($page_info) && $page_info['description'] !='' ? $page_info['description'] : $SEO_description); ?>">
    <meta name="author" content="<?php echo AUTOR;?>">
	<meta name="revisit-after" content="3 days" />
	<meta http-equiv="content-language" content="<?php echo $GLOBALS['site_lang'];?>"/>

	<meta name="facebook-domain-verification" content="unno0qw6kuidsi5xj9wfndmog2dpsn" />

    <title><?php echo (isset($page_info) && $page_info['title'] !='' ? $page_info['title'] : $SEO_title); ?></title>
	<?php
	/*
	//Descomentar se o site tiver varias linguas
	$db_link=db_opendb_conection($GLOBALS['DB_host'],$GLOBALS['DB_user'],$GLOBALS['DB_pass']);
	$rs=new Dataobj;
	$sql='SELECT Sigla,Cabecalho FROM linguas where Visivel=1 ORDER BY Ordem ASC';
	$rs->db_open($db_link,$GLOBALS['DB_name'],$sql);
	if(!$rs->EOF())
	{
		while(!$rs->EOF())
		{
			$sigla=$rs->db_data['Sigla'];
			echo '<link rel="alternate" hreflang="'.$sigla.'-'.$sigla.'" href="'.str_replace('-'.$GLOBALS['site_lang'],'-'.$sigla,$http.$_SERVER['HTTP_HOST'].parse_url( $_SERVER['REQUEST_URI'],PHP_URL_PATH )).'" />';
			echo "\n";

			$rs->db_next();
		}
		$rs->db_close();
	}
	*/?>
	<link rel="shortcut icon" href="files/icons/favicon_v_<?php echo filemtime('files/icons/favicon.ico')?>.ico" type="image/x-icon"/>
    <link rel="apple-touch-icon" sizes="57x57"   href="files/icons/apple-icon-57x57_v_<?php echo filemtime('files/icons/apple-icon-57x57.png')?>.png">
	<link rel="apple-touch-icon" sizes="60x60"   href="files/icons/apple-icon-60x60_v_<?php echo filemtime('files/icons/apple-icon-60x60.png')?>.png">
	<link rel="apple-touch-icon" sizes="72x72"   href="files/icons/apple-icon-72x72_v_<?php echo filemtime('files/icons/apple-icon-72x72.png')?>.png">
	<link rel="apple-touch-icon" sizes="76x76"   href="files/icons/apple-icon-76x76_v_<?php echo filemtime('files/icons/apple-icon-76x76.png')?>.png">
	<link rel="apple-touch-icon" sizes="114x114" href="files/icons/apple-icon-114x114_v_<?php echo filemtime('files/icons/apple-icon-114x114.png')?>.png">
	<link rel="apple-touch-icon" sizes="120x120" href="files/icons/apple-icon-120x120_v_<?php echo filemtime('files/icons/apple-icon-120x120.png')?>.png">
	<link rel="apple-touch-icon" sizes="144x144" href="files/icons/apple-icon-144x144_v_<?php echo filemtime('files/icons/apple-icon-144x144.png')?>.png">
	<link rel="apple-touch-icon" sizes="152x152" href="files/icons/apple-icon-152x152_v_<?php echo filemtime('files/icons/apple-icon-152x152.png')?>.png">
	<link rel="apple-touch-icon" sizes="180x180" href="files/icons/apple-icon-180x180_v_<?php echo filemtime('files/icons/apple-icon-180x180.png')?>.png">
	<link rel="icon" type="image/png" sizes="192x192" href="files/icons/favicon-192x192_v_<?php echo filemtime('files/icons/favicon-192x192.png')?>.png">
	<link rel="icon" type="image/png" sizes="160x160" href="files/icons/favicon-160x160_v_<?php echo filemtime('files/icons/favicon-160x160.png')?>.png">
	<link rel="icon" type="image/png" sizes="96x96"   href="files/icons/favicon-96x96_v_<?php echo filemtime('files/icons/favicon-96x96.png')?>.png">
	<link rel="icon" type="image/png" sizes="32x32"	  href="files/icons/favicon-32x32_v_<?php echo filemtime('files/icons/favicon-32x32.png')?>.png">
	<link rel="icon" type="image/png" sizes="16x16"   href="files/icons/favicon-16x16_v_<?php echo filemtime('files/icons/favicon-16x16.png')?>.png">
	<link rel="manifest" href="<?php echo SITE_HTTP_URL?>files/icons/manifest_v_<?php echo filemtime('files/icons/manifest.json')?>.json">
	<!-- Chrome,Firefox OS and Opera -->
	<meta name="theme-color" content="<?php echo $GLOBALS['theme_color']?>">
	<!-- Windows Phone -->
	<meta name="msapplication-navbutton-color" content="<?php echo $GLOBALS['theme_color']?>">
	<!-- iOS Safari -->
	<meta name="apple-mobile-web-app-status-bar-style" content="<?php echo $GLOBALS['theme_color']?>">
	<meta name="msapplication-TileColor" content="<?php echo $GLOBALS['theme_color']?>">
	<meta name="msapplication-TileImage" content="files/icons/ms-icon-144x144_v_<?php echo filemtime('files/icons/ms-icon-144x144.png')?>.png">
	<link href="//fonts.googleapis.com/css?family=Open+Sans:400,600" rel="stylesheet">
	<?
	// ********************************************************
	// SE FOR A HOME PAGE
	// ********************************************************
	if(defined('is_home'))
	{
		?>
		<script type="application/ld+json">
		{
			"@context": "http://schema.org",
			"@type": "WebSite",
			"name": "<?php echo $TAG_EMPRESA?>",
	  		"alternateName": "<?php echo $SEO_DESCRIPTION?>",
			"url": "<?php echo $GLOBALS['site_http_url']?>",
			"potentialAction": {
				"@type": "SearchAction",
				"target": "<?php echo $GLOBALS['site_http_url']?>p<?php echo $pesquisa_page_id?>-pesquisa-pt?pesquisa={search_term_string}",
				"query-input": "required name=search_term_string"
			}
		}
		</script>
		<?
	}
	// ********************************************************
	// SE FOR UM PRODUTO
	// ********************************************************
	if ($page_id == $GLOBALS['products_page_id'])
	{?>
		<script type="application/ld+json">
	    {
	        "@context": "http://schema.org/",
	        "@type": "Product",
	        "name": "<?php echo $SEO_title?>",
	        "image": "<?php echo $imgfb?>",
	        "description": "<?php echo $SEO_description?>",
	        "brand": {
	            "@type": "Thing",
	            "name": "<?php echo $prods['prod_marca']['marca_nome']?>"
	        },
	        "offers": {
	            "@type": "Offer",
	            "priceCurrency": "<?php echo MOEDA_ISO?>",
	            "price": "<?php

	            echo $prods['prod_precos']['PVP'];

	            ?>",
	            "priceValidUntil": "<?php

				$date=strtotime("+7 day");
				echo date('Y-M-d',$date);

	            ?>",
	            "itemCondition": "http://schema.org/NewCondition",
	            "availability": "http://schema.org/<?php


				$precos=$prods['prod_precos'];
				$PODE_ENCOMENDAR=$precos['PODE_ENCOMENDAR'];

	            if($PODE_ENCOMENDAR || $precos['STOCK'] > 0)echo 'InStock';
	            else echo 'Outofstock';

	            	?>",
	            "seller": {
	                "@type": "Organization",
	                "name": "<?php echo $TAG_EMPRESA?>"
	            }
	        }
	    }
	    </script>
	    <?
		$amp_url=$https.$_SERVER['HTTP_HOST'].parse_url( $_SERVER['REQUEST_URI'],PHP_URL_PATH );
		$amp_url=str_replace($https.$_SERVER['HTTP_HOST'].'/p',$https.$_SERVER['HTTP_HOST'].'/amp',$amp_url);
		?><link rel="amphtml" href="<?php echo $amp_url?>" />
		<?php
	}
	?>
	<!-- CSS COMUNS A TODOS OS PROJETOS -->
    <link rel="stylesheet" type="text/css" media="all" href="<?php echo SITE_HTTP_URL?>external_api2/site/reset/reset.css">
    <link href="https://fonts.googleapis.com/css2?family=Karla:wght@400;700&display=swap" rel="stylesheet">
	<!-- BOOTSTRAP -->
    <link rel="stylesheet" type="text/css" media="all" href="<?php echo SITE_HTTP_URL?>external_api2/site/bootstrap/css/bootstrap.min.css">
	<!-- FONT AWESOME -->
    <link rel="stylesheet" type="text/css" media="all" href="<?php echo SITE_HTTP_URL?>external_api2/site/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" media="all" href="<?php echo SITE_HTTP_URL?>external_api2/site/font-awesome2/css/fa-solid.css">
    <link rel="stylesheet" type="text/css" media="all" href="<?php echo SITE_HTTP_URL?>external_api2/site/font-awesome2/css/fontawesome.css">
    <script defer src="//use.fontawesome.com/releases/v5.0.8/js/all.js"></script>
    <!-- CSS PROJETO -->
	<link rel="stylesheet" type="text/css" media="all" href="<?php echo SITE_HTTP_URL?>layout/<?php echo PROJETO?>/filtros/filtros_v_<?php echo dumpcache?>.css">
	<link rel="stylesheet" type="text/css" media="all" href="<?php echo SITE_HTTP_URL?>layout/<?php echo PROJETO?>/css/css_external/global_v_<?php echo dumpcache?>.css">
	<link rel="stylesheet" type="text/css" media="all" href="<?php echo SITE_HTTP_URL?>layout/<?php echo PROJETO?>/css/css_external/blocktags_v_<?php echo dumpcache?>.css">
	<link rel="stylesheet" type="text/css" media="all" href="<?php echo SITE_HTTP_URL?>layout/<?php echo PROJETO?>/css/css_external/blocksearch_v_<?php echo dumpcache?>.css">
	<!-- CSS MENUS -->
	<link rel="stylesheet" type="text/css" media="all" href="<?php echo SITE_HTTP_URL?>layout/<?php echo PROJETO?>/menu/menu_topo_v_<?php echo dumpcache?>.css">
	<link rel="stylesheet" type="text/css" media="all" href="<?php echo SITE_HTTP_URL?>layout/<?php echo PROJETO?>/menu/menu_drop_v_<?php echo dumpcache?>.css">
	<!-- SCRIPTS EXTERNOS -->
	<link rel="stylesheet" type="text/css" media="all" href="<?php echo SITE_HTTP_URL?>external_api2/site/reveal/jquery.fancybox_v_<?php echo dumpcache?>.css">
	<script>var APPRISE_LOGO='<?php echo (defined('LOGOTIPO_POPUPS') ? LOGOTIPO_POPUPS : 'layout/'.PROJETO.'/logos/logo_top_resp.png'); ?>';</script>
	<link rel="stylesheet" type="text/css" media="all" href="<?php echo SITE_HTTP_URL?>external_api2/site/apprise/apprise-v2_v_<?php echo dumpcache?>.css">
	<link rel="stylesheet" type="text/css" media="all" href="<?php echo SITE_HTTP_URL?>external_api2/site/chosen/chosen_v_<?php echo dumpcache?>.css">
	<link rel="stylesheet" type="text/css" media="all" href="<?php echo SITE_HTTP_URL?>external_api2/site/mobile_menu/blurred-menu_v_<?php echo dumpcache?>.css">
	<link rel="stylesheet" type="text/css" media="all" href="<?php echo SITE_HTTP_URL?>external_api2/site/mobile_menu/push2/powerlistmenu_v_<?php echo dumpcache?>.css">
	<!-- SLIDE BLOCOS RESPONSIVO -->
	<link rel="stylesheet"  href="<?php echo SITE_HTTP_URL?>external_api2/site/slider_blocos/css/lightslider_v_<?php echo dumpcache?>.css">
	<!-- MEDIAS -->
	<link rel="stylesheet" href="<?php echo SITE_HTTP_URL?>core/media/slides/js3/jquery.bxslider.css" type="text/css" media="all">
	<link rel="stylesheet" type="text/css" media="all" href="<?php echo SITE_HTTP_URL?>layout/<?php echo PROJETO?>/css/template_v_<?php echo dumpcache;?>.css">
	<!-- PRODUTOS/FILTROS -->
	<link rel="stylesheet" href="<?php echo SITE_HTTP_URL?>layout/<?php echo PROJETO?>/css/template_blocos_v_<?php echo dumpcache?>.css" type="text/css" media="all">
	<link rel="stylesheet" href="<?php echo SITE_HTTP_URL?>layout/<?php echo PROJETO?>/css/template_cart_v_<?php echo dumpcache?>.css" type="text/css" media="all">
	<link rel="stylesheet" href="<?php echo SITE_HTTP_URL?>layout/<?php echo PROJETO?>/css/template_media_v_<?php echo dumpcache?>.css" type="text/css" media="all">
	<!-- TABS -->
	<link href="<?php echo SITE_HTTP_URL?>external_api2/site/tabs/css/easy-responsive-tabs_v_<?php echo dumpcache?>.css" rel="stylesheet" type="text/css">
	<!-- GERADO -->
	<link href="<?php echo SITE_HTTP_URL?>layout/<?php echo PROJETO?>/css/template_geradas_v_<?php echo dumpcache?>.css" rel="stylesheet" type="text/css">
	<?php if($headers_adicionais) { ?>
	<link href="<?=SITE_HTTP_URL?>layout/<?=PROJETO?>/css/catalogo_v_<?=dumpcache?>.css" rel="stylesheet" type="text/css">
	<?php } ?>
	<?php if(isset($GLOBALS['tem_menu_top']) && $GLOBALS['tem_menu_top'] == 1){?><link rel="stylesheet" href="layout/<?php echo PROJETO?>/menu/menu_topo_horizontal_v_<?php echo dumpcache?>.css" type="text/css" media="all" /><?php }?>

	<link rel="stylesheet" type="text/css" href="<?php echo SITE_HTTP_URL?>external_api2/site/tooltipster/css/tooltipster.bundle.min.css" />
	<?
	/*
	 <link rel="stylesheet" type="text/css" href="<?php echo SITE_HTTP_URL?>external_api2/site/megamenu/css/style.css" />
	 */
	?>
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="//oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="//oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
	<!-- JQUERY VAI FICAR NESTA ZONA TEMPORARIAMENTE -->
	<script src="<?php echo SITE_HTTP_URL?>external_api2/site/jquery/jquery-1.12.3.min.js"></script>
	<script src="<?php echo SITE_HTTP_URL?>external_api2/site/jquery/jquery-migrate-1.3.0.min.js"></script>


	<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '527193750339986');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=527193750339986&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->


<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-638689566"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
 
  gtag('config', 'AW-638689566');
</script>




    <?=$pesquisaTxt?>
	<script type="text/javascript" src="<?php echo SITE_HTTP_URL?>external_api2/site/mobile_menu/jquery-ui-1.js"></script>
	<script type="text/javascript" src="<?php echo SITE_HTTP_URL?>external_api2/site/mobile_menu/blurry-menu_v_<?php echo dumpcache?>.js"></script>
	<script type="text/javascript" src="<?php echo SITE_HTTP_URL?>external_api2/site/mobile_menu/push2/powerlistmenu.js"></script>
	<? /* 	<script type="text/javascript" src="<?php echo SITE_HTTP_URL?>layout/<?php echo PROJETO?>/js/search.js"></script> */ ?>


	<script type="text/javascript">
		var powerinstance;
		jQuery(function($){
			powerinstance=new Powerlistmenu({menuid: 'powermenu1'});
			powerinstance2=new Powerlistmenu({menuid: 'powermenu2',rightarrow: '<span class="right">+</span>',selectedul: '#selected<?php echo (isset($_GET['frame']) && intval($_GET['frame']) > 0 ? intval($_GET['frame']) : ''); ?>'});
		});
	</script>
	<script src="<?php echo SITE_HTTP_URL?>files/linguas/linguas_v_<?php echo dumpcache?>.js"></script>
	<script src="<?php echo SITE_HTTP_URL?>external_api2/site/bootstrap/js/bootstrap.min_v_<?php echo dumpcache?>.js"></script>
	<script src="<?php echo SITE_HTTP_URL?>external_api2/site/bootstrap/js/bootstrap-datepicker_v_<?php echo dumpcache?>.js"></script>
	<script src="<?php echo SITE_HTTP_URL?>external_api2/site/bootstrap/js/bootstrap-slider.min_v_<?php echo dumpcache?>.js"></script>
	<script src="<?php echo SITE_HTTP_URL?>external_api2/site/bootstrap/js/bootstrap-select.min_v_<?php echo dumpcache?>.js"></script>
	<script src="<?php echo SITE_HTTP_URL?>external_api2/site/bootstrap/js/i18n/<?php echo $GLOBALS['site_lang'];?>.min_v_<?php echo dumpcache?>.js"></script>
	<script src="<?php echo SITE_HTTP_URL?>external_api2/site/chosen/chosen.jquery.min2_v_<?php echo dumpcache?>.js"></script>
	<script src="<?php echo SITE_HTTP_URL?>external_api2/site/apprise/apprise-v2_v_<?php echo dumpcache?>.js"></script>
	<script src="<?php echo SITE_HTTP_URL?>external_api2/site/tooltipster/js/tooltipster.bundle_v_<?php echo dumpcache?>.js"></script>
	<script src="<?php echo SITE_HTTP_URL?>external_api2/site/reveal/jquery.fancybox-min_v_<?php echo dumpcache?>.js"></script>
	<script src="<?php echo SITE_HTTP_URL?>external_api2/site/placeholder_v_<?php echo dumpcache?>.js"></script>
	<script src="<?php echo SITE_HTTP_URL?>external_api2/site/jquery/jquery.easing.min.js"></script>
	<script src="<?php echo SITE_HTTP_URL?>external_api2/site/filtros/jquery.cookies.2.2.0.min_v_<?php echo dumpcache?>.js"></script>
	<script>
		var TIPOPAGINA='<?php echo (isset($_GET['show_wishlist']) && $_GET['show_wishlist'] ? 'wishlist' : '')?>';
		var SITE_HTTP_URL='<?php echo $GLOBALS['site_http_url'];?>';
		var SITE_HTTP_AJAX_URL='<?php echo $GLOBALS['site_http_ajax_url'];?>';
		var PROJETO='<?php echo PROJETO;?>';
		var HOME='<?php echo (defined('is_home') ? 1 : 0);?>';
		var pesquisa='<?php if(isset($_GET["pesquisa"])) echo base64_encode($_GET["pesquisa"]); else echo "";?>';
		var id_produto='<?php if(isset($_GET["prod_id"])) echo intval($_GET["prod_id"])?>';
		var view_type='<?php if(isset($_GET['view'])) echo $_GET['view']; else echo 0 ?>';
		var ADICIONAR='<?php echo getLinguas('key_adicionar')?>';
		var homeslider_loop=1;
		var homeslider_pause=333000;
		var homeslider_speed=500;
		var homeslider_width=1170;
		var LINGUA='<?php echo $GLOBALS['site_lang']?>';
		var PRODUCT_DIA='<?php echo detectProdutosDia();?>';
		var TEM_ENC_SEM_STOCK='<?php echo ((isset($GLOBALS['carrinho_conf']) && $GLOBALS['carrinho_conf']['tem_enc_sem_stock'] == 1) ? 1 : 0);?>';
	</script>
	<script type="text/javascript" src="layout/<?php echo PROJETO?>/css/css_external/jquery.easing.js"></script>
	<script type="text/javascript" src="layout/<?php echo PROJETO?>/css/css_external/tools.js"></script>
	<script type="text/javascript" src="layout/<?php echo PROJETO?>/css/css_external/global.js"></script>
	<script type="text/javascript" src="layout/<?php echo PROJETO?>/css/css_external/10-bootstrap.min.js"></script>
	<script type="text/javascript" src="layout/<?php echo PROJETO?>/css/css_external/jquery.scrollTo.js"></script>
	<script type="text/javascript" src="layout/<?php echo PROJETO?>/css/css_external/jquery.autocomplete.js"></script>
	<script type="text/javascript" src="layout/<?php echo PROJETO?>/css/css_external/jquery.lazyload.js"></script>
	<script src="<?php echo SITE_HTTP_URL?>external_api2/site/slider_blocos/js/lightslider_v_<?php echo filemtime(SITE_SHELL_URL.'external_api2/site/slider_blocos/js/lightslider.js')?>.js"></script>
	<script src="<?php echo SITE_HTTP_URL?>external_api2/site/filtros/thenBy.js"></script>
	<script>
		var tipopagina='<?php echo (isset($tipo_catalogo) ? $tipopagina : '');?>';
		var today_date='<?php echo date('Y-m-d')?>';
		var linguas='';
		var filtro_selecionado='<?php if(isset($_GET['filtro'])) echo addslashes($_GET['filtro']); else echo "0";?>';
		var im_fnd="";
		var SITE_TITLE ="<?php if(isset($SEO_title))echo $SEO_title;?>";
		var SITE_PATH ="<?php echo $GLOBALS['site_http_url'];?>";
		var SESSAO="<?php echo (isset($GLOBALS['cli_id']) ? $GLOBALS['cli_id'] : '');?>";
		var REVEN2="";
		var REVEN="";
		var filtros_naoativos='';
		var marca_ativa='<?php echo (isset($marca_ativa) ? $marca_ativa : '');?>';
		var familia_ativa='<?php echo (isset($_GET['cat']) ? intval($_GET['cat']) : '');?>';
		<?php if(isset($produto) && $produto){?>var produto_ativo='2';<?php }else{?>var produto_ativo='';<?php }?>
		var pesquisa='<?php if(isset($_GET["pesquisa"])) echo base64_encode($_GET["pesquisa"]); else echo "";?>';
		var id_produto='<?php if(isset($_GET["prod_id"])) echo intval($_GET["prod_id"]);?>';
		var view_type='<?php if(isset($_GET['view'])) echo $_GET['view']; else echo 0 ?>';
	</script>
	<script id="cookiebarjs" src="<?php echo SITE_HTTP_URL?>layout/cookiebar.js?dp=<?=dumpcache?>&lang=<?=$GLOBALS['site_lang']?>" type="text/javascript"></script><?

	if(isset($gera_cache) && $gera_cache!=''){ echo $gera_cache; }
	if(isset($f_json) && $f_json!='' || isset($_GET["pesquisa"]) || isset($_GET["show_wishlist"])){?><script src="<?php echo SITE_HTTP_URL?>external_api2/site/filtros/filter_v_<?php echo filemtime(SITE_SHELL_URL.'external_api2/site/filtros/filter.js')?>.js"></script><?php }?>

	<script src="<?php echo SITE_HTTP_URL?>external_api2/site/filtros/filter_destroy_v_<?php echo dumpcache?>.js"></script>
	<script src="layout/<?php echo PROJETO?>/js/funcoes_v_<?php echo dumpcache?>.js"></script>
	<script src="<?php echo SITE_HTTP_URL?>core/media/slides/js3/jquery.bxslider.js"></script>
	<script src="<?php echo SITE_HTTP_URL?>layout/<?php echo PROJETO?>/menu/menu_drop.js"></script>
	<script src="<?php echo SITE_HTTP_URL?>external_api2/site/tabs/js/easy-responsive-tabs.js"></script>

	<?php if(isset($GLOBALS['tem_menu_top']) && $GLOBALS['tem_menu_top'] == 1){?><script src="layout/<?php echo PROJETO?>/menu/menu_topo_v_<?php echo dumpcache?>.js"></script><?php }?>
	<?php if(file_exists(SITE_SHELL_URL.'files/promos/promos.js')){?><script src="<?php echo SITE_HTTP_URL?>files/promos/promos.js?dp=<?php echo filemtime(SITE_SHELL_URL.'files/promos/promos.js')?>"></script><?php }?>
	<!-- MEGAMENU -->
	<script src="<?php echo SITE_HTTP_URL?>external_api2/site/megamenu/js/megamenu.js"></script>
	<!-- FICHEIRO QUE CHAMA TODAS AS FUNCOES -->
	<script src="<?php echo SITE_HTTP_URL?>layout/<?php echo PROJETO?>/js/site_v_<?php echo dumpcache?>.js"></script>

</head>
<?php
$body_style=''; $body_script=''; $imagem_fundo=''; $body_defs='';
$db_link=db_opendb_conection($GLOBALS['DB_host'],$GLOBALS['DB_user'],$GLOBALS['DB_pass']);
$rs=new DataObj;
// LER DADOS DO TEMPLATE
// SÓ VAMOS TER TEMPLATES DA LINGUA DEFAULT
if($GLOBALS['template'] > 0) $sql="SELECT templates.*,Texto1,Texto2 FROM templates inner join templates_lang on templates_lang.ID_PAI=templates.ID where Visivel=1 and templates.ID=".$GLOBALS['template']." and Lang='".$GLOBALS['lingua_website']."'";
else $sql="select templates.*,Texto1,Texto2 from templates inner join templates_lang on templates_lang.ID_PAI=templates.ID where Visivel=1 and Lang='".$GLOBALS['lingua_website']."' order By templates.ID ASC";
$rs->db_open($db_link,$DB_name,$sql);
if(!$rs->EOF())
{
	$GLOBALS['template']=$rs->db_data['ID'];
	if(!$GLOBALS['site_template'])$GLOBALS['site_template']=$GLOBALS['template'];
	if($rs->db_data['img_ext'])
	{
		$imagem_fundo=$GLOBALS['site_http_url'].'files/templates/'.$rs->db_data['ID'].'_1.'.$rs->db_data['img_ext'];
		//Agora vamos obter a data de alteração do ficheiro
		$cache_date=filemtime('files/templates/'.$rs->db_data['ID'].'_1.'.$rs->db_data['img_ext']);
		$imagem_fundo=$imagem_fundo.'?d='.$cache_date;

	}
	$margem_top=$rs->db_data['margem_top'];
	$bg_color=$rs->db_data['bg_color'];
	$efeito=$rs->db_data['efeito'];
	$url=$rs->db_data['URL'];
	$site_width=$rs->db_data['site_width'];
	$estilo=$rs->db_data['estilo'];
	$estilo2=$rs->db_data['estilo2'];
	$topo=limpa_editor_lixo($rs->db_data['Texto1']);
	$rodape=limpa_editor_lixo($rs->db_data['Texto2']);
	if($url){if(!substr_count($url,'http'))$url='http://'.$url;}
}
$rs->db_close();
$imagem_fundo2='';//show_media_background();
if($imagem_fundo2) $imagem_fundo=$imagem_fundo2;

if($imagem_fundo)
{
	if($bg_color)$body_style .= 'background-color:'.$bg_color.';';
	if($imagem_fundo) $body_style .= 'background-image:url('.$imagem_fundo.');';
	if($efeito==1) $body_style .= ' background-repeat:repeat-x;';
	if($efeito==2) $body_style .= ' background-repeat:repeat-y;';
	if($efeito==3) $body_style .= ' background-repeat:no-repeat;background-position:center 180px;';
	if($efeito==4) $body_style .= ' background-repeat:no-repeat;background-position:top;';
	if($efeito==5) $body_style .= ' background-repeat:no-repeat;background-position:top right;';
}
else
{
	$body_defs .= ' ';
	if($bg_color) $body_style .= 'background-color:'.$bg_color.';';
}
echo '<body'; if($body_defs){ echo $body_defs;} if($body_style){ echo " style='$body_style' "; } echo  ' id="page1">';
if($margem_top) echo '<div style="width:100%;height:'.$margem_top.'px; z-index:1"></div>';
if($estilo==1) echo '<div style="width:100%;text-align:center">';
if($site_width)
{
	if($estilo2==1) $txt_align="center";else $txt_align="left";
	if($PageEnter && !$GLOBALS['online_edit']) echo "<div id='content' style='width:$site_width;text-align:".$txt_align.";float:none;margin-left:auto;margin-right:auto;z-index:2;display:none'>";
	else echo "<div style='width:$site_width;text-align:".$txt_align.";float:none;margin-left:auto;margin-right:auto;z-index:2'>";
}
else{ if($PageEnter && !$GLOBALS['online_edit']) echo "<div id='content' style='width:100%;text-align:".$txt_align.";float:none;margin-left:auto;margin-right:auto;z-index:2;display:none'>";}

if($topo && !isset($_GET['popup']))
{
	if($GLOBALS['online_edit'] && !$GLOBALS['prev']) edit_content($page_id,$topo); else put_content($topo);
}

/* CONTEUDO */
if(isset($page_id))
{
	if(!defined('is_home')) echo BREADCRUMBS();
	if (!$GLOBALS['ocultar_titulo'])  echo '<div class="titulo_d">'.$page_name.'</div>';

	show_content($page_id);
}

/* RODAPE */
if($GLOBALS['rodape'] && !isset($_GET['popup'])) put_content($rodape);

?>


<?php echo google_analytics(); ?>

</body>
</html><?
}?>
