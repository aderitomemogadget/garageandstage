<?php
if (isset($_SERVER['SCRIPT_FILENAME']) && $_SERVER['SCRIPT_FILENAME'] == __FILE__)
{
	exit();
}

function show_multiple_menus($id)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$m_http_url_images,$site_http_url,$tema,$site_lang,$page_id,$seo,$site_shell_url;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs = new Dataobj; $return = '';


	$cache_filename = SITE_SHELL_URL.'files/cache/show_multiple_menus_'.$id.'_'.$GLOBALS['site_lang'].'.txt';

	$time_expire = time() - 60*60*24*1;
	$gerar = '';

	if(isset($_GET['gerar'])) $gerar = intval($_GET['gerar']);
	// echo $cache_filename;
	if($gerar!=1 && file_exists($cache_filename) && filectime($cache_filename) > $time_expire) $return = file_get_contents($cache_filename);
	else
	{

		// $sql='SELECT ID, TipoMenu FROM menus_links WHERE ID_ORG="'.$id.'" AND Visivel=1 ORDER BY Ordem ASC';
		$sql = 'SELECT menus_links.ID, menus_links.TipoMenu,  menus_links.catalogo_id,  menus_links.class,  menus_links.video, menus_links.img_ext, menus_links.novajanela, menus_links.URL_Link, menus_links_lang.URL_Nome2 FROM menus_links INNER JOIN menus_links_lang ON menus_links_lang.ID_PAI=menus_links.ID WHERE ID_ORG="'.$id.'" AND Visivel=1 AND menus_links_lang.Lang="'.$site_lang.'" ORDER BY Ordem ASC';
		// echo $sql;
		$rs->db_open($db_link,$DB_name,$sql);

		if(!$rs->EOF())
		{

			$total = $rs->db_rows;
			$a = 0;

			$return .= '<div class="row">';
			while(!$rs->EOF())
			{
				$a++;
				$IDb = $rs->db_data['ID'];
				$TipoMenu = $rs->db_data['TipoMenu'];
				$URL_Nome = $rs->db_data['URL_Nome2'];

				if($TipoMenu == 'familias')
				{
					// if($total == $a) $return .= show_menu_footer_families($IDb, 'col-sm-2');
					// else $return .= show_menu_footer_families($IDb);
				}
				elseif($TipoMenu == 'newsletter')
				{
					ob_start();
					$return2 = '';
					newsletterRegisterSmallForm($TipoMenu, 'col-sm-2');
					$return2 = ob_get_contents(); // Grab output
					$return .= '<section class="footer-block newsletter_fot"><h4>'.$URL_Nome.'</h4><ul class="toggle-footer" style="text-align:left"><li style="text-align:left"><span>'.getLinguas('key_subscribe_newsletter2').'</span>'.$return2.'<div class="clear"></div></li><div class="clear"></div></ul></section>';
					ob_end_clean(); // Discard output buffer
				}
				else
				{
					if($total == $a) $return .= show_menu_footer_w($IDb, 'col-sm-2');
					else $return .= show_menu_footer_w($IDb);
				}

				$rs->db_next();
			}
			$return .= '<div class="clear"></div>';
			$return .= '</div>';
		}
		$rs->db_close(1);

		$fh = fopen($cache_filename, 'w');
		fwrite($fh, $return);
		fclose($fh);
		chmod($cache_filename, 0755);
	}

	return $return;
}

