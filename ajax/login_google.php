<?php
	require_once '../core/core_files.php';
	global $site_shell_url,$site_http_url,$google_client_id,$google_client_secret;
	require_once($site_shell_url.'external_api/social/http.php');
	require_once($site_shell_url.'external_api/social/oauth_client.php');

	$client=new oauth_client_class;
	$client->debug=false;
	$client->debug_http=true;
	$client->server='Google';
	$client->redirect_uri=$site_http_url.'ajax/login_google.php';

	$client->client_id=$google_client_id;
	$application_line=__LINE__;
	$client->client_secret=$google_client_secret;

	if(strlen($client->client_id) == 0
	|| strlen($client->client_secret) == 0)
		die('Please go to Google APIs console page '.
			'http://code.google.com/apis/console in the API access tab, '.
			'create a new client ID, and in the line '.$application_line.
			' set the client_id to Client ID and client_secret with Client Secret. '.
			'The callback URL must be '.$client->redirect_uri.' but make sure '.
			'the domain is valid and can be resolved by a public DNS.');

	/* API permissions
	 */
	$client->scope='https://www.googleapis.com/auth/userinfo.email '.'https://www.googleapis.com/auth/userinfo.profile';
	if(($success=$client->Initialize()))
	{
		if(($success=$client->Process()))
		{
			if(strlen($client->authorization_error))
			{
				$client->error=$client->authorization_error;
				$success=false;
			}
			elseif(strlen($client->access_token))
			{
				$success=$client->CallAPI(
					'https://www.googleapis.com/oauth2/v1/userinfo',
					'GET', array(), array('FailOnAccessError'=>true), $user);
			}
		}
		$success=$client->Finalize($success);
	}
	if($success)
	{
		if(!empty($user))
		{
			if(autenticarUtilizadorGoogle($user->id,$user->email,$user->given_name,$user->family_name))
			{
				echo '<script>window.location.href="'.$site_http_url.'";</script>';
			}
		}
		else
		{
			echo '<script>window.location.href="'.$site_http_url.'";</script>';
		}
	}
	else
	{
		unset($_SESSION['OAUTH_STATE']);
		unset($_SESSION['OAUTH_ACCESS_TOKEN']);
		if($_GET['error']=='access_denied')
		{
			echo '<script>window.location.href="'.$site_http_url.'";</script>';
		}
	}
?>