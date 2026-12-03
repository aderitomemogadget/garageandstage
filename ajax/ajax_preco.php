<?php
	$path='../core/';
	include $path.'core_files.php';

	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=\db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;
	$return='';

	if(intval($_GET['prod_id']) > 0)
	{
		$m_id=intval($_GET['prod_id']);	
		$prods=get_produtc_info($m_id);
	    $dados=cliente_logado();

	    $precos=$prods['prod_precos'];
		$PODE_ENCOMENDAR=$precos['PODE_ENCOMENDAR'];

		$return='<div class="price"';

		/*if($PODE_ENCOMENDAR || $prods['prod_carrinho']>0)
		{

		}*/
		if ($prods['prod_precos']['PROMOCAO'] == 1 && $prods['prod_precos']['PRECO_ANTIGO'] > 0 && $prods['prod_precos']['PRECO_ANTIGO'] > $prods['prod_precos']['PVP'])
		{
			$price_riscado=numberformat($prods['prod_precos']['PRECO_ANTIGO']);
		}
		if($prods['prod_precos']['PVP'] > 0)
		{
			$pvp=$prods['prod_precos']['PVP'];
			$iva=intval($prods['prod_precos']['IVA']);
		}

		if($pvp <= 0 )$return.=' style="visibility:hidden" ';
		$return.=' >';

		if($price_riscado!='')$return.='<span>'.$price_riscado.'&nbsp;</span>';
		if($pvp>0)$return.=numberformat($pvp);


		$stock_txt='';

		if($pvp > 0)
		{
			if($precos['STOCK'] >= 3) $stock_txt='<span class="disponivel" title="Disponibilidade Total">Stock: <img src="layout/'.PROJETO.'/images/status.png" alt="Disponibilidade Total" title="Disponibilidade Total" /></span>';
			else if($precos['STOCK'] == 2) $stock_txt='<span class="limitado" title="Disponibilidade Reduzida">Stock: <img src="layout/'.PROJETO.'/images/status_away.png" alt="Disponibilidade Reduzida" title="Disponibilidade Reduzida" /></span>';
			else if($precos['STOCK'] == 0)  $stock_txt='<span class="porencomenda" title="Disponivel por Encomenda">Stock: <img src="layout/'.PROJETO.'/images/status_busy.png" alt="Disponivel por Encomenda" title="Disponivel por Encomenda" /></span>';
			else $stock_txt='<span class="esgotado" title="Disponivel Brevemente">Stock: <img src="layout/'.PROJETO.'/images/status_blue.png" alt="Disponivel Brevemente" title="Disponivel Brevemente" /></span>';
		}
		else
		{
			$stock_txt='<span class="esgotado" title="Disponivel Brevemente">Stock: <img src="layout/'.PROJETO.'/images/status_blue.png" alt="Disponivel Brevemente" title="Disponivel Brevemente" /></span>';
		}

		//*************************************************************************************************************
		//*************************************************************************************************************
		//*************************************************************************************************************

		$wish=''; $res=0;
		if($dados_cliente)
		{
			$cli_id=$dados_cliente['cli_id'];
			if(isProductInWishList($prods['prod_id'], $cli_id, $_SESSION['CLIENTE_ID_TEMP'])) $res=1;
			else $res=0;
		}
		elseif($_SESSION['CLIENTE_ID_TEMP'] != '')
		{
			if(isProductInWishList($prods['prod_id'], 0, $_SESSION['CLIENTE_ID_TEMP'])) $res=1;
			else $res=0;
		}

		if($res == 1) $wish='<a class="icon-coracao produtowl'.$prods['prod_id'].'" href="#" onclick="removeProductWishList(\''.$prods['prod_id'].'\', 0);return false;"><span title="'.getLinguas('key_wishlist_rem').'"><i class="fas fa-star" aria-hidden="true"></i></span></a>';
		else $wish='<a class="icon-coracao produtowl'.$prods['prod_id'].'" href="#" onclick="addProductWishList(\''.$prods['prod_id'].'\');return false;"><span title="'.getLinguas('key_wishlist_add').'"><i class="far fa-star" aria-hidden="true"></i></span></a>';
		//*************************************************************************************************************
		//*************************************************************************************************************
		//*************************************************************************************************************

		/*if($precos['STOCK'] > 1 && $prods['prod_precos']['PVP'] > 0 && $prods['prod_carrinho'] == 1) $botao = '<button  class="btn btn-default ajax_add_to_cart_product_button fp_comprar" onclick="GTM_add_to_cart('.$prods['prod_id'].', \''.$prods['prod_nome'].'\', \''.$prods['prod_ref'].'\', '.$prods['prod_precos']['PVP'].', \''.$prods['prod_marca']['marca_nome'].'\', \''.$fam_nome.'\', $(\'#quantity_wanted\').val());adicionarCarrinhoProdutoOpcoes('.$prods['prod_id'].',$(\'#quantity_wanted\').val());" type="button"><span>'.getLinguas('key_comprar').'</span></button>';*/

		if($precos['STOCK'] > 1 && $prods['prod_precos']['PVP'] > 0 && $prods['prod_carrinho'] == 1) $botao = '<div class="prodby">Comprar<input type="hidden" value="'.$prods['prod_id'].'" name="prodid"><input type="hidden" value="" name="prodfiltros"></div>';
		else $botao= '<button class="fp_comprar_esgotado fancy_stock" href="'.$GLOBALS['site_http_ajax_url'].'setNotificacaoProduto.php?idprod='.$prods['prod_id'].'">Alerta de Stock</button>';


		$return.='</div>';
		$return.='<div class="clear"></div>';
		if($pvp<=0)$return.='<span class="price" style="height: 27px;display: block;text-align:center;cursor:pointer">Ver Info</span>';
		else $return.=$stock_txt.$wish.$botao;
		$return.='<div class="clear"></div>';
	}

	echo $return;


	/*
	<div class="price" '+(price <= 0 ? 'style="visibility:hidden":' : '')+'>'+(price_riscado!='' ? price_riscado : '')+'&nbsp;'+(price<=0 ? '' : numberformat(price,2,',','.'))+'</div>';
			cell += '<div class="clear"></div>';
			// cell += stock_txt+wish+botao;
			cell += (price <= 0 && object.carrinho == 2 ? '<span class="price" style="height: 27px;display: block;text-align:center;cursor:pointer">Ver Info</span>' : stock_txt+wish+botao);
			cell += '<div class="c"></div>';
	*/		

?>