<?php

header('Content-Type: text/html; charset=utf-8');
$includes_path = dirname( __FILE__ ).'/../../../../core/';
include $includes_path.'core_files.php';

ini_set('max_execution_time','60000');
ini_set('max_input_time','60000');
ini_set('memory_limit','-1');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(0);

define('APENAS_TRADUZIR', 0);

$path2 = dirname( __FILE__ ) . '/../../../../';

$filename=$path2 . 'files/importar/json_sync_'.date('Ymd').'_'.$id_revendedor.'.txt';
$filename_del=$path2 . 'files/importar/json_sync_'.date('Ymd').'_'.$id_revendedor.'.txt';

$filename_importado=$path2 . 'files/importado/json_sync_'.date('Ymd').'_'.$id_revendedor.'.txt';

if(!file_exists($filename))
{

	if($json = file_get_contents('http://www.macorlux.pt/img_upload/cache/json_'.date('Ymd').'_'.$id_revendedor.'.txt'))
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
	$json = file_get_contents($filename);
}

$json = str_replace('99999999999999999999', '', $json);
$json = json_decode($json, true);


$myFile = dirname( __FILE__ )."/../../../../files/importar/atualizar_macorlux.txt";
$fh = fopen($myFile, 'a+');
fwrite($fh, $filename."\n");
chmod($myFile, 0755);


foreach($json as $produtos)
{
	$t = count($produtos);
	foreach($produtos as $prod )
	{


		if($prod['8']['ID'] == 72)
		{
			echo $prod['8']['ID']."|";
			// $info_prod = getProd_Integracao($prod['2']);
			// $passa = getSync_info(1);
			$passa = 1;
			if($passa == 1)
			{
				// file_put_contents($last_file, print_r($prod, true));
				// echo $prod['2']."\n";
				if($prod['3'] != '') $title = translate_stuff($prod['3'], $prod['1'], 'titulo', $fh); else $title = '';

				// ob_flush();flush();
				// echo $title."\n";


				if($prod['5'] != '') $descript = translate_stuff($prod['5'], $prod['1'], 'desc', $fh); else $descript = '';

				fwrite($fh, $prod['2'].($title != '' ? '-<span style="color:#4375b0;font-weight:bold">T-OK</span>' : '-<span style="color:#fb4343;font-weight:bold">T-ERR</span>').($descript != '' ? '-<span style="color:#4375b0;font-weight:bold">D-OK</span>' : '-<span style="color:#fb4343;font-weight:bold">D-ERR</span>')."|");
				if(!file_exists($myFile)) die();
				// echo $descript."\n";

				$prod['3'] = ($title != '' ? $title : $prod['3']);
				$prod['5'] = ($descript != '' ? $descript : $prod['5']);

				// print_r($prod);
				// exit;
				$resultado['P'][] = $prod;
			}
		}
	}
}

fclose($fh);
$fim_do_ficheiro = '99999999999999999999';
// header('Content-type: application/json; charset=ISO-8859-1');
$str = json_encode($resultado).$fim_do_ficheiro;

$file_gen = 'sync_'.date('Ymd').'_'.$id_revendedor.'.txt';
$str = json_encode($resultado).$fim_do_ficheiro;
file_put_contents(dirname( __FILE__ ) .'/../../../../files/importar/'.$file_gen, $str);

if(file_exists(dirname( __FILE__ ) .'/../../../../files/importar/'.$file_gen)) exec("php ".dirname( __FILE__ ).'/webservicefreeplace.php');

function translate_stuff($C2, $id=0, $tipo='', $fh)
{
	return $C2;

	/* $tmp_file = $GLOBALS['site_shell_url'].'files/sync/prod_'.$id.'_'.$tipo.'.tmp';
	$tmp_file_http = $GLOBALS['site_http_url'].'files/sync/prod_'.$id.'_'.$tipo.'.tmp';


	if(file_exists($tmp_file) && filesize($tmp_file) > 0 )
	{
		return file_get_contents($tmp_file_http);
	}
	else
	{

		$lang1 = 'pt';
		$lang2b = 'es';

		$arr_query = array(
		'key' => 'trnsl.1.1.20160826T172445Z.ad542005a80e547d.9ff6f4f7d599e4951974daafc13d5dd10bd89613',
		'text' => ($C2),
		'format' => 'html',
		'lang' => "$lang1-$lang2b");
		$new_str = file_get_contents('https://translate.yandex.net/api/v1.5/tr.json/translate?'.http_build_query($arr_query));
		if(!$new_str)
		{

			$url = '';//https://translate.yandex.net/api/v1.5/tr.json/translate?'.http_build_query($arr_query);
			// fwrite($fh, 'trad1('.$id.'): '.print_r($new_str, true).'|'.$url."|");
			if(!file_exists($GLOBALS['myFile'])) die();
			// NEW KEY
			return translate_stuff2($C2, $id, $tipo, $fh);
		}
		else
		{
			$obj = json_decode($new_str);
			$array_obj = $obj->{'text'};

			file_put_contents($tmp_file, $array_obj);

			return $array_obj[0];
		}
	} */
}

