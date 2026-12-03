<?php
    require_once('settings.inc.php');
    require_once('../../layout/header.inc.php'); 
    require_once('../../layout/body.inc.php');
?>
<table class="t3" align="center" border="0" cellpadding="0" cellspacing="0">
    <tr>
        <td valign="top" align="left"><?php require_once('../../layout/menus.inc.php'); ?>
            <table class="p1" width="100%" border="0" cellspacing="0" cellpadding="0">
                <tr><td style="color:#FFF" align="center"><h3>Importa&ccedil;&atilde;o de produtos MACORLUX</h3></td></tr>
            </table>
            <form name="form1" method="post" action="import_trata.php" enctype="multipart/form-data">
                <table width="100%" border="0" cellpadding="0" cellspacing="0"  style="background-color:#FFF">
				<tr><td style="background-color:#FFF" colspan="2" height="25" align="center"><br>
				<b><div id="carregar" style="padding:10px 0;">Existe um ficheiro na pasta: files/importar/<?php echo (file_exists($path.'files/importar/json_sync_'.date('Ymd').'_'.$id_revendedor.'.txt') ? 'json_sync_'.date('Ymd').'_'.$id_revendedor.'.txt' : (file_exists($path.'files/importar/json_sync_'.date('Ymd').'_'.$id_revendedor.'.txt') ? 'json_sync_'.date('Ymd').'_'.$id_revendedor.'.txt': ''));?><br><br><input type="button" name="atualizar" id="atualizar" value="Atualizar Base Dados" onclick="callfile();return false;" class="botao" /></div>
				<div id="carregar2" style="display:none"><div></div><img src="loading.gif" border="0" style="vertical-align: middle;" /> a importar...<br><br><a href="#" onclick="cancelfile();return false;">Cancelar</a><br><br></div></b>
				<div id="carregar3" style="display:none"><div>Nada para importar <input type="button" name="atualizar" id="atualizar" value="Atualizar Base Dados" onclick="callfile();return false;" class="botao" /></div><br></div></b>
				</td></tr>

                    
                </table>
            </form>
            <table class="p1" width="100%" border="0" cellspacing="0" cellpadding="0">
                <tr><td style="color:#FFF" align="center">&nbsp;</td></tr>
            </table>
        </td>     
    </tr>
</table>
<?php 
?>
<script>
$( document).ready(function() 
{
	// $.ajax({type: 'GET',url: "verifica.php",dataType: 'html',cache: false, success: function(id){if(id=='-1'){document.getElementById('carregar').style.display="block";document.getElementById('carregar2').style.display="none";}else if(id==0){document.getElementById('carregar').style.display="none";document.getElementById('carregar2').style.display="none";}else{ if(Number(id) > Number($('#mypercold').val(id))){ $('#mypercold').val(Number(id));};document.getElementById('carregar').style.display="none"; document.getElementById('carregar2').style.display="block";}}	});
	$.ajax({type: 'GET',url: "verifica.php",dataType: 'html',cache: false, success: function(id){if(id=='-1'){document.getElementById('carregar').style.display="block";document.getElementById('carregar2').style.display="none";}else if(id==0){document.getElementById('carregar').style.display="none";document.getElementById('carregar2').style.display="none";}else{ if(id == 'ON'){};document.getElementById('carregar').style.display="none"; document.getElementById('carregar2').style.display="block";}}	});
	var tt = setInterval(function() 
	{
		// $.ajax({type: 'GET',url: "verifica.php",dataType: 'html',cache: false, success: function(id){if(id=='-1'){document.getElementById('carregar').style.display="block";document.getElementById('carregar2').style.display="none";}else if(id==0){document.getElementById('carregar').style.display="none";document.getElementById('carregar2').style.display="none";}else{ if(Number(id) > Number($('#mypercold').val(id))){ $('#mypercold').val(Number(id));};document.getElementById('carregar').style.display="none"; document.getElementById('carregar2').style.display="block";}}	});
		$.ajax({type: 'GET',url: "verifica.php",dataType: 'html',cache: false, success: function(id){if(id=='-1'){document.getElementById('carregar').style.display="block";document.getElementById('carregar2').style.display="none";}else if(id==0){document.getElementById('carregar').style.display="none";document.getElementById('carregar2').style.display="none";}else{if(id == 'ON'){};document.getElementById('carregar').style.display="none"; document.getElementById('carregar2').style.display="block";}}	});
		
		if(document.getElementById('carregar').style.display == 'none' && document.getElementById('carregar2').style.display == 'none')
		{
			document.getElementById('carregar3').style.display = 'block';
		}
		else
		{
			document.getElementById('carregar3').style.display = 'none';
		}
	},
	2000);
});
function callfile()
{
	$.ajax({type: 'GET',url: "utils/run.php",dataType: 'html',cache: false, success: function(id){}});
	document.getElementById('carregar').style.display="none";
	document.getElementById('carregar2').style.display="block";
	document.getElementById('carregar3').style.display="none";
}
function cancelfile()
{
	$.ajax({type: 'GET',url: "utils/cancel.php",dataType: 'html',cache: false, success: function(id){}});
	// document.getElementById('carregar').style.display="none";
	// document.getElementById('carregar2').style.display="block";
}
</script>
<?php require_once('../../layout/bottom.inc.php');?>