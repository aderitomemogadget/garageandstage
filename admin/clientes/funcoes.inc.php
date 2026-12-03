<?
function show_page_buttons()
{
	global $task_button;
	?>
	<table width="100%" height="5px" border=0 cellspacing=0 cellpadding=0><tr><td></td></tr></table>
    <table width="100%"  border=0 cellspacing=0 cellpadding=0>
    <tr>
    	<td width="5px"></td>
    	<td align="left" valign="middle" class="t1">
        	<input class="botao" type="submit" name="Submit" value=" <?=$task_button;?> ">
        	<input class="botao" type="button" name="cancelar" value=" <?=write_lang('key_cancelar','Cancelar')?> " onMouseUp="window.open('list.php','_self');">
		</td>
     </tr>
	</table>
	
<?
}
function show_page_tools($filter=0)
{
	?><table width="100%" border=0 cellspacing=0 cellpadding=0 class="p1">
	<tr> 
		<td width=29 height="30" align="center"><input onClick='makeSelection("filter","lista_paginas")' type="checkbox" name="filter" id="filter" value="1"  class="cb"></td>
		<td width="10px" align="center"></td>
		<td width="91px" class="t1"><?=write_lang('key_pesquisar','Pesquisar')?>:</td>
		<td class="pesq" width="400px"><input type="text" name="m_pesquisa" value="<?=$_GET["m_pesquisa"]?>" class="pesq" style="height:20px"></td>
		<td style="color:#FFF" align="center" width="200" colspan="2">
			<input type="submit" value="<?=write_lang('key_submeter_pesquisa','Submeter Pesquisa')?>" src="../images/btp.jpg" class="botao" style="width:120px;height:20px" />		
		</td>
	</tr>
	</table>
    <table width="100%" border=0 cellspacing=0 cellpadding=0 class="p1">
	<tr> 
	
		<td align="center" style="color:#FFF">
		<a href="list.php?m_pesquisa=<?=$_GET['m_pesquisa']?>&filt1=0&filt2=<?=$_GET['filt2']?>" class="branco" <? if(!$_GET['filt1']){?>style="text-decoration:underline"<? }?>>TODOS</a>&nbsp;&nbsp;|&nbsp;&nbsp;
		<a href="list.php?m_pesquisa=<?=$_GET['m_pesquisa']?>&filt1=1&filt2=<?=$_GET['filt2']?>" class="branco" <? if($_GET['filt1']==1){?>style="text-decoration:underline"<? }?>>ATIVOS</a>&nbsp;&nbsp;|&nbsp;&nbsp;
		<a href="list.php?m_pesquisa=<?=$_GET['m_pesquisa']?>&filt1=2&filt2=<?=$_GET['filt2']?>" class="branco" <? if($_GET['filt1']==2){?>style="text-decoration:underline"<? }?>>INATIVOS</a>&nbsp;&nbsp;|&nbsp;&nbsp;
<? /* 		<a href="list.php?m_pesquisa=<?=$_GET['m_pesquisa']?>&filt1=3&filt2=<?=$_GET['filt2']?>" class="branco" <? if($_GET['filt1']==3){?>style="text-decoration:underline"<? }?>>B2C</a>&nbsp;&nbsp;|&nbsp;&nbsp;
		<a href="list.php?m_pesquisa=<?=$_GET['m_pesquisa']?>&filt1=4&filt2=<?=$_GET['filt2']?>" class="branco" <? if($_GET['filt1']==4){?>style="text-decoration:underline"<? }?>>RRClub</a>&nbsp;&nbsp;|&nbsp;&nbsp; */?>
		<a href="list.php?m_pesquisa=<?=$_GET['m_pesquisa']?>&filt1=5&filt2=<?=$_GET['filt2']?>" class="branco" <? if($_GET['filt1']==5){?>style="text-decoration:underline"<? }?>>NEWSLETTER</a><?/*&nbsp;&nbsp;|&nbsp;&nbsp;
		<a href="list.php?m_pesquisa=<?=$_GET['m_pesquisa']?>&filt1=6&filt2=<?=$_GET['filt2']?>" class="branco" <? if($_GET['filt1']==6){?>style="text-decoration:underline"<? }?>>AFILIADOS</a>*/?>
		</td>
		
		<td align="center"  style="color:#FFF">
		<a href="list.php?m_pesquisa=<?=$_GET['m_pesquisa']?>&filt2=0&filt1=<?=$_GET['filt1']?>&filt3=<?=$_GET['filt3']?>" class="branco" <? if(!$_GET['filt2']){?>style="text-decoration:underline"<? }?>>A..Z</a>&nbsp;&nbsp;|&nbsp;&nbsp;
		<a href="list.php?m_pesquisa=<?=$_GET['m_pesquisa']?>&filt2=1&filt1=<?=$_GET['filt1']?>&filt3=<?=$_GET['filt3']?>" class="branco" <? if($_GET['filt2']==1){?>style="text-decoration:underline"<? }?>>Z..A</a>&nbsp;&nbsp;|&nbsp;&nbsp;
		<a href="list.php?m_pesquisa=<?=$_GET['m_pesquisa']?>&filt2=2&filt1=<?=$_GET['filt1']?>&filt3=<?=$_GET['filt3']?>" class="branco" <? if($_GET['filt2']==2){?>style="text-decoration:underline"<? }?>>DATA ASC</a>&nbsp;&nbsp;|&nbsp;&nbsp;
		<a href="list.php?m_pesquisa=<?=$_GET['m_pesquisa']?>&filt2=3&filt1=<?=$_GET['filt1']?>&filt3=<?=$_GET['filt3']?>" class="branco" <? if($_GET['filt2']==3){?>style="text-decoration:underline"<? }?>>DATA DESC</a>
		</td>
	</tr>

	</table>
	 <? /* if($_GET['filt1']==5){?> <table width="100%" border=0 cellspacing=0 cellpadding=0 class="p1">
	<tr> 
		<td align="center" colspan="2" style="color:#FFF">
		<a href="list.php?m_pesquisa=<?=$_GET['m_pesquisa']?>&filt1=<?=$_GET['filt1']?>&filt2=<?=$_GET['filt2']?>&filt3=0" class="branco" <? if(!$_GET['filt3']){?>style="text-decoration:underline"<? }?>>Immediate English</a>&nbsp;&nbsp;|&nbsp;&nbsp;
		<a href="list.php?m_pesquisa=<?=$_GET['m_pesquisa']?>&filt1=<?=$_GET['filt1']?>&filt2=<?=$_GET['filt2']?>&filt3=1" class="branco" <? if($_GET['filt3']==1){?>style="text-decoration:underline"<? }?>>Immediate Spanish</a>&nbsp;&nbsp;|&nbsp;&nbsp;
		<a href="list.php?m_pesquisa=<?=$_GET['m_pesquisa']?>&filt1=<?=$_GET['filt1']?>&filt2=<?=$_GET['filt2']?>&filt3=2" class="branco" <? if($_GET['filt3']==2){?>style="text-decoration:underline"<? }?>>Daily English</a>&nbsp;&nbsp;|&nbsp;&nbsp;
		<a href="list.php?m_pesquisa=<?=$_GET['m_pesquisa']?>&filt1=<?=$_GET['filt1']?>&filt2=<?=$_GET['filt2']?>&filt3=3" class="branco" <? if($_GET['filt3']==3){?>style="text-decoration:underline"<? }?>>Daily Spanish</a>&nbsp;&nbsp;|&nbsp;&nbsp;
		<a href="list.php?m_pesquisa=<?=$_GET['m_pesquisa']?>&filt1=<?=$_GET['filt1']?>&filt2=<?=$_GET['filt2']?>&filt3=4" class="branco" <? if($_GET['filt3']==4){?>style="text-decoration:underline"<? }?>>Weekly English</a>&nbsp;&nbsp;|&nbsp;&nbsp;
		<a href="list.php?m_pesquisa=<?=$_GET['m_pesquisa']?>&filt1=<?=$_GET['filt1']?>&filt2=<?=$_GET['filt2']?>&filt3=5" class="branco" <? if($_GET['filt3']==5){?>style="text-decoration:underline"<? }?>>Weekly Spanish</a>
		</td>
	</tr>
	
	</table><? } */?>
<? }
function show_page_bottom_tools()
{?>
	<table width="100%" height="5px" border=0 cellspacing=0 cellpadding=0><tr><td></td></tr></table>
    <table width="100%" class=p1 border=0 cellspacing=0 cellpadding=0>
	<tr>
		<td width="130px" class="t1">&nbsp;<?=write_lang('key_com_os_seleccionados','Com os selecionados')?>:</td>
		<td width="125px"><select name="flag" id="flag" class="select1">
				<option value="" selected="selected"></option>
				<option value="1"><?=write_lang('key_apagar','Apagar')?></option>
				<option value="2"><?=write_lang('key_mover_para_o_grupo','Mover para o Grupo')?></option>
			</select>
		</td>
        <td width="5px"></td>
		<td width="250px"><? show_lista($Grupo_ID,"grupos_clientes","Grupo_ID");?><style>
			select{vertical-align:middle;height:20px; width:250px}
			</style>
		</td>
		<td>&nbsp;<input type="submit"  name="submeter" value="<?=write_lang('key_aplicar_acao','Aplicar Ação')?>" class="botao" style="width:120px;height:20px"></td>
	</tr>
	</table>
	<img src="../images/bsh.png" width="890px">
<?
}
function show_fast_tools($list)
{

	global $admin_id;
	$dados = getDadosAdministrador($admin_id);
	?>
	<table width="200px" border=0 cellspacing=0 cellpadding=0>
	<tr> 
		<td height="27px">&nbsp;</td>
	</tr>
    </table>
	<table width="200px" border=0 cellspacing=0 cellpadding=0 class="p1">
    <tr> 
		<td width="5px" align="left"><img src="../images/s2.jpg"></td>
		<td class="titulo2" align="center">FAST TOOLS</td>
		<td width="5px" align="right"><img src="../images/s2.jpg"></td>
	</tr>
	<tr> 
		<td width="5px" align="left"><img src="../images/s2.jpg"></td>
		<td class=preto align="center"><input class="botao" type="button" style="width:160px;height:20px" value="<?=write_lang('key_criar_novo_cliente','Criar Novo Cliente')?>" onclick="javascript:window.open('pagina.php?ID=0&ID_ORG=0&Dump=<?=uniqid("");?>','_self')"></td>
		<td width="5px" align="right"><img src="../images/s2.jpg"></td>
	</tr>
	<?php if(isset($dados['Permissoes'][19]) && $dados['Permissoes'][19]==1){ ?>
	<tr> 
		<td width="5px" align="left"><img src="../images/s2.jpg"></td>
		<td class=preto align="center"><input class="botao" type="button" style="width:160px;height:20px" value="Ver Grupos Clientes" onclick="javascript:window.open('../grupos_clientes/list.php','_self')"></td>
		<td width="5px" align="right"><img src="../images/s2.jpg"></td>
	</tr>

	<?php } ?>
	<tr> 
		<td width="5px" align="left"><img src="../images/s2.jpg"></td>
		<td class=preto align="center"><input class="botao" type="button" style="width:160px;height:20px" value="<?=write_lang('key_criar_novo_grupo','Criar Novo Grupo')?>" onclick="javascript:window.open('../grupos_clientes/pagina.php?ID=0&ID_ORG=0&Dump=<?=uniqid("");?>','_self')"></td>
		<td width="5px" align="right"><img src="../images/s2.jpg"></td>
	</tr>
    <tr> 
		<td width="5px" align="left"><img src="../images/s2.jpg"></td>
		<td class=preto align="center">
		<?
		if($list){
			$clean_list=array();
			$clean_list=array_unique($list);
			$i=0;
			$ID=array();
			foreach ($clean_list as $key => $value)
			{ 
			  if(!is_null($value))
			  { 
				$ID[$i]=$value; 
				$i++; 
			  } 
			} 
			$ID_List=$ID;
		
			if(count($ID)>0)
			{ ?>
            <form name="export_all" method="post" action="form_records_exporta.php" target="_blank"/>
                <input type="submit" name="export" value="<?=write_lang('key_exportar_listagem','Exportar Listagem')?>" class="botao">
               <?
                if($ID_List)
				{
					foreach($ID_List as $value)
                	{
               		?>
                    	<input type="hidden" name="id_list[]" value="<?=$value;?>">
                	<?
                	}
				}
               	?>
            </form>
            <?
			}
			}?>
            </td>
		<td width="5px" align="right"><img src="../images/s2.jpg"></td>
	</tr>
 	</table>
	<img src="../images/bsh.png" width="200px" height="30px">
<? }

