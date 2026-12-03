<table width="100%" cellpadding="0" cellspacing="0" border="0">
	<tr><td colspan="2">&nbsp;</td></tr>
	<tr>						
		<td align="left">Ativo:</td>
		<td align="left">
			<label class="label_check" for="ATIVO"><input type="checkbox" name="ATIVO" id="ATIVO" value="1" <?php if($ATIVO==1){ echo 'checked="checked"';} ?> /></label> 
		</td>						
	</tr>				
	<tr><td style="border-bottom:#c0c0c0 1px solid" colspan="2">&nbsp;</td></tr>
	<tr><td colspan="2">&nbsp;</td></tr>
	<tr>						
		<td width="130" align="left">Designação:</td>
		<td align="left"><input class="box" type="text" name="DESIGNACAO" id="DESIGNACAO" value="<?php echo $DESIGNACAO;?>" class="new_input" /></td>						
	</tr>	
	<tr><td style="border-bottom:#c0c0c0 1px solid" colspan="2">&nbsp;</td></tr>
</table>
<table width="100%" cellpadding="0" cellspacing="0" border="0">
	<tr><td colspan="2">&nbsp;</td></tr>
	<tr>						
		<td align="left" width="150">Tipo Margem:</td>
		<td align="left">
			<table cellpadding="0" cellspacing="0" border="0">
			<tr>
				<td align="left" width="180">
					<label class="label_radio" for="MARGEMVALOR" style="width:150px"><input type="radio" name="TIPOMARGEM" id="MARGEMVALOR" value="1" <?php if($TIPOMARGEM==1 || !$TIPOMARGEM){ echo 'checked="checked"';} ?> />Valor </label>
					<div class="clearboth"></div>
					<label class="label_radio" for="MARGEMPERCENTAGEM" style="width:150px"><input type="radio" name="TIPOMARGEM" id="MARGEMPERCENTAGEM" value="2" <?php if($TIPOMARGEM==2){ echo 'checked="checked"';} ?> />Percentagem</label>
				</td>
				<td align="right" align="left" width="44">&nbsp;</td>
				<td><input type="text" name="VALOR" id="VALOR" class="box" value="<?php echo $VALOR?>" style="width:120px" /></td>
			</tr>
			</table>
		</td>				
	</tr>
	<tr><td style="border-bottom:#c0c0c0 1px solid" colspan="2">&nbsp;</td></tr>
	<tr><td colspan="2">&nbsp;</td></tr>
</table>