function show_menu_footer_urls($id=0, $nomargin='col-sm-2')
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$m_http_url_images,$site_http_url,$tema,$site_lang,$page_id,$seo,$site_shell_url;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs = new Dataobj; $rs2 = new Dataobj;$i = 4; $i2 = 0; $Indexar = 0;$Index = '';$return = '';

	$cache_filename = SITE_SHELL_URL.'files/cache/show_menu_footer_urls_'.$id.'_'.$GLOBALS['site_lang'].'.txt';

	$time_expire = time() - 60*60*24*1;
	$gerar = '';

	if(isset($_GET['gerar'])) $gerar = intval($_GET['gerar']);
	// echo $cache_filename;
	if($gerar!=1 && file_exists($cache_filename) && filectime($cache_filename) > $time_expire) $return = file_get_contents($cache_filename);
	else
	{

		$sql='SELECT menus_links.ID, menus_links.TipoMenu,  menus_links.catalogo_id,  menus_links.class,  menus_links.video, menus_links.img_ext, menus_links.novajanela, menus_links.URL_Link, menus_links_lang.URL_Nome2 FROM menus_links INNER JOIN menus_links_lang ON menus_links_lang.ID_PAI=menus_links.ID WHERE ID_ORG="'.$id.'" AND Visivel=1 AND menus_links_lang.Lang="'.$site_lang.'" ORDER BY Ordem ASC';
		$rs->db_open($db_link,$DB_name,$sql);

		if(!$rs->EOF())
		{
			$URL_Nome = '';
			$sql='SELECT menus_links.class, menus_links_lang.URL_Nome2 FROM menus_links INNER JOIN menus_links_lang ON menus_links_lang.ID_PAI=menus_links.ID WHERE menus_links.ID="'.$id.'" AND menus_links.Visivel=1 AND menus_links_lang.Lang="'.$site_lang.'" ORDER BY Ordem ASC';
			$rs2->db_open($db_link, $DB_name, $sql);
			if(!$rs2->EOF())
			{
				$URL_Nome = $rs2->db_data['URL_Nome2'];
				$class = $rs2->db_data['class'];
			}
			$rs2->db_close();



			while(!$rs->EOF())
			{
				// $i++;
				$IDb = $rs->db_data['ID'];
				$img_ext = $rs->db_data['img_ext'];

				$catalogo_id = $rs->db_data['catalogo_id'];
				$class = $rs->db_data['class'];

				if($catalogo_id > 0) $URL_Link = seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$catalogo_id, $catalogo_id, 1); else $URL_Link = seo($rs->db_data['URL_Link']);

				if($URL_Link == '') $URL_Link = '#';
				$URL_Nome = $rs->db_data['URL_Nome2'];


				$video = str_replace("\n", '<br>', $rs->db_data['video']);
				$novajanela = $rs->db_data["novajanela"];
				if($novajanela == 1) $open = ' target="_blank"';
				else $open='';
				// $Indexar = $rs->db_data["Indexar"];
				if($Indexar == 0) $Index = ' rel="nofollow" ';
				else  $Index = '';


				$stl = '';
				$stl2 = '';
				if($img_ext && file_exists($site_shell_url.'files/menus/'.$IDb.'_1.'.$img_ext))
				{
					$stl = 'style="display:inline-block"';
					$stl2 = 'class="nobullet"';
				}


				if($img_ext && file_exists($site_shell_url.'files/menus/'.$IDb.'_1.'.$img_ext))
				{

					$return .= '<a '.$stl2.' href="'.$URL_Link.'" title="'.$URL_Nome.'" '.$open.' '.$Index.'><img src="files/menus/'.$IDb.'_1.'.$img_ext.'" title="'.$URL_Nome.'" alt="" /></a>';

				}
				elseif($URL_Link)
				{
					$return .= '<a href="'.$URL_Link.'" title="'.$URL_Nome.'" '.$open.' '.$Index.' class="url"><span>'.$URL_Nome.'</span></a>';

				}
				elseif($video)
				{
				}
				else
				{
					$return .= ''.$URL_Nome.'';

				}


				$i2++;
				$rs->db_next();
			}

			$return .= '';
		}
		$rs->db_close(1);

		$fh = fopen($cache_filename, 'w');
		fwrite($fh, $return);
		fclose($fh);
		chmod($cache_filename, 0755);
	}

	return $return;
}
function show_menu_footer_w($id=0, $nomargin='col-sm-2')
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$m_http_url_images,$site_http_url,$tema,$site_lang,$page_id,$seo,$site_shell_url;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs = new Dataobj; $rs2 = new Dataobj;
    $sql='SELECT menus_links.ID, menus_links.TipoMenu,  menus_links.catalogo_id,  menus_links.class,  menus_links.video, menus_links.img_ext, menus_links.novajanela, menus_links.URL_Link, menus_links_lang.URL_Nome2 FROM menus_links INNER JOIN menus_links_lang ON menus_links_lang.ID_PAI=menus_links.ID WHERE ID_ORG="'.$id.'" AND Visivel=1 AND menus_links_lang.Lang="'.$site_lang.'" ORDER BY Ordem ASC';
	$rs->db_open($db_link,$DB_name,$sql);
	$i = 4; $i2 = 0; $Indexar = 0;$Index = '';$return = '';
	if(!$rs->EOF())
	{
		$URL_Nome = '';
		$sql='SELECT menus_links.class,   menus_links_lang.URL_Nome2 FROM menus_links INNER JOIN menus_links_lang ON menus_links_lang.ID_PAI=menus_links.ID WHERE menus_links.ID="'.$id.'" AND menus_links.Visivel=1 AND menus_links_lang.Lang="'.$site_lang.'" ORDER BY Ordem ASC';
		$rs2->db_open($db_link, $DB_name, $sql);
		if(!$rs2->EOF())
		{
			$URL_Nome = $rs2->db_data['URL_Nome2'];
			$class = $rs2->db_data['class'];
		}
		$rs2->db_close();

		/* if($nomargin) $return = '<div class="col-xs-4 col-md-3 bottom_blocos '.$nomargin.'" style="padding-right:0">';
		else  */
		if($class=='block_contact_infos') $return = '<section id="'.$class.'" "><div>';
		else $return = '<section id="'.$class.'" class="footer-block">';

		if($URL_Nome) $return .= '<h4>'.$URL_Nome.'</h4>';

		$return .= '<ul class="toggle-footer">';

		while(!$rs->EOF())
		{
			// $i++;
			$IDb = $rs->db_data['ID'];
			$img_ext = $rs->db_data['img_ext'];



			$catalogo_id = $rs->db_data['catalogo_id'];
			$class = $rs->db_data['class'];

			if($catalogo_id > 0) $URL_Link = seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$catalogo_id, $catalogo_id, 1); else $URL_Link = seo($rs->db_data['URL_Link']);
			$URL_Nome = $rs->db_data['URL_Nome2'];


			$video = str_replace("\n", '<br>', $rs->db_data['video']);
			$novajanela = $rs->db_data["novajanela"];
			if($novajanela == 1) $open = ' target="_blank"';
			else $open='';
			// $Indexar = $rs->db_data["Indexar"];
			if($Indexar == 0) $Index = ' rel="nofollow" ';
			else  $Index = '';


			$stl = '';
			$stl2 = '';
			if($img_ext && file_exists($site_shell_url.'files/menus/'.$IDb.'_1.'.$img_ext))
			{
				$stl = 'style="float:left;content:\'\'"';
				$stl2 = 'class="nobullet"';
			}

			if($class != '') $return .= '<li class="'.$class.'" '.$stl.'>'; else $return .= '<li class="item" '.$stl.'>';

			if($img_ext && file_exists($site_shell_url.'files/menus/'.$IDb.'_1.'.$img_ext))
			{

				$return .= '<a '.$stl2.' href="'.$URL_Link.'" title="'.$URL_Nome.'" '.$open.' '.$Index.'><img src="files/menus/'.$IDb.'_1.'.$img_ext.'" title="'.$URL_Nome.'" alt="" /></a>';

			}
			elseif($URL_Link)
			{
				$return .= '<a href="'.$URL_Link.'" title="'.$URL_Nome.'" '.$open.' '.$Index.'><span>'.$URL_Nome.'</span></a>';

			}
			elseif($video)
			{
				// $return .= '<ul>';
				// $return .= '<li>';

				// ob_start();

				// $return2 = '';
				// trata_tags(clean_code($video));
				// $return2 = ob_get_contents(); //Grab output

				// ob_end_clean(); //Discard output buffer


				// if($return2=='') $return .= $video; else $return .= $return2;

				// $return .= '</li>';
				// $return .= '</ul>';
			}
			else
			{
				$return .= ''.$URL_Nome.'';

			}

			$return .= '</li>';

			$i2++;
			$rs->db_next();
		}

		if($class=='block_contact_infos') $return .= '</ul></div></section>';
		else $return .= '</ul></section>';
	}
	$rs->db_close(1);

	return $return;
}

