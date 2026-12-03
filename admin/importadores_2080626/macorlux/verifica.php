<?php
$path = dirname( __FILE__ ) . '/../../../';

$id_revendedor = '14262';
// glob($GLOBALS['site_shell_url']."files/importar/json_sync_*.txt");
// glob($GLOBALS['site_shell_url']."files/importar/sync_*.txt");


if(file_exists($path.'files/importar/atualizar_macorlux.txt'))
{ 
	$fh = fopen($path.'files/importar/atualizar_macorlux.txt','r');
	while ($line = fgets($fh)) 
	{
		if($line!='') $last =  $line;
	}
	fclose($fh);
	
	echo $last;
}
elseif(file_exists($path.'files/importar/json_sync_'.date('Ymd').'_'.$id_revendedor.'.txt') || file_exists($path.'files/importar/json_sync_'.date('Ymd').'_'.$id_revendedor.'.txt'))
{	
	echo '-1';
}
else
{	
	echo '0';
}
?>