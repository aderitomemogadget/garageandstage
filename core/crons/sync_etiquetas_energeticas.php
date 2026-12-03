<?php
error_reporting(E_ERROR);
ini_set('display_errors', 1);

set_time_limit(0);

$path=dirname( __FILE__ ) . '/../';
include $path.'core_files.php';

function send_to_ftp($local_dir,$pasta,$file)
{
	$dev=0; /* Faz tudo excepto apagar os ficheiros */

    // Set up a connection
    //echo 'Set up a connection...<br>----------------------<br>';
    $conn=ftp_connect('memogadget.com') or die("Couldn't connect to server");
    // Login
    if (ftp_login($conn, 'adfer','piano!3030'))
    {
    	//echo 'conection OK<br>';

    	/* Verifica se existe a pasta do projeto */
    	$remote_dir='/memogadget.com/drive/etiquetas/'.PROJETO;
    	if(!ftp_chdir($conn,$remote_dir)) ftp_mkdir($conn,$remote_dir);

		/* Verifica se existe a pasta dos ficheiros */
    	$remote_dir .= '/'.$pasta;
    	if(!ftp_chdir($conn,$remote_dir)) ftp_mkdir($conn,$remote_dir);

		$remote_dir .= '/';

		$dest=$remote_dir.$file;
		$source=$sourceOrg=$local_dir.'/'.$file;
		$upload=ftp_put($conn, $dest, $source, FTP_BINARY);
		if (!$upload) { echo 'FTP upload failed!<br>';}
		else {
			$extensions=array('.jpg','.JPG','.png','.PNG','.gif','.GIF','.pdf','.PDF');
			foreach ($extensions as $value) $source=str_replace($value,'.lnk',$source);

			/* Cria o ficheiro ".link" se não existir */
			touch($source);

			/* Apaga o ficheiro antigo */
			if(!$dev) unlink($sourceOrg);
		}

		ftp_close($conn);
		return $upload;
    }
    /* Se der null nem consegui fazer a connecção */
    return null;
}


$pastasFicheiros=array('EE','DT','UE');

$dev=0;

foreach ($pastasFicheiros as $pasta) {
	$local_dir='/home/www/lojashello.pt/public_html/files/products/'.$pasta;
	//$local_dir='/var/www/lojas/rpcmoveis2015.com/files/products/'.$pasta;

	$root=scandir($local_dir);
	foreach($root as $value)
	{
		/* Verifica se o valor é um ficheiro */
		if(is_file("$local_dir/$value"))
		{
			/* Se for ".lnk" já não interessa fazer upload */
			if(!substr_count($value,'.lnk'))
			{
				$source="$local_dir/$value";
				if($res=send_to_ftp($local_dir,$pasta,$value)) echo ' ----> Enviado com Sucesso!<br>';
				elseif($res != null) echo ' -----> Falha a Enviar<br>';
				else echo ' -----> Nem conseguiu Ligar!<br>';
				if($dev) die();
			}
		}
	}
}

?>