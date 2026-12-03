<table width="100%" border=0 cellpadding="10" cellspacing=0 bgcolor="F6F6F6" class="border1">
    <tr>
        <td>Selecione uma Categoria:</td>
    </tr>
    <tr>
        <td class="preto"><img src="ok.png" width="20" height="20" align="absmiddle" /><?php echo write_lang('key_activar_produto', 'Activar Produto') ?>:</td>
        <td class="preto"  colspan="2"> <input type=checkbox name=aproved value=1 <?php if ($aproved) echo "checked"; ?>>&nbsp;<?php echo write_lang('key_sim', 'Sim') ?></td>
    </tr>

</table>