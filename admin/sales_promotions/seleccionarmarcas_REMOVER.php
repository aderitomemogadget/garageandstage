<?php
$includes_path="../includes/"; 
include $includes_path . "includes_simple.inc.php";
include "../templates/topo_pastas_print.inc.php";
echo '<td>';
// $permissao=get_permissoes2("Produtos", "PROD", "bottom_pastas");
if ($_POST && isset($_POST["adicionar"]))
{
	$array_prod = $_POST['produto'];
	$array_prod_hidden = $_POST['produto_hidden'];
	$array_fam = $_POST['familias'];
	// print_r($array_prod);
	
	// VOU ELIMINAR TUDO
	
	if(isset($_POST['f_produto']) && ltrim(rtrim($_POST['f_produto']))!='' || isset($_POST['s_marca']) && $_POST['s_marca'] > 0 || isset($_POST['s_familia']) && $_POST['s_familia']>0)
	{
	}
	else
	{
		$sql = 'DELETE FROM promocoes1'.$GLOBALS['tabela_promocoes_nova'].'_linhas WHERE ID_PAI="'.$_GET['ID_PAI'].'" AND Desconto="'.$_GET['Desconto'].'" AND Linha="'.$_GET['Linha'].'" AND FAMILIA<>0 AND MARCA<>0';
		$res = ExecQuery($hConn, $DBName, $sql);
	}
	// Quando for pesquisa apenas vamos fazer açoes sobre a pesquisa
	foreach ($array_prod_hidden as $prod)
	{
		$prod = explode(';', $prod);
		global $Server, $UserName, $db_password, $DBName;
	    $hConn = OpenConnection($Server, $UserName, $db_password);
		
		if(in_array($prod[1],$array_fam) || (isset($_POST['f_produto']) && ltrim(rtrim($_POST['f_produto']))!='' || isset($_POST['s_marca']) && $_POST['s_marca'] > 0 || isset($_POST['s_familia']) && $_POST['s_familia']>0))
		{			
			if(isset($_POST['f_produto']) && ltrim(rtrim($_POST['f_produto']))!='' || isset($_POST['s_marca']) && $_POST['s_marca'] > 0 || isset($_POST['s_familia']) && $_POST['s_familia']>0)
			{				
				$obj = new clsRecordset;
				$sql = 'SELECT ID_Prod FROM promocoes1'.$GLOBALS['tabela_promocoes_nova'].'_linhas WHERE ID_PAI="'.$_GET['ID_PAI'].'" AND Desconto="'.$_GET['Desconto'].'" and ID_Prod="'.$prod[0].'" AND Linha="'.$_GET['Linha'].'" AND FAMILIA<>0 AND MARCA<>0';
				$obj->open($hConn, $DBName, $sql);
				if(!$obj->EOF())
				{
					$sql = 'DELETE FROM promocoes1'.$GLOBALS['tabela_promocoes_nova'].'_linhas WHERE ID_PAI="'.$_GET['ID_PAI'].'" AND Desconto="'.$_GET['Desconto'].'" AND Linha="'.$_GET['Linha'].'" AND FAMILIA<>0 AND MARCA<>0 AND ID_Prod="'.$prod[0].'"';
					$res = ExecQuery($hConn, $DBName, $sql);			
				}
				$obj->close();			
			}
		}
	    CloseConnection($hConn);
	}
	foreach ($array_prod as $prod)
	{
		$prod = explode(';', $prod);
		global $Server, $UserName, $db_password, $DBName;
	    $hConn = OpenConnection($Server, $UserName, $db_password);
		
		if(in_array($prod[1],$array_fam) || (isset($_POST['f_produto']) && ltrim(rtrim($_POST['f_produto']))!='' || isset($_POST['s_marca']) && $_POST['s_marca'] > 0 || isset($_POST['s_familia']) && $_POST['s_familia']>0))
		{
			$sql='INSERT INTO promocoes1'.$GLOBALS['tabela_promocoes_nova'].'_linhas (ID_PAI, Desconto, ID_Prod, FAMILIA, MARCA, Linha) VALUES ("'.$_GET['ID_PAI'].'","'.$_GET['Desconto'].'","'.$prod[0].'","'.$prod[1].'","'.$prod[2].'","'.$_GET['Linha'].'")';
			$res = ExecQuery($hConn, $DBName, $sql);		
		}
	    CloseConnection($hConn);
	}
	$obj = new clsRecordset;
    $hConn = OpenConnection($Server,$UserName,$db_password);
   	$sql = 'SELECT COUNT(ID_Prod) as total FROM promocoes1'.$GLOBALS['tabela_promocoes_nova'].'_linhas WHERE ID_PAI="'.$_GET['ID_PAI'].'" AND Desconto="'.$_GET['Desconto'].'" AND Linha="'.$_GET['Linha'].'"';
   	$obj->open($hConn, $DBName, $sql);
   	
   	if($obj->aFields['total']>1)
	{
   		$sql = 'DELETE FROM promocoes1'.$GLOBALS['tabela_promocoes_nova'].'_linhas WHERE ID_PAI="'.$_GET['ID_PAI'].'" AND Desconto="'.$_GET['Desconto'].'" AND Linha="'.$_GET['Linha'].'" AND ID_Prod="0"';
   		$res = ExecQuery($hConn, $DBName, $sql);
   	}
   	CloseConnection($hConn);
}
function getMarcas()
{
	global $Server,$UserName,$db_password,$DBName;
    $hConn=OpenConnection($Server,$UserName,$db_password);
    $obj=new clsRecordset;
    $sql="select marcas_roupa.ID, marcas_roupa_linguas.Nome from marcas_roupa inner join marcas_roupa_linguas on marcas_roupa.ID=marcas_roupa_linguas.ID_PAI order by marcas_roupa_linguas.nome ASC";
    $obj->open($hConn, $DBName, $sql);
	
	$data = array();
	while (!$obj->EOF())
	{
		$temp = array();
		$temp[] = $obj->aFields['ID'];
		$temp[] = $obj->aFields['Nome'];
		$data[] = $temp;
		
		$obj->next();
	}
	$obj->close();
return $data;
}
function getFamilias($ID_ORG=0, &$temp)
{
	global $Server,$UserName,$db_password,$DBName;
    $hConn=OpenConnection($Server,$UserName,$db_password);
    $obj=new clsRecordset;
   	$sql2 = 
			'
			SELECT 
				pf.ID, pf.ID_ORG, pfl.Cabecalho
			FROM 
				produtos_familias pf
			INNER JOIN 
				produtos_familias_linguas pfl ON ( pf.ID = pfl.ID_PAI )		
			ORDER BY 
				 pf.ID_ORG, pfl.Cabecalho ASC
			';
	$obj2=new clsRecordset;
	$obj2->Open($hConn,$DBName,$sql2);
	$data = array(); $temp = array();
	$valor_antigo = 0;
	while(!$obj2->EOF())
	{
		$ID_ORG = $obj2->aFields['ID_ORG'];
		
		if($ID_ORG > 0)
		{
			$temp[$obj2->aFields['ID_ORG']][$obj2->aFields['ID']] = array(
						'familia_id' => $obj2->aFields['ID'],
						'familia_pai' => $obj2->aFields['ID_ORG'],
						'familia_nome' => $obj2->aFields['Cabecalho']
					);
		}
		else
		{
			$temp[$obj2->aFields['ID']] = array(
							'familia_id' => $obj2->aFields['ID'],
							'familia_pai' => $obj2->aFields['ID_ORG'],
							'familia_nome' => $obj2->aFields['Cabecalho']
						);
		
		}
		$obj2->next();
	}
	$obj2->close();
	
	return $temp;
}
$array_Familias = getFamilias();
global $Server,$UserName,$db_password,$DBName,$Nome,$lang_crm,$ID,$ID_Fam, $txt_email14;
$hConn=OpenConnection($Server,$UserName,$db_password);
$obj3 = new clsRecordset;
	