function translate_stuff2($C2, $id=0, $tipo='', $fh)
{
	$tmp_file = $GLOBALS['site_shell_url'].'files/sync/prod_'.$id.'_'.$tipo.'.tmp';
	$tmp_file_http = $GLOBALS['site_http_url'].'files/sync/prod_'.$id.'_'.$tipo.'.tmp';


	/* if(file_exists($tmp_file) && filesize($tmp_file) > 0 )
	{
		return file_get_contents($tmp_file_http);
	}
	else
	{ */

		$lang1 = 'pt';
		$lang2b = 'es';

		$arr_query = array(
		'key' => 'trnsl.1.1.20171025T105248Z.012e69135860a6dc.f619138f6da56c7f8e550ff095faa8504f323edd',
		'text' => ($C2),
		'format' => 'html',
		'lang' => "$lang1-$lang2b");
		$new_str = file_get_contents('https://translate.yandex.net/api/v1.5/tr.json/translate?'.http_build_query($arr_query));
		if(!$new_str)
		{

			// fwrite($fh, 'trad2('.$id.'): '.print_r($new_str, true)."|");
			if(!file_exists($GLOBALS['myFile'])) die();

			// NEW KEY
			return translate_stuff2_($C2, $id, $tipo, $fh);
		}
		else
		{
			$obj = json_decode($new_str);
			$array_obj = $obj->{'text'};

			file_put_contents($tmp_file, $array_obj);

			return $array_obj[0];
		}
	// }
}
function translate_stuff2_($C2, $id=0, $tipo='', $fh)
{
	$tmp_file = $GLOBALS['site_shell_url'].'files/sync/prod_'.$id.'_'.$tipo.'.tmp';
	$tmp_file_http = $GLOBALS['site_http_url'].'files/sync/prod_'.$id.'_'.$tipo.'.tmp';


	/* if(file_exists($tmp_file) && filesize($tmp_file) > 0 )
	{
		return file_get_contents($tmp_file_http);
	}
	else
	{ */

		$lang1 = 'pt';
		$lang2b = 'es';

		$arr_query = array(
		'key' => 'trnsl.1.1.20171025T164305Z.51db79e62fd45ffa.fe47d57ba604f0da4577dfc7955e93b47b19b2c3',
		'text' => ($C2),
		'format' => 'html',
		'lang' => "$lang1-$lang2b");
		$new_str = file_get_contents('https://translate.yandex.net/api/v1.5/tr.json/translate?'.http_build_query($arr_query));
		if(!$new_str)
		{

			// fwrite($fh, 'trad2('.$id.'): '.print_r($new_str, true)."|");
			if(!file_exists($GLOBALS['myFile'])) die();

			// NEW KEY
			return translate_stuff3($C2, $id, $tipo, $fh);
		}
		else
		{
			$obj = json_decode($new_str);
			$array_obj = $obj->{'text'};

			file_put_contents($tmp_file, $array_obj);

			return $array_obj[0];
		}
	// }
}
function translate_stuff3($C2, $id=0, $tipo='', $fh)
{
	$tmp_file = $GLOBALS['site_shell_url'].'files/sync/prod_'.$id.'_'.$tipo.'.tmp';
	$tmp_file_http = $GLOBALS['site_http_url'].'files/sync/prod_'.$id.'_'.$tipo.'.tmp';


	/* if(file_exists($tmp_file) && filesize($tmp_file) > 0 )
	{
		return file_get_contents($tmp_file_http);
	}
	else
	{ */

		$lang1 = 'pt';
		$lang2b = 'es';

		$arr_query = array(
		'key' => 'trnsl.1.1.20171025T150953Z.a5d6546a54d0ed94.7e015afb6ae1d2d8481ca15724a109a79145fa0a',
		'text' => ($C2),
		'format' => 'html',
		'lang' => "$lang1-$lang2b");
		$new_str = file_get_contents('https://translate.yandex.net/api/v1.5/tr.json/translate?'.http_build_query($arr_query));
		if(!$new_str)
		{

			// fwrite($fh, 'trad3('.$id.'): '.print_r($new_str, true)."|");
			if(!file_exists($GLOBALS['myFile'])) die();

			// NEW KEY
			return translate_stuff4($C2, $id, $tipo, $fh);
		}
		else
		{
			$obj = json_decode($new_str);
			$array_obj = $obj->{'text'};

			file_put_contents($tmp_file, $array_obj);

			return $array_obj[0];
		}
	// }
}
function translate_stuff4($C2, $id=0, $tipo='', $fh)
{
	$tmp_file = $GLOBALS['site_shell_url'].'files/sync/prod_'.$id.'_'.$tipo.'.tmp';
	$tmp_file_http = $GLOBALS['site_http_url'].'files/sync/prod_'.$id.'_'.$tipo.'.tmp';

	// if(file_exists($tmp_file) && filesize($tmp_file) > 0 )
	// {
		// return file_get_contents($tmp_file_http);
	// }
	// else
	// {

		$lang1 = 'pt';
		$lang2b = 'es';

		$arr_query = array(
		'key' => 'trnsl.1.1.20171025T112917Z.452332c9a490061f.86cf5f326ae028985980496a70e9f1feb6eae11a',
		'text' => ($C2),
		'format' => 'html',
		'lang' => "$lang1-$lang2b");
		$new_str = file_get_contents('https://translate.yandex.net/api/v1.5/tr.json/translate?'.http_build_query($arr_query));

		if(!$new_str)
		{
			// fwrite($fh, 'trad4('.$id.'): '.print_r($new_str, true)."|");
			if(!file_exists($GLOBALS['myFile'])) die();
			return;
		}
		else
		{
			$obj = json_decode($new_str);
			$array_obj = $obj->{'text'};

			file_put_contents($tmp_file, $array_obj);

			return $array_obj[0];
		}
	// }
}

