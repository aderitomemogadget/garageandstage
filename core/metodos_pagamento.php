<?php
if(isset($_SERVER['SCRIPT_FILENAME']) && $_SERVER['SCRIPT_FILENAME'] == __FILE__ ) exit();
function getAllMetodosPagamento($lang='')
{
    if ($lang == '') $lang=$GLOBALS['site_lang'];
    $db_link=db_opendb_conection($GLOBALS['DB_host'], $GLOBALS['DB_user'], $GLOBALS['DB_pass']);
    $rs=new Dataobj();

    global $cli_id, $cli_token;
    if($cli_id==36)$sql="SELECT mp.*,mpl.Cabecalho,mpl.Texto1 FROM metodos_pagamento AS mp INNER JOIN metodos_pagamento_lang AS mpl ON mp.ID=mpl.ID_PAI WHERE mpl.Lang='$lang'  ORDER BY mp.ID ASC";
    else $sql="SELECT mp.*,mpl.Cabecalho,mpl.Texto1 FROM metodos_pagamento AS mp INNER JOIN metodos_pagamento_lang AS mpl ON mp.ID=mpl.ID_PAI WHERE mpl.Lang='$lang' AND Visivel='1' ORDER BY mp.ID ASC";
    $rs->db_open($db_link, $GLOBALS['DB_name'], $sql);
    return $rs;
}
function getFirstMetodosPagamento($lang='')
{
    if ($lang == '') $lang=$GLOBALS['site_lang'];
    $db_link=db_opendb_conection($GLOBALS['DB_host'], $GLOBALS['DB_user'], $GLOBALS['DB_pass']);
    $rs=new Dataobj();
    $sql="SELECT mp.*,mpl.Cabecalho,mpl.Texto1 FROM metodos_pagamento AS mp INNER JOIN metodos_pagamento_lang AS mpl ON mp.ID=mpl.ID_PAI WHERE mpl.Lang='$lang' AND Visivel='1' ORDER BY mp.ID ASC LIMIT 1";
    $rs->db_open($db_link, $GLOBALS['DB_name'], $sql);
    return $rs;
}
function getMetodoPagamentoById($id, $lang='')
{
    if ($lang == '') $lang=$GLOBALS['site_lang'];
    $db_link=db_opendb_conection($GLOBALS['DB_host'], $GLOBALS['DB_user'], $GLOBALS['DB_pass']);
    $rs=new Dataobj();
    $sql="SELECT mp.*,mpl.Cabecalho,mpl.Texto1 FROM metodos_pagamento AS mp INNER JOIN metodos_pagamento_lang AS mpl ON mp.ID=mpl.ID_PAI WHERE mpl.Lang='$lang' AND mp.ID='$id' ORDER BY mp.ID ASC";
    $rs->db_open($db_link, $GLOBALS['DB_name'], $sql);
    return $rs;
}
function getNomeMetodoPagamentoByID($id)
{
    $db_link=db_opendb_conection($GLOBALS['DB_host'], $GLOBALS['DB_user'], $GLOBALS['DB_pass']);
    $rs2=new DataObj();
    $metodo_pagamento='';
    $sql="SELECT mpl.Cabecalho FROM metodos_pagamento AS mp INNER JOIN metodos_pagamento_lang AS mpl ON mpl.ID_PAI=mp.ID WHERE mp.ID='$id' AND mpl.Lang='{$GLOBALS['site_lang']}'";
    $rs2->db_open($db_link, $GLOBALS['DB_name'], $sql);
    if (!$rs2->EOF()) {
        $metodo_pagamento=$rs2->db_data['Cabecalho'];
    }
    $rs2->db_close();

    return $metodo_pagamento;
}

