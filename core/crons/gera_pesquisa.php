<?php
$path = dirname( __FILE__ ) . '/../../core/';
include $path . 'core_files.php';

set_time_limit(0);
header('Content-Type: text/html; charset=utf-8');
ini_set("max_execution_time","60000");
ini_set("max_input_time","60000");
ini_set("memory_limit","-1");
	
global $DB_host,$DB_user,$DB_pass,$DB_name;
$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
$rs=new DataObj;
$rs2=new DataObj;
function convertNumberToWord($num = false)
{
    $num = str_replace(array(',', ' '), '' , trim($num));
    if(! $num) {
        return false;
    }
    $num = (int) $num;
    $words = array();
    $list1 = array('', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven',
        'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen'
    );
    $list2 = array('', 'ten', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety', 'hundred');
    $list3 = array('', 'thousand', 'million', 'billion', 'trillion', 'quadrillion', 'quintillion', 'sextillion', 'septillion',
        'octillion', 'nonillion', 'decillion', 'undecillion', 'duodecillion', 'tredecillion', 'quattuordecillion',
        'quindecillion', 'sexdecillion', 'septendecillion', 'octodecillion', 'novemdecillion', 'vigintillion'
    );
    $num_length = strlen($num);
    $levels = (int) (($num_length + 2) / 3);
    $max_length = $levels * 3;
    $num = substr('00' . $num, -$max_length);
    $num_levels = str_split($num, 3);
    for ($i = 0; $i < migration_count($num_levels); $i++) {
        $levels--;
        $hundreds = (int) ($num_levels[$i] / 100);
        $hundreds = ($hundreds ? ' ' . $list1[$hundreds] . ' hundred' . ' ' : '');
        $tens = (int) ($num_levels[$i] % 100);
        $singles = '';
        if ( $tens < 20 ) {
            $tens = ($tens ? ' ' . $list1[$tens] . ' ' : '' );
        } else {
            $tens = (int)($tens / 10);
            $tens = ' ' . $list2[$tens] . ' ';
            $singles = (int) ($num_levels[$i] % 10);
            $singles = ' ' . $list1[$singles] . ' ';
        }
        $words[] = $hundreds . $tens . $singles . ( ( $levels && ( int ) ( $num_levels[$i] ) ) ? ' ' . $list3[$levels] . ' ' : '' );
    } //end for loop
    $commas = migration_count($words);
    if ($commas > 1) {
        $commas = $commas - 1;
    }
    return migration_implode(' ', $words);
}
function get_personalizacao_produto_search($prod_id=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang;
	$db_link = db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$obj = new DataObj;
	
	$return = '';
	
	$sql2 = '
			SELECT 
				bloco_titulo, Outros
			FROM 
				
				products_personalizacao2 pp
				INNER JOIN personalizacao p ON (p.bloco_id = pp.bloco_id)
				INNER JOIN personalizacao_lang pl ON pl.bloco_id = p.bloco_id
			WHERE 
				pp.prod_id = "'.$prod_id.'"
				AND pp.Outros_on = 1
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
		while(!$obj->EOF())
		{
			$bloco_titulo = $obj->db_data['bloco_titulo'];
			$Outros = $obj->db_data['Outros'];
			
			$return .= ' '.$bloco_titulo.' '.$Outros;
			
			$obj->db_next();
		}
		$return .='</div>';
	}
	$obj->db_close(1);
	
	return array('return' => $return);
}

function get_produtc_brand_s($marca_id)
{
	$db_link=db_opendb_conection($GLOBALS['DB_host'],$GLOBALS['DB_user'],$GLOBALS['DB_pass']);
	$rs=new DataObj; $Nome = '';
	if(isset($marca_id) && $marca_id > 0)
	{
		$sql='SELECT
					Nome
				FROM
					brands_lang
				WHERE
					ID_PAI="'.$marca_id.'"';

		$rs->db_open($db_link,$GLOBALS['DB_name'], $sql);
		if(!$rs->EOF())
		{
			$Nome=$rs->db_data['Nome'];
		}

		$rs->db_close(1);
	}
	return $Nome;
}


$myFile = dirname( __FILE__ )."/../../files/pesquisa_feed.txt";
$fh = fopen($myFile, 'a+');
// fwrite($fh, $filename."\n");
chmod($myFile, 0755);


$time_start = microtime(true); 

$sql = 'update products_search set flag=0';
$res = Runquery($db_link, $DB_name, $sql);

$sql = '
		SELECT
			p.ID, p.Ref, pl.Cabecalho, pl.Texto1, fam_id1, fam_id2, fam_id3, fam_id4, marca_id
		FROM
			products p
			INNER JOIN products_lang pl ON pl.ID_PAI=p.ID
			INNER JOIN filters_products f ON f.prod_id=p.ID
		WHERE
			p.Aproved=1
			AND pl.Lang="pt"
		GROUP BY
			p.ID
		';
		// echo $sql.'<br>';
$rs->db_open($db_link,$DB_name,$sql);
while(!$rs->EOF())
{
	$IDb = $rs->db_data['ID'];
	$Cabecalho = $rs->db_data['Cabecalho'];
	$Texto1 = $rs->db_data['Texto1'];
	$fam_id1 = $rs->db_data['fam_id1'];
	$fam_id2 = $rs->db_data['fam_id2'];
	$fam_id3 = $rs->db_data['fam_id3'];
	$fam_id4 = $rs->db_data['fam_id4'];
	$marca_id = $rs->db_data['marca_id'];
	$Ref = $rs->db_data['Ref'];
	
	fwrite($fh, $Ref."-");
	
	// $pers = get_personalizacao_produto_search($IDb);
	$return = '';
	$return = $Texto1;//.' '.$pers['return'];
	$marca = '';
	$marca = get_produtc_brand_s($marca_id);
	$marca = ($marca != 'sem marca' ? $marca : '');
		
	$sql = 'REPLACE INTO products_search (prod_id, titulo, texto, flag, fam_id1, fam_id2, fam_id3, fam_id4, marca_id) VALUES('.$IDb.', "'.addslashes($Ref.' '.$marca.' '.$Cabecalho).'",  "'.addslashes($Ref.' '.$marca.' '.$Cabecalho.' '.$return).'", 1, '.$fam_id1.', '.$fam_id2.', '.$fam_id3.', '.$fam_id4.', '.$marca_id.')';
	$res = Runquery($db_link,$DB_name,$sql);
	if($res)
	{
		$sql = 'delete from products_search where flag=0 and prod_id='.$IDb;
		$res = Runquery($db_link, $DB_name, $sql);
	}
	
	
	if(!file_exists($myFile)) die();
	
	$rs->db_next();
}

$sql = 'delete from products_search where flag=0';
$res = Runquery($db_link, $DB_name, $sql);

$rs->db_close(1);

$time_end = microtime(true);

//dividing with 60 will give the execution time in minutes other wise seconds
$execution_time = ($time_end - $time_start)/60;

//execution time of the script
echo "\n".'Total Execution Time:</b> '.$execution_time.' Mins';
fclose($fh);
unlink($myFile);
?>