function show_special_tools()
{
	global $ID,$ID_ORG;?>
	<table width="200px" border=0 cellspacing=0 cellpadding=0>
	<tr> 
		<td height="27px">&nbsp;</td>
	</tr>
    </table>
	<table width="200px" border=0 cellspacing=0 cellpadding=0 class="p1">
    <tr> 
		<td width="5px" align="left"><img src="../images/s2.jpg"></td>
		<td class="titulo2" align="center">PLAYER INFO</td>
		<td width="5px" align="right"><img src="../images/s2.jpg"></td>
	</tr>
	<tr> 
		<td width="5px" align="left"><img src="../images/s2.jpg"></td>
		<td class=preto align="center"><input class="botao" type="button" style="width:160px;height:20px" value="PLAYER TEAMS" onclick="javascript:window.open('pagina.php?teams=1&ID=<?=$ID?>&ID_ORG=<?=$ID_ORG?>&Dump=<?=uniqid("");?>','_self')"></td>
		<td width="5px" align="right"><img src="../images/s2.jpg"></td>
	</tr>
	<tr> 
		<td width="5px" align="left"><img src="../images/s2.jpg"></td>
		<td class=preto align="center"><input class="botao" type="button" style="width:160px;height:20px" value="PLAYER TOURNAMENTS" onclick="javascript:window.open('pagina.php?tournament=1&ID=<?=$ID?>&ID_ORG=<?=$ID_ORG?>&Dump=<?=uniqid("");?>','_self')"></td>
		<td width="5px" align="right"><img src="../images/s2.jpg"></td>
	</tr>
	<tr> 
		<td width="5px" align="left"><img src="../images/s2.jpg"></td>
		<td class=preto align="center"><input class="botao" type="button" style="width:160px;height:20px" value="PLAYER GAMEIDS" onclick="javascript:window.open('pagina.php?gameids=1&ID=<?=$ID?>&ID_ORG=<?=$ID_ORG?>&Dump=<?=uniqid("");?>','_self')"></td>
		<td width="5px" align="right"><img src="../images/s2.jpg"></td>
	</tr>
	</table>
	<img src="../images/bsh.png" width="200px" height="30px">
<? }
function show_content_list()
{
	$path="../../core/";
	global $DB_host,$DB_user,$DB_pass,$DB_name,$key_apagar,$m_resumo,$from;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;$rs2=new DataObj;
	
	$and = ''; $order = '';
	$porpagina = 20;
	$pagina = $_GET['pagina'];
	if(isset($_GET['m_pesquisa']) && $_GET['m_pesquisa']!='') $and = "where ( Username like '%".$_GET['m_pesquisa']."%' OR  Email like '%".$_GET['m_pesquisa']."%' OR  Nome like '%".$_GET['m_pesquisa']."%' OR Apelido like '%".$_GET['m_pesquisa']."%')";
	else $and = "where 1=1";
	
	$filt1=$_GET['filt1'];
	$filt2=$_GET['filt2'];
	
	if($_GET['filt1']==1) $and.=' and (Ativo=1 || Estado=1)';
	if($_GET['filt1']==2) $and.=' and (Ativo=0 and Estado=0)';
	
	if($_GET['filt1']==3) $and.=' and Club_data_ini="0000-00-00 00:00:00" and Club_data_fim="0000-00-00 00:00:00" ';
	if($_GET['filt1']==4) $and.=' and now() between Club_data_ini and Club_data_fim ';
	if($_GET['filt1']==5) $and.=' and Newsletter=1';
	//if($_GET['filt1']==6) $and.=' and Afiliado=1';
	
	// if($_GET['filt1']==5 && !$_GET['filt3']) $and.=' and Newsletter=1 and Newsletter_Tipo=0 and Language="en" and (Ativo=1 || Estado=1)';
	// elseif($_GET['filt1']==5 && $_GET['filt3']==1) $and.=' and Newsletter=1 and Newsletter_Tipo=0 and Language="es" and (Ativo=1 || Estado=1)';	
	// elseif($_GET['filt1']==5 && $_GET['filt3']==2) $and.=' and Newsletter=1 and Newsletter_Tipo=1 and Language="en" and (Ativo=1 || Estado=1)';
	// elseif($_GET['filt1']==5 && $_GET['filt3']==3) $and.=' and Newsletter=1 and Newsletter_Tipo=1 and Language="es" and (Ativo=1 || Estado=1)';
	// elseif($_GET['filt1']==5 && $_GET['filt3']==4) $and.=' and Newsletter=1 and Newsletter_Tipo=2 and Language="en" and (Ativo=1 || Estado=1)';
	// elseif($_GET['filt1']==5 && $_GET['filt3']==5) $and.=' and Newsletter=1 and Newsletter_Tipo=2 and Language="es" and (Ativo=1 || Estado=1)';

	if(!$_GET['filt2'] || $_GET['filt2']==0)
	{
		$order = 'ORDER BY CONCAT(Empresa,Username) ASC';
	}
	elseif($_GET['filt2']==1)
	{
		$order = 'ORDER BY CONCAT(Empresa,Username) DESC';
	}
	elseif($_GET['filt2']==2)
	{
		$order = 'ORDER BY Data ASC';
	}
	elseif($_GET['filt2']==3)
	{
		$order = 'ORDER BY Data DESC';
	}
	
	$contador+=5;
	if(!$from)$from=0;
	$qtd=30;
	$sql="Select * from clientes $and $order";
	$rs->db_open($db_link,$DB_name,$sql);
	$total = $rs->db_rows;
	$rs->db_close();
							
	$n_pags = ceil($total / $porpagina); // nº de paginas
	if(!$pagina) $pagina = "1";
	
	$inicio = $pagina - 1;
	$inicio = $inicio * $porpagina;							
	// echo '<font color="#FFFFFF">'.$sql.'</font>';
	$sql2 = $sql." Limit $inicio,$porpagina";
	$rs->db_open($db_link,$DB_name,$sql2);
	
	if($n_pags > 1)
	{       
		$return = '<table width="100%"  class="new_quadros" border=0 cellspacing=2 cellpadding=1><tr><td><table class="new_quadros" border=0 cellspacing=2 cellpadding=1><tr>';
		if($pagina > 6)
		{
			$pgn = 'onclick=window.open("list.php?m_pesquisa='.urlencode($_GET['m_pesquisa']).'&pagina=1&filt1='.$filt1.'&filt2='.$filt2.'","_self")'; 
			
			$return .= '<td width="2px">&nbsp;</td><td width="20" height="20" bgcolor="#edf4f9" align="center" '.$pgn.' style="cursor:pointer;padding-top:2px;border:#000 0px solid" >1... </td>';
		}
		for($pi = ($pagina - 6); $pi < ($pagina + 7); $pi++)
		{
			$pgn = 'onclick=window.open("list.php?m_pesquisa='.urlencode($_GET['m_pesquisa']).'&pagina='.$pi.'&filt1='.$filt1.'&filt2='.$filt2.'","_self")'; 
			$return .= ($pi >= 1 && $pi <= $n_pags) ? $pagina == $pi ? '<td width="2px">&nbsp;</td><td width="20" height="20" bgcolor="#84c6fe" align="center" >'.sprintf(($pi)).'</td>' : '<td width="2px">&nbsp;</td><td width="20" height="20" bgcolor="#edf4f9" align="center" '.$pgn.' style="cursor:pointer">'.sprintf($pi).'</td>' :'';
		}
		if($n_pags!=$pagina)
		{
			$pgn = 'onclick=window.open("list.php?m_pesquisa='.urlencode($_GET['m_pesquisa']).'&pagina='.$n_pags.'&filt1='.$filt1.'&filt2='.$filt2.'","_self")'; 
			$return .= '<td width="2px" style="">&nbsp;</td><td width="20" height="20" bgcolor="#edf4f9" align="center" '.$pgn.' style="cursor:pointer;padding-top:2px;border:#000 0px solid" > ...'.sprintf($n_pags).'</td>';
		}
		$return .= '</tr></table></td></tr></table>';
	}
	
	$i=0;
	while(!$rs->EOF())
	{
		$count++;
		$IDb=$rs->db_data['ID'];
		$Grupo_ID=$rs->db_data["Grupo_ID"];
		$designacao = $rs->db_data["Empresa"].' / '.$rs->db_data['Username'];
		$username=$rs->db_data['Username'];
		$password=base64_decode($rs->db_data['Password']);
		$Visivel=$rs->db_data['Estado'];
		$Visivel2=$rs->db_data['Ativo'];
		$Club_data_ini=$rs->db_data['Club_data_ini'];
		$Club_data_fim=$rs->db_data['Club_data_fim'];
		$Afiliado=$rs->db_data['Afiliado'];
		$club=0;
		if($count % 2 != 0)	{$cor="#def2fa";$class="r1";$n="1";}
		else				{$cor="#F6F6F6";$class="r2";$n="2";}
		$i=0;
		
		
		$hoje = strtotime(date('Y-m-d'));
		if($Club_data_ini != '0000-00-00 00:00:00')$club=1;
		if ($hoje >= strtotime($Club_data_ini) && $hoje <= strtotime($Club_data_fim))$club=2;

		/* if($Grupo_ID)
		{
			$sql="Select * from grupos_clientes WHERE ID=$Grupo_ID";
			$db_res=$rs2->db_open($db_link,$DB_name,$sql);
			if(!$rs2->EOF())$grupo_nome=$rs2->db_data["Descricao"];
			$rs2->db_close();
		}
		else $grupo_nome="N/A";*/

		?>
		<table border=0 cellspacing=0 cellpadding=0 class="<?=$class?>">
		<tr onMouseOver="this.style.backgroundColor='#DBE7F1'" onMouseOut="this.style.backgroundColor='<?=$cor;?>'">
			<td width="29" align="center"><input type="checkbox" name="chk_<?=$IDb?>" id="chk_<?=$IDb?>" value="<?=$IDb?>" class="cb"></td>
			<td width="4" align="right"><img width="2" src="../images/s6_<?=$n?>.jpg"></td>
			
			<td width="29" align="center"><img src="<? if($Visivel || $Visivel2) echo "../images/page.png"; else echo "../images/page_hidden.png";?>" border=0 align="absmiddle"></td>
            <td valign="middle"><a title="<?=write_lang('key_editar_pagina','Editar Página')?>" class="lista_links" href="pagina.php?ID=<?=$IDb;?>&ID_ORG=<?=$rs->db_data["ID_ORG"];?>&Dump=<? echo uniqid("");?>"><? if($designacao){echo htmlentities_b(stripslashes($designacao));} else echo "[Edit]";?></a></td>
            
            <td valign="middle" width="20"><? if($club==1){?> <img src="club_off.png" border=0 align="absmiddle"><? }?><? if($club==2){?> <img src="club.png" border=0 align="absmiddle"><? }?></td>
            <? if($Afiliado){?><td valign="middle" title="Afiliado" width="20"><img src="afiliado.png" border=0 align="absmiddle"></td> <? }?>
            <td valign="middle" title="Autenticar-se como cliente" width="20" onclick="LoginCliente('<?=$username?>', '<?=$password?>')"><img style="cursor:pointer;" src="key.png" border=0 align="absmiddle"></td>
			<td width="20" align="right" class=preto><a class="italico" href="pagina.php?ID=<?=$IDb?>&ID_ORG=<? echo "$ID_ORG";?>&task=apagar&Dump=<? echo uniqid("");?>"><img title="<?=write_lang('key_apagar_pagina','Apagar Cliente')?>" src="del2.png" border=0></a></td>
		</tr>
		</table><?
		$rs->db_next(); 
		$i++;
	}
	$rs->db_close();
	echo $return;	
}
function show_content_from_search($reg)
{
	if(!$reg)return false;
	$path="../../core/";
	global $DB_host,$DB_user,$DB_pass,$DB_name,$key_apagar;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;
	$sql="Select * from clientes WHERE ID IN($reg) order by Nome ASC";
	$db_res=$rs->db_open($db_link,$DB_name,$sql);
	$i=0;
	while(!$rs->EOF())
	{
		$count++;
		$IDb=$rs->db_data['ID'];
		$Sigla=$rs->db_data["Sigla"];
		$designacao=$rs->db_data["Nickname"]. " -- ".$rs->db_data["Nome"];
		if($count % 2 != 0)	{$cor="#def2fa";$class="r1";$n="1";}
		else				{$cor="#F6F6F6";$class="r2";$n="2";}
		$i=0;
		?><table border=0 cellspacing=0 cellpadding=0 class="<?=$class?>">
		<tr onMouseOver="this.style.backgroundColor='#DBE7F1'" onMouseOut="this.style.backgroundColor='<?=$cor;?>'">
			<td width="29" align="center"><input type="checkbox" name="chk_<?=$IDb?>" id="chk_<?=$IDb?>" value="<?=$IDb?>" class="cb"></td>
			<td width="4" align="right"><img width="2" src="../images/s6_<?=$n?>.jpg"></td>
			
			<td valign="middle" width="35"><? while($i<$contador){echo "&nbsp;";$i++;}?><img title="<?=write_lang('key_editar_cliente','Editar Cliente')?>" src="ok.png" border=0 align="absmiddle"></td>
            <td valign="middle"><a title="editar página" class="lista_links" href="pagina.php?ID=<?=$IDb;?>&ID_ORG=<?=$rs->db_data["ID_ORG"];?>&Dump=<? echo uniqid("");?>"><? if($designacao){echo htmlentities_b(stripslashes($designacao));} else echo "[Edit]";?></a></td>
			<td width="20" align="right" class=preto><a class="italico" href="pagina.php?ID=<?=$IDb?>&ID_ORG=<? echo "$ID_ORG";?>&task=apagar&Dump=<? echo uniqid("");?>"><img title="<?=write_lang('key_apagar_cliente','Apagar Cliente')?>" src="del2.png" border=0></a></td>
		</tr>
		</table><?
		$rs->db_next(); 
		$i++;
	}
	$rs->db_close();  
}


