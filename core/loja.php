<?php
if(isset($_SERVER['SCRIPT_FILENAME']) && $_SERVER['SCRIPT_FILENAME'] == __FILE__ ) exit();

if (defined('CARRINHO_CONF')) $carrinho_conf=unserialize(CARRINHO_CONF); else $carrinho_conf=array();

global $n_enc;
@session_start();
if (!$n_enc) { $n_enc=0; $shop=array(); }
if (isset($_GET['prod_add'])) { $prod_id=intval($_GET['prod_add']);}
if (isset($_GET['prod_add_obj'])) {  $prod_obj_id=intval($_GET['prod_add_obj']); }
$prod_obj_opces='';
if (isset($_GET['prod_add_opcoes'])) { $prod_obj_opces=clean_var($_GET['prod_add_opcoes']);}
if(isset($_GET['prod_garantia_add'])) $prod_garantia_id=clean_var($_GET['prod_garantia_add']);
if(isset($_GET['prod_porte_add'])) $prod_porte_id=clean_var($_GET['prod_porte_add']);
if (isset($_GET['prod_combo_id'])) { $prod_combo_id=clean_var($_GET['prod_combo_id']);}
elseif (isset($_GET['pos']) && isset($shop)) {$prod_obj_opces=$shop[intval($_GET['pos'])][6];}

if (isset($_GET['prod_add_qtd'])) {$prod_add_qtd=intval($_GET['prod_add_qtd']);} else {$prod_add_qtd=1;}

save_endereco();

if (!isset($_SESSION['CLIENTE_ID_TEMP'])) { $_SESSION['CLIENTE_ID_TEMP']=date('YmdHis') . uniqid();}

if ($GLOBALS['module_voucher'] == 1)
{
	if (!isset($n_voucher) || !$n_voucher)
	{
        $n_voucher=0;
        $voucher=array();
    }
    if (isset($_GET['voucher_add']))
	{
        $voucher_code=htmlentities($_GET['voucher_add']);
    }
}

if (!isset($d)) { $d='';}

function RemLinhaEnc($n_linha)
{
    global $n_enc, $shop;
    for ($i=$n_linha; $i <= $n_enc; $i++) //percorrer todas as linhas ate ao fim das encomendas
    {
        for ($col=1; $col <= 7; $col++) //percorrer as colunas da matriz encomendas
        {
            $shop[$i][$col]=$shop[$i + 1][$col]; //puxar os valores para tras uma posição
        }
    }
    $n_enc--;
}

if ($GLOBALS['module_voucher'] == 1)
{
    function RemLinhaVoucher($n_linha)
    {
        global $n_voucher, $voucher;
        for ($i=$n_linha; $i <= $n_voucher; $i++) //percorrer todas as linhas ate ao fim das encomendas
        {
            for ($col=1; $col <= 6; $col++) //percorrer as colunas da matriz encomendas
            {
                $voucher[$i][$col]=$voucher[$i + 1][$col]; //puxar os valores para tras uma posição
            }
        }
        $n_voucher--;
    }
}

// print_r($_POST);
if(isset($_GET['num']) && (isset($prod_garantia_id)) && intval($_GET['num']) > 0 && (isset($GLOBALS['carrinho_conf']) && $GLOBALS['carrinho_conf']['tem_extensao_garantia'] == 1))
{
	if($prod_garantia_id > 0)
	{
		$info=get_produtc_info($shop[intval($_GET['num'])][1]);
		if(isset($info['fam_id']))
		{
			$garantia=extensao_garantia_prod($info['prod_id'], $info['prod_precos']['PVP']);
			if(!empty($garantia) && migration_count($garantia) > 0)
			{
				for($a=0; $a<migration_count($garantia); $a++)
				{
					if($prod_garantia_id == $garantia[$a]['id']) $shop[intval($_GET['num'])][8]=$garantia[$a]['id'];
				}
			}
		}
	}
	else
	{
		$shop[intval($_GET['num'])][8]='';
	}
}

if(isset($_GET['num']) && (isset($prod_porte_id)) && intval($_GET['num']) > 0 && (isset($GLOBALS['carrinho_conf']) && $GLOBALS['carrinho_conf']['tem_multiportes'] == 1))
{
	if($prod_porte_id > 0)
	{
		$info=get_produtc_info($shop[intval($_GET['num'])][1]);
		if(isset($info['fam_id']))
		{
			$porte=multi_portes_prod($info['prod_id'], $info['prod_precos']['PVP']);
			if(!empty($porte) && migration_count($porte) > 0)
			{
				for($a=0; $a<migration_count($porte); $a++)
				{
					if($prod_porte_id == $porte[$a]['id']) $shop[intval($_GET['num'])][9]=$porte[$a]['id'];
				}
			}
		}
	}
	else
	{
		$shop[intval($_GET['num'])][9]='';
	}
}

if (!$d) { $d=uniqid("");} // vou colocar esta info aqui porque existem situações que nao vem configurado

if (isset($_GET['num']) && $_GET['num'] > 0 && $_GET['qtd'] > 0)
{
    $verifica_qtd=verifica_qtd($shop[$_GET['num']][1], $_GET['qtd']); // se for um produto, vamos ver se tem stock
    $shop[$_GET['num']][2]=$verifica_qtd;
    if ($shop[$_GET['num']][2] <= 0)
	{
        RemLinhaEnc($_GET['num']);
    }
}
if (isset($_GET['prod_add']) && $prod_id > 0 && $prod_obj_id > 0)
{
    $verifica=verifica_stock($prod_id); // se for um produto, vamos ver se tem stock
    $verifica_qtd=verifica_qtd($prod_id, $prod_add_qtd); // se for um produto, vamos ver se tem stock
	// echo  $verifica.' | '.$verifica_qtd.'<br>';
    if ($verifica == 1)
	{
        $i=1;
        $found=0;
        while ($i <= $n_enc && $found == 0)
		{
            if ($prod_obj_opces != '') {
                if ($shop[$i][1] == $prod_id && $shop[$i][5] == $prod_obj_id && $shop[$i][6] == $prod_obj_opces) {
                    $found=$i;
                }
            } else {
                if ($shop[$i][1] == $prod_id && $shop[$i][5] == $prod_obj_id) {
                    $found=$i;
                }
            }
            $i++;
        }
        if (!$found)
		{
            if ($prod_add_qtd <= 0) {   $prod_add_qtd=1; }
            $n_enc++; // mais uma linha de encomenda
            $shop[$n_enc][1]=$prod_id; //codigo do produto
            $shop[$n_enc][2]=$verifica_qtd; //quantidade do produto por defeito
            $shop[$n_enc][3]=1; // tipo de produto ( 1=produtos 2=Club)
            $shop[$n_enc][4]=$d; // chave seguranca
            $shop[$n_enc][5]=$prod_obj_id; // chave seguranca
            $shop[$n_enc][6]=$prod_obj_opces; // chave seguranca
            if ($prod_combo_id > 0) $shop[$n_enc][7]=$prod_combo_id;
			if($prod_garantia_id > 0) $shop[$n_enc][8]=$prod_garantia_id;	else $shop[$n_enc][8]=0;
			if($prod_porte_id > 0) $shop[$n_enc][9]=$prod_porte_id;	else $shop[$n_enc][9]=0;
        }
		else
		{
            $shop[$found][1]=$prod_id; //codigo do produto
            if (($shop[$found][2] + $verifica_qtd) > 0) $shop[$found][2] += $verifica_qtd;
            $shop[$found][3]=1; // tipo de produto ( 1=produtos 2=Club)
            $shop[$found][4]=$d; // chave seguranca
            $shop[$found][5]=$prod_obj_id; // chave seguranca
            $shop[$found][6]=$prod_obj_opces; // chave seguranca
            if ($prod_combo_id > 0)  $shop[$found][7]=$prod_combo_id;
			if($prod_garantia_id > 0) $shop[$found][8]=$prod_garantia_id;	else $shop[$found][8]=0;
			if($prod_porte_id > 0) $shop[$found][9]=$prod_porte_id; else $shop[$found][9]=0;

            if ($shop[$found][2] <= 0)  $shop[$found][2]=1;
        }
    }
	else
	{
        $erro=1;
    }
}
if (isset($_GET['prod_add_wish'])) {
    $prods_id_wish=explode(',', $_GET['prod_add_wish']);
}
if (isset($_GET['prod_add_obj_wish'])) {
    $prods_obj_id_wish=explode(',', $_GET['prod_add_obj_wish']);
}
$prod_add_qtd_wish=1;


if (isset($_GET['prod_add_wish']) && is_array($prods_id_wish) && !empty($prods_id_wish) && is_array($prods_obj_id_wish) && !empty($prods_obj_id_wish)) {

    // echo $n_enc."<br>";

    for ($key=0; $key < migration_count($prods_id_wish); $key++) {
        $prod_id_wish=$prods_id_wish[$key];
        // echo $prod_id_wish.'<br>';
        $prod_obj_id_wish=$prods_obj_id_wish[$key];
        // echo $prod_obj_id_wish.'<br>';
        $verifica=verifica_stock($prod_id_wish); // se for um produto, vamos ver se tem stock
        if ($verifica == 1) {
            // echo $verifica.'<br>';
            $i=1;
            $found=0;
            while ($i <= $n_enc && $found == 0) {
                if ($shop[$i][1] == $prod_id_wish && $shop[$i][5] == $prod_obj_id_wish) {
                    $found=$i;
                }
                $i++;
            }
            // echo $found.'<br>';
            if (!$found) {
                $n_enc++; // mais uma linha de encomenda
                $shop[$n_enc][1]=$prod_id_wish; //codigo do produto
                $shop[$n_enc][2]=$prod_add_qtd_wish; //quantidade do produto por defeito
                $shop[$n_enc][3]=1; // tipo de produto ( 1=produtos 2=Club)
                $shop[$n_enc][4]=$d; // chave seguranca
                $shop[$n_enc][5]=$prod_obj_id_wish; // chave seguranca
            } else {
                $shop[$found][1]=$prod_id_wish; //codigo do produto
                $shop[$found][2] += $prod_add_qtd_wish; //quantidade do produto por defeito
                $shop[$found][3]=1; // tipo de produto ( 1=produtos 2=Club)
                $shop[$found][4]=$d; // chave seguranca
                $shop[$found][5]=$prod_obj_id_wish; // chave seguranca
            }
        }
    }
}
if (isset($_GET['prod_add_repetir'])) {
    $prods_id_repetir=explode(',', $_GET['prod_add_repetir']);
}
if (isset($_GET['prod_add_obj_repetir'])) {
    $prods_obj_id_repetir=explode(',', $_GET['prod_add_obj_repetir']);
}
if (isset($_GET['prod_add_qtd_repetir'])) {
    $prods_add_qtd_repetir=explode(',', $_GET['prod_add_qtd_repetir']);
} else {
    $prods_add_qtd_repetir=1;
}


if (isset($_GET['prod_add_repetir']) && is_array($prods_id_repetir) && !empty($prods_id_repetir) && is_array($prods_obj_id_repetir) && !empty($prods_obj_id_repetir)) {
    for ($key=0; $key < migration_count($prods_id_repetir); $key++) {
        $prod_id_repetir=$prods_id_repetir[$key];
        $prod_obj_id_repetir=$prods_obj_id_repetir[$key];
        if (is_array($prods_add_qtd_repetir)) {
            $prod_add_qtd_repetir=$prods_add_qtd_repetir[$key];
        }
        if ($prod_add_qtd_repetir <= 0) {
            $prod_add_qtd_repetir=1;
        }
        $verifica=verifica_stock($prod_id_repetir); // se for um produto, vamos ver se tem stock
        if ($verifica == 1) {
            $i=1;
            $found=0;
            while ($i <= $n_enc && $found == 0) {
                if ($shop[$i][1] == $prod_id_repetir && $shop[$i][5] == $prod_obj_id_repetir) {
                    $found=$i;
                }
                $i++;
            }
            if (!$found) {
                $n_enc++; // mais uma linha de encomenda
                $shop[$n_enc][1]=$prod_id_repetir; //codigo do produto
                $shop[$n_enc][2]=$prod_add_qtd_repetir; //quantidade do produto por defeito
                $shop[$n_enc][3]=1; // tipo de produto ( 1=produtos 2=Club)
                $shop[$n_enc][4]=$d; // chave seguranca
                $shop[$n_enc][5]=$prod_obj_id_repetir; // chave seguranca
            } else {
                $shop[$found][1]=$prod_id_repetir; //codigo do produto
                $shop[$found][2] += $prod_add_qtd_repetir; //quantidade do produto por defeito
                $shop[$found][3]=1; // tipo de produto ( 1=produtos 2=Club)
                $shop[$found][4]=$d; // chave seguranca
                $shop[$found][5]=$prod_obj_id_repetir; // chave seguranca
            }
            global $cli_id;
            if ($cli_id > 0) {
                insertProdutosCarrinhoTemporario($cli_id, $prod_id_repetir, $prod_add_qtd_repetir);
            }
        }
    }
}
if ($GLOBALS['module_voucher'] == 1) {
    function verifica_voucher($code, $vec_vouchers)
    {

        global $DB_host,$DB_user,$DB_pass, $DB_name, $log2;
        $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
        $rs=new Dataobj;
        $rs2=new Dataobj;
        $erro='';
        $sql="SELECT * FROM vouchers WHERE voucher_code='" . $code . "' AND (curdate() BETWEEN voucher_dataini AND voucher_datafim)";

        $rs->db_open($db_link, $DB_name, $sql);
        if (!$rs->EOF()) // Existe o codigo de desconto disponivel
        {
            $voucher_id=$rs->db_data["voucher_id"];
            $voucher_title=$rs->db_data["voucher_title"];
            $voucher_type=$rs->db_data["voucher_type"];
            $voucher_dataini=$rs->db_data["voucher_dataini"];
            $voucher_datafim=$rs->db_data["voucher_datafim"];
            $voucher_usage=$rs->db_data["voucher_usage"];
            $voucher_code=$rs->db_data["voucher_code"];
            $voucher_prod_id=$rs->db_data["voucher_prod_id"];
            $voucher_discount=$rs->db_data["voucher_discount"];
            $voucher_cliente_id=$rs->db_data["voucher_cliente_id"];
            $voucher_partner_profit=$rs->db_data["voucher_partner_profit"];
            $voucher_acumulavel=$rs->db_data["voucher_acumulavel"];


            if ($voucher_type == 0) // Order Discount
            {
                if ($voucher_usage == 0) // Pode ser usado sempre dentro de datas
                {

                } elseif ($voucher_usage == 1) // Pode ser usado uma unica vez
                {

                    $sql="SELECT * FROM encomendas_produtos WHERE voucher_id='" . $voucher_id . "'";
                    $rs2->db_open($db_link, $DB_name, $sql);
                    if (!$rs2->EOF()) {
                        $erro=getLinguas('key_codigo_usado',$GLOBALS['site_lang']);
                    }
                }
            } elseif ($voucher_type == 1) // Product Offer
            {
                if ($voucher_usage == 0) // Pode ser usado sempre dentro de datas
                {

                } elseif ($voucher_usage == 1) // Pode ser usado uma unica vez
                {
                    $sql="SELECT * FROM encomendas_produtos WHERE voucher_id='" . $voucher_id . "'";
                    $rs2->db_open($db_link, $DB_name, $sql);
                    if (!$rs2->EOF()) {
                        $erro=getLinguas('key_codigo_usado',$GLOBALS['site_lang']);
                    }
                }
            } elseif ($voucher_type == 2) // Partner Offer
            {
                if ($voucher_usage == 0) // Pode ser usado sempre dentro de datas e se o cliente não for o parceiro
                {
                    if ($voucher_cliente_id == $GLOBALS['cli_id']) {
                        $erro=getLinguas('key_codigo_invalido_parceiro',$GLOBALS['site_lang']);
                    }
                } elseif ($voucher_usage == 1) // Pode ser usado uma unica vez
                {
                    $sql="SELECT * FROM encomendas_produtos WHERE voucher_id='" . $voucher_id . "'";
                    $rs2->db_open($db_link, $DB_name, $sql);
                    if (!$rs2->EOF()) {
                        $erro=getLinguas('key_codigo_usado',$GLOBALS['site_lang']);
                    } else {
                        if ($voucher_cliente_id == $GLOBALS['cli_id']) {
                            $erro=getLinguas('key_codigo_invalido_parceiro',$GLOBALS['site_lang']);
                        }
                    }
                }
            } elseif ($voucher_type == 3) // Cliente Offer
            {
                if ($voucher_usage == 0) // Pode ser usado sempre dentro de datas e se o cliente não for o parceiro
                {

                } elseif ($voucher_usage == 1) // Pode ser usado uma unica vez
                {
                    $sql="SELECT * FROM encomendas_produtos WHERE voucher_id='" . $voucher_id . "'";
                    $rs2->db_open($db_link, $DB_name, $sql);
                    if (!$rs2->EOF()) {
                        $erro=getLinguas('key_codigo_usado',$GLOBALS['site_lang']);
                    }
                }
            }

            //validacao acumulavel
            if ($voucher_acumulavel == 0) {
                //verificar se já tem algum acumulavel
                for ($i=1; $i <= migration_count($vec_vouchers); $i++) {
                    $codigo=$vec_vouchers[$i][1];

                    if ($codigo != "") {

                        $sql="SELECT * FROM vouchers WHERE voucher_code='" . $codigo . "'";
                        $rs2->db_open($db_link, $DB_name, $sql);
                        if (!$rs2->EOF()) {
                            $codx=$rs2->db_data['voucher_acumulavel'];
                            if ($codx == 0) {
                                $erro="Não é possível adicionar vouchers não acumuláveis com outros não acumuláveis!";
                                break;
                            }
                        }
                    }
                }

            }


            return array('tipo_voucher' => $voucher_type, 'discount_perc' => $voucher_discount, 'erro' => $erro);
        } else {
            return array('erro' => getLinguas('key_codigo_inexistente',$GLOBALS['site_lang']));
        }
        $rs->db_close();

    }

    function get_voucher_info($code, $tipo=0)
    {
        global $DB_host,$DB_user,$DB_pass, $DB_name, $log2;
        $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
        $rs=new Dataobj;
        $rs2=new Dataobj;
        $erro='';
        if ($tipo == 1) {
            $sql="SELECT * FROM vouchers WHERE voucher_id='" . $code . "'";
        } else {
            $sql="SELECT * FROM vouchers WHERE voucher_code='" . $code . "'";
        }
        $rs->db_open($db_link, $DB_name, $sql);
        if (!$rs->EOF()) // Existe o codigo de desconto disponivel
        {
            $voucher_id=$rs->db_data["voucher_id"];
            $voucher_title=$rs->db_data["voucher_title"];
            $voucher_type=$rs->db_data["voucher_type"];
            $voucher_dataini=$rs->db_data["voucher_dataini"];
            $voucher_datafim=$rs->db_data["voucher_datafim"];
            $voucher_usage=$rs->db_data["voucher_usage"];
            $voucher_code=$rs->db_data["voucher_code"];
            $voucher_prod_id=$rs->db_data["voucher_prod_id"];
            $voucher_discount=$rs->db_data["voucher_discount"];
            $voucher_cliente_id=$rs->db_data["voucher_cliente_id"];
            $voucher_partner_profit=$rs->db_data["voucher_partner_profit"];

            return array('voucher_id' => $voucher_id, 'voucher_title' => $voucher_title, 'voucher_type' => $voucher_type, 'voucher_dataini' => $voucher_dataini, 'voucher_datafim' => $voucher_datafim, 'voucher_usage' => $voucher_usage, 'voucher_code' => $voucher_code, 'voucher_prod_id' => $voucher_prod_id, 'voucher_discount' => $voucher_discount, 'voucher_cliente_id' => $voucher_cliente_id, 'voucher_partner_profit' => $voucher_partner_profit,);
        }

        return;
        $rs->db_close();

    }

    if (isset($_GET['voucher_add']) && $voucher_code != '') {
        $verifica=verifica_voucher($voucher_code, $voucher);

        if ($verifica['erro'] == '') {
            $i=1;
            $found=0;

            while ($i <= $n_voucher && $found == 0) {
                if ($voucher[$i][1] == $voucher_code) {
                    $found=$i;
                }
                $i++;
            }
            if (!$found) {
                $n_voucher++; // mais uma linha de encomenda
                $voucher[$n_voucher][1]=$voucher_code; //codigo do produto
                $voucher[$n_voucher][2]=1; //quantidade do voucher por defeito
                $voucher[$n_voucher][3]=$verifica['tipo_voucher']; // tipo de voucher
                $voucher[$n_voucher][4]=$d; // chave seguranca
            } else {
                $erro=getLinguas('key_carrinho_voucher',$GLOBALS['site_lang']);
            }
        } else {
            $erro=$verifica['erro']; //getLinguas('key_carrinho_voucher2',$GLOBALS['site_lang']);
        }
    }
}


if (isset($_GET['reset']) && $_GET['reset'] == 1) {
    unset($_SESSION['ss_shop']);
    unset($_SESSION['ss_n_enc']);
    $shop=array();
    $n_enc=0;

    if ($GLOBALS['module_voucher'] == 1) {
        unset($_SESSION['ss_voucher']);
        unset($_SESSION['ss_n_voucher']);
        $voucher=array();
        $n_voucher=0;
    }
} elseif (isset($_GET['del']) && $_GET['del'] > 0) {
    $i=1;
    $found=0;
    while ($i <= $n_enc && $found == 0) {
        if ($shop[$i][4] == $_GET['del']) {
            $found=$i;
        }
        $i++;
    }
    if ($found) {
        RemLinhaEnc($found);
        global $cli_id;
        if ($cli_id > 0) {
            deleteProdutosCarrinhoTemporario($cli_id, $prod_id);
        }
    }
} elseif (isset($_GET['delvoucher']) && $_GET['delvoucher'] > 0) {
    if ($GLOBALS['module_voucher'] == 1) {
        $i=1;
        $found=0;
        while ($i <= $n_voucher && $found == 0) {
            if ($voucher[$i][4] == $_GET['delvoucher']) {
                $found=$i;
            }
            $i++;
        }
        if ($found) {
            RemLinhaVoucher($found);
        }
    }
}
$_SESSION['ss_shop']=$shop;
$_SESSION['ss_n_enc']=$n_enc;

if ($GLOBALS['module_voucher'] == 1) {
    $_SESSION['ss_voucher']=$voucher;
    $_SESSION['ss_n_voucher']=$n_voucher;
}

if (isset($_GET['prod_add'])) { exit;}

function estado_encomenda($estado_id=0, $lingua='')
{

	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);

	if($estado_id == 0 || $estado_id=='') $estado_id=1;
	$return = array();
	$rs2=new DataObj;
	$sql='SELECT ee.Cor, ee.Ordem, ee.Email, eel.Cabecalho, eel.Cabecalho2, eel.Texto FROM encomendas_estados ee INNER JOIN encomendas_estados_lang eel ON eel.ID_PAI=ee.ID WHERE ee.ID='.$estado_id.' AND eel.Lang="'.$lingua.'"';
	// echo $sql;
	$rs2->db_open($db_link,$DB_name,$sql);
	if(!$rs2->EOF())
	{
		while(!$rs2->EOF())
		{
			$Cabecalho=$rs2->db_data['Cabecalho'];
			$Cabecalho2=$rs2->db_data['Cabecalho2'];
			$Ordem=$rs2->db_data['Ordem'];
			$Texto=$rs2->db_data['Texto'];
			$Email=$rs2->db_data['Email'];
			$Cor=str_replace('#', '', $rs2->db_data['Cor']);

			$return=array('nivel' => $Ordem, 'titulo' => $Cabecalho, 'titulo2' => $Cabecalho2, 'texto' => $Texto, 'cor' => $Cor, 'envia_mail' => $Email);

			$rs2->db_next();
		}
	}
	$rs2->db_close();

	return $return;
}
function estados_encomenda($estado_ids=array(), $lingua='')
{

	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);

	$estado_id='';
	for($a=0; $a<migration_count($estado_ids); $a++)
	{
		if($a==0) $estado_id .= 'ee.Ordem="'.$estado_ids[$a].'"';
		else $estado_id .= ' OR ee.Ordem="'.$estado_ids[$a].'"';
	}

	$rs2=new DataObj;
	$sql='SELECT ee.ID, ee.Cor, ee.Ordem, eel.Cabecalho, eel.Texto FROM encomendas_estados ee INNER JOIN encomendas_estados_lang eel ON eel.ID_PAI=ee.ID WHERE ('.$estado_id.') AND eel.Lang="'.$lingua.'" ORDER BY  ee.Ordem asc';
	// echo $sql;
	$rs2->db_open($db_link,$DB_name,$sql);
	if(!$rs2->EOF())
	{
		while(!$rs2->EOF())
		{
			$ID=$rs2->db_data['ID'];
			$Cabecalho=$rs2->db_data['Cabecalho'];
			$Ordem=$rs2->db_data['Ordem'];
			$Texto=$rs2->db_data['Texto'];
			$Cor=str_replace('#', '', $rs2->db_data['Cor']);

			$return[]=array('estado_id' => $ID, 'nivel' => $Ordem, 'titulo' => $Cabecalho, 'texto' => $Texto, 'cor' => $Cor);

			$rs2->db_next();
		}
	}
	$rs2->db_close();

	return $return;
}
function getNomeMetodoPagamentoTipo($id)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_http_url,$site_lang;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs2=new DataObj;
	$Tipo=0;
	$sql="SELECT Tipo FROM metodos_pagamento mp WHERE mp.ID=$id";
	$db_res=$rs2->db_open($db_link,$DB_name,$sql);
	if(!$rs2->EOF()) $Tipo=$rs2->db_data['Tipo'];
	$rs2->db_close();

	return $Tipo;
}
function verifica_stock($prod_id=0)
{

	// if (defined('CARRINHO_CONF')) $carrinho_conf=unserialize(CARRINHO_CONF); else $carrinho_conf=array();

	// PERMITE FAZER ENCOMENDA DE TODOS OS PRODUTO COM E SEM STOCK
	if((isset($GLOBALS['carrinho_conf']) && $GLOBALS['carrinho_conf']['tem_enc_sem_stock'] == 1))
	{
		$deixa=1;
	}
	else
	{

		$deixa=0;
		global $DB_host,$DB_user,$DB_pass, $DB_name, $site_http_url;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$rs=new DataObj;

		$sql="
				SELECT
					po.obj_stock, p.encomenda_sem_stock
				FROM
					products_objs po
					INNER JOIN products p ON p.ID=po.obj_type_id
				WHERE
					po.obj_type_id=" . $prod_id;
		$rs->db_open($db_link, $DB_name, $sql);
		if (!$rs->EOF())
		{
			$stock=$rs->db_data['obj_stock'];
			$encomenda_sem_stock=$rs->db_data['encomenda_sem_stock'];
		} else {
			$stock=0;
		}

		$rs->db_close();

		if ($stock > 0 || $encomenda_sem_stock == 1)
		{
			$deixa=1;
		}
	}

	return $deixa;
}

function verifica_qtd($prod_id=0, $qtd_cli=0)
{
    $deixa=0;
    global $DB_host,$DB_user,$DB_pass, $DB_name, $site_http_url;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new DataObj;

    $sql="SELECT obj_qtdmin FROM products_objs WHERE obj_type_id=" . $prod_id;
    $rs->db_open($db_link, $DB_name, $sql);
    $qtd=0;
    if (!$rs->EOF()) {
        $qtd=$rs->db_data['obj_qtdmin'];
    }
    $rs->db_close();

    if ($qtd > 0 && $qtd_cli < 0) {
        $deixa=-$qtd;
    } elseif ($qtd > 0) {
        $deixa=$qtd;
    } else {
        $deixa=$qtd_cli;
    }

    return number_format($deixa, 0);
}

function carrinho_small()
{
    global $n_enc, $enc, $shop;
    if ($n_enc > 0) {
        $i=1;
        $found=0;
        $portes_pagar=0;
        echo '<script>
    		function alteraQuantidade(id){
    			var valor=$("#quantidade"+id).val();
    			$("#actualizar"+id).attr("href", "' . seo('pages.php?page_id=' . $GLOBALS['cart_page_id']) . '?num="+id+"&qtd="+valor)
    		}
    	</script>
		<h1>' . getLinguas('key_carrinho1',$GLOBALS['site_lang']) . '</h1>
		<table border="0" width="100%" cellspacing="0" cellpadding="0" id="cartContentsDisplay">
		<tr class="tableHeading">
	        <th scope="col" width="100" id="cartImageHeading">' . getLinguas('key_imagem1',$GLOBALS['site_lang']) . '</th>
	        <th scope="col" width="290" id="cartProductNameHeading">' . getLinguas('key_nome',$GLOBALS['site_lang']) . '</th>
	      	 <th scope="col" width="290" id="cartProductUpdateHeading">' . getLinguas('key_quantidade',$GLOBALS['site_lang']) . '</th>
		    <th scope="col"  width="90" id="cartProductPriceHeading">' . getLinguas('key_preco',$GLOBALS['site_lang']) . '</th>
      	</tr>';
        $total=0;
        while ($i <= $n_enc && $found == 0) {
            $Preco=0;
            $Nome='';
            $total_desconto=0;
            $portes=0;
            $prod_id=$shop[$i][1];
            $qtd=$shop[$i][2];
            $tipo=$shop[$i][3];
            $chave=$shop[$i][4];
            $prod_obj=$shop[$i][5];
            $opcoes=$shop[$i][6];
            $opcoes_id=0;
            $opcoes_id=(isset($shop[$i][7]) ? $shop[$i][7] : 0);
			$garantia_id=0; $garantia_id=$shop[$i][8];

            $info=get_produtc_info($prod_id);
            if ($opcoes_id > 0) {
                $info['prod_precos']=get_produtc_price_combo($prod_id, $opcoes_id);
            }

            $total += ($info['prod_precos']['PVP'] * $qtd);
            if ($i % 2 == 0) {
                $class='even';
            } else {
                $class='odd';
            }
            echo '<tr class="' . $class . '">
		 		<td class="cartImage">
		 			<a href="' . seo('pages.php?page_id=' . $GLOBALS['products_page_id'] . '&prod_id=' . $prod_id, $prod_id, 2) . '">
		 				<img src="' . $info['prd_imgm'] . '" alt="">
		 			</a>
		 		</td>
		 		<td class="cartProductName">
		 			<a href="' . seo('pages.php?page_id=' . $GLOBALS['products_page_id'] . '&prod_id=' . $prod_id, $prod_id, 2) . '">' . ((isset($opcoes) && $opcoes != '') ? $info['prod_nome'] . ', ' . $opcoes : $info['prod_nome']) . '</a>
		 		</td>
		 		<td class="cartProductUpdate">
		 			<div class="cartQty">
		 				<input style="float:left;margin-right:10px;" type="text" name="cart_quantity[]" id="quantidade' . $i . '" value="' . $qtd . '" onkeyup="alteraQuantidade(' . $i . ')" size="2" >
		 				<input type="hidden" name="products_id[]" value="' . $prod_id . '">
		 			</div>
		 			<div class="cartBtn">
		 				<a style="float:left;" id="actualizar' . $i . '" href="' . seo('pages.php?page_id=' . $GLOBALS['cart_page_id']) . '?num=' . $i . '&qtd=' . ($qtd - 1) . '" class="ui-button">
							<span class="ui-icon ui-icon-actualizar"></span>
							<span style="position: relative;top: -1px;right: 5px;" class="ui-button-text">' . getLinguas('key_atualizar',$GLOBALS['site_lang']) . '</span>
						</a>
		 				<span style="position:relative; top:5px;" class="cartortext">or</span>
		 				<a style="position:relative; top:5px;" href="' . seo('pages.php?page_id=' . $GLOBALS['cart_page_id']) . '?del=' . $chave . '">remover</a>
		 			</div>
		 		</td>
		 		<td class="cartProductPrice" align="center">' . numberformat($info['prod_precos']['PVP'] * $qtd) . '</td>
		 	</tr>';
            $i++;
        }
        echo '</table>
		<div class="cartTotal">
			<div class="subTotalText">Sub-Total:</div>
			<div class="subTotalPrice">' . numberformat($total) . '</div>
		</div>
		<div class="c"></div>
		<a style="float:right;margin-bottom:15px; width:230px;" onclick="window.open(\'' . seo('pages.php?page_id=' . $GLOBALS['cart_purchage_id']) . '\',\'_self\')" class="ui-button">
			<span class="ui-icon ui-icon-triangle"></span>
			<span class="ui-button-text">' . getLinguas('key_finalizar_encomenda',$GLOBALS['site_lang']) . '</span>
		</a>';
    } else {
        show_alerta('Carrinho vazio!', 'erro');
    }
}

function show_wishlist()
{
    echo '<div class="button"><a title="'.getLinguas('key_wishlist_hover',$GLOBALS['site_lang']).'" href="' . seo('pages.php?page_id=' . $GLOBALS['registo_page_id']) . '?show_wishlist=1">'.getLinguas('key_wishlist',$GLOBALS['site_lang']).'</a></div>';
}

function show_wishlist_minhaconta()
{
    if ($dados=cliente_logado()) {
        echo '<div class="button2"><a title="' . getLinguas('key_logout',$GLOBALS['site_lang']) . '" href="' . seo('pages.php?page_id=' . $GLOBALS['minhaconta_page_id']) . '?logout=1">'.getLinguas('key_logout',$GLOBALS['site_lang']).'</a></div>';
        echo '<div class="button2"><span class="pipe">|</span></div>';
        echo '<div class="button2"><a title="' . getLinguas('key_shop_subtitle',$GLOBALS['site_lang']) . '" href="' . seo('pages.php?page_id=' . $GLOBALS['minhaconta_page_id']) . '?sumario=1">'.getLinguas('key_minha_conta',$GLOBALS['site_lang']).'</a></div>';
    } else {
        echo '<div class="button2"><span class="pipe">|</span></div>';
        echo '<div class="button2"><a title="' . getLinguas('key_shop_subtitle',$GLOBALS['site_lang']) . '" href="' . seo('pages.php?page_id=' . $GLOBALS['registo_page_id']) . '?registo=1">'.getLinguas('key_minha_conta',$GLOBALS['site_lang']).'</a></div>';
    }
}

function carrinho_small2()
{

        echo '<div class="cart-bonus">';
        echo '<div class="cartitems" onclick="$(\'#listProdsCart\').toggle();$(\'#listProdsCart2\').hide();">';
		echo '<div class="title">'.getLinguas('key_carrinho_compras').'</div>';
        echo '<div class="floatl">';

        echo '<div class="itens">';
		echo carrinho_small3('qtd');
		echo ' item(s)</div>';
        echo '<div class="itensvalue">';
        echo carrinho_small3('valor');
        echo ' <i class="fa fa-angle-down" aria-hidden="true"></i></div>';
        echo '</div>';
        echo '<div class="clear"></div>';
        echo '</div>';

        carrinho_small_visualiza();
        echo '</div>';

		echo '<div class="cart-bonus2" id="cart-bonus2" style="'.($GLOBALS['n_enc_reparacoes'] > 0 ? 'display:block' : 'display:none').'">';
        echo '<div class="cartitems2" onclick="$(\'#listProdsCart2\').toggle();$(\'#listProdsCart\').hide();">';
        echo '<div class="floatl2">';
        echo '<div class="itens2">Itens (';
        echo carrinho_small3_reparacoes('qtd');
        echo ') <img border="0" alt="" src="layout/' . PROJETO . '/images/search_arrow_grey.png" /></div>';
        echo '<div class="itensvalue2">';
        echo carrinho_small3_reparacoes('valor');
        echo '</div>';
        echo '</div>';
        echo '</div>';

        carrinho_small_visualiza_reparacoes();
        echo '</div>';

}