?>
<script src="<?php echo $site_url?>javascript/jquery/jquery-1.7.1.min.js"></script>
<script>
function reset_campos()
{
	document.formFiltro.bgn.value=0;
}
function submete_pesq(marca)
{
	// alert(marca);
	// $("select.s_marca option:selected").val(marca);
	$("#s_marca option[value=" + marca +"]").attr("selected","selected");
	$( "#formFiltro" ).submit();
}
</script>
<style>
form
{
	margin:0px;
	padding:0px;
}
body
{
	margin:0px;
	padding:0px;
}
</style>
<div class="center" id="laod" style="display:none;position:absolute;top:0px;left:0px;width:100%;height:1px;border:#FFF 0px solid;z-index:1000;background:#c0c0c0; height:100px;padding-top:50px; text-align:center; font-size:15px">Não saia desta página, o script está a ser executado</div>
<form name="formFiltro" id="formFiltro" method="post"><input type="hidden" name="bgn" value="<?=$bgn?>" /><input type="hidden" name="num" value="<?=$num?>" />	
<table width="100%" bgcolor="#fafafa" border=0 cellspacing=0 cellpadding=1>
	<tr> 
		<td bgcolor="#e3e5e3" colspan="4" height="60px" align="center" class=preto><font class="red" style="font-size:20px"><b>SELEÇÃO DE MARCAS</b></font></td>
	</tr>
	<tr> 
		<td bgcolor="#e3e5e3" height="30px" width="29px" align="center" class=preto><font class="red"><b>Marca</b></font></td>
		<td bgcolor="#e3e5e3" class=preto align="center"><font class="red"><b>Família</b></font></td>
		<td bgcolor="#e3e5e3" class=preto align="center"><font class="red"><b>Produto</b></font></td>
		<td bgcolor="#e3e5e3" width="20px" class=preto>&nbsp;</td>
	</tr>
	<tr bgcolor="#F1F1F1">  
			
		<td bgcolor="#e3e5e3" align="center" class=preto><?php 
		$array_Marcas = getMarcas();
		while($data)
		?>
			<select class="select_produtos2" name="s_marca" id="s_marca"  align="center">
				<option value="">SEM VALOR</option>			
				<?php foreach($array_Marcas as $marca){
					?><option value="<?=$marca[0]?>" <? if ($s_marca== $marca[0]) echo ' selected ';?>><?=$marca[1]?></option> <?php
				}?>
			</select>
		</td>
	
		<td bgcolor="#e3e5e3" class=preto align="center">
			<select class="select_produtos2" id="s_familia" name="s_familia">
				<option value="">SEM VALOR</option>
				<?php
				foreach($array_Familias as $fam => $val)
				{
					?><option value="<?php echo $fam?>" disabled <?php if($s_familia == $fam){ echo "selected"; } ?>><?php echo $val['familia_nome']?></option><?php
					foreach($array_Familias[$fam] as $fam2 => $val2)
					{
						if($fam2 > 0)
						{ 
							?><option value="<?php echo $fam2?>" <?php if($s_familia == $fam2){ echo "selected"; } ?>><?php echo '---'.$val2['familia_nome']?></option><?php
						}
					}
				} ?>
			</select>
		</td>
		<td bgcolor="#e3e5e3" class=preto><input type="text" onchange="javascript:reset_campos()" name="f_produto" value="<?=$f_produto;?>" style="WIDTH:300px; font-size:10px" class="small"></td>
		<td bgcolor="#e3e5e3" width="100%"><input name="image" type="image" class="" src="../templates/<?=$theme?>/bt_search.jpg" alt="Pesquisar" title="Pesquisar" align="absmiddle" /></td>
		
	</tr>
