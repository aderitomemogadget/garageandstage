<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

$path = '../core/';
include $path . 'core_files.php';

global $DB_host, $DB_user, $DB_pass, $DB_name;
$db_link = \db_opendb_conection($DB_host, $DB_user, $DB_pass);
$rs = new DataObj;
$return = '';

ini_set('display-errors','on');
error_reporting(E_ALL);
switch ($_GET['mode']) {
    case 'saveCategory':
        $rs->db_open($db_link, $DB_name, "select * from olx_product where id='{$_POST['id']}'");
        if ($rs->db_data['id'] > 0) {
            Runquery($db_link,$DB_name,"update olx_product set category_id='{$_POST['category']}' where ID='{$_POST['id']}'");
        } else {
            Runquery($db_link,$DB_name,"INSERT into olx_product (id,category_id) values ('{$_POST['id']}','{$_POST['category']}')");
        }
        break;
    case 'gravacode':
        if($_POST['id']!='' && $_POST['code']!=''){
            $id= addslashes($_POST['id']);
            $code= addslashes($_POST['code']);
            $sql="update products set Ref_Ass='$code' where ID='$id'";
            Runquery($db_link,$DB_name,$sql);
            Runquery($db_link,$DB_name,"update olx_product set id_olx='$code' where id='$id'");
        }
        break;
    default:
        break;
}