function carrinho_small3($tipo='qtd')
{
    global $shop, $site_http_url, $registo_page_id, $cart_purchage_id, $site_lang, $key_minishop_products, $key_minishop_product, $key_minishop_hover, $key_wishlist_hover, $key_minishop_hover2;

    if ($GLOBALS['n_enc'] > 0) {
        $total=0;
        if ($tipo == 'qtd') {
            $qtd=0;
            for ($p=1; $p <= migration_count($shop); $p++) {
                $qtd += $shop[$p][2];
            }
            //echo $GLOBALS['n_enc'];
            echo '<span class="itensnum">'.$qtd.'</span>';
        } elseif ($tipo == 'valor') {
            $i=1;
            $found=0;
            $portes_pagar=0;
            while ($i <= $GLOBALS['n_enc'] && $found == 0) {
                $prod_id=$shop[$i][1];
                $qtd=$shop[$i][2];
                $opcoes=$shop[$i][6];
                $opcoes_id=0;
                $opcoes_id=(isset($shop[$i][7]) ? $shop[$i][7] : 0);
				$garantia_id=0; $garantia_id=$shop[$i][8];

                $info=get_produtc_info($prod_id);
                if ($opcoes_id > 0) {
                    $info['prod_precos']=get_produtc_price_combo($prod_id, $opcoes_id);
                }
                $total += ($info['prod_precos']['PVP'] * $qtd);
                $i++;
            }

            echo numberformat($total);
        } elseif ($tipo == 'bonus') {
            $i=1;
            $found=0;
            $portes_pagar=0;
            while ($i <= $GLOBALS['n_enc'] && $found == 0) {
                $prod_id=$shop[$i][1];
                $info=show_prod_points($prod_id);
                $total += $info;
                $i++;
            }

            echo numberformat($total);
        }
    } else {
        if ($tipo == 'qtd') {
            echo '<span class="itensnum">0</span>';
        } elseif ($tipo == 'valor') {
            echo numberformat(0);
        } elseif ($tipo == 'bonus') {
            echo numberformat(0);
        }
    }
}


function carrinho_small3_return($tipo='qtd')
{
    global $shop, $site_http_url, $registo_page_id, $cart_purchage_id, $site_lang, $key_minishop_products, $key_minishop_product, $key_minishop_hover, $key_wishlist_hover, $key_minishop_hover2;
	$return='';
    if ($GLOBALS['n_enc'] > 0) {
        $total=0;
        if ($tipo == 'qtd') {
            $qtd=0;
            for ($p=1; $p <= migration_count($shop); $p++) {
                $qtd += $shop[$p][2];
            }
            $return .= '<span class="itensnum">'.$qtd.'</span>';
        } elseif ($tipo == 'valor') {
            $i=1;
            $found=0;
            $portes_pagar=0;
            while ($i <= $GLOBALS['n_enc'] && $found == 0) {
                $prod_id=$shop[$i][1];
                $qtd=$shop[$i][2];
                $opcoes=$shop[$i][6];
                $opcoes_id=0;
                $opcoes_id=(isset($shop[$i][7]) ? $shop[$i][7] : 0);
				$garantia_id=0; $garantia_id=$shop[$i][8];

                $info=get_produtc_info($prod_id);
                if ($opcoes_id > 0) {
                    $info['prod_precos']=get_produtc_price_combo($prod_id, $opcoes_id);
                }
                $total += ($info['prod_precos']['PVP'] * $qtd);
                $i++;
            }

            $return .=  numberformat($total);
        } elseif ($tipo == 'bonus') {
            $i=1;
            $found=0;
            $portes_pagar=0;
            while ($i <= $GLOBALS['n_enc'] && $found == 0) {
                $prod_id=$shop[$i][1];
                $info=show_prod_points($prod_id);
                $total += $info;
                $i++;
            }

            $return .=  numberformat($total);
        }
    } else {
        if ($tipo == 'qtd') {
            $return .=  '<span class="itensnum">0</span>';
        } elseif ($tipo == 'valor') {
            $return .=  numberformat(0);
        } elseif ($tipo == 'bonus') {
            $return .=  numberformat(0);
        }
    }

	return $return;
}



function carrinho_small_visualiza($hide=0)
{

    if($hide == 0)   echo '<div id="listProdsCart">';


    global $n_enc, $enc, $shop;
    if ($n_enc > 0) {
        $i=1;
        $found=0;
        $portes_pagar=0;
        $total=0;
        while ($i <= $n_enc && $found == 0) {
            $Preco=0;
            $Nome='';
            $total_desconto=0;
            $portes=0;
            $prod_id=$shop[$i][1];
            $qtd=$shop[$i][2];
            $tipo=$shop[$i][3];
            $chave=$shop[$i][4];
            $prod_obj=$shop[$i][5];
            $opcoes=$shop[$i][6];
            $opcoes_id=0;
            $opcoes_id=(isset($shop[$i][7]) ? $shop[$i][7] : 0);
			$garantia_id=0; $garantia_id=$shop[$i][8];

            $info=get_produtc_info($prod_id);
            if ($opcoes_id > 0) {
                $info['prod_precos']=get_produtc_price_combo($prod_id, $opcoes_id);
            }

            $total += ($info['prod_precos']['PVP'] * $qtd);

            if ($i > 2) echo '<div class="prod-popup prod-popup-hide" style="display:none">';
            else echo '<div class="prod-popup"><a href="' . seo('pages.php?page_id=' . $GLOBALS['products_page_id'] . '&prod_id=' . $info['prod_id'], $info['prod_id'], 2) . '">';
            echo '<div class="wp-side-image">
				<div class="image"><img src="' . $info['prd_imgm_cart'] . '" alt="' . $info['prod_nome'] . '" '.(substr_count($info['prd_imgm_cart'], 'no_photo_cart.png') ? 'style="height:68px"' : '' ).'></div>
			</div>';
            echo '<div class="wp-side-text">
				<div class="prod-name">' . $info['prod_nome'] . '</div>
				<div class="prod-price">' . $qtd . ' x ' . numberformat($info['prod_precos']['PVP'] * $qtd) . '</div>
				<div class="c"></div>
			</div></a>
			<a style="position:absolute; top:5px;right:0;" href="' . seo('pages.php?page_id=' . $GLOBALS['cart_purchage_id']) . '?del=' . $chave . '"><img src="layout/' . PROJETO . '/images/icon-remover-popup-produtos.png" alt="remover" /></a>
			<div class="c"></div></div>';

            $i++;
        }
        echo '<div class="wp-buttons">
				<div class="button3" style="margin-right:5px" onclick="$(\'.prod-popup-hide\').toggle();">' . getLinguas('key_sumarioconta_vertudo',$GLOBALS['site_lang']) . '</div>&nbsp;<div class="button3" onclick="javascript:window.open(\'' . seo("pages.php?page_id=" . $GLOBALS['cart_purchage_id']) . '\',\'_top\')">' . getLinguas('key_finalizar_encomenda',$GLOBALS['site_lang']) . '</div>
				<div class="c"></div>
			</div>';
    } else {
        echo '<div class="cart-visual" style="text-align:center">' . getLinguas('key_carrinho_vazio',$GLOBALS['site_lang']) . '</div>';
    }

     if($hide == 0)  echo '</div>';
}

function carrinho_small_visualiza_reparacoes($hide=0)
{

    if($hide == 0) echo '<div id="listProdsCart2">';


    global $n_enc_reparacoes, $enc_reparacoes, $shop_reparacoes;
    if ($n_enc_reparacoes > 0) {
        $i=1;
        $found=0;
        $portes_pagar=0;
        $total=0;
        while ($i <= $n_enc_reparacoes && $found == 0) {
            $Preco=0;
            $Nome='';
            $total_desconto=0;
            $portes=0;
            $prod_id=$shop_reparacoes[$i][1];
            $qtd=$shop_reparacoes[$i][2];
            $tipo=$shop_reparacoes[$i][3];
            $chave=$shop_reparacoes[$i][4];
            $prod_obj=$shop_reparacoes[$i][5];
            $opcoes=$shop_reparacoes[$i][6];
            $opcoes_id=0;
            $opcoes_id=$shop_reparacoes[$i][7];

            $info=get_produtc_info($prod_id);
            if ($opcoes_id > 0) {
                $info['prod_precos']=get_produtc_price_combo($prod_id, $opcoes_id);
            }

            $total += ($info['prod_precos']['PVP'] * $qtd);

            if ($i > 2) echo '<div class="prod-popup prod-popup-hide" style="display:none">';
            else echo '<div class="prod-popup"><a href="' . seo('pages.php?page_id=' . $GLOBALS['products_page_id'] . '&prod_id=' . $info['prod_id'], $info['prod_id'], 2) . '">';
            echo '<div class="wp-side-image">
				<div class="image"><img src="' . $info['prd_imgm_cart'] . '" alt="' . $info['prod_nome'] . '" '.(substr_count($info['prd_imgm_cart'], 'no_photo_cart.png') ? 'style="height:68px"' : '' ).'></div>
			</div>';
            echo '<div class="wp-side-text">
				<div class="prod-name">' . $info['prod_nome'] . '</div>
				<div class="prod-price">' . $qtd . ' x ' . numberformat($info['prod_precos']['PVP'] * $qtd) . '</div>
				<div class="c"></div>
			</div></a>
			<a style="position:absolute; top:5px;right:0;" href="' . seo('pages.php?page_id=' . $GLOBALS['cart_reparacoes_purchage_id']) . '?del_reparacoes=' . $chave . '"><img src="layout/' . PROJETO . '/images/icon-remover-popup-produtos.png" alt="remover" /></a>
			<div class="c"></div></div>';

            $i++;
        }
        echo '<div class="wp-buttons">
				<div class="button3" style="margin-right:5px" onclick="$(\'.prod-popup-hide\').toggle();">' . getLinguas('key_sumarioconta_vertudo',$GLOBALS['site_lang']) . '</div>&nbsp;<div class="button3" onclick="javascript:window.open(\'' . seo("pages.php?page_id=" . $GLOBALS['cart_reparacoes_purchage_id']) . '\',\'_top\')">' . getLinguas('key_finalizar_encomenda',$GLOBALS['site_lang']) . '</div>
				<div class="c"></div>
			</div>';
    } else {
        echo '<div class="cart-visual" style="text-align:center">' . getLinguas('key_carrinho_vazio',$GLOBALS['site_lang']) . '</div>';
    }

    if($hide == 0)echo '</div>';
}

function carrinho_small_modify()
{
    global $n_enc, $enc, $shop;


    if ($n_enc > 0) {
        $i=1;
        $found=0;
        $portes_pagar=0;
        echo '<div class="cart-top2">';
        $total=0;
        echo '<div class="titles"><div class="col1">&nbsp;</div><div class="col2">' . getLinguas('key_titulo',$GLOBALS['site_lang']) . '</div><div class="col3">' . getLinguas('key_qtd2',$GLOBALS['site_lang']) . '</div><div class="col4">' . getLinguas('key_preco',$GLOBALS['site_lang']) . '</div></div>';
        while ($i <= $n_enc && $found == 0) {
            $Preco=0;
            $Nome='';
            $total_desconto=0;
            $portes=0;
            $prod_id=$shop[$i][1];
            $qtd=$shop[$i][2];
            $tipo=$shop[$i][3];
            $chave=$shop[$i][4];
            $opcoes=$shop[$i][6];
            $opcoes_id=0;
             $opcoes_id=(isset($shop[$i][7]) ? $shop[$i][7] : 0);
			$garantia_id=0; $garantia_id=$shop[$i][8];

            $info=get_produtc_info($prod_id);
            $preco=get_produtc_price($prod_id, $prod_obj);
            if ($opcoes_id > 0) {
                $preco=get_produtc_price_combo($prod_id, $opcoes_id);
            }

            // $preco=get_produtc_price($prod_id, $prod_obj);
            $modelo=products_objs_info($prod_obj);
            $fam_id=get_pai($info['fam_id']);
            $fam_info=get_family_info($fam_id);
            $total += ($preco['PVP'] * $qtd);
            echo '<div class="titles2"><div class="col1">';
            echo '<div class="image">';
            echo '<img src="' . $info['prd_imgm'] . '" alt="" />';
            echo '</div>';
            echo '</div><div class="col2">';
            echo $fam_info['fam_nome'];
            echo '<br />';
            echo $info['prod_nome'] . '-' . $modelo;
            echo '</div>
			<div class="col3">
			<div class="ctr" onclick="window.open(\'' . seo('pages.php?page_id=' . $GLOBALS['cart_page_id']) . '?qtd=' . ($qtd - 1) . '&num=' . $i . '\',\'_self\')"><img src="' . $GLOBALS['site_http_url'] . 'layout/default/images/menos.png" /></div>
			<div class="qtd">' . $qtd . '</div>
			<div class="ctr" onclick="window.open(\'' . seo('pages.php?page_id=' . $GLOBALS['cart_page_id']) . '?qtd=' . ($qtd + 1) . '&num=' . $i . '\',\'_self\')"><img src="' . $GLOBALS['site_http_url'] . 'layout/default/images/mais.png" /></div>
			</div>
			<div class="col4">';
            echo numberformat($preco['PVP'] * $qtd);
            echo '</div>
			<div class="col5" style="cursor:pointer" onclick="window.open(\'' . seo('pages.php?page_id=' . $GLOBALS['cart_page_id']) . '?del=' . $chave . '\',\'_self\')"><img src="' . $GLOBALS['site_http_url'] . 'layout/default/images/del2.png" alt="" /></div>
			</div>';
            $i++;
        }
        echo '<div class="cart-totalx">' . getLinguas('key_total',$GLOBALS['site_lang']) . ' ' . numberformat($total) . '</div>';
        if ($n_enc > 0) {
            echo '<div class="cart-purchase"><div class="left" onclick="window.open(\'' . seo('pages.php?page_id=' . $GLOBALS['catalog_page_id'] . '&cat=' . $info['fam_id'], $info['fam_id'], 3) . '\',\'_self\')">&nbsp;&nbsp;&nbsp;&#60; ' . getLinguas('key_backtoproducts',$GLOBALS['site_lang']) . '</div><div class="right" onclick="$(\'#formx\').submit();"><img src="' . $GLOBALS['site_http_url'] . 'layout/default/images/bt_continuar_' . $GLOBALS['site_lang'] . '.png" /></div></div>';
        }
        echo '</div>';
    }
}

function array_flatten($array)
{

    $return=array();
    foreach ($array as $key => $value) {
        if (is_array($value)) {
            $return=array_merge($return, array_flatten($value));
        } else {
            $return[$key]=$value;
        }
    }

    return $return;

}

