<pre><?php
    $path = dirname(__FILE__) . '/../../core/';
    require_once $path . 'core_files.php';

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(0);


    echo 'PEGANDO CATEGORIAS...<br> em breve sera redirecionado....<br>caso nao seja redirecionado <a href="/admin/products/list.php">click aqui</a>';

    global $DB_host, $DB_user, $DB_pass, $DB_name;
    $db_link = db_opendb_conection($DB_host, $DB_user, $DB_pass);
    $rs = new DataObj;
    $code = addslashes($_GET['code']);
    
    
    $get_data_json = authenticate('https://www.olx.pt/api/open/oauth/token');
    $get_data_Array = json_decode($get_data_json, true);
    $token = $get_data_Array['access_token'];


    $get_data_json = callAPI_GET('https://www.olx.pt/api/partner/categories', $token);
    $get_data_Array = json_decode($get_data_json, true);
    print_r($get_data_Array);
    $i = $j = 0;
    foreach ($get_data_Array['data'] as $ind => $v) {
        $sql[$i][$j] = "('{$v['id']}','{$v['name']}','{$v['parent_id']}','{$v['photos_limit']}')";
        $j++; 
        if ($j == 200) {
            $i++;
            $j = 0;
        }
    }

    foreach ($sql as $ind => $v) {
        Runquery($db_link,$DB_name,"replace into olx_category values " . migration_implode(',', $v));
    }

    

    function authenticate($url) {
        // Initialise cURL
        $ch = curl_init($url);
        $actualUrl = $url;

        $data = array(
            "grant_type" => "client_credentials",
            "client_id" => "200151",
            "client_secret" => "iz3zepF7aWZRrCxtxexqxkpEZbGilwNeJH60MvldRwZQUqhi",
            "scope" => "v2 read write"
        );
        $data_string = json_encode($data);


        curl_setopt($ch, CURLOPT_URL, $actualUrl);

        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_VERBOSE, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER,
                array(
                    'Content-Type:application/json',
                    'Content-Length: ' . strlen($data_string)
                )
        );
        $server_output = curl_exec($ch);
        curl_close($ch);
        return $server_output;
    }

    function callAPI_GET($url, $token) {
        // Initialise cURL
        $ch = curl_init($url);
        $actualUrl = $url;
        curl_setopt($ch, CURLOPT_URL, $actualUrl);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        curl_setopt($ch, CURLOPT_VERBOSE, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER,
                array(
                    'Content-Type:application/json',
                    'Authorization: Bearer ' . $token,
                    'Version: 1'
                )
        );
        $server_output = curl_exec($ch);
        curl_close($ch);
        return $server_output;
    }

    function callAPI_POST($url, $token, $data_string) {
        // Initialise cURL
        $ch = curl_init($url);
        $actualUrl = $url;
        curl_setopt($ch, CURLOPT_URL, $actualUrl);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_VERBOSE, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER,
                array(
                    'Content-Type:application/json',
                    'Authorization: Bearer ' . $token,
                    'Content-Length: ' . strlen($data_string)
                )
        );
        $server_output = curl_exec($ch);
        curl_close($ch);
        return $server_output;
    }

    function clean_var_api($variable) {
        $variable = stripslashes(strip_tags(trim(rtrim($variable))));
        $variable = addslashes($variable);
        return $variable;
    }
    ?>

<script>
//    window.location.href = '/admin/products/list.php';
</script>