function change_key( $array, $old_key, $new_key )
{

    if( ! array_key_exists( $old_key, $array ) )
        return $array;

    $keys = array_keys( $array );
    $keys[ array_search( $old_key, $keys ) ] = $new_key;

    return array_combine( $keys, $array );
}
function getProd_Integracao($ref='')
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs3 = new Dataobj;

	$fam_id1 = 0;
	$fam_id2 = 0;
	$fam_id3 = 0;
	$fam_id4 = 0;
	$marca_id = 0;

	$sql = '
			SELECT
				fp.fam_id1, fp.fam_id2, fp.fam_id3, fp.fam_id4, fp.marca_id
			FROM
				products p
				INNER JOIN filters_products fp ON fp.prod_id = p.ID
			WHERE
				p.Ref="'.$ref.'"
			GROUP BY
				p.ID
			';
			// echo $sql;
	$rs3->db_open($db_link,$DB_name, $sql);
	if(!$rs3->EOF())
	{
		$fam_id1 = $rs3->db_data['fam_id1'];
		$fam_id2 = $rs3->db_data['fam_id2'];
		$fam_id3 = $rs3->db_data['fam_id3'];
		$fam_id4 = $rs3->db_data['fam_id4'];
		$marca_id = $rs3->db_data['marca_id'];
	}
	$rs3->db_close();

	return array('fam_id1' => $fam_id1, 'fam_id2' => $fam_id2, 'fam_id3' => $fam_id3, 'fam_id4' => $fam_id4, 'marca_id' => $marca_id);
}

function getSync_info($fam_id1=0, $fam_id2=0, $fam_id3=0, $fam_id4=0, $marca_id=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs3 = new Dataobj;

	$return = 0;

	if($fam_id1 > 0 || $fam_id2 > 0 || $fam_id3 > 0 || $fam_id4 > 0)
	{
		$cond = array();
		if($fam_id4 > 0) $cond[] = 'familia_id LIKE "%;'.$fam_id4.';%"';
		if($fam_id3 > 0) $cond[] = 'familia_id LIKE "%;'.$fam_id3.';%"';
		if($fam_id2 > 0) $cond[] = 'familia_id LIKE "%;'.$fam_id2.';%"';
		if($fam_id1 > 0) $cond[] = 'familia_id LIKE "%;'.$fam_id1.';%"';

		$sql = 'SELECT familia_id, marca_id, valor FROM products_sync_web WHERE visivel=1 AND ('.implode(' OR ', $cond).') AND (marca_id LIKE "%;'.$marca_id.';%" OR marca_id="")';
		$rs3->db_open($db_link,$DB_name, $sql);
		if(!$rs3->EOF())
		{
			$return = 1;
		}
		$rs3->db_close();
	}
	else
	{

	}

	return $return;
}
