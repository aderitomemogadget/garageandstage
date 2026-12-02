<?php
	$ajax=1;
	$path=dirname( __FILE__ ).'/../core/';
	include $path . 'core_files.php';	
	$dados=cliente_logado() ;
		
	if($dados) $cli_id=$dados['cli_id']; else $cli_id=0;
	$prods=getWishListCliente($cli_id, $_SESSION['CLIENTE_ID_TEMP']);

	echo migration_count($prods);
?>