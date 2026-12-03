<?php
$path=dirname( __FILE__ ) . '/../../core/';
require_once $path.'core_files.php';


$DB_host='5.189.137.67';
$DB_user='dotb_2015';
$DB_pass='XS3$h(0+t;rH';
$DB_name='dotb_2015';

$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass, $DB_name);

$rs=new DataObj;


$sql='SELECT * FROM brands_lang';
$rs->db_open($db_link, $DB_name, $sql);
while(!$rs->EOF())
{
	echo $rs->db_data['Nome'].'<br>';

	$rs->db_next();
}
$rs->db_close();
?>