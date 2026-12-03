<?php
if (isset($_SERVER['SCRIPT_FILENAME']) && $_SERVER['SCRIPT_FILENAME'] == __FILE__) exit();

function getAllMetodosExpedicao($lang='', $tipo=1, $m_pais=0)
{
    if ($lang == '') $lang=$GLOBALS['site_lang'];

    $db_link=db_opendb_conection($GLOBALS['DB_host'], $GLOBALS['DB_user'], $GLOBALS['DB_pass']);
    $rs=new Dataobj();
    if($m_pais > 0)  $sql="SELECT mp.*,mpl.Cabecalho,mpl.Texto1 FROM metodos_expedicao AS mp INNER JOIN metodos_expedicao_lang AS mpl ON mp.ID=mpl.ID_PAI WHERE mpl.Lang='$lang' AND Visivel='1' AND Tipo='".$tipo."' AND m_pais='".$m_pais."' ORDER BY mp.ID ASC";
    else $sql="SELECT mp.*,mpl.Cabecalho,mpl.Texto1 FROM metodos_expedicao AS mp INNER JOIN metodos_expedicao_lang AS mpl ON mp.ID=mpl.ID_PAI WHERE mpl.Lang='$lang' AND Visivel='1' AND Tipo='".$tipo."' ORDER BY mp.ID ASC";
	
	// echo $sql.'<br>';
    $rs->db_open($db_link, $GLOBALS['DB_name'], $sql);

    return $rs;
}

function getFirstMetodosExpedicao($lang='', $tipo=1, $m_pais=0)
{
    if ($lang == '') $lang=$GLOBALS['site_lang'];

    $db_link=db_opendb_conection($GLOBALS['DB_host'], $GLOBALS['DB_user'], $GLOBALS['DB_pass']);
    $rs=new Dataobj();
    if($m_pais > 0) $sql="SELECT mp.*,mpl.Cabecalho,mpl.Texto1 FROM metodos_expedicao AS mp INNER JOIN metodos_expedicao_lang AS mpl ON mp.ID=mpl.ID_PAI WHERE mpl.Lang='$lang' AND Visivel='1' AND Tipo='".$tipo."' AND m_pais='".$m_pais."' ORDER BY mp.ID ASC LIMIT 1";
	else $sql="SELECT mp.*,mpl.Cabecalho,mpl.Texto1 FROM metodos_expedicao AS mp INNER JOIN metodos_expedicao_lang AS mpl ON mp.ID=mpl.ID_PAI WHERE mpl.Lang='$lang' AND Visivel='1' AND Tipo='".$tipo."' ORDER BY mp.ID ASC LIMIT 1";
	// echo $sql.'<br>';
    $rs->db_open($db_link, $GLOBALS['DB_name'], $sql);

    return $rs;
}

function getMetodoExpedicaoById($id, $lang='')
{
    if ($lang == '') $lang=$GLOBALS['site_lang'];

    $db_link=db_opendb_conection($GLOBALS['DB_host'], $GLOBALS['DB_user'], $GLOBALS['DB_pass']);
    $rs=new Dataobj();
    $sql="SELECT mp.*,mpl.Cabecalho,mpl.Texto1 FROM metodos_expedicao AS mp INNER JOIN metodos_expedicao_lang AS mpl ON mp.ID=mpl.ID_PAI WHERE mpl.Lang='$lang' AND mp.ID='$id' ORDER BY mp.ID ASC";
    $rs->db_open($db_link, $GLOBALS['DB_name'], $sql);

    return $rs;
}

function getNomeMetodoExpedicaoById($id)
{
    $db_link=db_opendb_conection($GLOBALS['DB_host'], $GLOBALS['DB_user'], $GLOBALS['DB_pass']);
    $rs=new Dataobj();
    $metodo_expedicao='';
    $sql="SELECT mel.Cabecalho FROM metodos_expedicao me INNER JOIN metodos_expedicao_lang mel ON mel.ID_PAI=me.ID WHERE me.ID='$id' AND mel.Lang='{$GLOBALS['site_lang']}'";
    $rs->db_open($db_link, $GLOBALS['DB_name'], $sql);
    if (!$rs->EOF()) {
        $metodo_expedicao=$rs->db_data['Cabecalho'];
    }
    $rs->db_close();

    return $metodo_expedicao;
}

function getEncomendaMetodoExpedicao($metodoExpedicao, $tipo=1, $m_pais=0)
{
    // 'metodoExpedicao:'.$metodoExpedicao;

	if ($metodoExpedicao == 0 )
	{
        $rs=getFirstMetodosExpedicao('', $tipo, $m_pais);
		// echo 1;
    } else {
        $rs=getMetodoExpedicaoById($metodoExpedicao);
    }

	// print_r($rs);

    if (!$rs->EOF())
	{

		$info=$rs->db_data;
    }
	else
	{
        $info=false;
    }
    $rs->db_close();

    return $info;
}

function showLayoutMetodosExpedicao($metodoExpedicao, $tipo=1, $m_pais=0)
{
    ?>
    <div class="panel panel-default">
        <div class="panel-heading">
            <h4 class="panel-title">
                <span class="icon">
                    <i class="fa fa-book"></i>
                </span>
                <span class="text">Método de Expedição</h5><br>Por favor selecione o modo de entrega da sua encomenda</span>
            </h4>
        </div>
        <div class="panel-body">
            <?php
			
			// QUANDO SE MUDA DE PAIS, TENHO QUE VERIFICAR SE O METODO PREVIAMENTE SELECIONADO EXISTE NO NOVO PAIS
			// CASO NÂO EXISTA VAMOS PRE SELECIONAR
            // $rs = getAllMetodosExpedicao('', $tipo, $m_pais);
			// $sel = 0;
			// if (!$rs->EOF()) 
			// {
				// while (!$rs->EOF()) 
				// {
					// $ID = $rs->db_data['ID'];
					// $metodo_descricao=$rs->db_data['Texto1'];
					// if ($metodoExpedicao == $ID) $sel = 1;
					
					// $rs->db_next();
				// }			
			// }
			// $rs->db_close();
			 
			$rs = getAllMetodosExpedicao('', $tipo, $m_pais);
            if (!$rs->EOF()) 
			{
                $pos=0;
                while (!$rs->EOF()) 
				{
                    $nome_metodo=$rs->db_data['Cabecalho'];
                    $ID=$rs->db_data['ID'];
                    $metodo_descricao=$rs->db_data['Texto1'];

        			$portes=getPortesCarrinho($ID, ($m_pais > 0 ? $m_pais : 165));
                    ?>
                    <div class="form-group">
                        <div class="radio" style="vertical-align:top">
                            <label for="expedicao<?php echo $ID ?>" style="font-size:12px;vertical-align:top">
                                <input type="radio" name="m_metodoenvio" id="expedicao<?php echo $ID ?>" value="<?php echo $ID ?>" <?php echo ($metodoExpedicao == $ID) ? ' checked="checked" ' : ''; ?> onchange="reload_shopping_cart()">
                                <b><?php if($portes > 0) echo $nome_metodo.' ( + '.numberformat($portes).')'; else echo $nome_metodo.'';?></b> <br>

                            </label> <?php
                                if ($metodo_descricao != '' && $metodoExpedicao == $ID) 
								{
                                    ?>
                                    <div style="font-size:12px;vertical-align:top;padding-left:20px"><?php echo nl2br($metodo_descricao); ?></div>
                                    <?php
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