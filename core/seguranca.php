<?php
if(isset($_SERVER['SCRIPT_FILENAME']) && $_SERVER['SCRIPT_FILENAME'] == __FILE__ ) exit();
if(strpos($_SERVER['SCRIPT_NAME'], '/admin/') === false)
{
	global $site_http_url;
	function strip_utf($string)
	{
	   preg_match_all('/%u([[:alnum:]]{4})/', $string, $a);
	   foreach ($a[1] as $uniord){$string=str_replace('%u'.$uniord, '',  $string);}
	   return $string;
	}
	foreach($_REQUEST as $key=>$val)
	{
		if($val && is_string($val))
		{
			if(!preg_match('/^[-_a-zA-Z0-9]+$/', $key))
			{
				echo 'erro1';
				echo '<meta http-equiv="refresh" content="0;url='.$site_http_url.'">';
				die('');
			}
			$myval=preg_replace('#<script[^>]*>.*?</script>#is', '', $val);
			$myval=strip_tags($myval);
			$myval=preg_replace('#\s*<(/?\w+)\s+(?:on\w+\s*=\s*(["\'\s])?.+? \(\1?.+?\1?\);?\1?|style=["\'].+?["\'])\s*>#is', '<${1}>',$myval);
			$myval=str_replace("<", "&lt;", $myval);
			$myval=str_replace(">", "&gt;", $myval);
			$myval=strip_utf($myval);
			$myval=str_replace(array("003C","003c"), "&lt;", $myval);
			$myval=str_replace(array("003E","003e"), "&gt;", $myval);
			$_REQUEST[$key]=$myval;
		}
	}
	foreach($_POST as $key=>$val)
	{
		if($val && is_string($val))
		{
			$myval=preg_replace('#<script[^>]*>.*?</script>#is', '', $val);
			if($myval)
			{
				$myval=strip_tags($myval);
				$myval=preg_replace('#\s*<(/?\w+)\s+(?:on\w+\s*=\s*(["\'\s])?.+? \(\1?.+?\1?\);?\1?|style=["\'].+?["\'])\s*>#is', '<${1}>',$myval);
				$myval=str_replace("<", "&lt;", $myval);
				$myval=str_replace(">", "&gt;", $myval);
				$myval=strip_utf($myval);
				$myval=str_replace(array("003C","003c"), "&lt;", $myval);
				$myval=str_replace(array("003E","003e"), "&gt;", $myval);
			}
			$_POST[$key]=$myval;
		}
	}
	foreach($_GET as $key=>$val)
	{
		if($val && is_string($val))
		{
			$myval=preg_replace('#<script[^>]*>.*?</script>#is', '', $val);
			$myval=strip_tags($myval,'');
			$myval=preg_replace('#\s*<(/?\w+)\s+(?:on\w+\s*=\s*(["\'\s])?.+? \(\1?.+?\1?\);?\1?|style=["\'].+?["\'])\s*>#is', '<${1}>',$myval);
			$myval=str_replace("<", "&lt;", $myval);
			$myval=str_replace(">", "&gt;", $myval);
			$myval=strip_utf($myval);
			$myval=str_replace(array("003C","003c"), "&lt;", $myval);
			$myval=str_replace(array("003E","003e"), "&gt;", $myval);
			$_GET[$key]=$myval;
		}
	}
}
function copia_segura($image, $dest)
{
	//Vamos verificar qual o tipo de ficheiro:
	$original_extension=pathinfo($dest, PATHINFO_EXTENSION);
	$dest2=str_replace('.'.$original_extension, '', $dest);
	if($original_extension == 'jpg'){ return copy($image, $dest2.'.jpg'); }
	if($original_extension == 'JPG'){ return copy($image, $dest2.'.JPG'); }
	if($original_extension == 'png'){ return copy($image, $dest2.'.png'); }
	if($original_extension == 'PNG'){ return copy($image, $dest2.'.PNG'); }
	if($original_extension == 'gif'){ return copy($image, $dest2.'.gif'); }
	if($original_extension == 'GIF'){ return copy($image, $dest2.'.GIF'); }
	if($original_extension == 'pdf'){ return copy($image, $dest2.'.pdf'); }
	if($original_extension == 'PDF'){ return copy($image, $dest2.'.PDF'); }
	if($original_extension == 'doc'){ return copy($image, $dest2.'.doc'); }
	if($original_extension == 'DOC'){ return copy($image, $dest2.'.DOC'); }
	if($original_extension == 'docx'){ return copy($image, $dest2.'.docx'); }
	if($original_extension == 'DOCX'){ return copy($image, $dest2.'.DOCX'); }
	if($original_extension == 'csv'){ return copy($image, $dest2.'.csv'); }
	if($original_extension == 'CSV'){ return copy($image, $dest2.'.CSV'); }
	if($original_extension == 'txt'){ return copy($image, $dest2.'.txt'); }
	if($original_extension == 'TXT'){ return copy($image, $dest2.'.TXT'); }
	if($original_extension == 'xml'){ return copy($image, $dest2.'.xml'); }
	if($original_extension == 'XML'){ return copy($image, $dest2.'.XML'); }
	if($original_extension == 'xls'){ return copy($image, $dest2.'.xls'); }
	if($original_extension == 'xlsx'){ return copy($image, $dest2.'.xlsx'); }
	if($original_extension == 'XLS'){ return copy($image, $dest2.'.XLS'); }
	if($original_extension == 'XLSX'){ return copy($image, $dest2.'.XLSX'); }
	if($original_extension == 'svg'){ return copy($image, $dest2.'.svg'); }
	if($original_extension == 'SVG'){ return copy($image, $dest2.'.SVG'); }
	return false;
}