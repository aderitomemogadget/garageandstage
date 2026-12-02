<?php
if(isset($_SERVER['SCRIPT_FILENAME']) && $_SERVER['SCRIPT_FILENAME'] == __FILE__ ) exit();
global $path;
require_once $path.'settings.php';
if (function_exists("migration_apply_config")) { migration_apply_config(); }
require_once $path.'seguranca.php';
require_once $path.'db_engine.php';
require_once $path.'settings_modulos.php';
require_once $path.'sessions_engine.php';
require_once $path.'global.php';
require_once $path.'admin_engine.php';

// CLIENTE SPECIAL
require_once $GLOBALS['site_shell_url'].'layout/'.PROJETO.'/code/area_cliente.php';
require_once $GLOBALS['site_shell_url'].'layout/'.PROJETO.'/code/bloco.php';
require_once $GLOBALS['site_shell_url'].'layout/'.PROJETO.'/code/shop.php';
require_once $GLOBALS['site_shell_url'].'layout/'.PROJETO.'/code/produto.php';
require_once $GLOBALS['site_shell_url'].'layout/'.PROJETO.'/code/catalogo.php';
require_once $GLOBALS['site_shell_url'].'layout/'.PROJETO.'/code/menu.php';
require_once $GLOBALS['site_shell_url'].'layout/'.PROJETO.'/code/paginas.php';

// ESTE INCLUDE ESTÁ SER USADO PARA QUANDO UM USER FAZ UMA ENCOMENDA SABERMOS EM QUE DISPOSITIVO FOI FEITO
require_once $path.'Mobile_Detect.php';
$detect = new Mobile_Detect;
define('Dispositivo', ($detect->isMobile() ? 'mobile' : 'computer'));

// MODULOS
require_once $path.'garantia.php';
require_once $path.'portes.php';
require_once $path.'media.php';
require_once $path.'menus.php';
require_once $path.'seo.php';
require_once $path.'linguas.php';
require_once $path.'gd.php';
require_once $path.'cookies.php';
require_once $path.'email.php';
require_once $path.'forms.php';
require_once $path.'flash.php';
require_once $path.'componentes.php';
require_once $path.'stats.php';
require_once $path.'search.php';
require_once $path.'special.php';
require_once $path.'logins.php';
require_once $path.'noticias.php';
require_once $path.'calendario.php';
require_once $path.'produtos.php';
require_once $path.'promocoes.php';
require_once $path.'metodos_pagamento.php';
require_once $path.'metodos_expedicao.php';
require_once $path.'loja.php';
require_once $path.'loja_reparacoes.php';
require_once $path.'templates.php';
require_once $path.'filtros.php';
// require_once $path.'filtros_new.php';
require_once $path.'chat.php';
require_once $path.'newsletter.php';
require_once $path.'cache.php';
require_once $path.'return_filtros.php';

$browser = browser_detect();