function show_menu_footer_families($id=0, $nomargin='col-sm-2')
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$m_http_url_images,$site_http_url,$tema,$site_lang,$page_id,$seo,$site_shell_url;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs = new Dataobj; $rs2 = new Dataobj;
	$return = '';
    $sql='SELECT
				pf.ID, pfl.Cabecalho
			FROM
				products_families pf INNER JOIN products_families_lang pfl ON pfl.ID_PAI=pf.ID
			WHERE
				pf.ID_ORG=0
				AND pfl.lang="'.$GLOBALS['site_lang'].'"
			ORDER BY
				pf.Ordem';
	$rs->db_open($db_link,$DB_name,$sql);
	$i = 4; $i2 = 0;
	if(!$rs->EOF())
	{
		$URL_Nome = '';
		$sql='SELECT menus_links.class,   menus_links_lang.URL_Nome2 FROM menus_links INNER JOIN menus_links_lang ON menus_links_lang.ID_PAI=menus_links.ID WHERE menus_links.ID="'.$id.'" AND menus_links.Visivel=1 AND menus_links_lang.Lang="'.$site_lang.'" ORDER BY Ordem ASC';
		$rs2->db_open($db_link, $DB_name, $sql);
		if(!$rs2->EOF())
		{
			$URL_Nome = $rs2->db_data['URL_Nome2'];
			$class = $rs2->db_data['class'];
		}
		$rs2->db_close();

		/* if($nomargin) $return = '<div class="col-xs-4 col-md-3 bottom_blocos '.$nomargin.'" style="padding-right:0">';
		else  */
		if($class=='block_contact_infos') $return = '<section id="'.$class.'" class="footer-block col-xs-12 '.$nomargin.'"><div>';
		else $return = '<section id="'.$class.'" class="footer-block col-xs-12 '.$nomargin.'">';

		if($URL_Nome) $return .= '<h4>'.$URL_Nome.'</h4>';

		$return .= '<ul class="toggle-footer">';

		while(!$rs->EOF())
		{
			// $i++;
			$URL_Nome = $rs->db_data['Cabecalho'];
			$catalogo_id = $rs->db_data['ID'];




			if($catalogo_id > 0) $URL_Link = seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$catalogo_id, $catalogo_id, 1); else $URL_Link = seo($rs->db_data['URL_Link']);





			if($class != '') $return .= '<li class="'.$class.'">'; else $return .= '<li class="item">';

			if($img_ext && file_exists($site_shell_url.'files/menus/'.$IDb.'_1.'.$img_ext))
			{

				$return .= '<a href="'.$URL_Link.'" title="'.$URL_Nome.'" '.$open.' '.$Index.'><img src="files/menus/'.$IDb.'_1.'.$img_ext.'" title="'.$URL_Nome.'" alt="" /></a>';

			}
			elseif($URL_Link)
			{
				$return .= '<a href="'.$URL_Link.'" title="'.$URL_Nome.'" '.$open.' '.$Index.'><span>'.$URL_Nome.'</span></a>';

			}
			elseif($video)
			{
				// $return .= '<ul>';
				// $return .= '<li>';

				// ob_start();

				// $return2 = '';
				// trata_tags(clean_code($video));
				// $return2 = ob_get_contents(); //Grab output

				// ob_end_clean(); //Discard output buffer


				// if($return2=='') $return .= $video; else $return .= $return2;

				// $return .= '</li>';
				// $return .= '</ul>';
			}
			else
			{
				$return .= ''.$URL_Nome.'';

			}

			$return .= '</li>';

			$i2++;
			$rs->db_next();
		}

		if($class=='block_contact_infos') $return .= '</ul></div></section>';
		else $return .= '</ul></section>';
	}
	$rs->db_close(1);

	return $return;
}


function show_menu_topo()
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$m_http_url_images,$site_http_url,$tema,$site_lang,$page_id,$seo,$site_shell_url;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs = new Dataobj; $rs2 = new Dataobj;
    $sql = '
			SELECT
				pf.ID, pfl.Cabecalho
			FROM
				products_families pf INNER JOIN products_families_lang pfl ON pfl.ID_PAI=pf.ID
			WHERE
				pf.ID_ORG=0
				AND pfl.lang="'.$GLOBALS['site_lang'].'"
			ORDER BY
				pf.Ordem
			';
	$rs->db_open($db_link,$DB_name,$sql);
	$i = 0;
	if(!$rs->EOF())
	{

		$return .= '<div id="freeplace-menu_t">';
		$return .= '<div id="freeplace-menu" class="top_menu"><ul>';

		while(!$rs->EOF())
		{
			$i++;
			$nomeb = $rs->db_data['Cabecalho'];
			$catalogo_id = $rs->db_data['ID'];

			if(temproductfiltersfams($catalogo_id))
			{
				$return .= '<li class="">';
				$return .= '<a href="'.$p_seo.'">'.$nomeb.'</a>';
				$res = show_submenu_topo($catalogo_id);
				if($res['return']) $return.='<div class="cbp-hrsub"><div class="cbp-hrsub-inner">'.$res['return'].'</div></div>';
				$return .= '</li>';
			}

			$rs->db_next();
		}

		$return .= '</ul></div>';
		$return .= '</div>';
	}
	$rs->db_close();

	return $return;
}

