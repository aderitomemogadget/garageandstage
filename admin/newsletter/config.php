<?
	include "settings.inc.php";
	$linguas_arr = explode(",",$linguas);
	$linguas_desc_arr = explode(",",$linguas_desc);
	//if($task=="apagar"){$task_button = "Apagar este Registo"; $task_form = "apaga";}
	//elseif ($task == "copiar")	{$task_button = "Copiar"; $task_form = "copia";}
	
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link = db_opendb_conection($DB_host,$DB_user,$DB_pass);
	//if($ID!=0)
	//{
	$config= new DataObj;	
	$sql_config="select * from nl_config where ID=1";
	$hRes_config= $config->db_open($db_link,$DB_name,$sql_config);
	if(!$config->EOF())
	{
		$ID=$config->db_data["ID"];
		$cabecalho=$config->db_data["cabecalho"];
		$SMTP=$config->db_data["SMTP"];
		$SMTP_Email=$config->db_data["SMTP_Email"];
		$SMTP_login=$config->db_data["SMTP_login"];
		$SMTP_pass=$config->db_data["SMTP_pass"];
		$emails_vez=$config->db_data["emails_vez"];
		
		$EmailToReply=$config->db_data["EmailToReply"];
		$cabecalhoToReply=$config->db_data["cabecalhoToReply"];
		
		$task_button = "Actualizar configurações";
	}
	else{$task_button = "Inserir configurações";}
	$config->db_close();
	
	include "../layout/header.inc.php";	
	include "../layout/body.inc.php";
?>
<table class="t3" align="center" border=0 cellpadding=0 cellspacing=0>
            <tr>
                <td valign="top"><? include "../layout/menus.inc.php"; ?>
<form name="form" method="post" action="config_trata.php?dump=<?=uniqID("")?>" enctype="multipart/form-data">
<input type="hidden" name="slashes" value="'">
<input type="hidden" name="ID" value="<?=$ID?>">
<? echo 'ID: '.$ID.'<br/>';?>
<table class="new_quadros" width="100%" border="0" cellspacing="0" cellpadding="0">
<tr>
    <td width="3" height="10"></td>
    <td width="138" align="left" valign="top"></td>
    <td align="left" valign="top" width="578"></td>
    <td width="6"></td>
</tr>
<tr>
    <td height="25" width="3">&nbsp;</td>
    <td class="preto" align="left" valign="top" width="138">Nome interno:</td>
    <td align="left" valign="top" width="578"> <input name="cabecalho" style="WIDTH: 100%; HEIGHT: 20px" maxlength="255" value="<?=$cabecalho;?>"></td>
    <td width="6">&nbsp;</td>
</tr>
<tr>
    <td height="25" width="3">&nbsp;</td>
    <td class="preto" align="left" valign="top" width="138">SMTP server:</td>
    <td align="left" valign="top" width="578"> <input name="SMTP" style="WIDTH: 100%; HEIGHT: 20px" maxlength="255" value="<?=$SMTP;?>"></td>
    <td width="6">&nbsp;</td>
</tr>
<tr>
    <td height="25" width="3">&nbsp;</td>
    <td class="preto" align="left" valign="top" width="138">SMTP Email:</td>
    <td align="left" valign="top" width="578"> <input name="SMTP_Email" style="WIDTH: 100%; HEIGHT: 20px" maxlength="255" value="<?=$SMTP_Email;?>"></td>
    <td width="6">&nbsp;</td>
</tr>

<tr>
    <td height="25" width="3">&nbsp;</td>
    <td class="preto" align="left" valign="top" width="138">SMTP login:</td>
    <td align="left" valign="top" width="578"> <input name="SMTP_login" style="WIDTH: 100%; HEIGHT: 20px" maxlength="255" value="<?=$SMTP_login;?>"></td>
    <td width="6">&nbsp;</td>
</tr>
<tr>
    <td height="25" width="3">&nbsp;</td>
    <td class="preto" align="left" valign="top" width="138">SMTP pass:</td>
    <td align="left" valign="top" width="578"> <input name="SMTP_pass" style="WIDTH: 100%; HEIGHT: 20px" maxlength="255" value="<?=$SMTP_pass;?>"></td>
    <td width="6">&nbsp;</td>
</tr>
<tr>
    <td height="25" width="3">&nbsp;</td>
    <td class="preto" align="left" valign="top" width="138">Emails de cada vez:</td>
    <td align="left" valign="top" width="578"> <input name="emails_vez" style="WIDTH: 100%; HEIGHT: 20px" maxlength="255" value="<?=$emails_vez;?>"></td>
    <td width="6">&nbsp;</td>
</tr>
<tr>
    <td height="25" width="3">&nbsp;</td>
    <td class="preto" align="left" valign="top" width="138">Enviar e-mail para responder:</td>
    <td align="left" valign="top" width="578"> <input name="EmailToReply" style="WIDTH: 100%; HEIGHT: 20px" maxlength="255" value="<?=$EmailToReply;?>"></td>
    <td width="6">&nbsp;</td>
</tr>
<tr>
    <td height="25" width="3">&nbsp;</td>
    <td class="preto" align="left" valign="top" width="138">Cabeçalho para responder:</td>
    <td align="left" valign="top" width="578"> <input name="cabecalhoToReply" style="WIDTH: 100%; HEIGHT: 20px" maxlength="255" value="<?=$cabecalhoToReply;?>"></td>
    <td width="6">&nbsp;</td>
</tr>
</table>

<table width="100%" height="5px" border=0 cellspacing=0 cellpadding=0><tr><td></td></tr></table>
    <table width="100%" class=p1 border=0 cellspacing=0 cellpadding=0>
    <tr>
    	<td width="5px"></td>
    	<td align="left" valign="middle" class="t1">
			<input class="botao" type="submit" name="Submit" value="<?=$task_button?>">
            &nbsp;
            <input class="botao" type="button" name="cancelar" value=" Cancelar " onMouseUp="window.open('list.php','_self')">
		</td>
     </tr>
	</table>
	<img src="../images/bsh.png" width="890px">
</form>

</td>
<td width="10"></td>
<td valign="top"><? show_fast_tools();?></td>
</tr>
</table>
<? 	include "../layout/bottom.inc.php";?>