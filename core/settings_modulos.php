<?php

if (isset($_SERVER['SCRIPT_FILENAME']) && $_SERVER['SCRIPT_FILENAME'] == __FILE__) exit();

function definicoes_plataforma()
{
	global $DB_host, $DB_user, $DB_pass, $DB_name;
	$db_link = db_opendb_conection($DB_host, $DB_user, $DB_pass);
	
	$rs = new DataObj; $rs2 = new DataObj;
	$sql = 'SELECT * FROM modulos_config_site WHERE ID=1';
	// echo $sql;
	$rs->db_open($db_link, $DB_name, $sql);
	if(!$rs->EOF())
	{
		$ID = $rs->db_data['ID'];
		$img_ext = $rs->db_data['img_ext'];
		$img2_ext = $rs->db_data['img2_ext'];
		$img3_ext = $rs->db_data['img3_ext'];
		$img4_ext = $rs->db_data['img4_ext'];
		$img5_ext = $rs->db_data['img5_ext'];
		$revendedor_id = $rs->db_data['revendedor_id'];
		$pais_id_default = $rs->db_data['pais_id_default'];
		$exec_caminho = $rs->db_data['exec_caminho'];
		$forcar_https = $rs->db_data['forcar_https'];
		$FromName = $rs->db_data['FromName'];
		$form_recipient = $rs->db_data['form_recipient'];
		$Default_SMTP = $rs->db_data['Default_SMTP'];
		$Default_SMTP_login = $rs->db_data['Default_SMTP_login'];
		$Default_SMTP_pass = $rs->db_data['Default_SMTP_pass'];
		$Default_SMTP_Email = $rs->db_data['Default_SMTP_Email'];
		$Default_SMTP_Porta = $rs->db_data['Default_SMTP_Porta'];
		// $Default_notifications_email1 = $rs->db_data['Default_notifications_email'];
		$TAG_EMPRESA = $rs->db_data['TAG_EMPRESA'];
		$TAG_DESIGSOCIAL = $rs->db_data['TAG_DESIGSOCIAL'];
		$TAG_COPYRIGHT = $rs->db_data['TAG_COPYRIGHT'];
		$SEO_FB = $rs->db_data['SEO_FB'];
		$SEO_PHONE = $rs->db_data['SEO_PHONE'];
		$SEO_DESCRIPTION = $rs->db_data['SEO_DESCRIPTION'];
		$iva_default = $rs->db_data['iva_default'];
		$offline = $rs->db_data['offline'];
		$offline_cor = $rs->db_data['offline_cor'];
		$offline_txt = $rs->db_data['offline_txt'];
		$Seta_scrollup = $rs->db_data['Seta_scrollup'];
		$emails_encomenda = $rs->db_data['emails_encomenda'];
		$ordenar_por = $rs->db_data['ordenar_por'];
		
	}
	$rs->db_close();
	
	return array(	
					'LOGOTIPO_PRINCIPAL' => (isset($img_ext) && $img_ext !='' && file_exists(dirname( __FILE__ ) . '/../files/modulos_config_site/'.$img_ext) ? $GLOBALS['site_http_url'].'files/modulos_config_site/'.$img_ext : $GLOBALS['site_http_url'].'layout/'.PROJETO.'/logos/logo_top.png'),
					'LOGOTIPO_POPUPS' => (isset($img3_ext) && $img3_ext !='' && file_exists(dirname( __FILE__ ) . '/../files/modulos_config_site/'.$img3_ext) ? $GLOBALS['site_http_url'].'files/modulos_config_site/'.$img3_ext : $GLOBALS['site_http_url'].'layout/'.PROJETO.'/logos/logo_apprise.png'),
					'LOGOTIPO_EMAIL' => (isset($img4_ext) && $img4_ext !='' && file_exists(dirname( __FILE__ ) . '/../files/modulos_config_site/'.$img4_ext) ? $GLOBALS['site_http_url'].'files/modulos_config_site/'.$img4_ext : $GLOBALS['site_http_url'].'layout/'.PROJETO.'/logos/logo_email.png'),
					'LOGOTIPO_MOBILE' => (isset($img5_ext) && $img5_ext !='' && file_exists(dirname( __FILE__ ) . '/../files/modulos_config_site/'.$img5_ext) ? $GLOBALS['site_http_url'].'files/modulos_config_site/'.$img5_ext : $GLOBALS['site_http_url'].'layout/'.PROJETO.'/logos/logo_top_resp.png'),
					'REVENDEDOR_ID' => (isset($revendedor_id) && $revendedor_id > 0 ? $revendedor_id : 0),
					'PAIS_ID_DEFAULT' => (isset($pais_id_default) && $pais_id_default > 0 ? $pais_id_default : 165),
					'EXEC_CAMINHO' => (isset($exec_caminho) && $exec_caminho != '' ? $exec_caminho : 'php'),
					'FORCAR_HTTPS' => (isset($forcar_https) && $forcar_https > 0 ? 1 : 0),
					'FROM_NAME' => (isset($FromName) && $FromName != '' ? $FromName : ''),
					'FORM_RECIPIENT' => (isset($form_recipient) && $form_recipient != '' ? 1 : 0),
					'SMTP_HOST' => (isset($Default_SMTP) && $Default_SMTP != '' ? $Default_SMTP : ''),
					'SMTP_LOGIN' => (isset($Default_SMTP_login) && $Default_SMTP_login != '' ? $Default_SMTP_login : ''),
					'SMTP_PASS' => (isset($Default_SMTP_pass) && $Default_SMTP_pass != '' ? $Default_SMTP_pass : ''),
					'SMTP_EMAIL' => (isset($Default_SMTP_Email) && $Default_SMTP_Email != '' ? $Default_SMTP_Email : ''),
					'SMTP_PORTA' => (isset($Default_SMTP_Porta) && $Default_SMTP_Porta != '' ? $Default_SMTP_Porta : 465),
					'TAG_EMPRESA' => (isset($TAG_EMPRESA) && $TAG_EMPRESA != '' ? $TAG_EMPRESA : ''),
					'TAG_DESIGSOCIAL' => (isset($TAG_DESIGSOCIAL) && $TAG_DESIGSOCIAL != '' ? $TAG_DESIGSOCIAL : ''),
					'TAG_COPYRIGHT' => (isset($TAG_COPYRIGHT) && $TAG_COPYRIGHT != '' ? $TAG_COPYRIGHT : ''),
					'SEO_FB' => (isset($SEO_FB) && $SEO_FB != '' ? $SEO_FB : ''),
					'SEO_PHONE' => (isset($SEO_PHONE) && $SEO_PHONE != '' ? $SEO_PHONE : ''),
					'SEO_DESCRIPTION' => (isset($SEO_DESCRIPTION) && $SEO_DESCRIPTION != '' ? $SEO_DESCRIPTION : ''),
					'IVA_DEFAULT' => (isset($iva_default) && $iva_default > 0 ? $iva_default : 23),
					'MODO_OFFLINE' => (isset($offline) && $offline > 0 ? 1 : 0),
					'MODO_OFFLINE_BG' => (isset($offline_cor) && $offline_cor != '' ? '#'.$offline_cor : '#FFFFFF'),
					'MODO_OFFLINE_BODY' => (isset($offline_txt) && $offline_txt != '' ? $offline_txt : ''),
					'SETA_SCROLLUP' => (isset($Seta_scrollup) && $Seta_scrollup > 0 ? 1 : 0),
					'EMAILS_ENCOMENDA' => (isset($emails_encomenda) && $emails_encomenda != 0 ? $emails_encomenda : ''),
					'ORDENAR_POR' => (isset($ordenar_por) && $ordenar_por != '' ? $ordenar_por : '-1')
				);
}