function carrinho_purchase()
{
    validaCarrinho();

    global $n_enc, $shop, $iva_default, $n_voucher, $voucher;

	$dados_cliente=cliente_logado();

	// echo 'n_enc:'.$n_enc;

    if (isset($_POST['finalizar']) && $_POST['finalizar'] == 1 && $n_enc > 0)  //&& is_array($dados_cliente)
	{
		$erros = '';
        $valido = TRUE;
        $rs_cliente = new Dataobj;
        $db_link = db_opendb_conection($GLOBALS['DB_host'], $GLOBALS['DB_user'], $GLOBALS['DB_pass']);
		$m_criarconta = 0;

		$fields = db_list_fields($GLOBALS['DB_name'], 'encomendas' ,$db_link);
		$columns = db_num_fields($fields);
		for($i=0; $i < $columns; $i++){ $field_array[] = db_field_name($fields,$i); }
		if(!migration_in_array('Dispositivo', $field_array))$res = Runquery($db_link, $GLOBALS['DB_name'], 'ALTER TABLE encomendas ADD Dispositivo varchar(255) NOT NULL');

		$fields = db_list_fields($GLOBALS['DB_name'], 'encomendas_produtos' ,$db_link);
		$columns = db_num_fields($fields);
		for($i=0; $i < $columns; $i++){ $field_array[] = db_field_name($fields,$i); }
		if(!migration_in_array('ID_Produto_Pai', $field_array))$res = Runquery($db_link, $GLOBALS['DB_name'], 'ALTER TABLE encomendas_produtos ADD ID_Produto_Pai INT(11) NOT NULL AFTER ID_Produto');

		if($dados_cliente) // EXISTE LOGIN, AS INFORMAÇÕES DE ENTREGA E FATURAÇÃO VEM DE SELECTBOXS
		{
			// dados de faturacao
			$m_end_faturacao=intval($_POST['m_end_faturacao']);
			if ($m_end_faturacao <= 0)
			{
				$valido=FALSE;
			}

			// dados de entrega
			$m_end_entrega=intval($_POST['m_end_entrega']);
			if ($m_end_entrega <= 0)
			{
				$valido=FALSE;
			}
		}
		else // NÃO EXISTE LOGIN AS INFORMAÇÕES DE ENTREGA E FATURAÇÃO VEM DE CAMPOS DE TEXTO PORQUE PODE-SE FAZER ENCOMENDAS SEM REGISTO
		{
			$m_nome 			= db_real_escape_string($_POST['m_nome']);
			if(empty($m_nome)){ $valido=false; }
$m_apelido 			= db_real_escape_string($_POST['m_apelido']);
			// if(empty($m_apelido)){$valido=false; }
			$m_email 			= db_real_escape_string($_POST['m_email']);
			if(empty($m_email) || !validEmail($m_email)){$valido=false; }

$m_contribuinte 	= db_real_escape_string($_POST['m_contribuinte']);
			 //if(empty($m_contribuinte)){$valido=false; }

            $m_pais 			= db_real_escape_string($_POST['m_pais']);
			if(empty($m_pais)){$valido=false; }
			$m_morada 			= db_real_escape_string($_POST['m_morada']);
			if(empty($m_morada)){$valido=false; }
			$m_cidade 			= db_real_escape_string($_POST['m_cidade']);
			if(empty($m_cidade)){$valido=false; }
			$m_codpos 			= db_real_escape_string($_POST['m_codigo_postal']);
			if(empty($m_codpos)){$valido=false; }
			$m_telefone 		= db_real_escape_string($_POST['m_telefone']);
			// if(empty($m_telefone)){$valido=false; }
            // $m_email 		= db_real_escape_string($_POST['m_email']);
			// if(empty($m_email)){$valido=false; }


			// SE OS DADOS DE ENTREGA FOREM DIFERENTES
			if(isset($_POST['m_dadosdiferentes']))
			{

				$m2_nome 			= db_real_escape_string($_POST['m2_nome']);
				if(empty($m2_nome)){$valido=false; }
$m2_apelido 		= db_real_escape_string($_POST['m2_apelido']);
				// if(empty($m2_apelido)){$valido=false; }
				$m2_morada 			= db_real_escape_string($_POST['m2_morada']);
				if(empty($m2_morada)){$valido=false; }
				$m2_pais 			= db_real_escape_string($_POST['m2_pais']);
				if(empty($m2_pais)){$valido=false; }
				$m2_cidade 			= db_real_escape_string($_POST['m2_cidade']);
				if(empty($m2_cidade)){$valido=false; }
				$m2_codpos 			= db_real_escape_string($_POST['m2_codigo_postal']);
				if(empty($m2_codpos)){$valido=false; }
$m2_telefone 		= db_real_escape_string($_POST['m2_telefone']);
				// if(empty($m2_telefone)){$valido=false; }
			}
			else
			{
				$m2_nome=$m_nome;
				$m2_apelido=$m_apelido;
				$m2_morada=$m_morada;
				$m2_pais=$m_pais;
				$m2_cidade=$m_cidade;
				$m2_codpos=$m_codpos;
				$m2_telefone=$m_telefone;
			}

			//CRIAR CONTA
			$m_criarconta 		= db_real_escape_string($_POST['m_criarconta']);

		}

		// print_r($_POST);

		// exit;
        //metodo de pagamento
        $m_metodopagamento=intval($_POST['m_metodopagamento']);
        if ($m_metodopagamento <= 0)
		{
            $valido=false;
        }

        //metodo de expedicao
		if(!isset($GLOBALS['carrinho_conf']) || isset($GLOBALS['carrinho_conf']) && $GLOBALS['carrinho_conf']['tem_multiportes'] == 0)
		{
			$m_metodoenvio=intval($_POST['m_metodoenvio']);
			if ($m_metodoenvio <= 0)
			{
				$valido=false;
			}
		}
        $m_observacoes=addslashes($_POST['m_observacoes']);

        if (!$valido)
		{


			//
			$form=''; $hidden='hidden';
			foreach($_POST as $key => $value)
			{
				if($key == 'm_nome') $form .= '<input type="'.$hidden.'" name="'.$key.'" value="'.$value.'">';
				elseif($key == 'm_apelido') $form .= '<input type="'.$hidden.'" name="'.$key.'" value="'.$value.'">';
				elseif($key == 'm_morada') $form .= '<input type="'.$hidden.'" name="'.$key.'" value="'.$value.'" maxlength="50">';
				elseif($key == 'm_codigo_postal') $form .= '<input type="'.$hidden.'" name="'.$key.'" value="'.$value.'">';
				elseif($key == 'm_cidade') $form .= '<input type="'.$hidden.'" name="'.$key.'" value="'.$value.'">';
				elseif($key == 'm_pais') $form .= '<input type="'.$hidden.'" name="'.$key.'" value="'.$value.'">';
				elseif($key == 'm_contribuinte') $form .= '<input type="'.$hidden.'" name="'.$key.'" value="'.$value.'">';
				elseif($key == 'm_telefone') $form .= '<input type="'.$hidden.'" name="'.$key.'" value="'.$value.'">';
				elseif($key == 'm_email') $form .= '<input type="'.$hidden.'" name="'.$key.'" value="'.$value.'">';
				elseif($key == 'm_dadosdiferentes') $form .= '<input type="'.$hidden.'" name="'.$key.'" value="'.$value.'">';
				elseif($key == 'm_criarconta') $form .= '<input type="'.$hidden.'" name="'.$key.'" value="'.$value.'">';
				elseif($key == 'm2_nome') $form .= '<input type="'.$hidden.'" name="'.$key.'" value="'.$value.'">';
				elseif($key == 'm2_apelido') $form .= '<input type="'.$hidden.'" name="'.$key.'" value="'.$value.'">';
				elseif($key == 'm2_morada') $form .= '<input type="'.$hidden.'" name="'.$key.'" value="'.$value.'">';
				elseif($key == 'm2_codigo_postal') $form .= '<input type="'.$hidden.'" name="'.$key.'" value="'.$value.'">';
				elseif($key == 'm2_cidade') $form .= '<input type="'.$hidden.'" name="'.$key.'" value="'.$value.'">';
				elseif($key == 'm2_pais') $form .= '<input type="'.$hidden.'" name="'.$key.'" value="'.$value.'">';
				elseif($key == 'm2_telefone') $form .= '<input type="'.$hidden.'" name="'.$key.'" value="'.$value.'">';
				elseif($key == 'm_metodopagamento') $form .= '<input type="'.$hidden.'" name="'.$key.'" value="'.$value.'">';
				elseif($key == 'm_observacoes') $form .= '<input type="'.$hidden.'" name="'.$key.'" value="'.$value.'">';
			}
			if($form!='')
			{
				echo '<form action="'.seo('pages.php?page_id=' . $GLOBALS['cart_purchage_id']).'?erro=1" method="post" name="encomendas" id="encomendas" class="encomendas">';
				echo $form;
				echo '</form>';
				echo '<script>if(document.getElementById(\'encomendas\'))document.getElementById(\'encomendas\').submit(); </script>';
				exit;
			}
			else
			{
				echo '<script>window.location.href=\'' . seo('pages.php?page_id=' . $GLOBALS['page_id']) . '?erro=1\';</script>';
				exit;
			}

        }
		else
		{

			if(isset($m_criarconta) && $m_criarconta == 1)
			{
				$sql='SELECT ID FROM clientes WHERE Email="'.$m_email.'"';
				$rs_cliente->db_open($db_link, $GLOBALS['DB_name'], $sql);
				if(!$rs_cliente->EOF())
				{
					$cli_id=$rs_cliente->db_data['ID'];
				}
				else
				{
					$m_password=base64_encode(generateRandomString());
					$sql='INSERT INTO
						clientes
						(
							Username,
							Password,
							Nome,
							Apelido,
							Morada,
							Cidade,
							Codigo_Postal,
							Pais,
							Telefone,
							Email,
							Nome_ent,
							Apelido_ent,
							Morada_ent,
							Cidade_ent,
							Codigo_Postal_ent,
							Pais_ent,
							Telefone_ent,
							Email_ent,
							Nif,
							Data,
							Ativo,
							Sexo,
							DataNascimento,
							Estado
						)
						VALUES
						(
							"'.$m_email.'",
							"'.$m_password.'",
							"'.$m_nome.'",
							"'.$m_apelido.'",
							"'.$m_morada.'",
							"'.$m_cidade.'",
							"'.$m_codpos.'",
							"'.$m_pais.'",
							"'.$m_telefone.'",
							"'.$m_email.'",
							"'.$m2_nome.'",
							"'.$m2_apelido.'",
							"'.$m2_morada.'",
							"'.$m2_cidade.'",
							"'.$m2_codpos.'",
							"'.$m2_pais.'",
							"'.$m2_telefone.'",
							"'.$m2_email.'",
							"'.$m_contribuinte.'",
							"'.date("Y-m-d").'",
							"0",
							"'.$m_sexo.'",
							"'.$m_datanascimento.'",
							"0"
						)';
					$res=Runquery($db_link, $GLOBALS['DB_name'], $sql);
					if($res)
					{
						$cli_id=db_get_last_insert_id($db_link);
						save_endereco($cli_id);
						global $site_http_url;

						$cli_token=uniqid("");
						$sql="UPDATE clientes SET failed_attempts=0, Token='".$cli_token."' WHERE ID=".$cli_id;
						$res=Runquery($db_link,$GLOBALS['DB_name'],$sql);
						$body=array
								(
									'[code]' => SITE_HTTP_URL.seo('pages.php?page_id='.$GLOBALS['verify_page_id'],'','',$GLOBALS['site_lang']).'?code='.$cli_token,
									'[name]' => $m_nome,
									'[surname]' => $m_apelido,
									'[city]' => $m_cidade,
									'[birthdate]' => $m_datanascimento,
									'[sex]' => $sex,
									'[address]' => $m_morada,
									'[zipcode]' => $m_codpos,
									'[country]' => country_name($m_pais),
									'[email]' 	=> $m_email.'<br>Password Temporária: '.clean_var(base64_decode($m_password)),
									'[username]' => $m_email
								);
						$message=template_email($GLOBALS['template_clientes'], $body);
						
                        send_email($m_email, $message['subject'], $message['body']);
                        send_email($GLOBALS['Default_notifications_email'], 'Novo '.$message['subject'], $message['body']);
					}
				}
				$rs_cliente->db_close();
			}
			else
			{
				$cli_id=0;
			}

			$ID_Afiliado=0;
            $Afiliado_Perc=0;
            if (isset($_COOKIE['domesticosafiliado']) && intval($_COOKIE['domesticosafiliado']) > 0)
			{
                $ID_Afiliado=intval($_COOKIE['domesticosafiliado']);
                $sql="SELECT Afiliado_Perc FROM clientes WHERE ID='$ID_Afiliado' AND Afiliado=1";
                $rs_cliente->db_open($db_link, $GLOBALS['DB_name'], $sql);
                if (!$rs_cliente->EOF())
				{
                    $Afiliado_Perc=$rs_cliente->db_data['Afiliado_Perc'];
                }
				else
				{
                    $ID_Afiliado=0;
                    $Afiliado_Perc=0;
                }
                $rs_cliente->db_close();
            }

            // $dados=cliente_logado();



			if(is_array($dados_cliente))
			{
				$cli_id=$dados_cliente['cli_id'];
				$m_contribuinte='';
				$m_email='';
				$m_contribuinte=$dados_cliente['Nif'];
				$m_email=$dados_cliente['Email'];
            }

            // OBTER INFO DO ENDEREÇO DE FATURACAO

			if($dados_cliente)
			{

				$m_designacao='';
				$m_morada='';
				$m_codpos='';
				$m_cidade='';
				$m_pais='';
				$m_telefone='';

			   $endFaturacao=getEnderecos($dados_cliente['cli_id'], 1, $m_end_faturacao);
				if (!$endFaturacao->EOF())
				{
					$m_nome=$endFaturacao->db_data['Nome'];
					$m_apelido=$endFaturacao->db_data['Apelido'];
					$m_morada=$endFaturacao->db_data['Morada'];
					$m_codpos=$endFaturacao->db_data['Codigo_Postal'];
					$m_cidade=$endFaturacao->db_data['Cidade'];
					$m_pais=$endFaturacao->db_data['Pais'];
					$m_telefone=$endFaturacao->db_data['Telefone'];
					$m_contribuinte=$endFaturacao->db_data['Nif'];
				}
				$endFaturacao->db_close();


				//Obter info do endereço de entrega
				$m2_designacao='';
				$m2_nome='';
				$m2_apelido='';
				$m2_morada='';
				$m2_codpos='';
				$m2_cidade='';
				$m2_pais='';
				$m2_telefone='';

				$endEntrega=getEnderecos($dados_cliente['cli_id'], 1, $m_end_entrega);
				if (!$endEntrega->EOF())
				{
					$m2_nome=$endEntrega->db_data['Nome'];
					$m2_apelido=$endEntrega->db_data['Apelido'];
					$m2_morada=$endEntrega->db_data['Morada'];
					$m2_codpos=$endEntrega->db_data['Codigo_Postal'];
					$m2_cidade=$endEntrega->db_data['Cidade'];
					$m2_pais=$endEntrega->db_data['Pais'];
					$m2_telefone=$endEntrega->db_data['Telefone'];
				}
				$endEntrega->db_close();
			}

            // CALCULA ENCOMENDA COM PRODUTOS E COM VOUCHERS
            $totalEncomenda=calcularTotalEncomenda();

            // EXPEDIÇÃO
            $portes=0;
            if(!isset($GLOBALS['carrinho_conf']) || isset($GLOBALS['carrinho_conf']) && $GLOBALS['carrinho_conf']['tem_multiportes'] == 0)
			{
				if ($metodoEnvioObj=getEncomendaMetodoExpedicao($m_metodoenvio))
				{
					$portes=getPortesCarrinho($m_metodoenvio, $m_pais);
					$valor_portes_gratuitos=getPortesGratuitos();

					if ($totalEncomenda['TOTALCIVA'] >= $valor_portes_gratuitos && $valor_portes_gratuitos > 0)
					{
						$portes=0;
					}
				}
			}

            // PAGAMENTO
            $taxas=0;
            if ($metodoPagamentoObj=getEncomendaMetodoPagamento($m_metodopagamento))
			{
				if($metodoPagamentoObj['metodo_taxa_tipo'] == 1)
				{
					$metodo_taxa2=calcula_desconto($totalEncomenda['TOTALCIVA'], $metodoPagamentoObj['Taxa']);
					$taxas += $metodo_taxa2;
				}
				else
				{
					$taxas += $metodoPagamentoObj['Taxa'];
				}
            }

			// ofertas
			$ofertas = array();
			foreach($_POST as $key=>$val)
			{
				if(substr_count($key, "mofertas"))
				{
					$ofertas[] = $val;
				}
			}

            $Data_Criacao=date("Y-m-d H:i:s");


            $sql='INSERT INTO
					encomendas
					(
						Data_Criacao,
						Metodo_pagamento,
						Metodo_envio,
						ID_Cliente,
						Contacto,
						enc_Nome,
						enc_Apelido,
						enc_Email,
						enc_Telefone,
						enc_Nif,
						enc_Pais,
						enc_Morada,
						enc_Cidade,
						enc_DataNascimento,
						enc_Sexo,
						enc_Codigo_Postal,
						enc_Nome_ent,
						enc_Apelido_ent,
						enc_Morada_ent,
						enc_Pais_ent,
						enc_Cidade_ent,
						enc_Codigo_Postal_ent,
						enc_Telefone_ent,
						Obs,
						ID_Afiliado,
						Afiliado_Perc,
						Lingua,
						Dispositivo
					)
					VALUES
					(
						"'.date("Y-m-d H:i:s").'",
						"'.$m_metodopagamento.'",
						"'.$m_metodoenvio.'",
						"'.$cli_id.'",
						"'.$m_nome.' '.$m_apelido.'",
						"'.$m_nome.'",
						"'.$m_apelido.'",
						"'.$m_email.'",
						"'.$m_telefone.'",
						"'.$m_contribuinte.'",
						"'.$m_pais.'",
						"'.$m_morada.'",
						"'.$m_cidade.'",
						"'.$m_datanascimento.'",
						"'.$m_sexo.'",
						"'.$m_codpos.'",
						"'.$m2_nome.'",
						"'.$m2_apelido.'",
						"'.$m2_morada.'",
						"'.$m2_pais.'",
						"'.$m2_cidade.'",
						"'.$m2_codpos.'",
						"'.$m2_telefone.'",
						"'.$m_observacoes.'",
						"'.$ID_Afiliado.'",
						"'.$Afiliado_Perc.'",
						"'.$GLOBALS['site_lang'].'",
						"'.(defined('Dispositivo') ? Dispositivo : '').'"
					)';
			// echo $sql;
			$res=Runquery($db_link, $GLOBALS['DB_name'], $sql);
            if ($res)
			{
                $DATAFIMCMP_arr=array();
                $ID_arr=array();
                $new_id=db_get_last_insert_id($db_link);

                $enc_token=md5($new_id . $dados_cliente['cli_id']);

                $i=1;
                $totalciva=0;
                $totalsiva=0;

                $offer_arr=showSalesPromotions_offer($GLOBALS['proms']);
                if ($offer_arr['p_html_offers'])
				{
                    $DATAFIMCMP_arr[]=$offer_arr['p_data_limite'];
                }

                while ($i <= $n_enc)
				{
					$prod_id=$shop[$i][1];
					$qtd=$shop[$i][2];
					$tipo=$shop[$i][3];
					$chave=$shop[$i][4];
					$prod_obj=$shop[$i][5];
					$opcoes ='';$opcoes=$shop[$i][6];
					$opcoes_id=(isset($shop[$i][7]) ? $shop[$i][7] : 0);
					$garantia_id=0; $garantia_id=$shop[$i][8];
					$porte_id=0; $porte_id=$shop[$i][9];

					$info=get_produtc_info($prod_id,$prod_obj);
					if($opcoes_id > 0) $info['prod_precos']=get_produtc_price_combo($prod_id, $opcoes_id);
					$modelo=$info['prod_precos']['Modelo'];  // MODELO SECUNDARIO

                    // if ($modelo != $info['prod_precos']['Modelo'])
					// {
                        // $modelo .= '-' . $info['prod_precos']['Modelo'];
                    // }  // MODELO SECUNDARIO

                    $valorqtd=$info['prod_precos']['PVP'] * $qtd;

                    $arr_prom = showSalesPromotions($GLOBALS['proms'], $prod_id, $valorqtd, 1);
                    $DATAFIMCMP_arr[]=$arr_prom['DATAFIMCMP'];
                    $ID_arr[]=$arr_prom['IDARR'];

                    if ($arr_prom['p_valor'] > 0)
					{
                        $totalciva += $arr_prom['p_valor'];
                    }
					else
					{
                        $totalciva += $valorqtd;
                    }

                    $valorciva=$info['prod_precos']['PVP'];

                    if ($arr_prom['p_valor'] > 0) {
                        $v_qtd=($valorqtd - $arr_prom['p_valor']);
                    } else {
                        $v_qtd=($valorqtd);
                    }


                    $iva=$info['prod_precos']['IVA'];
                    if ($iva <= 0)
					{
                        $iva=$iva_default;
                    }

                    if ($iva > 0)
					{
                        $iva=1 + (floatval($iva) / 100);
                        if ($arr_prom['p_valor'] > 0)
						{
                            $psiva=(($arr_prom['p_valor']) / $iva);
                        }
						else
						{
                            $psiva=($info['prod_precos']['PVP'] / $iva);
                        }
                    }
					else
					{
                        if ($arr_prom['p_valor'] > 0)
						{
                            $psiva=$arr_prom['p_valor'];
                        }
						else
						{
                            $psiva=$info['prod_precos']['PVP'];
                        }
                    }

                    $totalsiva += $psiva;



				   $sql='INSERT INTO
							encomendas_produtos
							(
								ID_PAI,
								ID_Cliente,
								ID_Produto,
								Ref,
								Nome,
								Qtd,
								Valor,
								Tipo,
								Estado,
								Valor_Desconto,
								Perc_Desconto,
								Chave,
								Obs
							)
							VALUES
							(
								"'.$new_id.'",
								"'.$dados_cliente['cli_id'].'",
								"'.$prod_id.'",
								"'.$modelo.'",
								"'.((isset($opcoes) && $opcoes!='') ?  $info['prod_nome'].','.$opcoes : $info['prod_nome']).'",
								"'.$qtd.'",
								"'.$valorciva.'",
								"'.$tipo.'",
								"0",
								"'.$v_qtd.'",
								"'.$arr_prom['p_desconto'].'",
								"'.$chave.'",
								"'.$obs.'"
							)';
                    $res=Runquery($db_link, $GLOBALS['DB_name'], $sql);
					if($res)
					{
						$ID_Produto_Pai = db_get_last_insert_id($db_link);

						if(isset($GLOBALS['carrinho_conf']) && $GLOBALS['carrinho_conf']['tem_extensao_garantia'] == 1)
						{
							$garantia=extensao_garantia_prod($info['prod_id'], $info['prod_precos']['PVP']);
							if($garantia_id > 0)
							{
								for($a=0; $a<migration_count($garantia); $a++)
								{
									if($garantia_id == $garantia[$a]['id'])
									{
										$totalciva += ($garantia[$a]['valor'] * $qtd);
										$sql='INSERT INTO
													encomendas_produtos
													(
														ID_PAI,
														ID_Cliente,
														ID_Produto,
														ID_Produto_Pai,
														Ref,
														Nome,
														Qtd,
														Valor,
														Tipo,
														Estado,
														Valor_Desconto,
														Perc_Desconto,
														Chave,
														Obs
													)
													VALUES
													(
														"'.$new_id.'",
														"'.$cli_id.'",
														"'.$garantia_id.'",
														"'.$ID_Produto_Pai.'",
														"&nbsp;",
														"Garantia Extra '.$garantia[$a]['anos'].' '.($garantia[$a]['anos'] > 1 ? 'anos' : 'ano').'",
														"'.$qtd.'",
														"'.$garantia[$a]['valor'].'",
														"0",
														"0",
														"0",
														"0",
														"",
														""
													)
											';
										// echo $sql.'<br />';
										$res=Runquery($db_link,$GLOBALS['DB_name'],$sql);
									}
								}
							}
						}

						// VAMOS INCLUIR A PROMOÇÃO COMO UMA LINHA
						if ($arr_prom['p_valor'] > 0)
						{
							for($a=0; $a<migration_count($arr_prom['p_desc_arr']); $a++)
							{

									$sql='INSERT INTO
												encomendas_produtos
												(
													ID_PAI,
													ID_Cliente,
													ID_Produto,
													ID_Produto_Pai,
													Ref,
													Nome,
													Qtd,
													Valor,
													Tipo,
													Estado,
													Valor_Desconto,
													Perc_Desconto,
													Chave,
													Obs
												)
												VALUES
												(
													"'.$new_id.'",
													"'.$cli_id.'",
													"0",
													"'.$ID_Produto_Pai.'",
													"",
													"'.$arr_prom['p_desc_arr'][$a]['DESC'].'",
													"1",
													"'.$arr_prom['p_desc_arr'][$a]['VALOR_RETIRADO'].'",
													"2",
													"0",
													"0",
													"0",
													"",
													""
												)
										';
									// echo $sql.'<br />';
									$res=Runquery($db_link,$GLOBALS['DB_name'],$sql);

							}
						}


						if(isset($GLOBALS['carrinho_conf']) && $GLOBALS['carrinho_conf']['tem_multiportes'] == 1)
						{
							$porte = multi_portes_prod($info['prod_id'], $info['prod_precos']['PVP']);
							if($porte_id > 0)
							{
								for($a=0; $a<migration_count($porte); $a++)
								{
									if($porte_id == $porte[$a]['id'])
									{
										$portes += ($porte[$a]['valor'] * $qtd);
										$sql='INSERT INTO
													encomendas_produtos
													(
														ID_PAI,
														ID_Cliente,
														ID_Produto,
														ID_Produto_Pai,
														Ref,
														Nome,
														Qtd,
														Valor,
														Tipo,
														Estado,
														Valor_Desconto,
														Perc_Desconto,
														Chave,
														Obs
													)
													VALUES
													(
														"'.$new_id.'",
														"'.$cli_id.'",
														"'.$porte_id.'",
														"'.$ID_Produto_Pai.'",
														"",
														"'.$porte[$a]['titulo'].'",
														"'.$qtd.'",
														"'.$porte[$a]['valor'].'",
														"0",
														"0",
														"0",
														"0",
														"",
														""
													)
											';
										// echo $sql.'<br />';
										$res=Runquery($db_link,$GLOBALS['DB_name'],$sql);
									}
								}
							}
							elseif($porte_id == 0)
							{
								for($a=0; $a<migration_count($porte); $a++)
								{
									if($a == 0)
									{
										$portes += ($porte[$a]['valor'] * $qtd);
										$porte_id=$porte[$a]['id'];
										$sql='INSERT INTO
													encomendas_produtos
													(
														ID_PAI,
														ID_Cliente,
														ID_Produto,
														ID_Produto_Pai,
														Ref,
														Nome,
														Qtd,
														Valor,
														Tipo,
														Estado,
														Valor_Desconto,
														Perc_Desconto,
														Chave,
														Obs
													)
													VALUES
													(
														"'.$new_id.'",
														"'.$cli_id.'",
														"'.$porte_id.'",
														"'.$ID_Produto_Pai.'",
														"",
														"'.$porte[$a]['titulo'].'",
														"'.$qtd.'",
														"'.$porte[$a]['valor'].'",
														"0",
														"0",
														"0",
														"0",
														"",
														""
													)
											';
										// echo $sql.'<br />';
										$res=Runquery($db_link,$GLOBALS['DB_name'],$sql);
										break;
									}
								}
							}
						}
					}



                    //dar baixa de stock
                    // $sql='UPDATE products_objs SET obj_stock=obj_stock-' . $qtd . ' WHERE obj_type_id="' . $prod_id . '"';
                    // Runquery($db_link, $GLOBALS['DB_name'], $sql);

                    //remover produtos vistos pelo cliente
                   /*  if ($dados_cliente['cli_id'] > 0)
					{
                        actualizarProdutoNotificacao($dados_cliente['cli_id'], $prod_id);
                    } */

                    $i++;
                }
				if (migration_count($offer_arr['p_html_offers_arr']) > 0)
				{
					for($a = 0; $a<migration_count($offer_arr['p_html_offers_arr']); $a++)
					{
						if((isset($_POST[$offer_arr['p_html_offers_arr'][$a]['campo_escolha']]) && $offer_arr['p_html_offers_arr'][$a]['escolha'] > 0
							&& $offer_arr['p_html_offers_arr'][$a]['escolha'] == $_POST[$offer_arr['p_html_offers_arr'][$a]['campo_escolha']]) // PRODUTO ESCOLHIDO PELO CLIENTE
							|| $offer_arr['p_html_offers_arr'][$a]['escolha'] == 0) // OFERTA DE 1 ou Vários
						{
							$sql = 'INSERT INTO
										encomendas_produtos
										(
											ID_PAI,
											ID_Cliente,
											ID_Produto,
											ID_Produto_Pai,
											Ref,
											Nome,
											Qtd,
											Valor,
											Tipo,
											Estado,
											Valor_Desconto,
											Perc_Desconto,
											Chave,
											Obs
										)
										VALUES
										(
											"'.$new_id.'",
											"'.$cli_id.'",
											"0",
											"0",
											"",
											"'.$offer_arr['p_html_offers_arr'][$a]['DESC'].'",
											"1",
											"'.$offer_arr['p_html_offers_arr'][$a]['VALOR_RETIRADO'].'",
											"3",
											"0",
											"0",
											"0",
											"",
											""
										)
								';

								$res = Runquery($db_link, $GLOBALS['DB_name'], $sql);
						}
					}
				}
                //VOUCHERS
                if ($GLOBALS['module_voucher'] == 1)
				{
                    $i=1;
                    while ($i <= $n_voucher)
					{

                        $voucher_code=$voucher[$i][1];
                        $chave=$voucher[$i][4];
                        $prod_id=0;

                        $info=get_voucher_info($voucher_code);
                        $v_discount=$info['voucher_discount'];

                        $nome_prod='';
                        $valor_dif=0;
                        $tipo=0;
                        $ref_prod='';
                        if ($info['voucher_type'] == 1)
						{
                            $prod_id=$info['voucher_prod_id'];
                            $info_prod=get_produtc_info($prod_id);
                            $nome_prod=getLinguas('key_voucher_oferta',$GLOBALS['site_lang']) . ': ' . $info_prod['prod_nome'];
                            $ref_prod=$info_prod['prod_ref'];
                            $valor_dif=0;
                            $v_discount=100;
                        }
						else
						{
                            if ($info['voucher_type'] == 0 || $info['voucher_type'] == 3)
							{
                                $nome_prod=getLinguas('key_voucher_desconto',$GLOBALS['site_lang']);
                                $prod_id=$info['voucher_prod_id'];
                                $info_prod=get_produtc_info($prod_id);
                                $ref_prod=$info_prod['prod_ref'];
                                if ($info['voucher_type_discount'] == 0)
								{
                                    $valor_dif=calcula_desconto($totalEncomenda['TOTALCIVA'], $v_discount);
                                }
								else
								{
                                    if ($info['voucher_type_discount'] == 1)
									{
                                        if ($v_discount > $totalEncomenda['TOTALCIVA'])
										{
                                            $valor_dif=$totalEncomenda['TOTALCIVA'];
                                            $v_discount=100;
                                        }
										else
										{
                                            $valor_dif=$v_discount;
                                            $v_discount=($v_discount * 100) / $totalEncomenda['TOTALCIVA'];
                                        }
                                    }
                                }
                            }
                        }

                        $sql="INSERT INTO encomendas_produtos(ID_PAI, ID_Cliente, ID_Produto, ID_Produto_Pai, Ref, Nome, Qtd, Valor, Valor_Desconto, Perc_Desconto, Tipo, Estado, Chave, voucher_id, download) VALUES ('$new_id', '$cli_id', '$prod_id', '$ID_Produto_Pai', '$ref_prod', '$nome_prod', 1, 0, '$valor_dif', '$v_discount', '$tipo', 0, '$chave', '{$info['voucher_id']}', '{$info['prod_download']}')";
                        Runquery($db_link, $GLOBALS['DB_name'], $sql);
                        $i++;
                    }
                }


                $result_ids=@array_unique(@array_filter(array_flatten($ID_arr)));
                $Promos_ID='';
                foreach ($result_ids as $key => $value)
				{
                    $Promos_ID .= $value . ';';
                }
                $result_prom=@array_filter(array_flatten($DATAFIMCMP_arr));
                $min_key=@array_search(min($result_prom), $result_prom);
                $data_limite='';
                if (isset($result_prom[$min_key]) && is_array($result_prom) && !empty($result_prom[$min_key]))
				{
                    $data_limite=$result_prom[$min_key];
                }

                $tot=($totalEncomenda['TOTALCIVA'] - $totalEncomenda['DESCONTOS']) + $portes + $taxas;
                $ip=getenv("REMOTE_ADDR");
                $sql="UPDATE encomendas SET TotalDocIva='{$totalEncomenda['TOTALIVA']}', TotalIva='{$totalEncomenda['TOTALIVA']}', TotalDocComIva='$tot', TotalDocSemIva='{$totalEncomenda['TOTALSIVA']}', ValorDesconto='{$totalEncomenda['DESCONTOS']}', Taxas='$taxas', enc_token='$enc_token', Promos_ID='$Promos_ID', Portes='$portes', IP='$ip'";
                if ($data_limite != '')
				{
                    $sql .= ", Data_Limite='$data_limite' ";
                }
                $sql .= " WHERE ID='$new_id'";


				// exit;
                Runquery($db_link, $GLOBALS['DB_name'], $sql);
                if ($dados_cliente['cli_id'])
				{
                    $sql="UPDATE clientes SET NumEncomendas=NumEncomendas+1 WHERE ID='{$dados_cliente['cli_id']}'";
                    Runquery($db_link, $GLOBALS['DB_name'], $sql);
                }

				$message_mb='';
				$m_pagamento_tipo=getNomeMetodoPagamentoByTipo_ID($m_metodopagamento);

				if($m_pagamento_tipo == (defined('MP_TP_TRANS_BANCARIA') ? constant('MP_TP_TRANS_BANCARIA') : -1) || $m_pagamento_tipo == (defined('MP_TP_MB_LUSOPAY') ? constant('MP_TP_MB_LUSOPAY') : -1) || $m_pagamento_tipo == (defined('MP_TP_MB_IFTHEN') ? constant('MP_TP_MB_IFTHEN') : -1) || $m_pagamento_tipo == (defined('MP_TP_MB_EASYPAY') ? constant('MP_TP_MB_EASYPAY') : -1) || $m_pagamento_tipo == (defined('MP_TP_MB_SIBS') ? constant('MP_TP_MB_SIBS') : -1))
				{
					// METODOS DE PAGAMENTO
					tratarMetodosPagamento($new_id, $m_metodopagamento, number_format($tot, 2, '.', ''));
					enviarEmailCliente($new_id);
					echo show_alerta2('A sua encomenda foi registada com sucesso.<br>Se tiver alguma questão por favor entre em contacto connosco.<br><br>A confirmação da sua encomenda segue abaixo:<br/>' . $message_mb, 'ok2');
					echo '<div class="cart-wrap text-center" id="print_order"><br>'.showInfoEncomenda($new_id, '800', 1, '').'<br><center><button onclick="ImprimeConteudo(\'print_order\')" class="btn-form" style="max-width:200px">Imprimir</button></center><br></div>';
				}
                elseif($m_pagamento_tipo == (defined('MP_TP_MBWAY_SIBS') ? constant('MP_TP_MBWAY_SIBS') : -1))
                {
                    $mbway_tel = $_POST['mbway_tel'];
                    if(!$mbway_tel)
                    {
                        echo '<script>window.location.href=\'' . seo('pages.php?page_id=' . $GLOBALS['page_id']) . '?erro=1\';</script>';
                        return false;
                    }
                    else
                    {
                        // METODOS DE PAGAMENTO
                        $msg=tratarMetodosPagamento($new_id, $m_metodopagamento, number_format($tot, 2, '.', ''));
                        if($msg==false)
                        {
                            echo '<script>window.location.href=\'' . seo('pages.php?page_id=' . $GLOBALS['page_id']) . '?erro=1\';</script>';
                            return false;
                        }
                        else
                        {
                            echo $msg;
                            enviarEmailCliente($new_id);
                            echo show_alerta2('A sua encomenda foi registada com sucesso.<br>Se tiver alguma questão por favor entre em contacto connosco.<br><br>A confirmação da sua encomenda segue abaixo:<br/>' . $message_mb, 'ok2');
                            echo '<div class="cart-wrap text-center" id="print_order"><br>'.showInfoEncomenda($new_id, '800', 1, '').'<br><center><button onclick="ImprimeConteudo(\'print_order\')" class="btn-form" style="max-width:200px">Imprimir</button></center><br></div>';
                        }
                    }
                }
				elseif($m_pagamento_tipo == (defined('MP_TP_UNICRE') ? constant('MP_TP_UNICRE') : -1))
				{

					$sql='INSERT INTO pagamentos
								(Nome, Codigo_do_cliente, Referente_factura, Quantia, data, Lingua)
							VALUES
								("'.addslashes($m_nome.' '.$m_apelido).'", "'.$dados_cliente['cli_id'].'", "'.$new_id.'", "'.$tot.'", "'.date('Y-m-d H:i:s').'", "'.$GLOBALS['site_lang'].'")';
					$res=Runquery($db_link, $GLOBALS['DB_name'], $sql);
					echo tratarMetodosPagamento($new_id, $m_metodopagamento, number_format($tot, 2, '.', ''));
				}
				else
				{
					echo tratarMetodosPagamento($new_id, $m_metodopagamento, number_format($tot, 2, '.', ''));
					enviarEmailCliente($new_id);
					echo show_alerta2('A sua encomenda foi registada com sucesso.<br>Se tiver alguma questão por favor entre em contacto connosco.<br><br>A confirmação da sua encomenda segue abaixo:<br/>' . $message_mb, 'ok2');
					echo '<div class="cart-wrap text-center" id="print_order"><br>'.showInfoEncomenda($new_id, '800', 1, '').'<br><center><button onclick="ImprimeConteudo(\'print_order\')" class="btn-form" style="max-width:200px">Imprimir</button></center><br></div>';
				}
            }
		}
    }
	elseif ($n_enc > 0)
	{



		if(!isset($_POST['reload_cart'])) echo '<div id="shopping_cart_loading" style="position:relative">';

		$enc_file="files/encomendas/".$_SESSION['CLIENTE_ID_TEMP'].'.enc';

		if(isset($_POST) && !empty($_POST['cart_quantity']))
		{
			if(file_exists($enc_file))
			{
				@unlink($enc_file);
				$fh=fopen($enc_file, 'w');
				if( $fh == false )
				{} // HOUVE PROBLEMAS
				else
				{
					fwrite($fh, serialize($_POST));
					fclose($fh);
				}
			}
			else
			{
				$fh=fopen($enc_file, 'w');
				if( $fh == false )
				{} // HOUVE PROBLEMAS
				else
				{
					fwrite($fh, serialize($_POST));
					fclose($fh);
				}
			}
		}
		else
		{
			if(file_exists($enc_file))
			{
				$_POST=unserialize(file_get_contents($enc_file));
			}
		}

		$db_link=db_opendb_conection($GLOBALS['DB_host'], $GLOBALS['DB_user'], $GLOBALS['DB_pass']);
        $rs=new Dataobj;
		if (is_array($dados_cliente))
		{
		   //cliente autenticado


            $m_pais=$dados_cliente['Pais'];

			$m_end_faturacao=0;
			if (isset($_POST['m_end_faturacao']))
			{
				$m_end_faturacao=$_POST['m_end_faturacao'];
			}
			$m_end_entrega=0;
			if (isset($_POST['m_end_entrega']))
			{
				$m_end_entrega=$_POST['m_end_entrega'];
			}
		}


		if(isset($_POST['m2_pais']) && isset($_POST['m_dadosdiferentes']) && $_POST['m2_pais'] > 0 &&  $_POST['m_dadosdiferentes'] == 1) $m_pais = $_POST['m2_pais'];
		elseif(isset($_POST['m_pais']) && $_POST['m_pais'] > 0) $m_pais = $_POST['m_pais'];

		if(!$m_pais && defined('PAIS_ID_DEFAULT')) $m_pais = PAIS_ID_DEFAULT;
		elseif(!$m_pais && defined('PAIS_DEFAULT')) $m_pais = PAIS_DEFAULT;

		$m_metodoenvio=0;
		if (isset($_POST['m_metodoenvio']))
		{
			$m_metodoenvio=$_POST['m_metodoenvio'];
		}
		$m_metodopagamento=0;
		if (isset($_POST['m_metodopagamento']))
		{
			$m_metodopagamento=$_POST['m_metodopagamento'];
		}

			?>
			<script type="text/javascript">
			function getCheckedValue(radioObj) {
				if (!radioObj) return "";
				var radioLength=radioObj.length;
				if (radioLength == undefined) {
					if (radioObj.checked) return radioObj.value;
					else return "";
				}
				for (var i=0; i < radioLength; i++) {
					if (radioObj[i].checked) return radioObj[i].value;
				}
				return "";
			}

			<?php if (is_array($dados_cliente)){?>
			function validar_encomenda()
			{
				var validado=true;
				var cor="#ffffe5";
				var cor2="#FFFFFF";
				var campos_obrigatorios=["m_end_faturacao", "m_end_entrega"];
				var campos_preenchidos;
				var i=0;
				while (i < campos_obrigatorios.length) {
					if (document.forms['encomendas'].elements[campos_obrigatorios[i]]) document.forms['encomendas'].elements[campos_obrigatorios[i]].style.backgroundColor=cor2;
					i=i + 1;
				}
				i=0;
				while (i < campos_obrigatorios.length) {
					if (document.forms['encomendas'].elements[campos_obrigatorios[i]]) {
						if (document.forms['encomendas'].elements[campos_obrigatorios[i]].value == "") {
							campos_preenchidos=1;
							document.forms['encomendas'].elements[campos_obrigatorios[i]].style.backgroundColor=cor;
						}
					}
					i=i + 1;
				}
				if (campos_preenchidos == 1) {
					new Apprise("<?  echo getLinguas('key_camposobr',$GLOBALS['site_lang'])?>");
					validado=false;
					return false;
				}
				if(document.getElementById('metodos_pagamento'))
				{
					var metodo_pagamento=getCheckedValue(document.forms['encomendas'].elements['pagamento']);
					if(metodo_pagamento==""){ Apprise("<?php echo getLinguas('key_shop_msg2',$GLOBALS['site_lang'])?>"); validado=false;return false;}
				}
				if(document.getElementById('metodos_envio'))
				{
					var metodo_envio=getCheckedValue(document.forms['encomendas'].elements['m_metodoenvio']);
					if(metodo_envio==""){ Apprise("<?php echo getLinguas('key_shop_msg2_envio',$GLOBALS['site_lang'])?>"); validado=false;return false;}
				}

				/* if($("#m_embrulhar").is(":checked")){
					 if($("#embrulho_msg").val()==""){Apprise("<?php echo getLinguas('key_shop_embulho',$GLOBALS['site_lang'])?>"); validado=false;return false;}
				 }

				 if($("input[name='ofertas[]']:checked").length>3){
				 Apprise("<?php echo getLinguas('key_shop_ofertas',$GLOBALS['site_lang'])?>"); validado=false;return false;
				 }
					*/
				if(!$("#m_aceitarcompra").is(":checked"))
				{
					Apprise("<?php echo getLinguas('key_shop_termos',$GLOBALS['site_lang'])?>"); validado=false;return false;
				}

				if($(".escolhaprod").length > 0)
				{
					var tt=$(".escolhaprod").length;
					var ttx=0;
					$(".escolhaprod input:checked").each(function(){ ttx++;});
					if(tt!=ttx)
					{
						Apprise("Existem ofertas que ainda não escolheu!"); validado=false;return false;
					}
				}
                if(document.getElementById('mbway_tel'))
                {
                    //Validar
                }
				if(validado)
				{
					document.getElementById('finalizar').value=1;
					document.encomendas.submit();
				}
			}
			function changeEndereco(tipo, el, val) {
					if (val == -1) {
						$(el).show();
					} else {
						$(el).hide();
						if (tipo == 2) {
							// document.encomendas.submit();
							reload_shopping_cart();
						}
					}
				}
				function validarNovoEndereco(wrapper)
				{
					var cor="#ffffe5";
					var cor2="#FFFFFF";
					var campos_obrigatorios=["m_nome", "m_morada", "m_codigo_postal", "m_cidade", "m_pais"];
					var campos_preenchidos=0;
					var params='novo_endereco=1';

					$(wrapper + ' :input').each(function ()
					{
						if ($.inArray($(this).attr('name'), campos_obrigatorios) > -1)
						{
							$(this).css('backgroundColor', cor2);
							if ($(this).val() == "") {
								campos_preenchidos=1;
								$(this).css('backgroundColor', cor);
							}
							else {
								params += "&" + $(this).attr('name') + "=" + $(this).val();
							}
						}
						else
						{
							params += "&" + $(this).attr('name') + "=" + $(this).val();
						}
					});

					if (campos_preenchidos == 1) {
						new Apprise("<?  echo getLinguas('key_camposobr',$GLOBALS['site_lang'])?>");
						return false;
					}
					else {
						// console.log(params);
						$.post('<?php echo  $GLOBALS['site_http_url'] . seo('pages.php?page_id=' . $GLOBALS['cart_purchage_id']);?>', params, function () {
							window.location.href='<?php echo  $GLOBALS['site_http_url'] . seo('pages.php?page_id=' . $GLOBALS['cart_purchage_id']);?>';
						});
					}
				}
			<?php }else{ ?>
			function validar_encomenda()
			{
				var validado=true;
				var cor="#ffffe5";
				var cor2="#FFFFFF";

				var campos_preenchidos=validarNovoEndereco();

				if (campos_preenchidos == 1)
				{
					new Apprise("<?php echo getLinguas('key_camposobr'); ?> ");
					validado=false;

					$('html,body').animate({ scrollTop: $("#faturacao-novo-endereco").offset().top}, 'slow');
					return false;
				}


				if(document.getElementById('metodos_pagamento'))
				{
					var metodo_pagamento=getCheckedValue(document.forms['encomendas'].elements['pagamento']);
					if(metodo_pagamento==""){ Apprise("<?php echo getLinguas('key_shop_msg2',$GLOBALS['site_lang'])?>"); validado=false;return false;}
				}
				if(document.getElementById('metodos_envio'))
				{
					var metodo_envio=getCheckedValue(document.forms['encomendas'].elements['m_metodoenvio']);
					if(metodo_envio==""){ Apprise("<?php echo getLinguas('key_shop_msg2_envio',$GLOBALS['site_lang'])?>"); validado=false;return false;}
				}

				/* if($("#m_embrulhar").is(":checked")){
					 if($("#embrulho_msg").val()==""){Apprise("<?php echo getLinguas('key_shop_embulho',$GLOBALS['site_lang'])?>"); validado=false;return false;}
				 }

				 if($("input[name='ofertas[]']:checked").length>3){
				 Apprise("<?php echo getLinguas('key_shop_ofertas',$GLOBALS['site_lang'])?>"); validado=false;return false;
				 }
					*/
				if(!$("#m_aceitarcompra").is(":checked"))
				{
					Apprise("<?php echo getLinguas('key_shop_termos',$GLOBALS['site_lang'])?>"); validado=false;
					return false;
				}

				if($(".escolhaprod").length > 0)
				{
					var tt=$(".escolhaprod").length;
					var ttx=0;
					$(".escolhaprod input:checked").each(function(){ ttx++;});
					if(tt!=ttx)
					{
						Apprise("Existem ofertas que ainda não escolheu!"); validado=false;
						return false;
					}
				}

				if(validado)
				{
					document.getElementById('finalizar').value=1;
					document.encomendas.submit();
				}
			}
			function validarNovoEndereco()
			{
				var cor="#ffffe5";
				var cor2="#FFFFFF";
                //var campos_obrigatorios=["m_nome", "m_apelido", "m_morada", "m_codigo_postal", "m_cidade", "m_pais", "m_telefone", "m_email", "m_contribuinte", "m2_nome", "m2_apelido", "m2_morada", "m2_codigo_postal", "m2_cidade", "m2_pais", "m2_telefone"];
				var campos_obrigatorios=["m_nome", "m_morada", "m_codigo_postal", "m_cidade", "m_pais", "m_email","m2_nome", "m2_morada", "m2_codigo_postal", "m2_cidade", "m2_pais"];
				var campos_preenchidos=0;

				var i=0; while(i < campos_obrigatorios.length){	if(document.forms['encomendas'].elements[campos_obrigatorios[i]]) document.forms['encomendas'].elements[campos_obrigatorios[i]].style.backgroundColor=cor2;	i=i+1;	}
				var i=0; while(i < campos_obrigatorios.length){	if(document.forms['encomendas'].elements[campos_obrigatorios[i]]) {if(document.forms['encomendas'].elements[campos_obrigatorios[i]].value==""){ campos_preenchidos=1; document.forms['encomendas'].elements[campos_obrigatorios[i]].style.backgroundColor=cor; }}		i=i+1;	}

				return campos_preenchidos;
			}

			<?php }?>



			</script>
			<?php if(isset($_GET['erro']) && intval($_GET['erro']) == 1){ echo show_alerta2('Por favor verifique os dados da sua encomenda, existem campos que não são válidos!', 'alert');}?>
			<form action="<?php echo seo('pages.php?page_id=' . $GLOBALS['cart_purchage_id']); ?>" method="post" name="encomendas" id="encomendas" class="encomendas">
				<input type="hidden" name="finalizar" id="finalizar" value="0"/>
				<input type="hidden" name="submitform" id="submitform" value="0"/>

				<div class="shop_left_top">
					<h1 class="titulo_b"><?php echo getLinguas('key_shop_title',$GLOBALS['site_lang']); ?></h1>
					<?php if (!$dados_cliente)
					{
					?>
					<div class="boxs">
					<div class="info">
						<h5 class="subtitulo_d_black"><?php echo getLinguas('key_ja_tem_conta',$GLOBALS['site_lang']); ?>? <a href="#" onclick="toggleLoginBox('<?php echo seo('pages.php?page_id=' . $GLOBALS['cart_purchage_id']);?>');return false;"><u><?php echo getLinguas('key_clique_entrar',$GLOBALS['site_lang']); ?></u></a></h5>
						<div class="clear"></div>
						<h5 class="subtitulo_d_black"><?php echo getLinguas('key_ou',$GLOBALS['site_lang']); ?></h5>
						<div class="clear"></div>
						<h5 class="subtitulo_d_black"><?php echo getLinguas('key_finalize_preenchendo',$GLOBALS['site_lang']); ?>:</h5>
					</div>
					</div>

					<?php }?>
					<!-- FATURACAO -->
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <span class="icon">
                                    <i class="fa fa-book"></i>
                                </span>
                                <span class="text"><?php echo getLinguas('key_shop_title_factura',$GLOBALS['site_lang']);  if(!isset($_POST['m_dadosdiferentes']) && !$dados_cliente){ echo '/'.getLinguas('key_shop_title_envio2',$GLOBALS['site_lang']); }?> </span>
                            </h4>
                        </div>
                        <div class="panel-body">

        					<?php if (is_array($dados_cliente))
        					{
        					?>
        					<p style="font-size:11px"><?php echo getLinguas('key_shop_title_livro_enderecos',$GLOBALS['site_lang']);?></p>
        					<div class="form-group">

        						<?php
        						$ef=0;
        						$rs=getEnderecos($dados_cliente['cli_id'], 0);
        						?>
        						<select title="Informações de Facturação"  class="chzn-select" data-live-search="true" onchange="changeEndereco(1, '#faturacao-novo-endereco', this.value)" name="m_end_faturacao" style="width:100%">
        						<?php if($rs->EOF()) {?><option value=""><?php echo getLinguas('key_escolha_endereco_fact',$GLOBALS['site_lang']);?></option><?php }?>
        							<?php

        							while (!$rs->EOF()) {
        								$pais=country_name($rs->db_data['Pais']);

        								if(!$m_end_faturacao && $ef == 0) echo "<option value=\"{$rs->db_data['ID']}\"  selected='selected'>{$rs->db_data['Nome']} {$rs->db_data['Apelido']}, {$rs->db_data['Morada']}, {$rs->db_data['Codigo_Postal']} {$rs->db_data['Cidade']}, {$pais}</option>";
        								else echo "<option value=\"{$rs->db_data['ID']}\" " . (($m_end_faturacao == $rs->db_data['ID']) ? ' selected="selected" ' : '') . ">{$rs->db_data['Nome']} {$rs->db_data['Apelido']}, {$rs->db_data['Morada']}, {$rs->db_data['Codigo_Postal']} {$rs->db_data['Cidade']}, {$pais}</option>";

        								$ef++;
        								$rs->db_next();
        							}
        							$rs->db_close();
        							?>
        							<option value="-1"><?php echo getLinguas('key_novo_endereco',$GLOBALS['site_lang']);?></option>
        						</select>
        					</div>
        					<div id="faturacao-novo-endereco" style="display:none">

        						<?php shopShowFormNovoEndereco('#faturacao-novo-endereco'); ?>
        					</div>
        					<?php }else{?>
        					<p style="font-size:11px"><?php echo getLinguas('key_nova_morada_fatura',$GLOBALS['site_lang']);?> </p>

        					<div id="faturacao-novo-endereco" style="display:block">
        						<?php shopShowFormNovoEndereco('#faturacao-novo-endereco', 1); ?>
        						<label for="m_dadosdiferentes" class="customCheckboxDadosDiferentes <?php if(isset($_POST['m_dadosdiferentes']) && !empty($_POST)) echo ' customCheckboxDadosDiferentesOn ';?>"><div class="left"><input type="checkbox" name="m_dadosdiferentes" id="m_dadosdiferentes" value="1" <?php if(isset($_POST['m_dadosdiferentes']) && !empty($_POST)) echo ' checked="checked" ';?>></div><div class="right"><?php echo getLinguas('key_shop_dadosdiferentes');?></div></label>
        						<div class="clear"></div>
        						<label for="m_criarconta" class="customCheckboxCriarConta <? if(!isset($_POST['m_criarconta']) && empty($_POST) || isset($_POST['m_criarconta']) && !empty($_POST)) echo ' customCheckboxCriarContaOn ';?>"><div class="left"><input type="checkbox" name="m_criarconta" id="m_criarconta" value="1" <? if(!isset($_POST['m_criarconta']) && empty($_POST) || isset($_POST['m_criarconta']) && !empty($_POST)) echo ' checked="checked" ';?>></div><div class="right"><?php echo getLinguas('key_shop_createaccount',$GLOBALS['site_lang'])?></div></label>
        					</div>
        					<?php }?>



					<!-- ENVIO -->

					<?php if (is_array($dados_cliente))
					{
					?>
    					<div class="panel-heading">
                            <h4 class="panel-title">
                                <span class="icon">
                                    <i class="fa fa-book"></i>
                                </span>
                                <span class="text"><?php echo getLinguas('key_info_envio',$GLOBALS['site_lang']);?></span>
                            </h4>

    					<!-- <h5 class="subtitulo_d_black"><?php echo getLinguas('key_info_envio',$GLOBALS['site_lang']);?></h5> -->
                        </div>
    					<p style="font-size:11px"><?php echo getLinguas('key_edereco_fatura_ou_novo',$GLOBALS['site_lang']);?></p>
    					<div class="form-group">
    						<?php
    						$ef=0;
    						$rs=getEnderecos($dados_cliente['cli_id'], 0);

							// echo 'ddd '.$m_end_entrega;
    						?>

    						<select title="Informações de Envio"  class="chzn-select" data-live-search="true" onchange="changeEndereco(2, '#envio-novo-endereco', this.value)" name="m_end_entrega"  style="width:100%;height:30px">
    						<?php if($rs->EOF()) {?><option value=""><?php echo getLinguas('key_escolha_endereco',$GLOBALS['site_lang']);?></option><?php }?>
    							<?php
    							while (!$rs->EOF())
    							{
    								$pais=country_name($rs->db_data['Pais']);
    								if ($m_end_entrega == 0) $m_pais=$rs->db_data['Pais'];
    								elseif ($m_end_entrega == $rs->db_data['ID']) $m_pais=$rs->db_data['Pais'];
    								if(!$m_end_entrega) echo "<option value=\"{$rs->db_data['ID']}\"  selected='selected'>{$rs->db_data['Nome']} {$rs->db_data['Apelido']}, {$rs->db_data['Morada']}, {$rs->db_data['Codigo_Postal']} {$rs->db_data['Cidade']}, {$pais}</option>";
    								else echo "<option value=\"{$rs->db_data['ID']}\" " . (($m_end_entrega == $rs->db_data['ID']) ? ' selected="selected" ' : '') . ">{$rs->db_data['Nome']} {$rs->db_data['Apelido']}, {$rs->db_data['Morada']}, {$rs->db_data['Codigo_Postal']} {$rs->db_data['Cidade']}, {$pais}</option>";
    								$ef++;
    								$rs->db_next();
    							}
    							$rs->db_close();
    							?>
    							<option value="-1">Novo endereço</option>
    						</select>
    					</div>
    					<div id="envio-novo-endereco" style="display:none">
    						<?php shopShowFormNovoEndereco('#envio-novo-endereco'); ?>
    					</div>
    					<?php }elseif(isset($_POST['m_dadosdiferentes'])){?>

    					<div class="panel-heading" style="padding: 10px 0;margin-top: 20px;">
                            <h4 class="panel-title">
                                <span class="icon">
                                    <i class="fa fa-book"></i>
                                </span>
                                <span class="text"><?php echo getLinguas('key_info_envio',$GLOBALS['site_lang']);?></span>
                            </h4>

                        <!-- <h5 class="subtitulo_d_black"><?php echo getLinguas('key_info_envio',$GLOBALS['site_lang']);?></h5> -->
                        </div>
    					<p style="font-size:11px"><?php echo getLinguas('key_nova_morada_entrega',$GLOBALS['site_lang']);?></p>

    					<div id="faturacao-novo-endereco" style="display:block">
    						<?php shopShowFormNovoEndereco('#envio-novo-endereco', 1, '2'); ?>
    					</div>


					<?php }?>
                    </div>
                    </div>

					<?php

					//calcula encomenda com produtos e com vouchers
					$totalEncomenda=calcularTotalEncomenda();
					/* Expedição */


					$portes=0;
					if(!isset($GLOBALS['carrinho_conf']) || isset($GLOBALS['carrinho_conf']) && $GLOBALS['carrinho_conf']['tem_multiportes'] == 0)
					{


						// echo 'xx'.$m_pais.'<br>';
						if ($metodoEnvioObj=getEncomendaMetodoExpedicao($m_metodoenvio, 1, $m_pais))
						{
							$m_metodoenvio=$metodoEnvioObj['ID'];
							showLayoutMetodosExpedicao($m_metodoenvio, 1, $m_pais);

							// SE NÃO EXISTIREM CONFIRGURAÇÕES DE MULTIPORTES ATIVAS VAMOS ATIVAR OS PORTES NORMAIS
							$portes=getPortesCarrinho($m_metodoenvio, $m_pais);
							$valor_portes_gratuitos=getPortesGratuitos();
							// echo $valor_portes_gratuitos;
							if ($totalEncomenda['TOTALCIVA'] >= $valor_portes_gratuitos && $valor_portes_gratuitos > 0)
							{
								$portes=0;
							}
						}
					}

					/* Pagamento */
					$taxas=0;
					if ($metodoPagamentoObj=getEncomendaMetodoPagamento($m_metodopagamento))
					{
						$m_metodopagamento=$metodoPagamentoObj['ID'];

						if($metodoPagamentoObj['metodo_taxa_tipo'] == 1)
						{
							$metodo_taxa2=calcula_desconto($totalEncomenda['TOTALCIVA'], $metodoPagamentoObj['Taxa']);
							$taxas += $metodo_taxa2;
						}
						else
						{
							$taxas += $metodoPagamentoObj['Taxa'];
						}


						showLayoutMetodosPagamento($m_metodopagamento);
					}


					/* LISTA DE PRODUTOS */
					// echo $portes.'xxx';
					linhas_encomenda($totalEncomenda, $n_enc, $shop, $portes, $taxas);


					?>
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <span class="icon">
                                    <i class="fa fa-book"></i>
                                </span>
                                <span class="text"><?php echo getLinguas('key_prod_obs',$GLOBALS['site_lang']);?></span>
                            </h4>
                        </div>
                        <div class="panel-body">
        					<div class="form-group">
        					<textarea title="Observações" id="m_observacoes" name="m_observacoes" class="form-control textarea-mobile" style="resize:none;" onchange="reload_shopping_cart();"><?php if (isset($_POST['m_observacoes'])) {echo $_POST['m_observacoes'];} ?></textarea>
        					</div>
        					<div class="form-group">
        						<div class="checkbox">
        							<label for="m_aceitarcompra">
        								<input type="checkbox" id="m_aceitarcompra" name="m_aceitarcompra" <? if (isset($_POST['m_aceitarcompra'])) {
        									echo ' checked="checked" ';
        								} ?>> <?php echo getLinguas('txt_aceito_cond',$GLOBALS['site_lang']);?>
        								<a class="fancybox2 pc" data-fancybox-type="iframe" href="ajax/condicoes_compra.php">(<?php echo getLinguas('txt_ver_cond',$GLOBALS['site_lang']);?>)</a>
                                        <a class="mobile" id="observacoes-button" href="javascript:;">(<?php echo getLinguas('txt_ver_cond',$GLOBALS['site_lang']);?>)</a>
        							</label>
        						</div>
        					</div>
                            <div class="form-group">
                                <div id="condicoes-compra-mobile" class="condicoes-compra-mobile"><?php show_content($GLOBALS['termos_page_id']); ?></div>
                            </div>
                        </div>
                    </div>



					<div class="clear" style="clear:both"></div>
					<div class="row botoes-cart">
					<!-- <div class="col-md-3 text-center">&nbsp;</div> -->
					<!-- <div class="col-md-3 text-center"><button type="button" class="button3" onclick="ImprimeHtml('shopping-cart')">Imprimir Carrinho</button></div> -->
					<div class="col-md-12 text-center"><input type="button" class="button3 btn-primary" value="<?php echo getLinguas('key_send_encomenda',$GLOBALS['site_lang']);?>" onclick="validar_encomenda();"></div>
					<!-- <div class="col-md-3 text-center">&nbsp;</div> -->
					</div>
				</div>


			</form>
			<form id="codigo_pro"><input type="hidden" value="" name="voucher_add" id="promo_voucher2"></form>
			<?php
		// }
		/* else
		{
			?><form action="<?php echo seo('pages.php?page_id=' . $GLOBALS['cart_purchage_id']); ?>" method="post" name="encomendas" id="encomendas"><?php
			$totalEncomenda=calcularTotalEncomenda();
			linhas_encomenda($totalEncomenda, $n_enc, $shop);

			if(!is_array($dados_cliente)){
			?>
				<div class="clear" style="clear:both"></div>
				<div class="row">
				<div class="col-md-3 text-center">&nbsp;</div>
				<div class="col-md-3 text-center"><button type="button" class="button3" onclick="ImprimeHtml('shopping-cart')">Imprimir Carrinho</button></div>
				<div class="col-md-3 text-center"><button type="button" class="button3" onclick="window.open('<?php echo seo('pages.php?page_id='.$GLOBALS['registo_page_id']);?>','_self')">Finalizar Encomenda</button></div>
				<div class="col-md-3 text-center">&nbsp;</div>
				</div>
			<?php
			}
			?></form><?php
		} */

		if(!isset($_POST['reload_cart'])) echo '<div class="clear" style="clear:both"></div></div>';
    }
	else
	{
        echo show_alerta2('<img src="layout/' . PROJETO . '/images/icon-empty-cart.png" alt="" />');
    }
}