</table>
</form>
<form action="seleccionarmarcas.php?ID_PAI=<?php echo $_GET['ID_PAI']; ?>&Desconto=<?php echo $_GET['Desconto']; ?>&Linha=<?php echo $_GET['Linha']; ?>"  method="post" name="formConfirmar" onSubmit="submit_loading();return true;">
	
	<input type="hidden" value="<?php echo $_POST['s_marca']?>" name="s_marca" />
	<input type="hidden" value="<?php echo $_POST['s_familia']?>" name="s_familia" />
	<input type="hidden" value="<?php echo $_POST['f_produto']?>" name="f_produto" />
	
	<table width="100%" border="0">
	
	
	<?php		
		if(isset($_POST['s_marca']) && ($_POST['s_marca'] > 0))	
		{
		?>			
		<tr>
		<td style="height:30px; width:50%; text-align:right;"><input type="submit" name="adicionar" value="Submeter Marca" class="button2" />&nbsp;&nbsp;&nbsp;</td>
		<td style="height:30px;  width:50%; text-align:left;">&nbsp;&nbsp;&nbsp;<input type="button" name="close" value="Fechar" onclick="javascript:window.close();" class="button2" /></td>
		</tr>		
		<?php			
				foreach($array_Familias as $fam => $val)
				{
					echo "<tr><td  colspan=\"2\" style='border-bottom:solid 1px #000; height:30px;' bgcolor=#E9F0B8 class=preto><b>".$obj2->aFields["Cabecalho"]." (".$val['familia_nome'].")";
					echo ' &nbsp;&nbsp;&nbsp;&nbsp; Selecionar: <a href="javascript:;" onclick="SelectAll(\'fam_'. $fam.'\', true)" style="text-decoration:underline">Todos</a> &nbsp;/&nbsp; <a href="javascript:;" onclick="SelectAll(\'fam_'.$fam.'\', false)"  style="text-decoration:underline">Nenhum</a>';
					echo "</b></td></tr>";
					
					foreach($array_Familias[$fam] as $fam2 => $val2)
					{
						if($cor == '#FFFFFF') $cor = '#F0F0F0';
						else  $cor = '#FFFFFF';
												
						if(($fam2 > 0 && $_POST['s_familia']=='') || isset($_POST['s_familia']) && $_POST['s_familia']==$fam2)
						{						
							
							$prods_list = show_produtos($fam2, $fam);
							$selected = '';
							if($prods_list['total_prd_prom'] > 0) $selected = "checked='checked'";
							
							if($prods_list['list_prods']!='')
							{
								echo "<tr bgcolor='".$cor."'><td style='border-bottom:solid 1px #000'  colspan=\"2\" class=preto>";
								echo "
									<div style='float:left'><input type='checkbox' name='familias[]' ".$selected." onclick=\"SelectAll('', true, 'fam2_".$fam2."', this.checked)\" value='".$fam2."' class='fam_".$fam."' id='fam2_".$fam2."' /></div>
									<div style='float:left'><b> <span style='color:#008B45'>".$val2['familia_nome']."</span></b> </div>
									<div style='float:left'> - <a href=\"javascript:;\" onclick=\"open_div('prod_".$fam2."')\" style='color:#008B45; font-size:10px'><b><u>VER/ESCONDER PRODUTOS</u></b></a></div>
									<div style='float:right'><b><span style='font-size:10px'>Nº PRODUTOS:".($prods_list['total_prod'] > 0 ? ' <span style="color:#FF0000">'.$prods_list['total_prod'].'</span>' : $prods_list['total_prod'])." | COM PROMOÇÃO:".($prods_list['total_prd_prom'] > 0 ? ' <span style="color:#FF0000">'.$prods_list['total_prd_prom'].'</span>' : $prods_list['total_prd_prom'])."</span></b>&nbsp;&nbsp;</div> 
									</td></tr>";
								echo "<tr bgcolor='".$cor."'><td class=preto colspan=\"2\">";
								echo '<div style="display:none" id="prod_'.$fam2.'"  onclick="SelectAll(\'\', true, \'fam2_'. $fam2.'\')">';
								echo $prods_list['list_prods'];
								echo '</div>';
								echo "</td></tr>";
							}
						}
					}
					
				}
			}
			else
			{
				echo "<tr><td style='border-bottom:solid 0px #000' height='50' align='center'  colspan=\"2\" class=preto>";
				echo '<br /><br />PESQUISE POR UMA MARCA PARA OBTER A LISTAGEM DE FAMILIAS E PRODUTOS ASSOCIADOS!<br />';
				
				
				global $Server,$UserName,$db_password,$DBName,$Nome,$lang_crm,$ID,$ID_Fam, $txt_email14;
				$hConn=OpenConnection($Server,$UserName,$db_password);
				$objN=new clsRecordset;
				$sql = 
						'
							SELECT 
								ID_Prod, FAMILIA, MARCA
							FROM 
								promocoes1'.$GLOBALS['tabela_promocoes_nova'].'_linhas 
							WHERE 
								ID_PAI="'.$_GET['ID_PAI'].'" 
								AND 
								Desconto="'.$_GET['Desconto'].'"
								AND 
								Linha="'.$_GET['Linha'].'"
						';
				// echo $sql;
				$objN->Open($hConn, $DBName, $sql);
				if(!$objN->EOF())
				{
					echo '<div style="border:#000 0px solid;text-align:left"><br /><br /><b>MARCAS SELECIONADAS:</b><br />';
					$marca_sel = array();		
					$fams_sel = array();
					$prod_sel = array();
					
					$num_fam = 0;
					$num_marc = 0;
					$num_prod = 0;
					
					while(!$objN->EOF())
					{
						if($objN->aFields['FAMILIA'] > 0 && $objN->aFields['MARCA'] > 0)
						{
							$marca_sel[$objN->aFields['MARCA']] = 1;
							// $marca_sel_nome[$objN->aFields['MARCA']] = $objN->aFields['MARCA'];								
						}
						// elseif($objN->aFields['FAMILIA'] > 0 && $objN->aFields['MARCA'] == 0)
						// {
							// $fams_sel[$objN->aFields['FAMILIA']] = 1;			
							// $fams_sel[$objN->aFields['FAMILIA']] = 1;			
						// }
						// elseif($objN->aFields['FAMILIA'] == 0 && $objN->aFields['MARCA'] == 0)
						// {
							// $prod_sel[$objN->aFields['ID_Prod']] = 1;		
						// }
						$objN->next();
					}
					$num_marc = count($marca_sel);
					$num_fam = count($fams_sel);
					$num_prod = count($prod_sel);
					
					if($num_marc > 0)
					{ 
						// echo '&nbsp;&nbsp;&nbsp;<b> MARCAS SELECIONADAS: ('.$num_marc.") - </b>&nbsp;&nbsp";
						echo '<table width="100%" border="0">';
						foreach($marca_sel as $marca => $val)
						{
							$obj = new clsRecordset;
							$sql = "SELECT Nome FROM marcas_roupa_linguas WHERE ID_PAI='".$marca."'";
							$obj->Open($hConn,$DBName,$sql);
							if(!$obj->EOF())
							{ 
								if($cor == '#FFFFFF') $cor = '#F0F0F0';
								else  $cor = '#FFFFFF';
								echo "<tr bgcolor='".$cor."'><td style='border-bottom:solid 1px #000' class=preto height=\"25\">";
								echo $obj->aFields['Nome'].' - <a href="#" onclick="submete_pesq('.$marca.'); return false;">CLIQUE PARA PESQUISAR</a><br /> ';
								echo "</td></tr>";
							}
							$obj->close();
						}
						echo '</table>';
						echo '<br />';
					}
					/* if($num_fam  > 0)
					{ 
						echo '&nbsp;&nbsp;&nbsp;<b> FAMILIAS SELECIONADAS: ('.$num_fam.") - </b>&nbsp;&nbsp";
						foreach($fams_sel as $fams => $val)
						{
							$obj = new clsRecordset;
							$sql = "SELECT Cabecalho FROM produtos_familias_linguas WHERE ID_PAI='".$fams."'";
							$obj->Open($hConn,$DBName,$sql);
							if(!$obj->EOF()) echo $obj->aFields['Cabecalho'].' | ';
							$obj->close();
						}
						echo '<br />';
					} */
					// if($num_prod > 0) echo '&nbsp;&nbsp;&nbsp;<b> PRODUTOS SELECIONADOS: '.$num_prod."</b>";
				}
				$objN->close();
				echo "</div></td></tr>";
			}
		?>
		
	</table>
