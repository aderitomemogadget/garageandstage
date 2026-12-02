<?php
header('Content-Type: text/html; charset=utf-8');
ini_set("max_execution_time","0");
ini_set("max_input_time","60000");
ini_set("memory_limit","-1");

// exit;
set_time_limit(0);
$path=dirname( __FILE__ ).'/../../core/';
require_once $path.'settings.php';
require_once $path.'db_engine.php';
error_reporting(E_ERROR | E_WARNING);
ini_set('display_errors',-1);
global $site_http_url,$DB_host,$DB_user,$DB_pass,$DB_name,$site_shell_url;

if(isset($_POST) && !empty($_POST))
{
	$file_t = $site_shell_url.'files/post_log_'.date('Y_m_d_H_i_s').'.txt';
	file_put_contents($file_t, print_r($_POST,true));
}
elseif(isset($_GET) && !empty($_GET))
{
	$file_t = $site_shell_url.'files/get_log_'.date('Y_m_d_H_i_s').'.txt';
	file_put_contents($file_t, print_r($_GET,true));
}

$file=$site_shell_url.'files/produtos_'.date('Y_m_d').'.json';
if(isset($_POST['prod']) && $_POST['prod']!='')
{
	$json_str=rtrim($_POST['prod']);
	if(file_put_contents($file,$json_str))
	{
		exec('php '.$path.'webservices/produtos.php 1 > /dev/null &');
		echo 'POST RECEBIDO';
	}
	else
	{
		echo 'PROBLEMA COM POST';
	}
	exit;
}
elseif(isset($argv[1]) && $argv[1] == 1 || isset($_GET['force']) && $_GET['force'] == 1)
{
	if(file_exists($file))
	{
		$json_str=file_get_contents($file);
		$result=array();
		$fams=array();
		$v_prod=json_decode($json_str,true);

		$rs=new DataObj;
		$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);

		//print_r($v_prod);

		$sql='TRUNCATE products_sync';
		$res=Runquery($db_link,$DB_name,$sql);

		for ($i=0; $i < migration_count($v_prod); $i++)
		{
			$prod=$v_prod[$i];

			$ID_SYNC=0;
			$Data_Criado=date('Y-m-d H:i:s');
			$Data_Alterado=date('Y-m-d H:i:s');
			$REF=$prod['ItemID'];
			$Designacao=addslashes($prod['Description']);
			$PVP1=$prod['TaxIncludedPrice']; // ESTE TEM IVA, EXISTE O UnitPrice sem IVA
			$PVP2=0;
			$PVP3=0;
			$PVP4=0;
			$PVP5=0;
			$PrecoPromo1=0;
			$PrecoPromo2=0;
			$PrecoPromo3=0;
			$PrecoPromo4=0;
			$PrecoPromo5=0;
			$Stock=$prod['AvailableQty'];
			$Destaque=0;
			$Novidade=0;
			$Promo=0;
			$ID_Marca=0;
			$Marca=$prod['Marca'];
			$Tipo=0;
			$Hottags=0;
			$Peso=0;
			$usado=0;
			$Flag=0;
			// $IVA=$prod['IVA']['TaxRate'];
			// $IVA_INFO=$prod['IVA']['TaxExemptionReason'];
			// $FAMS_LEVEL=$prod['FAMS_LEVEL'];
			// $EQUIVALENTES=$prod['EQUIVALENTES'];

			$TaxaPrivada = $prod['TaxaPrivada'];
			$TaxableGroupID=$TaxaPrivada['TaxableGroupID'];
			$ItemTax=$TaxaPrivada['ItemTax'];

			/*$PRECOS=$prod['PRECOS'];
			$PVP1=0; $PVP2=0; $PVP3=0; $PVP4=0;
			for($x=0; $x<count($PRECOS); $x++)
			{
				if(isset($PRECOS[$x]['PVP'])) $PVP1=$PRECOS[$x]['PVP'];
				elseif(isset($PRECOS[$x]['REVENDA'])) $PVP2=$PRECOS[$x]['REVENDA'];
				elseif(isset($PRECOS[$x]['PARCEIROS'])) $PVP3=$PRECOS[$x]['PARCEIROS'];
				elseif(isset($PRECOS[$x]['PRECOMERCADO'])) $PVP4=$PRECOS[$x]['PRECOMERCADO'];
			}*/

			$Level=0;/*  $Level=$prod['Level']; */

			/* $fam_id1=0; $fam_id2=0; $fam_id3=0; $fam_id4=0; $fam_desc1=0; $fam_desc2=0; $fam_desc3=0; $fam_desc4=0;
			$fam_info1=''; $fam_info2=''; $fam_info3=''; $fam_info4=''; $fam_info5='';

			for($x=0; $x<count($FAMS_LEVEL); $x++)
			{
				$fm=explode(';', $FAMS_LEVEL[$x]);
				if($x==0)
				{
					$fam_id1=$fm[0];
					$fam_desc1=addslashes($fm[1]);

					if(isset($fm[2]) && $fm[2]!='') $fam_info1= '|'.addslashes($fm[2]).'|';
					if(isset($fm[3]) && $fm[3]!='') $fam_info1 .= '|'.addslashes($fm[3]).'|';
					if(isset($fm[4]) && $fm[4]!='') $fam_info1 .= '|'.addslashes($fm[4]).'|';
					if(isset($fm[5]) && $fm[5]!='') $fam_info1 .= '|'.addslashes($fm[5]).'|';
					if(isset($fm[6]) && $fm[6]!='') $fam_info1 .= '|'.addslashes($fm[6]).'|';
					if(isset($fm[7]) && $fm[7]!='') $fam_info1 .= '|'.addslashes($fm[7]).'|';
					if(isset($fm[8]) && $fm[8]!='') $fam_info1 .= '|'.addslashes($fm[8]).'|';
					if(isset($fm[9]) && $fm[9]!='') $fam_info1 .= '|'.addslashes($fm[9]).'|';
					if(isset($fm[10]) && $fm[10]!='') $fam_info1 .= '|'.addslashes($fm[10]).'|';
					if(isset($fm[11]) && $fm[11]!='') $fam_info1 .= '|'.addslashes($fm[11]).'|';
				}
				elseif($x==1)
				{
					$fam_id2=$fm[0];
					$fam_desc2=addslashes($fm[1]);

					if(isset($fm[2]) && $fm[2]!='') $fam_info2= '|'.addslashes($fm[2]).'|';
					if(isset($fm[3]) && $fm[3]!='') $fam_info2 .= '|'.addslashes($fm[3]).'|';
					if(isset($fm[4]) && $fm[4]!='') $fam_info2 .= '|'.addslashes($fm[4]).'|';
					if(isset($fm[5]) && $fm[5]!='') $fam_info2 .= '|'.addslashes($fm[5]).'|';
					if(isset($fm[6]) && $fm[6]!='') $fam_info2 .= '|'.addslashes($fm[6]).'|';
					if(isset($fm[7]) && $fm[7]!='') $fam_info2 .= '|'.addslashes($fm[7]).'|';
					if(isset($fm[8]) && $fm[8]!='') $fam_info2 .= '|'.addslashes($fm[8]).'|';
					if(isset($fm[9]) && $fm[9]!='') $fam_info2 .= '|'.addslashes($fm[9]).'|';
					if(isset($fm[10]) && $fm[10]!='') $fam_info2 .= '|'.addslashes($fm[10]).'|';
					if(isset($fm[11]) && $fm[11]!='') $fam_info2 .= '|'.addslashes($fm[11]).'|';
				}
				elseif($x==2)
				{
					$fam_id3=$fm[0];
					$fam_desc3=addslashes($fm[1]);

					if(isset($fm[2]) && $fm[2]!='') $fam_info3= '|'.addslashes($fm[2]).'|';
					if(isset($fm[3]) && $fm[3]!='') $fam_info3 .= '|'.addslashes($fm[3]).'|';
					if(isset($fm[4]) && $fm[4]!='') $fam_info3 .= '|'.addslashes($fm[4]).'|';
					if(isset($fm[5]) && $fm[5]!='') $fam_info3 .= '|'.addslashes($fm[5]).'|';
					if(isset($fm[6]) && $fm[6]!='') $fam_info3 .= '|'.addslashes($fm[6]).'|';
					if(isset($fm[7]) && $fm[7]!='') $fam_info3 .= '|'.addslashes($fm[7]).'|';
					if(isset($fm[8]) && $fm[8]!='') $fam_info3 .= '|'.addslashes($fm[8]).'|';
					if(isset($fm[9]) && $fm[9]!='') $fam_info3 .= '|'.addslashes($fm[9]).'|';
					if(isset($fm[10]) && $fm[10]!='') $fam_info3 .= '|'.addslashes($fm[10]).'|';
					if(isset($fm[11]) && $fm[11]!='') $fam_info3 .= '|'.addslashes($fm[11]).'|';
				}
				elseif($x==3)
				{
					$fam_id4=$fm[0];
					$fam_desc4=addslashes($fm[1]);

					if(isset($fm[2]) && $fm[2]!='') $fam_info4= '|'.addslashes($fm[2]).'|';
					if(isset($fm[3]) && $fm[3]!='') $fam_info4 .= '|'.addslashes($fm[3]).'|';
					if(isset($fm[4]) && $fm[4]!='') $fam_info4 .= '|'.addslashes($fm[4]).'|';
					if(isset($fm[5]) && $fm[5]!='') $fam_info4 .= '|'.addslashes($fm[5]).'|';
					if(isset($fm[6]) && $fm[6]!='') $fam_info4 .= '|'.addslashes($fm[6]).'|';
					if(isset($fm[7]) && $fm[7]!='') $fam_info4 .= '|'.addslashes($fm[7]).'|';
					if(isset($fm[8]) && $fm[8]!='') $fam_info4 .= '|'.addslashes($fm[8]).'|';
					if(isset($fm[9]) && $fm[9]!='') $fam_info4 .= '|'.addslashes($fm[9]).'|';
					if(isset($fm[10]) && $fm[10]!='') $fam_info4 .= '|'.addslashes($fm[10]).'|';
					if(isset($fm[11]) && $fm[11]!='') $fam_info4 .= '|'.addslashes($fm[11]).'|';
				}
				elseif($x==4)
				{
					$fam_id5=$fm[0];
					$fam_desc5=addslashes($fm[1]);

					if(isset($fm[2]) && $fm[2]!='') $fam_info5= '|'.addslashes($fm[2]).'|';
					if(isset($fm[3]) && $fm[3]!='') $fam_info5 .= '|'.addslashes($fm[3]).'|';
					if(isset($fm[4]) && $fm[4]!='') $fam_info5 .= '|'.addslashes($fm[4]).'|';
					if(isset($fm[5]) && $fm[5]!='') $fam_info5 .= '|'.addslashes($fm[5]).'|';
					if(isset($fm[6]) && $fm[6]!='') $fam_info5 .= '|'.addslashes($fm[6]).'|';
					if(isset($fm[7]) && $fm[7]!='') $fam_info5 .= '|'.addslashes($fm[7]).'|';
					if(isset($fm[8]) && $fm[8]!='') $fam_info5 .= '|'.addslashes($fm[8]).'|';
					if(isset($fm[9]) && $fm[9]!='') $fam_info5 .= '|'.addslashes($fm[9]).'|';
					if(isset($fm[10]) && $fm[10]!='') $fam_info5 .= '|'.addslashes($fm[10]).'|';
					if(isset($fm[11]) && $fm[11]!='') $fam_info5 .= '|'.addslashes($fm[11]).'|';
				}
			} */
			$equivalente='';
			// for($x=0; $x<count($EQUIVALENTES); $x++)
			// {
				// $equivalente .= '|'.$EQUIVALENTES[$x].'|';
			// }

			$sql="INSERT INTO products_sync(
					ID_SYNC,
					Data_Criado,
					Data_Alterado,
					REF,
					Designacao,
					PVP1,
					PVP2,
					PVP3,
					PVP4,
					PVP5,
					PrecoPromo1,
					PrecoPromo2,
					PrecoPromo3,
					PrecoPromo4,
					PrecoPromo5,
					Stock,
					Destaque,
					Novidade,
					Promo,
					ID_Marca,
					Tipo,
					Hottags,
					Peso,
					usado,
					Flag,
					IVA,
					IVA_INFO,
					fam_id1,
					fam_id2,
					fam_id3,
					fam_id4,
					fam_id5,
					fam_desc1,
					fam_desc2,
					fam_desc3,
					fam_desc4,
					fam_desc5,
					fam_level,
					Marca,
					InformationField1,
					InformationField2,
					InformationField3,
					InformationField4,
					InformationField5,
					InformationField6,
					InformationField7,
					InformationField8,
					InformationField9,
					InformationField10,
					Equivalentes,
					GRAU,
					TaxableGroupID,
					ItemTax
				) VALUES (
					'$ID_SYNC',
					'$Data_Criado',
					'$Data_Alterado',
					'$REF',
					'$Designacao',
					'$PVP1',
					'$PVP2',
					'$PVP3',
					'$PVP4',
					'$PVP5',
					'$PrecoPromo1',
					'$PrecoPromo2',
					'$PrecoPromo3',
					'$PrecoPromo4',
					'$PrecoPromo5',
					'$Stock',
					'$Destaque',
					'$Novidade',
					'$Promo',
					'$ID_Marca',
					'$Tipo',
					'$Hottags',
					'$Peso',
					'$usado',
					'$Flag',
					'$ItemTax',
					'$IVA_INFO',
					'$fam_id1',
					'$fam_id2',
					'$fam_id3',
					'$fam_id4',
					'$fam_id5',
					'$fam_desc1',
					'$fam_desc2',
					'$fam_desc3',
					'$fam_desc4',
					'$fam_desc5',
					'$Level',
					'$Marca',
					'".$fam_info1."',
					'".$fam_info2."',
					'".$fam_info3."',
					'".$fam_info4."',
					'".$fam_info5."',
					'',
					'',
					'',
					'',
					'',
					'".$equivalente."',
					'".$GRAU."',
					'".$TaxableGroupID."',
					'".$ItemTax."'
				)";
			$res=Runquery($db_link,$DB_name,$sql);
		}

		// unlink($file);

		exec('php '.$path.'crons/sync_prods.php > /dev/null &');
	}
}
else
{
	echo 'Nao tem permissoes para aceder a este ficheiro.';
}
?>