function linhas_encomenda($totalEncomenda, $n_enc, $shop, $portes_total=0, $taxas=0)
{

	// $totalEncomenda=calcularTotalEncomenda();
	?>
	<script>
	function addProdutoExtra(prodid) {
		var qtd=1;
		$.ajax({
			type: "GET",
			url: "<?php echo seo('pages.php?page_id=' . $GLOBALS['cart_page_id'])?>",
			data: {prod_add: prodid, prod_add_obj: prodid, prod_add_qtd: qtd}
		}).done(function () {
			// document.encomendas.submit();
			reload_shopping_cart();
		});
	}
	function removerVoucherCart(chave) {
		$.ajax({
			type: "GET",
			url: "<?php echo seo('pages.php?page_id=' . $GLOBALS['cart_page_id'])?>",
			data: {delvoucher: chave}
		}).done(function () {
			// document.encomendas.submit();
			reload_shopping_cart();
		});
	}
	function removerProdutoCart(chave) {
		$.ajax({
			type: "GET",
			url: "<?php echo seo('pages.php?page_id=' . $GLOBALS['cart_page_id'])?>",
			data: {del: chave}
		}).done(function () {
			// document.encomendas.submit();
			reload_shopping_cart();
		});
	}
	function spinnerUpShop(id, prodid, i, garantia, porte)
		{
			 $.ajax({
		      type: "GET",
		      url: "<?php echo seo('pages.php?page_id='.$GLOBALS['cart_page_id'])?>",
		        data: { prod_add: prodid,prod_add_obj: prodid,prod_add_qtd:1, pos:i,'prod_garantia_add' : garantia ,'prod_porte_add' : porte }
		      }).done(function(){
		      	// document.encomendas.submit();
				reload_shopping_cart();
		      });
		}
		function garantia_shop_add(garantia_id, num, prod_id)
		{
			$.ajax({
		      type: "GET",
		      url: "<?php echo seo('pages.php?page_id='.$GLOBALS['cart_page_id'])?>",
		        data: { prod_garantia_add: (($('input[name=garantia_add_'+num+']').is(':checked')==true) ? garantia_id : 0), num : num}
		      }).done(function(){
		      	// document.encomendas.submit();
				reload_shopping_cart();
		      });
		}
		function porte_shop_add(porte_id, num, prod_id)
		{
			$.ajax({
		      type: "GET",
		      url: "<?php echo seo('pages.php?page_id='.$GLOBALS['cart_page_id'])?>",
		        data: { prod_porte_add: (($('input[name=porte_add_'+num+']').is(':checked')==true) ? porte_id : 0), num : num}
		      }).done(function(){
		      	// document.encomendas.submit();
				reload_shopping_cart();
		      });
		}
		function spinnerDownShop(id, prodid, i, garantia, porte)
		{
		    if(parseInt($("#"+id).val())<=1){
		      $("#"+id).val(1);
		    }else{
		    	$.ajax({
		      type: "GET",
		      url: "<?php echo seo('pages.php?page_id='.$GLOBALS['cart_page_id'])?>",
		        data: { prod_add: prodid,prod_add_obj: prodid, prod_add_qtd:-1, pos:i, 'prod_garantia_add' : garantia,'prod_porte_add' : porte}
		      }).done(function(){
		      	// document.encomendas.submit();
				reload_shopping_cart();
		      });

		    }
		}

		function opc(id)
		{


			if($('#'+id).is(':visible'))
			{
				$('#'+id).hide();
			}
			else
			{
				$('.tab-hidden').hide();
				$('#'+id).show();
			}
			return false;
		}
	<?php if(isset($_POST['submitform']) && $_POST['submitform'] > 0){?>$(document).ready(function () {  if ($(".encomendas").length > 0) window.scrollTo(0, <?php echo $_POST['submitform'];?>);});<?php }?>
	</script>
    <div class="panel panel-default">
        <div class="panel-heading">
            <h4 class="panel-title">
                <span class="icon">
                    <i class="fa fa-shopping-cart"></i>
                </span>
                <span class="text"><?=getLinguas('key_titulo_resumo_enc',$GLOBALS['site_lang'])?> </span>
            </h4>
        </div>
        <div class="panel-body">


        	<div class="shopping-cart" id="shopping-cart">

        		<div class="column-labels">
        		<label class="product-image"><?=getLinguas('key_imagem',$GLOBALS['site_lang'])?></label>
        		<label class="product-details"><?=getLinguas('key_prod_cart',$GLOBALS['site_lang'])?></label>
                <label class="product-price"><?=getLinguas('key_preco',$GLOBALS['site_lang'])?></label>
        		<label class="product-quantity"><?=getLinguas('key_quantidade',$GLOBALS['site_lang'])?></label>
        		<label class="product-removal"><?=getLinguas('key_remover',$GLOBALS['site_lang'])?></label>
        		<label class="product-line-price"><?=getLinguas('key_total',$GLOBALS['site_lang'])?></label>
        		</div>
        		<?php
        		$i=1;
        		$found=0;
        		$portes=0;
        		while ($i <= $n_enc && $found == 0)
        		{

        			$prod_id=$shop[$i][1];
        			$qtd=$shop[$i][2];
        			$tipo=$shop[$i][3];
        			$chave=$shop[$i][4];
        			$prod_obj=$shop[$i][5];
        			$opcoes=$shop[$i][6];
        			$opcoes_id=0;
        			$opcoes_id=(isset($shop[$i][7]) ? $shop[$i][7] : 0);
        			$garantia_id=0; $garantia_id=$shop[$i][8];
        			$porte_id=0; $porte_id=$shop[$i][9];

        			// echo $porte_id .'xxx<br>';

        			$info=get_produtc_info($prod_id);
        			if ($opcoes_id > 0) $info['prod_precos']=get_produtc_price_combo($prod_id, $opcoes_id);



                    $iva=intval($info['prod_precos']['IVA']);

        			$valorqtd=$info['prod_precos']['PVP'] * $qtd;
        			$oferta=0;

        			// PROMOCOES QUE O PRODUTO TEM
        			$arr_prom = showSalesPromotions($GLOBALS['proms'], $prod_id, $valorqtd);
					// print_r($arr_prom);

        			// EXTENSAO DE GARANTIA
        			$garantia=extensao_garantia_prod($info['prod_id'], $info['prod_precos']['PVP']);
        			$totalgarantia=0;
        			$titulo_garantia='Sem garantia extra';
        			if($garantia_id > 0)
        			{
        				for($a=0; $a<migration_count($garantia); $a++)
        				{
        					if($garantia_id == $garantia[$a]['id'])
        					{
        						$totalciva += ($garantia[$a]['valor'] * $qtd);
        						$totalgarantia=($garantia[$a]['valor'] * $qtd);
        						$titulo_garantia='Garantia Extra de '.$garantia[$a]['anos'].' '.($garantia[$a]['anos'] > 1 ? 'anos' : 'ano');
        					}
        				}
        			}


        			// Porte
        			if(isset($GLOBALS['carrinho_conf']) && $GLOBALS['carrinho_conf']['tem_multiportes'] == 1)
        			{
        				$totalporte=0;
        				$titulo_porte='';
        				$porte=multi_portes_prod($info['prod_id'], $info['prod_precos']['PVP']);
        				if($porte_id > 0)
        				{
        					for($a=0; $a<migration_count($porte); $a++)
        					{
        						if($porte_id == $porte[$a]['id'])
        						{
        							$portes += ($porte[$a]['valor'] * $qtd);
        							$totalporte=($porte[$a]['valor'] * $qtd);
        							$titulo_porte=$porte[$a]['titulo'];
        						}
        					}
        				}
        				elseif($porte_id == 0)
        				{
        					for($a=0; $a<migration_count($porte); $a++)
        					{
        						if($a == 0)
        						{
        							$portes += ($porte[$a]['valor'] * $qtd);
        							$porte_id=$porte[$a]['id'];
        							$totalporte=($porte[$a]['valor'] * $qtd);
        							$titulo_porte=$porte[$a]['titulo'];
        							break;
        						}
        					}
        				}

        			}


        		?>
        			<div class="product" <?php /* echo ($arr_prom['p_valor'] > 0 ? 'style="border-bottom:none"' : ''); */?>>
        			<div class="product-image">
        			<img src="<?php echo $info['prd_imgm_cart']; ?>" <?php echo (substr_count($info['prd_imgm_cart'], 'no_photo_cart.png') ? 'style="height:100px"' : '' ); ?>>
        			</div>
        			<div class="product-details">
        			<div class="product-title"><?php echo $info['prod_ref']; ?></div>
        			<p class="product-description"><?php echo rtrim(((isset($opcoes) && $opcoes != '') ? $info['prod_nome'] . ', ' . $opcoes : $info['prod_nome']),','); ?></p>
        			</div>
        			<div class="product-price"><?php
                        echo numberformat($info['prod_precos']['PVP']); ?> <?php if($info['prod_precos']['TEM_IVA'] == 0){ echo '*<br>*<span style="font-size:11px">'.$info['prod_precos']['IVA_TXT'].'</span>';}
                        //if($iva)echo '<br><span style="font-size:9px">IVA: '.$iva.'%</span>';
                    ?></div>
        			<div class="product-quantity">
        			<div class="produto_qtd">
        			<input class="HvMd"  name="cart_quantity[]" id="prod_qtd<?php echo $i?>" value="<?php echo $qtd?>"  style="float:left;padding:0;text-indent:0;text-align:center" readonly="readonly" />
        			<div class="spinnerwrapper">
        			<div class="spinnerup" onclick="spinnerUpShop('prod_qtd<?php echo $i?>','<?php echo $prod_id?>','<?php echo $i?>','<?php echo $garantia_id?>','<?php echo $porte_id?>');"></div>
        			<div class="spinnerdown" onclick="spinnerDownShop('prod_qtd<?php echo $i?>','<?php echo $prod_id?>','<?php echo $i?>','<?php echo $garantia_id?>','<?php echo $porte_id?>');"></div>
        			</div>
        			<input type="hidden" name="products_id[]" value="<?php echo $prod_id?>" />
        			</div>
        			</div>
        			<div class="product-removal">
        			<button class="remove-product" onclick="removerProdutoCart('<?php echo $chave?>');return false;">X</button>
        			</div>
        			<div class="product-line-price"><?php echo ($arr_prom['p_valor'] != ($info['prod_precos']['PVP'] * $qtd) ? '<strike>'.numberformat($info['prod_precos']['PVP'] * $qtd).'</strike>' : numberformat($info['prod_precos']['PVP'] * $qtd)); ?></div>

        			<?php
        			if(!empty($garantia) && migration_count($garantia) > 0)
        			{
        				if($garantia_id == 0){ $sz='color:#000;font-weight:bold;margin-bottom:0;padding:5px 10px;border:none;background:#EEE';}else{ $sz='margin-bottom:0;padding:5px 10px;border:none;margin-bottom:0';}
        				if($garantia_id == 0){ $sz2='color:#000;font-weight:bold'; $seleted='SELECIONADO';}else{ $sz2='font-weight:normal';$seleted='SELECIONAR';}

        				?>
        					<div class="clear"></div>
        					<div class="product2" onclick="opc('garant<?php echo $prod_id?>');return false;">
        					<div class="product-image">&nbsp;</div>
        					<div class="product-details"><div class="product-title2" style="font-size: 14px;"><i class="fa fa-caret-down" aria-hidden="true"></i> <?php echo getLinguas('key_ext_garantia',$GLOBALS['site_lang']);?>: <span style="font-size:12px; color:#000"><?php echo $titulo_garantia;?> (<?php echo numberformat($totalgarantia);?>)</span> - <span class="alterar"><?php echo getLinguas('key_alterar',$GLOBALS['site_lang']);?></span></div></div>
        					</div>
        					<div class="tab-hidden" style="display:none" id="garant<?php echo $prod_id?>">
        					<div class="product2" style="<?php echo $sz?>">

        					<div class="product-image">&nbsp;</div>
        					<div class="product-details">

        					<div class="clear"></div>
        					<div class="product-title" style="font-size: 12px;"><?php echo getLinguas('key_sem_ext_garantia',$GLOBALS['site_lang']);?></div>
        					</div>
        					<div class="product-price">&nbsp;</div>
        					<div class="product-quantity">&nbsp;</div>
        					<div class="product-removal"><label class="lbl_radio" for="garantia_<?php echo $i?>" style="width:auto;padding-right:20px;padding-bottom:0;background-position:right;font-size: 10px;margin-bottom:0;<?php echo $sz2?>"><input class="garantia_button" name="garantia_add_<?php echo $i?>" <?php if($garantia_id == 0){ echo 'checked="checked"';} ?> id="garantia_<?php echo $i?>" type="radio" value="0" onclick="garantia_shop_add('0','<?php echo $i;?>','<?php echo $prod_id?>')" /><?php echo $seleted;?></label></div>
        					<div class="product-line-price">&nbsp;</div>
        					</div>
        				<?php

        				for($a=0; $a<migration_count($garantia); $a++)
        				{
        					if($garantia_id > 0 && $garantia_id == $garantia[$a]['id']){ $sz='color:#000;font-weight:bold;padding:5px 10px;margin-bottom:0;background:#c0c0c0';}else{ $sz='padding:5px 10px;margin-bottom:0;';}
        					if($garantia_id > 0 && $garantia_id == $garantia[$a]['id']){ $sz2='color:#000;font-weight:bold;';$seleted='SELECIONADO';}else{ $sz2='font-weight:normal';$seleted='SELECIONAR';}
        					?>
        					<div class="clear"></div>
        					<div class="product2" style="<?php echo $sz?>">
        					<div class="product-image">&nbsp;</div>
        					<div class="product-details">
        					<div class="product-title">Garantia Extra de <?php echo $garantia[$a]['anos'].($garantia[$a]['anos'] > 1 ? ' anos' : ' ano');?> <span class="termos">(Li e aceito os <a href="<?php echo $garantia[$a]['termos'];?>" target="_blank"><u>Termos e Condições</u></a>)</span></div>

        					</div>
        					<div class="product-price"><?php echo numberformat($garantia[$a]['valor'])?></div>
        					<div class="product-quantity text-center">&nbsp;</div>
        					<div class="product-removal"><label class="lbl_radio" for="garantia_<?php echo $garantia[$a]['id'];?>_<?php echo $i?>" style="width:auto;padding-right:20px;padding-bottom:0;background-position:right;font-size: 10px;margin-bottom:0;font-weight:normal;<?php echo $sz2?>"><input class="garantia_button" name="garantia_add_<?php echo $i?>" <?php if($garantia_id > 0 && $garantia_id == $garantia[$a]['id']){ echo 'checked="checked"';} ?> id="garantia_<?php echo $garantia[$a]['id'];?>_<?php echo $i?>" type="radio" value="<?php echo $garantia[$a]['id'];?>" onclick="garantia_shop_add('<?php echo $garantia[$a]['id'];?>','<?php echo $i;?>','<?php echo $prod_id?>')" /><?php echo $seleted;?></label></div>
        					<div class="product-line-price"><?php echo numberformat($garantia[$a]['valor'] * $qtd)?>&nbsp;</div>
        					</div>
        				<?php
        				}
        				?><div class="clear"></div></div><?php
        			}
        			if(isset($GLOBALS['carrinho_conf']) && $GLOBALS['carrinho_conf']['tem_multiportes'] == 1)
        			{
        				if(!empty($porte) && migration_count($porte) > 0)
        				{
        					if($porte_id == 0){ $sz='color:#000;font-weight:bold;margin-bottom:0;padding:5px 10px;border:none';}else{ $sz='margin-bottom:0;padding:5px 10px;border:none;margin-bottom:0';}
        					if($porte_id == 0){ $sz2='color:#000;font-weight:bold'; $seleted='SELECIONADO';}else{ $sz2='font-weight:normal';$seleted='SELECIONAR';}

        					?>
        						<div class="clear"></div>
        						<div class="product2" onclick="opc('port<?php echo $prod_id?>');">
        						<div class="product-image">&nbsp;</div>
        						<div class="product-details"><div class="product-title2" style="font-size: 14px;"><i class="fa fa-caret-down" aria-hidden="true"></i> <?php echo getLinguas('key_entrega_produto',$GLOBALS['site_lang']);?>: <span style="font-size:12px; color:#000"><?php echo $titulo_porte;?> (<?php echo numberformat($totalporte);?>)</span> - <span class="alterar"><?php echo getLinguas('key_alterar',$GLOBALS['site_lang']);?></span></div></div>

        						</div>
        						<div class="tab-hidden" style="display:none" id="port<?php echo $prod_id?>">
        					<?php

        					for($a=0; $a<migration_count($porte); $a++)
        					{
        						if($porte_id > 0 && $porte_id == $porte[$a]['id']){ $sz='color:#000;font-weight:bold;padding:5px 10px;margin-bottom:0;background:#c0c0c0';}else{ $sz='padding:5px 10px;margin-bottom:0';}
        						if($porte_id > 0 && $porte_id == $porte[$a]['id']){ $sz2='color:#000;font-weight:bold;';$seleted='SELECIONADO';}else{ $sz2='font-weight:normal';$seleted='SELECIONAR';}
        					?>
        						<div class="clear"></div>
        						<div class="product2" style="<?php echo $sz?>">
        						<div class="product-image">&nbsp;</div>
        						<div class="product-details">
        						<div class="product-title"><?php echo $porte[$a]['titulo'];?> <span class="termos">(<a href="<?php echo $porte[$a]['termos'];?>" target="_blank"><u><?php echo getLinguas('key_termos',$GLOBALS['site_lang']);?></u></a>)</span></div>
        						</div>
        						<div class="product-price"><?php echo numberformat($porte[$a]['valor'])?></div>
        						<div class="product-quantity text-center">&nbsp;</div>
        						<div class="product-removal"><label class="lbl_radio" for="porte_<?php echo $porte[$a]['id'];?>_<?php echo $i?>" style="width:auto;padding-right:20px;padding-bottom:0;background-position:right;font-size: 10px;margin-bottom:0;font-weight:normal;<?php echo $sz2?>"><input class="porte_button" name="porte_add_<?php echo $i?>" <?php if($porte_id > 0 && $porte_id == $porte[$a]['id']){ echo 'checked="checked"';} ?> id="porte_<?php echo $porte[$a]['id'];?>_<?php echo $i?>" type="radio" value="<?php echo $porte[$a]['id'];?>" onclick="porte_shop_add('<?php echo $porte[$a]['id'];?>','<?php echo $i;?>','<?php echo $prod_id?>')" /><?php echo $seleted;?></label></div>
        						<div class="product-line-price"><?php echo numberformat($porte[$a]['valor'] * $qtd)?>&nbsp;</div>
        						</div>


        					<?php
        					}
        					?><div class="clear"></div></div><?php
        				}
        			}
        			?></div><?php
        			if ($arr_prom['p_html'])
        			{
        				echo $arr_prom['p_html'];
        			}
        			if ($oferta)
        			{
        				$infooferta = get_produtc_info($oferta);
        				?>
        				<div class="product">
        				<div class="product-image">
        				&nbsp;
        				</div>
        				<div class="product-details">
        				<div class="product-title"><?php echo $infooferta['prod_ref']; ?></div>
        				<p class="product-description"><?php echo $infooferta['prod_nome']; ?></p>
        				</div>
        				<div class="product-price"><?php echo numberformat(0, 2) ?></div>
        				<div class="product-quantity">
        				&nbsp;
        				</div>
        				<div class="product-removal">
        				<button class="remove-product">
        				Remove
        				</button>
        				</div>
        				<div class="product-line-price">Oferta</div>
        				</div>

        				<?php
        			}

        			$i++;
        		}
				$offer_arr=showSalesPromotions_offer($GLOBALS['proms']);
				if ($offer_arr['p_html_offers'])
				{
					echo $offer_arr['p_html_offers'];
				}
        		if(isset($GLOBALS['carrinho_conf']) && $GLOBALS['carrinho_conf']['tem_multiportes'] == 1)
        		{
        			$valor_portes_gratuitos=getPortesGratuitos();

        			if ($totalEncomenda['TOTALCIVA'] >= $valor_portes_gratuitos && $valor_portes_gratuitos > 0)
        			{
        				$portes=0;
        			}
        		}
        		if($portes > 0) $portes_total=$portes;
        		?>

        		<div class="totals form-horizontal qc-totals">
                    <div class="totals-item">
                        <label><?=getLinguas('key_Subtotal',$GLOBALS['site_lang'])?></label>
                        <div class="totals-value" id="cart-subtotal"><?php echo numberformat($totalEncomenda['TOTALCIVA'], 2); ?></div>
                    </div>

                    <!-- <div class="totals-item">
                		<label><?=getLinguas('key_Subtotal',$GLOBALS['site_lang'])?> (SEM IVA)</label>
                		<div class="totals-value" id="cart-subtotal"><?php echo numberformat($totalEncomenda['TOTALSIVA'], 2); ?></div>
            		</div>
            		<div class="totals-item">
                		<label><?=getLinguas('key_prod_iva',$GLOBALS['site_lang'])?></label>
                		<div class="totals-value" id="cart-tax"><?php echo numberformat($totalEncomenda['TOTALIVA'], 2) ?></div>
            		</div> -->
            		<div class="totals-item">
                		<label><?=getLinguas('key_portes',$GLOBALS['site_lang'])?></label>
                		<div class="totals-value" id="cart-shipping"><?php echo numberformat($portes_total, 2); ?></div>
            		</div>
            		<div class="totals-item" style="display:none">
                		<label><?=getLinguas('key_prod_taxa',$GLOBALS['site_lang'])?></label>
                		<div class="totals-value" id="cart-tax"><?php echo numberformat($taxas, 2) ?></div>
            		</div>
            		<div class="totals-item totals-item-total">
                        <label><strong><?=getLinguas('key_total',$GLOBALS['site_lang'])?> A PAGAR (COM IVA)</strong></label>
                        <div class="totals-value" id="cart-total"><strong><?php echo numberformat(($totalEncomenda['TOTALCIVA'] - $totalEncomenda['DESCONTOS']) + $portes_total + $taxas, 2); ?></strong></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
	<?php
}

function calcularTotalEncomenda()
{
    $n_enc=$GLOBALS['n_enc'];
    $shop=$GLOBALS['shop'];
    $n_voucher=$GLOBALS['n_voucher'];
    $voucher=$GLOBALS['voucher'];

    $descontos=0;
    $totalsiva=0;
    $totalciva=0;
    $totaliva=0;
    $result=array('TOTALIVA' => $totaliva, 'TOTALCIVA' => $totalciva, 'TOTALSIVA' => $totalsiva, 'DESCONTOS' => $descontos);

    $i=1;
    $found=0;

    while ($i <= $n_enc && $found == 0)
	{
		$prod_id=$shop[$i][1];
		$qtd=$shop[$i][2];
		$tipo=$shop[$i][3];
		$chave=$shop[$i][4];
		$prod_obj=$shop[$i][5];
		$opcoes=$shop[$i][6];
		$opcoes_id=0;
		$opcoes_id=(isset($shop[$i][7]) ? $shop[$i][7] : 0);
		$garantia_id=0; $garantia_id=(isset($shop[$i][9]) ? $shop[$i][8] : 0);
		$porte_id=0; $porte_id=$shop[$i][9];

		$info=get_produtc_info($prod_id);
		// echo '<pre>';
		// print_r($info);
		// echo '</pre>';
		// if ($opcoes_id > 0) $info['prod_precos']=get_produtc_price_combo($prod_id, $opcoes_id);

        $valorqtd=$info['prod_precos']['PVP'] * $qtd;

        // PROMOCOES QUE O PRODUTO TEM
        $arr_prom=showSalesPromotions($GLOBALS['proms'], $prod_id, $valorqtd);

        /* $iva=$info['prod_precos']['IVA'];
        if ($iva <= 0) {
            $iva=$GLOBALS['iva_default'];
        } */

		$iva = $info['prod_precos']['IVA'];
		//echo 'iva: '.$iva;
        // if ($iva <= 0) {
            // $iva = $GLOBALS['iva_default'];
        // }


        if ($GLOBALS['produtos_com_iva'] == 1)
		{
            if ($arr_prom['p_valor'] > 0) {
                $totalsiva += $arr_prom['p_valor'];
            } else {
                $totalsiva += $valorqtd;
            }

            if ($iva > 0)
			{
                $iva = 1 + (floatval($iva) / 100);
                if ($arr_prom['p_valor'] > 0) {
                    $pciva = (($arr_prom['p_valor']) * $iva);
                } else {
                    $pciva = ($info['prod_precos']['PVP'] * $iva);
                }
            }
			 else
			{
                $iva = 1 + (floatval($iva) / 100);
                if ($arr_prom['p_valor'] > 0) {
                    $pciva = (($arr_prom['p_valor']) * $iva);
                } else {
                    $pciva = ($info['prod_precos']['PVP'] * $iva);
                }
            }

            $totalciva += $pciva;
        }
		else
		{
            if ($arr_prom['p_valor'] > 0) {
                $totalciva += $arr_prom['p_valor'];
            } else {
                $totalciva += $valorqtd;
            }

            if ($iva > 0) {
                $iva = 1 + (floatval($iva) / 100);
                if ($arr_prom['p_valor'] > 0) {
                    $psiva = (($arr_prom['p_valor']) / $iva);
                } else {
                    $psiva = ($info['prod_precos']['PVP'] / $iva);
                }
            } else {
                $iva = 1 + (floatval($iva) / 100);
                if ($arr_prom['p_valor'] > 0) {
                    $psiva = (($arr_prom['p_valor']) / $iva);
                } else {
                    $psiva = ($info['prod_precos']['PVP'] / $iva);
                }
            }

            $totalsiva += $psiva;
        }

		// EXTENSAO DE GARANTIA
		$garantia=extensao_garantia_prod($info['prod_id'], $info['prod_precos']['PVP']);
		if($garantia_id > 0)
		{
			for($a=0; $a<migration_count($garantia); $a++)
			{
				if($garantia_id == $garantia[$a]['id'])
				{
					$totalciva += ($garantia[$a]['valor'] * $qtd);
					// echo $garantia[$a]['valor'].'<br>';
					 $totalsiva += ($garantia[$a]['valor'] / $iva);
					// $psiva=(($arr_prom['p_valor']) / $iva);
					// $totalgarantia += ($garantia[$a]['valor'] * $qtd);
				}
			}
		}


		// Porte
		/* $porte=multi_portes_prod($info['prod_id'], $info['prod_precos']['PVP']);
		if($porte_id > 0)
		{
			for($a=0; $a<count($porte); $a++)
			{
				if($porte_id == $porte[$a]['id'])
				{
					$totalciva += ($porte[$a]['valor'] * $qtd);
					$totalsiva += ($porte[$a]['valor'] / $iva);
				}
			}
		} */

        $i++;
    }

	// echo $totalciva;
    $totaliva=$totalciva - $totalsiva;
    $result['TOTALIVA']=$totaliva;
    $result['TOTALCIVA']=$totalciva;
    $result['TOTALSIVA']=$totalsiva;

    $i=1;
    $found=0;
    while ($i <= $n_voucher && $found == 0)
	{
        $voucher_code=$voucher[$i][1];
        $valor_dif=0;
        $info=get_voucher_info($voucher_code);
        if ($info['voucher_type'] != 1)
		{
            $valor_dif=calcula_desconto($totalciva, $info['voucher_discount']);
        }

        if ($info['voucher_type'] == 0 || $info['voucher_type'] == 2 || $info['voucher_type'] == 3)
		{
            $descontos += $valor_dif;
        }

        $i++;
    }


	// echo $descontos;

    //TODO ACRESCENTAR OS PONTOS

    $result['DESCONTOS']=$descontos;


    return $result;
}