function show_content_from_search2($f_data1,$f_data2)
{
	//if(!$reg)return false;
	$path="../../core/";
	global $DB_host,$DB_user,$DB_pass,$DB_name,$key_apagar;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;
	$sql="Select * from clientes WHERE Data BETWEEN '".$f_data1."' AND '".$f_data2."' order by Nome ASC";
	$db_res=$rs->db_open($db_link,$DB_name,$sql);
	$i=0;
	while(!$rs->EOF())
	{
		$count++;
		$IDb=$rs->db_data['ID'];
		#### Sérgio ####
		$list[]=$rs->db_data['ID'];
		#### Sérgio ####
		$Nome=$rs->db_data["Nome"];
		$Email=$rs->db_data["Email"];
		if($count % 2 != 0)	{$cor="#def2fa";$class="r1";$n="1";}
		else				{$cor="#F6F6F6";$class="r2";$n="2";}
		$i=0;
		?><table border=0 cellspacing=0 cellpadding=0 class="<?=$class?>">
		<tr onMouseOver="this.style.backgroundColor='#DBE7F1'" onMouseOut="this.style.backgroundColor='<?=$cor;?>'">
			<td width="29" align="center"><input type="checkbox" name="chk_<?=$IDb?>" id="chk_<?=$IDb?>" value="<?=$IDb?>" class="cb"></td>
			<td width="4" align="right"><img width="2" src="../images/s6_<?=$n?>.jpg"></td>
			
			<td valign="middle" width="35"><? while($i<$contador){echo "&nbsp;";$i++;}?><img title="<?=write_lang('key_editar_email','Editar Email')?>" src="ok.png" border=0 align="absmiddle"></td>
            <td valign="middle"><a title="<?=write_lang('key_editar_pagina','Editar Página')?>" class="lista_links" href="pagina.php?ID=<?=$IDb;?>&ID_ORG=<?=$rs->db_data["ID_ORG"];?>&Dump=<? echo uniqid("");?>"><? if($Email){echo htmlentities_b(stripslashes($Email));} else echo "[Edit]";?></a></td>
			<td width="20" align="right" class=preto><a class="italico" href="pagina.php?ID=<?=$IDb?>&ID_ORG=<? echo "$ID_ORG";?>&task=apagar&Dump=<? echo uniqid("");?>"><img title="<?=write_lang('key_apagar_email','Apagar Email')?>" src="del2.png" border=0></a></td>
		</tr>
		</table><?
		$rs->db_next(); 
		$i++;
	}
	$rs->db_close();
	return $list;  
}

