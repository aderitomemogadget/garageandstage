<?php
	$path=dirname( __FILE__ ) . '/../core/';
	include $path . 'core_files.php';
	
	error_reporting(E_ALL);
	ini_set('display_errors',0);
	
	
	
	
	$return='';
	if(isset($_POST['codes']) && $_POST['codes'] != '' && isset($_POST['prodid']) && intval($_POST['prodid']) > 0)
	{
		$prod_id=intval($_POST['prodid']);

		
	
		
		$res=filtros_ficha_produto_combo($prod_id, rtrim($_POST['codes'], '|'));
			
		echo rtrim($res['return'], '[spl]');
		
		echo '[splp]';

		$prods2['prod_precos']=get_produtc_price($prod_id);
		
		$prods['prod_precos']=get_produtc_price_combo($prod_id, $res['combo_id']);
		
		// print_r($prods['prod_precos']);
		// echo $prods2['prod_precos']['PROMOCAO'].' - '.$prods['prod_precos']['PRECO_ANTIGO'].' - '.$prods['prod_precos']['PVP'];
		echo '<input type="hidden" value="'.$res['combo_id'].'" id="opcoes_id" />';

		
		if ($prods['prod_precos']['PRECO_ANTIGO'] > 0 && $prods['prod_precos']['PRECO_ANTIGO'] > $prods['prod_precos']['PVP'])
		{
			$return .= '<div class="tag tag-promocao" style="font-size:16px;line-height:28px">';
			$return .= 'Antes: '.numberformat($prods['prod_precos']['PRECO_ANTIGO']).'<br>';
			$return .= '</div>';
		}
		
		
		if($prods['prod_precos']['PVP'] > 0)
		{
			$return .= '<p itemprop="offers" itemscope="" itemtype="http://schema.org/Offer" class="our_price_display">';
			$pvp=$prods['prod_precos']['PVP'];
			if($pvp) $return .= MOEDA.' '.number_format($pvp,2,'.','');
			$return .= '</p>';
		}
		
		$return .= '<div class="c"></div>';
		echo $return;
	}
?>