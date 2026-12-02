<?php
	global $admin_id;
	$dados = getDadosAdministrador($admin_id);

	?><link type="text/css" href="dashboard.css" rel="stylesheet"><link type="text/css" href="notify.css" rel="stylesheet"><script type="text/javascript" src="notify.js"></script>
	<script>
	function showStickySuccessToast(new_message, id)
	{
		$().toastmessage('showToast',{
			text     : new_message,
			sticky   : true,
			position : 'top-right',
			type     : 'success',
			closeText: '',
			close    : function(){}
		});
	}
	</script>

	<?php

	global $DB_host,$DB_user,$DB_pass,$DB_name,$admin_id;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;
	$rs2=new DataObj;
	$rs->db_open($db_link,$DB_name,'SELECT max(Data) as Data FROM sync_history');
	$count=0;
	if(!$rs->EOF())$Data=$rs->db_data['Data'];
	$rs->db_close();

	if(isset($dados['Permissoes'][9]) && $dados['Permissoes'][9] == 1)
	{
		?>
		<div class="row">
		<div class="col-md-12">
		<div class="padding">
		<div class="p1"><div class="col-md-8">&nbsp;ÚLTIMAS ENCOMENDAS</div><div class="col-md-4 text-right"></div></div>
		<div class="p2">
		<?php
		
		$files = scandir('data', SCANDIR_SORT_DESCENDING);
		$newest_file = $files[0];
		?>
		<table width="100%" height="300" border="0" cellspacing=0 cellpadding=2>
		<tr>
			<td width="50%" style="background:#FFFFFF;vertical-align:top"><img src="relatorios/graficos2/orders.php" style="width:600px" /></td>
			<td style="background:#FFFFFF;vertical-align:top" align="left">
				
				<b>Acelerador de Pesquisa</b> <?php /* - <font color="#0000ff"><?=date ("F d Y H:i:s.",filemtime('../files/log_import_jp.txt'))?></font> */?><br>
				<div id="carregar2_pesquisa" style="display:none;background:#FFF;padding:4px;color:#0000ff"></div>
				
				<b>Kuantokusta - FICHEIRO</b> - <font color="#0000ff"><?=date ("Y-m-d H:i:s",filemtime('../files/log_kk.txt'))?></font><br><br>
				<b>Sitemap para Google - FICHEIRO</b> - <font color="#0000ff"><?=date ("Y-m-d H:i:s",filemtime('../files/log_sitemap.txt'))?></font><br><br>

			</td>
		</tr>
		</table>

				<script>
			$( document).ready(function()
			{
				loadsexport('pesquisa');
				// loadsexport('jpsacouto');
				// loadsexport('dotbright');
				// loadsexport('macorlux');
				// var tt = setInterval(function(){loadsexport('pesquisa');loadsexport('jpsacouto');loadsexport('dotbright');/* loadsexport('macorlux'); */}, 3000);		
				$('.fancybox_url').live('click', function(){ var href = $(this).attr('href'); $.fancybox({ 'showCloseButton' : false, 'titlePosition' : 'inside', title : true, autoSize : false, modal : false, fitToView : false, topRatio : 0, content : '<iframe width="100%" height="100%" src="'+href+'"></iframe>', width : 754, maxHeight : 600, scrolling : 'no', type : 'html', onComplete: function() {$("#fancybox-wrap").stop().animate({'top':'10px',}, 0); $("#fancybox-wrap").css({'z-index':'9999999999999999',}, 0); } }); return false;}); 
			});
			function loadsexport(tipo)
			{
				$.ajax({
					type: 'GET',
					url: "importadores/logs/verifica.php?file="+tipo,
					dataType: 'html',
					cache: false, 
					success: function(id2)
					{
						idx = id2.split('[split]'); 
						id = idx[0];  

						
						if(id == '1')
						{	
							document.getElementById('carregar2_'+tipo).style.display="block";
							document.getElementById('carregar2_'+tipo).innerHTML = idx[1]; 
						}
						else if(id==0)
						{
							document.getElementById('carregar2_'+tipo).style.display="block";
							document.getElementById('carregar2_'+tipo).innerHTML = idx[1];
						}
					}
				});	
			}
			function callfile()
			{
				$.ajax({type: 'GET',url: "importa/corre.php",dataType: 'html',cache: false, success: function(id){}});
			}
			function remove2()
			{
				if(confirm('Tem a certeza que quer cancelar a importação, os produtos que já foram atualizados não serão repostos?'))
				{							
					$.ajax({type: 'GET',url: "importa/remove.php",dataType: 'html',cache: false, success: function(id){}});											
				}
			}
			</script>

		<?php
		require_once 'encomendas/funcoes.inc.php';
		?>



		<table width="100%" border="0" cellspacing=0 cellpadding=2 class="p1">
		<tr>
			<td width="70" height="30" class="text-center" style="background:#FFFFFF">Nº Enc</td>
			<td width="150" class="text-center" style="background:#FFFFFF">Data</td>
			<td width="60" class="text-center" style="background:#FFFFFF">ID Cliente</td>
			<td class="text-center" style="background:#FFFFFF">Nome</td>
			<td width="150" class="text-center" style="background:#FFFFFF">Tipo Pagamento</td>
			<td width="100" class="text-center" style="background:#FFFFFF">Total</td>
			<td width="150" class="text-center" style="background:#FFFFFF">Estado</td>
			<td width="100"  class="text-center" style="background:#FFFFFF">Tipo</td>
			<td width="90" class="text-center" style="background:#FFFFFF">Email Enviado</td>
		</tr>

		<?php
			show_content_list_tasks();
		?>
		</table>

		</div>
		</div>
		</div>
		</div>

		<table width="100%" height="5px" border=0 cellspacing=0 cellpadding=0><tr><td></td></tr></table>
		<table width="100%" class=p1 border=0 cellspacing=0 cellpadding=0>
		<tr>
		<td width="5px"></td>
		<td align="left" valign="middle" class="t1"><input onClick="window.open('encomendas/list.php','_self')" type=button class="botao" value=" VER TODAS AS ENCOMENDAS "></td>
		</tr>
		</table>
        <br><br>
	<?php
	}
	if(isset($dados['Permissoes'][4]) && $dados['Permissoes'][4] == 1)
	{
	?>
		<br>
		<table width=100% border=0 cellspacing=0>
		<tr>
		<td id="dashboard_ajax">
		<table width=100% border=0 cellspacing=0 cellpadding=2 bgcolor="#ffffff">
		<tr>
		<td valign="top" colspan=2 class="agenda2">
		<table width=100% bgcolor="#FF6600" height=25 border=0 cellspacing=5 cellpadding=2 class="p1">
		<tr>
		<td width="5px"></td>
		<td class=branco><b>MENSAGENS:</b></td>
		<td width=80 class=branco>
		<table cellpadding=0 cellspacing=0 border=0>
		<tr>
		<td>&nbsp;</td>
		</tr>
		</table>
		</td>
		</tr>
		</table>
		<?
		global $DB_host,$DB_user,$DB_pass,$DB_name,$admin_id;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
		$rs=new DataObj;
		$rs2=new DataObj;
		$sql="SELECT * FROM mensagens WHERE (ID_Cliente = '$admin_id' || ID_Cliente=0) and folder = '' and was_read=0 order by ID limit 0,5";
		$hRes=$rs->db_open($db_link,$DB_name,$sql);
		$cor="#def2fa";$class="r1";$n="1";
		$count=0;
		if(!$rs->EOF())
		{
		while(!$rs->EOF())
		{
		$count++;
		if($count % 2 != 0)	{$cor="#def2fa";$class="r1";$n="1";}
		else				{$cor="#F6F6F6";$class="r2";$n="2";}
		$m_nome="";
		$sql="SELECT * FROM logins where ID=".$rs->db_data["ID_From"];
		$hRes=$rs2->db_open($db_link,$DB_name,$sql);
		if(!$rs2->EOF()) $m_nome=$rs2->db_data["Nome"];
		else  $m_nome='website';
		$rs2->db_close();
		if(strlen($m_nome) > 100)$m_nome=substr($m_nome,0,100)."...";
		echo '<table class="'.$class.'" width=100%><tr><td width=29 class="agenda2">&nbsp;</td><td height=20 class="agenda2"><a class=preto href="messages/index.php?frame=viewmsg.php?mail_id='.$rs->db_data["ID"].'">O utilizador <b>'.$m_nome.'</b> enviou-lhe a seguinte mensagem: <b>'.$rs->db_data["Assunto"].'</b></a></td></tr></table>';

		if($rs->db_data["was_read"]==0){ echo '<script>showStickySuccessToast("<b>'.$m_nome.'</b> enviou-lhe uma nova mensagem:<br />'.htmlentities($rs->db_data["Assunto"]).'<br /><a class=branco2 href=\"messages/index.php?frame=viewmsg.php?mail_id='.$rs->db_data["ID"].'\">LER MENSAGEM</a>") </script>';}

		$rs->db_next();
		}
		$rs->db_close();
		}
		else echo '<table  class="'.$class.'" width=100%><tr><td height=100 class="agenda2" align=center>Sem mensagens!</td></tr></table>';?>
		</table>
		</td>
		</tr></table>

		<table width="100%" height="5px" border=0 cellspacing=0 cellpadding=0><tr><td></td></tr></table>
		<table width="100%" class=p1 border=0 cellspacing=0 cellpadding=0>
		<tr>
			<td width="5px"></td>
			<td align="left" valign="middle" class="t1"><input onClick="window.open('messages/index.php','_self')" type=button class="botao" value=" VER TODAS AS MENSAGENS "></td>
		</tr>
		</table>
	<br><br><?php
	}