function InsertNewRecord()
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$m_nome = clean_var($_POST["m_nome"]);
	$m_apelido = clean_var($_POST["m_apelido"]);
	$m_empresa = clean_var($_POST["m_empresa"]);
	$m_morada = clean_var($_POST["m_morada"]);
	$m_codpos = clean_var($_POST["m_codpos"]);
	$m_pais = clean_var($_POST["m_pais"]);
	$m_telefone = clean_var($_POST["m_telefone"]);
	$m_email = clean_var($_POST["m_email"]);
	$m_newsletter = clean_var($_POST["m_newsletter"]);
	$m_newsletter_t = clean_var($_POST["m_newsletter_t"]);
	
	$club_dataini = clean_var($_POST["club_dataini"]);
	$club_datafim = clean_var($_POST["club_datafim"]);
	
	$m_contribuinte = clean_var($_POST["m_contribuinte"]);

	$m2_nome = clean_var($_POST["m2_nome"]);
	$m2_apelido = clean_var($_POST["m2_apelido"]);
	$m2_empresa = clean_var($_POST["m2_empresa"]);
	$m2_morada = clean_var($_POST["m2_morada"]);
	$m2_codpos = clean_var($_POST["m2_codpos"]);
	$m2_pais = clean_var($_POST["m2_pais"]);
	$m2_telefone = clean_var($_POST["m2_telefone"]);
	$m2_email = clean_var($_POST["m2_email"]);
	$m2_contribuinte = clean_var($_POST["m2_contribuinte"]);
	
	$m_ativo = clean_var($_POST["m_ativo"]);
	
	$m_sexo = clean_var($_POST["m_sexo"]);
	$m_datanascimento = clean_var($_POST["m_datanascimento"]);
	$m_nickname = clean_var($_POST["m_nickname"]);
	$m_phone = clean_var($_POST["m_phone"]);
	$m_carteira = clean_var($_POST["m_carteira"]);
	$m_totalgasto = clean_var($_POST["m_totalgasto"]);
	
	$Grupo_ID = clean_var($_POST["Grupo_ID"]);
	$m_linguagem = clean_var($_POST["m_linguagem"]);
	
	$Afiliado = clean_var($_POST["Afiliado"]);
	$Afiliado_Perc = clean_var($_POST["Afiliado_Perc"]);
	
	
	$Img_peq1["name"] = $_FILES['img_peq1']['name'];
	$Img_peq1["temp"] = $_FILES['img_peq1']['tmp_name'];
	
	$altera_img=0;if($Img_peq1["name"]){$altera_img=1;$pos=strrpos($Img_peq1["name"],".");$img_ext=substr($Img_peq1["name"],$pos+1,strlen($Img_peq1["name"])+1-$pos);}	
	
	
	if($_POST["m_password"])
	{
		$m_password = encripta(clean_var($_POST["m_password"]));
		
		$sql = 
			'
			INSERT INTO 
				clientes 
				(
					Username,
					Password,
					Nome,
					Apelido,
					Empresa,
					Morada,
					Codigo_Postal,
					Pais,
					Telefone,
					Email,
					Newsletter,
					Newsletter_Tipo,
					Nif,
					Data,
					Nome_ent,
					Apelido_ent,
					Empresa_ent,
					Morada_ent,
					Codigo_Postal_ent,
					Pais_ent,
					Telefone_ent,
					Email_ent,
					Nif_ent,
					Club_data_ini,
					Club_data_fim,
					Ativo,
					Estado,
					Sexo,
					DataNascimento,
					Nickname,
					img_ext,
					Phone,
					Carteira,
					TotalGasto,
					Grupo_ID,
					Language,
					Afiliado,
					Afiliado_Perc
				)
				VALUES 
				(
					"'.$m_email.'",
					"'.$m_password.'",
					"'.$m_nome.'",
					"'.$m_apelido.'",
					"'.$m_empresa.'",
					"'.$m_morada.'",
					"'.$m_codpos.'",
					"'.$m_pais.'",
					"'.$m_telefone.'",
					"'.$m_email.'",
					"'.$m_newsletter.'",
					"'.$m_newsletter_t.'",
					"'.$m_contribuinte.'",
					"'.date("Y-m-d").'",
					"'.$m2_nome.'",
					"'.$m2_apelido.'",
					"'.$m2_empresa.'",
					"'.$m2_morada.'",
					"'.$m2_codpos.'",
					"'.$m2_pais.'",
					"'.$m2_telefone.'",
					"'.$m2_email.'",
					"'.$m2_contribuinte.'",
					"'.$club_dataini.'",
					"'.$club_datafim.'",
					"'.$m_ativo.'",
					"'.$m_ativo.'",
					"'.$m_sexo.'",
					"'.$m_datanascimento.'",
					"'.$m_nickname.'",
					"'.$img_ext.'",
					"'.$m_phone.'",
					"'.$m_carteira.'",
					"'.$m_totalgasto.'",
					"'.$Grupo_ID.'",
					"'.$m_linguagem.'",
					"'.$Afiliado.'",
					"'.$Afiliado_Perc.'"
				)
			';

							
	}
	else
	{
	$sql = 
			'
			INSERT INTO 
				clientes 
				(
					Username,
					Nome,
					Apelido,
					Empresa,
					Morada,
					Codigo_Postal,
					Pais,
					Telefone,
					Email,
					Newsletter,
					Newsletter_Tipo,
					Nif,
					Data,
					Nome_ent,
					Apelido_ent,
					Empresa_ent,
					Morada_ent,
					Codigo_Postal_ent,
					Pais_ent,
					Telefone_ent,
					Email_ent,
					Nif_ent,
					Club_data_ini,
					Club_data_fim,
					Ativo,
					Estado,
					Sexo,
					DataNascimento,
					Nickname,
					img_ext,
					Phone,
					Carteira,
					TotalGasto,
					Grupo_ID,
					Language,
					Afiliado,
					Afiliado_Perc
				)
				VALUES 
				(
					"'.$m_email.'",
					"'.$m_nome.'",
					"'.$m_apelido.'",
					"'.$m_empresa.'",
					"'.$m_morada.'",
					"'.$m_codpos.'",
					"'.$m_pais.'",
					"'.$m_telefone.'",
					"'.$m_email.'",
					"'.$m_newsletter.'",
					"'.$m_newsletter_t.'",
					"'.$m_contribuinte.'",
					"'.date("Y-m-d").'",
					"'.$m2_nome.'",
					"'.$m2_apelido.'",
					"'.$m2_empresa.'",
					"'.$m2_morada.'",
					"'.$m2_codpos.'",
					"'.$m2_pais.'",
					"'.$m2_telefone.'",
					"'.$m2_email.'",
					"'.$m2_contribuinte.'",
					"'.$club_dataini.'",
					"'.$club_datafim.'",
					"'.$m_ativo.'",
					"'.$m_ativo.'",
					"'.$m_sexo.'",
					"'.$m_datanascimento.'",
					"'.$m_nickname.'",
					"'.$img_ext.'",
					"'.$m_phone.'",
					"'.$m_carteira.'",
					"'.$m_totalgasto.'",
					"'.$Grupo_ID.'",
					"'.$m_linguagem.'",
					"'.$Afiliado.'",
					"'.$Afiliado_Perc.'"
				)
			';
	}
	// echo $sql;
	$res=Runquery($db_link,$DB_name,$sql);
	if(!$res)echo db_error($db_link);
	else
	{
		$new_id=db_get_last_insert_id($db_link);
		if($altera_img)	copia_segura($Img_peq1["temp"],$GLOBALS['img_path'].$new_id."_1.".$img_ext);	
	}
	db_closedb_conection($db_link);
	return($res);
}
function DeleteRecord()
{	
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$id = $_POST['ID'];
	$res=Runquery($db_link,$DB_name,"delete from clientes where ID=$id");
	if(!$res)echo db_error($db_link);
	db_closedb_conection($db_link);
	return($res);
}
function ChangeRecord()
{
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;
	$id = $_POST['ID'];

	$altera=0;
	$rs->db_open($db_link,$DB_name,"Select * from clientes WHERE ID=$id");
	if(!$rs->EOF())
	{
		$altera=1;
		$img_ext=$rs->db_data["img_ext"];
	}
	$rs->db_close();	

	if(!$altera)
	{
		return InsertNewRecord();
	}
	else
	{
		$Img_peq1["name"] = $_FILES['img_peq1']['name'];
		$Img_peq1["temp"] = $_FILES['img_peq1']['tmp_name'];

		$altera_img=0; if($Img_peq1["name"]){$altera_img=1; $pos=strrpos($Img_peq1["name"],"."); $img_ext=substr($Img_peq1["name"],$pos+1,strlen($Img_peq1["name"])+1-$pos);}
		if($_POST['tem_foto1'] && $_POST['Apagar_img1']){$ficheiro1=$id."_1.".$img_ext; unlink($GLOBALS['img_path'].$ficheiro1);if(!$altera_img)$img_ext='';}
		if($altera_img) copia_segura($Img_peq1["temp"],$GLOBALS['img_path'].$id."_1.".$img_ext);
		
		$m_nome = clean_var($_POST["m_nome"]);
		$m_apelido = clean_var($_POST["m_apelido"]);
		$m_empresa = clean_var($_POST["m_empresa"]);
		$m_morada = clean_var($_POST["m_morada"]);
		$m_codpos = clean_var($_POST["m_codpos"]);
		$m_pais = clean_var($_POST["m_pais"]);
		$m_telefone = clean_var($_POST["m_telefone"]);
		$m_email = clean_var($_POST["m_email"]);
		$m_newsletter = clean_var($_POST["m_newsletter"]);
		$m_newsletter_t = clean_var($_POST["m_newsletter_t"]);
		
		$m_contribuinte = clean_var($_POST["m_contribuinte"]);

		$m2_nome = clean_var($_POST["m2_nome"]);
		$m2_apelido = clean_var($_POST["m2_apelido"]);
		$m2_empresa = clean_var($_POST["m2_empresa"]);
		$m2_morada = clean_var($_POST["m2_morada"]);
		$m2_codpos = clean_var($_POST["m2_codpos"]);
		$m2_pais = clean_var($_POST["m2_pais"]);
		$m2_telefone = clean_var($_POST["m2_telefone"]);
		$m2_email = clean_var($_POST["m2_email"]);
		$m2_contribuinte = clean_var($_POST["m2_contribuinte"]);
		
		$club_dataini = clean_var($_POST["club_dataini"]);
		$club_datafim = clean_var($_POST["club_datafim"]);
		
		$m_ativo = clean_var($_POST["m_ativo"]);
		
		$m_sexo = clean_var($_POST["m_sexo"]);
		$m_datanascimento = clean_var($_POST["m_datanascimento"]);
		$m_nickname = clean_var($_POST["m_nickname"]);
		// $m_ativo = clean_var($_POST["m_ativo"]);
		$m_phone = clean_var($_POST["m_phone"]);
		$m_carteira = clean_var($_POST["m_carteira"]);
		$m_totalgasto = clean_var($_POST["m_totalgasto"]);
		
		$Grupo_ID = clean_var($_POST["Grupo_ID"]);
		
		$m_linguagem = clean_var($_POST["m_linguagem"]);
		$Afiliado = clean_var($_POST["Afiliado"]);
		$Afiliado_Perc = clean_var($_POST["Afiliado_Perc"]);

		if($_POST["m_password"])
		{			
			$m_password = encripta(clean_var($_POST["m_password"]));
			$sql = 'UPDATE 
							clientes 
						SET							
							Password="'.$m_password.'",
							Nome="'.$m_nome.'",
							Apelido="'.$m_apelido.'",
							Empresa="'.$m_empresa.'",
							Morada="'.$m_morada.'",
							Codigo_Postal="'.$m_codpos.'",
							Pais="'.$m_pais.'",
							Telefone="'.$m_telefone.'",
							Email="'.$m_email.'",
							Newsletter="'.$m_newsletter.'",
							Newsletter_Tipo="'.$m_newsletter_t.'",
							Nif="'.$m_contribuinte.'",
							Data_modify="'.date("Y-m-d").'",
							Nome_ent="'.$m2_nome.'",
							Apelido_ent="'.$m2_apelido.'",
							Empresa_ent="'.$m2_empresa.'",
							Morada_ent="'.$m2_morada.'",
							Codigo_Postal_ent="'.$m2_codpos.'",
							Pais_ent="'.$m2_pais.'",
							Telefone_ent="'.$m2_telefone.'",
							Email_ent="'.$m2_email.'",
							Nif_ent="'.$m2_contribuinte.'",
							Club_data_ini="'.$club_dataini.'",
							Club_data_fim="'.$club_datafim.'",
							Ativo="'.$m_ativo.'",
							Estado="'.$m_ativo.'",
							Sexo="'.$m_sexo.'",
							DataNascimento="'.$m_datanascimento.'",
							Nickname="'.$m_nickname.'",
							img_ext="'.$img_ext.'",
							Phone="'.$m_phone.'",
							Carteira="'.$m_carteira.'",
							TotalGasto="'.$m_totalgasto.'",
							Grupo_ID="'.$Grupo_ID.'",
							Language="'.$m_linguagem.'",
							Afiliado="'.$Afiliado.'",
							Afiliado_Perc="'.$Afiliado_Perc.'"
						WHERE
							ID="'.$id.'"							
					';					
		}
		else
		{
		
			$sql = 'UPDATE 
							clientes 
						SET							
							Nome="'.$m_nome.'",
							Apelido="'.$m_apelido.'",
							Empresa="'.$m_empresa.'",
							Morada="'.$m_morada.'",
							Codigo_Postal="'.$m_codpos.'",
							Pais="'.$m_pais.'",
							Telefone="'.$m_telefone.'",
							Email="'.$m_email.'",
							Newsletter="'.$m_newsletter.'",
							Newsletter_Tipo="'.$m_newsletter_t.'",
							Nif="'.$m_contribuinte.'",
							Data_modify="'.date("Y-m-d").'",
							Nome_ent="'.$m2_nome.'",
							Apelido_ent="'.$m2_apelido.'",
							Empresa_ent="'.$m2_empresa.'",
							Morada_ent="'.$m2_morada.'",
							Codigo_Postal_ent="'.$m2_codpos.'",
							Pais_ent="'.$m2_pais.'",
							Telefone_ent="'.$m2_telefone.'",
							Email_ent="'.$m2_email.'",
							Nif_ent="'.$m2_contribuinte.'",
							Club_data_ini="'.$club_dataini.'",
							Club_data_fim="'.$club_datafim.'",
							Ativo="'.$m_ativo.'",
							Estado="'.$m_ativo.'",
							Sexo="'.$m_sexo.'",
							DataNascimento="'.$m_datanascimento.'",
							Nickname="'.$m_nickname.'",
							img_ext="'.$img_ext.'",
							Phone="'.$m_phone.'",
							Carteira="'.$m_carteira.'",
							TotalGasto="'.$m_totalgasto.'",
							Grupo_ID="'.$Grupo_ID.'",
							Language="'.$m_linguagem.'",
							Afiliado="'.$Afiliado.'",
							Afiliado_Perc="'.$Afiliado_Perc.'"
						WHERE
							ID="'.$id.'"							
					';
					// echo $sql;
		}
		$res=Runquery($db_link,$DB_name,$sql);
		db_closedb_conection($db_link);
		return($res);
	}
}
function SearchRecords($d)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$admin_lang;	
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;
	$d=strtolower(ltrim(rtrim($d)));
	$sql="SELECT distinct ID,
	lower(Nome) as Descricao,length(lower(Nome)) AS len,
	((length(Nome)-length(replace(lower(Nome),'".$d."','')))/length('".$d."'))/(length(lower(Nome))+1-length(replace(lower(Nome),' ','')) ) AS occwds,
	((length(Nome)-length(replace(lower(Nome),'".$d."','')))/length('".$d."')) AS occ
	FROM clientes
	WHERE (lower(Nome) LIKE '%".$d."%') ORDER BY occ DESC,occwds DESC  ";
	$db_res=$rs->db_open($db_link,$DB_name,$sql);
	if(!$db_res) echo "ERRO";
	return $rs;
}

