<?php
if (isset($_SERVER['SCRIPT_FILENAME']) && $_SERVER['SCRIPT_FILENAME'] == __FILE__) exit();

function clean_var($variable)
{
    $variable = stripslashes(strip_tags(trim(rtrim($variable))));
    $variable = addslashes($variable);
    return $variable;
}

function referer_dir()
{
    $logout = '';
    $referer_from = '';
    if (isset($_GET['referer_from'])) $referer_from = $_GET['referer_from'];
    if (isset($_GET['logout'])) $logout = $_GET['logout'];
    if ($referer_from) $_SESSION['PAGE_FROM'] = $referer_from;
    elseif (isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER'] != '') $_SESSION['PAGE_FROM'] = $_SERVER['HTTP_REFERER'];
    elseif ($logout) $_SESSION['PAGE_FROM'] = 'index.php';
    elseif (!substr_count($_SERVER['REQUEST_URI'], 'pages.php?page_id=67')) $_SESSION['PAGE_FROM'] = $_SERVER['REQUEST_URI'];
    return isset($_SESSION['PAGE_FROM']) ? $_SESSION['PAGE_FROM'] : 'index.php';
}
function validateCaptcha($captchaResponse)
	{
		$postdata = http_build_query(array(
				'secret' => GOOGLE_CAPTCHA_SECRET_KEY,
				'response' => $captchaResponse
			)
		);

		$opts = array('http' =>
			array(
				'method' => 'POST',
				'header' => 'Content-type: application/x-www-form-urlencoded',
				'content' => $postdata
			)
		);

		$context = stream_context_create($opts);

		$result = file_get_contents('https://www.google.com/recaptcha/api/siteverify', false, $context);
		// print_r($result);
		$check = json_decode($result);

		return $check->success;
	}

function verificar_conta()
{
	if(isset($_GET['code']) && $_GET['code'] !='')
	{
		$code = addslashes($_GET['code']);

		global $DB_host, $DB_user, $DB_pass, $DB_name, $site_http_url;
		$db_link = db_opendb_conection($DB_host, $DB_user, $DB_pass);
		$dados2 = new DataObj;
		$rs = new DataObj;
		$sql = "SELECT * FROM clientes WHERE MD5(Token)='" . md5($code) . "'";
		$dados2->db_open($db_link, $DB_name, $sql);
		if (!$dados2->EOF()) {
			$Estado = $dados2->db_data['Estado'];
			if ($Estado == 1) // ja se encontra verificado
			{
				echo show_alerta2(getLinguas('key_msg_verify_erro'));
				echo '<script>setTimeout(function(){window.location.href="' . $site_http_url . '";},2000);</script>';
			}
			else
			{
				$sql = "UPDATE clientes SET Estado=1 WHERE MD5(Token)='" . md5($code) . "'";
				$res = Runquery($db_link, $DB_name, $sql);
				if ($res) {

					echo show_alerta2(getLinguas('key_msg_verify',$GLOBALS['site_lang']));
					$sql = "SELECT Nome, Apelido,Username,Password,Email FROM clientes WHERE Estado=1 AND MD5(Token)='" . md5($code) . "'";
					$rs->db_open($db_link, $DB_name, $sql);
					$Nome = $rs->db_data['Nome'];
					$Apelido = $rs->db_data['Apelido'];
					$Username = $rs->db_data['Username'];
					$Password = $rs->db_data['Password'];
					$Email = $rs->db_data['Email'];
					$rs->db_close();
					$Password = base64_decode($Password);
					$body = array
					(
						'[username]' => $Username,
						'[password]' => $Password,
						'[nome]' => $Nome,
						'[apelido]' => $Apelido
					);
					$message = template_email($GLOBALS['template_verificacao'], $body);
					send_email($Email, $message['subject'], $message['body']);

					echo '<script>setTimeout(function(){window.location.href="' . $site_http_url . '";},2000);</script>';
				}
			}
		}
		else
		{
			echo show_alerta2(getLinguas('key_msg_verify_erro2'));
			echo '<script>setTimeout(function(){window.location.href="' . $site_http_url . '";},2000);</script>';
		}
	}
}
function recuperar_password()
{

	?>
	<script language="JavaScript" type="text/JavaScript">

		function validar_campos()
		{
			var password_1 = document.forms["recupera_pass"]["password_1"].value;
			var password_2 = document.forms["recupera_pass"]["password_2"].value;
			if (password_1 == '')
			{
				Apprise("O campo 'Nova Password' não está preenchido.");
				return false;
			}
			else if (password_2 == '')
			{
				Apprise("O campo 'Repita nova Password' não está preenchido.");
				return false;
			}
			else if (password_1 != '' && password_2 != '')
			{
				if (password_1 == password_2)
				{
					return true;
				}
				else
				{
					Apprise("As passwords são diferentes");
					return false;
				}
			}
			return false;
		}
	</script>

	<div class="row">
		<div class="col-sm-12 col-sm-3 col-md-3 hidden-xs"></div>
		<div class="col-xs-12 col-sm-6 col-md-6">
		<div class="titulo_d"><?php echo getLinguas('key_alterar_pass');?></div>
	<div class="bloco_texto_d mbt"><?php echo getLinguas('key_repetepassword3');?></div>
			<?php
			$token = $_GET['token'];
			$password_1 = $_POST['password_1'];
			$nova_pass = $_POST['nova_pass'];

			if ($password_1 != '')
			{
				global $DB_host, $DB_user, $DB_pass, $DB_name, $site_http_url;
				$db_link = db_opendb_conection($DB_host, $DB_user, $DB_pass);
				$dados1 = new DataObj;
				$sql = "Select * from clientes where token_pass='$nova_pass'";
				$hRes = $dados1->db_open($db_link, $DB_name, $sql);
				if (!$dados1->EOF())
				{
					$alterou = 1;
					$id = $dados1->db_data['ID'];
					$username = $dados1->db_data['Username'];
					$password = base64_decode($dados1->db_data['Password']);
					$estado = $dados1->db_data['Ativo'];
					$dados1->db_close();
					$sql2 = "UPDATE clientes SET Password='" . base64_encode($password_1) . "', token_pass='' WHERE Username='$username' and token_pass='$nova_pass'";
					$res = Runquery($db_link, $DB_name, $sql2);
					$msg = getLinguas('key_recuperar_pass_msg');
					echo show_alerta($msg,'');

					echo '<script>setTimeout(function(){window.location.href="' . SITE_HTTP_URL . '";},2000);</script>';
				}
			}
			else
			{
				?>
				<form name="recupera_pass" action="<?php echo seo('pages.php?page_id='.intval($_GET['page_id']));?>" method="post" onsubmit="return validar_campos();">
					<input type="hidden" name="nova_pass" value="<?php echo $token; ?>" id="m_email" />

					<div class="form-group">
						<label for="m_email"><?php echo getLinguas('key_password2'); ?>
							<span class="mandatory">*</span></label>
						<input id="m_email" autocomplete="off" type="password" value="" name="password_1" class="form-control" />
					</div>

					<div class="form-group">
						<label for="m_email"><?php echo getLinguas('key_repetepassword2'); ?>
							<span class="mandatory">*</span></label>
						<input id="m_email" autocomplete="off" type="password" value="" name="password_2" class="form-control" />
					</div>

					<div class="form-group">
						<input type="submit" value="SUBMETER" class="button3">

						<div class="recuperar-registo pull-right">
							<span class="mandatory">(*)</span> <?php echo getLinguas('key_cliente_campoobrigatorio'); ?>
						</div>
					</div>
				</form>
				<?
			}
			?>
		</div>
		<div class="col-sm-12 col-sm-3 col-md-3 hidden-xs"></div>
	</div>
<?php

}
function show_registo_cliente()
{
	global $error_message, $x_email, $x_nome, $x_apelido, $x_password, $x_password_repete;
	$error_message = '';

    if (!isset($_POST['submit1']))
	{
        global $logout;
        global $cli_id, $cli_token;
        if ($logout)
		{
            $_SESSION['ss_cli_id'] = '';
            $_SESSION['ss_cli_token'] = '';
            $cli_id = '';
            $cli_token = '';
        }

		show_clienteForm();

/*
		if (isset($_GET['show_compras']) && $_GET['show_compras'] == 1)
		{

			echo menu_perfil();

			if (isset($_POST['cancelar_encomenda'])) cancelarEncomenda();
            if (isset($_POST['reencomendar'])) reEncomendarEncomenda();
            lista_compras();
        }
		else if (isset($_GET['show_wishlist']) && intval($_GET['show_wishlist']) == 1)
		{
            showWishList();
        }
		else if (isset($_GET['show_carteira']) && intval($_GET['show_carteira']) == 1)
		{
            echo menu_perfil();
            echo loadLivroEnderecos();

        }

		else show_clienteForm(); */
    }
	else
	{
        $error = 0;
        //*********************** VARIAVEIS COMUNS***********************/
        if (clean_var($_POST['m_email']) != '')
		{
            $x_email[2] = clean_var($_POST['m_email']);
            if (!validEmail($x_email[2])) {
                $error = 1;
                $x_email[3] = ' has-error ';
            } else {
                $x_email[3] = ' has-success ';
            }
        }
		else
		{
            $error = 1;
            $x_email[3] = ' has-error ';
        }
        if ($dados = cliente_logado())
		{
            if (clean_var($_POST['m_nome']) != '') {
                $x_nome[2] = clean_var($_POST['m_nome']);
                $x_nome[3] = ' has-success ';
            } else {
                $error = 1;
                $x_nome[3] = ' has-error ';
            }

            if (clean_var($_POST['m_apelido']) != '') {
                $x_apelido[2] = clean_var($_POST['m_apelido']);
                $x_apelido[3] = ' has-success ';
            } else {
                $error = 1;
                $x_apelido[3] = ' has-error ';
            }

            if (clean_var($_POST['m_password']) != '' || clean_var($_POST['m_password_repete']) != '') {
                $x_password[2] = clean_var($_POST['m_password']);
                $x_password_repete[2] = clean_var($_POST['m_password_repete']);

                if ($_POST['m_password'] != $_POST['m_password_repete']) {
                    $error = 1;
                    $x_password_repete[3] = ' has-error ';
                    $x_password[3] = ' has-error ';
                }
            }
        }
        if ($_POST['login'] == 1) {
            if (clean_var($_POST['m_password']) != '') {
                $x_password[2] = clean_var($_POST['m_password']);
                $x_password[3] = ' has-success ';
            } else {
                $error = 1;
                $x_password[3] = ' has-error ';
            }
        }


	   if (isset($_POST['registar']) && $_POST['registar'] == 1)
		{
            if (clean_var($_POST['m_nome']) != '')
			{
                $x_nome[2] = clean_var($_POST['m_nome']);
                $x_nome[3] = ' has-success ';
            }
			else
			{
                $error = 1;
                $x_nome[3] = ' has-error ';
            }

            if (clean_var($_POST['m_apelido']) != '')
			{
                $x_apelido[2] = clean_var($_POST['m_apelido']);
                $x_apelido[3] = ' has-success ';
            }
			else
			{
                $error = 1;
                $x_apelido[3] = ' has-error ';
            }

            if (clean_var($_POST['m_password']) != '')
			{
                $x_password[2] = clean_var($_POST['m_password']);
            }
			else
			{
                $error = 1;
                $x_password[3] = ' has-error ';
            }

            if (clean_var($_POST['m_password_repete']) != '')
			{
                $x_password_repete[2] = clean_var($_POST['m_password_repete']);
                if ($_POST['m_password'] != $_POST['m_password_repete'])
				{
                    $error = 1;
                    $x_password_repete[3] = ' has-error ';
                    $x_password[3] = ' has-error ';
                }
				else
				{
                    $x_password_repete[3] = ' has-success ';
                    $x_password[3] = ' has-success ';
                }
            }
			else
			{
                $error = 1;
                $x_password_repete[3] = ' has-error ';
            }

            if (clean_var($_POST['m_termos']) != 1 && clean_var($_POST['m_termos1']) != 1)
			{
                $error = 1;
                $x_termos[3] = ' has-error ';
            }
			else
			{
                $x_termos[3] = ' has-success ';
            }

			$recaptchaResponse = isset($_POST['g-recaptcha-response']) ? $_POST['g-recaptcha-response'] : '';
			if (!validateCaptcha($recaptchaResponse))
			{
				$error = 1;
				$error .= 'Código de segurança inválido<br>';

			}
        }

        if ($error == 1)
		{
            if (isset($_POST['login'])) registarTentativaLogin();

            $error_message = getLinguas('key_captcha2',$GLOBALS['site_lang']);
            show_clienteForm();
        }
		else
		{


            global $key_erro13, $key_erro11, $key_erro14;
            global $DB_host, $DB_user, $DB_pass, $DB_name;

            if (isset($_POST['login']) && $_POST['login'] == 1)//tenta fazer login
            {
                $_SESSION['ss_cli_ft']++;//adiciona tentativa
                $m_email = clean_var($_POST['m_email']);
                $m_password = clean_var($_POST['m_password']);
                $referer = clean_var($_POST['referer']);
                $db_link = db_opendb_conection($DB_host, $DB_user, $DB_pass);
                $logins_rs = new DataObj;
                $sql = "SELECT * FROM clientes WHERE Username='$m_email'";
                $logins_rs->db_open($db_link, $DB_name, $sql);
                if (!$logins_rs->EOF())
				{
                    if ($logins_rs->db_data['Estado'] == 0)
					{
                        $error = 1;
                        $error_message = '<span style="">' . $key_erro14[$GLOBALS['site_lang']] . '</span>';
                    }
					else
					{
                        $sql = "UPDATE clientes SET failed_attempts=failed_attempts+1 WHERE ID=" . $logins_rs->db_data['ID'];
                        Runquery($db_link, $DB_name, $sql);
                        if (encripta($m_password) == $logins_rs->db_data['Password'])
						{
                            global $cli_id, $cli_token;
                            $cli_id = $_SESSION['ss_cli_id'] = $logins_rs->db_data['ID'];
                            $cli_token = $_SESSION['ss_cli_token'] = uniqid("");
                            $sql = "UPDATE clientes SET failed_attempts=0,Token='" . $cli_token . "' WHERE ID=" . $logins_rs->db_data['ID'];
                            Runquery($db_link, $DB_name, $sql);

                            foreach ($_SESSION as $key => $val) {
                                if (substr_count($key, 'wish_prod_')) {
                                    if (addRemoveWishList($val, 'add') == 0) {
                                        unset($_SESSION[$key]);
                                    }
                                }
                            }

                            $_SESSION['ss_cli_ft'] = 0;//reset tentativas

                            limparTentativaLogin();

                            if ($referer) {
                                echo '<script>window.location.href="' . $referer . '";</script>';
                                exit;
                            } else {
                                echo '<script>window.location.href="' . $GLOBALS['site_http_url'] . '";</script>';
                                exit;
                            }
                        } else {
                            $error = 1;
                            $error_message = '<span style="">' . $key_erro13[$GLOBALS['site_lang']] . '</span>';
                        }
                    }
                } else {
                    $error = 1;
                    $error_message = '<span style="">' . $key_erro11[$GLOBALS['site_lang']] . '</span>';
                }
                $logins_rs->db_close();
                if ($error == 1) show_clienteForm();
            }


            if (isset($_POST['recupera']) && $_POST['recupera'] == 1)
			{
                $db_link = db_opendb_conection($GLOBALS['DB_host'], $GLOBALS['DB_user'], $GLOBALS['DB_pass']);

                $dbo = new DataObj();
                $m_email = clean_var($_POST['m_email']);
                $sql = "SELECT Username,Nome,Apelido  FROM clientes WHERE Username='$m_email'";
                $dbo->db_open($db_link, $GLOBALS['DB_name'], $sql);
                if (!$dbo->EOF())
				{
                    $username = $dbo->db_data['Username'];
                    $nm = $dbo->db_data['Nome'];
                    $apl = $dbo->db_data['Apelido'];
                    $dbo->db_close();
                    $token = md5($username);
                    Runquery($db_link, $GLOBALS['DB_name'], "UPDATE clientes SET token_pass='$token' WHERE Username='$username'");

                    $body = array
                    (
                        '[username]' => $m_email,
                        '[nome]' => $nm,
                        '[apelido]' => $apl,
                        '[token_pass]' => "Clique neste link para <a href=" . SITE_HTTP_URL .seo('pages.php?page_id='.$GLOBALS['recuperar_page_id']).'?token=' . $token . "> Recuperar a Password</a>"
                    );

                    $message = template_email($GLOBALS['template_forgotpass'], $body);
                    send_email($m_email, $message['subject'], $message['body']);

                    echo show_alerta2(getLinguas('key_dentmomentos',$GLOBALS['site_lang']));
                    echo '<script type="text/javascript">setTimeout(function(){window.location.href="' . $GLOBALS['site_http_url'] . 'index.php";},2000);</script>';

                }
				else
				{
                    $error = 1;
                    $error_message = getLinguas('key_dentmomentos3',$GLOBALS['site_lang']);
                }
                $dbo->db_close();
                if ($error == 1) show_clienteForm();
            }
            if (isset($_POST['registar']) && $_POST['registar'] == 1)
			{
                $db_link = db_opendb_conection($DB_host, $DB_user, $DB_pass);
                $logins_rs = new DataObj;
                $m_email = clean_var($_POST['m_email']);
                $sql = "SELECT * FROM clientes WHERE Username='$m_email'";
                $logins_rs->db_open($db_link, $DB_name, $sql);
                global $key_erro2;
                if (!$logins_rs->EOF())
				{
                    $error = 1;
                    $error_message = '<span style="">' . $key_erro2[$GLOBALS['site_lang']] . '</span>';
                }
				else
				{
                    $m_nome = clean_var($_POST['m_nome']);
                    $m_apelido = clean_var($_POST['m_apelido']);
                    $m_email = clean_var($_POST['m_email']);
                    $m_newsletter = clean_var($_POST['m_newsletter']);
                    $m_password = encripta(clean_var($_POST['m_password']));
                    $dataRegisto = date("Y-m-d");
                    $sql = "INSERT INTO clientes (Username, Password, Nome, Apelido, Email, Newsletter, Data) VALUES ('$m_email', '$m_password', '$m_nome', '$m_apelido', '$m_email', '$m_newsletter', '$dataRegisto')";
                    $res = Runquery($db_link, $DB_name, $sql);
                    if (!$res)
					{
                        echo db_error($db_link);
                        show_clienteForm();
                    }
					else
					{



						$new_id = db_get_last_insert_id($db_link); // isto tem que estar antes do envio do email porque se nao o id cliente deixa de ser o correto.


						save_endereco($new_id);

                        $nl1 = new DataObj;
                        $nl2 = new DataObj;
                        if ($m_newsletter == 1)
						{

                            $sql = "DELETE FROM nl_emails_removidos WHERE Email='$m_email'";
                            Runquery($db_link, $DB_name, $sql);

                            $sql = "SELECT ID FROM nl_grupos WHERE Visivel=1";
                            $nl2->db_open($db_link, $DB_name, $sql);
                            if (!$nl2->EOF()) $id_grupo = $nl2->db_data['ID'];
                            else $id_grupo = 0;

                            $sql = "SELECT ID FROM nl_emails_registados WHERE Email='$m_email'";
                            $nl1->db_open($db_link, $DB_name, $sql);
                            if (!$nl1->EOF()) {
                                $nlid = $nl1->db_data['ID'];
                                $data = date("Y-m-d H:i:s");
                                $sql = "UPDATE nl_emails_registados SET ID_ORG='$id_grupo',Email='$m_email',Nome='$m_nome',Apelido='$m_apelido',data_hora='$data' WHERE ID='$nlid'";
                                Runquery($db_link, $DB_name, $sql);
                            } else {
                                $sql = "INSERT INTO nl_emails_registados (ID_ORG,Nome,Email,data_hora,Apelido) values ('$id_grupo','$m_nome','$m_email','" . date("Y-m-d H:i:s") . "','" . $m_apelido . "')";
                                Runquery($db_link, $DB_name, $sql);
                            }
                        } else {
                            $sql = "DELETE FROM nl_emails_registados WHERE Email='$m_email'";
                            Runquery($db_link, $DB_name, $sql);

                            $sql = "SELECT ID FROM nl_grupos WHERE Visivel=1";
                            $nl2->db_open($db_link, $DB_name, $sql);
                            if (!$nl2->EOF()) $id_grupo = $nl2->db_data['ID'];
                            else $id_grupo = 0;

                            $sql = "SELECT ID FROM nl_emails_removidos WHERE Email='$m_email'";
                            $nl1->db_open($db_link, $DB_name, $sql);
                            if (!$nl1->EOF()) {
                                $nlid = $nl1->db_data['ID'];
                                $data = date("Y-m-d H:i:s");
                                $sql = "UPDATE nl_emails_removidos SET ID_ORG='$id_grupo',Email='$m_email',Nome='$m_nome',Apelido='$m_apelido',DataRemocao='$data' WHERE ID='$nlid'";
                                Runquery($db_link, $DB_name, $sql);
                            } else {
                                $sql = "INSERT INTO nl_emails_removidos (ID_ORG,Nome,Email,DataRemocao,Apelido) values ('$id_grupo','$m_nome','$m_email','" . date("Y-m-d") . "','" . $m_apelido . "')";
                                Runquery($db_link, $DB_name, $sql);
                            }
                        }

						$morada = isset($_POST['m_morada']) ? $_POST['m_morada'] : '';
						// $telefone = isset($_POST['m_telefone']) ? $_POST['m_telefone'] : '';
						$codigo_postal = (isset($_POST['m_codigo_postal']) ? $_POST['m_codigo_postal'] : (isset($_POST['m_codpos']) ? $_POST['m_codpos'] : ''));
						$cidade = isset($_POST['m_cidade']) ? $_POST['m_cidade'] : '';
						$contribuinte = isset($_POST['m_contribuinte']) ? $_POST['m_contribuinte'] : '';
						$pais = isset($_POST['m_pais']) ? $_POST['m_pais'] : 165;
						$pais = country_name($pais);

                        //registo aceite
                        if ($GLOBALS['registo_ativo_auto']) $msg = getLinguas('key_registo4b1',$GLOBALS['site_lang']);
                        else $msg = getLinguas('key_registo4b2',$GLOBALS['site_lang']);
                        $cli_token = uniqid("");
                        $sql = "UPDATE clientes SET failed_attempts=0, Token='$cli_token' WHERE ID='$new_id'";
                        Runquery($db_link, $DB_name, $sql);
                        echo show_alerta2($msg);
                        $body = array
                        (
                            '[code]' => SITE_HTTP_URL.seo('pages.php?page_id='.$GLOBALS['verify_page_id'],'','',$GLOBALS['site_lang']).'?code='.$cli_token,
                            '[name]' => $m_nome,
                            '[apelido]' => $m_apelido,
                            '[surname]' => $m_apelido,
                            '[email]' => $m_email,
                            '[username]' => $m_email,
                            // '[password]' => clean_var($_POST['m_password']),
                            '[password]' => '...',
                            '[address]' => $morada,
                            '[zipcode]' => $codigo_postal,
                            '[city]' => $cidade,
                            '[country]' => $pais,
                            '[nif]' => $contribuinte
                        );
                        $message = template_email($GLOBALS['template_clientes'], $body);
                        send_email($m_email, $message['subject'], $message['body']);
                        send_email($GLOBALS['Default_notifications_email'], 'Novo '.$message['subject'], $message['body']);
                        echo '<script>setTimeout(function(){window.location.href="' . $GLOBALS['site_http_url'] . 'index.php";},30000);</script>';

                    }
                }
                $logins_rs->db_close();
                if ($error == 1) show_clienteForm();
            }
			elseif ($_POST['registar_update'] == 1)
			{
                $db_link = db_opendb_conection($DB_host, $DB_user, $DB_pass);
                $m_nome = clean_var($_POST['m_nome']);
                $m_apelido = clean_var($_POST['m_apelido']);
                $m_email = clean_var($_POST['m_email']);
                $m_password = encripta(clean_var($_POST['m_password']));
                if (isset($_POST['m_password']) && $_POST['m_password'] != '') $pp = 'Password="' . $m_password . '",';
                else $pp = '';
                $dateModify = date("Y-m-d");
                $sql = "UPDATE clientes SET $pp Nome='$m_nome', Apelido='$m_apelido', Email='$m_email', Data_modify='$dateModify' WHERE ID='{$GLOBALS['cli_id']}' AND Token='{$GLOBALS['cli_token']}'";
                $res = Runquery($db_link, $DB_name, $sql);
                if (!$res)
				{
                    echo db_error($db_link);
                    show_clienteForm();
                }
				else
				{
                    $msg = getLinguas('key_registo3b',$GLOBALS['site_lang']);
                    echo show_alerta2($msg);
                    echo '<script>setTimeout(function(){window.location.href="' . seo('pages.php?page_id=' . $GLOBALS['registo_page_id']) . '";},30000);</script>';
                }
            }
        }
    }
}

// new_id:85
// Array ( [registar] => 1 [submit1] => 1 [m_email] => cleidomonscole@gmail.com [m_newsletter] => 1 [m_password] => 1 [m_password_repete] => 1 [m_nome] => Allen [m_apelido] => Striker [m_morada] => Rua Monte de Abrães, 60 [m_codpos] => 4475-138 [m_cidade] => Gemunde - Maia [m_pais] => 165 [m_contribuinte] => 244079196 [m_telefone] => 944654646545 [m_termos] => 1 [captcha_code] => VEHA2 ) client_id:85
function save_endereco($client_id=0)
{

	if (isset($_POST['novo_endereco']) || $client_id > 0)
	{

		if($client_id > 0) $client_id_save = $client_id; elseif(isset($GLOBALS['cli_id']) && $GLOBALS['cli_id'] > 0) $client_id_save = $GLOBALS['cli_id'];

		$nome = isset($_POST['m_nome']) ? $_POST['m_nome'] : '';
		$apelido = isset($_POST['m_apelido']) ? $_POST['m_apelido'] : '';
		$designacao = isset($_POST['m_designacao']) ? $_POST['m_designacao'] : '';
		$morada = isset($_POST['m_morada']) ? $_POST['m_morada'] : '';
		$telefone = isset($_POST['m_telefone']) ? $_POST['m_telefone'] : '';
		$codigo_postal = (isset($_POST['m_codigo_postal']) ? $_POST['m_codigo_postal'] : (isset($_POST['m_codpos']) ? $_POST['m_codpos'] : ''));
		$cidade = isset($_POST['m_cidade']) ? $_POST['m_cidade'] : '';
		$contribuinte = isset($_POST['m_contribuinte']) ? $_POST['m_contribuinte'] : '';
		$pais = isset($_POST['m_pais']) ? $_POST['m_pais'] : 165;



		// if ( $nome != '' &&  $apelido != '' && $morada != '' && $telefone != '' && $codigo_postal != '' && $cidade != '' && $pais > 0 && $contribuinte != '')
		// if ( $nome != '' &&  $morada != '' && $telefone != '' && $codigo_postal != '' && $cidade != '' && $pais > 0 && $contribuinte != '')
		if ( $nome != '' &&  $morada != '' && $telefone != '' && $codigo_postal != '' && $cidade != '' && $pais > 0)
		{
			$db_link = db_opendb_conection($GLOBALS['DB_host'], $GLOBALS['DB_user'], $GLOBALS['DB_pass']);
			$sql = "INSERT INTO clientes_enderecos(ID_Cliente, Nome, Apelido, Designacao, Morada, Codigo_Postal, Cidade, Pais, Telefone, Nif) VALUES ('$client_id_save', '$nome', '$apelido', '$designacao', '$morada', '$codigo_postal', '$cidade', '$pais', '$telefone', '$contribuinte')";
			// echo '<br>'.$sql;
			Runquery($db_link, $GLOBALS['DB_name'], $sql);
			// die();
		}
		else
		{
			// echo 'Faltam campos!';
			// die();
		}
	}


}
function show_clienteForm()
{
    if ($dados = cliente_logado())
	{
		// echo menu_perfil('PC');
        // showFormEditarPerfil();
		// EM LAYOUT/PROJETO/CODE/AREA_CLIENTE.PHP
		show_area_cliente();

    }
	else
	{

        if (isset($GLOBALS['registar']) && $GLOBALS['registar']) {
            showFormRegisto();
        } elseif (isset($GLOBALS['recupera']) &&$GLOBALS['recupera']) {
            showFormRecuperarPassword();
        } else {
            login_form();
        }
    }
}

function menu_perfil($class='PC'){


	global $DB_host,$DB_user,$DB_pass,$DB_name,$site_http_url,$site_lang;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	$rs=new Dataobj;
	$rs2=new Dataobj;
	$rs3=new Dataobj;
	$return='';$return_resp='';
	$sql = '
			SELECT
				m.ID, m.catalogo_id, m.tipo_catalogo, m.img_ext, m.TipoMenu, m.URL_Link,
				ml.URL_Nome2
			FROM
				menus_links m
				INNER JOIN	menus_links_lang ml ON ml.ID_PAI=m.ID
			WHERE
				m.tipo_catalogo = "menu_reservado"
				AND m.Visivel=1
				AND ml.Lang="'.$GLOBALS['site_lang'].'"
				'.(isset($dados_cliente) && is_array($dados_cliente) ? ' AND (Logado = 2 OR Logado = 0)' : ' AND (Logado = 1 OR Logado = 0)').'
			ORDER BY
				m.Ordem ASC
			';


	$rs->db_open($db_link,$DB_name,$sql);

	$return = '';
	if(!$rs->EOF())
	{
		$return  = '<hr>';
		$return .= '<ul class="menu-areacliente '.$class.'">';
		while(!$rs->EOF())
		{
			$menu_id = $rs->db_data['ID'];
			$menu_ext = $rs->db_data['img_ext'];
			$catalogo_id = $rs->db_data['catalogo_id'];
			$catalogo_tipo = $rs->db_data['tipo_catalogo']; // CAMPO 'Catálogo de Produtos' MARCAS ou CATEGORIAS
			$menu_tipo = $rs->db_data['TipoMenu']; // SELECT BOX BACKOFFICE 'Tipo Menu'
			$menu_nome = $rs->db_data['URL_Nome2'];
			$menu_url = seo($rs->db_data['URL_Link']);

			$return .= '<li><a href="'.$menu_url . '" class="'.(isset($_GET['show_rmas']) ? ' active' : '').'">'.$menu_nome.'</a></li>';

			$rs->db_next();
		}


		$return .= '</ul>';
		$return .= '<hr>';
	}
	$rs->db_close(1);



	return $return;
}



function login_form($redir = 0)
{
    global $x_password, $x_email, $registo_page_id, $error_message;

    $num_tentativas = validarTentativaLogin();
    if ($num_tentativas < 5) {
        $registar_url = seo('pages.php?page_id=' . $registo_page_id) . '?registar=1';
        $recuperar_url = seo('pages.php?page_id=' . $registo_page_id) . '?recupera=1';
        $form_action_url = seo('pages.php?page_id=' . $registo_page_id);
        $referer_dir = referer_dir();
        if ($error_message) {
            $error_message = show_alerta($error_message, 'erro');
        }
        ?>
        <div class="titulo_d"><?php echo getLinguas('key_bem_vindo_auntentiquese',$GLOBALS['site_lang']) ?></div>
        <div class="row">
            <div class="col-md-5">
                <div class="subtitulo_d"><?php echo getLinguas('key_cliente_novo',$GLOBALS['site_lang']) ?></div>
                <div class="bloco_texto_d mbt"><?php echo getLinguas('key_cliente_novo_texto',$GLOBALS['site_lang']) ?></div>
                <input type="button" value="REGISTAR" class="button3" onclick="window.open('<?php echo $registar_url ?>','_self')">
                <div class="c"></div>
            </div>
            <div class="col-md-7">
                <div class="subtitulo_d"><?php echo getLinguas('key_cliente_registado',$GLOBALS['site_lang']) ?></div>
                <div class="bloco_texto_d mbt"><?php echo getLinguas('key_cliente_auten_dados',$GLOBALS['site_lang']) ?></div>
                <?php echo $error_message ?>
                <form action="<?php echo $form_action_url ?>" method="post" target="_top" name="login_form" id="login_form">
                    <input type="hidden" value="1" name="login"> <input type="hidden" name="submit1" value="1">
                    <input type="hidden" name="redirect" value="<?php echo $redir ?>">
                    <input type="hidden" size="90" name="referer" value="<?php echo $referer_dir ?>">

                    <div class="form-group">
                        <label for="m_email"><?php echo getLinguas('key_email',$GLOBALS['site_lang']) ?>
                            <span class="mandatory">*</span></label>
                        <input id="m_email" autocomplete="off" type="email" value="" name="m_email" class="form-control" style="<?php echo $x_email[3] ?>"/>
                    </div>

                    <div class="form-group">
                        <label for="m_password"><?php echo getLinguas('key_password',$GLOBALS['site_lang']) ?>
                            <span class="mandatory">*</span></label>
                        <input id="m_password" autocomplete="off" type="password" value="" autocomplete="off" name="m_password" class="form-control" style="<?php echo $x_password[3] ?>"/>
                    </div>

                    <div class="form-group">
                        <input type="submit" value="LOGIN" class="button3">

                        <div class="login-registo pull-right">
                            <div>
                                <span class="mandatory">(*)</span> <?php echo getLinguas('key_cliente_camposobrigatorios',$GLOBALS['site_lang']); ?>
                            </div>
                            <a class="link-recuperar" href="<?php echo $recuperar_url ?>"><?php echo getLinguas('key_cliente_recuperar_pass',$GLOBALS['site_lang']) ?></a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <?php
    }
}

function showFormRecuperarPassword()
{
    $m_email = '';
    if (isset($_POST['m_email'])) $m_email = htmlentities($_POST['m_email']);
    ?>
    <script type="text/javascript">
        function validar_recupera() {
            var campos_obrigatorios = ["m_email"];
            var form_name = 'recuperar_form';
            var campos_preenchidos;
            var i = 0;
            while (i < campos_obrigatorios.length) {
                var $cmp = $('#' + form_name + ' input[name="' + campos_obrigatorios[i] + '"]');
                $cmp.closest('.form-group').removeClass('has-success');
                $cmp.closest('.form-group').removeClass('has-error');
                i = i + 1;
            }
            i = 0;
            while (i < campos_obrigatorios.length) {
                if (document.forms[form_name].elements[campos_obrigatorios[i]].value == "") {
                    campos_preenchidos = 1;
                    $('#' + form_name + ' input[name="' + campos_obrigatorios[i] + '"]').closest('.form-group').addClass('has-error');
                }
                i = i + 1;
            }
            if (campos_preenchidos == 1) {
                new Apprise("<?php echo getLinguas('key_camposobr',$GLOBALS['site_lang'])?>");
                return false;
            }
            return true;
        }
    </script><h1 class="text-center"><?php echo getLinguas('key_recuperar_pass',$GLOBALS['site_lang']) ?></h1>
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-10">
            <hr>
            <div class="row">
                <div class="col-md-4"></div>
                <div class="col-md-4">
                    <form id="recuperar_form" name="recuperar_form" method="post" onsubmit="return validar_recupera();">
                        <input type="hidden" name="recupera" value="1">
                        <input type="hidden" name="submit1" value="1"><br>
                        <?php
                        if ($GLOBALS['error_message'] != '') {
                            echo show_alerta($GLOBALS['error_message'], 'erro');
                        }
                        ?>
                        <br>
                        <div class="form-group <?php echo isset($GLOBALS['x_email'][3]) ? $GLOBALS['x_email'][3] : ''; ?>">
                            <input type="email" name="m_email" value="<?php echo $m_email; ?>" placeholder="<?php echo getLinguas('key_email',$GLOBALS['site_lang']) ?>" class="form-control">
                        </div>

                        <div class="form-group text-center">
                            <input type="button" value="<?php echo getLinguas('key_submeter_cancel',$GLOBALS['site_lang']) ?>" class="button3" onclick="window.open('<?php echo seo('pages.php?page_id=' . $GLOBALS['registo_page_id']); ?>','_self')">
                            <input type="submit" value="<?php echo getLinguas('key_submeter_rec',$GLOBALS['site_lang']) ?>" class="button3">
                        </div>
                        <br><br>
                    </form>
                </div>
                <div class="col-md-4"></div>
            </div>
        </div>
        <div class="col-md-1"></div>
    </div>
    <?php
}

function showFormRegisto()
{
    global $site_lang;
    global $x_email, $x_contribuinte, $x_morada, $x_codpos, $x_telefone, $x_cidade, $x_empresa, $x_website;
    global $x_password, $x_password_repete, $code;

    $db_link = db_opendb_conection($GLOBALS['DB_host'], $GLOBALS['DB_user'], $GLOBALS['DB_pass']);
    $rs_paises = new Dataobj;

    ?>
	<script>
	function validar_registo()
	{
		var cor = "#ffffe5";
		var cor2 = "#ffffff";

		campos_obrigatorios=new Array("m_password","m_password_repete","m_email","m_contribuinte","m_nome","m_apelido","m_morada","m_codpos","m_cidade","m_telefone");

		var campos_preenchidos;
		var i=0; while(i < campos_obrigatorios.length){ $('input[name="'+campos_obrigatorios[i]+'"]').css("background-color",cor2);i=i+1;}
		var i=0; while(i < campos_obrigatorios.length){ if(document.forms['registoform'].elements[campos_obrigatorios[i]].value==""){ campos_preenchidos=1; $('input[name="'+campos_obrigatorios[i]+'"]').css("background-color",cor);} i=i+1;	}


		// VALIDACAO CAPTCHA
		var response = grecaptcha.getResponse();
		if(response.length == 0) {campos_preenchidos = 2;}
		if(document.getElementById('m_termos') && document.getElementById('m_termos').checked == false) {campos_preenchidos = 3;}
		if(document.getElementById('m_termos1') && document.getElementById('m_termos1').checked == false) {campos_preenchidos = 4;}

		if(campos_preenchidos==1){Apprise("<?php echo getLinguas('key_camposobr'); ?>",'erro');return false;}
		else if(campos_preenchidos==2){Apprise("Selecione o campo de prevenção spam para sabermos que não é um robô",'erro');return false;}
		else if(campos_preenchidos==3){Apprise("Selecione que leu e aceita os Termos e Condições",'erro');return false;}
		else if(campos_preenchidos==4){Apprise("Selecione que leu e aceita os Termos de Confidencialidade",'erro');return false;}
		else if(document.forms['registoform'].elements[campos_obrigatorios[0]].value!=document.forms['registoform'].elements[campos_obrigatorios[1]].value)
		{
			document.forms['registoform'].elements[campos_obrigatorios[0]].background=cor;
			document.forms['registoform'].elements[campos_obrigatorios[1]].background=cor;
			Apprise("<?php echo getLinguas('key_password_repetida'); ?>",'erro'); return false;
		}
		return true;
	}
	</script>
    <div class="titulo_d"><?php echo getLinguas('key_registo_titulo',$GLOBALS['site_lang']); ?></div>
    <?php
    if ($GLOBALS['error_message']) {
        echo show_alerta($GLOBALS['error_message'], 'erro');
    }
    ?>
    <form class="form-registo" method="post" name="registoform" onSubmit="return validar_registo()">
        <input type="hidden" name="registar" value="1"/> <input type="hidden" name="submit1" value="1"/>

        <div class="subtitulo_d margin-30"><?php echo getLinguas('key_registo_subtitulo',$GLOBALS['site_lang']); ?></div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="m_email"><?php echo getLinguas('key_email',$GLOBALS['site_lang']) ?>
                        <span class="mandatory">*</span></label>
                    <input id="m_email" maxlength="255" autocomplete="off" type="email" value="<?php if (isset($_POST['m_email']))
                        echo htmlentities($_POST['m_email']) ?>" name="m_email" class="form-control <?php echo $x_email[3] ?>" />
                </div>
            </div>
            <?php
            if ($GLOBALS['subscribe_newsletter'] == 1) {
                ?>
                <div class="col-md-6">
                    <div class="form-group" style="margin-bottom:0">
                        <label><?php echo getLinguas('key_subscribe_newsletter2',$GLOBALS['site_lang']) ?></label>
                    </div>
                    <div class="checkbox" style="margin-top:5px;margin-bottom:25px;">
                        <label for="m_newsletter"><input type="checkbox" name="m_newsletter" id="m_newsletter" value="1"> <?php echo getLinguas('key_subscribe_newsletter3',$GLOBALS['site_lang']) ?></label>
                    </div>
                </div>
                <?php
            } else {
                ?>
                <div class="col-md-6"></div><?php
            }
            ?>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="m_password"><?php echo getLinguas('key_password',$GLOBALS['site_lang']) ?>
                        <span class="mandatory">*</span></label>
                    <input id="m_password" maxlength="255" autocomplete="off" type="password" value="" name="m_password" class="form-control <?php echo $x_password[3] ?>" style=""/>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="m_password_repete"><?php echo getLinguas('key_repetepassword',$GLOBALS['site_lang']) ?>
                        <span class="mandatory">*</span></label>
                    <input id="m_password_repete" maxlength="255" autocomplete="off" type="password" value="" name="m_password_repete" class="form-control <?php echo $x_password_repete[3] ?>" style=""/>
                </div>
            </div>
        </div>
        <div class="subtitulo_d margin-30"><?php echo getLinguas('key_registo_subtitulo1',$GLOBALS['site_lang']); ?></div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="m_nome"><?php echo getLinguas('key_nome',$GLOBALS['site_lang']) ?>
                        <span class="mandatory">*</span></label>
                    <input id="m_nome" maxlength="255" autocomplete="off" type="text" value="<?php if (isset($_POST['m_nome'])) echo htmlentities($_POST['m_nome']) ?>" name="m_nome" class="form-control <?php echo $x_nome[3] ?>" style=""/>
                </div>
            </div>
			<div class="col-md-6">
                <div class="form-group">

                    <label for="m_apelido"><?php echo getLinguas('key_apelido',$GLOBALS['site_lang']) ?>
                        <span class="mandatory">*</span></label>
                    <input id="m_apelido" maxlength="255" autocomplete="off" type="text" value="<?php if (isset($_POST['m_apelido'])) echo htmlentities($_POST['m_apelido']) ?>" name="m_apelido" class="form-control <?php echo $x_apelido[3] ?>" style=""/>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="m_morada"><?php echo getLinguas('key_morada',$GLOBALS['site_lang']) ?>
                        <span class="mandatory">*</span></label>
                    <input id="m_morada" maxlength="255" autocomplete="off" type="text" value="<?php if (isset($_POST['m_morada']))
                        echo htmlentities($_POST['m_morada']) ?>" name="m_morada" class="form-control <?php echo $x_morada[3] ?>" style=""/>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="m_codpos"><?php echo getLinguas('key_codpos',$GLOBALS['site_lang']) ?>
                        <span class="mandatory">*</span></label>
                    <input id="m_codpos" maxlength="255" autocomplete="off" type="text" value="<?php if (isset($_POST['m_codpos']))
                        echo htmlentities($_POST['m_codpos']) ?>" name="m_codpos" class="form-control <?php echo $x_codpos[3] ?>" style=""/>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="m_cidade"><?php echo getLinguas('key_cidade',$GLOBALS['site_lang']) ?>
                        <span class="mandatory">*</span></label>
                    <input id="m_cidade" maxlength="255" autocomplete="off" type="text" value="<?php if (isset($_POST['m_cidade']))
                        echo htmlentities($_POST['m_cidade']) ?>" name="m_cidade" class="form-control <?php echo $x_cidade[3] ?>" style=""/>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="m_pais"><?php echo getLinguas('key_pais',$GLOBALS['site_lang']) ?>
                        <span class="mandatory">*</span></label> <select name="m_pais" id="m_pais" class="form-control">
                        <?php
                        $sql = "SELECT c.zone_id,czl.zone_name FROM country_zones AS c INNER JOIN country_zones_lang AS czl ON c.zone_id=czl.zone_id WHERE czl.zone_lang='$site_lang' AND c.zone_visible=1 ORDER BY czl.zone_name ASC";
                        $rs_paises->db_open($db_link, $GLOBALS['DB_name'], $sql);
                        while (!$rs_paises->EOF()) {
                            $zone_name = $rs_paises->db_data['zone_name'];
                            $zone_id = $rs_paises->db_data['zone_id'];
                            echo '<option value="' . $zone_id . '" ';
                            if (!isset($_POST['m_pais'])) {
                                $_POST['m_pais'] = 165;
                            }
                            if ($_POST['m_pais'] == $zone_id) {
                                echo 'selected="selected"';
                            }
                            echo '>' . $zone_name . '</option>';

                            $rs_paises->db_next();
                        }
                        $rs_paises->db_close();
                        ?>
                    </select>
                </div>
            </div>
			<div class="clear"></div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="m_contribuinte"><?php echo getLinguas('key_nif',$GLOBALS['site_lang']) ?>
                        <span class="mandatory">*</span></label>
                    <input id="m_contribuinte" maxlength="255" autocomplete="off" type="text" value="<?php if (isset($_POST['m_contribuinte']))
                        echo htmlentities($_POST['m_contribuinte']) ?>" name="m_contribuinte" class="form-control <?php echo $x_contribuinte[3] ?>" style=""/>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="m_telefone"><?php echo getLinguas('key_tel',$GLOBALS['site_lang']) ?>
                        <span class="mandatory">*</span></label>
                    <input id="m_telefone" maxlength="255" autocomplete="off" type="text" value="<?php if (isset($_POST['m_telefone']))
                        echo htmlentities($_POST['m_telefone']) ?>" name="m_telefone" class="form-control <?php echo $x_telefone[3] ?>" style=""/>
                </div>
            </div>

        </div>


        <div class="checkbox">
            <label for="m_termos"> <input type="checkbox" id="m_termos" name="m_termos" value="1"> <strong><?php echo getLinguas('key_termos',$GLOBALS['site_lang']); ?></strong><span class="mandatory">*</span> </label> (<a href="<?php echo seo('pages.php?page_id='.$GLOBALS['termos_page_id']).'?popup=1'?>" class="fancy_content"><?php echo getLinguas('key_termos_registo',$GLOBALS['site_lang']); ?></a>)</strong>
            <br/><label for="m_termos1"> <input type="checkbox" id="m_termos1" name="m_termos1" value="1"> <strong><?php echo getLinguas('key_termos1',$GLOBALS['site_lang']); ?></strong><span class="mandatory">*</span> </label> (<a href="<?php echo seo('pages.php?page_id='.$GLOBALS['termosregisto_page_id']).'?popup=1'?>" class="fancy_content"><?php echo getLinguas('key_termos_registo2',$GLOBALS['site_lang']); ?></a>)</strong>
        </div>
        <br>
        <div class="row">
            <div class="col-xs-12 col-md-3 col-md-3">
                <div class="form-group">
                    <label for="captcha_code"><?php echo getLinguas('key_spam',$GLOBALS['site_lang']) ?><span class="mandatory">*</span></label>
                </div>
            </div>
            <div class="col-xs-12 col-md-5 col-md-5">
                <div class="g-recaptcha" data-sitekey="<?php echo GOOGLE_CAPTCHA_SITE_KEY; ?>"></div>
				<script src='https://www.google.com/recaptcha/api.js'></script>
            </div>

            <div class="col-md-4"></div>
        </div>
		<br>
        <div class="form-group text-center">
            <input type="submit" value="CRIAR CONTA" class="button3" />
        </div>

    </form>
    <script type="text/javascript">
        /* jQuery(document).ready(function ($) {
            $("#m_iniactividade").datepicker({format: 'yyyy-mm-dd', language: '<?php echo $GLOBALS["site_lang"];?>'});
            $("#m_iniactividade").siblings(".dtpicker").click(function () {
                $("#m_iniactividade").datepicker('show');
            });
        }); */
    </script>
    <?
}

function show_registo_news()
{
    global $error_message;
    global $x_email, $code;

    $error_message = '';
    if (!isset($_POST['submit'])) {
        show_newsForm();
    } else {
        $error = 0;
        if (!empty($_POST['m_email'])) {
            $x_email[2] = clean_var($_POST['m_email']);
            if (!validEmail($x_email[2])) {
                $error = 1;
                $x_email[3] = ' has-error ';
            } else {
                $x_email[3] = ' has-success ';
            }
        } else {
            $error = 1;
            $x_email[3] = ' has-error ';
        }
        if (empty($_POST['captcha_code'])) {
            $error = 1;
            $code[3] = ' has-error ';
        } else {
            include_once $GLOBALS['site_shell_url'] . 'external_api/captcha/contact-securimage.php';
            $securimage = new Securimage();
            if ($securimage->check(strtolower($_POST['captcha_code'])) == false) {
                $error = 1;
                $code[3] = ' has-error ';
            } else {
                $code[3] = ' has-success ';
            }
        }
        if ($error == 1) {
            $error_message = getLinguas('key_captcha2',$GLOBALS['site_lang']);
            show_newsForm();
        } else {
            $email = clean_var($_POST['m_email']);
            $nome = clean_var($_POST['m_nome']);

            $db_link = db_opendb_conection($GLOBALS['DB_host'], $GLOBALS['DB_user'], $GLOBALS['DB_pass']);
            $rs = new DataObj;
            $rs2 = new DataObj;
            $rs3 = new DataObj;

            $sql = "SELECT ID,Email FROM nl_emails_registados WHERE Email='$email'";
            $rs->db_open($db_link, $GLOBALS['DB_name'], $sql);
            if ($rs->EOF()) {
                $sql = "SELECT ID,Email FROM nl_emails_removidos WHERE Email='$email'";
                $rs2->db_open($db_link, $GLOBALS['DB_name'], $sql);
                if ($rs2->EOF()) {
                    $sql = "SELECT ID FROM nl_grupos WHERE Visivel=1";
                    $rs3->db_open($db_link, $GLOBALS['DB_name'], $sql);
                    if (!$rs3->EOF()) $id_grupo = $rs3->db_data['ID'];
                    else $id_grupo = 0;

                    $sql = "INSERT INTO nl_emails_registados (ID_ORG,Nome,Email,data_hora) values ('$id_grupo','$nome','$email','" . date("Y-m-d H:i:s") . "')";
                    $res = Runquery($db_link, $GLOBALS['DB_name'], $sql);
                    if ($res) {
                        send_email($GLOBALS['Default_notifications_email_newsletter'], 'Novo Registo na Newsletter', 'O email ' . $email . ' registou-se na newsletter. Para mais informações faça login no backoffice e aceda: ' . $GLOBALS['site_http_url'] . 'admin/newsletter/newsletter_emails/list.php');
                        echo show_alerta2(getLinguas('key_newsletter_registook',$GLOBALS['site_lang']));
                    } else {
                        $error_message = getLinguas('key_newsletter_registoerro1',$GLOBALS['site_lang']);
                        show_newsForm();
                    }
                } else {
                    $sql = "DELETE FROM nl_emails_removidos WHERE ID='{$rs2->db_data['ID']}'";
                    Runquery($db_link, $GLOBALS['DB_name'], $sql);

                    $sql = "SELECT ID FROM nl_grupos WHERE Visivel=1";
                    $rs3->db_open($db_link, $GLOBALS['DB_name'], $sql);
                    if (!$rs3->EOF()) $id_grupo = $rs3->db_data['ID'];
                    else $id_grupo = 0;

                    $sql = "INSERT INTO nl_emails_registados (ID_ORG,Nome,Email,data_hora) values ('$id_grupo','$nome','$email','" . date("Y-m-d H:i:s") . "')";
                    $res = Runquery($db_link, $GLOBALS['DB_name'], $sql);
                    if ($res) {
                        send_email($GLOBALS['Default_notifications_email_newsletter'], 'Novo Registo na Newsletter', 'O email ' . $email . ' registou-se na newsletter. Para mais informações faça login no backoffice e aceda: ' . $GLOBALS['site_http_url'] . 'admin/newsletter/newsletter_emails/list.php');
                        echo show_alerta2(getLinguas('key_newsletter_registook',$GLOBALS['site_lang']));
                    } else {
                        $error_message = getLinguas('key_newsletter_registoerro1',$GLOBALS['site_lang']);
                        show_newsForm();
                    }
                }
                $rs2->db_close();
            } else {
                $error_message = getLinguas('key_newsletter_registoerro2',$GLOBALS['site_lang']);
                show_newsForm();
            }
            $rs->db_close();
        }
    }
}

function show_newsForm()
{
    $m_nome = '';
    if (isset($_POST['m_nome'])) $m_nome = htmlentities($_POST['m_nome']);
    $m_email = '';
    if (isset($_POST['m_email'])) $m_email = htmlentities($_POST['m_email']);
    ?>
    <script type="text/javascript">


		 function validar_newsletter_total() {
            var cor = "#5a0a00";
            var cor2 = "#e83b44";
            var campos_obrigatorios = ["m_email", "captcha_code"];
            var campos_preenchidos;
            var form_name = "registo_newsletter";
            var i = 0;
            while (i < campos_obrigatorios.length) {
                document.forms[form_name].elements[campos_obrigatorios[i]].style.background = cor2;
                i = i + 1;
            }
            i = 0;
            while (i < campos_obrigatorios.length) {
                if (document.forms[form_name].elements[campos_obrigatorios[i]].value == "") {
                    campos_preenchidos = 1;
                    document.forms[form_name].elements[campos_obrigatorios[i]].style.background = cor;
                }
                i = i + 1;
            }
            if (campos_preenchidos == 1) {
                new Apprise("<?php echo getLinguas('key_camposobr',$GLOBALS['site_lang'])?>");
                return false;
            }
            return true;
        }
    </script><h1 class="text-center"><?php echo getLinguas('key_newsletter_title',$GLOBALS['site_lang']); ?></h1>
    <hr>
    <div class="row">
        <div class="col-md-4"></div>
        <div class="col-md-4">
            <form method="post" name="registo_newsletter" id="registo_newsletter" onsubmit="return validar_newsletter_total()">
                <input type="hidden" name="newsletter" value="1">

                <?php
                if ($GLOBALS['error_message'] != '') {
                    echo show_alerta($GLOBALS['error_message'], 'erro');
                }
                ?>
                <div class="form-group">
                    <input type="text" class="form-control" placeholder="<?php echo getLinguas('key_nome',$GLOBALS['site_lang']); ?>" name="m_nome" maxlength="254" value="<?php echo $m_nome; ?>">
                </div>

                <div class="form-group <?php echo isset($GLOBALS['x_email'][3]) ? $GLOBALS['x_email'][3] : ''; ?>">
                    <input type="email" class="form-control" placeholder="<?php echo getLinguas('key_email',$GLOBALS['site_lang']); ?>" name="m_email" maxlength="254" value="<?php echo $m_email; ?>">
                </div>
                <div class="form-group">
                    <div class="row">
                        <div class="col-md-4">
                            <img id="captcha" src="external_api/captcha/contact-securimage_show.php" alt="CAPTCHA Image"/>
                        </div>
                        <div class="col-md-8">
                            <a href="javascript:;" style="color: #6E6E6E;text-decoration: none;" onclick="document.getElementById('captcha').src='external_api/captcha/contact-securimage_show.php?' + Math.random(); return false">
                                <?php echo getLinguas('key_captcha1',$GLOBALS['site_lang']); ?>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row">
                        <div class="col-md-12">
                            <?php echo getLinguas('key_spam2',$GLOBALS['site_lang']); ?>
                        </div>
                    </div>
                </div>
                <div class="form-group <?php echo isset($GLOBALS['code'][3]) ? $GLOBALS['code'][3] : ''; ?>">
                    <div class="row">
                        <div class="col-md-12">
                            <input autocomplete="off" placeholder="<?php echo getLinguas('key_spam',$GLOBALS['site_lang']); ?>" type="text" class="form-control" name="captcha_code" maxlength="255" value=""/>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <input type="submit" name="submit" value="<?php echo getLinguas('key_submeter_rec',$GLOBALS['site_lang']); ?>" id="submit_button" class="button3"/>
                </div>
            </form>
        </div>
        <div class="col-md-4"></div>
    </div>
    <?php
}

function show_newsForm_small()
{
    $m_email = '';
    if (isset($_POST['m_email'])) $m_email = htmlentities($_POST['m_email']);
    ?>
    <script type="text/javascript">
        function validar_newsletter() {
            var cor = "#5a0a00";
            var cor2 = "#e83b44";
            var campos_obrigatorios = ["m_email"];
            var campos_preenchidos;
            var form_name = "newsletter_bottom";
            var i = 0;
            while (i < campos_obrigatorios.length) {
                document.forms[form_name].elements[campos_obrigatorios[i]].style.background = cor2;
                i = i + 1;
            }
            i = 0;
            while (i < campos_obrigatorios.length) {
                if (document.forms[form_name].elements[campos_obrigatorios[i]].value == "") {
                    campos_preenchidos = 1;
                    document.forms[form_name].elements[campos_obrigatorios[i]].style.background = cor;
                }
                i = i + 1;
            }
            if (campos_preenchidos == 1) {
                new Apprise("<?php echo getLinguas('key_camposobr',$GLOBALS['site_lang'])?>");
                return false;
            }
            return true;
        }
    </script><h3 class="text-center"><?php echo getLinguas('key_newsletter_title',$GLOBALS['site_lang']); ?></h3>
    <form method="post" name="newsletter_bottom" onsubmit="return validar_newsletter()" action="<?php echo seo('pages.php?page_id=' . $GLOBALS['newsletter_page_id']); ?>">
        <input type="hidden" name="newsletter" value="1"/>
        <div class="pull-left">
            <input type="text" class="inputregiston" title="<?php echo getLinguas('key_seuemail',$GLOBALS['site_lang']); ?>" id="m_email" name="m_email" maxlength="254" value="<?php echo $m_email; ?>"/>
        </div>
        <div class="pull-left"><input type="image" src="layout/<?php echo PROJETO ?>/images/bt_news.png"/></div>
    </form>
    <?php
}

function newsletterRegisterSmallForm($class='',$nomargin='')
{
	global $site_lang,$site_http_url,$error_message;
	global $key_newsletter_title,$key_newsletter_subtitle,$key_newsletter_nome,$key_newsletter_email,$key_camposobr,$key_seuemail,$key_seunome;
	global $key_mensagem,$key_validacao,$key_obrigatorio,$key_friendnome,$key_friendmail,$key_recommend,$key_submeter_rec,$key_spam,$key_spam2,$key_spam3,$key_captcha1;
	global $x_nome,$x_email,$x_mensagem,$code;
	global $x_nome2,$x_email2;
	?>

	<script>
	function checkEmail(field){email=field.value;AtPos=email.indexOf("@");StopPos=email.lastIndexOf(".");Message="";if(email==""||AtPos==-1||StopPos==-1||(StopPos<AtPos)||(StopPos-AtPos==1)){Apprise("Por favor insira um email correcto!");field.value="";}}
	function validar_newsletter()
	{
		var cor="#5a0a00";
		var cor2="#e83b44";
		campos_obrigatorios=new Array("m_email");
		var campos_preenchidos;
		var i=0; while(i < campos_obrigatorios.length){document.forms['newsletter_bottom'].elements[campos_obrigatorios[i]].style.background=cor2;i=i+1;}
		var i=0; while(i < campos_obrigatorios.length){if(document.forms['newsletter_bottom'].elements[campos_obrigatorios[i]].value==""){campos_preenchidos=1;document.forms['newsletter_bottom'].elements[campos_obrigatorios[i]].style.background=cor;}i=i+1;}
		if(campos_preenchidos==1){Apprise("<?php echo $key_camposobr[$site_lang]?>");return false;}
		return true;
	}
	</script>
	<div class="newsletter">
		<form method="post" name="newsletter_bottom" onSubmit="return validar_newsletter()" action="<?php echo seo('pages.php?page_id='.$GLOBALS['newsletter_page_id']);?>">
			<input type="hidden" name="newsletter" value="1" />
			<div class="floatleft2"><input type="text" title="<?php echo getLinguas('key_seuemail')?>" placeholder="<?php echo getLinguas('key_seuemail')?>" id="m_email" name="m_email" maxlength="254" value="<?php if(isset($_POST['m_email']))echo $_POST['m_email']?>" onChange="checkEmail(this)" /></div>
			<div class="floatleft2"><input type="image" title="Subscreva a newsletter" alt="Subscreva a newsletter" src="layout/<?php echo PROJETO?>/images/ns.png" /></div>
		</form>
	</div>

	<?php
}

function show_sugira()
{
    global $error_message, $site_shell_url;
    global $x_nome, $x_email, $x_mensagem, $code, $key_captcha2, $key_captcha3, $key_captcha4, $key_captcha5, $key_sugira_enviook, $key_sugira_envioerro, $key_emptyfield;
    global $x_nome2, $x_email2;
    $error_message = '';
    if (!isset($_POST['sugerir'])) {
        show_sugiraForm();
    } else {
        $error = 0;
        if (!empty($_POST['m_nome'])) {
            $x_nome[2] = clean_var($_POST['m_nome']);
        } else {
            $error = 1;
            $x_nome[3] = ';background-color:#ffffe5';
            $m_password[4] = '&nbsp;<strong><span>' . $key_emptyfield[$GLOBALS['site_lang']] . '</span></strong>';
        }
        if (!empty($_POST['m_email'])) {
            $x_email[2] = clean_var($_POST['m_email']);
            if (!validEmail($x_email[2])) {
                $error = 1;
                $x_email[3] = ';background-color:#ffffe5';
                $x_email[4] = '&nbsp;<strong><span>' . $key_captcha3[$GLOBALS['site_lang']] . '</span></strong>';
            }
        } else {
            $error = 1;
            $x_email[3] = ';background-color:#ffffe5';
            $x_email[4] = '&nbsp;<strong><span>' . $key_emptyfield[$GLOBALS['site_lang']] . '</span></strong>';
        }
        if (!empty($_POST['m_nome2'])) {
            $x_nome2[2] = clean_var($_POST['m_nome2']);
        } else {
            $error = 1;
            $x_nome2[3] = ';background-color:#ffffe5';
        }
        if (!empty($_POST['m_email2'])) {
            $x_email2[2] = clean_var($_POST['m_email2']);
            if (!validEmail($x_email2[2])) {
                $error = 1;
                $x_email2[3] = ';background-color:#ffffe5';
                $x_email2[4] = '&nbsp;<strong><span>' . $key_captcha3[$GLOBALS['site_lang']] . '</span></strong>';
            }
        } else {
            $error = 1;
            $x_email2[3] = ';background-color:#ffffe5';
        }
        if (!empty($_POST['mensagem'])) {
            $x_mensagem[2] = clean_var($_POST['mensagem']);
            if (function_exists('htmlspecialchars')) $x_mensagem[2] = htmlspecialchars($x_mensagem[2], ENT_QUOTES);
        }
        if (empty($_POST['captcha_code'])) {
            $error = 1;
            $code[3] = ';background-color:#ffffe5';
            $code[4] = '&nbsp;<strong><span>' . $key_captcha4[$GLOBALS['site_lang']] . '</span></strong>';
        } else {
            include_once $site_shell_url . 'external_api/captcha/contact-securimage.php';
            $securimage = new Securimage();
            if ($securimage->check(strtolower($_POST['captcha_code'])) == false) {
                $error = 1;
                $code[3] = ';background-color:#ffffe5';
                $code[4] = '&nbsp;<strong><span>' . $key_captcha5[$GLOBALS['site_lang']] . '</span></strong>';
            }
        }
        if ($error == 1) {
            $error_message = '<span style="">' . $key_captcha2[$GLOBALS['site_lang']] . '</span>';
            show_sugiraForm();
        } else {
            $body = array
            (
                '[nome]' => $x_nome[2],
                '[nome2]' => $x_nome2[2],
                '[mensagem]' => $x_mensagem[2],
                '[url]' => $GLOBALS['site_http_url']
            );
            $message = template_email($GLOBALS['template_sugestaosite'], $body);
            if (send_email($x_email2[2], $message['subject'], $message['body'])) {
                echo show_alerta2($key_sugira_enviook[$GLOBALS['site_lang']]);
            } else {
                echo show_alerta2($key_sugira_envioerro[$GLOBALS['site_lang']]);
            }

        }
    }
}

function show_sugiraForm()
{
    global $site_lang;
    global $key_sugira_subtitulo, $key_sugira_oseunome, $key_sugira_oseuemail, $key_sugira_mensagem, $key_sugira_nomeamigo, $key_sugira_emailamigo, $key_camposobr;
    global $x_nome, $x_email, $x_mensagem, $code;
    global $x_nome2, $x_email2;



    ?>
    <script>
        function checkEmail(field) {
            var email = field.value;
            var AtPos = email.indexOf("@");
            var StopPos = email.lastIndexOf(".");
            if (email == "" || AtPos == -1 || StopPos == -1 || (StopPos < AtPos) || (StopPos - AtPos == 1)) {
                new Apprise("Por favor insira um email correcto!");
                field.value = "";
            }
        }
        function validar_sugira() {
            var cor = "#ffffe5";
            var cor2 = "#FFFFFF";
            var campos_obrigatorios = ["m_nome", "m_email", "m_nome2", "m_email2", "captcha_code", "mensagem"];
            var campos_preenchidos;
            var obj;
            for (obj in campos_obrigatorios) {
                document.forms['registo'].elements[campos_obrigatorios[obj]].style.background = cor2;
            }
            for (obj in campos_obrigatorios) {
                if (document.forms['registo'].elements[campos_obrigatorios[obj]].value == "") {
                    campos_preenchidos = 1;
                    document.forms['registo'].elements[campos_obrigatorios[obj]].style.background = cor;
                }
            }
            if (campos_preenchidos == 1) {
                new Apprise("<?php echo $key_camposobr[$GLOBALS['site_lang']]?>");
                return false;
            }
            return true;
        }
    </script>


    <form method="post" name="registo" onSubmit="return validar_sugira()">
        <input type="hidden" name="sugerir" value="1">
        <?php/* <div class="titulo_pagina"><? echo $key_sugira_titulo[$site_lang]; ?></div>
        <br> */
        ?>
        <div style="font-size:13px;color:#6E6E6E"><? echo $key_sugira_subtitulo[$GLOBALS['site_lang']]; ?></div>
        <br> <br>
        <table border="0" cellpadding="0" cellspacing="10">
            <? if ($GLOBALS['error_message']) { ?>
                <tr>
                    <td colspan="3">
                        <? show_alerta($GLOBALS['error_message'], 'erro'); ?>
                    </td>
                </tr>
                <tr>
                    <td colspan="3">&nbsp;</td>
                </tr>
            <? } ?>
            <tr>
                <td class="HvMd" style="color:#969696;font-size:13px"><?php echo $key_sugira_oseunome[$GLOBALS['site_lang']] ?>:*</td>
                <td rowspan="42" width="26">&nbsp;</td>
                <td class="helMd" style="color:#969696;font-size:13px"><?php echo $key_sugira_oseuemail[$GLOBALS['site_lang']] ?>:*</td>
                <td rowspan="42" width="100">&nbsp;</td>
                <td rowspan="42" valign="bottom"><input type="submit" class="button3" value="Sugerir"></td>
            </tr>
            <tr>
                <td>
                    <input type="text" autocomplete="off" title="<?php echo $key_sugira_oseunome[$GLOBALS['site_lang']] ?>" name="m_nome" maxlength="255" value="<?php echo htmlentities($x_nome[2]) ?>" class="inputregisto" style="width:268px;<?php echo $x_nome[3] ?>"/>
                </td>
                <td>
                    <input type="text" autocomplete="off" title="<?php echo $key_sugira_oseuemail[$GLOBALS['site_lang']] ?>" name="m_email" maxlength="255" value="<?php echo htmlentities($x_email[2]) ?>" class="inputregisto" style="width:268px;<?php echo $x_email[3] ?>"/>
                </td>
            </tr>
            <tr>
                <td colspan="3">&nbsp;</td>
            </tr>
            <tr>
                <td colspan="3" class="HvMd" style="color:#969696;font-size:13px" valign="bottom"><?php echo $key_sugira_mensagem[$GLOBALS['site_lang']] ?>:*</td>
            </tr>
            <tr>
                <td colspan="3">
                    <textarea title="<?php echo $key_sugira_mensagem[$GLOBALS['site_lang']] ?>" class="inputregisto" name="mensagem" style="width:100%;resize:none; height:80px<?php echo $x_mensagem[3] ?>"><?php echo $x_mensagem[2] ?></textarea>
                </td>
            </tr>
            <tr>
                <td colspan="3">&nbsp;</td>
            </tr>
            <tr>
                <td class="HvMd" style="color:#969696;font-size:13px"><?php echo $key_sugira_nomeamigo[$GLOBALS['site_lang']] ?>:*</td>
                <td class="helMd" style="color:#969696;font-size:13px"><?php echo $key_sugira_emailamigo[$GLOBALS['site_lang']] ?>:*</td>
            </tr>
            <tr>
                <td>
                    <input type="text" autocomplete="off" title="<?php echo $key_sugira_nomeamigo[$GLOBALS['site_lang']] ?>" name="m_nome2" maxlength="255" value="<?php echo htmlentities($x_nome2[2]) ?>" class="inputregisto" style="width:268px;<?php echo $x_nome2[3] ?>"/>
                </td>
                <td>
                    <input type="text" autocomplete="off" title="<?php echo $key_sugira_emailamigo[$GLOBALS['site_lang']] ?>" name="m_email2" maxlength="255" value="<?php echo htmlentities($x_email2[2]) ?>" class="inputregisto" style="width:268px;<?php echo $x_email2[3] ?>"/>
                </td>
            </tr>
            <tr>
                <td colspan="3">&nbsp;</td>
            </tr>
            <tr>
                <td class="HvMd" style="color:#969696;font-size:13px"><?php echo $GLOBALS['key_spam'][$site_lang] ?>*</td>
                <td class="HvMd" style="color:#969696;font-size:13px"><?php echo $GLOBALS['key_spam3'][$site_lang] ?>*</td>
            </tr>
            <tr>
                <td>
                    <img id="captcha" src="external_api/captcha/contact-securimage_show.php" alt="CAPTCHA Image"/><br/><br/><a href="javascript:;" class="HvRm" style="font-size:11px;color: #6E6E6E;text-decoration: none;" onClick="document.getElementById('captcha').src='external_api/captcha/contact-securimage_show.php?' + Math.random(); return false"><?php echo $GLOBALS['key_captcha1'][$site_lang] ?></a>
                </td>
                <td>
                    <input autocomplete="off" type="text" class="inputregisto" title="" name="captcha_code" maxlength="255" value="" style="width:268px;<?php echo $code[3] ?>"/>
                </td>
            </tr>
            <tr>
                <td colspan="3">&nbsp;</td>
            </tr>

        </table>
    </form>

    <?php
}

function drawRedirectPage($mensagem = '', $referer = '', $tempo = '20000', $estado = '')
{

    global $site_http_url, $site_https_url;

    // if ($referer == '') $referer = str_replace('https://', 'http://', $site_http_url);

    return '<!DOCTYPE html>
	<html xmlns="http://www.w3.org/1999/xhtml">
		<head>
			<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
			<style>
				body{font-family:Arial,sans-serif;font-size:14px}
				.wrapper{max-width:800px;padding:20px 0;margin:50px auto;-webkit-box-shadow:4px 4px 10px rgba(50,50,50,0.75);-moz-box-shadow:4px 4px 10px rgba(50,50,50,0.75);box-shadow:4px 4px 10px rgba(50,50,50,0.75)}
				.logo,.content,.redirect{text-align:center;padding:20px 0}
				.redirect a{color:#000;}
			</style>
			<script>setTimeout(function(){window.location=\'' . $referer . '\';},' . $tempo . ');</script>
		</head>
		<body>
			<div class="wrapper">
				<div class="logo"><img src="' . $site_http_url . 'layout/' . PROJETO . '/logos/logo_top.png" alt="" /></div>
				<div class="content">' . $mensagem . '</div>
				<div class="redirect">' . str_replace('[site_path]', $site_http_url, getLinguas('key_website_redirect')). '</div>
			</div>
		</body>
	</html>';
}

function showLandingPage()
{
    global $site_title;

    return '<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>' . SITE_TITLE . '</title>
	<meta NAME="robots" CONTENT="all" />
	<meta name="revisit-after" content="1 day">
	<meta name="dcterms.audience" content="Global" />
	<meta name="googlebot" content="noodp">
	<meta name="rating" content="general">
	<meta name="viewport" content="width=1000, user-scalable=1" />
	<style>
	html{height:100%}
	body{background:'.(defined('MODO_OFFLINE_BG') && MODO_OFFLINE_BG != '' ? MODO_OFFLINE_BG : '#FFF').';margin:0;padding:0;min-height:100%;font-size:20px;font-family:Georgia;color:#222;}
	.main{position:absolute;display:table-cell;vertical-align:middle;width:1024px;text-align:center;height:200px;top:50%;margin-top:-100px;left:50%;margin-left:-512px;}
	</style>
</head>
<body>
	<div class="main">
		<img src="'.(defined('LOGOTIPO_PRINCIPAL') && LOGOTIPO_PRINCIPAL != '' ? LOGOTIPO_PRINCIPAL : 'layout/' . PROJETO . '/logos/logo_top.png').'" /><br/><br/><span style="color:'.color_inverse((defined('MODO_OFFLINE_BG') && MODO_OFFLINE_BG != '' ? MODO_OFFLINE_BG : '#FFF')).'">'.(defined('MODO_OFFLINE_BODY') && MODO_OFFLINE_BODY != '' ? MODO_OFFLINE_BODY : 'O site encontra-se em manutenção. Voltamos dentro de momentos.').'
	</div>
</body>
</html>';
}


function showLandingPage404()
{
    global $site_title;

    return '<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>' . SITE_TITLE . '</title>
	<meta NAME="robots" CONTENT="all" />
	<meta name="revisit-after" content="1 day">
	<meta name="dcterms.audience" content="Global" />
	<meta name="googlebot" content="noodp">
	<meta name="rating" content="general">
	<meta name="viewport" content="width=1000, user-scalable=1" />
	<style>
	html{height:100%}
	body{background:'.(defined('MODO_OFFLINE_BG') && MODO_OFFLINE_BG != '' ? MODO_OFFLINE_BG : '#FFF').';margin:0;padding:0;min-height:100%;font-size:20px;font-family:Georgia;color:#222;}
	.main{position:absolute;display:table-cell;vertical-align:middle;width:1024px;text-align:center;height:200px;top:50%;margin-top:-100px;left:50%;margin-left:-512px;}
	</style>
</head>
<body>
	<div class="main">
		<img src="'.(defined('LOGOTIPO_PRINCIPAL') && LOGOTIPO_PRINCIPAL != '' ? LOGOTIPO_PRINCIPAL : 'layout/' . PROJETO . '/logos/logo_top.png').'" /><br/><br/><span style="color:'.color_inverse((defined('MODO_OFFLINE_BG') && MODO_OFFLINE_BG != '' ? MODO_OFFLINE_BG : '#FFF')).'">404 Page Not Found
	</div>
</body>
</html>';
}

