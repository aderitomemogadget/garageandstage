<table width="100%" cellpadding="0" cellspacing="0" border="0"><input type="hidden" name="bloco_lang" id="bloco_lang" class="box" value="<?php echo $GLOBALS['admin_lang']?>" style="width:50px"/>
<tr><td colspan="2">&nbsp;</td></tr>
<tr>						
<td align="left">Ordenar por Default:</td>
<td align="left">
<select name="ordenar_por" id="ordenar_por" class="chzn-select" style="width:250px">
<option value="-1" <?php echo ($ordenar_por == -1 ? 'selected="selected"' : ''); ?>>Relevancia</option>
<option value="0" <?php echo ($ordenar_por == 0 ? 'selected="selected"' : ''); ?>>A..Z</option>
<option value="1" <?php echo ($ordenar_por == 1 ? 'selected="selected"' : ''); ?>>Z..A</option>
<option value="2" <?php echo ($ordenar_por == 2 ? 'selected="selected"' : ''); ?>>Mais Barato</option>
<option value="3" <?php echo ($ordenar_por == 3 ? 'selected="selected"' : ''); ?>>Mais Caro</option>					
</select>
</td>
</tr>

<tr><td style="border-bottom:#c0c0c0 1px solid" colspan="2">&nbsp;</td></tr>
<tr><td colspan="2">&nbsp;</td></tr>
<tr>						
<td align="left">IVA Default:</td>
<td align="left">
<input type="text" name="iva_default" id="iva_default" class="box" value="<?php echo $iva_default; ?>" style="width:100px" />
</td>
</tr>

<tr><td style="border-bottom:#c0c0c0 1px solid" colspan="2">&nbsp;</td></tr>
<tr><td colspan="2">&nbsp;</td></tr>
<tr>						
<td align="left" style="vertical-align:top">Notificação Encomendas:<br><br><span style="font-size:11px">Nota: Emails separados com virgula(,)</span></td>
<td align="left">
<textarea name="emails_encomenda" id="emails_encomenda" class="box" style="height:100px"><?php echo $emails_encomenda; ?></textarea>
</td>
</tr>
</table>