function shopShowFormNovoEndereco($wrapperId, $naologado=0, $ext='')
{
    $rs=new Dataobj();
    $db_link=db_opendb_conection($GLOBALS['DB_host'], $GLOBALS['DB_user'], $GLOBALS['DB_pass']);


	$m_nome 			= db_real_escape_string($_POST['m_nome']);
	$m_apelido 			= db_real_escape_string($_POST['m_apelido']);
	$m_email 			= db_real_escape_string($_POST['m_email']);
	$m_contribuinte 	= db_real_escape_string($_POST['m_contribuinte']);
	$m_pais 			= (isset($_POST['m_pais']) && ($_POST['m_pais']) > 0 ? db_real_escape_string($_POST['m_pais']) : 165);
	$m_morada 			= db_real_escape_string($_POST['m_morada']);
	$m_cidade 			= db_real_escape_string($_POST['m_cidade']);
	$m_codpos 			= db_real_escape_string($_POST['m_codigo_postal']);
	$m_telefone 		= db_real_escape_string($_POST['m_telefone']);

	$m2_nome 			= db_real_escape_string($_POST['m2_nome']);
	$m2_apelido 		= db_real_escape_string($_POST['m2_apelido']);
	$m2_morada 			= db_real_escape_string($_POST['m2_morada']);
	$m2_pais 			= (isset($_POST['m2_pais']) && ($_POST['m2_pais']) > 0 ? db_real_escape_string($_POST['m2_pais']) : 165);
	$m2_cidade 			= db_real_escape_string($_POST['m2_cidade']);
	$m2_codpos 			= db_real_escape_string($_POST['m2_codigo_postal']);
	$m2_telefone 		= db_real_escape_string($_POST['m2_telefone']);

	if($ext)
	{
		$m_nome=$m2_nome;
		$m_apelido=$m2_nome;
		$m_contribuinte=$m2_contribuinte;
		$m_pais=$m2_pais;
		$m_morada=$m2_morada;
		$m_cidade=$m2_cidade;
		$m_codpos=$m2_codpos;
		$m_telefone=$m2_telefone;
	}

    ?>
    <div class="row">
        <div class="col-md-12 hidden">
			<div class="form-group">

				<input type="text" class="form-control" id="m_designacao" name="m_designacao" value="">
			</div>
		</div>
		<div class="col-md-6">
			<div class="form-group">
				<label for="m<?php echo $ext;?>_morada"><?php echo getLinguas('key_nome',$GLOBALS['site_lang']); ?> <span class="mandatory">*</span></label>
				<input type="text" class="form-control" id="m<?php echo $ext;?>_nome" name="m<?php echo $ext;?>_nome" value="<?php echo $m_nome;?>">
			</div>
		</div>

		<div class="col-md-6">
			<div class="form-group">
			<label for="m<?php echo $ext;?>_morada"><?php echo getLinguas('key_apelido',$GLOBALS['site_lang']); ?></label>
				<input type="text"  class="form-control" id="m<?php echo $ext;?>_apelido" name="m<?php echo $ext;?>_apelido" value="<?php echo $m_apelido;?>">
			</div>
		</div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="m<?php echo $ext;?>_morada"><?php echo getLinguas('key_morada',$GLOBALS['site_lang']); ?> <span class="mandatory">*</span></label>
                <input type="text" maxlength="55" class="form-control" id="m<?php echo $ext;?>_morada" name="m<?php echo $ext;?>_morada" value="<?php echo $m_morada;?> ">
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="m<?php echo $ext;?>_codigo_postal"><?php echo getLinguas('key_codpos',$GLOBALS['site_lang']); ?> <span class="mandatory">*</span></label>
                <input type="text" class="form-control" id="m<?php echo $ext;?>_codigo_postal" name="m<?php echo $ext;?>_codigo_postal" value="<?php echo $m_codpos;?>">
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="m<?php echo $ext;?>_cidade"><?php echo getLinguas('key_cidade',$GLOBALS['site_lang']); ?> <span class="mandatory">*</span></label>
                <input type="text" class="form-control" id="m<?php echo $ext;?>_cidade" name="m<?php echo $ext;?>_cidade" value="<?php echo $m_cidade;?>">
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="m<?php echo $ext;?>_pais">
                    <?php echo getLinguas('key_pais',$GLOBALS['site_lang']); ?>
                    <span class="mandatory">*</span> </label> <select class="form-control" name="m<?php echo $ext;?>_pais" id="m<?php echo $ext;?>_pais" style="height:27px" <?php if(($naologado==1 && $ext=='2' && isset($_POST['m_dadosdiferentes']) && !empty($_POST['m_dadosdiferentes'])) || ($naologado==1 && $ext=='' && !isset($_POST['m_dadosdiferentes']))){echo 'onchange="reload_shopping_cart();"';}?>>
                    <?php
                    // $sql="SELECT c.zone_id,czl.zone_name FROM country_zones AS c INNER JOIN country_zones_lang AS czl ON c.zone_id=czl.zone_id WHERE czl.zone_lang='{$GLOBALS['site_lang']}' AND c.zone_visible=1 ORDER BY czl.zone_name ASC";
					$sql="SELECT distinct c.zone_id, czl.zone_name FROM country_zones AS c INNER JOIN country_zones_lang AS czl ON c.zone_id=czl.zone_id WHERE czl.zone_lang='{$GLOBALS['site_lang']}' AND c.zone_visible=1 ORDER BY czl.zone_name ASC";
                    $rs->db_open($db_link, $GLOBALS['DB_name'], $sql);
                    while (!$rs->EOF())
					{
                        $zone_name=$rs->db_data['zone_name'];
                        $zone_id=$rs->db_data['zone_id'];
                        ?>
                        <option value="<?php echo $zone_id; ?>" <?php if($m_pais==$zone_id){ echo 'selected="selected"';}?>><?php echo $zone_name; ?></option>
                        <?php
                        $rs->db_next();
                    }
                    $rs->db_close();
                    ?></select>
            </div>
        </div>

		<?php if($ext==''){?>
		<div class="col-md-6">
			<div class="form-group">
			<label for="m<?php echo $ext;?>_nif"><?php echo getLinguas('key_doc_identidade',$GLOBALS['site_lang']); ?></label>
				<input type="text" class="form-control" id="m<?php echo $ext;?>_contribuinte" name="m<?php echo $ext;?>_contribuinte" value="<?php echo $m_contribuinte;?>">
			</div>
		</div>
		<?php }/* else{?>
		<div class="col-md-6">
			<div class="form-group">
			<label for="m<?php echo $ext;?>_email">Email <span class="mandatory">*</span></label>
				<input type="text" class="form-control" id="m_email" name="m_email" value="<?php echo $m_email;?>">
			</div>
		</div>
		<?php } */?>

        <div class="col-md-6">
            <div class="form-group">
                <label for="m<?php echo $ext;?>_telefone"><?php echo getLinguas('key_tel',$GLOBALS['site_lang']); ?></label>
                <input type="text" class="form-control" id="m<?php echo $ext;?>_telefone" name="m<?php echo $ext;?>_telefone" value="<?php echo $m_telefone;?>">
            </div>
        </div>
		<?php if($ext==''){?>
		<div class="col-md-6">
			<div class="form-group">
			<label for="m<?php echo $ext;?>_email"><?php echo getLinguas('key_email',$GLOBALS['site_lang']); ?> <span class="mandatory">*</span></label>
				<input type="text" class="form-control" id="m_email" name="m_email" value="<?php echo $m_email;?>">
			</div>
		</div>

		<?php }?>

		<?php if($naologado == 0){?>
        <div class="col-md-12">
            <input style="margin-right:10px" type="button" value="&lt; VOLTAR" class="button3" onclick="$('<?php echo $wrapperId; ?>').hide();">
            <input type="button" value="CRIAR" class="button3" onclick="validarNovoEndereco('<?php echo $wrapperId; ?>');">
        </div>
		<?php }?>
    </div><br>
    <?php
}

function carrinho_change()
{
    global $site_http_url, $iva_default;

    if (isset($_POST['finalizar']) && $_POST['finalizar'] == 1 && isset($_GET['enc_token']) && isset($_GET['id_enc']) && $_GET['id_enc'] > 0) {
        $rs_metodos=new Dataobj;
        $rs_cliente=new Dataobj;
        $rs=new Dataobj;
        $db_link=db_opendb_conection($GLOBALS['DB_host'], $GLOBALS['DB_user'], $GLOBALS['DB_pass']);

        $id_enc=$_GET['id_enc'];
        $enc_token=$_GET['enc_token'];


        //metodo de pagamento
        $m_pagamento=db_real_escape_string($_POST['pagamento']);
        //metodo de envio
        $m_metodoenvio=db_real_escape_string($_POST['m_metodoenvio']);


        $sql='SELECT * FROM encomendas WHERE ID="' . $id_enc . '" AND enc_token="' . $enc_token . '" AND Estado=""';
        $rs->db_open($db_link, $GLOBALS['DB_name'], $sql);
        if (!$rs->EOF()) {

            //metodo de pagamento
            $m_pagamento_old=$rs->db_data['Metodo_pagamento'];
            //metodo de envio
            $m_metodoenvio_old=$rs->db_data['Metodo_envio'];
            $m2_pais=$rs->db_data['enc_Pais_ent'];
            $taxa_old=$rs->db_data['Taxas'];
            $portes_old=$rs->db_data['Portes'];
            $TotalDocComIva_old=$rs->db_data['TotalDocComIva'];


            $totalnovo=$TotalDocComIva_old - $taxa_old - $portes_old;


            $portes=getPortesCarrinho($m_metodoenvio, $m2_pais, 1, $id_enc);
            $totalnovo += $portes;


            //TAXAS
            $rsmetodo=getMetodoPagamentoById($m_pagamento);
            if (!$rsmetodo->EOF()) {
                $taxas=$rsmetodo->db_data['Taxa'];
                $totalnovo += $taxas;
            }
            $rsmetodo->db_close();

            $sql='UPDATE encomendas SET Metodo_pagamento="' . $m_pagamento . '",Metodo_envio="' . $m_metodoenvio . '",TotalDocComIva="' . $totalnovo . '",Taxas="' . $taxas . '",Portes="' . $portes . '" WHERE ID="' . $id_enc . '"  AND enc_token="' . $enc_token . '"';
            $res=Runquery($db_link, $GLOBALS['DB_name'], $sql);


            //enviarEmailCliente($id_enc,"Muito obrigado pela sua encomenda. <br/><br/>Caso Pretenda não consiga pagar com o método de pagamento que escolheu, pode sempre voltar a alterar através do seguinte link: ".seo('pages.php?page_id='.$GLOBALS['cartchange_page_id']).'?id_enc='.$id_enc.'&enc_token='.$enc_token.'<br/><br/>De seguida é apresentado um resumo da sua compra.');


            //METODOS DE PAGAMENTO
            tratarMetodosPagamento($id_enc, $m_pagamento, $totalnovo);


        }
        $rs->db_close();


    } elseif (isset($_GET['enc_token']) && isset($_GET['id_enc']) && $_GET['id_enc'] > 0) {
        $id_enc=$_GET['id_enc'];
        $enc_token=$_GET['enc_token'];

        global $DB_host,$DB_user,$DB_pass, $DB_name, $log2, $site_lang;
        $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
        $deixa=0;
        $rs=new Dataobj;
        $rs2=new Dataobj;
        $rs3=new Dataobj;
        $rs_metodos=new Dataobj;
        $rs_paises=new Dataobj;


        $sql='SELECT * FROM encomendas WHERE ID="' . $id_enc . '" AND enc_token="' . $enc_token . '" AND Estado=""';
        $rs->db_open($db_link, $DB_name, $sql);
        if (!$rs->EOF()) {
            $IDb=$rs->db_data['ID'];
            // Dados para faturacao
            $m_nome=$rs->db_data['enc_Nome'];
            $m_apelido=$rs->db_data['enc_Apelido'];
            $m_email=$rs->db_data['enc_Email'];
            $m_telefone=$rs->db_data['enc_Telefone'];
            $m_contribuinte=$rs->db_data['enc_Nif'];
            $m_pais=$rs->db_data['enc_Pais'];
            $m_morada=$rs->db_data['enc_Morada'];
            $m_cidade=$rs->db_data['enc_Cidade'];
            $m_datanascimento=$rs->db_data['enc_DataNascimento'];
            $m_sexo=$rs->db_data['enc_Sexo'];
            $m_codpos=$rs->db_data['enc_Codigo_Postal'];
            // Dados para entrega
            $m2_nome=$rs->db_data['enc_Nome_ent'];
            $m2_apelido=$rs->db_data['enc_Apelido_ent'];
            $m2_morada=$rs->db_data['enc_Morada_ent'];
            $m2_pais=$rs->db_data['enc_Pais_ent'];
            $m2_cidade=$rs->db_data['enc_Cidade_ent'];
            $m2_codpos=$rs->db_data['enc_Codigo_Postal_ent'];

            //metodo de pagamento
            $m_pagamento=$rs->db_data['Metodo_pagamento'];
            //metodo de envio
            $m_metodoenvio=$rs->db_data['Metodo_envio'];
            $m_observacoes=$rs->db_data['Obs'];

            //EMBRULHO
            $m_embrulhar=$rs->db_data['embrulhar'];
            $embrulho_msg=$rs->db_data['embrulho_msg'];

            $TotalDocComIva_old=$rs->db_data['TotalDocComIva'];
            $taxa_old=$rs->db_data['Taxas'];
            $portes_old=$rs->db_data['Portes'];

            $TotalDocComIva=$TotalDocComIva_old - $taxa_old - $portes_old;

            $TotalDocIva=$rs->db_data['TotalDocIva'];
            $TotalIva=$rs->db_data['TotalIva'];

            if ($m_nome != $m2_nome || $m_apelido != $m2_apelido || $m_morada != $m2_morada || $m_pais != $m2_pais || $m_cidade != $m2_cidade || $m_codpos != $m2_codpos) {
                $m_dadosdiferentes=1;
            } else {
                $m_dadosdiferentes=0;
            }
        } else {
            echo '<script>window.open(\'' . $site_http_url . 'index.php\',\'_self\')</script>';
            exit;
        }
        $rs->db_close();


        ?>
        <script type="text/javascript">
            function getCheckedValue(radioObj) {
                if (!radioObj) return "";
                var radioLength=radioObj.length;
                if (radioLength == undefined) {
                    if (radioObj.checked) return radioObj.value;
                    else return "";
                }
                for (var i=0; i < radioLength; i++) {
                    if (radioObj[i].checked) return radioObj[i].value;
                }
                return "";
            }
            function validar_encomenda() {
                var validado=true;
                var cor="#ffffe5";
                var cor2="#FFFFFF";
                if (document.getElementById('metodos_pagamento')) {
                    var metodo_pagamento=getCheckedValue(document.forms['encomendas'].elements['pagamento']);
                    if (metodo_pagamento == "") {
                        Apprise("<?php echo getLinguas('key_shop_msg2',$GLOBALS['site_lang'])?>");
                        validado=false;
                        return false;
                    }
                }
                if (document.getElementById('metodos_envio')) {
                    var metodo_envio=getCheckedValue(document.forms['encomendas'].elements['m_metodoenvio']);
                    if (metodo_envio == "") {
                        Apprise("<?php echo getLinguas('key_shop_msg2_envio',$GLOBALS['site_lang'])?>");
                        validado=false;
                        return false;
                    }
                }


                if (validado) {
                    document.getElementById('finalizar').value=1;
                    document.encomendas.submit();
                }

            }
        </script>
        <form action="<? echo seo('pages.php?page_id=' . $GLOBALS['cartchange_page_id']) . '?id_enc=' . $id_enc . '&enc_token=' . $enc_token; ?>" method="post" name="encomendas" id="encomendas" class="shopform" onsubmit="return validar_encomenda()">
            <input type="hidden" name="finalizar" id="finalizar" value="0"/>

            <div class="shop_left_top">
                <div class="titulo_pagina"><?php echo getLinguas('key_shop_title',$GLOBALS['site_lang']) ?></div>
                <br>
                <div style="font-size:19px;color:#6E6E6E"><?php echo getLinguas('key_shop_subtitle',$GLOBALS['site_lang']) ?></div>
                <div style="font-size:13px;color:#6E6E6E"><?php echo getLinguas('key_shop_subtitle2',$GLOBALS['site_lang']) ?></div>
                <? /*<br>*/
                ?>
                <br>
                <table width="950" border="0" cellpadding="0" cellspacing="5">
                    <tr>
                        <td class="HvMd" style="color:#969696;font-size:13px"><?php echo getLinguas('key_nome',$GLOBALS['site_lang']) ?>*
                        </td>
                        <td rowspan="21" width="26">&nbsp;</td>
                        <td class="HvMd" style="color:#969696;font-size:13px"><?php echo getLinguas('key_apelido',$GLOBALS['site_lang']) ?>*
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <input class="inputregisto" style="width:710px" type="text" name="m_nome" id="m_nome" value="<?php echo $m_nome ?>" disabled="disabled">
                        </td>
                        <td>
                            <input class="inputregisto" style="width:185px" type="text" name="m_apelido" id="m_apelido" value="<?php echo $m_apelido ?>" disabled="disabled">
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3">&nbsp;</td>
                    </tr>
                    <tr>
                        <td class="HvMd" style="color:#969696;font-size:13px" valign="bottom"><?php echo getLinguas('key_email',$GLOBALS['site_lang']) ?>*
                        </td>
                        <td class="HvMd" style="color:#969696;font-size:13px"><?php echo getLinguas('key_movel',$GLOBALS['site_lang']) ?>*
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <input class="inputregisto" style="width:710px" type="text" name="m_email" id="m_email" value="<?php echo $m_email ?>" disabled="disabled">
                        </td>
                        <td>
                            <input class="inputregisto" style="width:185px" type="text" name="m_telefone" id="m_telefone" value="<?php echo $m_telefone ?>" disabled="disabled">
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3">&nbsp;</td>
                    </tr>
                    <tr>
                        <td class="HvMd" style="color:#969696;font-size:13px"><?php echo getLinguas('key_nif',$GLOBALS['site_lang']) ?><? if ($GLOBALS['nif_mandatory'] == 1) { ?>*<? } ?></td>
                        <td class="HvMd" style="color:#969696;font-size:13px"><?php echo getLinguas('key_pais',$GLOBALS['site_lang']) ?>*
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <input class="inputregisto" style="width:710px" type="text" name="m_contribuinte" id="m_contribuinte" value="<?php echo $m_contribuinte ?>" disabled="disabled">
                        </td>
                        <td>
                            <select class="inputregisto HvMd" style="width:195px" name="m_pais" id="m_pais" disabled="disabled">
                                <?
                                $sql='SELECT c.zone_id,czl.zone_name FROM country_zones AS c INNER JOIN country_zones_lang AS czl ON c.zone_id=czl.zone_id WHERE czl.zone_lang="' . $site_lang . '" AND zone_visible=1 ORDER BY czl.zone_name ASC';
                                $rs_paises->db_open($db_link, $DB_name, $sql);
                                while (!$rs_paises->EOF()) {
                                    $zone_name=$rs_paises->db_data['zone_name'];
                                    $zone_id=$rs_paises->db_data['zone_id'];
                                    echo '<option value="' . $zone_id . '" ';
                                    if (!$m_pais) {
                                        $m_pais=165;
                                    }
                                    if ($m_pais == $zone_id) {
                                        echo 'selected="selected"';
                                        $m_pais_nome=$zone_name;
                                    }
                                    echo '>' . $zone_name . '</option>';

                                    $rs_paises->db_next();
                                }
                                $rs_paises->db_close();
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3">&nbsp;</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="HvMd" style="color:#969696;font-size:13px"><?php echo getLinguas('key_morada',$GLOBALS['site_lang']) ?>*
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3">
                            <input class="inputregisto" style="width:100%" type="text" name="m_morada" id="m_morada" value="<?php echo $m_morada ?>" disabled="disabled">
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3">&nbsp;</td>
                    </tr>
                    <tr>
                        <td class="HvMd" style="color:#969696;font-size:13px"><?php echo getLinguas('key_cidade',$GLOBALS['site_lang']) ?>*
                        </td>
                        <td class="HvMd" style="color:#969696;font-size:13px"><?php echo getLinguas('key_codpos',$GLOBALS['site_lang']) ?>*
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <input class="inputregisto" style="width:710px" type="text" name="m_cidade" id="m_cidade" value="<?php echo $m_cidade ?>" disabled="disabled">
                        </td>
                        <td>
                            <input class="inputregisto" style="width:185px" type="text" name="m_codpos" id="m_codpos" value="<?php echo $m_codpos ?>" disabled="disabled">
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3">&nbsp;</td>
                    </tr>
                </table>
                <br>
                <div id="dados_entrega" <? if ($m_dadosdiferentes == 1) {
                    echo ' style="display:block;" ';
                } else {
                    echo ' style="display:none" ';
                } ?> >
                    <table width="950" border="0" cellpadding="0" cellspacing="10">
                        <tr>
                            <td colspan="3">
                                <div class="titulo_pagina"><?php echo getLinguas('key_shop_deliverytitle',$GLOBALS['site_lang']) ?></div>
                                <br></td>
                        </tr>
                        <tr>
                            <td class="HvMd" style="color:#969696;font-size:13px"><?php echo getLinguas('key_nome',$GLOBALS['site_lang']) ?>*
                            </td>
                            <td rowspan="21" width="26">&nbsp;</td>
                            <td class="HvMd" style="color:#969696;font-size:13px"><?php echo getLinguas('key_apelido',$GLOBALS['site_lang']) ?>
                                *
                            </td>
                            <td rowspan="21" width="100">&nbsp;</td>
                        </tr>
                        <tr>
                            <td>
                                <input class="inputregisto" style="width:710px" type="text" name="m2_nome" id="m2_nome" value="<?php echo $m2_nome ?>" disabled="disabled">
                            </td>
                            <td>
                                <input class="inputregisto" style="width:185px" type="text" name="m2_apelido" id="m2_apelido" value="<?php echo $m2_apelido ?>" disabled="disabled">
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3">&nbsp;</td>
                        </tr>
                        <tr>
                            <td class="HvMd" style="color:#969696;font-size:13px"><?php echo getLinguas('key_morada',$GLOBALS['site_lang']) ?>
                                *
                            </td>
                            <td class="HvMd" style="color:#969696;font-size:13px"><?php echo getLinguas('key_pais',$GLOBALS['site_lang']) ?>*
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <input class="inputregisto" style="width:710px" type="text" name="m2_morada" id="m2_morada" value="<?php echo $m2_morada ?>" disabled="disabled">
                            </td>
                            <td>
                                <select class="inputregisto HvMd" style="width:195px" name="m2_pais" id="m2_pais" disabled="disabled">
                                    <?
                                    $sql='SELECT c.zone_id,czl.zone_name FROM country_zones AS c INNER JOIN country_zones_lang AS czl ON c.zone_id=czl.zone_id WHERE czl.zone_lang="' . $site_lang . '" AND zone_visible=1 ORDER BY czl.zone_name ASC';
                                    $rs_paises->db_open($db_link, $DB_name, $sql);
                                    $primeiro_pais=0;
                                    while (!$rs_paises->EOF()) {
                                        $zone_name=$rs_paises->db_data['zone_name'];
                                        $zone_id=$rs_paises->db_data['zone_id'];
                                        echo '<option value="' . $zone_id . '" ';
                                        if (!$m2_pais) {
                                            $m2_pais=$primeiro_pais=165;
                                        }
                                        if ($m2_pais == $zone_id) {
                                            echo 'selected="selected"';
                                            $m2_pais_nome=$zone_name;
                                        }
                                        echo '>' . $zone_name . '</option>';

                                        $rs_paises->db_next();
                                    }
                                    $rs_paises->db_close();
                                    if (!$m2_pais) {
                                        $m2_pais=$primeiro_pais;
                                    }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3">&nbsp;</td>
                        </tr>
                        <tr>
                            <td class="HvMd" style="color:#969696;font-size:13px"><?php echo getLinguas('key_cidade',$GLOBALS['site_lang']) ?>
                                *
                            </td>
                            <td class="HvMd" style="color:#969696;font-size:13px"><?php echo getLinguas('key_codpos',$GLOBALS['site_lang']) ?>
                                *
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <input class="inputregisto" style="width:710px" type="text" name="m2_cidade" id="m2_cidade" value="<?php echo $m2_cidade ?>" disabled="disabled">
                            </td>
                            <td>
                                <input class="inputregisto" style="width:185px" type="text" name="m2_codpos" id="m2_codpos" value="<?php echo $m2_codpos ?>" disabled="disabled">
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3">&nbsp;</td>
                        </tr>
                    </table>
                </div>


            </div>

            <div class="c"></div>
            <div class="shop_left_bottom">
                <?php
                // para gastos envios totais, depois pode ter que se alterar
                $sql='
						SELECT
							mp.*,mpl.Cabecalho
						FROM
							metodos_expedicao AS mp INNER JOIN metodos_expedicao_lang AS mpl ON mp.ID=mpl.ID_PAI
						WHERE
							mpl.Lang="' . $GLOBALS['site_lang'] . '"
							AND Tipo=1
							AND Visivel=1
						ORDER BY
							mp.Tipo ASC
					';
                $rs_metodos->db_open($db_link, $DB_name, $sql);
                if (!$rs_metodos->EOF())
				{
                    ?>
                    <div class="titulo_pagina"><?=getLinguas('key_envio',$GLOBALS['site_lang'])?></div><br>
                    <div style="font-size:19px;color:#6E6E6E"><?=getLinguas('key_metodos_envio_disp',$GLOBALS['site_lang'])?></div><br/>
                    <div class="metodos_envio">
                        <?php
                        $num=$rs_metodos->db_rows;
                        $primeiro_metodoexp=0;
                        $pos=0;
                        while (!$rs_metodos->EOF()) {
                            $nome_metodo=$rs_metodos->db_data['Cabecalho'];
                            $tipo_metodo=$rs_metodos->db_data['Tipo'];
                            $ID_metodo=$rs_metodos->db_data['ID'];
                            $Ext=$rs_metodos->db_data['img_ext'];
                            if ($pos == 0) {
                                $primeiro_metodoexp=$tipo_metodo;
                            }

                            $valorpp=getPortesCarrinho($tipo_metodo, $m2_pais);
                            ?>
                            <label class="customRadioExpedicao" for="checkbox<?php echo $tipo_metodo ?>">
                                <div class="left">
                                    <input type="radio" name="m_metodoenvio" id="checkboxexpedicao<?php echo $tipo_metodo ?>" value="<?php echo $tipo_metodo ?>" onclick="selectRadio_expedicao('checkboxexpedicao<?php echo $tipo_metodo ?>')">
                                </div>
                                <div class="right"> <?php echo $nome_metodo ?>
                                    <span class="HvBd"><?php echo numberformat($valorpp) ?></span></div>
                            </label>
                            <?php
                            $pos++;
                            $rs_metodos->db_next();
                        }
                        $rs_metodos->db_close();
                        ?>
                        <input type="hidden" id="novo_expedicao" name="novo_expedicao" value="<? if (!isset($_POST['novo_expedicao'])) {
                            echo $primeiro_metodoexp;
                        } else {
                            echo $_POST['novo_expedicao'];
                        } ?>">
                    </div>                    <br>                    <br>
                    <?php
                } ?>
                <div style="font-size:19px;color:#6E6E6E">2 - <?=getLinguas('key_escolha_pagamento',$GLOBALS['site_lang'])?></div>
                <div style="font-size:13px;color:#6E6E6E"><?=getLinguas('key_usamos_formas_seguras',$GLOBALS['site_lang'])?></div>
                <br>
                <div class="metodos_pagamento">
                    <?

                    $i=1;
                    $found=0;
                    $desconto_voucher=0;

                    $totalsiva=0;
                    $totalciva=0;

                    $sql2='SELECT * FROM encomendas_produtos WHERE ID_PAI="' . $id_enc . '" AND voucher_id=0';
                    $rs2->db_open($db_link, $DB_name, $sql2);
                    while (!$rs2->EOF()) {

                        $desconto=0;
                        $Preco=0;
                        $total_desconto=0;
                        $portes=0;
                        $info=get_produtc_info($rs2->db_data['ID_Produto']);

                        $valorqtd=$rs2->db_data['Valor'] * $rs2->db_data['Qtd'];

                        $oferta=0;
                        $perc_desconto=0;

                        if ($rs2->db_data['Perc_Desconto'] == 100) {
                            $oferta=1;
                        } elseif ($rs2->db_data['Perc_Desconto'] > 0) {
                            $desconto=$rs2->db_data['Qtd'] * $rs2->db_data['Valor_Desconto'];
                            $descontoNome='DESCONTO';
                            $descontoNome .= ' (' . round($rs2->db_data['Perc_Desconto'], 2) . '%)';
                        }


                        if (!$oferta) {
                            $totalciva += $valorqtd - $desconto;
                            // $iva=23;
                            $iva=$info['prod_precos']['IVA'];


                            if ($iva > 0) {
                                $iva=1 + (floatval($iva) / 100);
                                $psiva=($rs2->db_data['Valor'] / $iva);
                            } else {
                                $iva=1 + (floatval($iva_default) / 100);
                                $psiva=($rs2->db_data['Valor'] / $iva);
                            }
                            $totalsiva += $psiva;
                        }

                        $rs2->db_next();
                        $i++;
                    }
                    $rs2->db_close();


                    $sql2='SELECT voucher_id FROM encomendas_produtos WHERE ID_PAI="' . $id_enc . '" AND voucher_id>0';
                    $rs2->db_open($db_link, $DB_name, $sql2);

                    while (!$rs2->EOF()) {
                        $voucher_id=$rs2->db_data['voucher_id'];

                        $Preco=0;
                        $Nome='';
                        $total_desconto=0;
                        $portes=0;
                        $valor_diferenca=0;
                        $info=get_voucher_info($voucher_id, 1);


                        if ($info['voucher_type'] == 1) {
                            $info_prod=get_produtc_info($info['voucher_prod_id']);
                        } else {
                            $valor_dif=calcula_desconto($totalciva, $info['voucher_discount']);
                        }


                        if ($info['voucher_type'] == 0 || $info['voucher_type'] == 2 || $info['voucher_type'] == 3) {
                            $desconto_voucher += $valor_dif;
                        }

                        $rs2->db_next();
                    }
                    $rs2->db_close();

                    if (isset($_POST['novo_expedicao'])) {
                        $m_metodoenvio=$_POST['novo_expedicao'];
                    }

                    $portes_pagar=getPortesCarrinho($m_metodoenvio, $m2_pais, 1, $id_enc);
                    $valor_portes_gratuitos=getPortesGratuitos();


                    if ($totalciva >= $valor_portes_gratuitos && $valor_portes_gratuitos > 0) {
                        $portes_pagar=0;
                    }

                    $totfinal=$totalciva + $portes_pagar;


                    $taxas=0;
                    $sql='SELECT mp.*,mpl.Cabecalho,mpl.Texto1 FROM metodos_pagamento AS mp INNER JOIN metodos_pagamento_lang AS mpl ON mp.ID=mpl.ID_PAI WHERE mpl.Lang="' . $GLOBALS['site_lang'] . '" AND Visivel=1 ORDER BY mp.Tipo ASC';
                    $rs_metodos->db_open($db_link, $DB_name, $sql);
                    $num=$rs_metodos->db_rows;
                    $pos=0;
                    while (!$rs_metodos->EOF()) {
                        $nome=$rs_metodos->db_data['Cabecalho'];
                        $metodo_descricao=nl2br(stripslashes($rs_metodos->db_data['Texto1']));
                        $tipo_metodo=$rs_metodos->db_data['Tipo'];
                        $ID_metodo=$rs_metodos->db_data['ID'];
                        $metodo_taxa=$rs_metodos->db_data['Taxa'];
                        $Ext=$rs_metodos->db_data['img_ext'];

                        if (!isset($_POST['novo_pagamento'])) {
                            if ($m_pagamento == $tipo_metodo) {
                                $taxas=$metodo_taxa;
                                $totfinal += $taxas;
                            }
                        } else {
                            if ($_POST['novo_pagamento'] == $tipo_metodo) {
                                $taxas=$metodo_taxa;
                                $totfinal += $taxas;
                            }
                        }
                        if ($Ext != "") {
                            $nome_metodo='<img src="files/metodos_pagamento/' . $ID_metodo . '_1.' . $Ext . '" alt="' . $nome . '" />';
                        } else {
                            $nome_metodo=$nome;
                        }
                        ?>

                        <label class="customRadioPagamento" for="checkbox<?php echo $tipo_metodo ?>" title="<?php echo $nome ?>">
                            <div class="left">
                                <input type="radio" name="pagamento" id="checkbox<?php echo $tipo_metodo ?>" value="<?php echo $tipo_metodo ?>" onclick="selectRadio_pagamentos('checkbox<?php echo $tipo_metodo ?>')">
                            </div>
                            <div class="right">
                                <div class="name_wrapper"><?php echo $nome_metodo ?> <? if ($metodo_taxa > 0) {
                                        if ($tipo_metodo == 7) { ?>
                                            <span class="HvBd"><?php echo round($metodo_taxa, 0) . '%' ?></span> <? } else { ?>
                                            <span class="HvBd"><?php echo numberformat($metodo_taxa) ?></span> <? }
                                    } ?> </div>
                                <div class="desc_wrapper"><?php echo $metodo_descricao ?></div>
                            </div>
                            <div class="c"></div>
                        </label>


                        <?
                        $pos++;
                        $rs_metodos->db_next();
                    }
                    $rs_metodos->db_close();
                    ?>
                    <input type="hidden" id="novo_pagamento" name="novo_pagamento" value="<? if (!isset($_POST['novo_pagamento'])) {
                        echo $m_pagamento;
                    } else {
                        echo $_POST['novo_pagamento'];
                    } ?>">
                    <script>
                        function selectRadio_expedicao(n) {
                            $(".customRadioExpedicaoOn").removeClass("customRadioExpedicaoOn");
                            if (document.getElementById(n)) {
                                $("#" + n).parent().parent().addClass("customRadioExpedicaoOn");
                                document.getElementById(n).checked=true;
                            }
                            var pos=n.substr(n.length - 1);
                            document.getElementById('novo_expedicao').value=pos;
                            document.encomendas.submit();
                        }
                        function selectRadio_expedicao2(n) {
                            $(".customRadioExpedicaoOn").removeClass("customRadioExpedicaoOn");
                            if (document.getElementById(n)) {
                                $("#" + n).parent().parent().addClass("customRadioExpedicaoOn");
                                document.getElementById(n).checked=true;
                            }
                            var pos=n.substr(n.length - 1);
                            document.getElementById('novo_expedicao').value=pos;
                        }
                        function selectRadio_pagamentos(n) {
                            $(".customRadioPagamentoOn").removeClass("customRadioPagamentoOn");
                            if (document.getElementById(n)) {
                                $("#" + n).parent().parent().addClass("customRadioPagamentoOn");
                                document.getElementById(n).checked=true;
                            }
                            var pos=n.substr(n.length - 1);
                            document.getElementById('novo_pagamento').value=pos;
                            document.encomendas.submit();
                        }
                        function selectRadio_pagamentos2(n) {
                            $(".customRadioPagamentoOn").removeClass("customRadioPagamentoOn");
                            if (document.getElementById(n)) {
                                $("#" + n).parent().parent().addClass("customRadioPagamentoOn");
                                document.getElementById(n).checked=true;
                            }
                            var pos=n.substr(n.length - 1);
                            document.getElementById('novo_pagamento').value=pos;
                        }
                        $(document).ready(function () {
                            <? if(isset($_POST['novo_expedicao'])){?>
                            selectRadio_expedicao2('checkboxexpedicao<?php echo $_POST['novo_expedicao']?>');
                            <? }else{
                            ?>
                            selectRadio_expedicao2('checkboxexpedicao<?php echo $primeiro_metodoexp?>');
                            <? }?>

                            <? if(isset($_POST['novo_pagamento'])){?>
                            selectRadio_pagamentos2('checkbox<?php echo $_POST['novo_pagamento']?>');
                            <? }else{
                            ?>
                            selectRadio_pagamentos2('checkbox<?php echo $m_pagamento?>');
                            <? }?>

                        });
                    </script>
                </div>
                <br>
                <? /* <br>
			<img src="layout/shop_contacto_tel.png" alt="">
			<br>
			<br>
			<div class="embrulho">
				<label for="" class="customCheckbox <? if($m_embrulhar) echo ' customCheckboxOn ';?>"><div class="left" ><input type="checkbox" name=""  value="1" disabled="disabled" <? if($m_embrulhar) echo ' checked="checked" ';?>></div><div class="right">Embrulhar encomenda para oferecer</div></label>
				<? /*<span style="font-size:13px;padding-left:24px;">Personalize a sua mensagem</span><br>
				<span style="font-size:11px;padding-left:24px;">(Máximo 300 caracteres)</span><br>
				<div class="textareawrapper" <? if($m_embrulhar) echo ' style="display:block;" '; else echo ' style="display:none" ';?> >
					<div style="float:left;width:25px;margin-top:3px;text-align:center;"><img alt="" src="layout/default/images/msgicon.png"></div>
					<textarea id="embrulho_msg" name="embrulho_msg" style="width:275px;height:150px;" disabled="disabled"><?php echo $embrulho_msg?></textarea>
				</div>
			</div>*/
                ?>
            </div>
            <div class="c"></div>
            <div class="shop_left_bottom">
                <? /*<div class="titulo_pagina">Resumo</div> */ ?>
                <div style="font-size:19px;color:#6E6E6E">2 - <?=getLinguas('key_confira_encomenda',$GLOBALS['site_lang'])?></div>
                <? /*<br>
			<table width="430" border="0" cellpadding="0" cellspacing="0" style="font-size:13px;color:#6E6E6E">
				<tr>
					<td width="45%" align="left" style="padding-bottom:10px;font-size:15px;color:#BBBDBF">MORADA DE FATURAÇÃO</td>
					<td width="10%" align="left" style="padding-bottom:10px;" rowspan="5">&nbsp;</td>
					<td width="45%" align="left" style="padding-bottom:10px;font-size:15px;color:#BBBDBF" >MORADA DE ENVIO</td>
				</tr>
				<tr>
					<td align="left"><?php echo $m_nome.' '.$m_apelido?></td>
					<td align="left"><?php echo $m2_nome.' '.$m2_apelido?></td>
				</tr>
				<tr>
					<td align="left"><?php echo $m_morada?></td>
					<td align="left"><?php echo $m2_morada?></td>
				</tr>
				<tr>
					<td align="left"><?php echo $m_codpos.' '.$m_cidade?></td>
					<td align="left"><?php echo $m2_codpos.' '.$m2_cidade?></td>
				</tr>
				<tr>
					<td align="left" ><?php echo $m_pais_nome?></td>
					<td align="left" ><?php echo $m2_pais_nome?></td>
				</tr>
			</table>
			<br>*/
                ?>
                <table width="950" border="0" cellpadding="0" cellspacing="0" class="loja_listagem_compras">
                    <tr>
                        <td width="70px" align="center" valign="middle" class="headerT"><?=getLinguas('txt_header_a',$GLOBALS['site_lang'])?></td>
                        <td align="center" valign="middle" class="headerT"><?=getLinguas('txt_header_b',$GLOBALS['site_lang'])?></td>
                        <td width="60px" align="center" valign="middle" class="headerT"><?=getLinguas('txt_header_c',$GLOBALS['site_lang'])?></td>
                        <td align="center" valign="middle" class="headerT"><?=getLinguas('txt_header_d',$GLOBALS['site_lang'])?></td>
                    </tr>


                    <?
                    $i=1;
                    $found=0;
                    $desconto_voucher=0;

                    $totalsiva=0;
                    $totalciva=0;

                    $sql2='SELECT * FROM encomendas_produtos WHERE ID_PAI="' . $id_enc . '" AND voucher_id=0';
                    $rs2->db_open($db_link, $DB_name, $sql2);
                    while (!$rs2->EOF()) {

                        $desconto=0;
                        $Preco=0;
                        $total_desconto=0;
                        $portes=0;
                        $info=get_produtc_info($rs2->db_data['ID_Produto']);

                        $valorqtd=$rs2->db_data['Valor'] * $rs2->db_data['Qtd'];

                        $oferta=0;
                        $perc_desconto=0;

                        if ($rs2->db_data['Perc_Desconto'] == 100) {
                            $oferta=1;
                        } elseif ($rs2->db_data['Perc_Desconto'] > 0) {
                            $desconto=$rs2->db_data['Qtd'] * $rs2->db_data['Valor_Desconto'];
                            $descontoNome='DESCONTO';
                            $descontoNome .= ' (' . round($rs2->db_data['Perc_Desconto'], 2) . '%)';
                        }

						// EXTENSAO DE GARANTIA
						$garantia=extensao_garantia_prod($info['prod_id'], $info['prod_precos']['PVP']);
						if($garantia_id > 0)
						{
							for($a=0; $a<migration_count($garantia); $a++)
							{
								if($garantia_id == $garantia[$a]['id']) {
									$totalciva += ($garantia[$a]['valor'] * $qtd);
									$totalgarantia += ($garantia[$a]['valor'] * $qtd);
								}
							}
						}


                        if (!$oferta)
						{
                            $totalciva += $valorqtd - $desconto;
                            // $iva=23;
                            $iva=$info['prod_precos']['IVA'];


                            if ($iva > 0) {
                                $iva=1 + (floatval($iva) / 100);
                                $psiva=($rs2->db_data['Valor'] / $iva);
                            } else {
                                $iva=1 + (floatval($iva_default) / 100);
                                $psiva=($rs2->db_data['Valor'] / $iva);
                            }
                            $totalsiva += $psiva;
                        }

                        ?>
                        <tr>
                            <td align="center" valign="middle" class="contentT">
                                <a href="<? echo seo('pages.php?page_id=' . $GLOBALS['products_page_id'] . '&prod_id=' . $info['prod_id'], $info['prod_id'], 2) ?>" target="_blank"><img src="<?php echo $info['prd_imgm_cart'] ?>"></a>
                            </td>
                            <td align="center" valign="middle" class="contentT">
                                <div class="titulo"><?php echo $info['prod_nome'] ?>
                                    <div class="titulo" style="line-height:14px;font-size:10px"><?php echo get_associados($info['prod_ref'], 'font-size:11px;line-height:13px'); ?> </div>
                                </div>
                                <div class="subtitulo"><?php echo $info['prod_ref'] ?></div>
                            </td>
                            <td align="center" valign="middle" class="contentT">
                                <? if (!$oferta) { ?>
                                    <div class="produto_qtd" style="width:40px;">
                                        <input class="HvMd" name="cart_quantity[]" id="prod_qtd<?php echo $i ?>" value="<?php echo $rs2->db_data['Qtd'] ?>" style="width:35px;float:left" disabled="disabled"/>
                                    </div>
                                <? } else {
                                    echo 'Oferta';
                                } ?>
                            </td>
                            <td align="right" valign="middle" class="contentT" style="font-size:11px;color:#6E6E6E"><? if (!$oferta)
                                    echo numberformat($valorqtd) ?></td>

                        </tr>
						<?php

                        if ($desconto) {
                            echo '<tr><td colspan=3 align="center" valign="middle" class="contentT">' . $descontoNome . '</td><td align=right  align="center" valign="middle" class="contentT" style="font-size:11px;color:#FF0000">-' . numberformat($desconto) . '</td></tr>';
                            echo '<tr>
								<td colspan=2 align="center" valign="middle" class="contentT">&nbsp;</td>
								<td align=right  align="center" valign="middle" class="contentT" style="font-size:11px;color:#000">'.getLinguas('key_Subtotal',$GLOBALS['site_lang']).': </td>
								<td align=right  align="center" valign="middle" class="contentT" style="font-size:11px;color:#000">' . numberformat($valorqtd - $desconto) . '</td>
							</tr>';
                        }

                        $rs2->db_next();
                        $i++;
                    }
                    $rs2->db_close();


                    $sql2='SELECT voucher_id FROM encomendas_produtos WHERE ID_PAI="' . $id_enc . '" AND voucher_id>0';
                    $rs2->db_open($db_link, $DB_name, $sql2);

                    while (!$rs2->EOF()) {
                        $voucher_id=$rs2->db_data['voucher_id'];


                        $Preco=0;
                        $Nome='';
                        $total_desconto=0;
                        $portes=0;
                        $valor_diferenca=0;
                        $info=get_voucher_info($voucher_id, 1);

                        echo '<tr>';

                        if ($info['voucher_type'] == 1) {
                            $info_prod=get_produtc_info($info['voucher_prod_id']);
                            echo '<td align="center" valign="middle" class="contentT"><img src="' . $info_prod['prd_imgm_cart'] . '" border="0"></td>';
                        } else {
                            echo '<td align="center" valign="middle" class="contentT">&nbsp;</td>';
                            $valor_dif=calcula_desconto($totalciva, $info['voucher_discount']);
                        }
                        if ($info['voucher_type'] == 1) {
                            echo '<td align="center" valign="middle" class="contentT">
							<div class="titulo">' . getLinguas('key_voucher_oferta2',$GLOBALS['site_lang']) . '</div>
							<div class="subtitulo">' . $info_prod['prod_nome'] . '</div>
							</td>';
                        } else {
                            echo '<td align="center" valign="middle" class="contentT">
							<div class="titulo">' . getLinguas('key_voucher_desconto',$GLOBALS['site_lang']) . '</div>
							<div class="subtitulo">-' . numberformat($info['voucher_discount'], 1, 1) . '</div>
						</td>';
                        }
                        echo '<td align="center" valign="middle" class="contentT">&nbsp;</td>
						<td align="right" valign="middle" class="contentT" style="font-size:11px;color:#6E6E6E">';

                        if ($info['voucher_type'] == 1) {
                            numberformat(0);
                        } else {
                            echo '- ' . numberformat($valor_dif);
                        }
                        echo '</td>';


                        if ($info['voucher_type'] == 0 || $info['voucher_type'] == 2 || $info['voucher_type'] == 3) {
                            $desconto_voucher += $valor_dif;
                        }

                        echo '</tr>';
                        $rs2->db_next();
                    }
                    $rs2->db_close();

                    if (isset($_POST['novo_expedicao'])) {
                        $m_metodoenvio=$_POST['novo_expedicao'];
                    }

                    $portes_pagar=getPortesCarrinho($m_metodoenvio, $m2_pais, 1, $id_enc);
                    $valor_portes_gratuitos=getPortesGratuitos();


                    if ($totalciva >= $valor_portes_gratuitos && $valor_portes_gratuitos > 0) {
                        $portes_pagar=0;
                        $faltam='Sem custos de envio!';
                    } elseif ($valor_portes_gratuitos > 0) {
                        $faltam=$valor_portes_gratuitos - $totalciva;
                        $faltam='Faltam ' . numberformat($faltam) . ' para não ter custos de envio!';
                    }
                    ?>


                </table>
                <table width="950" border="0" cellpadding="0" cellspacing="0" class="loja_voucher_table">
                    <tr>
                        <td align="left" width="260px"></td>
                        <td align="center" width="280px" valign="middle" class="HvRm" style="font-size:12px;color:#6E6E6E"></td>
                        <td align="center" valign="middle" class="HvRm" style="font-size:15px;color:#BBBDBF">TOTAL</td>
                    </tr>
                </table>
                <table width="950" border="0" cellpadding="0" cellspacing="0" class="loja_totais_table">
                    <tr>
                        <td width="85%" align="right"><?php echo getLinguas('key_Subtotal',$GLOBALS['site_lang'])?></td>
                        <td width="15%" align="right"><?php echo numberformat($TotalDocIva) ?></td>
                    </tr>
                    <tr>
                        <td width="85%" align="right"><?php echo getLinguas('key_prod_tsiva',$GLOBALS['site_lang'])?></td>
                        <td width="15%" align="right"><?php echo numberformat($TotalIva) ?></td>
                    </tr>
                    <?php if ($portes_pagar > 0) { ?>
                        <tr>
                            <td width="85%" align="right"><?php echo getLinguas('key_prod_gastos',$GLOBALS['site_lang'])?></td>
                            <td width="15%" align="right"><?php echo numberformat($portes_pagar) ?></td>
                        </tr>
                    <?php } else { ?>
                        <tr>
                            <td width="85%" align="right"><?php echo getLinguas('key_prod_gastos',$GLOBALS['site_lang'])?></td>
                            <td width="15%" align="right">Gratuíto</td>
                        </tr>
                    <?php } ?>
                    <tr>
                        <td width="85%" align="right"><?php echo getLinguas('key_prod_taxa',$GLOBALS['site_lang'])?></td>
                        <td width="15%" align="right"><?php echo numberformat($taxas) ?></td>
                    </tr>
                    <tr>
                        <td width="85%" align="right"><?php echo getLinguas('key_prod_iva',$GLOBALS['site_lang'])?></td>
                        <td width="15%" align="right"><?php echo numberformat($TotalDocIva - $TotalIva) ?></td>
                    </tr>
                    <tr>
                        <td width="85%" align="right" class="HvBd" style="font-size:15px;color:#231F20"><?php echo getLinguas('key_total',$GLOBALS['site_lang'])?></td>
                        <td width="15%" align="right" class="HvBd" style="font-size:15px;color:#231F20"><?php echo numberformat($TotalDocComIva + $portes_pagar + $taxas) ?></td>
                    </tr>
                    <tr>
                        <td width="85%" align="right">&nbsp;</td>
                        <td width="15%" align="right" style="font-size: 11px;"><?php echo getLinguas('key_iva',$GLOBALS['site_lang'])?></td>
                    </tr>
                </table>
            </div>
            <?php if ($valor_portes_gratuitos > 0) { ?>
                <div class="shop_left_bottom">
                    <div class="HvRm" style="font-size:18px;color:#000;margin-bottom:5px;"><?php echo getLinguas('txt_envio_gratis',$GLOBALS['site_lang'])?> &ge; <?php echo numberformat($valor_portes_gratuitos) ?></div>
                    <div class="HvMd" style="font-size:14px;color:#F00;margin-bottom:20px;"><?php echo $faltam ?></div>
                </div>
            <?php } ?>
            <div class="c"></div>
            <div style="font-size:19px;color:#6E6E6E">4 - <?php echo getLinguas('key_prod_obs',$GLOBALS['site_lang'])?></div>
            <div class="HvRm" style="font-size:12px;color:#6E6E6E"></div>
            <br>
			<textarea name="m_observacoes" class="inputregisto" style="width:100%;height:150px;resize:none;" disabled="disabled"><? if (isset($_POST['m_observacoes'])) {
                    echo $_POST['m_observacoes'];
                } else {
                    echo $m_observacoes;
                } ?></textarea>
            <div class="c"></div>
            <div class="amostrasgratis">
                <?

                $sql2='SELECT ID_Brand FROM encomendas_ofertas WHERE ID_PAI="' . $id_enc . '"';
                $rs2->db_open($db_link, $DB_name, $sql2);
                if (!$rs2->EOF()) {
                    ?>

                    <div style="font-size:19px;color:#000000">Amostras gratuitas selecionadas</div>
                    <div class="amostrasgratis_wrapper">
                        <?

                        $sql2='SELECT ID_Brand FROM encomendas_ofertas WHERE ID_PAI="' . $id_enc . '"';
                        $rs2->db_open($db_link, $DB_name, $sql2);
                        while (!$rs2->EOF()) {
                            $brands=get_produtc_brand($rs2->db_data['ID_Brand']);
                            echo '<div class="marca">';
                            echo '<div class="imagem"><img src="' . $brands['marca_img_shop'] . '"></div>';
                            echo '<div class="selection"><label for="" class="customCheckboxOferta2 customCheckboxOferta2On"><div><input type="checkbox" id="" name="" value="' . $rs2->db_data['ID_Brand'] . '" checked="checked" style="display:none"></div></label></div>';
                            echo '</div>';

                            $rs2->db_next();
                        }
                        ?>

                    </div>
                    <?
                }

                $rs2->db_close();
                ?>
            </div>
            <div class="c"></div>
            <div class="finalizarwrapper">
                <input style="width:300px" type="button" class="button3" value=" <?php echo getLinguas('key_finalizar_encomenda',$GLOBALS['site_lang']);?> " onclick="validar_encomenda();">
                <div class="c"></div>
            </div>
            <br>
        </form>
        <?
    } else {
        echo show_alerta2('Ocorreu um erro ao aceder à ficha da encomenda ou a encomenda não existe.');
    }
}