function show_submenu_topo($ID_ORG=0, $z=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$m_http_url_images,$site_http_url,$tema,$site_lang,$page_id,$seo,$site_shell_url;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs = new Dataobj; $rs2 = new Dataobj;
    $sql = '
			SELECT
				pf.ID, pfl.Cabecalho
			FROM
				products_families pf INNER JOIN products_families_lang pfl ON pfl.ID_PAI=pf.ID
			WHERE
				pf.ID_ORG='.$ID_ORG.'
				AND pfl.lang="'.$GLOBALS['site_lang'].'"
			ORDER BY
				pf.Ordem=0, pf.Ordem
			';
	$rs->db_open($db_link,$DB_name,$sql);

	if(!$rs->EOF())
	{
		$x = 5; $y = 0;

		while(!$rs->EOF())
		{


			if($x==$y)
			{
				// if($z==0) $return .= '<div class="clearright"></div>';
				$y = 0;
				$stl = 'style="min-width:100px;margin-left:0"';

			}
			else $stl = 'style="min-width:100px"';

			$nomeb = $rs->db_data['Cabecalho'];
			$catalogo_id = $rs->db_data['ID'];

			if(temproductfiltersfams($catalogo_id))
			{

				$submenus = show_submenu_topo2($catalogo_id, 1);

				$return .= '<div class="colm" '.$stl.'>';

				$return .= '<a href="'.seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$catalogo_id, $catalogo_id, 1).'">'.$nomeb.'</a><div class="clear"></div>';

				$return .= $submenus['return'];

				$return .= '</div>';
			}


			$y++;
			$rs->db_next();
		}
	}
	$rs->db_close();

	return array('return' => $return, 'total' => $rs->db_rows);
}

function show_submenu_topo2($ID_ORG=0, $z=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$m_http_url_images,$site_http_url,$tema,$site_lang,$page_id,$seo,$site_shell_url;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs = new Dataobj; $rs2 = new Dataobj;
    $sql = '
			SELECT
				pf.ID, pfl.Cabecalho
			FROM
				products_families pf INNER JOIN products_families_lang pfl ON pfl.ID_PAI=pf.ID
			WHERE
				pf.ID_ORG='.$ID_ORG.'
				AND pfl.lang="'.$GLOBALS['site_lang'].'"
			ORDER BY
				pf.Ordem=0, pf.Ordem
			';
	$rs->db_open($db_link,$DB_name,$sql);

	if(!$rs->EOF())
	{
		$x = 7; $y = 0;

		$return .= '<div class="colm3">';
		while(!$rs->EOF())
		{


			if($x==$y)
			{
				$return .= '</div><div class="colm3">';
				$y = 0;
			}

			$nomeb = $rs->db_data['Cabecalho'];
			$catalogo_id = $rs->db_data['ID'];

			if(temproductfiltersfams($catalogo_id))
			{
				$return .= '<div class="colm2">';

				$return .= '<a href="'.seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$catalogo_id, $catalogo_id, 1).'">'.$nomeb.'</a><div class="clear"></div>';

				$return .= '</div>';
			}


			$y++;
			$rs->db_next();
		}
		$return .= '</div>';
	}
	$rs->db_close();

	return array('return' => $return, 'total' => $rs->db_rows);
	// return array('return' => '', 'total' => $rs->db_rows);
}

function temproductfiltersfams($family_id)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;
	$result=0;
	$pos=0;
	$sql = '
			SELECT count(prod_id) as total
			FROM
				filters_products f
				INNER JOIN products p ON p.ID = f.prod_id
			WHERE
				(f.fam_id1='.$family_id.' OR f.fam_id2='.$family_id.' OR f.fam_id3='.$family_id.')
				AND f.filtro_active = 1
				AND f.prod_id > 0
				AND p.Aproved = 1
			';
	// echo $sql;
	$rs->db_open($db_link,$DB_name, $sql);
	if(!$rs->EOF() && $rs->db_data['total'] > 0) $result=1;
	$rs->db_close();
	return $result;
}

