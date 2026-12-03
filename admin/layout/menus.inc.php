<?php
global $site_shell_url;
include $site_shell_url."/admin/layout/elements.inc.php";
	$m=0;
	$tabs[$m][0]="HOME";
	$tabs[$m][1]=$site_http_url."admin/index.php";
	$tabs[$m][2]="home.png";
	$tabs[$m][3]="";
	$m++;

	if(isset($dados['Permissoes'][10]) && $dados['Permissoes'][10]==1){
		$tabs[$m][0]="PÁGINAS";
		$tabs[$m][1]=$site_http_url."admin/pages/list.php";
		$tabs[$m][2]="pages.png";
		$tabs[$m][3]="";
		$m++;
	}
	if(isset($dados['Permissoes'][11]) && $dados['Permissoes'][11]==1){
		$tabs[$m][0]="MEDIA";
		$tabs[$m][1]=$site_http_url."admin/media/list.php";
		$tabs[$m][2]="media.png";
		$tabs[$m][3]="";
		$m++;
	}
	if(isset($dados['Permissoes'][12]) && $dados['Permissoes'][12]==1){
		$tabs[$m][0]="MENUS";
		$tabs[$m][1]=$site_http_url."admin/menus/list.php";
		$tabs[$m][2]="menus.png";
		$tabs[$m][3]="";
		$m++;
	}
	if(isset($dados['Permissoes'][13]) && $dados['Permissoes'][13]==1){
		$tabs[$m][0]="FORMS";
		$tabs[$m][1]=$site_http_url."admin/forms/list.php";
		$tabs[$m][2]="forms.png";
		$tabs[$m][3]="";
		$m++;
	}
	if( (isset($dados['Permissoes'][14]) && $dados['Permissoes'][14]==1) || (isset($dados['Permissoes'][15]) && $dados['Permissoes'][15]==1)){
		$tabs[$m][0]="TEMPLATES";
		$tabs[$m][1]=$site_http_url."admin/templates/list.php";
		$tabs[$m][2]="templates.png";
		$tabs[$m][3]="";
		$m2=0;
			if(isset($dados['Permissoes'][14]) && $dados['Permissoes'][14]==1){
				$tabs2[$m][$m2][0]="WEBSITE TEMPLATES";
				$tabs2[$m][$m2]['novo'] = $site_http_url."admin/templates/pagina.php?ID=0&ID_ORG=0&dp=".uniqid('');
				$tabs2[$m][$m2]['list'] = $site_http_url."admin/templates/list.php";
				$m2++;
			}
			if(isset($dados['Permissoes'][15]) && $dados['Permissoes'][15]==1){
				$tabs2[$m][$m2][0]="EMAIL TEMPLATES";
				$tabs2[$m][$m2]['novo'] = $site_http_url."admin/templates_email/pagina.php?ID=0&ID_ORG=0&dp=".uniqid('');
				$tabs2[$m][$m2]['list'] = $site_http_url."admin/templates_email/list.php";
				$m2++;
			}
			/*if(isset($dados['Permissoes'][15]) && $dados['Permissoes'][15]==1){
				$tabs2[$m][$m2][0]="SITE TEMPLATES";
				$tabs2[$m][$m2]['novo'] = $site_http_url."admin/templates_site/pagina.php?ID=0&ID_ORG=0&dp=".uniqid('');
				$tabs2[$m][$m2]['list'] = $site_http_url."admin/templates_site/list.php";
				$m2++;
			}*/
		$m++;
	}
	if(isset($dados['Permissoes'][16]) && $dados['Permissoes'][16]==1){
		$tabs[$m][0]="NEWSLETTER";
		$tabs[$m][1]=$site_http_url."admin/newsletter/list.php";
		$tabs[$m][2]="email.png";
		$tabs[$m][3]='';
		$m++;
	}
	/*
	if(isset($dados['Permissoes'][17]) && $dados['Permissoes'][17]==1){
		$tabs[$m][0]='CHAT';
		$tabs[$m][1]='javascript:;';
		$tabs[$m][2]='chat.png';
		$tabs[$m][3]='window.open(\''.$site_http_url.'chat/chat_admin.php\',\'chat_admin\',\'menubar=1,resizable=0,width=503,height=248\');';
		$m++;
	}
	*/
	if( (isset($dados['Permissoes'][18]) && $dados['Permissoes'][18]==1) || (isset($dados['Permissoes'][19]) && $dados['Permissoes'][19]==1))
	{
		$tabs[$m][0]="CLIENTES";
		$tabs[$m][1]="#";
		$tabs[$m][2]="clientes.png";
		$tabs[$m][3]="";

			$m2=0;
			if(isset($dados['Permissoes'][18]) && $dados['Permissoes'][18]==1){
				$tabs2[$m][$m2][0]="Clientes";
				$tabs2[$m][$m2]['novo'] = $site_http_url."admin/clientes/pagina.php?ID=0&ID_ORG=0&dp=".uniqid('');
				$tabs2[$m][$m2]['list'] = $site_http_url."admin/clientes/list.php";
				$m2++;
			}
			if(isset($dados['Permissoes'][19]) && $dados['Permissoes'][19]==1){
				$tabs2[$m][$m2][0]="Grupos";
				$tabs2[$m][$m2]['novo'] = $site_http_url."admin/grupos_clientes/pagina.php?ID=0&ID_ORG=0&dp=".uniqid('');
				$tabs2[$m][$m2]['list'] = $site_http_url."admin/grupos_clientes/list.php";
				$m2++;
			}
			/*if(isset($dados['Permissoes'][18]) && $dados['Permissoes'][18]==1){
				$tabs2[$m][$m2][0]="Afiliados";
				$tabs2[$m][$m2]['novo'] = "";
				$tabs2[$m][$m2]['list'] = $site_http_url."admin/afiliados/list.php";
				$m2++;
			}*/
		$m++;
	}
	if( (isset($dados['Permissoes'][8]) && $dados['Permissoes'][8]==1) ){
		$tabs[$m][0]="CATÁLOGO DE PRODUTOS";
		$tabs[$m][1]="#";
		$tabs[$m][2]="products.png";
		$tabs[$m][3]="";
			$m2=0;
			$tabs2[$m][$m2][0]="Produtos";
			$tabs2[$m][$m2][1]="";
			$tabs2[$m][$m2]['novo'] = $site_http_url."admin/products/products.php?ID=0";
			$tabs2[$m][$m2]['list'] = $site_http_url."admin/products/list.php";
			$m2++;
			$tabs2[$m][$m2][0]="Marcas";
			$tabs2[$m][$m2][1]="";
			$tabs2[$m][$m2]['novo'] = $site_http_url."admin/brands/pagina.php?ID=0";
			$tabs2[$m][$m2]['list'] = $site_http_url."admin/brands/list.php";
			$m2++;

			$tabs2[$m][$m2][0]="Extensão Garantia";
			$tabs2[$m][$m2][1]="";
			$tabs2[$m][$m2]['novo'] = $site_http_url."admin/sa_extensao_garantia/products.php?garantia_id=0";
			$tabs2[$m][$m2]['list'] = $site_http_url."admin/sa_extensao_garantia/list.php";
			$m2++;

			/*$tabs2[$m][$m2][0]="Logo Marcas Home";
			$tabs2[$m][$m2][1]="";
			$tabs2[$m][$m2]['novo'] = "empty";
			$tabs2[$m][$m2]['list'] = $site_http_url."admin/brands/list_destaques.php";
			$m2++;


			$tabs2[$m][$m2][0]="Amostras";
			$tabs2[$m][$m2][1]="";
			$tabs2[$m][$m2]['novo'] = "empty";
			$tabs2[$m][$m2]['list'] = $site_http_url."admin/brands/list_offers.php";
			$m2++;

			$tabs2[$m][$m2][0]="Prod. Destaques Home";
			$tabs2[$m][$m2][1]="";
			$tabs2[$m][$m2]['novo'] = "empty";
			$tabs2[$m][$m2]['list'] = $site_http_url."admin/products/list_destaques.php";
			$m2++;

			$tabs2[$m][$m2][0]="Prod. Promoções Home";
			$tabs2[$m][$m2][1]="";
			$tabs2[$m][$m2]['novo'] = "empty";
			$tabs2[$m][$m2]['list'] = $site_http_url."admin/products/list_promocoes.php";
			$m2++;

			$tabs2[$m][$m2][0]="Produtos Extra Loja";
			$tabs2[$m][$m2][1]="";
			$tabs2[$m][$m2]['novo'] = "empty";
			$tabs2[$m][$m2]['list'] = $site_http_url."admin/products/list_extra.php";
			$m2++;
			*/

			/*$tabs2[$m][$m2][0]="Testemunhos";
			$tabs2[$m][$m2][1]="";
			$tabs2[$m][$m2]['novo'] = "empty";
			$tabs2[$m][$m2]['list'] = $site_http_url."admin/testemunhos/list.php";
			$m2++;
			*/

			// $tabs2[$m][$m2][0]="IMPORTADOR DE IMAGENS";
			// $tabs2[$m][$m2][1]="";
			// $tabs2[$m][$m2]['novo'] = "empty";
			// $tabs2[$m][$m2]['list'] = $site_http_url."admin/importadores/importacoes.php";
			// $m2++;

			// $tabs2[$m][$m2][0]="IMPORTADOR XLSX";
			// $tabs2[$m][$m2][1]="";
			// $tabs2[$m][$m2]['novo'] = "empty";
			// $tabs2[$m][$m2]['list'] = $site_http_url."admin/sa_importador/import.php";
			// $m2++;
		$m++;
	}
	if((isset($dados['Permissoes'][20]) && $dados['Permissoes'][20]==1) ){
		$tabs[$m][0]="FILTROS";
		$tabs[$m][1]=$site_http_url."admin/filters/list.php";
		$tabs[$m][2]="filters.png";
		$tabs[$m][3]='';
		$m++;
	}


	if( (isset($dados['Permissoes'][21]) && $dados['Permissoes'][21]==1) || (isset($dados['Permissoes'][22]) && $dados['Permissoes'][22]==1)|| (isset($dados['Permissoes'][23]) && $dados['Permissoes'][23]==1)|| (isset($dados['Permissoes'][24]) && $dados['Permissoes'][24]==1)|| (isset($dados['Permissoes'][25]) && $dados['Permissoes'][25]==1))
	{
		$tabs[$m][0]="LOJA";
		$tabs[$m][1]="#";
		$tabs[$m][2]="store.png";
		$tabs[$m][3]="";

			$m2=0;
			if(isset($dados['Permissoes'][21]) && $dados['Permissoes'][21]==1){
				$tabs2[$m][$m2][0]="PAÍSES";
				$tabs2[$m][$m2][1]="";
				$tabs2[$m][$m2]['novo'] = $site_http_url."admin/country_zones/pagina.php?ID=0&ID_ORG=0&tipo=1&dp=".uniqid('');
				$tabs2[$m][$m2]['list'] = $site_http_url."admin/country_zones/list.php?dp=".uniqid('');
				$m2++;
			}
			if(isset($dados['Permissoes'][22]) && $dados['Permissoes'][22]==1){
				$tabs2[$m][$m2][0]="MÉTODOS PAGAMENTO";
				$tabs2[$m][$m2][1]="";
				$tabs2[$m][$m2]['novo'] = 'empty';
				$tabs2[$m][$m2]['list'] = $site_http_url."admin/metodos_pagamento/list.php?dp=".uniqid('');
				$m2++;
			}
			if(isset($dados['Permissoes'][23]) && $dados['Permissoes'][23]==1){
				$tabs2[$m][$m2][0]="MÉTODOS DE ENVIO";
				$tabs2[$m][$m2][1]="";
				$tabs2[$m][$m2]['novo'] = 'empty';
				$tabs2[$m][$m2]['list'] = $site_http_url."admin/metodos_expedicao/list.php?dp=".uniqid('');
				$m2++;
			}
			if(isset($dados['Permissoes'][24]) && $dados['Permissoes'][24]==1){
				$tabs2[$m][$m2][0]="PORTES";
				$tabs2[$m][$m2][1]="";
				$tabs2[$m][$m2]['novo'] = $site_http_url."admin/portes/pagina.php?ID=0&ID_ORG=0&tipo=1&dp=".uniqid('');
				$tabs2[$m][$m2]['list'] = $site_http_url."admin/portes/list.php?dp=".uniqid('');
				$m2++;

				$tabs2[$m][$m2][0]="PORTES GRATUITOS";
				$tabs2[$m][$m2][1]="";
				$tabs2[$m][$m2]['novo'] = 'empty';
				$tabs2[$m][$m2]['list'] = $site_http_url."admin/portes_gratuitos/pagina.php?dp=".uniqid('');
				$m2++;
			}
			/*if(isset($dados['Permissoes'][25]) && $dados['Permissoes'][25]==1){
				$tabs2[$m][$m2][0]="MARGENS";
				$tabs2[$m][$m2][1]="";
				$tabs2[$m][$m2]['novo'] = $site_http_url."admin/sales_margins/pagina.php?margin_id=0";
				$tabs2[$m][$m2]['list'] = $site_http_url."admin/sales_margins/list.php";
				$m2++;
			}*/
		$m++;
	}
	if(isset($dados['Permissoes'][9]) && $dados['Permissoes'][9]==1){

		$tabs[$m][0]="ENCOMENDAS";
		$tabs[$m][1]=$site_http_url."admin/encomendas/list.php?dp=".uniqid('');
		$tabs[$m][2]="encomendas.png";
		$tabs[$m][3]="";
		$m2=0;

			$tabs2[$m][$m2][0]="ENCOMENDAS";
			$tabs2[$m][$m2][1]="";
			$tabs2[$m][$m2]['novo'] = $site_http_url."admin/encomendas/pagina.php?ID=0&ID_ORG=0&tipo=1&dp=".uniqid('');
			$tabs2[$m][$m2]['list'] = $site_http_url."admin/encomendas/list.php?dp=".uniqid('');
			$m2++;

			$tabs2[$m][$m2][0]="ENCOMENDAS ESTADOS";
			$tabs2[$m][$m2][1]="";
			$tabs2[$m][$m2]['novo'] = $site_http_url."admin/sa_estados_encomenda/pagina.php?ID=0&ID_ORG=0&tipo=1&dp=".uniqid('');
			$tabs2[$m][$m2]['list'] = $site_http_url."admin/sa_estados_encomenda/list.php?dp=".uniqid('');
			$m2++;

			$tabs2[$m][$m2][0]="WEBSERVICES";
			$tabs2[$m][$m2][1]="";
			$tabs2[$m][$m2]['novo'] = $site_http_url."admin/sa_webservices_encomendas/pagina.php?ID=0&ID_ORG=0&tipo=1&dp=".uniqid('');
			$tabs2[$m][$m2]['list'] = $site_http_url."admin/sa_webservices_encomendas/list.php?dp=".uniqid('');
			$m2++;

		$m++;

	}

	if( (isset($dados['Permissoes'][27]) && $dados['Permissoes'][27]==1) || (isset($dados['Permissoes'][28]) && $dados['Permissoes'][28]==1) || (isset($dados['Permissoes'][29]) && $dados['Permissoes'][29]==1))
	{
		$tabs[$m][0]='PROMOÇÕES';
		$tabs[$m][1]="#";
		$tabs[$m][2]='vouchers.png';
		$tabs[$m][3]='';
		$m2=0;
		if(isset($dados['Permissoes'][27]) && $dados['Permissoes'][27]==1){
			$tabs2[$m][$m2][0]="PROMOÇÕES";
			$tabs2[$m][$m2][1]="";
			$tabs2[$m][$m2]['novo'] = $site_http_url."admin/sales_promotions/pagina.php?promo_id=0";
			$tabs2[$m][$m2]['list'] = $site_http_url."admin/sales_promotions/list.php";
			$m2++;
		}
		/*if(isset($dados['Permissoes'][28]) && $dados['Permissoes'][28]==1){
			$tabs2[$m][$m2][0]="VOUCHERS";
			$tabs2[$m][$m2][1]="";
			$tabs2[$m][$m2]['novo'] = $site_http_url."admin/vouchers/pagina.php?ID=0";
			$tabs2[$m][$m2]['list'] = $site_http_url.'admin/vouchers/list.php';
			$m2++;
		}
		 if(isset($dados['Permissoes'][29]) && $dados['Permissoes'][29]==1){
			$tabs2[$m][$m2][0]="PONTOS";
			$tabs2[$m][$m2][1]="";
			$tabs2[$m][$m2]['novo'] = "empty";
			$tabs2[$m][$m2]['list'] = $site_http_url."admin/pontos/pagina.php?dp=".uniqid('');
			$m2++;
		} */

		$m++;
	}

	
	$tabs[$m][0]="IMPORTADORES";
		$tabs[$m][1]='';
		$tabs[$m][2]="import.png";
		$tabs[$m][3]="";
		$m2=0;

			$tabs2[$m][$m2][0]="IMPORTAR JPSACOUTO";
			$tabs2[$m][$m2][1]="";
			$tabs2[$m][$m2]['novo'] = 'empty';
			$tabs2[$m][$m2]['list'] = $site_http_url."admin/importadores/jpsacouto/import.php?dp=".uniqid('');
			$m2++;

			$tabs2[$m][$m2][0]="IMPORTAR MACORLUX";
			$tabs2[$m][$m2][1]="";
			$tabs2[$m][$m2]['novo'] = 'empty';;
			$tabs2[$m][$m2]['list'] = $site_http_url."admin/importadores/macorlux/import.php?dp=".uniqid('');
			$m2++;
			
			$tabs2[$m][$m2][0]="IMPORTAR DOTBRIGHT";
			$tabs2[$m][$m2][1]="";
			$tabs2[$m][$m2]['novo'] = 'empty';;
			$tabs2[$m][$m2]['list'] = $site_http_url."admin/importadores/dotbright/import.php?dp=".uniqid('');
			$m2++;

			$tabs2[$m][$m2][0]="IMPORTAR XLS";
			$tabs2[$m][$m2][1]="";
			$tabs2[$m][$m2]['novo'] = 'empty';;
			$tabs2[$m][$m2]['list'] = $site_http_url."admin/importadores/xls/import.php";
			$m2++;
                        
			$tabs2[$m][$m2][0]="TOKEN OLX";
			$tabs2[$m][$m2][1]="";
			$tabs2[$m][$m2]['novo'] = 'empty';;
			$tabs2[$m][$m2]['list'] = "https://www.olx.pt/oauth/authorize/?client_id=200151&response_type=code&scope=read+write+v2&redirect_uri=http://garageandstage.com/admin/olx/";
			$m2++;
			$tabs2[$m][$m2][0]="CATEGORIAS OLX";
			$tabs2[$m][$m2][1]="";
			$tabs2[$m][$m2]['novo'] = 'empty';;
			$tabs2[$m][$m2]['list'] = $site_http_url."admin/olx/getCategoria.php";
			$m2++;
			$tabs2[$m][$m2][0]="CSV OLX";
			$tabs2[$m][$m2][1]="";
			$tabs2[$m][$m2]['novo'] = 'empty';;
			$tabs2[$m][$m2]['list'] = $site_http_url."admin/products/olx.php";
			$m2++;

		$m++;

if(isset($dados['Permissoes'][35]) && $dados['Permissoes'][35]==1){
    $tabs[$m][0]="SMS";
    $tabs[$m][1]=$site_http_url."admin/sms_scheduler/list.php";
    $tabs[$m][2]="sms.png";
    $tabs[$m][3]="";
    $m++;
}

	if(isset($dados['Permissoes'][30]) && $dados['Permissoes'][30]==1){
		$tabs[$m][0]="EDITAR ONLINE";
		$tabs[$m][1]=$site_http_url."index.php?oe=1";
		$tabs[$m][2]="edit.png";
		$tabs[$m][3]="";
	}
	show_menus($tabs,$tabs2);
?>