function numberformat($value=0, $lado=0, $perc=0)
{
    if ($_SESSION['ss_currency_value'] != 0 && $_SESSION['ss_currency_value'] != 1) {
        $value=$value * $_SESSION['ss_currency_value'];
    }

    $value=round($value, 2);
    if ($perc == 1 && $lado == 0) {
        return '% ' . number_format($value, 2, ',', '.');
    } elseif ($perc == 1 && $lado == 1) {
        return number_format($value, 2, ',', '.') . ' %';
    } elseif ($lado == 0) {
        return MOEDA . ' ' . number_format($value, 2, ',', '.');
    } elseif ($lado == 1) {
        return number_format($value, 2, ',', '.') . ' ' . MOEDA;
    } elseif ($lado == 2) {
        return number_format($value, 2, ',', '.') . ' &euro;';
    } elseif ($lado == 3) {
        return '&euro; ' . number_format($value, 2, '.', '');
    } elseif ($lado == 4) {
        return number_format($value, 2);
    }
}


function get_purchase_info($enc_id)
{
    global $DB_host,$DB_user,$DB_pass, $DB_name, $log2;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new Dataobj;
    $rs2=new Dataobj;
    $rs3=new Dataobj;
    $erro='';
    $sql='
				SELECT
					E.Metodo_pagamento,
					E.Metodo_envio,
					E.Data_Criacao,
					E.enc_Nome,
					E.enc_Apelido,
					E.enc_Morada,
					E.enc_Localidade,
					E.enc_Cidade,
					E.enc_DataNascimento,
					E.enc_Sexo,
					E.enc_Codigo_Postal,
					E.enc_Email,
					E.enc_Telefone,
					E.enc_Nif,
					E.enc_Pais,
					E.enc_Nome_ent,
					E.enc_Apelido_ent,
					E.enc_Morada_ent,
					E.enc_Localidade_ent,
					E.enc_Cidade_ent,
					E.enc_Codigo_Postal_ent,
					E.enc_Email_ent,
					E.enc_Telefone_ent,
					E.enc_Nif_ent,
					E.enc_Pais_ent,
					E.Taxas,
					E.Portes,
					E.TotalDocSemIva,
					E.TotalDocIva,
					E.TotalDocComIva,
					E.TotalDocSemIva,
					E.TotalDocOutrasTaxas
				FROM
					encomendas AS E
				WHERE
					E.ID="' . $enc_id . '"
			';

    $rs->db_open($db_link, $DB_name, $sql);
    if (!$rs->EOF()) {
        $Metodo_pagamento=$rs->db_data["Metodo_pagamento"];
        $Metodo_envio=$rs->db_data["Metodo_envio"];
        $enc_DataCriacao=$rs->db_data["Data_Criacao"];

        $enc_Nome=$rs->db_data["enc_Nome"] . ' ' . $rs->db_data["enc_Apelido"];
        $enc_Morada=$rs->db_data["enc_Morada"];
        $enc_Localidade=$rs->db_data["enc_Localidade"];
        $enc_Cidade=$rs->db_data["enc_Cidade"];
        $enc_Sexo=$rs->db_data["enc_Sexo"];
        $enc_DataNascimento=$rs->db_data["enc_DataNascimento"];
        $enc_Codigo_Postal=$rs->db_data["enc_Codigo_Postal"];
        $enc_Email=$rs->db_data["enc_Email"];
        $enc_Telefone=$rs->db_data["enc_Telefone"];
        $enc_Nif=$rs->db_data["enc_Nif"];
        $enc_Pais=$rs->db_data["enc_Pais"];

        $enc_Nome_ent=$rs->db_data["enc_Nome_ent"] . ' ' . $rs->db_data["enc_Apelido_ent"];
        $enc_Morada_ent=$rs->db_data["enc_Morada_ent"];
        $enc_Localidade_ent=$rs->db_data["enc_Localidade_ent"];
        $enc_Cidade_ent=$rs->db_data["enc_Cidade_ent"];
        $enc_Codigo_Postal_ent=$rs->db_data["enc_Codigo_Postal_ent"];
        $enc_Telefone_ent=$rs->db_data["enc_Telefone_ent"];
        $enc_Nif_ent=$rs->db_data["enc_Nif_ent"];
        $enc_Pais_ent=$rs->db_data["enc_Pais_ent"];

        $enc_Taxas=$rs->db_data["Taxas"];
        $enc_Portes=$rs->db_data["Portes"];
        $TotalDocSemIva=$rs->db_data["TotalDocSemIva"];
        $TotalDocIva=$rs->db_data["TotalDocIva"];
        $TotalDocComIva=$rs->db_data["TotalDocComIva"];
        $TotalDocOutrasTaxas=$rs->db_data["TotalDocOutrasTaxas"];

        $enc_cabecalho=array('enc_ID' => $enc_id, 'enc_MetodoPagamento' => $Metodo_pagamento, 'enc_MetodoExpedicao' => $Metodo_envio, 'enc_DataCriacao' => $enc_DataCriacao, 'enc_Nome' => $enc_Nome, 'enc_Morada' => $enc_Morada, 'enc_Localidade' => $enc_Localidade, 'enc_Cidade' => $enc_Cidade, 'enc_Sexo' => $enc_Sexo, 'enc_DataNascimento' => $enc_DataNascimento, 'enc_Codigo_Postal' => $enc_Codigo_Postal, 'enc_Email' => $enc_Email, 'enc_Telefone' => $enc_Telefone, 'enc_Nif' => $enc_Nif, 'enc_Pais' => $enc_Pais, 'enc_Nome_ent' => $enc_Nome_ent, 'enc_Morada_ent' => $enc_Morada_ent, 'enc_Localidade_ent' => $enc_Localidade_ent, 'enc_Cidade_ent' => $enc_Cidade_ent, 'enc_Codigo_Postal_ent' => $enc_Codigo_Postal_ent, 'enc_Telefone_ent' => $enc_Telefone_ent, 'enc_Nif_ent' => $enc_Nif_ent, 'enc_Pais_ent' => $enc_Pais_ent, 'enc_Taxas' => $enc_Taxas, 'enc_Portes' => $enc_Portes, 'enc_Total' => $TotalDocComIva, 'enc_TotalDocSemIva' => $TotalDocSemIva, 'enc_TotalDocIva' => $TotalDocIva, 'enc_TotalDocOutrasTaxas' => $TotalDocOutrasTaxas);

        $sql='
				SELECT
					EP.ID_Produto,
					EP.Ref,
					EP.Nome,
					EP.Qtd,
					EP.Valor,
					EP.Valor_Desconto,
					EP.voucher_id,
					EP.Chave
				FROM
					encomendas_produtos AS EP
				WHERE
					EP.ID_PAI="' . $enc_id . '"

			';
        $rs2->db_open($db_link, $DB_name, $sql);
        if (!$rs2->EOF()) {
            while (!$rs2->EOF()) {
                $ID_Produto=$rs2->db_data["ID_Produto"];
                $Ref=$rs2->db_data["Ref"];
                $Nome=$rs2->db_data["Nome"];
                $Qtd=$rs2->db_data["Qtd"];
                $Valor=$rs2->db_data["Valor"];
                $ValorDesconto=$rs2->db_data["Valor_Desconto"];
                $Chave=$rs2->db_data["Chave"];
                $voucher_id=$rs2->db_data["voucher_id"];


                $enc_produtos[]=array('prod_ID' => $ID_Produto, 'prod_Ref' => $Ref, 'prod_Voucher' => $voucher_id, 'prod_Nome' => $Nome, 'prod_Qtd' => $Qtd, 'prod_Valor' => $Valor, 'prod_Desconto' => $ValorDesconto, 'prod_Key' => $Chave);

                $rs2->db_next();
            }
        }
        $rs2->db_close();
    }

    return array('enc_cabecalho' => $enc_cabecalho, 'enc_produtos' => $enc_produtos);

    $rs->db_close();

}

function enviarEmailCliente($id_enc, $msg='', $estado=0)
{
	global $FromName;
	$message=array();
	$enc_info=get_purchase_info($id_enc);
	$enc_state=estado_encomenda($estado, $GLOBALS['site_lang']);
	$message['body']=showInfoEncomenda($id_enc, '800', 1, $enc_state['texto']);
	$body=array(
				'[n_enc]' => $id_enc,
				'[area_cliente]' => '<a href="'.$GLOBALS['site_http_url'].seo('pages.php?page_id='.$GLOBALS['areacliente_page_id']).'?show_compras=1" style="text-decoration:underline">Área Cliente</a>',
				'[portes]' => numberformat($enc_info['enc_cabecalho']['Portes']),
				'[nome]' => $enc_info['enc_cabecalho']['enc_Nome']
			);
	$message=template_email($GLOBALS['template_encomenda'], $body, 800, 0, $message['body'], 0, getLinguas('key_encomenda').' '.$enc_state['titulo']);
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$sql ='UPDATE encomendas SET email_cliente="'.addslashes(htmlentities($message['body'])).'" WHERE ID="'.$id_enc.'"';
	$res=Runquery($db_link,$DB_name,$sql);

	send_email($GLOBALS['Default_notifications_email'], str_replace('[nr]', $id_enc, $message['subject']).' '.$enc_state['titulo'], $message['body']);
    /*if($estado==13)
    {
        send_email($GLOBALS['Default_notifications_pagamentos'], str_replace('[nr]', $id_enc, $message['subject']).' '.$enc_state['titulo'], $message['body']);
    }*/
    send_email($enc_info['enc_cabecalho']['enc_Email'], str_replace('[nr]', $id_enc, $message['subject']).' '.$enc_state['titulo'], $message['body']);
}

/* function enviarEmailCliente($id_enc, $msg='')
{
    global $FromName;
    $message=array();
    $message['subject']=$FromName . ' Encomenda Nº' . $id_enc;


    $message['body']=showInfoEncomenda($id_enc, '800', 1, $msg);

    $enc_info=get_purchase_info($id_enc);

    global $DB_host,$DB_user,$DB_pass, $DB_name, $site_lang;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $sql='UPDATE encomendas SET email_cliente="' . addslashes(htmlentities($message['body'])) . '" WHERE ID="' . $id_enc . '"';
    $res=Runquery($db_link, $DB_name, $sql);

    send_email($GLOBALS['Default_notifications_email'], $message['subject'], $message['body']);
    send_email($enc_info['enc_cabecalho']['enc_Email'], $message['subject'], $message['body']);
}
 */
function country_name($country_id=0)
{
    global $DB_host,$DB_user,$DB_pass, $DB_name, $site_lang;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new Dataobj;
    $zone_name='';
    $sql='SELECT
				cz.zone_name
			FROM
				country_zones_lang AS cz
			WHERE
				cz.zone_id="' . $country_id . '"
				AND
				cz.zone_lang="' . $site_lang . '"';
    $rs->db_open($db_link, $DB_name, $sql);
    if (!$rs->EOF()) {
        $zone_name=$rs->db_data['zone_name'];
    }
    $rs->db_close();

    return $zone_name;
}

function country_id($country_name=0)
{
    global $DB_host,$DB_user,$DB_pass, $DB_name, $site_lang;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new Dataobj;
    $zone_name='';
    $sql='SELECT
				cz.zone_id
			FROM
				country_zones_lang AS cz
			WHERE
				cz.zone_name LIKE "%' . $country_name . '%"
				AND
				cz.zone_lang="' . $site_lang . '"';
    $rs->db_open($db_link, $DB_name, $sql);
    if (!$rs->EOF()) {
        $zone_id=$rs->db_data['zone_id'];
    }
    $rs->db_close();

    return $zone_id;
}

function calcula_desconto($valor, $desconto=0)
{
    $desconto=($desconto / 100);
    $valor_descontado=$valor * $desconto;

    return $valor_descontado;
}

function generateRandomString($length=10)
{
    $characters='0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString='';
    for ($i=0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, strlen($characters) - 1)];
    }

    return $randomString;
}

function getPortesCarrinho($metodo_expedicao, $pais, $bd=0, $id_enc=0)
{
    $peso_total=0;
    $portes=0;
    $enc_total=0;
    if ($bd == 1) {
        global $DB_host,$DB_user,$DB_pass, $DB_name, $admin_lang, $site_http_url;
        $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
        $rs2=new DataObj;
        $sql='SELECT ID_Produto, Qtd FROM encomendas_produtos WHERE ID_PAI=' . $id_enc . '  AND voucher_id=0 AND Perc_Desconto!=100';
        $db_res=$rs2->db_open($db_link, $DB_name, $sql);
        while (!$rs2->EOF()) {

            $info=get_produtc_info($rs2->db_data['ID_Produto']);
            $qtd=$rs2->db_data['Qtd'];
            $peso_total += floatval($info['prod_peso']);
            $enc_total += ($info['prod_precos']['PVP'] * $qtd);


            $rs2->db_next();
        }
        $rs2->db_close();
    } else {
        global $n_enc, $enc, $shop;
        $found=0;
        $i=1;
        while ($i <= $n_enc && $found == 0) {
            $prod_id=$shop[$i][1];
            $qtd=$shop[$i][2];
            $tipo=$shop[$i][3];
            $chave=$shop[$i][4];
            $prod_obj=$shop[$i][5];
            $info=get_produtc_info($prod_id, $prod_obj);

            $peso_total += (floatval($info['prod_peso']) * $qtd);
            $enc_total += ($info['prod_precos']['PVP'] * $qtd);

            $i++;
        }
    }

    $linhas_peso=getLinhasPortes($metodo_expedicao, $pais);
    $tam=migration_count($linhas_peso);
    for ($i=0; $i < $tam; $i++) {
        $pesomin=$linhas_peso[$i]['PesoMin'];
        $pesomax=$linhas_peso[$i]['PesoMax'];
        $preco=$linhas_peso[$i]['Preco'];

        if ($peso_total >= $pesomin && $peso_total <= $pesomax) {

            $portes=$preco;
            break;
        } else {
            if ($i == ($tam - 1)) {
                //É a ultima linha e não esta entre os valores
                $portes=$preco;
            }
        }
    }

    // SE FOR LISBOA E A ENCOMENDA FOR SUPERIOE A 200

    // echo $pais.'==432 && '.$enc_total.' >= 200';
    // if($pais==432 && $enc_total > 200) $portes=0;

    return $portes;
}
function getPortesArtigo($metodo_expedicao, $pais, $prod_id)
{
    $peso_total=0;
    $portes=0;


    $info=get_produtc_info($prod_id);

    $peso_total = floatval($info['prod_peso']);
    $enc_total = $info['prod_precos']['PVP'];


    $linhas_peso=getLinhasPortes($metodo_expedicao, $pais);
    $tam=migration_count($linhas_peso);
    for ($i=0; $i < $tam; $i++) {
        $pesomin=$linhas_peso[$i]['PesoMin'];
        $pesomax=$linhas_peso[$i]['PesoMax'];
        $preco=$linhas_peso[$i]['Preco'];

        if ($peso_total >= $pesomin && $peso_total <= $pesomax) {

            $portes=$preco;
            break;
        } else {
            if ($i == ($tam - 1)) {
                //É a ultima linha e não esta entre os valores
                $portes=$preco;
            }
        }
    }

    // SE FOR LISBOA E A ENCOMENDA FOR SUPERIOE A 200

    // echo $pais.'==432 && '.$enc_total.' >= 200';
    // if($pais==432 && $enc_total > 200) $portes=0;

    return $portes;
}

function getLinhasPortes($metodo_expedicao, $pais)
{
    global $DB_host,$DB_user,$DB_pass, $DB_name, $admin_lang, $site_http_url, $iva_default;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new DataObj;
    $rs2=new DataObj;
    $result=array();
    $pos=0;

    $sql="SELECT zone_type FROM country_zones WHERE zone_id='{$pais}'";
	// echo $sql;
    $db_res=$rs->db_open($db_link, $DB_name, $sql);
    if (!$rs->EOF()) {
        $zone_type=$rs->db_data['zone_type'];
        $sql='SELECT * FROM portes WHERE ID_MetodoExpedicao=' . $metodo_expedicao . ' AND zone_type=' . $zone_type . ' ORDER BY PesoMin ASC,PesoMax ASC';
		// echo $sql;
        $db_res=$rs2->db_open($db_link, $DB_name, $sql);
        while (!$rs2->EOF()) {
            $result[$pos]['PesoMin']=$rs2->db_data['PesoMin'];
            $result[$pos]['PesoMax']=$rs2->db_data['PesoMax'];
            $usar_iva=$rs2->db_data['usar_iva'];

            if ($usar_iva == 1 && $iva_default > 0) {
                $iva=1 + (floatval($iva_default) / 100);
                $preco=$rs2->db_data['Preco'] * $iva;
            } else {
                $preco=$rs2->db_data['Preco'];
            }

            $result[$pos]['Preco']=$preco;
            $pos++;
            $rs2->db_next();
        }
        $rs2->db_close();
        $rs->db_next();
    }
    $rs->db_close();


    return $result;
}

function getPortesGratuitos()
{
    global $DB_host,$DB_user,$DB_pass, $DB_name, $admin_lang;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new DataObj;
    $sql='SELECT * FROM portes_gratuitos';
    $rs->db_open($db_link, $DB_name, $sql);
    if (!$rs->EOF()) {
        $valor_portes=$rs->db_data["valor_portes"];
    }
    $rs->db_close();

    return $valor_portes;
}


function cancelarEncomenda()
{
    if (isset($_POST['id_enc2']) && $_POST['id_enc2'] > 0) {
        $id_enc=$_POST['id_enc2'];
        global $DB_host,$DB_user,$DB_pass, $DB_name, $site_lang, $site_http_url;
        $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
        $sql='UPDATE encomendas SET Estado="2" WHERE ID="' . $id_enc . '"';
        $res=Runquery($db_link, $DB_name, $sql);
    }
}