function push_confs($return='')
{
	if($return !='')
	{
		$definicoes_website = definicoes_plataforma();
		
		return $definicoes_website[$return];
	}
	return;
}

$definicoes_website = definicoes_plataforma();

define('LOGOTIPO_PRINCIPAL', $definicoes_website['LOGOTIPO_PRINCIPAL']); // DONE LOCALHOST, este tem que ser nos templates no admin
define('LOGOTIPO_POPUPS', $definicoes_website['LOGOTIPO_POPUPS']);  // DONE
define('LOGOTIPO_EMAIL', $definicoes_website['LOGOTIPO_EMAIL']); // DONE
define('LOGOTIPO_MOBILE', $definicoes_website['LOGOTIPO_MOBILE']); // DONE
define('REVENDEDOR_ID', $definicoes_website['REVENDEDOR_ID']); if(REVENDEDOR_ID > 0){$id_revendedor = REVENDEDOR_ID;}
define('PAIS_ID_DEFAULT', $definicoes_website['PAIS_ID_DEFAULT']); // DONE
define('EXEC_CAMINHO', $definicoes_website['EXEC_CAMINHO']); // TODO
define('FORCAR_HTTPS', $definicoes_website['FORCAR_HTTPS']); // TODO

define('FROM_NAME', $definicoes_website['FROM_NAME']); // DONE
define('FORM_RECIPIENT', $definicoes_website['FORM_RECIPIENT']); // DONE
define('SMTP_HOST', $definicoes_website['SMTP_HOST']); // DONE
define('SMTP_LOGIN', $definicoes_website['SMTP_LOGIN']); // DONE
define('SMTP_PASS', $definicoes_website['SMTP_PASS']); // DONE
define('SMTP_EMAIL', $definicoes_website['SMTP_EMAIL']); // DONE
define('SMTP_PORTA', $definicoes_website['SMTP_PORTA']); // DONE


define('TAG_EMPRESA', $definicoes_website['TAG_EMPRESA']);
define('TAG_DESIGSOCIAL', $definicoes_website['TAG_DESIGSOCIAL']);
define('TAG_COPYRIGHT', $definicoes_website['TAG_COPYRIGHT']);

if(TAG_EMPRESA != '') $TAG_EMPRESA = TAG_EMPRESA;
if(TAG_DESIGSOCIAL != '') $TAG_DESIGSOCIAL = TAG_DESIGSOCIAL;
if(TAG_COPYRIGHT != '') $TAG_COPYRIGHT = TAG_COPYRIGHT;


define('SEO_FB', $definicoes_website['SEO_FB']);
define('SEO_PHONE', $definicoes_website['SEO_PHONE']);
define('SEO_DESCRIPTION', $definicoes_website['SEO_DESCRIPTION']);

if(SEO_FB != '') $SEO_FB = SEO_FB;
if(SEO_PHONE != '') $SEO_PHONE = SEO_PHONE;
if(SEO_DESCRIPTION != '') $SEO_DESCRIPTION = SEO_DESCRIPTION;


define('IVA_DEFAULT', $definicoes_website['IVA_DEFAULT']);
$iva_default = IVA_DEFAULT;

define('MODO_OFFLINE', $definicoes_website['MODO_OFFLINE']);
define('MODO_OFFLINE_BG', $definicoes_website['MODO_OFFLINE_BG']);
define('MODO_OFFLINE_BODY', $definicoes_website['MODO_OFFLINE_BODY']);

define('SETA_SCROLLUP', $definicoes_website['SETA_SCROLLUP']);
define('EMAILS_ENCOMENDA', $definicoes_website['EMAILS_ENCOMENDA']);
define('ORDENAR_POR', $definicoes_website['ORDENAR_POR']);







