<?php
$path = dirname( __FILE__ ) . '/../../../';
if(file_exists($path.'files/importar/atualizar_jpsacouto.txt'))
{ 
	$fh = fopen($path.'files/importar/atualizar_jpsacouto.txt','r');
	while ($line = fgets($fh)) 
	{
		if($line!='') $last =  $line;
	}
	fclose($fh);
	
	echo $last;
}
elseif(file_exists($path.'files/importar/export_CL005837.csv'))
{	
	echo '-1';
}
else
{	
	echo '0';
}
?>