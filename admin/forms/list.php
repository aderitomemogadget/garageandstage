<? 
	include "settings.inc.php";
	$TableName="form_fields";
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$fields=mysql_list_fields($DB_name,$TableName,$db_link);
	$columns=mysql_num_fields($fields);
	for($i=0;$i < $columns;$i++){$field_array[]=mysql_field_name($fields,$i);}
	if(!in_array('img_ext',$field_array))$res=Runquery($db_link,$DB_name,'ALTER TABLE '.$TableName.' ADD img_ext varchar(6) NOT NULL ');
	if(!in_array('alinhar_botao',$field_array))$res=Runquery($db_link,$DB_name,'ALTER TABLE '.$TableName.' ADD alinhar_botao varchar(6) NOT NULL ');
	if(!in_array('dentro',$field_array))$res=Runquery($db_link,$DB_name,'ALTER TABLE '.$TableName.' ADD dentro tinyint(1) NOT NULL ');
	if(!in_array('linhas',$field_array))$res=Runquery($db_link,$DB_name,'ALTER TABLE '.$TableName.' ADD linhas varchar(254) NOT NULL ');
	if(!in_array('altura',$field_array))$res=Runquery($db_link,$DB_name,'ALTER TABLE '.$TableName.' ADD altura varchar(254) NOT NULL ');

	include "../layout/header.inc.php";	
	include "../layout/body.inc.php";
?>
<table  border=0 cellpadding=0 cellspacing=0 align="center">
<tr>
	<td valign="top" align="left"><? 
		include "../layout/menus.inc.php";
		show_page_tools(filter);
		show_content_list();?>
	</td>
	<td width="10px">&nbsp;</td>
	<td valign="top"><? show_fast_tools();?></td>
</tr>
</table>
<? 	include "../layout/bottom.inc.php";?>