<?php
	require_once '../core/core_files.php';
	global $site_shell_url,$site_http_url,$twitter_consumer_id,$twitter_consumer_secret;
	require_once($site_shell_url.'external_api/social/http.php');
	require_once($site_shell_url.'external_api/social/oauth_client.php');

	$client=new oauth_client_class;
	$client->debug=false;
	$client->debug_http=true;
	$client->server='Twitter';
	$client->redirect_uri=$site_http_url.'ajax/login_twitter.php';

	$client->client_id=$twitter_consumer_id;
	$application_line=__LINE__;
	$client->client_secret=$twitter_consumer_secret;

	if(strlen($client->client_id) == 0
	|| strlen($client->client_secret) == 0)
		die('Please go to Twitter Apps page https://dev.twitter.com/apps/new , '.
			'create an application, and in the line '.$application_line.
			' set the client_id to Consumer key and client_secret with Consumer secret. '.
			'The Callback URL must be '.$client->redirect_uri.' If you want to post to '.
			'the user timeline, make sure the application you create has write permissions');

	if(($success=$client->Initialize()))
	{
		if(($success=$client->Process()))
		{
			if(strlen($client->access_token))
			{
				$success=$client->CallAPI('https://api.twitter.com/1.1/account/verify_credentials.json','GET', array(), array('FailOnAccessError'=>true), $user);
			}
		}
		$success=$client->Finalize($success);
	}
	if($success)
	{
		if($user!==NULL)
		{
			$v_nome=explode(' ', $user->name);
			if(autenticarUtilizadorTwitter($user->id,$user->email,$v_nome[0],$v_nome[migration_count($v_nome)-1]))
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
		if (substr_count($client->error, 'Invalid or expired token'))
		{
			// Retrieving a valid access token. 
			echo '<script>window.location.href="'.$site_http_url.'ajax/login_twitter.php";</script>';
		}
	}
?>