function show_lista_teamsb($id_master=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang,$site_shell_url,$m_http_url_images,$ID;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;$rs2=new DataObj;
	if($id_master) $sql="SELECT teams.*,Texto2,Lang FROM teams INNER JOIN teams_lang ON teams_lang.ID_PAI=teams.ID WHERE Master_user_ID='$id_master' and Visivel=1 and Lang='$site_lang'";
	else $sql="SELECT teams.*,Texto2,Lang FROM teams INNER JOIN teams_lang ON teams_lang.ID_PAI=teams.ID WHERE Visivel=1 and Lang='$site_lang'";
	$rs->db_open($db_link,$DB_name,$sql);
	$c=0;
	if(!$rs->EOF())
	{	
		echo '<table width="100%" border=0 cellpadding="0" cellspacing="0"><tr>';
		while(!$rs->EOF())
		{
			echo '<td width=10></td><td valign=top width=275>';			
			$C=stripslashes($rs->db_data["Team"]);
			$Master_user_ID=stripslashes($rs->db_data["Master_user_ID"]);
			$T2=limpa_editor_lixo(stripslashes($rs->db_data['Texto2']));		
			$sp_id=$rs->db_data['ID'];
			$I1=$rs->db_data['img_ext'];
			$URL_Link=$rs->db_data["URL_Link"];
			$pais=$rs->db_data["Pais"];
			$Game_ID=$rs->db_data["Game_ID"];
			
			
			$sql="SELECT * FROM games WHERE ID=$Game_ID AND Visivel=1";
			$rs2->db_open($db_link,$DB_name,$sql);
			if(!$rs2->EOF())
			{
				$Game_name=stripslashes($rs2->db_data['Name']);
				$game_I1=$rs2->db_data['img_ext'];
				$game_img_file="files/games/".$Game_ID."_1.".$game_I1;
				$game_img_file_peq="files/games/".$Game_ID."_2b.".$game_I1;
				
				// 90 x 90
				if(file_exists($site_shell_url.$game_img_file)) $original =date("Y-m-d H:i:s",filemtime($site_shell_url.$game_img_file)); // data/hora em que foi modificada/criada
				if(file_exists($site_shell_url.$game_img_file_peq)) $peq =date("Y-m-d H:i:s",filemtime($site_shell_url.$game_img_file_peq)); //data/hora em que foi modificada/criada
				if((!file_exists($site_shell_url.$game_img_file_peq) || $peq<$original) && file_exists($site_shell_url.$game_img_file))
				{
					if(redimencionaImagem($site_shell_url,$game_img_file,15,15,$game_img_file_peq))cropImage($site_shell_url.$game_img_file_peq,$site_shell_url.$game_img_file_peq,15,15);
				}
			}
			$rs2->db_close();
	
	
			$img_file="files/teams/".$sp_id."_1.".$I1;
			$img_file_peq="files/teams/".$sp_id."_2.".$I1;
			// 90 x 90
			if(file_exists($site_shell_url.$img_file)) $original =date("Y-m-d H:i:s",filemtime($site_shell_url.$img_file)); // data/hora em que foi modificada/criada
			if(file_exists($site_shell_url.$img_file_peq)) $peq =date("Y-m-d H:i:s",filemtime($site_shell_url.$img_file_peq)); //data/hora em que foi modificada/criada
			if((!file_exists($site_shell_url.$img_file_peq) || $peq<$original) && file_exists($site_shell_url.$img_file))
			{
				if(redimencionaImagem($site_shell_url,$img_file,15,15,$img_file_peq))cropImage($site_shell_url.$img_file_peq,$site_shell_url.$img_file_peq,15,90);
			}
			?>
					<div class="image_border1">
                        <table width="90px" height="100px" cellpadding="0" cellspacing="1" border=0>
                        <tr>
    	                    <td style="text-align:center; background-color:#0e0e0e" valign="middle">
                            	<? if($I1!=""){?><a href="../teams/pagina.php?ID=<?=$sp_id?>"><img class="fade" src="<?=$m_http_url_images.'teams/'.$sp_id.'_2.'.$I1.'?d='.uniqid()?>" alt="" border=0></a><? }else{?>
                                <a href="../teams/pagina.php?ID=<?=$sp_id?>"><img class="fade" src="<?=$site_http_url.'layout/noimage2.png'?>" alt="" border=0></a><? }?>
                            </td>
                        </tr>
                        </table>
					</div>
                    <div class="box_team_area">
						<div class="box_team_name" style="cursor:pointer" onclick="javascript:window.open('../teams/pagina.php?ID=<?=$sp_id?>','_self')"><?
						if($game_I1!="" && file_exists($site_shell_url.'files/games/'.$Game_ID.'_2b.'.$game_I1))echo '<img align="absmiddle" title="'.$Game_name.'" class="fade" src="'.$m_http_url_images.'games/'.$Game_ID.'_2b.'.$game_I1.'?d='.uniqid().'" alt="" border=0>&nbsp;';
						?><?=$C?></div>
                    </div>
					</div>
		 <?
			$rs->db_next();
			$c++;
			echo '</td>';
			if($c==2)
			{
				echo '</tr>';
				$c=0;
			}
			else echo '</td>';
		}
		echo '</table>';
	}
	$rs->db_close();
}
function show_lista_teams2b($id_master=0)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang,$site_shell_url,$m_http_url_images;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;$rs2=new DataObj;
	if(!$id_master) return false;
	
	$sql="Select * from teams_players where ID_Player=$id_master";
	$rs2->db_open($db_link,$DB_name,$sql);
	if(!$rs2->EOF())
	{
		echo '<table width="100%" cellpadding=10 cellspacing=0 border=0><tr><td class="titulo2" align="left">List of teams where he belong:</td></tr></table>';
		while(!$rs2->EOF())
		{
			$team_id=$rs2->db_data["ID_Team"];
			$sql="SELECT teams.*,Texto2,Lang FROM teams INNER JOIN teams_lang ON teams_lang.ID_PAI=teams.ID WHERE teams.ID='$team_id' and Visivel=1 and Lang='$site_lang'";
		
			$rs->db_open($db_link,$DB_name,$sql);
			$c=0;
			if(!$rs->EOF())
			{
				while(!$rs->EOF())
				{
					
					$C=stripslashes($rs->db_data["Team"]);
					$Master_user_ID=stripslashes($rs->db_data["Master_user_ID"]);
					$T2=limpa_editor_lixo(stripslashes($rs->db_data['Texto2']));		
					$sp_id=$rs->db_data['ID'];
					$I1=$rs->db_data['img_ext'];
					$URL_Link=$rs->db_data["URL_Link"];
					$Bloked=$rs2->db_data["Bloked"];
					$img_file="files/teams/".$sp_id."_1.".$I1;
					$img_file_peq="files/teams/".$sp_id."_2.".$I1;
					// 90 x 90
					if(file_exists($site_shell_url.$img_file)) $original =date("Y-m-d H:i:s",filemtime($site_shell_url.$img_file)); // data/hora em que foi modificada/criada
					if(file_exists($site_shell_url.$img_file_peq)) $peq =date("Y-m-d H:i:s",filemtime($site_shell_url.$img_file_peq)); //data/hora em que foi modificada/criada
					if((!file_exists($site_shell_url.$img_file_peq) || $peq<$original) && file_exists($site_shell_url.$img_file))
					{
						if(redimencionaImagem($site_shell_url,$img_file,90,90,$img_file_peq))cropImage($site_shell_url.$img_file_peq,$site_shell_url.$img_file_peq,90,90);
					}					
					?>
                    <div class="image_border1"><?
						if($I1!=""){?>
                        <table width="100px" height="100px" cellpadding="0" cellspacing="5" border=0>
                        <tr>
                        <td style="text-align:center; background-color:#0e0e0e" valign="middle"><a href="../teams/pagina.php?ID=<?=$sp_id?>"><img class="fade" src="<?=$m_http_url_images.'teams/'.$sp_id.'_2.'.$I1.'?d='.uniqid()?>" alt="" border=0></a></td>
                        </tr>
                        </table><? }else{?>
                        <table width="100px" height="100px" cellpadding="0" cellspacing="5" border=0>
                        <tr>
                        <td style="text-align:center; background-color:#0e0e0e" valign="middle"><a href="../teams/pagina.php?ID=<?=$sp_id?>"><img class="fade" src="<?=$site_http_url.'layout/noimage2.png'?>" alt="" border=0></a></td>
                        </tr>
                        </table><? }?>
					</div>
                    <div class="box_team_area">
                        <div class="box_team_name"><?=$C?></div>						
                    </div>
                    <?
					$rs->db_next();
					$c++;
				}
			}
			$rs->db_close();
			$rs2->db_next();
		}
	}
	$rs2->db_close();
}
//Está em conflito esta funcao
function show_paginacao_bk($total,$qtd)
{
	global $from;
	$a=38;
	if($total>$qtd)
	{
		$pageURL=get_uri();
		if(substr_count($pageURL,"&from"))$pageURL=substr($pageURL,0,strpos($pageURL,"&from"));
		if(substr_count($pageURL,"?from")){$pageURL=substr($pageURL,0,strpos($pageURL,"?from"));}
		if(substr_count($pageURL,"?")>0)$op="&";else $op="?";
		$i=0;
		echo '<table width="100%" height="5px" border=0 cellspacing=0 cellpadding=0><tr><td></td></tr></table>
		    <table  border=0 cellspacing=0 cellpadding=2>
			<tr>
				';
		
		
		
		echo "page ";
		while($i<($total/$qtd))
		{
			if($a==$a2)
			{
				echo "</tr><td colspan=\"50\"></td><tr>";
				$a2=0;
			}
			if($from==($i*$qtd)) echo "<td width=\"2\">&nbsp;</td><td class=\"t1\" style=\"text-align:center;background:#2b5779;color:#FFF\">".($i+1)."</td>";
			else echo "<td width=\"2\">&nbsp;</td><td class=\"t1\" onclick=\"window.open('".$pageURL.$op."from=".($i*$qtd)."','_self')\" style=\"text-align:center;background:#c0c0c0;cursor:pointer;text-decoration:underline;color:#000\">".($i+1)."</td>";
			$i++;
			$a2++;
		}
		echo "</tr></table>";
	}
}


