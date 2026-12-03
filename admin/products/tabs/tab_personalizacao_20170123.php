<?php

global $DB_host,$DB_user,$DB_pass,$DB_name;	
$db_link = db_opendb_conection($DB_host,$DB_user,$DB_pass);
$dados = new DataObj;$dados2 = new DataObj;
?>
<table width="100%" border="0" cellpadding="10" cellspacing="0" bgcolor="#F6F6F6" class="border1">
<tr> 
<td valign="top" align="right">
<a href="../sa_personalizacao/pagina.php?bloco_id=0" target="_blank" class="preto" style="font-weight:bold;font-size:13px">+ Inserir Personalização</a>
</td>
</tr>
</table>
<table width="100%" border="0" cellpadding="10" cellspacing="0" bgcolor="#F6F6F6" class="border1">
<tr> 
<td valign="top">


<?php

$sql = '
		SELECT 
			pa.bloco_id, pa.bloco_tipo, pal.bloco_titulo, pp.bloco_id as ppbl
		FROM 
			personalizacao pa
			INNER JOIN personalizacao_lang pal ON pal.bloco_id=pa.bloco_id
			LEFT JOIN products_personalizacao pp ON pp.bloco_id = pa.bloco_id
		WHERE
			pal.bloco_lang="'.$GLOBALS['admin_lang'].'"
			AND pa.bloco_id_pai="0"
		GROUP BY
			pa.bloco_id
		ORDER BY 
			pp.ordem, pa.bloco_ordem,pp.ordem,pa.bloco_id
		';
$dados->db_open($db_link,$DB_name,$sql);
if(!$dados->EOF())
{
	$sel_obr =  get_personalizacao_prod($_GET['ID']);
	$sel_obr2 =  get_personalizacao_prod2($_GET['ID']);
	
	?><table border="0" cellpadding="2" cellspacing="0"><?php
	?>		
			<tr>
			<td class="preto" style="font-weight:bold;font-size:13px;border-bottom:#c0c0c0 1px solid">Ordem</td>
			<td class="preto" style="font-weight:bold;font-size:13px;border-bottom:#c0c0c0 1px solid">Campo</td>			
			<td class="preto" style="font-weight:bold;font-size:13px;border-bottom:#c0c0c0 1px solid" align="left" colspan="2">Ativar Campo</td>
			</tr>
			<tr><td class="preto" colspan="4">&nbsp;</td></tr>
		<?php
	while(!$dados->EOF())
	{
		$info = get_personalizacao($_GET['ID'], $dados->db_data['bloco_id'], 0);
		
		?>		
			<tr>
			<td class="preto" style="font-weight:bold;font-size:13px;width:70px" ><input type="text" name="ordem_<?php echo $dados->db_data['bloco_id']; ?>" value="<?php echo $info['ordem']?>" class="box" style="width:50px" /></td>
			<td class="preto" style="font-weight:bold;font-size:13px;width:220px"><?php echo $dados->db_data['bloco_id']; ?> - <?php echo $dados->db_data['bloco_titulo'].'<br> <span style="font-size:11px"></span>'; ?></td>
			
			<td class="preto" align="left" colspan="2">
			<input type="checkbox" name="personalizacao[]" id="sel<?php echo $dados->db_data['bloco_id']; ?>" <?php if(isset($info) && is_array($info) && $dados->db_data['bloco_id']==$info['bloco_id']){ echo 'checked="checked"';}?> value="<?php echo $dados->db_data['bloco_id']; ?>" />
			</td>
			
			</tr>
		<?php
			$sql = '
					SELECT 
						pa.bloco_id,  pa.bloco_preco, pal.bloco_titulo
					FROM 
						personalizacao pa
						INNER JOIN personalizacao_lang pal ON pal.bloco_id=pa.bloco_id
					WHERE
						pal.bloco_lang="'.$GLOBALS['admin_lang'].'"
						AND pa.bloco_id_pai="'.$dados->db_data['bloco_id'].'"
					ORDER by 
						bloco_ordem
					';
			$dados2->db_open($db_link,$DB_name,$sql);
			if(!$dados2->EOF())
			{
				$i=0;
				while(!$dados2->EOF())
				{
					$info2 = get_personalizacao($_GET['ID'], $dados->db_data['bloco_id'], $dados2->db_data['bloco_id']);
					if($i==0){ ?><tr><td class="preto" colspan="4">&nbsp;</td></tr><?php }
					?>		
						
						<tr>
						<td class="preto">&nbsp;</td>
						<td class="preto">&nbsp;</td>
						<td class="preto" align="left">
						<input type="checkbox" onclick="$('#sel<?php echo $dados->db_data['bloco_id']; ?>').attr('checked','checked');" name="personalizacao[]" <?php if(isset($info2) && is_array($info2) && $dados->db_data['bloco_id'].'_'.$dados2->db_data['bloco_id']==$info2['bloco_id'].'_'.$info2['bloco_id_filho']){ echo 'checked="checked"';}?> value="<?php echo $dados->db_data['bloco_id'].'_'.$dados2->db_data['bloco_id']; ?>" />
						</td><td class="preto" style="font-weight:bold;font-size:12px"><?php echo $dados2->db_data['bloco_id']; ?> - <?php echo $dados2->db_data['bloco_titulo'].(isset($dados2->db_data['bloco_preco']) && $dados2->db_data['bloco_preco'] > 0 ? '('.numberformat($dados2->db_data['bloco_preco']).')' : ''); ?></td>						
						</tr>
						
					<?php
					$i++;
					$dados2->db_next();
				}
				
			}
			$dados2->db_close();
		
		$dados->db_next();?><tr><td class="preto" colspan="10" style="border-bottom:#000 1px solid">&nbsp;</td></tr><tr><td class="preto" colspan="4">&nbsp;</td></tr><?php
	}
	?></table><?php
}
$dados->db_close();

?>
</td>
</tr>
</table>