function reEncomendarEncomenda()
{
    if (isset($_POST['id_enc2']) && $_POST['id_enc2'] > 0) {
        global $n_enc, $enc, $shop;
        global $DB_host,$DB_user,$DB_pass, $DB_name, $site_lang, $site_http_url;
        $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
        $rs=new DataObj;

        $id_enc=$_POST['id_enc2'];
        $listprods='';
        $listprodsqtds='';
        $sql='SELECT * FROM encomendas_produtos WHERE voucher_id=0 AND Perc_Desconto!=100 AND ID_PAI=' . $id_enc;
        $db_res=$rs->db_open($db_link, $DB_name, $sql);
        while (!$rs->EOF()) {
            $prod_obj_id=$rs->db_data['ID_Produto'];
            $prod_id=$rs->db_data['ID_Produto'];
            $prod_add_qtd=$rs->db_data['Qtd'];

            $listprods .= $prod_obj_id . ',';
            $listprodsqtds .= $prod_add_qtd . ',';

            $rs->db_next();
        }
        $rs->db_close();

        $listprods=substr($listprods, 0, -1);

        echo '<script>';
        echo '$.ajax({
			    type: "GET",
			    url: SITE_HTTP_URL+"pages.php",
			      data: { page_id:6, prod_add_repetir: \'' . $listprods . '\',prod_add_obj_repetir:\'' . $listprods . '\',prod_add_qtd_repetir:\'' . $listprodsqtds . '\' }
			    }).done(function(resultado){
			      openPage(\'' . seo("pages.php?page_id=" . $GLOBALS['cart_purchage_id']) . '\',"_top");
			    });';
        echo '</script>';
    }
}


function limparEncomenda()
{
    unset($_SESSION['CLIENTE_ID_TEMP']);
    unset($_SESSION['ss_shop']);
    unset($_SESSION['ss_n_enc']);
    $shop=array();
    $n_enc=0;

    if ($GLOBALS['module_voucher'] == 1) {
        unset($_SESSION['ss_voucher']);
        unset($_SESSION['ss_n_voucher']);
        $voucher=array();
        $n_voucher=0;
        $_SESSION['ss_voucher']=$voucher;
        $_SESSION['ss_n_voucher']=$n_voucher;
    }
    $_SESSION['ss_shop']=$shop;
    $_SESSION['ss_n_enc']=$n_enc;
}

function tratarMetodosPagamento($idEncomenda, $idMetodo, $totalEncomenda)
{
    $rs=getMetodoPagamentoById($idMetodo);
    if (!$rs->EOF())
	{
        $tipo=$rs->db_data['Tipo'];

        switch ($tipo)
		{
            case (defined('MP_TP_PAYPAL') ? constant('MP_TP_PAYPAL') : -1):
                $return=getMetodoPagamentoPaypalGateway($idMetodo, $totalEncomenda, $idEncomenda);
                break;
            case (defined('MP_TP_TRANS_BANCARIA') ? constant('MP_TP_TRANS_BANCARIA') : -1):
               limparEncomenda();
                $return=getMetodoPagamentoTransBancariaGateway($idMetodo, $totalEncomenda, $idEncomenda);
                break;
            case (defined('MP_TP_UNICRE') ? constant('MP_TP_UNICRE') : -1):
                echo getMetodoPagamentoUnicreGateway($totalEncomenda, $idEncomenda);
                break;
            case (defined('MP_TP_MB_IFTHEN') ? constant('MP_TP_MB_IFTHEN') : -1):
                limparEncomenda();
               $return=getMetodoPagamentoMBIfthenGateway($idEncomenda);
                break;
			case (defined('MP_TP_MB_LUSOPAY') ? constant('MP_TP_MB_LUSOPAY') : -1):
                limparEncomenda();
               $return=getMetodoPagamentoMBLusopayGateway($idEncomenda);
                break;
            case (defined('MP_TP_COBRANCA') ? constant('MP_TP_COBRANCA') : -1):
                limparEncomenda();
                $return=getMetodoPagamentoCobrancaGateway();
                break;
            case (defined('MP_TP_HIPAY') ? constant('MP_TP_HIPAY') : -1):
                $return=getMetodoPagamentoHipayGateway($idEncomenda);
                break;
			case (defined('MP_TP_MB_EASYPAY') ? constant('MP_TP_MB_EASYPAY') : -1):
				limparEncomenda();
                $return=getMetodoPagamentoMBEasypayGateway($idEncomenda);
                break;
            case (defined('MP_TP_MB_SIBS') ? constant('MP_TP_MB_SIBS') : -1):
                limparEncomenda();
                $return=getMetodoPagamentoMBSibsGateway($idEncomenda);
                break;
            case (defined('MP_TP_MBWAY_SIBS') ? constant('MP_TP_MBWAY_SIBS') : -1):
                $mbway_tel = $_POST['mbway_tel'];
                if(!$mbway_tel)
                {
                    //dados incompletos
                    return false;
                }
                else
                {
                    $return=getMetodoPagamentoMBWaySibsGateway($idEncomenda);
                    if($return!=false)limparEncomenda();
                }
                break;
		}
    }
    $rs->db_close();

	return $return;
}

function verificarClientePontos($cli_id, $enc_id)
{die();
    global $DB_host,$DB_user,$DB_pass, $DB_name;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new DataObj;
    $sql='SELECT valor FROM pontos';
    $rs->db_open($db_link, $DB_name, $sql);
    if (!$rs->EOF()) {
        $valor=$rs->db_data["valor"];
    } else {
        $valor=0;
    }
    $rs->db_close();

    if ($valor > 0) {

        $sql='SELECT SUM(TotalDocComIva) AS TotalCompras FROM encomendas WHERE ID_Cliente="' . $cli_id . '"';
        $rs->db_open($db_link, $DB_name, $sql);
        if (!$rs->EOF()) {
            if ($rs->db_data["TotalCompras"] > 0) {
                $TotalCompras=$rs->db_data["TotalCompras"];
            } else {
                $TotalCompras=0;
            }
        } else {
            $TotalCompras=0;
        }
        $rs->db_close();

        $sql='SELECT SUM(Limite) AS TotalLimites FROM pontos_registos WHERE ID_Cliente="' . $cli_id . '"';
        $rs->db_open($db_link, $DB_name, $sql);
        if (!$rs->EOF()) {
            if ($rs->db_data["TotalLimites"] > 0) {
                $TotalLimites=$rs->db_data["TotalLimites"];
            } else {
                $TotalLimites=0;
            }
        } else {
            $TotalLimites=0;
        }
        $rs->db_close();

        $valorComparacao=$TotalCompras - $TotalLimites;
        if ($valorComparacao >= $valor) {
            $sql='INSERT INTO pontos_registos(ID_Cliente,ID_Encomenda,Data,Limite) VALUES ("' . $cli_id . '","' . $enc_id . '","' . date("Y-m-d H:i:s") . '","' . $valor . '")';
            $res=Runquery($db_link, $DB_name, $sql);

            $dados=cliente_logado();
            $body=array('[Nome]' => $dados['Nome'], '[limite]' => numberformat($valor));

            $message=template_email($GLOBALS['template_notificacaopontos'], $body);

            send_email($GLOBALS['Default_notifications_email'], $message['subject'], $message['body']);

        }
    }
}

function lista_compras()
{
	$path="core/";
	global $DB_host,$DB_user,$DB_pass,$DB_name,$key_apagar,$m_resumo,$from,$cli_id,$page_id,$key_wishlist_notloggedin,$site_lang;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;$rs2=new DataObj;$rs3=new Dataobj;
	$i=0;
	if(!$dados=cliente_logado())
    {
		echo show_alerta2($key_wishlist_notloggedin[$site_lang]);
	}
    else
    {

		$url=seo('pages.php?page_id='.intval($_GET['page_id'])).'?show_compras=1';


		if(!$from) $from=0;
		$qtd=10;

		if(isset($_GET['id_enc']) && $_GET['id_enc'] > 0)
		{
			 $total=1;
		}
		else
		{
			$sql_all="Select * from encomendas where ID_Cliente=$cli_id AND Estado > -1";
			$rs->db_open($db_link,$DB_name,$sql_all);
			if(!$rs->EOF()) $total=$rs->db_rows;
			$rs->db_close();
		}

		if(isset($_GET['id_enc']) && $_GET['id_enc'] > 0) $sql="SELECT * FROM encomendas where ID_Cliente=$cli_id AND  Estado > -1 AND ID='".$_GET['id_enc']."' Order by ID desc limit $from,$qtd";
		else $sql="Select * from encomendas where ID_Cliente=$cli_id AND  Estado > -1 Order by ID desc limit $from,$qtd";
		$rs->db_open($db_link,$DB_name,$sql);
		if(!$rs->EOF())
		{

			$i=$count=0;?>
			<script>
			function cancelarEncomenda(id_enc){

				if(confirm("Deseja Cancelar a Encomenda Nº: "+id_enc+"?"))
				{
					return true;
				}
				return false;
			}
			function submitopt(id_enc, enc_token)
			{

				<?php if($GLOBALS['n_enc'] > 0){?>

				Apprise("<?php echo getLinguas('key_prod_cart_on')?>");

				<?php }else{?>
				var empty='';	var escolha='';
				$('.opt_subs').each(function(i, obj){ if($(this).val()=='' || $(this).val()==0) empty=1;});

				if(empty == 1)
				{
					Apprise("<?php echo getLinguas('key_shop_msg_sub')?>");
				}
				else if(confirm("<?php echo getLinguas('key_shop_msg_alterar')?>"))
				{
					//window.open('<?php echo seo('pages.php?page_id='.$GLOBALS['cart_page_id'])?>?id_enc='+id_enc+'&enc_token='+enc_token);
					return true;
				}
				<?php }?>

				return false;
			}
			</script>
			<?php
			if(isset($_GET['id_enc']) && $_GET['id_enc'] > 0)
			{
			?>
			<table width="100%" border="0" cellspacing="0" cellpadding="0">
			<tr>
				<td align="left" valign="middle" class="title2" style="font-weight:bold;text-transform:uppercase"><a href="<?php echo $url?>" class="preto" style="text-decoration:none">« Voltar à listagem de encomendas</a></td>
			</tr>
			</table>
			<br>
			<?php }?>

			<table width="100%" border="0" cellspacing="0" cellpadding="0">
			<tr>
				<td width="2" align="center">&nbsp;</td>
				<td width="140" align="center" valign="middle" class="title2" style="font-weight:bold;text-transform:uppercase;font-size:12px"><b>Data Encomenda</b></td>
				<td width="40"  align="center" valign="middle" class="title2" style="font-weight:bold;text-transform:uppercase;font-size:12px"><b>ID</b></td>
				<td width="140" align="center" valign="middle" class="title2" style="font-weight:bold;text-transform:uppercase;font-size:12px"><b>Tipo Pagamento</b></td>
				<td width="120" valign="middle" align="right" class="title2" style="font-weight:bold;text-transform:uppercase;font-size:12px"><b>Total</b></td>
				<td width="160" align="center" class="title2" style="font-weight:bold;text-transform:uppercase;font-size:12px"><b>Estado</b></td>
				<td align="center" class="title2" style="font-weight:bold;">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="7">&nbsp;</td>
			</tr>
			<?php
			while(!$rs->EOF())
			{
				$count++;
				$IDb=$rs->db_data["ID"];
				$Referencia=$rs->db_data["Referencia"];
				$Cond_pag=$rs->db_data["Cond_pag"];
				$Local_Entrega=$rs->db_data["Local_Entrega"];
				$Tipo=$rs->db_data["Tipo"];
				$Anulada=$rs->db_data["Anulada"];
				$RazaoAnulacao=$rs->db_data["RazaoAnulacao"];
				$ID_Cliente=$rs->db_data["ID_Cliente"];
				$N_Contribuinte=$rs->db_data["enc_Nif"];
				$Des_Social=$rs->db_data["Des_Social"];
				$Contacto=$rs->db_data["enc_Nome"].' '.$rs->db_data["enc_Apelido"];
				$ContactoEntrega=$rs->db_data["enc_Nome_ent"].' '.$rs->db_data["enc_Apelido_ent"];
				$Morada=$rs->db_data["enc_Morada"];
				$Localidade=$rs->db_data["enc_Localidade"];
				$Cod_Pos=$rs->db_data["enc_Codigo_Postal"];
				$Cidade=$rs->db_data["enc_Cidade"];
				$CidadeEntrega=$rs->db_data["enc_Cidade_ent"];
				$Pais=country_name($rs->db_data["enc_Pais"]);
				$PaisEntrega=country_name($rs->db_data["enc_Pais_ent"]);
				$MoradaEntrega=$rs->db_data["enc_Morada_ent"];
				$LocalidadeEntrega=$rs->db_data["LocalidadeEntrega"];
				$Cod_PosEntrega=$rs->db_data["enc_Codigo_Postal_ent"];
				$telefone=$rs->db_data["enc_Telefone"];
				$email=$rs->db_data["enc_Email"];
				$Obs=$rs->db_data["Obs"];
				$Portes=$rs->db_data["Portes"];
				$PortesSemIva=$rs->db_data["PortesSemIva"];
				$Taxas=$rs->db_data["Taxas"];
				$TaxasSemIva=$rs->db_data["TaxasSemIva"];
				$Cobrar=$rs->db_data["Cobrar"];
				$TaxasPaypal=$rs->db_data["TaxasPaypal"];
				$ValorDesconto=$rs->db_data["ValorDesconto"];
				$ID_Vendedor=$rs->db_data["ID_Vendedor"];
				$ID_Distribuidor=$rs->db_data["ID_Distribuidor"];
				$PropostaDe=$rs->db_data["PropostaDe"];
				$ID_Armazem=$rs->db_data["ID_Armazem"];
				$Local_carga=$rs->db_data["Local_carga"];
				$Local_descarga=$rs->db_data["Local_descarga"];
				$Expedicao=$rs->db_data["Expedicao"];
				$Viatura_expedicao=$rs->db_data["Viatura_expedicao"];
				$ID_Expedicao=$rs->db_data["ID_Expedicao"];
				$IDGuia=$rs->db_data["IDGuia"];
				$Operador=$rs->db_data["Operador"];
				$ValorDescontoExtra=$rs->db_data["ValorDescontoExtra"];
				$ValorJustificado=$rs->db_data["ValorJustificado"];
				$TotalDocComIva=$rs->db_data["TotalDocComIva"];
				$TotalDocSemIva=$rs->db_data["TotalDocSemIva"];
				$TotalDocDescontos=$rs->db_data["TotalDocDescontos"];
				$TotalDocOutrasTaxas=$rs->db_data["TotalDocOutrasTaxas"];
				$TotalDocIva=$rs->db_data["TotalDocIva"];
				$Data_Criacao=$rs->db_data["Data_Criacao"];
				$Data_Impressao=$rs->db_data["Data_Impressao"];
				$Data_Doc_Forn=$rs->db_data["Data_Doc_Forn"];
				$Data_expedicao=$rs->db_data["Data_expedicao"];
				$Data_entrega=$rs->db_data["Data_entrega"];
				$Estado=$rs->db_data["Estado"];
				$m_guia=$rs->db_data["IDGuia"];
				$MOEDA=$rs->db_data["MOEDA"];
				$entidadeatm=$rs->db_data["Ent_atm"];
				$referenciaatm=$rs->db_data["Ref_atm"];
				$Metodo_pagamento=$rs->db_data["Metodo_pagamento"];
				$Metodo_expedicao=$rs->db_data["Metodo_envio"];
				$Encomenda_Paga=$rs->db_data["Encomenda_Paga"];
				$enc_token=$rs->db_data["enc_token"];
				$TotalIva=$rs->db_data["TotalIva"];

				$enc_info='';

				$corTexto='#FFF';
				if($count % 2 != 0)	{$cor="#999";$n="1";}
				else				{$cor="#777";$n="2";}


				$enc_state= estado_encomenda($Estado, $GLOBALS['site_lang']);

				$enc_info=$enc_state['titulo'];
				$cor= '#'.$enc_state['cor'];
				$corTexto='#000';


				$extra='';

				$i =0;

				global $id_enc;
				if(isset($id_enc)) $id_enc=intval($id_enc);
				if(isset($from)) $fromurl='&from='.$from;
				$url=seo('pages.php?page_id='.$GLOBALS['areacliente_page_id']).'?show_compras=1&id_enc='.$IDb.$fromurl;

				?>
				<tr onMouseOver="this.style.backgroundColor='#AAA'" onMouseOut="this.style.backgroundColor='<?php echo $cor;?>'" style="color:<?php echo $corTexto;?>;background-color:<?php echo $cor;?>;font-size:12px">
				<td onclick="window.open('<?php echo $url?>','_self');" style="cursor:pointer;font-size:16px;padding-top:4px" width="50" height="35" class="branco" align="center"><?php if($id_enc == $IDb){ }else{?>[+]<?php }?></td>
				<td onclick="window.open('<?php echo $url?>','_self');" style="cursor:pointer;font-size:12px" valign="middle" align="center" class="branco"><?php echo $Data_Criacao;?></td>
				<td onclick="window.open('<?php echo $url?>','_self');" style="cursor:pointer;font-size:12px" valign="middle" align="center" class="branco"><?php echo $IDb;?></td>
				<td onclick="window.open('<?php echo $url?>','_self');" style="cursor:pointer;font-size:12px" valign="middle" align="center" width="150" class="branco"><? echo getNomeMetodoPagamentoByTipo($Metodo_pagamento) ?></td>
				<td onclick="window.open('<?php echo $url?>','_self');" style="cursor:pointer;font-size:12px" valign="middle" align="right" class="branco" ><?php echo  numberformat($TotalDocComIva);?> </td>
				<td onclick="window.open('<?php echo $url?>','_self');" style="cursor:pointer;font-size:12px" align="center"  class="branco" valign="middle"><?php echo $enc_info; ?> </td>
				<td  align="right" class="branco" valign="middle"><?php echo $extra;?> </td>
				</tr>
				<tr>
				<td colspan="7" height="1">

				<?php
				if($id_enc == $IDb)
				{
						if(isset($_GET['altera']) && isset($_GET['id_enc']) && intval($_GET['id_enc']) == intval($_GET['altera']))
						{
							$prod=array();
							$c=migration_count($_GET);
							$keys=array_keys($_GET);

							$i=0;	while($i < $c){	if(substr_count($keys[$i], 'prod_') && $_GET[$keys[$i]]!='') $prod[]=array('prod_id' => str_replace('prod_', '', $keys[$i]), 'estado' => $_GET[$keys[$i]]); $i++; }

							$substituir=0;
							if(migration_count($prod) > 0)
							{
								for($a=0; $a<migration_count($prod); $a++)
								{
									if($prod[$a]['estado'] == 'sub')
									{
										$sql='UPDATE encomendas_produtos SET Substituir=1 WHERE ID_PAI='.intval($_GET['id_enc']).' AND ID_Produto='.$prod[$a]['prod_id'].' AND ID_Cliente='.$cli_id;
										$res=Runquery($db_link,$DB_name,$sql);
										$substituir=1;
									}
									elseif($prod[$a]['estado'] > 0)
									{
										$sql='UPDATE encomendas_produtos SET Estado="'.$prod[$a]['estado'].'" WHERE ID_PAI='.intval($_GET['id_enc']).' AND ID_Produto='.$prod[$a]['prod_id'].' AND ID_Cliente='.$cli_id;
										$res=Runquery($db_link,$DB_name,$sql);
									}

									// echo $sql.'<br>';
								}

								if($substituir == 1)
								{
									?>
									<form id="reenc" method="POST" action="<? echo seo('pages.php?page_id='.$GLOBALS['areacliente_page_id']).'?show_compras=1'; ?>" >
									<input type="hidden" name="id_enc2" value="<?php echo $IDb?>">
									<input type="hidden" name="reencomendar" value="1">
									</form><?php
									echo '<script>$(document).ready(function(){$("#reenc").submit();});</script>';
								}
							}
							else
							{
								echo '<script>$(document).ready(function(){Apprise("'.getLinguas('key_shop_msg_sub').'");});</script>';
							}

						}
						?>
						<form name="substituir_enc" action="<?php echo seo('pages.php?page_id='.$GLOBALS['registo_page_id'])?>" method="GET" onsubmit="return submitopt('<?php echo $IDb?>', '<?php echo $enc_token?>')">
						<input type="hidden" name="show_compras" value="1" />
						<input type="hidden" name="id_enc" value="<?php echo intval($id_enc)?>" />
						<input type="hidden" name="altera" value="<?php echo intval($id_enc)?>" />
						<div style="height:1px;width:1px" id="ancora"></div>
						<br>
						<table width="100%" border=0 cellpadding="2" cellspacing="0">
						<tr>
						<td width="10"></td>
						<td align="left" width="100" style="font-weight:bold;text-transform:uppercase;padding:3px;font-size:12px"><?php echo getLinguas('txt_header_a')?></td>
						<td align="left" style="font-weight:bold;text-transform:uppercase;padding:3px;font-size:12px"><?php echo getLinguas('txt_header_b')?></td>
						<td align="left" width="5" style="font-weight:bold;padding:3px"></td>
						<td align="left" width="80" style="font-weight:bold;text-transform:uppercase;padding:3px;font-size:12px"><?php echo getLinguas('key_preco')?></td>

						<td align="center" width="50" style="font-weight:bold;text-transform:uppercase;padding:3px;font-size:12px"><?php echo getLinguas('txt_header_c')?></td>
						<td align="center" width="100" style="font-weight:bold;text-transform:uppercase;padding:3px;font-size:12px">Total <?php echo getLinguas('key_preco')?></td>

						<td align="right" width="200" style="font-weight:bold;text-align:right;text-transform:uppercase;padding:3px;font-size:12px"><?php echo getLinguas('key_folha_reparacao_estado')?></td>
						<td align="left" width="180" style="font-weight:bold;text-align:center;text-transform:uppercase;padding:3px">&nbsp;</td>
						<td align="left" width="20" >&nbsp;</td>
						</tr><?php
						$altera=0;
						$sql="SELECT * FROM encomendas_produtos WHERE ID_PAI=$IDb AND Apagar=0 AND Estado!=8";
						$rs2->db_open($db_link, $DB_name, $sql);
						while(!$rs2->EOF())
						{
							$IDb=$rs2->db_data["ID"];
							$ID_Cliente=$rs2->db_data["ID_Cliente"];
							$ID_Produto=$rs2->db_data["ID_Produto"];
							$Ref=rtrim($rs2->db_data["Ref"],'-');
							$Nome=$rs2->db_data["Nome"];
							$Qtd=$rs2->db_data["Qtd"];
							$Tamanho=$rs2->db_data["Tamanho"];
							$Cor=$rs2->db_data["Cor"];
							$Valor=$rs2->db_data["Valor"];
							$Valor_Desconto=$rs2->db_data["Valor_Desconto"];
							$Tipo=$rs2->db_data["Tipo"];
							$m_estado=$rs2->db_data["Estado"];
							$enc_state2= estado_encomenda($m_estado, $GLOBALS['site_lang']);
							$ID_Conf=$rs2->db_data["ID_Conf"];
							$login=$rs2->db_data["login"];
							$Chave=$rs2->db_data["Chave"];
							$Obs=$rs2->db_data["Obs"];

							$url=str_replace($site_http_url,'',seo('pages.php?page_id='.$GLOBALS['products_page_id'], $ID_Produto, 2));


							$cor_texto=color_inverse($enc_state2['cor'])

							?>
							<tr style="background:#<?php echo $enc_state2['cor']?>">
							<td style="border-bottom:#000 1px solid" width="10"></td>
							<td height="35" align="left" valign="middle" style="border-bottom:#000 1px solid;color:#<?php echo $cor_texto?>"><a class="preto" target="_blank" href="<?php echo $url?>" style="color:#<?php echo $cor_texto?>"><?php echo $Ref?></a></td>
							<td align="left" valign="middle" style="border-bottom:#000 1px solid;color:#<?php echo $cor_texto?>" ><?php echo $Nome?></td>
							<td align="left" valign="middle" width="5px" style="border-bottom:#000 1px solid;color:#<?php echo $cor_texto?>"></td>
							<td align="left" valign="middle" style="border-bottom:#000 1px solid;color:#<?php echo $cor_texto?>" ><?php echo numberformat($Valor)?></td>
							<td align="center" valign="middle" style="border-bottom:#000 1px solid;color:#<?php echo $cor_texto?>" ><?php echo $Qtd?></td>
							<td align="right" valign="middle" style="border-bottom:#000 1px solid" ><?php echo numberformat(($Valor * $Qtd)-$Valor_Desconto)?></td>
							<td align="right" valign="middle" style="border-bottom:#000 1px solid;color:#<?php echo $cor_texto?>"><?php echo $enc_state2['titulo']?></td>
							<td align="right" valign="middle" style="border-bottom:#000 1px solid;color:#<?php echo $cor_texto?>">

							<?php if($enc_state2['nivel']==3.1)
							{
								$altera=1;
								$status=estados_encomenda(array('3.3', '6'), $GLOBALS['site_lang']);

								if(is_array($status))
								{
								?>
								<select class="opt_subs" style="width:150px" name="prod_<?php echo $ID_Produto?>">
								<?php
								echo '<option value="">'.getLinguas('key_escolher').'</option>';
								echo '<option value="sub">'.getLinguas('key_substituir').'</option>';
								for($a=0; $a<migration_count($status); $a++)
								{
									echo '<option value="'.$status[$a]['estado_id'].'">'.$status[$a]['titulo'].'</option>';
								}
								?>
								</select>
								<?php
								}
							}
							elseif($enc_state2['nivel']==3.2)
							{
								$altera=1;
								$status=estados_encomenda(array('6'), $GLOBALS['site_lang']);

								if(is_array($status))
								{
								?>
								<select class="opt_subs" style="width:150px" name="prod_<?php echo $ID_Produto?>">
								<?php
								echo '<option value="">'.getLinguas('key_escolher').'</option>';
								echo '<option value="sub">'.getLinguas('key_substituir').'</option>';
								for($a=0; $a<migration_count($status); $a++)
								{
									echo '<option value="'.$status[$a]['estado_id'].'">'.$status[$a]['titulo'].'</option>';
								}
								?>
								</select>
								<?php
								}

							} ?></td>
							<td style="border-bottom:#000 1px solid;color:#<?php echo $cor_texto?>" width="10"></td>
							</tr>
							<?php
							$rs2->db_next();
						}

						$rs2->db_close();
						?>
						</table>

						<?php //echo showInfoEncomenda($id_enc, "98%");?>
						<br />


						<?php
						if($altera == 1)
						{
							echo '<center><input type="submit" class="button6" value="'.getLinguas('key_alterar').'"></center>';
						}

					?></form><?php
				}
				?></td></tr>
				<?php
				$rs->db_next();
				$i++;
			}
			?>
			</table>
			<?

			$rs->db_close();
			echo show_paginacao_encomendas($total,$qtd);
		}else{
			echo show_alerta2('Não existem encomendas');
		}
	}
	return $i;
}
function getNomeMetodoExpedicaoByTipo($tipo)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang,$site_http_url;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs2=new DataObj;

	$sql="SELECT me.Tipo, mel.Cabecalho, mel.Cabecalho2 FROM metodos_expedicao me inner join metodos_expedicao_lang mel on mel.ID_PAI=me.ID WHERE me.ID=$tipo AND mel.Lang='".$site_lang."'";
	$rs2->db_open($db_link,$DB_name,$sql);
	if(!$rs2->EOF())
	{
		$metodo_expedicao=($rs2->db_data['Tipo']==2 ? ($rs2->db_data['Cabecalho2'].' '.$rs2->db_data['Cabecalho']) : $rs2->db_data['Cabecalho']);
	}
	$rs2->db_close();
	return $metodo_expedicao;
}

function getNomeMetodoPagamentoByTipo($tipo)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang,$site_http_url;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs2=new DataObj;

	$sql="SELECT mpl.Cabecalho FROM metodos_pagamento mp inner join metodos_pagamento_lang mpl on mpl.ID_PAI=mp.ID WHERE (mp.ID=$tipo OR mp.Tipo=$tipo) AND mpl.Lang='".$site_lang."'";
	// echo $sql;
	$db_res=$rs2->db_open($db_link,$DB_name,$sql);
	if(!$rs2->EOF())
	{
		$metodo_pagamento=$rs2->db_data['Cabecalho'];
	}
	$rs2->db_close();
	return $metodo_pagamento;
}
function show_paginacao_encomendas($total, $qtd)
{
    $str="";
    global $from;
    $from=intval($from) <=0 ? 1 : $from;
    if ($total > $qtd) {
        $total=ceil($total / $qtd);
        $str .= '<div class="news_wrapper">';
        $str .= '<div class="paginacao">';
        if ($from > 6) {
            $p_seo=seo('pages.php?page_id=' . $GLOBALS['minhaconta_page_id']) . '?show_compras=1';
            if (substr_count($p_seo, '?')) {
                $ash='&from=1';
            } else {
                $ash='?from=1';
            }
            $pgn='onclick=window.open("' . $p_seo . $ash . '","_self")';
            $str .= '<button class="product_button" ' . $pgn . ' type="button">1</button>';
        }
        for ($pi=($from - 6); $pi < ($from + 7); $pi++) {
            $p_seo=seo('pages.php?page_id=' . $GLOBALS['minhaconta_page_id']) . '?show_compras=1';
            if (substr_count($p_seo, '?')) {
                $ash='&from=' . $pi;
            } else {
                $ash='?from=' . $pi;
            }
            $pgn='onclick=window.open("' . $p_seo . $ash . '","_self")';
            $str .= ($pi >= 1 && $pi <= $total) ? $from == $pi ? '<button class="product_button_selected" ' . $pgn . ' type="button">' . sprintf(($pi)) . '</button>' : '<button class="product_button" ' . $pgn . ' type="button">' . sprintf(($pi)) . '</button>' : '';
        }
        if ($total != $from && $from + 6 < $total) {
            $p_seo=seo('pages.php?page_id=' . $GLOBALS['minhaconta_page_id']) . '?show_compras=1';
            if (substr_count($p_seo, '?')) {
                $ash='&from=' . $total;
            } else {
                $ash='?from=' . $total;
            }
            $pgn='onclick=window.open("' . $p_seo . $ash . '","_self")';
            $str .= '<button title="Próximo" class="product_button" ' . $pgn . ' type="button"><img border="0" src="' . $GLOBALS['site_http_url'] . 'layout/default/filtros/foward.png"></button>';
        }
        $str .= '</div><div class="c"></div>';
    }

    return $str;
}

