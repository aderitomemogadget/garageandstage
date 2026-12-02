<?php
$path=dirname( __FILE__ ) . '/../core/';
include $path.'core_files.php';
global $DB_host,$DB_user,$DB_pass,$DB_name;
$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
$rs=new DataObj;
$rs2=new DataObj;
// $sql='SELECT * FROM products where Aproved=1 and TXPV_Data < CURDATE() Order by Data_criacao desc';
$sql='SELECT ID, Ref, Data_criacao,Data_ultimo_desconto,Desconto_percentagem,Importancia,visitas FROM products where Aproved=1 Order by Data_criacao desc';
$rs->db_open($db_link,$DB_name,$sql);
while(!$rs->EOF())
{
	$IDb=$rs->db_data['ID'];
	$data_criacao=$rs->db_data['Data_criacao']; // é necessário obter este valor da base de dados
	$data_ultimo_desconto=$rs->db_data['Data_ultimo_desconto']; // é necessário obter este valor da base de dados
	$percentagem_ultimo_desconto=$rs->db_data['Desconto_percentagem']; // é necessário obter este valor da base de dados
	$peso=$rs->db_data['Importancia']; // é necessário obter este valor da base de dados, representa a importancia deste produto em relação aos restantes, é um valor inserido via backoffice
	$NV=$rs->db_data['visitas'];
	$Ref=$rs->db_data['Ref'];

	$sql='SELECT count(ID) as Total FROM encomendas_produtos where Ref="'.$Ref.'"';
	$rs2->db_open($db_link,$DB_name,$sql);
	if(!$rs2->EOF()) $NE=$rs2->db_data['Total'];
	$rs2->db_close();

	if($NE==0 && $NV > 0) $NE=1;

	$N=4;
	if($data_criacao==date('Y-m-d'))$N=1; // Hoje
	if($data_criacao==date("Y-m-d",strtotime(date("Y-m-d",strtotime(date("Y-m-d"))." -1 day")))) $N=2; // ontem
	if($data_criacao==date("Y-m-d",strtotime(date("Y-m-d",strtotime(date("Y-m-d"))." -2 day")))) $N=3; // anteontem

	$D=4;
	if($data_ultimo_desconto==date('Y-m-d'))$D=1; // Hoje
	if($data_ultimo_desconto==date("Y-m-d",strtotime(date("Y-m-d",strtotime(date("Y-m-d"))." -1 day")))) $D=2; // ontem
	if($data_ultimo_desconto==date("Y-m-d",strtotime(date("Y-m-d",strtotime(date("Y-m-d"))." -2 day")))) $D=3; // anteontem

	if($NV == 0) $CPM=0;
	else $CPM=($NE/$NV) * 0.5; //************** 50 %
	$N=(4-$N) * 0.1;//************************ 10 %
	$D=(4-$D) * $percentagem_ultimo_desconto * 0.1;//************************ 10 %
	$P=$peso * 0.2;//************************ 20 %

	$TXPV=$CPM + $N + $D + $P;
	// echo 'TXPV: ' . $TXPV.'<br /><br />';
	$sql='update products set TXPV_Data="'.date('Y-m-d').'", TXPV='.$TXPV.' where ID='.$IDb;
	$res=Runquery($db_link,$DB_name,$sql);
	$rs->db_next();
}
$rs->db_close();
?>