function getEncomendaMetodoPagamento($metodoPagamento)
{
    if ($metodoPagamento == 0) {
        $rs=getFirstMetodosPagamento();
    } else {
        $rs=getMetodoPagamentoById($metodoPagamento);
    }
    if (!$rs->EOF()) {
        $info=$rs->db_data;
    } else {
        $info=false;
    }
    $rs->db_close();

    return $info;
}
function showLayoutMetodosPagamento($metodoPagamento)
{
    ?>
    <div class="panel panel-default">
        <div class="panel-heading">
            <h4 class="panel-title">
                <span class="icon">
                    <i class="fa fa-credit-card"></i>
                </span>
                <span class="text"><?php echo getLinguas('key_pgm_p2',$GLOBALS['site_lang']);?></h5><br><?php echo getLinguas('key_pagamento',$GLOBALS['site_lang']);?></span>
            </h4>
        </div>
        <div class="panel-body">
            <?php
            $rs=getAllMetodosPagamento();
            if (!$rs->EOF())
            {
                $pos=0;
                while (!$rs->EOF())
                {
                    $nome_metodo=$rs->db_data['Cabecalho'];
                    $ID=$rs->db_data['ID'];
                    $metodo_descricao=$rs->db_data['Texto1'];
                    $img_ext = $rs->db_data['img_ext'];
                    $tipo = $rs->db_data['Tipo'];
                    ?>
                    <div class="form-group">
                        <div class="radio">
                            <label for="pagamento<?php echo $ID ?>" style="font-size:12px">
                                <input type="radio" name="m_metodopagamento" id="pagamento<?php echo $ID ?>" value="<?php echo $ID ?>" <?php echo ($metodoPagamento == $ID) ? ' checked="checked" ' : ''; ?> onchange="reload_shopping_cart();">
                                <b><?php
                                    if($img_ext!="")
                                    {
                                        echo '<img style="height:50px" src="files/metodos_pagamento/'.$ID.'_1.'.$img_ext.'?dp='.dumpcache.'" alt="'.$nome_metodo.'" />';
                                    }
                                    else
                                    {
                                        echo $nome_metodo;
                                    } ?></b> <br>
                                <?php
                                if ($metodo_descricao != '')
                                {
                                     echo str_replace("\n",'<br>', $metodo_descricao);
                                }
                                ?>
                            </label><?

                            if($metodoPagamento == $ID && $tipo==(defined('MP_TP_MBWAY_SIBS') ? constant('MP_TP_MBWAY_SIBS') : -1))
                            {
                                //Mbway numero de telefone
                                echo '<div class="info_pagamento" id="info_'.(defined('MP_TP_MBWAY_SIBS') ? constant('MP_TP_MBWAY_SIBS') : -1).'" >
                                    <br>Para solicitar o pagamento por MBWay, indique o telemóvel associado à sua aplicação MBWay <br>
                                    A solicitação de pagamento só será efetuada após concluir a encomenda:<br>
                                    <input class="form-control" style="width:150px" type="text" id="mbway_tel" name="mbway_tel"> (Não necessita de colocar +351)</div>';
                            }

                            ?>
                        </div>
                    </div>
                    <?php
                    $pos++;
                    $rs->db_next();
                }
                $rs->db_close();

            }?>
        </div>
    </div><?
}
function getMetodoPagamentoPaypalGateway($idMetodo, $totalEncomenda, $idEncomenda)
{
    $html='';
    $rs=getMetodoPagamentoById($idMetodo);
    if (!$rs->EOF())
	{
        // require_once(SITE_SHELL_URL . 'external_api/pgm_paypal/paypal.class.php');
        require_once(SITE_SHELL_URL . $GLOBALS['pgm_metodos'][(defined('MP_TP_PAYPAL') ? constant('MP_TP_PAYPAL') : -1)]['url'] . 'paypal.class.php');
        $p=new paypal_class;
        $Sandbox=$rs->db_data["Sandbox"];
        if ($Sandbox == 1) {
            $conta_paypal=$rs->db_data["Username_sandbox"];
            $p->paypal_url='https://www.sandbox.paypal.com/cgi-bin/webscr';
        } else {
            $conta_paypal=$rs->db_data["Username"];
            $p->paypal_url='https://www.paypal.com/cgi-bin/webscr';
        }

        // $this_script=$GLOBALS['site_https_url'] . 'external_api/pgm_paypal/paypal.php';
        // $this_script=SITE_HTTP_URL . $GLOBALS['pgm_metodos'][MP_TP_PAYPAL]['url'] . 'paypal.php';
		 $this_script=SITE_HTTP_URL . $GLOBALS['pgm_metodos'][(defined('MP_TP_PAYPAL') ? constant('MP_TP_PAYPAL') : -1)]['url'] . 'paypal.php';
        $_SESSION['paypal_encid']=$idEncomenda;
        $p->add_field('business', $conta_paypal);
        $p->add_field('return', $this_script . '?action=success');
        $p->add_field('cancel_return', $this_script . '?action=cancel');
        $p->add_field('notify_url', $this_script . '?action=ipn');
        $p->add_field('item_name', 'on4Tech.pt - Encomenda: '.$idEncomenda);
        $p->add_field('amount', $totalEncomenda);
        $p->add_field('item_number', $idEncomenda);
        $p->add_field('quantity', 1);
        $p->add_field('shopping_url', 'Clique aqui para voltar ao ' . $GLOBALS['site_title'] . ' website');
        $p->add_field('currency_code', 'EUR');
        $p->add_field('no_shipping', '1');
        $p->add_field('site_url', str_replace('http://', 'https://', SITE_HTTP_URL));
        $p->add_field('image_url', 'layout/' . PROJETO . '/logos/logo.png');
        $p->add_field('cmd', '_xclick');
        $p->add_field('rm', '2');// Return method=POST
        $p->submit_paypal_post(); // submit the fields to paypal

        unset($_SESSION['CLIENTE_ID_TEMP']);
        $pp='<img src="' .SITE_HTTP_URL . $GLOBALS['pgm_metodos'][(defined('MP_TP_PAYPAL') ? constant('MP_TP_PAYPAL') : -1)]['url'] . 'images/paypal_load.gif" border="0" />&nbsp;<img src="' . SITE_HTTP_URL . $GLOBALS['pgm_metodos'][(defined('MP_TP_PAYPAL') ? constant('MP_TP_PAYPAL') : -1)]['url'].'images/checkout1.png" border=0><br /><br />Dentro de momento será reencaminhado para o paypal para fazer o pagamento, Se não for reencaminhado <a href="javascript:;" onclick=\'document.forms[\'paypal_form\'].submit();\'><u>clique aqui</u></a>';
        $html .= show_alerta2(getLinguas('key_shop_msg1',$GLOBALS['site_lang']) . '<br /><br /><span style="color:#4f7e9e">' . $pp . '</span><br /><br />');
        $html .= '<script>setTimeout(function(){document.forms[\'paypal_form\'].submit();},5000);</script>';
    }
    $rs->db_close();
    return $html;
}
function getMetodoPagamentoTransBancariaGateway($idMetodo, $totalEncomenda, $idEncomenda)
{

   $html='';
   $rs=getMetodoPagamentoById($idMetodo);

    if (!$rs->EOF())
	{
		// echo 2;
		$message_mb='<div id="transf" style="width: 60%; margin: 0px auto; text-align: center; padding: 10px;"><span style="color:#000000">Dados para transferência</span><br><br>';
		$message_mb2='<div id="transf" style="width: 100%; margin: 0px auto; text-align: left; padding: 0;"><span style="color:#000000">Dados para transferência</span><br><br>';
        if ($rs->db_data['nib'] != "")
		{
            $message_mb .= '' . $rs->db_data['nib'] . '<br><br>';
            $message_mb2 .= '' . $rs->db_data['nib'] . '<br><br>';
        }
       /*  if ($rs->db_data['iban'] != "")
		{
            $message_mb .= 'IBAN: 	' . $rs->db_data['iban'] . '<br><br>';
            $message_mb2 .= 'IBAN: 	' . $rs->db_data['iban'] . '<br><br>';
        }
        if ($rs->db_data['swift'] != "")
		{
            $message_mb .= 'SWIFT: 	' . $rs->db_data['swift'] . '<br><br>';
            $message_mb2 .= 'SWIFT: 	' . $rs->db_data['swift'] . '<br><br>';
        } */
        $message_mb .= 'Total: ' . numberformat($totalEncomenda) . '<br /></div><button onclick="ImprimeTransf(\'transf\')">'.getLinguas('key_imp',$GLOBALS['site_lang']).'</button>';
        $message_mb2 .= 'Total: ' . numberformat($totalEncomenda) . '</div>';


        $html .= '<script type="text/javascript">';
        $html .= 'function ImprimeTransf(strid) {';
        $html .= 'var prtContent=document.getElementById(strid);';
        $html .= 'var WinPrint=window.open(\'\', \'\', \'left=-10,top=-10,width=0,height=0,toolbar=0,scrollbars=0,status=0\');';
        $html .= 'WinPrint.document.write(prtContent.innerHTML);';
        $html .= 'WinPrint.document.close();';
        $html .= 'WinPrint.focus();';
        $html .= 'WinPrint.print();';
        $html .= 'WinPrint.close();';
        $html .= '}';
        $html .= '</script>';
    }
    $rs->db_close();

	if($idEncomenda > 0)
	{
		$db_link=db_opendb_conection($GLOBALS['DB_host'], $GLOBALS['DB_user'], $GLOBALS['DB_pass']);
		$sql='UPDATE encomendas SET enc_pagamento_dados="'.addslashes($message_mb2).'" WHERE ID='.$idEncomenda;
		Runquery($db_link, $GLOBALS['DB_name'], $sql);
	}

    return $html;
}
function getMetodoPagamentoUnicreGateway($totalEncomenda, $idEncomenda)
{
    $html='';
    unset($_SESSION['CLIENTE_ID_TEMP']);
    $html .= '<form action="' . SITE_HTTP_URL . $GLOBALS['pgm_metodos'][(defined('MP_TP_UNICRE') ? constant('MP_TP_UNICRE') : -1)]['url'] . 'doWebPayment.php" method="post" name="unicreform">';
    $html .= '<input type="hidden" name="ref" id="ref" value="' . $idEncomenda . '">';
    $html .= '<input type="hidden" name="amount" id="amount" value="' . intval(floatval($totalEncomenda) * 100) . '">';
    $html .= '<input type="hidden" name="currency" id="currency" value="978">';
    //$html .= '<input type="checkbox" name="debug" id="debug" value="YES" checked>';
    $html .= '</form>';
    $pp='Dentro de momento será reencaminhado para a unicre para fazer o pagamento, Se não for reencaminhado <a href="javascript:;" onclick=\'document.unicreform.submit();\'><u>clique aqui</u></a><br/><img src="' . SITE_HTTP_URL . $GLOBALS['pgm_metodos'][(defined('MP_TP_UNICRE') ? constant('MP_TP_UNICRE') : -1)]['url'] . 'images/checkoutunicre.png" border=0>';
    $html .= show_alerta2(getLinguas('key_shop_msg1',$GLOBALS['site_lang']) . '<br /><br /><span style="color:#4f7e9e">' . $pp . '</span><br /><br />');
    $html .= '<script>setTimeout(function(){document.unicreform.submit();},5000);</script>';

    return $html;
}
function getMetodoPagamentoCobrancaGateway()
{
    $html=show_alerta2('<img src="layout/'.PROJETO.'/images/icon-submit-cart.png" />');
    return $html;
}
function getMetodoPagamentoMBIfthenGateway($idEncomenda)
{
    $html=show_alerta2(getLinguas('key_shop_msg1',$GLOBALS['site_lang']) . '<br /><br />');
    $html .= '<div id="mb_result"></div>';

	if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') $html=file_get_contents(SITE_HTTP_URL . $GLOBALS['pgm_metodos'][(defined('MP_TP_MB_IFTHEN') ? constant('MP_TP_MB_IFTHEN') : -1)]['url'] .'mb_ifthen.php?id_enc='.$idEncomenda);
	else $html=file_get_contents(SITE_HTTP_URL . $GLOBALS['pgm_metodos'][(defined('MP_TP_MB_IFTHEN') ? constant('MP_TP_MB_IFTHEN') : -1)]['url'] .'mb_ifthen.php?id_enc='.$idEncomenda);

    return $html;
}
function getMetodoPagamentoMBLusopayGateway($idEncomenda)
{
    $html=show_alerta2(getLinguas('key_shop_msg1',$GLOBALS['site_lang']) . '<br /><br />');
    $html .= '<div id="mb_result"></div>';

	if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') $html=file_get_contents(SITE_HTTP_URL . $GLOBALS['pgm_metodos'][(defined('MP_TP_MB_LUSOPAY') ? constant('MP_TP_MB_LUSOPAY') : -1)]['url'] .'mb_lusopay.php?id_enc='.$idEncomenda);
	else $html=file_get_contents(SITE_HTTP_URL . $GLOBALS['pgm_metodos'][(defined('MP_TP_MB_LUSOPAY') ? constant('MP_TP_MB_LUSOPAY') : -1)]['url'] .'mb_lusopay.php?id_enc='.$idEncomenda);

    return $html;
}
function getMetodoPagamentoMBEasypayGateway($idEncomenda)
{
    $html=show_alerta2(getLinguas('key_shop_msg1',$GLOBALS['site_lang']) . '<br /><br />');
    $html .= '<div id="mb_result"></div>';


	if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') $html=file_get_contents(SITE_HTTP_URL . $GLOBALS['pgm_metodos'][(defined('MP_TP_MB_EASYPAY') ? constant('MP_TP_MB_EASYPAY') : -1)]['url'] .'mb_easypay.php?id_enc='.$idEncomenda);
	else $html=file_get_contents(SITE_HTTP_URL . $GLOBALS['pgm_metodos'][(defined('MP_TP_MB_EASYPAY') ? constant('MP_TP_MB_EASYPAY') : -1)]['url'] .'mb_easypay.php?id_enc='.$idEncomenda);

    return $html;
}
function getMetodoPagamentoHipayGateway($idEncomenda)
{
    $html='';
    unset($_SESSION['CLIENTE_ID_TEMP']);
    $_SESSION['hipay_encid']=$idEncomenda;
    // $hipay_url=SITE_HTTP_URL . 'external_api/pgm_hipay/hipay.php?id_enc=' . $idEncomenda;
    $hipay_url=SITE_HTTP_URL . $GLOBALS['pgm_metodos'][(defined('MP_TP_HIPAY') ? constant('MP_TP_HIPAY') : -1)]['url'] .'hipay.php?id_enc=' . $idEncomenda;
    if ($GLOBALS['site_lang'] == 'pt')
	{
        $pp='<br /><br />Dentro de momento será reencaminhado para o hipay para fazer o pagamento, Se não for reencaminhado <a style="color:#289BA2;text-decoration:none;" href="javascript:;" onclick=\'window.open("' . $hipay_url . '","_self")\'>clique aqui</a>';
    }
	else
	{
        $pp='<br /><br />Within moments you will be redirected to hipay to make the payment, if not redirected <a style="color:#289BA2;text-decoration:none;" href="javascript:;" onclick=\'window.open("' . $hipay_url . '","_self")\'>click here</a>';
    }
    $html .= show_alerta2(getLinguas('key_shop_msg1',$GLOBALS['site_lang']) . '<br /><br /><span style="color:#4f7e9e">' . $pp . '</span><br /><br />');
    $html .= '<script>setTimeout(function(){window.open("' . $hipay_url . '","_self");},5000);</script>';

    return $html;
}
function getMetodoPagamentoMBSibsGateway($idEncomenda)
{
    $html=show_alerta2(getLinguas('key_shop_msg1',$GLOBALS['site_lang']) . '<br /><br />');
    $html .= '<div id="mb_result"></div>';

    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') $html=file_get_contents(SITE_HTTP_URL . $GLOBALS['pgm_metodos'][(defined('MP_TP_MB_SIBS') ? constant('MP_TP_MB_SIBS') : -1)]['url'] .'mb_sibs.php?id_enc='.$idEncomenda);
    else $html=file_get_contents(SITE_HTTP_URL . $GLOBALS['pgm_metodos'][(defined('MP_TP_MB_SIBS') ? constant('MP_TP_MB_SIBS') : -1)]['url'] .'mb_sibs.php?id_enc='.$idEncomenda);

    return $html;

}
function getMetodoPagamentoMBWaySibsGateway($idEncomenda)
{
    $mbway_tel = $_POST['mbway_tel'];

    if(!$mbway_tel)
    {
        return false;
    }
    else
    {
        $html='<script>
            var myVMBWAY;
            function verifica_mbway(id_enc)
            {
                var dump="'.uniqID().'";

                $.ajax({
                    type: "GET",
                    url: SITE_HTTP_URL+"'.$GLOBALS['pgm_metodos'][(defined('MP_TP_MBWAY_SIBS') ? constant('MP_TP_MBWAY_SIBS') : -1)]['url'].'mbway_status.php",
                    data: { id_enc: id_enc,d:dump }
                }).done(function(resultado)
                {
                    if(resultado > 0)
                    {

                        if(resultado == 1) {$(\'#mb_result\').html("<div style=\"text-align:center;padding:30px;color:#00f;font-size:22px\">Pagamento Cancelado pelo utilizador</div>"); }
                        if(resultado == 2) {$(\'#mb_result\').html("<div style=\"text-align:center;padding:30px;color:#00f;font-size:22px\">User authorization failed</div>"); }
                        if(resultado == 3) {$(\'#mb_result\').html("<div style=\"text-align:center;padding:30px;color:#00f;font-size:22px\">Transaction declined</div>"); }
                        if(resultado == 13){$(\'#mb_result\').html("<div style=\"text-align:center;padding:30px;color:#00f;font-size:22px\">Pagamento recebido com sucesso</div>"); }

                        clearTimeout(myVMBWAY);
                    }
                    else
                    {
                        $(\'#mb_result\').html("Pagamento pendente, deve consultar o seu telemovel para aprovar o pagamento");
                    }

                    return true;
                });


                myVMBWAY=setTimeout(verifica_mbway, 5000, id_enc);

            }
            </script>';

        //$html.=show_alerta2(getLinguas('key_shop_msg1',$GLOBALS['site_lang']) . '<br /><br />');

        if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') $html.=file_get_contents(SITE_HTTP_URL . $GLOBALS['pgm_metodos'][(defined('MP_TP_MBWAY_SIBS') ? constant('MP_TP_MBWAY_SIBS') : -1)]['url'] .'mbway.php?mbway_tel='.$mbway_tel.'&id_enc='.$idEncomenda);
        else $html.=file_get_contents(SITE_HTTP_URL . $GLOBALS['pgm_metodos'][(defined('MP_TP_MBWAY_SIBS') ? constant('MP_TP_MBWAY_SIBS') : -1)]['url'] .'mbway.php?mbway_tel='.$mbway_tel.'&id_enc='.$idEncomenda);

        $html.='<div class="row notify successbox text-center" style="border: solid 3px #ffe082"><span class="alerticon" style="background:url(external_api2/pagamentos/pgm_sibs/mbway/mbway.jpg) no-repeat center;background-size:64px auto"></span><p><div id="mb_result"><b>O pedido de pagamento foi enviado, tem 4 minutos para proceder à confirmação.<br><br></b></div></p></div>';
        //$html.='<div id="mb_result" style=text-align:center;padding:30px;color:#00f;font-size:22px"></div>';

        return $html;
    }

}