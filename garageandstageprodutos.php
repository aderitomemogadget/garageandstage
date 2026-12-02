<?php
header('Content-Type: text/html; charset=utf-8');
$includes_path = dirname( __FILE__ ).'/core/';

$path = dirname( __FILE__ ) . '/core/';
require_once $path . 'core_files.php';
$path2=dirname( __FILE__ ) . '/';

$site_lang='pt';

exec('rm -f /home/www/garageandstage.com/public_html/files/cache/*.*');
exec('rm -f /home/www.garageandstage.com/public_html/files/cache/products/*.*');
exec('rm -f /home/www.garageandstage.com/public_html/files/filtros/*.*');
exec('rm -f /home/www.garageandstage.com/public_html/files/tmp/*.*');


global $DB_host, $DB_user, $DB_pass, $DB_name, $site_http_url, $site_shell_url;
$hConn = db_opendb_conection($DB_host, $DB_user, $DB_pass);
$obj = new Dataobj;
$rec = new Dataobj;
$rec2 = new Dataobj;
$rec3 = new Dataobj;

$sql = '
    SELECT
        p.ID
    FROM
        products p
        INNER JOIN products_lang pl ON pl.ID_PAI = p.ID
    WHERE
        p.Aproved = 1
        AND pl.Cabecalho <> ""
        AND pl.Lang = "pt";

$rec->db_open($hConn, $DB_name, $sql);
$prods_tz = '';
$t = $rec->db_rows;

$site_http_url = 'https://www.garageandstage.com/';

while (!$rec->EOF()) {
    $prod_id = $rec->db_data['ID'];
    $t--;
    echo $t . " | ";
    $prods = get_produtc_info($prod_id);

    if ($prods !== NULL) {
        $prod_nome = htmlspecialchars_decode($prods['prod_nome']);
        
        $ref = $prods['prod_ref'];
        $EAN = $prods['Ref_Ean'];
        $marcax = $prods['prod_marca']['marca_nome'];
        $preco = $prods['prod_precos']['PVP'];
        $t_stock = $prods['prod_precos']['STOCK'];
        $prod_url = $site_http_url . seo('pages.php?page_id=' . $GLOBALS['products_page_id'], $prod_id, 2);

        if ($t_stock >= 2) {
            if (!$marcax) $marcax = 'OEM';
            
            $prods_tz .= $marcax . ';' . $ref . ';' . $EAN . ';' . $prod_nome . ';' . $preco . ';' . $prod_url . ';' . $t_stock . "\n";
        }
    }
    $rec->db_next();
}
$rec->db_close();

if ($prods_tz) {
    $myFile = $site_shell_url . "files/garageandstageprodutos.csv";

    if (file_exists($myFile)) unlink($myFile);
    $fh = fopen($myFile, 'w') or die("can't open file");
    
    fwrite($fh, "\xEF\xBB\xBF"); // Adiciona BOM UTF-8 para compatibilidade com Excel
    fwrite($fh, "Marca;Referência;EAN;Nome do Produto;Preço;URL;Stock\n"); // Cabeçalho
    fwrite($fh, $prods_tz);
    
    fclose($fh);
}