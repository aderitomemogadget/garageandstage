<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
header('Content-Type: application/csv');
header('Content-Disposition: attachment; filename=garage-'.date('dmy-his').'.csv');
header('Pragma: no-cache');
//echo '<pre>';

include "settings.inc.php";
global $DB_host, $db_link, $DB_name, $DB_user, $DB_pass;
$db_link = db_opendb_conection($DB_host, $DB_user, $DB_pass);
$rs = new DataObj;
$rsI = new DataObj;
ini_set('display_errors', 'on');
error_reporting(E_ALL);
$sql = "select Ref_Ass,c.Cabecalho,Texto1,d.ID,obj_pvp 
    from products d 
    left join products_families a using(ID)
    left join products_lang c on d.ID=c.ID_PAI
    left join products_families_lang b on b.ID_PAI=d.ID 
    left join products_objs pr on pr.obj_type_id=d.ID
    left join olx_product op on (d.ID=op.id)
    where d.Aproved=1
    ";
if($_GET['category']>0){
    $category= ceil($_GET['category']);
    $sql .=" and op.category_id='$category' ";
}

$rs->db_open($db_link, $DB_name, $sql);

function trataStr($str) {
    return strip_tags(str_replace(',', '', str_replace(chr(10), '', str_replace(chr(13), '', $str))));
}

$linha[] = 'id,title,description,external_id,location_city,location_district,images,price_value,price_currency';
while (!$rs->EOF()) {
    $v = $rs->db_data;

    $sql = "select * from products_images where ID_ORG='{$rs->db_data['ID']}'";
    
    $rsI->db_open($db_link, $DB_name, $sql);
    $imagem = array();
    while (!$rsI->EOF()) {
        $imagem[] = 'https://www.garageandstage.com/files/products/' . $rsI->db_data['ID_ORG'] . '_' . $rsI->db_data['Ordem'] . '.' . $rsI->db_data['img_ext'];
        $rsI->db_next();
    }
    if (migration_count($imagem) > 0) {
        $imagem = migration_implode('|', $imagem);
    } else {
        $imagem = '';
    }

    $linha[] = $v['Ref_Ass'] . ',' . strip_tags($v['Cabecalho']) . ',' . trataStr($v['Texto1']) . ',' . $v['ID'] . ',13643793,,' . $imagem . ',' . $v['obj_pvp'] . ',EUR';
    
    $rs->db_next();
}
echo migration_implode(PHP_EOL, $linha);