function show_menu_footer($id = 0, $nomargin = '')
{
	global $DB_host, $DB_user, $DB_pass, $DB_name, $site_lang, $site_shell_url;
	$db_link = db_opendb_conection($DB_host, $DB_user, $DB_pass);
	$rs = new Dataobj;
	$rs2 = new Dataobj;
	$sql = 'SELECT menus_links.ID, menus_links.img_ext, menus_links.novajanela, menus_links.URL_Link, menus_links_lang.URL_Nome2, menus_links.Indexar FROM menus_links INNER JOIN menus_links_lang ON menus_links_lang.ID_PAI=menus_links.ID WHERE ID_ORG="' . $id . '" AND Visivel=1 AND menus_links_lang.Lang="' . $site_lang . '" ORDER BY ORDEM ASC';
	$rs->db_open($db_link, $DB_name, $sql);
	$i = 0;
	if (!$rs->EOF())
	{
		$sql = 'SELECT menus_links_lang.URL_Nome2 FROM menus_links INNER JOIN menus_links_lang ON menus_links_lang.ID_PAI=menus_links.ID WHERE menus_links.ID="' . $id . '" AND menus_links.Visivel=1 AND menus_links_lang.Lang="' . $site_lang . '" ORDER BY ORDEM ASC';
		$rs2->db_open($db_link, $DB_name, $sql);
		if (!$rs2->EOF())
		{
			$URL_Nome = $rs2->db_data['URL_Nome2'];
		}
		else
		{
			$URL_Nome = '';
		}
		$rs2->db_close();

		$return = '<div class="bottom_blocos ' . $nomargin . '">';
		if ($URL_Nome)
		{
			$return .= '<h2>' . $URL_Nome . '</h2>';
		}

		$return .= '<ul>';

		while (!$rs->EOF())
		{
			$i++;
			$IDb = $rs->db_data['ID'];
			$img_ext = $rs->db_data['img_ext'];
			$URL_Link = seo($rs->db_data['URL_Link']);
			$URL_Nome = $rs->db_data['URL_Nome2'];
			$novajanela = $rs->db_data["novajanela"];
			if ($novajanela == 1)
			{
				$open = ' target="_blank"';
			}
			else
			{
				$open = '';
			}
			$Indexar = $rs->db_data["Indexar"];
			if ($Indexar == 0)
			{
				$Index = ' rel="nofollow" ';
			}
			else
			{
				$Index = '';
			}

			if ($img_ext && file_exists($site_shell_url . 'files/menus/' . $IDb . '_1.' . $img_ext))
			{
				if ($URL_Link == '')$return .= '<li class="social"><img src="files/menus/' . $IDb . '_1.' . $img_ext . '" title="' . $URL_Nome . '" alt="" /></li>';
				else $return .= '<li class="social"><a href="' . $URL_Link . '" title="' . $URL_Nome . '" ' . $open . ' ' . $Index . '><img src="files/menus/' . $IDb . '_1.' . $img_ext . '" title="' . $URL_Nome . '" alt="" /></a></li>';
			}
			elseif ($URL_Link)
			{

				$return .= '<li class="icon"><a href="' . $URL_Link . '" title="' . $URL_Nome . '" ' . $open . ' ' . $Index . '>' . $URL_Nome . '</a></li>';
			}
			else
			{
				$return .= '<li>' . $URL_Nome . '</li>';
			}

			$rs->db_next();
		}
		$return .= '</ul>';

		$return .= '</div>';
	}
	$rs->db_close();

	return $return;
}

/* function show_menu_footer_w($id = 0, $nomargin = '')
{
	global $DB_host, $DB_user, $DB_pass, $DB_name, $m_http_url_images, $site_http_url, $tema, $site_lang, $page_id, $seo, $site_shell_url;
	$db_link = db_opendb_conection($DB_host, $DB_user, $DB_pass);
	$rs = new Dataobj;
	$rs2 = new Dataobj;
	$sql = 'SELECT menus_links.ID, menus_links.img_ext, menus_links.novajanela, menus_links.URL_Link, menus_links_lang.URL_Nome2, menus_links.Indexar FROM menus_links INNER JOIN menus_links_lang ON menus_links_lang.ID_PAI=menus_links.ID WHERE ID_ORG="' . $id . '" AND Visivel=1 AND menus_links_lang.Lang="' . $site_lang . '" ORDER BY ORDEM ASC';
	$rs->db_open($db_link, $DB_name, $sql);
	$i = 0;
	if (!$rs->EOF())
	{
		$sql = 'SELECT menus_links_lang.URL_Nome2 FROM menus_links INNER JOIN menus_links_lang ON menus_links_lang.ID_PAI=menus_links.ID WHERE menus_links.ID="' . $id . '" AND menus_links.Visivel=1 AND menus_links_lang.Lang="' . $site_lang . '" ORDER BY ORDEM ASC';
		$rs2->db_open($db_link, $DB_name, $sql);
		if (!$rs2->EOF())
		{
			$URL_Nome = $rs2->db_data['URL_Nome2'];
		}
		else
		{
			$URL_Nome = '';
		}
		$rs2->db_close();
		$return = '<div class="bottom_blocos" style="float:right;background:#FFF;margin-right:0 !important;-webkit-border-radius: 5px; -moz-border-radius: 5px; border-radius: 5px;text-align:center;padding-left:10px;padding-right:10px">';
		if ($URL_Nome)
		{
			$return .= '<h2>' . $URL_Nome . '</h2>';
		}

		while (!$rs->EOF())
		{
			$i++;
			$IDb = $rs->db_data['ID'];
			$img_ext = $rs->db_data['img_ext'];
			$URL_Link = seo($rs->db_data['URL_Link']);
			$URL_Nome = $rs->db_data['URL_Nome2'];
			$novajanela = $rs->db_data["novajanela"];
			if ($novajanela == 1)
			{
				$open = ' target="_blank"';
			}
			else
			{
				$open = '';
			}
			$Indexar = $rs->db_data["Indexar"];
			if ($Indexar == 0)
			{
				$Index = ' rel="nofollow" ';
			}
			else
			{
				$Index = '';
			}

			if ($img_ext && file_exists($site_shell_url . 'files/menus/' . $IDb . '_1.' . $img_ext))
			{
				$return .= '<ul class="social">';
				$return .= '<li><a href="' . $URL_Link . '" title="' . $URL_Nome . '" ' . $open . ' ' . $Index . '><img src="files/menus/' . $IDb . '_1.' . $img_ext . '" title="' . $URL_Nome . '" alt="" /></a></li>';
				$return .= '</ul>';
			}
			elseif ($URL_Link)
			{
				$return .= '<ul class="icon">';
				$return .= '<li><a href="' . $URL_Link . '" title="' . $URL_Nome . '" ' . $open . ' ' . $Index . '>' . $URL_Nome . '</a></li>';
				$return .= '</ul>';
			}
			else
			{
				$return .= '<ul>';
				$return .= '<li>' . $URL_Nome . '</li>';
				$return .= '</ul>';
			}
			$return .= '<div class="c"></div>';
			$rs->db_next();
		}

		$return .= '</div>';
	}
	$rs->db_close();

	return $return;
}
 */

