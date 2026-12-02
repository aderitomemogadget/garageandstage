<?php
$path = dirname(__FILE__) . '/../../../core/';
include $path . 'core_files.php';
// require_once('./api/Easypay.php');


error_reporting(E_ALL);
ini_set('display_errors', 0);

$rs_metodo = new DataObj();$rs = new DataObj();$rss = new DataObj();
$db_link = db_opendb_conection($GLOBALS['DB_host'], $GLOBALS['DB_user'], $GLOBALS['DB_pass']);


//******************************Obter dados da encomenda****/
// $id_enc = intval($_GET['id_enc']);

// if($id_enc > 0){} else exit;

$rs = new DataObj;	
$sql = 'SELECT Data_Criacao FROM encomendas WHERE Metodo_pagamento=17 AND Encomenda_Paga=0';
// echo $sql.'<br>';
$rs->db_open($db_link, $DB_name, $sql);
while(!$rs->EOF())
{
	$datas[] = strtotime($rs->db_data['Data_Criacao']);			
	$rs->db_next();
}
$rs->db_close();

if(migration_count($datas) > 0)
{	
	$min_date = date('Y-m-d', min($datas));
	$max_date = date('Y-m-d');
}
else
{
	die();
}

$sandbox = 0;

$sql = "SELECT ID, chavebo, entidade, subentidade FROM metodos_pagamento WHERE Tipo=8";
$rs_metodo->db_open($db_link, $GLOBALS['DB_name'], $sql);
if (!$rs_metodo->EOF()) 
{
	$IDb = $rs_metodo->db_data["ID"];
	
	$user = $rs_metodo->db_data["chavebo"];
	$cin = $rs_metodo->db_data["entidade"];
	$entity = $rs_metodo->db_data["subentidade"];

	$sandbox = 0;
}
else exit;
$rs_metodo->db_close();


$o_name = $enc_Nome;
$o_mobile = $enc_Telefone;
$o_email = $enc_Email;
$o_description = " Encomenda Nr ".$id_enc;

$o_obs = '';

$ep_cin = $cin;
$ep_user = $user;
$ep_entity = $entity;

$ep_list_type = 'date';
// $o_ini = 'date';
// $o_last = 'date';


$t_value = $valor;

$ep_language = "PT";

$t_key = $IDD2;



$url_real = "https://www.easypay.pt/_s/api_easypay_040BG1.php";

// $filename = $url_real."?ret_type=".$_POST['ret_type']."&ep_partner=".$_POST['ep_partner']."&ep_cin=".$ep_cin."&ep_user=".$ep_user."&ep_entity=".$ep_entity."&ep_list_type=".$ep_list_type."&t_key=".$t_key."&t_value=".$t_value."&ep_country=".$ep_language."&ep_language=".$ep_language."&o_name=". urlencode($o_name)."&o_mobile=".$o_mobile."&o_email=".$o_email."&o_description=".urlencode($o_description)."&o_obs=".$o_obs."";

$filename = 'https://www.easypay.pt/_s/api_easypay_040BG1.php?ep_cin='.$ep_cin.'&ep_user='.$ep_user.'&ep_entity='.$ep_entity.'&o_list_type='.$ep_list_type .'&o_ini='.$min_date.'&o_last='.$max_date;

// echo $filename;

// echo SITE_HTTP_URL . $GLOBALS['pgm_metodos'][MP_TP_MB_EASYPAY]['url']. 'images/multibanco.png';

// echo $filename;

// die();
$result = file_get_contents($filename);    

// $var1 = new SimpleXMLElement($result);

$xml = simplexml_load_string($result);
$json = json_encode($xml);
$var1 = json_decode($json,TRUE);


for($a=0; $a<migration_count($var1['ref_detail']['ref']); $a++)
{
	// echo $var1['ref_detail']['ref'][$a]['ep_reference'].'|';
	// echo $var1['ref_detail']['ref'][$a]['ep_status'].'<br>';
	
	$sql = "SELECT * FROM encomendas WHERE Ref_atm='" . str_replace(' ', '', $var1['ref_detail']['ref'][$a]['ep_reference']) . "' AND Metodo_pagamento=17 AND Encomenda_Paga = 0";
	// echo $sql.'<br>';
	$rss->db_open($db_link, $GLOBALS['DB_name'], $sql);
	if (!$rss->EOF()) 
	{
		$sql = "UPDATE encomendas SET Encomenda_Paga=1, Estado='13', Encomenda_Status_Date='".date('Y-m-d H:i:s')."', Encomenda_Status='".addslashes(trim($var1['ref_detail']['ref'][$a]['ep_status']))."' WHERE Ref_atm='" . str_replace(' ', '', $var1['ref_detail']['ref'][$a]['ep_reference']) . "' AND Metodo_pagamento=17";
		$res = Runquery($db_link, $GLOBALS['DB_name'], $sql);
	
	}
	$rss->db_close();
}
// echo '<pre>';

// print_r($var1);
// echo '</pre>';
