<?php
	header('Content-Type: text/html; charset=utf-8');
	$path = '../../core/';
	require_once $path . 'core_files.php';
	require_once $path . 'admin_globals.php';
	require_once 'funcoes.inc.php';
	global $admin_id;
	$dados = getDadosAdministrador($admin_id);
	if(!isset($dados['Permissoes'][25])) die("Sem Permiss&otilde;es");
	// CONFIGURACAO MODULO
	define('MODULO', 'MARGENS');
	define('TBMODULO', 'sales_margins');
	define('TBID', 'margin_id');
	
	// BOTOES LATERAIS
	$BOTOES_L = array(
		'INSERIR NOVA MARGEM' => 'pagina.php?margin_id=0&dp='.date('YmdHis')
	);	
	
	// BOTOES PARA ACOES
	$BOTOES_B = array(
		'Remover Selecionados' => 1,
		'Ativar Selecionados' => 2,
		'Desativar Selecionados' => 3
	);
	
	// PAGINACAO
	define('N_PAGINAS', 20);	
	
	$CMPS_MODULO_DADOS = array(
		"margin_id",
		"ATIVO",
		"DESIGNACAO",
		"VALOR",
		"TIPOMARGEM",
		"DATACRIACAO",
		"DATAALTERACAO",
		"user"
	);

	define('TBRENOVACOES', 'sales_margins_products');
	define('TBRENOVACAOID', 'promo_prod_id');
	
	$CMPS_RENOCAOES = array(
		"promo_prod_id",
		"margin_id",
		"PROD_ID",
		"FAMILIA",
		"MARCA"
	);	
?>