function show_menu_lateral($id_pai, $tipo=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_http_url,$site_lang;
	$rs=new Dataobj;
	$rs2=new Dataobj;
	$rs3=new Dataobj;
	$return='';
	$TipoBanner='0';
	$sql='Select * from menus_links where ID_ORG="'.$id_pai.'" and Visivel=1 order by Ordem asc';
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs->db_open($db_link,$DB_name,$sql);
	$return .= '<div class="drop"><ul>';
	if(!$rs->EOF())
	{
		$uri=$_SERVER['REQUEST_URI'];
		$uri=str_replace($site_http_url,"",$uri);
		while(!$rs->EOF())
		{
			$IDb=$rs->db_data['ID'];
			$Largura=$rs->db_data['Largura'];
			$catalogo_id=0;	$catalogo_id=$rs->db_data['catalogo_id'];
			if($catalogo_id > 0) $p_seo=str_replace($GLOBALS['site_http_url'],'',seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$catalogo_id,$catalogo_id,1));
			else $p_seo='#';

			$TipoMenu=$rs->db_data['TipoMenu'];
			$templates_id=explode(';',$rs->db_data['template_id']);
			$URL_Link=seo($rs->db_data['URL_Link']);
			$URL_Link=str_replace($site_http_url,'',$URL_Link);

			$sql='SELECT * FROM menus_links_lang WHERE ID_PAI="'.$IDb.'" AND lang="'.$site_lang.'"';
			$rs2->db_open($db_link,$DB_name,$sql);
			if(!$rs2->EOF())
			{
				$nomeb=$rs2->db_data['URL_Nome2'];
				if($TipoMenu == 'familias')
				{
					$return.='<div class="menu_tipo"><a href="'.$p_seo.'" onclick="SwitchMenuH('.$IDb.')">'.$nomeb.'</a></div>';
					$res=show_menu_fams(0,$TipoBanner,$nomeb);
					if($res) $return.='<div class="submenu" id="sub'.$IDb.'" style="display:block">'.$res.'<div class="c"></div></div>';
				}
				elseif($TipoMenu=='marcas')
				{
					$return.='<div class="menu_tipo"><a href="'.$p_seo.'" onclick="SwitchMenuH('.$IDb.')">'.$nomeb.'</a></div>';
					$res=show_menu_brands(0,$TipoBanner,$nomeb);
					if($res) $return.='<div class="submenu" id="sub'.$IDb.'">'.$res.'<div class="c"></div></div>';
				}
				elseif($TipoMenu=='precos')
				{
					$return.='<div class="menu_tipo">';
					$return.='<a href="'.$p_seo.'">'.$nomeb.'</a>';
					$return.='</div>';
				}
				elseif($catalogo_id > 0)
				{
					$return.='<div class="menu_tipo">';
					$return.='<a href="'.$p_seo.'">'.$nomeb.'</a>';
					$return.='</div>';
				}
				else
				{
					$sql="
							SELECT
								m.* ,ml.URL_Nome2
							FROM
								menus_links m
								INNER JOIN menus_links_lang ml ON ml.ID_PAI=m.ID
							WHERE
								ID_ORG='".$IDb."' AND Visivel=1 AND ml.lang='$site_lang'
							ORDER BY
								Ordem ASC
							";
					$rs3->db_open($db_link,$DB_name,$sql);
					if(!$rs3->EOF())
					{
						$return.='<div class="menu_tipo">';
						$return.='<a href="#">'.$nomeb.'</a>';
						$return.='</div>';
						$return.='<div style="float:left">';
						$return.='<ul>';
						while(!$rs3->EOF())
						{
							$catalogo_id=0;
							$catalogo_id=$rs3->db_data['catalogo_id'];
							$TipoMenu=$rs3->db_data['TipoMenu'];
							$URL_Link='';
							if($TipoMenu=='catalogo')$URL_Link=seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$catalogo_id,$catalogo_id,1);
							else $URL_Link=$rs3->db_data['URL_Link'];
							$URL_Link=seo(str_replace($site_http_url,'',$URL_Link));
							$return.='<li><a href="'.$URL_Link.'">'.$rs3->db_data['URL_Nome2'].'</a></li>';
							$rs3->db_next();
						}
						$return.='</ul><div style="clear:both"></div>';
						$return.='</div>';
					}
					else
					{
						$return.='<div class="menu_tipo">';
						if($URL_Link!="") $return .='<a href="'.$URL_Link.'">'.$nomeb.'</a>';
						else $return.='<a href="#">'.$nomeb.'</a>';
						$return.='</div>';
					}
					$rs3->db_close();
				}
			}
			$rs2->db_close();
			$rs->db_next();
		}
	}
	else
	{
		$sql='Select * from menus_links where ID="'.$id_pai.'"';
		$rs->db_open($db_link,$DB_name,$sql);
		if(!$rs->EOF())
		{
			$uri=$_SERVER['REQUEST_URI'];
			$uri=str_replace($site_http_url,'',$uri);
			$IDb=$rs->db_data['ID'];
			$Largura=$rs->db_data['Largura'];
			$catalogop_id=0;
			$catalogop_id=$rs->db_data['catalogo_id'];
			$TipoMenu=$rs->db_data['TipoMenu'];
			$templates_id=explode(';',$rs->db_data['template_id']);
			$URL_Link=seo($rs->db_data['URL_Link']);
			$URL_Link=str_replace($site_http_url,'',$URL_Link);

			if(isset($_GET['cat']) && intval($_GET['cat']) > 0) $catalogop_id =  intval($_GET['cat']);
			elseif(isset($_GET['c']) && intval($_GET['c']) > 0) $catalogop_id =  intval($_GET['c']);

			$sql="Select pf.ID,pf.img_ext,pfl.Cabecalho from products_families pf inner join products_families_lang pfl on pfl.ID_PAI=pf.ID where pf.ID_ORG=".$catalogop_id." AND Visivel=1 and pfl.lang='$site_lang' ORDER BY Ordem ASC, pfl.Cabecalho ASC";
			$rs2->db_open($db_link,$DB_name,$sql);
			if($rs2->EOF())
			{
				// $sql="Select pf.ID,pf.img_ext,pfl.Cabecalho from products_families pf inner join products_families_lang pfl on pfl.ID_PAI=pf.ID where pf.ID_ORG=".$catalogop_id." AND Visivel=1 and pfl.lang='$site_lang' ORDER BY Ordem ASC, pfl.Cabecalho ASC";
				// $rs2->db_open($db_link,$DB_name,$sql);

			}
			else
			{
				while(!$rs2->EOF())
				{
					$nomeb=$rs2->db_data['Cabecalho'];
					$catalogo_id=$rs2->db_data['ID'];
					$img_ext=$rs2->db_data['img_ext'];
					$p_seo=str_replace($GLOBALS['site_http_url'],'',seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$catalogo_id,$catalogo_id,1));

					$sub_menu=show_menu_fams($catalogo_id,$TipoBanner,$nomeb);
					$active=0;
					if(substr_count($sub_menu, 'active')) $active=1;
					$style = ($active==1) ? ' style="display:block" ' : '';

					if($sub_menu)
					{
						$return.='<li><h3><a href="#">'.$nomeb.'</a></h3>';
						$return.='<ul '.$style.'>'.$sub_menu.'<div class="c"></div></ul>';
					}
					else
					{
						$return.='<li><h3><a href="'.$p_seo.'">'.$nomeb.'</a></h3>';
					}


					$return.='</li>';

					$rs2->db_next();
				}
			}
			$rs2->db_close();


			//$return.='</div>';
		}
	}

	$rs->db_close();
	$return.='</ul></div>';
	return $return;
}