</form>
<script>
	function SelectAll(id, status, id2, status2) 
	{
		if(id)
		{
			$("."+id).each(function() 
			{
				 $(this).attr("checked",status);
				
			});
		}
		if(id2)
		{
			$('div.'+id2+' > input[type=checkbox]').each(function() 
			{
				 $(this).attr("checked", status2);
			});
		}
	}	
	function open_div(id) 
	{
		
		if ($('#'+id).is(':visible')) 
		{
			$("#"+id).hide();
		}
		else
		{
			$("#"+id).show();
		}
		
	}
	function submit_loading(id) 
	{		
		if(document.getElementById('laod')) document.getElementById('laod').style.display='block';		
	}
</script>
</body>
</html>
<?
$produtos_selecionados = array();
function show_produtos($f_familia2="", $f_familia="")
{
    global $Server,$UserName,$db_password,$DBName,$Nome,$lang_crm,$ID,$ID_Fam, $txt_email14;
	$hConn=OpenConnection($Server,$UserName,$db_password);
	$obj=new clsRecordset;
	$obj2=new clsRecordset;
	$obj3=new clsRecordset;
	
	if(isset($_POST['f_produto']) && ltrim(rtrim($_POST['f_produto']))!='')
	{	
		$w .= ' 
				AND 
					(p1.Ref Like "%'.ltrim(rtrim($_POST['f_produto'])).'%" 
				OR 
					p1l.Cabecalho Like "%'.ltrim(rtrim($_POST['f_produto'])).'%") ';
	}
	if(isset($_POST['s_marca']) && $_POST['s_marca'] > 0)
	{
		if($_POST['s_marca'] != "SM") $w .= ' AND p1.ID_Marca = "'.$_POST['s_marca'].'" ';
		else $w .= ' AND p1.ID_Marca = 0 ';
		// echo $w.'|';
	}
 		
	if($f_familia2) $w.= ' AND (pf.fam_id1 = "'.$f_familia2.'" OR pf.fam_id2 = "'.$f_familia2.'")';
	
	$aproved = "p1.Aproved = 1";
		
	$sql = '
			SELECT 
				p1.* , p1l.Cabecalho, pf.fam_id1, pf.fam_id2
			FROM 
				produtos_1 p1 
			INNER JOIN 
				produtos_1_linguas p1l on (p1.ID=p1l.ID_PAI)
			LEFT JOIN 
				produtos_filtros pf on (p1.ID=pf.prod_id)
			WHERE 
				'.$aproved.' '.$w.'
			GROUP BY 
				p1.Ref order by p1.Ref
		';
	$obj->Open($hConn,$DBName,$sql);
	
	$sql3 = '
			SELECT 
				p1l.ID, p1l.ID_PAI, p1l.ID_Prod, p1l.FAMILIA, p1l.MARCA, p.Ref, pl.Cabecalho 
			FROM 
				promocoes1'.$GLOBALS['tabela_promocoes_nova'].'_linhas p1l 
			INNER JOIN 
				produtos_1 p ON (p.ID=p1l.ID_Prod) 
			INNER JOIN 
				produtos_1_linguas pl ON (pl.ID_PAI=p.ID) 
			WHERE 
				p1l.ID_PAI="'.$_GET['ID_PAI'].'"
			AND 
				p1l.Desconto="'.$_GET['Desconto'].'"
			AND 
				p1l.FAMILIA > 0
			AND 
				p1l.MARCA > 0
			AND 
				Linha="'.$_GET['Linha'].'"
			ORDER BY 
				p.Ref
		';
	// echo $sql3; 
	$obj3->Open($hConn,$DBName,$sql3);
	while(!$obj3->EOF())
	{
		$array_data[] = $obj3->aFields['ID_Prod'];
		$array_data2[] = $obj3->aFields['FAMILIA'];
		$array_data3[] = $obj3->aFields['MARCA'];
		
		$obj3->next();
	}
	$obj3->close();
	
	$id_org_old = "";
	$cor = "#FFFFFF";
	
	$total = $obj->iNRows;
	$total2 = 0;
	$return = '';
	if(!$obj->EOF())
	{
		$return = '<table width="100%">';
		while(!$obj->EOF())
		{
			$id_org_old = $obj->aFields["ID_ORG"];		
			$selected = '';		
			
			if(in_array($obj->aFields["ID"],$array_data) && in_array($f_familia2, $array_data2) && in_array($_POST['s_marca'], $array_data3))
			{ 
				$selected = "checked='checked'";
				$total2++;
			}
			
			$return .=  "<tr><td style='border-bottom:solid 1px #000' colspan=3 class=preto ><div class='fam2_".$f_familia2."'><input ".$selected."  type='checkbox' name='produto[]' onclick='$(\"#fam2_".$f_familia2."\").attr(\"checked\", true);' value='".$obj->aFields["ID"].";".$f_familia2.";".$_POST['s_marca']."' class='fam_".$f_familia."'>".$obj->aFields["Ref"] . " - " . $obj->aFields["Cabecalho"]."</div></td></tr>";
			if(isset($_POST['f_produto']) && ltrim(rtrim($_POST['f_produto']))!='' || isset($_POST['s_marca']) && $_POST['s_marca'] > 0 || isset($_POST['s_familia']) && $_POST['s_familia']>0)
			{
				$return .= "<input type='hidden' name='produto_hidden[]' value='".$obj->aFields["ID"].";".$f_familia2.";".$_POST['s_marca']."' />";
			}
			$obj->next();
		}
		$return .= '</table>';
	}
    $obj->close();
	
	return array('list_prods' => $return, 'total_prod' => $total, 'total_prd_prom' => $total2);
    CloseConnection($hConn);
}
?>
<script type="text/javascript">document.title="SELECIONAR MARCAS PARA DESCONTOS"; </script>