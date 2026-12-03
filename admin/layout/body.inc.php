<?
global $admin_id,$admin_user,$site_http_url,$ss_id;
$mens = Bottom_count_msgs("",$ss_id);

if($GLOBALS['admin_lang'] == 'en') $txt_lingua_on = 'A trabalhar na língua Inglês';
elseif($GLOBALS['admin_lang'] == 'es') $txt_lingua_on = 'A trabalhar na língua Espanhol';
elseif($GLOBALS['admin_lang'] == 'fr') $txt_lingua_on = 'A trabalhar na língua Francês';
else $txt_lingua_on = 'A trabalhar na língua Português';

global $admin_id;
$dados = getDadosAdministrador($admin_id);

echo comprime('<div class="topo">');
echo comprime('<div class="admint1">');
echo comprime('<div class="bemvindo"><br>&nbsp;&nbsp;'.write_lang('key_bem_vindo','Bem Vindo').' '.$admin_user.'&nbsp;</div>');
echo comprime('<div class="logout">');

if(isset($dados['Permissoes'][8]) && $dados['Permissoes'][8]==1){ echo comprime('<div class="pesquisa_rapida">'); echo comprime(pesquisa_rapida()); echo comprime('</div>');}
if(isset($dados['Permissoes'][7]) && $dados['Permissoes'][7]==1){ echo comprime('<div class="linguas">'); echo comprime(edit_chose_lang()); echo comprime('</div>');}
if(isset($dados['Permissoes'][6]) && $dados['Permissoes'][6]==1) echo comprime('<a class="navlink" title="configurar moeda" href="'.$site_http_url.'admin/currency/list.php"><img src="'.$site_http_url.'admin/layout/currency.png" border=0></a>');
if(isset($dados['Permissoes'][5]) && $dados['Permissoes'][5]==1) echo comprime('<a class="navlink" title="'.write_lang('key_ver_estatiticas','Ver Estatísticas').'" href="'.$site_http_url.'admin/stats/produtos.php"><img src="'.$site_http_url.'admin/layout/stats.png" border=0 /></a>');
if(isset($dados['Permissoes'][3]) && $dados['Permissoes'][3]==1) echo comprime('<a class="navlink" title="'.write_lang('key_definicoes_plataforma','Definições da Plataforma').'" href="'.$site_http_url.'admin/modulos_config_site/pagina.php"><img src="'.$site_http_url.'admin/layout/settings1.png" border=0 /></a>');
if(isset($dados['Permissoes'][4]) && $dados['Permissoes'][4]==1) echo comprime('<a class="navlink" title="'.write_lang('key_mensagens_internas','Mensagens Internas').'" href="'.$site_http_url.'admin/messages/index.php"><img src="'.$site_http_url.'admin/layout/messages.png" border=0 /></a>');
if(isset($dados['Permissoes'][1]) && $dados['Permissoes'][1]==1) echo comprime('<a class="navlink" title="'.write_lang('key_lista_de_utilizadores','Lista de Utilizadores').'" href="'.$site_http_url.'admin/users/list.php"><img src="'.$site_http_url.'admin/layout/perfil.png" border=0 /></a>');
echo comprime('<a class="navlink" title="'.write_lang('key_logout','Logout').'" href="'.$site_http_url.'admin/logout.php"><img src="'.$site_http_url.'admin/layout/logout.png" border=0 /></a>');
if(isset($dados['Permissoes'][4]) && $dados['Permissoes'][4]==1) if($mens) echo comprime('<div style="position:relative; text-align:left"><div style="position:absolute; top:-40px; left:420px; width:16px; height:14px; border:1px solid red; background-color:#333">'.$mens.'</div></div>');
echo comprime('</div></div></div>');



function Bottom_count_msgs($folder,$user_id)
{
	global $DB_host,$DB_user,$DB_pass,$DB_name,$admin_lang,$admin_id;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new DataObj;
    $total=0;
	$sql="SELECT count(*) as total FROM mensagens WHERE ID_Cliente =$admin_id AND was_read=0 ";
	$hRes=$rs->db_open($db_link,$DB_name,$sql);
	if(!$hRes)	echo db_error($db_link);
	else $total=$rs->db_data["total"];
	$rs->db_close();
	return $total;
}?>