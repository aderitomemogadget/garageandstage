<?php
?>var CreateTb1 = "CREATE TABLE IF NOT EXISTS products (ID integer PRIMARY KEY AUTOINCREMENT, ProdID integer ,Ref text NOT NULL, Cabecalho text, Lang text, Texto1 text, Texto2 text, Texto3 text, Texto4 text)";

var db = openDatabase("GarageStage", "1.0", "GarageStage", 200000); // Open SQLite Database

$(window).load(function()
{
  initDatabase();
});

function createTable() // Function for Create Table in SQLite.
{

  db.transaction(function(tx)
  {
    //tx.executeSql("DROP TABLE products");

    tx.executeSql(CreateTb1, [], tblonsucc, tblonError);
    //Vamos carregar todos os produtos para BD
    <?php
    global $path;
    $path="../../../core/";
    //include $path."core_files.php";
    require_once $path.'settings.php';
    require_once $path.'seguranca.php';
    require_once $path.'db_engine.php';
    require_once $path.'settings_modulos.php';
    require_once $path.'sessions_engine.php';
    require_once $path.'global.php';
    require_once $path.'admin_engine.php';

    // MODULOS
    require_once $path.'portes.php';
    require_once $path.'media.php';
    require_once $path.'menus.php';
    require_once $path.'seo.php';
    require_once $path.'linguas.php';
    require_once $path.'gd.php';
    require_once $path.'search.php';
    require_once $path.'special.php';
    require_once $path.'logins.php';
    require_once $path.'produtos.php';
    require_once $path.'promocoes.php';
    require_once $path.'templates.php';
    require_once $path.'filtros.php';
    require_once $path.'return_filtros.php';


    global $DB_host,$DB_user,$DB_pass,$DB_name,$site_lang;
    $db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
    $rs=new DataObj;
    $sql = "SELECT p.ID,p.Ref,pl.Cabecalho,pl.Texto1,pl.Texto2,pl.Texto3,pl.Texto4 FROM products p INNER JOIN products_lang AS pl ON pl.ID_PAI=p.ID WHERE p.Aproved=1 AND pl.Lang='{$GLOBALS['site_lang']}' GROUP BY p.ID ORDER BY pl.Cabecalho ASC ";
    $rs->db_open($db_link, $GLOBALS['DB_name'], $sql);
    if (!$rs->EOF())
    {
        while (!$rs->EOF())
        {
            $ID= addslashes(preg_replace( "/\r|\n/", "", $rs->db_data['ID']));
            $Ref= addslashes(preg_replace( "/\r|\n/", "", $rs->db_data['Ref']));
            $C= addslashes(preg_replace( "/\r|\n/", "", $rs->db_data['Cabecalho']));
            $T1=addslashes(preg_replace( "/\r|\n/", "", $rs->db_data['Texto1']));
            $T2=addslashes(preg_replace( "/\r|\n/", "", $rs->db_data['Texto2']));
            $T3=addslashes(preg_replace( "/\r|\n/", "", $rs->db_data['Texto3']));
            $T4=addslashes(preg_replace( "/\r|\n/", "", $rs->db_data['Texto4']));



            echo 'insertquery("insert into products(ProdID,Ref,Cabecalho,Texto1,Texto2,Texto3,Texto4,Lang) values(\''.$ID.'\',\''.$Ref.'\',\''.$C.'\',\''.$T1.'\',\''.$T2.'\',\''.$T3.'\',\''.$T4.'\',\''.$GLOBALS['site_lang'].'\')",insert_ok);'."\n";
            $rs->db_next();
        }
    }
    $rs->db_close();




    ?>
    //insertquery(query,insert_ok);

  }, tranonError, tranonSucc);
}

function insert_ok()
{

}



function initDatabase() // Function Call When Page is ready.
{
  try
  {
    if (!window.openDatabase) // Check browser is supported SQLite or not.
    {
      alert('Databases are not supported in your device');
    }
    else
    {
      createTable(); // If supported then call Function for create table in SQLite
    }
  }
  catch (e)
  {
    if (e == 2)
    {
      // Version number mismatch.
      console.log("Invalid database version.");
    }
    else
    {
      console.log("Unknown error " + e + ".");
    }
    return;
  }
}

//******** DEBUG
function tblonsucc()
{
  console.info("Your table created successfully");
}

function tblonError()
{
  console.error("Error while creating the tables");
}

function tranonError(err)
{
  console.error("Error processing SQL: " + err.code);
}

function tranonSucc()
{
  console.info("Transaction Success");
}

//Query:
function insertonError(){}
function insertquery(query, succ_fun)
{
  db.transaction(function(tx)
  {
    tx.executeSql(query, [], eval(succ_fun), insertonError);
  });
}



function deleteonError(){}
function deletedata(query, succ_fun)
{
  db.transaction(function(tx)
  {
    tx.executeSql(query, [], eval(succ_fun), deleteonError);
  });
}



function updateonError(){}
function updatedata(query, succ_fun)
{
  db.transaction(function(tx)
  {
    tx.executeSql(query, [], eval(succ_fun), updateonError);
  });
}




function selectitems(query, succ_fun) // Function For Retrive data from Database Display records as list
{
  db.transaction(function(tx)
  {
    tx.executeSql(query, [], function(tx, result)
    {
      eval(succ_fun)(result.rows);
    });
  });
}

/*var db;
document.addEventListener("deviceready", onDeviceReady, false);
function onDeviceReady() {
    db = window.openDatabase("GarageStage", "1.0", "GarageStage DB", 200000);
    var current_prod_id = 0;

    //*******
    db.transaction(function (tx) {
        createProducts(tx);
    });
}

function transaction_success(tx, result) {
    //console.log(result);
}
function errorCB(tx, err) {
    alert("Error processing SQL: " + err.message);
}

function createProducts(tx) {

    var sql = "CREATE TABLE products (ID integer PRIMARY KEY AUTOINCREMENT, Ref text NOT NULL, Cabecalho text, Lang text, Texto1 text, Texto2 text, Texto3 text, Texto4 text)";
    tx.executeSql(sql);

}
function dropProducts(tx) {
    tx.executeSql("DROP TABLE products");
}

function grava_produto(id, qty, size)
{
    db.transaction(function (tx) {
        productsItemsInsertOrUpdate(tx, id, qty, size);
    });

}
function productsItemsInsertOrUpdate(tx, id, qty, size) {
    var ref = getRefByProductId(id);
    temp_tot += qty;

    var sql = "SELECT * FROM products WHERE product_id = ? AND order_id = ? AND size = ?";

    console.log(sql);

    tx.executeSql(sql, [id, current_order_id, size], function (tx, rs) {
        if (rs.rows.length) {
            var row = rs.rows.item(0);
            sql = "UPDATE products SET qty = " + qty + " WHERE id = " + row['id'];

            console.log(sql);
        }
        else {
            var preco = produtos[ref][2];
            sql = "INSERT INTO products (order_id, product_id, ref, name, qty, size, value, created_at) VALUES (" + current_order_id + ", " + id + ", '" + ref + "', '" + produtos[ref][1] + "', " + qty + ", '" + size + "', " + preco + ", DATETIME('now','localtime'))";
        }
        //console.log(sql);
        tx.executeSql(sql, [], function (tx, rs) {
        }, errorCB);

    }, errorCB);
}
*/