function show_encomendas($cli_id)
{
	$path="../../core/";
	global $DB_host,$DB_user,$DB_pass,$DB_name,$key_apagar,$m_resumo,$from;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;$rs2=new DataObj;
	
	$contador+=5;
	if(!$from)$from=0;
	$qtd=30;
	$sql_all="Select * from encomendas where ID_Cliente = $cli_id AND Estado > -1 order BY ID DESC";
	$sql="Select * from encomendas where ID_Cliente = $cli_id AND  Estado > -1 ORDER BY ID DESC limit $from,$qtd";
	$rs->db_open($db_link,$DB_name,$sql_all);
	if(!$rs->EOF())$total=$rs->db_rows;
	$rs->db_close();
	
	$db_res=$rs->db_open($db_link,$DB_name,$sql);
	$i=0;?>
    <table width="100%" border=0 cellspacing=0 cellpadding=0 class="<?=$class?>">
    <tr bgcolor="#6b9bb4">
        <td width="29"></td>
        <td valign="middle" width="150" class="preto">Data Criacao</td>
        <td valign="middle" width="35" class="preto">ID</td>
        <td valign="middle" width="150" class="preto">TotalDocComIva</td>
        <td valign="middle" width="100" class="preto">ID Cliente</td>
        <td class="preto">Contacto</td>
        <td width="100px" align="right" class=preto>Estado</td>
        <td width="10px"> </td>
    </tr>
    </table><?
	while(!$rs->EOF())
	{
		$count++;
		$IDb=$rs->db_data["ID"];
		$Data_Criacao=$rs->db_data["Data_Criacao"];
		$TotalDocSemIva=$rs->db_data["TotalDocComIva"];
		$ID_Cliente=$rs->db_data["ID_Cliente"];
		$Contacto=$rs->db_data["enc_Nome"].' '.$rs->db_data["enc_Apelido"];		
		$Estado=$rs->db_data["Estado"];
		
		if(!$Contacto) $Contacto="N/A";
		
		if(!$Estado)$m_estado="Pendente";
		if($Estado==1)$m_estado="Aceite";
		if($Estado==2)$m_estado="Cancelada";
		if($Estado==3)$m_estado="Pagamento Aceite";
		if($Estado==4)$m_estado="Pagamento Cancelado";
		if($Estado==5)$m_estado="Pagamento Pendente";
		if($Estado==6)$m_estado='Em Expedição';
		if($Estado==7)$m_estado='Concluída';
            
		if($count % 2 != 0)	{$cor="#def2fa";$class="r1";$n="1";}
		else				{$cor="#F6F6F6";$class="r2";$n="2";}
		$i=0;
				
	
		?>
        <table width="100%" border=0 cellspacing=0 cellpadding=0 class="<?=$class?>">
        <tr onMouseOver="this.style.backgroundColor='#DBE7F1'" onMouseOut="this.style.backgroundColor='<?=$cor;?>'">
			<td width="29" align="center"><img src="../images/page.png"></td>
            <td valign="middle" width="150" class="preto"><a title="editar encomenda" class="lista_links" href="../encomendas/pagina.php?ID=<?=$IDb;?>&Dump=<? echo uniqid("");?>"><?=$Data_Criacao;?></a></td>
            <td valign="middle" width="35" class="preto"><?=$IDb;?></td>
            <td valign="middle" width="150" class="preto"><? echo number_format($TotalDocSemIva,2,',','.');?> </td>
            <td valign="middle" width="100" class="preto"><?=$ID_Cliente;?> </td>
            <td class="preto"><?=$Contacto;?> </td>
            <td width="100px" align="right" class=preto><?=$m_estado?> </td>
            <td width="10px"> </td>
		</tr>
		</table><?
		$rs->db_next(); 
		$i++;
	}
	$rs->db_close();
	show_paginacao_bk($total,$qtd);
}
?>