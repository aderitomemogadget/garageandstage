<?php
	require_once '../core/core_files.php';
	global $site_shell_url,$site_http_url,$facebook_id,$facebook_secret_id;
	require_once($site_shell_url.'external_api/social/http.php');
	require_once($site_shell_url.'external_api/social/oauth_client.php');

	$client=new oauth_client_class;
	$client->debug=false;
	$client->debug_http=true;
	$client->server='Facebook';
	$client->redirect_uri=$site_http_url.'ajax/login_facebook.php';

	$client->client_id=$facebook_id;
	$application_line=__LINE__;
	$client->client_secret=$facebook_secret_id;

	if(strlen($client->client_id) == 0
	|| strlen($client->client_secret) == 0)
		die('Please go to Facebook Apps page https://developers.facebook.com/apps , '.
			'create an application, and in the line '.$application_line.
			' set the client_id to App ID/API Key and client_secret with App Secret');

	/* API permissions */
	$client->scope='publish_stream,email';
	if(($success=$client->Initialize()))
	{
		if(($success=$client->Process()))
		{
			if(strlen($client->access_token))
			{
				$success=$client->CallAPI('https://graph.facebook.com/me','GET', array(), array('FailOnAccessError'=>true), $user);
			}
		}
		$success=$client->Finalize($success);
	}
	if($success)
	{
		if(!empty($user))
		{
			if(autenticarUtilizadorFacebook($user->id,$user->email,$user->first_name,$user->last_name))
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
		elseif (substr_count($client->error, "OAuthException") && substr_count($client->error, 'The user has not authorized application'))
		{
			// Retrieving a valid access token. 

			echo '<script>window.location.href="'.$site_http_url.'ajax/login_facebook.php";</script>';
	    }
	}
?>