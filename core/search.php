<?php
if (isset($_SERVER['SCRIPT_FILENAME']) && $_SERVER['SCRIPT_FILENAME'] == __FILE__)
{
	exit();
}
function show_search()
{
	if (isset($_GET['pesquisa']))
	{
		$pesq = $_GET['pesquisa'];
	}
	else
	{
		$pesq = getLinguas('key_pesquisar',$GLOBALS['site_lang']);
	}

	$search_token = gerarCSFRToken(100, 'search_token');
	?>
	<script>function validarPesquisa() {
			if ($.trim($("#search_query_top").val()) != "") return true; 
			else 
			{
				Apprise("O campo de pesquisa encontra-se vazio.");
				return false;
			}
		}
	</script>
	<div id="search_block_top" class="clearfix">
	<form name="pesquisa" id="searchbox" action="<?php echo seo('pages.php?page_id=' . $GLOBALS['pesquisa_page_id']) ?>" method="GET"   onsubmit="return validarPesquisa()">
		<input type="hidden" name="token" value="<?php echo $search_token; ?>"/>
		<input class="search_query form-control"  id="search_query_top" placeholder="<?php echo getLinguas('key_pesquisar',$GLOBALS['site_lang']) ?>" type="text" value="<?php echo htmlspecialchars($pesq, ENT_QUOTES, "UTF-8"); ?>"  onfocus="if(this.value=='<?php echo getLinguas('key_pesquisar',$GLOBALS['site_lang']) ?>') this.value='';"  name="pesquisa" onkeyup="showHintsSearch();" autocomplete="off"/>

		<button type="submit" name="submit_search" id="search_block_button" class="btn btn-default button-search"><span><?php echo getLinguas('key_pesquisar2')?></span></button>
	</form>
	
	</div>
	<div id="search_hinters" class="search_hinters"></div>
	<?php
}
function show_ofertas()
{
	?>
	<a href="<?php echo seo('pages.php?page_id=100');?>" class="ofertas"><div class="title">OFERTAS DO DIA</div><div class="clock"></div></a>
	<?php
}
function remove_HTML($s, $keep = '', $expand = 'script|style|noframes|select|option')
{
	//prep the string
	$s = ' ' . $s;
	if (substr_count($s, 'class=destaque2>'))
	{
		$inicio = substr($s, 0, strpos($s, 'class=destaque2>') + 16);
		$s = substr($s, strpos($s, 'class=destaque2>') + 16, strlen($s));//s ficou sem o inicio
		$titulo = substr($s, 0, strpos($s, '<'));
		$s = $inicio . "[SPAN]" . $titulo . "[BR]" . substr($s, strpos($s, '<'), strlen($s));
	}
	else
	{
		$inicio = substr($s, 0, strpos($s, 'class="destaque2">') + 18);
		$s = substr($s, strpos($s, 'class="destaque2">') + 18, strlen($s));//s ficou sem o inicio
		$titulo = substr($s, 0, strpos($s, '<'));
		$s = $inicio . "[SPAN]" . $titulo . "[BR]" . substr($s, strpos($s, '<'), strlen($s));
	}
	//initialize keep tag logic
	if (strlen($keep) > 0)
	{
		$k = explode('|', $keep);
		for ($i = 0; $i < migration_count($k); $i++)
		{
			$s = str_replace('<' . $k[$i], '[{(' . $k[$i], $s);
			$s = str_replace('</' . $k[$i], '[{(/' . $k[$i], $s);
		}
	}
	//begin removal
	//remove comment blocks
	while (stripos($s, '<!--') > 0)
	{
		$pos[1] = stripos($s, '<!--');
		$pos[2] = stripos($s, '-->', $pos[1]);
		$len[1] = $pos[2] - $pos[1] + 3;
		$x = substr($s, $pos[1], $len[1]);
		$s = str_replace($x, '', $s);
	}
	//remove tags with content between them
	if (strlen($expand) > 0)
	{
		$e = explode('|', $expand);
		for ($i = 0; $i < migration_count($e); $i++)
		{
			while (stripos($s, '<' . $e[$i]) > 0)
			{
				$len[1] = strlen('<' . $e[$i]);
				$pos[1] = stripos($s, '<' . $e[$i]);
				$pos[2] = stripos($s, $e[$i] . '>', $pos[1] + $len[1]);
				$len[2] = $pos[2] - $pos[1] + $len[1];
				$x = substr($s, $pos[1], $len[2]);
				$s = str_replace($x, '', $s);
			}
		}
	}
	//remove remaining tags
	while (stripos($s, '<') > 0)
	{
		$pos[1] = stripos($s, '<');
		$pos[2] = stripos($s, '>', $pos[1]);
		$len[1] = $pos[2] - $pos[1] + 1;
		$x = substr($s, $pos[1], $len[1]);
		$s = str_replace($x, '', $s);
	}
	//finalize keep tag
	for ($i = 0; $i < migration_count($k); $i++)
	{
		$s = str_replace('[{(' . $k[$i], '<' . $k[$i], $s);
		$s = str_replace('[{(/' . $k[$i], '</' . $k[$i], $s);
	}
	$s = str_replace('[BR]', '</span><BR><BR>', $s);
	$s = str_replace('[SPAN]', '<span class="destaque1b" style="font-size:12px;font-weight:bold;">', $s);

	return trim($s);
}

function show_pesquisa_resultados()
{
	if(isset($GLOBALS['pesq_type']))
	{
		$pesq = $GLOBALS['pesq_type'];
		if($pesq['produtos'])	echo catalogo_produtos();
		elseif($pesq['paginas'])echo show_pesquisa_pages();
	}
	else
	{
		echo catalogo_produtos();
	}
}

//Nuvem de palavras
function tag_info()
{
	$db_link = db_opendb_conection($GLOBALS['DB_host'], $GLOBALS['DB_user'], $GLOBALS['DB_pass']);
	$rs = new Dataobj;
	$rs->db_open($db_link, $GLOBALS['DB_name'], 'SELECT COUNT(Titulo) AS count, Titulo FROM pesquisa GROUP BY Titulo ORDER BY count DESC');
	while (!$rs->EOF())
	{
		if (strlen($rs->db_data['Titulo']) > 3)
		{
			$arr[$rs->db_data['Titulo']] = $rs->db_data['count'];
		}
		$rs->db_next();
	}
	$rs->db_close();
	ksort($arr);

	return $arr;
}

function getCloud($minFontSize = 12, $maxFontSize = 20)
{
	$min_size = 10;
	$max_size = 20;
	$tags = tag_info();
	$minimum_count = min(array_values($tags));
	$maximum_count = max(array_values($tags));
	$spread = $maximum_count - $minimum_count;
	if ($spread == 0)
	{
		$spread = 1;
	}
	$cloud_tags = array();
	foreach ($tags as $tag => $count)
	{
		$size = $min_size + ($count - $minimum_count) * ($max_size - $min_size) / $spread;
		$cloud_tags[] = '<a style="font-size: ' . floor($size) . 'px' . '" class="tag_cloud" href="' . seo('pages.php?page_id=' . $GLOBALS['pesquisa_page_id']) . '?pesquisa=' . $tag . '" title="' . $tag . '">' . htmlspecialchars(stripslashes($tag)) . '</a>';
		$count++;
		if ($count > 50)
		{
			break;
		}
	}
	$cloud_html = migration_implode("\n", $cloud_tags) . "\n";

	return $cloud_html;
}?>