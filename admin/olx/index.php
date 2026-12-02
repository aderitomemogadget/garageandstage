<?php
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

$path = dirname(__FILE__) . '/../../core/';
require_once $path . 'core_files.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(0);


echo 'GRAVANDO TOKEN...<br> em breve será redirecionado....<br>caso não seja redirecionado <a href="/admin/products/list.php">click aqui</a>';

global $DB_host, $DB_user, $DB_pass, $DB_name;
$db_link = db_opendb_conection($DB_host, $DB_user, $DB_pass);
$rs = new DataObj;
$code = addslashes($_GET['code']);
Runquery($db_link, $DB_name, "update olx set token='$code'");
?>
<script>
    window.location.href = '/admin/products/list.php';
</script>