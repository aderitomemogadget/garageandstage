<?php

	$path =  dirname( __FILE__ ) . '/../../../../core/';
	include $path.'core_files.php';
	$authentication_entityId = '8acda4cc7292fabc017294bbf06c1cde'; //Para producao
	$Bearer = 'OGFjOWE0Yzc3MjMxNjE4OTAxNzIzMjc0N2VjNzFmOGF8UG1ja0JDOUtQbg==';
    $Entidade = '23585';//Para producao
    // $Entidade = '25002';//Para testes

    function request($id_retorno,$authentication_entityId,$Bearer,$valor=0,$tel='',$id_enc=0)
    {
		$url = "https://oppwa.com/v1/query/".$id_retorno;
		$url .= "?entityId=".$authentication_entityId;
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization:Bearer '.$Bearer));
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);// this should be set to true in production
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		$responseData = curl_exec($ch);
		if(curl_errno($ch)) {
			return curl_error($ch);
		}
		curl_close($ch);
		return $responseData;
	}

// 	function request($id_retorno,$authentication_entityId,$Bearer,$valor=0,$tel='',$id_enc=0)
// 	{
// 		$url = "https://oppwa.com/v1/query/".$id_retorno;
// 		$url .= "?entityId=".$authentication_entityId;
// 		//$url .=	"&merchantTransactionId=".$id_enc;
// echo $url;
// echo "<p><p>";
// 		$ch = curl_init();
// 		curl_setopt($ch, CURLOPT_URL, $url);
// 		curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization:Bearer '.$Bearer));
// 		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
// 		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);// this should be set to true in production
// 		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
// 		$responseData = curl_exec($ch);
// 		if(curl_errno($ch)) {
// 			return curl_error($ch);
// 		}
// 		curl_close($ch);
// 		return $responseData;
// 	}
// 	
// 	
	// function request($id_retorno,$authentication_entityId,$Bearer,$valor=0,$tel='',$id_enc=0) {
	// $url = "https://oppwa.com/v1/query";
	// $url .= "?entityId=".$authentication_entityId;
	// $url .=	"&merchantTransactionId=".$id_enc;

	// $ch = curl_init();
	// curl_setopt($ch, CURLOPT_URL, $url);
	// curl_setopt($ch, CURLOPT_HTTPHEADER, array(
 //                   'Authorization:Bearer '.$Bearer));
	// curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
	// curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);// this should be set to true in production
	// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	// $responseData = curl_exec($ch);
	// if(curl_errno($ch)) {
	// 	return curl_error($ch);
	// }
	// curl_close($ch);
	// return $responseData;
	//}


	$id_enc=749;

	if($_GET['ID']>0)$id_enc=$_GET['ID'];

	$sql="SELECT * from sibs_mbway_logs where ID_Encomenda=$id_enc";
	$rs = new DataObj;
	$db_link = db_opendb_conection($GLOBALS['DB_host'], $GLOBALS['DB_user'], $GLOBALS['DB_pass']);
	$rs->db_open($db_link, $GLOBALS['DB_name'], $sql);
	echo '1';
	while (!$rs->EOF())
	{
		echo '2';
		$IDb= $rs->db_data['ID'];
		$ID_Encomenda= $rs->db_data['ID_Encomenda'];
		$Data= $rs->db_data['Data'];
		$Estado= $rs->db_data['Estado'];
		$Erros= $rs->db_data['Erros'];
		$valor = $rs->db_data['value'];


		$dados = json_decode($Erros, true);
		if($dados) echo '3';

echo "<br>";
		echo $id_retorno = $dados["id"];
echo "<br>";


		if($id_retorno != '')
		{
			echo '4';
			$responseData=request($id_retorno,$authentication_entityId,$Bearer,$valor,$mbway_tel,$ID_Encomenda);
			var_dump($responseData);
		}
		echo "<hr>";
		$rs->db_next();
	}
	$rs->db_close();
?>