function showInfoEncomenda($enc_id, $width='100%', $external=0, $extramsg="")
{
    global $DB_host,$DB_user,$DB_pass, $DB_name;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new DataObj;
    $rs3=new Dataobj;

    $messagebody='';
	$width='100%';

    $sql="SELECT * FROM encomendas WHERE ID='{$enc_id}'";
    $rs->db_open($db_link, $DB_name, $sql);
    if (!$rs->EOF())
	{
        $IDb=$rs->db_data["ID"];
        $N_Contribuinte=$rs->db_data["enc_Nif"];
        $Contacto=$rs->db_data["enc_Nome"] . ' ' . $rs->db_data["enc_Apelido"];
        $Contacto2=$rs->db_data["enc_Nome_ent"] . ' ' . $rs->db_data["enc_Apelido_ent"];
        $Morada=$rs->db_data["enc_Morada"];
        $Localidade=$rs->db_data["enc_Cidade"];
        $Cod_Pos=$rs->db_data["enc_Codigo_Postal"];
        $MoradaEntrega=$rs->db_data["enc_Morada_ent"];
        $LocalidadeEntrega=$rs->db_data["enc_Cidade_ent"];
        $Cod_PosEntrega=$rs->db_data["enc_Codigo_Postal_ent"];
        $telefone=$rs->db_data["enc_Telefone"];
        $telefoneEntrega=($rs->db_data["enc_Telefone_ent"] == '' ? $rs->db_data["enc_Telefone"] : $rs->db_data["enc_Telefone_ent"]);
        $email=$rs->db_data["enc_Email"];
        $Portes=$rs->db_data["Portes"];
        $Taxas=$rs->db_data["Taxas"];
        $ValorDesconto=$rs->db_data["ValorDesconto"];
        $TotalDocComIva=$rs->db_data["TotalDocComIva"];
        $TotalDocSemIva=$rs->db_data["TotalDocSemIva"];
        $TotalIva=$rs->db_data["TotalIva"];
        $Data_Criacao=$rs->db_data["Data_Criacao"];
        $entidadeatm=$rs->db_data["Ent_atm"];
        $referenciaatm=$rs->db_data["Ref_atm"];
        $Metodo_pagamento=$rs->db_data["Metodo_pagamento"];
        $Metodo_expedicao=$rs->db_data["Metodo_envio"];
		$enc_pagamento_dados=$rs->db_data["enc_pagamento_dados"];
		$Obs=$rs->db_data["Obs"];

		$Metodo_pagamentoNome = getNomeMetodoPagamentoByID($Metodo_pagamento);
        $Metodo_expedicaoNome = getNomeMetodoExpedicaoById($Metodo_expedicao);


        $messagebody .= '<div id="encomenda-bloco" style="max-width:900px;margin: 0 auto">';

        $messagebody .= '<div style="clear:both"></div>';

        $messagebody .= '<table width="' . $width . '" cellspacing="0" cellpadding="0" border="0">';
		$messagebody .= '<tr style="border:1px solid #d6d5d5;">';
        $messagebody .= '<td style="font-size:12px;font-weight:bold;padding:10px;background:#e7e7e7;" colspan="2">Nº da Encomenda: ' . $IDb . '</td>';
        $messagebody .= '</tr>';
		$messagebody .= '<tr style="border:1px solid #d6d5d5;">';
        $messagebody .= '<td style="font-size:12px;font-weight:bold;padding:10px;background:#e7e7e7;" colspan="2">Encomenda efetuada: ' . date('Y-m-d', strtotime($Data_Criacao)) . '</td>';
        $messagebody .= '</tr>';

        $messagebody .= '<tr style="border:1px solid #d6d5d5;">';
        $messagebody .= '<td width="50%" style="font-size:12px;font-weight:bold;padding:10px;background:#e7e7e7;text-align:left">Dados de Facturação</td>';
        $messagebody .= '<td width="50%" style="font-size:12px;font-weight:bold;padding:10px;background:#e7e7e7;text-align:left">Endereço de Envio</td>';
        $messagebody .= '</tr>';
        $messagebody .= '<tr style="border:1px solid #d6d5d5;">';
        $messagebody .= '<td style="font-size:12px;padding:10px;">';
        $messagebody .= '<span style="font-weight: bold;">' . $Contacto . '</span><br><br>';
        $messagebody .= 'Morada: ' . $Morada . '<br>';
        $messagebody .= 'Código Postal: ' . $Cod_Pos . '<br>';
        $messagebody .= 'Localidade: ' . $Localidade . '<br><br>';
        $messagebody .= 'Email: ' . $email . '<br>';
        $messagebody .= 'Nº Contribuinte: ' . $N_Contribuinte . '<br>';
        $messagebody .= 'Telefone: ' . $telefone . '<br>';
        $messagebody .= '</td>';
        $messagebody .= '<td style="font-size:12px;padding:10px;">';
        $messagebody .= '<span style="font-weight: bold;">' . $Contacto2 . '</span><br><br>';
        $messagebody .= 'Morada: ' . $MoradaEntrega . '<br>';
        $messagebody .= 'Código Postal: ' . $Cod_PosEntrega . '<br>';
        $messagebody .= 'Localidade: ' . $LocalidadeEntrega . '<br><br>';
        $messagebody .= 'Telefone: ' . $telefoneEntrega . '<br><br><br>';
        $messagebody .= '</td>';
        $messagebody .= '</tr>';
        $messagebody .= '</table>';

		if($Obs !='')
		{
			$messagebody .= '<table width="' . $width . '" cellspacing="0" cellpadding="0" border="0">';
			$messagebody .= '<tr style="border:1px solid #d6d5d5;">';
			$messagebody .= '<td style="font-size:12px;font-weight:bold;padding:10px;background:#e7e7e7;">Observações</td>';
			$messagebody .= '</tr>';
			$messagebody .= '<tr style="border:1px solid #d6d5d5;">';
			$messagebody .= '<td style="font-size:12px;padding:10px;">' . $Obs . '</td>';
			$messagebody .= '</tr>';
			$messagebody .= '</table>';
		}

		if($Metodo_expedicaoNome != '')
		{
			$messagebody .= '<table width="' . $width . '" cellspacing="0" cellpadding="0" border="0">';
			$messagebody .= '<tr style="border:1px solid #d6d5d5;">';
			$messagebody .= '<td style="font-size:12px;font-weight:bold;padding:10px;background:#e7e7e7;">Entregas</td>';
			$messagebody .= '</tr>';
			$messagebody .= '<tr style="border:1px solid #d6d5d5;">';
			$messagebody .= '<td style="font-size:12px;padding:10px;">' . $Metodo_expedicaoNome . '</td>';
			$messagebody .= '</tr>';
			$messagebody .= '</table>';
		}

		$m_pagamento_tipo = getNomeMetodoPagamentoByTipo_ID($Metodo_pagamento);

		if($m_pagamento_tipo == (defined('MP_TP_TRANS_BANCARIA') ? constant('MP_TP_TRANS_BANCARIA') : -1) || $m_pagamento_tipo == (defined('MP_TP_MB_LUSOPAY') ? constant('MP_TP_MB_LUSOPAY') : -1) || $m_pagamento_tipo == (defined('MP_TP_MB_IFTHEN') ? constant('MP_TP_MB_IFTHEN') : -1) || $m_pagamento_tipo == (defined('MP_TP_MB_EASYPAY') ? constant('MP_TP_MB_EASYPAY') : -1) || $m_pagamento_tipo == (defined('MP_TP_MB_SIBS') ? constant('MP_TP_MB_SIBS') : -1))
		{
			$messagebody .= '<table width="' . $width . '" cellspacing="0" cellpadding="0" border="0">';
			$messagebody .= '<tr style="border:1px solid #d6d5d5;">';
			$messagebody .= '<td width="50%" style="font-size:12px;font-weight:bold;padding:10px;background:#e7e7e7;">Pagamento Escolhido</td>';
			$messagebody .= '<td width="50%" style="font-size:12px;font-weight:bold;padding:10px;background:#e7e7e7;">Informações para pagamento</td>';
			$messagebody .= '</tr>';
			$messagebody .= '<tr style="border:1px solid #d6d5d5;">';
			$messagebody .= '<td style="font-size:12px;padding:10px;">' . $Metodo_pagamentoNome . '</td>';
			$messagebody .= '<td style="font-size:12px;padding:10px;" align="left">' . stripslashes($enc_pagamento_dados) . '</td>';
			$messagebody .= '</tr>';
			$messagebody .= '</table>';
		}
		else
		{
			$messagebody .= '<table width="' . $width . '" cellspacing="0" cellpadding="0" border="0">';
			$messagebody .= '<tr style="border:1px solid #d6d5d5;">';
			$messagebody .= '<td style="font-size:12px;font-weight:bold;padding:10px;background:#e7e7e7;">'.getLinguas('key_pagamento').'</td>';
			$messagebody .= '</tr>';
			$messagebody .= '<tr style="border:1px solid #d6d5d5;">';
			$messagebody .= '<td style="font-size:12px;padding:10px;">' . $Metodo_pagamentoNome . '</td>';
			$messagebody .= '</tr>';
			$messagebody .= '</table>';
		}

        $messagebody .= '<table width="' . $width . '" cellspacing="0" cellpadding="0" border="0"  style="margin-top:17px;">';
        $messagebody .= '<tr style="border:1px solid #d6d5d5;">';
        $messagebody .= '<td style="font-size:12px;font-weight:bold;padding:10px;background:#e7e7e7;" width="10%" valign="middle">Referência</td>';
        $messagebody .= '<td style="font-size:12px;font-weight:bold;padding:10px;background:#e7e7e7;" width="50%" valign="middle">Nome Produto</td>';
        $messagebody .= '<td style="font-size:12px;font-weight:bold;padding:10px;background:#e7e7e7;" width="10%" valign="middle" align="right">Qtd</td>';
        $messagebody .= '<td style="font-size:12px;font-weight:bold;padding:10px;background:#e7e7e7;" width="15%" valign="middle" align="right">Preço Unitário</td>';
        $messagebody .= '<td style="font-size:12px;font-weight:bold;padding:10px;background:#e7e7e7;" width="15%" valign="middle" align="right">Subtotal</td>';
        $messagebody .= '</tr>';

		$messagebody .= get_produto_encomendado($enc_id);
		$ofertas = get_produto_encomendado_ofertas($enc_id);
		$messagebody .= $ofertas['messagebody'];


        $messagebody .= '<tr style="border:1px solid #d6d5d5;border-top:none !important;border-bottom:none !important;">';
        $messagebody .= '<td style="font-size:12px;padding:10px;border-top:#d6d5d5 1px solid" colspan="4" align="right"><span style="font-weight:bold;">Sub-total</span></td>';
        $messagebody .= '<td style="font-size:12px;padding:10px;border-top:#d6d5d5 1px solid" align="right">' . numberformat($TotalDocSemIva) . '</td>';
        $messagebody .= '</tr>';
        if ($Portes > 0) {
            $messagebody .= '<tr style="border:1px solid #d6d5d5;border-top:none !important;border-bottom:none !important;">';
            $messagebody .= '<td style="font-size:12px;padding:10px;" colspan="4" align="right"><span style="font-weight:bold;">Portes</span></td>';
            $messagebody .= '<td style="font-size:12px;padding:10px;" align="right">' . numberformat($Portes) . '</td>';
            $messagebody .= '</tr>';
        } else {
            $messagebody .= '<tr style="border:1px solid #d6d5d5;border-top:none !important;border-bottom:none !important;">';
            $messagebody .= '<td style="font-size:12px;padding:10px;" colspan="4" align="right"><span style="font-weight:bold;">Portes</span></td>';
            $messagebody .= '<td style="font-size:12px;padding:10px;" align="right">Gratuíto</td>';
            $messagebody .= '</tr>';
        }
        $messagebody .= '<tr style="border:1px solid #d6d5d5;border-top:none !important;border-bottom:none !important;">';
        $messagebody .= '<td style="font-size:12px;padding:10px;" colspan="4" align="right"><span style="font-weight:bold;">Taxas</span></td>';
        $messagebody .= '<td style="font-size:12px;padding:10px;" align="right">' . numberformat($Taxas) . '</td>';
        $messagebody .= '</tr>';
        $messagebody .= '<tr style="border:1px solid #d6d5d5;border-top:none !important;border-bottom:none !important;">';
        $messagebody .= '<td style="font-size:12px;padding:10px;" colspan="4" align="right"><span style="font-weight:bold;">IVA</span></td>';
        $messagebody .= '<td style="font-size:12px;padding:10px;" align="right">' . numberformat($TotalIva) . '</td>';
        $messagebody .= '</tr>';
        $messagebody .= '<tr style="border:1px solid #d6d5d5;">';
        $messagebody .= '<td style="font-size:12px;padding:10px;" colspan="4" align="right"><span style="font-weight:bold;">TOTAL</span></td>';
        $messagebody .= '<td style="font-size:12px;padding:10px;" align="right">' . numberformat($TotalDocComIva) . '</td>';
        $messagebody .= '</tr>';
        $messagebody .= '</table>';
        $messagebody .= '</div>';

    }

    return $messagebody;
}



function get_produto_encomendado($enc_id = 0)
{
	global $DB_host,$DB_user,$DB_pass, $DB_name, $site_http_url;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs3=new DataObj;


	// Tipo = 1 PRODUTOS
	// Tipo = 0 Extensoes garantia, portes, etc
	// Tipo = 2 PROMOCOES

	$messagebody = '';
	$sql = "SELECT * FROM encomendas_produtos WHERE ID_PAI=" . $enc_id.' AND ID_Produto_Pai = 0 AND Tipo=1 ORDER BY ID ASC';
	// echo $sql.'<br>';
	$rs3->db_open($db_link, $DB_name, $sql);
	while (!$rs3->EOF())
	{
		$ID_linha_Produto=$rs3->db_data["ID"];
		$ID_Produto=$rs3->db_data["ID_Produto"];
		$Ref=$rs3->db_data["Ref"];
		$Nome=$rs3->db_data["Nome"];
		$Qtd=$rs3->db_data["Qtd"];
		$Valor=$rs3->db_data["Valor"];
		$Valor_Desconto=0;//$rs3->db_data["Valor_Desconto"];
		$Perc_Desconto=0;//$rs3->db_data["Perc_Desconto"];
		$voucher_id=$rs3->db_data["voucher_id"];


		$valorqtd=$Valor * $Qtd;
		$desconto=0;
		$oferta=0;
		if ($Perc_Desconto == 100) {
			$oferta=1;
		} elseif ($Perc_Desconto > 0) {
			$desconto=$Qtd * $Valor_Desconto;
			$descontoNome='DESCONTO';
			// $descontoNome .= ' (' . round($Perc_Desconto, 2) . '%)';
		}


		$urlprod='';
		if ($voucher_id == 0)
		{
			$urlprod = seo('pages.php?page_id=' . $GLOBALS['products_page_id'] . '&prod_id=' . $ID_Produto, $ID_Produto, 2);
			$info = get_produtc_info($ID_Produto);
		}

		if ($voucher_id == 0)
		{
			$messagebody .= '<tr style="border:1px solid #d6d5d5;">';
			$messagebody .= '<td style="font-size:12px;padding:10px;border-top:#d6d5d5 1px solid" valign="middle"><b>' . $Ref . '</b></td>';
			$messagebody .= '<td style="font-size:12px;padding:10px;border-top:#d6d5d5 1px solid" valign="middle"><b>' . $Nome . '</b></td>';
			if ($oferta)
			{
				$messagebody .= '<td style="font-size:12px;padding:10px;border-top:#d6d5d5 1px solid" valign="middle" align="right">Oferta</td>';
				$messagebody .= '<td style="font-size:12px;padding:10px;border-top:#d6d5d5 1px solid" valign="middle" align="right">&nbsp;</td>';
				$messagebody .= '<td style="font-size:12px;padding:10px;border-top:#d6d5d5 1px solid" valign="middle" align="right">&nbsp;</td>';
			}
			else
			{
				$messagebody .= '<td style="font-size:12px;padding:10px;border-top:#d6d5d5 1px solid" valign="middle" align="right"><b>' . $Qtd . '</b></td>';
				$messagebody .= '<td style="font-size:12px;padding:10px;border-top:#d6d5d5 1px solid" valign="middle" align="right"><b>' . numberformat($Valor) . '</b></td>';
				$messagebody .= '<td style="font-size:12px;padding:10px;border-top:#d6d5d5 1px solid" valign="middle" align="right"><b>' . numberformat($valorqtd) . '</b></td>';
			}
			$messagebody .= '</tr>';
/* 			if($desconto)
			{
				$messagebody .= '<tr><td style="font-size:12px;padding:10px;" colspan=3 align="right" valign="middle">' . $descontoNome . ': </td><td style="font-size:12px;padding:10px;" align="right" valign="middle">-' . numberformat($desconto) . '</td></tr>';
				$messagebody .= '<tr><td style="font-size:12px;padding:10px;" colspan=3 align="right" valign="middle">SUB-TOTAL: </td><td style="font-size:12px;padding:10px;" align="right" valign="middle">' . numberformat($valorqtd - $desconto) . '</td></tr>';
			} */
		}
		else
		{
			if ($Ref != "")
			{
				$info_prod=get_produtc_info($ID_Produto);
				$messagebody .= '<tr>';
				$messagebody .= '<td style="font-size:12px;padding:10px;border-top:#d6d5d5 1px solid"valign="middle" align="center"><img src="' . $GLOBALS['site_http_url'] . $info_prod['prd_imgm_cart'] . '" border="0"></td>';
				$messagebody .= '<td style="font-size:12px;padding:10px;border-top:#d6d5d5 1px solid" valign="middle" align="center">';
				$messagebody .= '<div class="titulo">' . getLinguas('key_voucher_oferta2', $GLOBALS['site_lang']) . '</div>';
				$messagebody .= '<div class="subtitulo">' . $Nome . '</div>';
				$messagebody .= '</td>';
				$messagebody .= '<td style="font-size:12px;padding:10px;border-top:#d6d5d5 1px solid" valign="middle" align="center"></td>';
				$messagebody .= '<td style="font-size:12px;padding:10px;border-top:#d6d5d5 1px solid" valign="middle" align="right"></td>';
				$messagebody .= '</tr>';
			}
		}

		// DEVOLVE LINHAS DAS PROMOCOES
		$total_descontos = 0; $tem_descontos = 0;
		$messagebody_res = get_produto_encomendado_promos($enc_id, $ID_linha_Produto);
		if($messagebody_res['messagebody'])
		{
			$tem_descontos = 1;
			$messagebody .= $messagebody_res['messagebody'];
			$total_descontos = $messagebody_res['valorqtd_total'];
		}

		// DEVOLVE LINHAS DAS PORTES/EXTENSAO GARANTIA ETC
		$total_outros = 0; $tem_outros = 0;
		$messagebody_res = get_produto_encomendado_outros($enc_id, $ID_linha_Produto);
		if($messagebody_res['messagebody'])
		{
			$tem_outros = 1;
			$messagebody .= $messagebody_res['messagebody'];
			$total_outros = $messagebody_res['valorqtd_total'];
		}

		if($total_descontos > 0)
		{

			$messagebody .= '<tr style="border:1px solid #d6d5d5;">';
			$messagebody .= '<td style="font-size:12px;padding:10px;background:#ececec" valign="middle">&nbsp;</td>';
			$messagebody .= '<td style="font-size:12px;padding:10px;background:#ececec" valign="middle">&nbsp;</td>';

			$messagebody .= '<td style="font-size:12px;padding:10px;background:#ececec" valign="middle" align="right">&nbsp;</td>';
			$messagebody .= '<td style="font-size:12px;padding:10px;background:#ececec" valign="middle" align="right"><b>Sub-total:</b></td>';
			$messagebody .= '<td style="font-size:12px;padding:10px;background:#ececec" valign="middle" align="right"><b>' . numberformat(($valorqtd - $total_descontos) + $total_outros) . '</b></td>';

			$messagebody .= '</tr>';

			// $messagebody .= '<tr><td style="font-size:12px;padding:10px;" colspan=3 align="right" valign="middle">' . $descontoNome . ': </td><td style="font-size:12px;padding:10px;" align="right" valign="middle">-' . numberformat($desconto) . '</td></tr>';
			// $messagebody .= '<tr><td style="font-size:12px;padding:10px;" colspan=3 align="right" valign="middle">SUB-TOTAL: </td><td style="font-size:12px;padding:10px;" align="right" valign="middle">' . numberformat(($valorqtd - $total_descontos) + $total_outros) . '</td></tr>';
		}
		elseif($tem_outros == 1)
		{
			$messagebody .= '<tr style="border:1px solid #d6d5d5;">';
			$messagebody .= '<td style="font-size:12px;padding:10px;background:#ececec" valign="middle">&nbsp;</td>';
			$messagebody .= '<td style="font-size:12px;padding:10px;background:#ececec" valign="middle">&nbsp;</td>';

			$messagebody .= '<td style="font-size:12px;padding:10px;background:#ececec" valign="middle" align="right">&nbsp;</td>';
			$messagebody .= '<td style="font-size:12px;padding:10px;background:#ececec" valign="middle" align="right"><b>Sub-total:</b></td>';
			$messagebody .= '<td style="font-size:12px;padding:10px;background:#ececec" valign="middle" align="right"><b>' . numberformat(($valorqtd) + $total_outros) . '</b></td>';

			$messagebody .= '</tr>';
		}

		$rs3->db_next();
	}
	$rs3->db_close();

	return $messagebody;

}

function get_produto_encomendado_promos($enc_id = 0, $produto_pai = 0)
{
	 global $DB_host,$DB_user,$DB_pass, $DB_name, $site_http_url;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs3=new DataObj;

	$messagebody = ''; $valorqtd_total = 0;
	$sql = "SELECT * FROM encomendas_produtos WHERE ID_PAI=" . $enc_id.' AND ID_Produto_Pai = '.$produto_pai.' AND Tipo=2 ORDER BY ID ASC';
	$rs3->db_open($db_link, $DB_name, $sql);
	while (!$rs3->EOF())
	{
		$ID_linha_Produto=$rs3->db_data["ID"];
		$ID_Produto=$rs3->db_data["ID_Produto"];
		$Ref=$rs3->db_data["Ref"];
		$Nome=$rs3->db_data["Nome"];
		$Qtd=$rs3->db_data["Qtd"];
		$Valor=$rs3->db_data["Valor"];
		$Valor_Desconto=0;//$rs3->db_data["Valor_Desconto"];
		$Perc_Desconto=0;//$rs3->db_data["Perc_Desconto"];
		$voucher_id=$rs3->db_data["voucher_id"];


		$valorqtd = $Valor;
		$valorqtd_total += $Valor;

		$messagebody .= '<tr style="border:1px solid #d6d5d5;">';
		$messagebody .= '<td style="font-size:12px;padding:10px;" valign="middle">' . $Ref . '</td>';
		$messagebody .= '<td style="font-size:12px;padding:10px;" valign="middle">' . $Nome . '</td>';

		$messagebody .= '<td style="font-size:12px;padding:10px;" valign="middle" align="right">&nbsp;</td>';
		$messagebody .= '<td style="font-size:12px;padding:10px;" valign="middle" align="right">&nbsp;</td>';
		$messagebody .= '<td style="font-size:12px;padding:10px;" valign="middle" align="right"> - ' . numberformat($valorqtd) . '</td>';

		$messagebody .= '</tr>';

		$rs3->db_next();
	}
	$rs3->db_close();

	return array('messagebody' => $messagebody, 'valorqtd_total' => $valorqtd_total);

}

function get_produto_encomendado_outros($enc_id = 0, $produto_pai = 0)
{
	global $DB_host,$DB_user,$DB_pass, $DB_name, $site_http_url;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs3=new DataObj;

	$messagebody = ''; $valorqtd_total = 0;
	$sql = "SELECT * FROM encomendas_produtos WHERE ID_PAI=" . $enc_id.' AND ID_Produto_Pai = '.$produto_pai.' AND Tipo=0 ORDER BY ID ASC';
	$rs3->db_open($db_link, $DB_name, $sql);
	while (!$rs3->EOF())
	{
		$ID_linha_Produto=$rs3->db_data["ID"];
		$ID_Produto=$rs3->db_data["ID_Produto"];
		$Ref=$rs3->db_data["Ref"];
		$Nome=$rs3->db_data["Nome"];
		$Qtd=$rs3->db_data["Qtd"];
		$Valor=$rs3->db_data["Valor"];
		$Valor_Desconto=0;//$rs3->db_data["Valor_Desconto"];
		$Perc_Desconto=0;//$rs3->db_data["Perc_Desconto"];
		$voucher_id=$rs3->db_data["voucher_id"];


		$valorqtd=$Valor * $Qtd;

		$valorqtd_total += ($Valor * $Qtd);

		$messagebody .= '<tr style="border:1px solid #d6d5d5;">';
		$messagebody .= '<td style="font-size:12px;padding:10px;" valign="middle">' . $Ref . '</td>';
		$messagebody .= '<td style="font-size:12px;padding:10px;" valign="middle">' . $Nome . '</td>';

		$messagebody .= '<td style="font-size:12px;padding:10px;" valign="middle" align="right">' . $Qtd . '</td>';
		$messagebody .= '<td style="font-size:12px;padding:10px;" valign="middle" align="right">' . ($Valor > 0 ? numberformat($Valor) : '') . '</td>';
		$messagebody .= '<td style="font-size:12px;padding:10px;" valign="middle" align="right">' . numberformat($valorqtd) . '</td>';

		$messagebody .= '</tr>';


		$rs3->db_next();
	}
	$rs3->db_close();

	return array('messagebody' => $messagebody, 'valorqtd_total' => $valorqtd_total);

}

function get_produto_encomendado_ofertas($enc_id = 0, $produto_pai = 0)
{
	global $DB_host,$DB_user,$DB_pass, $DB_name, $site_http_url;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs3=new DataObj;

	$messagebody = ''; $valorqtd_total = 0;
	$sql = "SELECT * FROM encomendas_produtos WHERE ID_PAI=" . $enc_id.' AND ID_Produto_Pai = '.$produto_pai.' AND Tipo=3 ORDER BY ID ASC';
	$rs3->db_open($db_link, $DB_name, $sql);
	while (!$rs3->EOF())
	{
		$ID_linha_Produto=$rs3->db_data["ID"];
		$ID_Produto=$rs3->db_data["ID_Produto"];
		$Ref=$rs3->db_data["Ref"];
		$Nome=$rs3->db_data["Nome"];
		$Qtd=$rs3->db_data["Qtd"];
		$Valor=$rs3->db_data["Valor"];
		$Valor_Desconto=0;//$rs3->db_data["Valor_Desconto"];
		$Perc_Desconto=0;//$rs3->db_data["Perc_Desconto"];
		$voucher_id=$rs3->db_data["voucher_id"];


		$valorqtd=$Valor * $Qtd;

		$valorqtd_total += ($Valor * $Qtd);

		$messagebody .= '<tr style="border:1px solid #d6d5d5;">';
		$messagebody .= '<td style="font-size:12px;padding:10px;" valign="middle">&nbsp;</td>';
		$messagebody .= '<td style="font-size:12px;padding:10px;" valign="middle">' . $Nome . '</td>';

		$messagebody .= '<td style="font-size:12px;padding:10px;" valign="middle" align="right">' . $Qtd . '</td>';
		$messagebody .= '<td style="font-size:12px;padding:10px;" valign="middle" align="right">&nbsp;</td>';
		$messagebody .= '<td style="font-size:12px;padding:10px;" valign="middle" align="right">Oferta</td>';

		$messagebody .= '</tr>';


		$rs3->db_next();
	}
	$rs3->db_close();

	return array('messagebody' => $messagebody, 'valorqtd_total' => $valorqtd_total);

}

function showCurrency()
{
    $result='';
    $pageURL=get_uri();

    global $DB_host,$DB_user,$DB_pass, $DB_name, $site_http_url;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new DataObj;

    $sql="SELECT * FROM currency WHERE currency_estado=1";
    $rs->db_open($db_link, $DB_name, $sql);
    $t=0;
    $currency=array();
    while (!$rs->EOF()) {
        $currency[$t]['ID']=$rs->db_data['currency_id'];
        $currency[$t]['country']=$rs->db_data['country'];
        $currency[$t]['symbol']=$rs->db_data['currency_symbol'];
        $currency[$t]['img_ext']=$rs->db_data['img_ext'];
        $rs->db_next();
        $t++;
    }
    $rs->db_close();
    $c=0;
    while ($c < $t) {
        $country=$currency[$c]['country'];
        $pageURL=str_replace("?site_country=" . $country, "", $pageURL);
        $pageURL=str_replace("&site_country=" . $country, "", $pageURL);
        $c++;
    }
    if (substr_count($pageURL, "?") > 0) {
        $op="&";
    } else {
        $op="?";
    }
    if ($t > 1) {
        $result .= '<div class="CurrencyT helvRm">';
        $c=0;
        while ($c < $t) {
            $img_ext=$currency[$c]['img_ext'];
            $country=$currency[$c]['country'];
            $ID=$currency[$c]['ID'];
            $symbol=$currency[$c]['symbol'];
            $img_ext=$currency[$c]['img_ext'];
            if ($img_ext) {
                $img='<img src="' . $site_http_url . '/files/currency/' . $ID . '_1.' . $img_ext . '">&nbsp;';
            } else {
                $img=$symbol;
            }
            $result .= '<button onclick="window.open(\'' . $pageURL . $op . 'site_country=' . $country . '\',\'_self\')">' . $img . '</button>';
            $c++;
        }
        $result .= '</div>';
    }

    return $result;
}

function hasProdutosCarrinhoTemporario($cli_id)
{
    global $DB_host,$DB_user,$DB_pass, $DB_name;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new Dataobj;
    $total=0;
    $sql='SELECT count(*) AS Num FROM encomendas_temp WHERE ID_Cliente="' . $cli_id . '"';
    $rs->db_open($db_link, $DB_name, $sql);
    if (!$rs->EOF()) {
        $total=$rs->db_data['Num'];
    }
    $rs->db_close();

    return $total;
}
function getNomeMetodoPagamentoByTipo_ID($tipo)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang,$site_http_url;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs2=new DataObj;
	$Tipo=0;
	$sql="SELECT Tipo FROM metodos_pagamento WHERE ID=$tipo";
	$db_res=$rs2->db_open($db_link,$DB_name,$sql);
	if(!$rs2->EOF())
	{
		$Tipo=$rs2->db_data['Tipo'];
	}
	$rs2->db_close();
	return $Tipo;
}
function getProdutosCarrinhoTemporario($cli_id)
{
    global $DB_host,$DB_user,$DB_pass, $DB_name;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new Dataobj;
    $erro='';
    $sql='SELECT * FROM encomendas_temp WHERE ID_Cliente="' . $cli_id . '"';
    $rs->db_open($db_link, $DB_name, $sql);

    return $rs;
}

function insertProdutosCarrinhoTemporario($cli_id, $ID_Produto, $Qtd)
{
    global $DB_host,$DB_user,$DB_pass, $DB_name;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new Dataobj;
    $sql='SELECT * FROM encomendas_temp WHERE ID_Cliente="' . $cli_id . '" AND ID_Produto="' . $ID_Produto . '"';
    $rs->db_open($db_link, $DB_name, $sql);
    if ($rs->EOF()) {
        $sql='INSERT INTO encomendas_temp(ID_Cliente,ID_Produto,Qtd) VALUES ("' . $cli_id . '","' . $ID_Produto . '","' . $Qtd . '")';
        $res=Runquery($db_link, $DB_name, $sql);
    } else {
        $Qtd2=intval($rs->db_data['Qtd']) + $Qtd;
        $sql='UPDATE encomendas_temp SET Qtd="' . $Qtd2 . '" WHERE ID_Cliente="' . $cli_id . '" AND ID_Produto="' . $ID_Produto . '"';
        $res=Runquery($db_link, $DB_name, $sql);
    }
    $rs->db_close();
}

function deleteProdutosCarrinhoTemporario($cli_id, $ID_Produto=0)
{
    global $DB_host,$DB_user,$DB_pass, $DB_name;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    if ($ID_Produto > 0) {
        $and=' AND ID_Produto="' . $ID_Produto . '"';
    } else {
        $and='';
    }
    $sql='DELETE FROM encomendas_temp WHERE ID_Cliente="' . $cli_id . '"' . $and;
    $res=Runquery($db_link, $DB_name, $sql);
}

function showMensagemProdutosCarrinhoTemporario($cli_id)
{
    ?>

    <form id="carrinho_temp" method="post" name="carrinho_temp" action="<? echo seo('pages.php?page_id=' . $GLOBALS['registo_page_id']) . '?show_compras=1'; ?>">
        <input type="hidden" id="tipo_carrinho_temp" name="tipo_carrinho_temp" value="0"/>
        <div class="titulo_pagina">Carrinho guardado</div>
        <br> <br> <br>
        <table border="0" cellpadding="0" cellspacing="10" style="margin:0 auto">
            <tr>
                <td colspan="3">“Deseja voltar a carregar os produtos no seu carrinho? Se sim, todos os produtos já adicionados serão adicionados ao carrinho.
                </td>
            </tr>
            <tr>
                <td colspan="3">&nbsp;</td>
            </tr>
            <tr>
                <td align="center">
                    <div class="tip-left"></div>
                    <div class="button_arrow HvMd" onclick="document.getElementById('tipo_carrinho_temp').value=0;document.carrinho_temp.submit();">
                        NÃO
                    </div>
                </td>
                <td align="center" width="10">&nbsp;</td>
                <td align="center">
                    <div class="button_arrow_green HvMd" onclick="document.getElementById('tipo_carrinho_temp').value=1;document.carrinho_temp.submit();">
                        SIM
                    </div>
                    <div class="tip-right_green"></div>
                </td>
            </tr>
            <tr>
                <td colspan="3">&nbsp;</td>
            </tr>
        </table>
    </form>

    <?php
}

function handleCarrinhoTemporario()
{
    global $cli_id, $site_http_url;
    $tipo_carrinho_temp=$_POST['tipo_carrinho_temp'];

    if ($tipo_carrinho_temp == 0) {
        deleteProdutosCarrinhoTemporario($cli_id);
        echo '<script>window.open("' . $site_http_url . '","_self");</script>';
    } elseif ($tipo_carrinho_temp == 1) {
        global $shop, $n_enc, $d;
        unset($_SESSION['ss_shop']);
        unset($_SESSION['ss_n_enc']);
        $shop=array();
        $n_enc=0;

        if ($GLOBALS['module_voucher'] == 1) {
            global $voucher, $n_voucher;
            unset($_SESSION['ss_voucher']);
            unset($_SESSION['ss_n_voucher']);
            $voucher=array();
            $n_voucher=0;
        }

        $listprods='';
        $listprodsqtds='';
        $rs=getProdutosCarrinhoTemporario($cli_id);
        while (!$rs->EOF()) {
            $prod_id=$rs->db_data['ID_Produto'];
            $prod_add_qtd=$rs->db_data['Qtd'];

            $verifica=verifica_stock($prod_id); // se for um produto, vamos ver se tem stock
            if ($verifica == 1) {
                $i=1;
                $found=0;
                while ($i <= $n_enc && $found == 0) {
                    if ($shop[$i][1] == $prod_id && $shop[$i][5] == $prod_id) {
                        $found=$i;
                    }
                    $i++;
                }
                if (!$found) {
                    $n_enc++; // mais uma linha de encomenda
                    $shop[$n_enc][1]=$prod_id; //codigo do produto
                    $shop[$n_enc][2]=$prod_add_qtd; //quantidade do produto por defeito
                    $shop[$n_enc][3]=1; // tipo de produto ( 1=produtos 2=Club)
                    $shop[$n_enc][4]=$d; // chave seguranca
                    $shop[$n_enc][5]=$prod_id; // chave seguranca
                } else {
                    $shop[$found][1]=$prod_id; //codigo do produto
                    $shop[$found][2] += $prod_add_qtd; //quantidade do produto por defeito
                    $shop[$found][3]=1; // tipo de produto ( 1=produtos 2=Club)
                    $shop[$found][4]=$d; // chave seguranca
                    $shop[$found][5]=$prod_id; // chave seguranca
                }
            }

            $rs->db_next();
        }
        $rs->db_close();


        $_SESSION['ss_shop']=$shop;
        $_SESSION['ss_n_enc']=$n_enc;

        echo '<script>window.open("' . seo("pages.php?page_id=" . $GLOBALS['cart_purchage_id']) . '","_self");</script>';
    }

    exit;
}

function validaCarrinho()
{
    global $n_enc, $shop;
    $i=1;
    $valid_prods=0;
    $emailmsg='';
    while ($i <= $n_enc) {
        $prod_id=$shop[$i][1];
        $qtd=$shop[$i][2];
        $tipo=$shop[$i][3];
        $chave=$shop[$i][4];
        $prod_obj=$shop[$i][5];


        $verifica=verifica_stock($prod_id);
        if ($verifica == 1) {
            $verifica_qtd=verifica_qtd($prod_id, $qtd);
            if ($qtd <= 0) {
                $qtd=$verifica_qtd;
            }

            $infoprod=get_produtc_info($prod_id);
            if ($infoprod) {
                if ($infoprod['prod_carrinho'] == 1 && $infoprod['prod_precos']['PVP'] > 0) {
                    $valid_prods++;
                } else {
                    unset($shop[$i]);
                    $emailmsg='Tentativa de fraude por produto sem carrinho visivel e/ou sem PVP - Produto IDº ' . $prod_id;
                }
            } else {
                unset($shop[$i]);
                $emailmsg='Tentativa de fraude por produto não aprovado/inexistente - Produto IDº ' . $prod_id;
            }
        } else {
            unset($shop[$i]);
            $emailmsg='Tentativa de fraude por produto sem stock - Produto IDº ' . $prod_id;
        }
        $i++;
    }

    /* if ($emailmsg != '') {
        $message='';
        global $cli_id;
        if ($cli_id > 0) {
            $message='O cliente Nº ' . $cli_id . ' realizou uma ' . $emailmsg;
        } else {
            $message='Ocorreu uma ' . $emailmsg;
        }
        send_message_admin('Tentativa de Fraude', $message, 6);
    } */

    if ($valid_prods > 0) {
        $shop=array_combine(range(1, migration_count($shop)), array_values($shop));
        $_SESSION['ss_shop']=$shop;
        $_SESSION['ss_n_enc']=$valid_prods;
    } else {
        unset($_SESSION['ss_shop']);
        unset($_SESSION['ss_n_enc']);
        unset($_SESSION['CLIENTE_ID_TEMP']);
        $shop=array();
        $n_enc=0;
        $_SESSION['ss_shop']=$shop;
        $_SESSION['ss_n_enc']=$n_enc;
    }
}

function addKuantoKustaTracking($id_enc)
{
    global $iva_default;
    $enc_info=get_purchase_info($id_enc);
    $cabecalho=$enc_info['enc_cabecalho'];

    $total_enc=$cabecalho['enc_Total'];
    $total_portes=$cabecalho['enc_Portes'];
    $total_enc_sportes=$cabecalho['enc_TotalDocIva'];

    $tax=$total_enc_sportes / (1 + ($iva_default / 100));
    $tax=$total_enc_sportes - $tax;

    $str='<script type="text/javascript" charset="utf-8">
	$(document).ready(function(){
		__trackk(\'ecommerce:addTransaction\',
		{
			\'id\': \'' . $id_enc . '\',				// ID da encomenda. Obrigatório.
			\'revenue\': \'' . round($total_enc, 2) . '\',		// Total da factura, incluindo portes e IVA. Obrigatório.
			\'shipping\': \'' . round($total_portes, 2) . '\',	// Custo de portes. Opcional.
			\'tax\': \'' . round($tax, 2) . '\',				// IVA. Opcional.
			\'currency\': \'' . MOEDA_ISO . '\'		// Moeda. Obrigatório.
		});
		__trackk(\'ecommerce:send\');
	});
</script>';

    return $str;
}