function show_menu($id_pai=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_http_url,$site_lang;
	$rs=new Dataobj;
	$rs2=new Dataobj;
	$rs3=new Dataobj;
	$return='';

	$dados = cliente_logado();
	if($dados && $dados['Grupo'] > 0) $sql='SELECT * FROM menus_links where ID_ORG="'.$id_pai.'" AND Visivel=1 ORDER BY Ordem ASC';
	else $sql='SELECT * FROM menus_links where ID_ORG="'.$id_pai.'" AND Logado=0 AND Visivel=1 ORDER BY Ordem ASC';

	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs->db_open($db_link,$DB_name,$sql);
	if(!$rs->EOF())
	{
		$uri = $_SERVER['REQUEST_URI'];
		$uri = str_replace($site_http_url,'',$uri);
		$return .= '<div class="menu-container-mega"><div class="container">';		
		$return .= '<div class="menu"><ul>';

		while(!$rs->EOF())
		{
			$IDb=$rs->db_data['ID'];
			$Largura=$rs->db_data['Largura'];
			$catalogo_id=0;
			$catalogo_id=$rs->db_data['catalogo_id'];
			if($catalogo_id > 0)$p_seo=str_replace($GLOBALS['site_http_url'],'',seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$catalogo_id,$catalogo_id,1));
			else $p_seo='#';
			$TipoBanner=$rs->db_data['TipoBanner'];
			$TipoMenu=$rs->db_data['TipoMenu'];
			$templates_id=explode(';',$rs->db_data['template_id']);
			$URL_Link=seo($rs->db_data['URL_Link']);
			$URL_Link=str_replace($site_http_url,'',$URL_Link);

			$sql = 'SELECT URL_Nome2 FROM menus_links_lang WHERE ID_PAI='.$IDb.' and lang="'.$site_lang.'"';
			$rs2->db_open($db_link,$DB_name,$sql);
			if(!$rs2->EOF())
			{
				$nomeb = $rs2->db_data['URL_Nome2'];

				if($TipoMenu=='familias')
				{
					if(productCategoryHasProducts($catalogo_id))
					{
						if($URL_Link!='')
						{
							$URL_Link=seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$catalogo_id, $catalogo_id, 1);
							$return.='<li>';
							$return.='<a href="'.$URL_Link.'"><div class="menulink">'.$nomeb.'</div></a>';
							$return.='</li>';
						}
						else
						{
							$res=show_menu_shop_hoverintent($catalogo_id,$TipoBanner,$nomeb);

							$return.='<li>';
							if($res) $return.='<a href="'.$p_seo.'" onclick="if(is_touch_device()) return false;">'.$nomeb.'</a>';
							else $return.='<a href="'.$p_seo.'">'.$nomeb.'</a>';

							// if($res) $return.='<div class="cbp-hrsub"><div class="cbp-hrsub-inner">'.$res.'</div></div>';
							if($res) $return .= $res;
							$return.='</li>';
						}
					}
					else
					{
						$res=show_menu_shop_hoverintent(0,$TipoBanner,$nomeb);

						$return.='<li>';
						if($res) $return.='<a href="'.$p_seo.'" onclick="if(is_touch_device()) return false;">'.$nomeb.'</a>';
						else $return.='<a href="'.$p_seo.'">'.$nomeb.'</a>';

						// if($res) $return.='<div class="cbp-hrsub"><div class="cbp-hrsub-inner">'.$res.'</div></div>';
						if($res) $return .= $res;
						$return.='</li>';
					}
				}
				elseif($TipoMenu=='marcas')
				{
					// if(IS_FAM_ACTIVE($catalogo_id))
					// {
						if($URL_Link!='')
						{
							$URL_Link = seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$catalogo_id, $catalogo_id, 1);
							$return .= '<li>';
							$return .= '<a href="'.$URL_Link.'"><div class="menulink">'.$nomeb.'</div></a>';
							$return .= '</li>';
						}
						else
						{
							$res = getSubMenuItensbrands2($catalogo_id);

							$return .= '<li>';
							if($res) $return .= '<a href="'.$p_seo.'" onclick="if(is_touch_device()) return false;">'.$nomeb.'</a>';
							else $return .= '<a href="'.$p_seo.'">'.$nomeb.'</a>';

							if($res) $return .= $res;
							$return.='</li>';
						}
					// }
				}
				elseif($catalogo_id > 0)
				{

					$fam = get_family_info($catalogo_id);
					if(!empty($fam) && is_array($fam) && $fam['reparacoes'] == 1)
					{
						$res = getSubMenuItensFams2($catalogo_id);

							$return .= '<li>';
							if($res) $return .= '<a href="'.$p_seo.'" onclick="if(is_touch_device()) return false;">'.$nomeb.'</a>';
							else $return .= '<a href="'.$p_seo.'">'.$nomeb.'</a>';

							if($res) $return .= $res;
							$return.='</li>';
					}
					else
					{
						$res=show_menu_shop_hoverintent($catalogo_id,$TipoBanner,$nomeb);

						$return.='<li>';
						if($res) $return.='<a href="'.$p_seo.'"  onclick="if(is_touch_device()) return false;">'.$nomeb.'</a>';
						else $return.='<a href="'.$p_seo.'">'.$nomeb.'</a>';

						if($res) $return .= $res;
						$return.='</li>';
					}
				}
				else
				{
					$sql = "
							SELECT m.* ,ml.URL_Nome2 FROM menus_links m INNER JOIN menus_links_lang ml ON ml.ID_PAI=m.ID
							WHERE ID_ORG='".$IDb."' AND Visivel=1 AND ml.lang='$site_lang' ORDER BY Ordem ASC
							";
					$rs3->db_open($db_link,$DB_name,$sql);
					if(!$rs3->EOF())
					{
						$return.='<li>';
						$return.='<a href="#">'.$nomeb.'</a>';
						$return.='<ul>';
						while(!$rs3->EOF())
						{
							$catalogo_id=0;
							$catalogo_id=$rs3->db_data['catalogo_id'];
							$TipoMenu=$rs3->db_data['TipoMenu'];
							$URL_Link='';
							if($TipoMenu=='catalogo')$URL_Link=seo('pages.php?page_id='.$GLOBALS['catalog_page_id'].'&cat='.$catalogo_id,$catalogo_id,1);
							else $URL_Link=$rs3->db_data['URL_Link'];
							$URL_Link=seo(str_replace($site_http_url,'',$URL_Link));
							$return.='<li><a href="'.$URL_Link.'">'.$rs3->db_data['URL_Nome2'].'</a></li>';
							$rs3->db_next();
						 }
						$return.='</ul>';
						$return.='</li>';

					}
					else
					{
						$return.='<li>';
						if($URL_Link!="") $return.='<a href="'.$URL_Link.'">'.$nomeb.'</a>';
						else $return.='<a href="#">'.$nomeb.'</a>';
						$return.='</li>';
					}
					$rs3->db_close();
				}
			}
			$rs2->db_close();
			$rs->db_next();
		}
		$return.='</ul></div></div></div>';
	}
	else
	{
		$sql='Select * from menus_links where ID="'.$id_pai.'"';
		$rs->db_open($db_link,$DB_name,$sql);
		if(!$rs->EOF())
		{
			$IDb=$rs->db_data['ID'];
			$Largura=$rs->db_data['Largura'];
			$catalogop_id=0;
			$catalogop_id=$rs->db_data['catalogo_id'];
			$TipoMenu=$rs->db_data['TipoMenu'];
			$templates_id=explode(';',$rs->db_data['template_id']);
			$URL_Link=seo($rs->db_data['URL_Link']);
			$URL_Link=str_replace($site_http_url,'',$URL_Link);
			$uri=$_SERVER['REQUEST_URI'];
			$uri=str_replace($site_http_url,'',$uri);
			$return.='<div id="freeplace-menu" class="freeplace-menu"><ul>';
			if($TipoMenu=='familias')
			{
				$sql="Select pf.ID,pfl.Cabecalho from products_families pf inner join products_families_lang pfl on pfl.ID_PAI=pf.ID where pf.ID_ORG=".$catalogop_id." and pfl.lang='$site_lang'";
				$rs2->db_open($db_link,$DB_name,$sql);
				while(!$rs2->EOF())
				{
					$nomeb=$rs2->db_data['Cabecalho'];
					$catalogo_id=$rs2->db_data['ID'];
					$return.='<li>';
					$return.='<a href="'.$p_seo.'">'.$nomeb.'</a>';
					$res=show_menu_shop_hoverintent($catalogo_id,$TipoBanner,$nomeb);
					if($res) $return.='<div class="cbp-hrsub"><div class="cbp-hrsub-inner">'.$res.'</div></div>';
					$return.='</li>';
					$rs2->db_next();
				}
				$rs2->db_close();
			}
			elseif($TipoMenu=='marcas')
			{

				$sql="Select pf.ID,pfl.Cabecalho from products_families pf inner join products_families_lang pfl on pfl.ID_PAI=pf.ID where pf.ID_ORG=".$catalogop_id." and pfl.lang='$site_lang'";
				$rs2->db_open($db_link,$DB_name,$sql);
				while(!$rs2->EOF())
				{
					$nomeb=$rs2->db_data['Cabecalho'];
					$catalogo_id=$rs2->db_data['ID'];
					$return.='<li>';
					$return.='<a href="'.$p_seo.'">'.$nomeb.'</a>';
					// $res=show_menu_shop_hoverintent($catalogo_id,$TipoBanner,$nomeb);
					if($res) $return.='<div class="cbp-hrsub"><div class="cbp-hrsub-inner">'.$res.'</div></div>';
					$return.='</li>';
					$rs2->db_next();
				}
				$rs2->db_close();
			}
			$return.='</ul></nav><div class="c"></div></div></div></div>';
		}
	}
	$rs->db_close();
	echo $return;
}