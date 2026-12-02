<?php
// Shared PDO implementation of the existing DataObj contract for PHP 8.
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) { exit; }
require_once __DIR__ . '/legacy_php8.php';
if (function_exists('migration_apply_config')) { migration_apply_config(); }
if (!class_exists('DataObj', false)) {
    #[AllowDynamicProperties]
    class DataObj {
        public $db_link = null;
        public $db_res = false;
        public $db_name = '';
        public $db_data = false;
        public $query = '';
        public $sSQLquery = '';
        public $db_pos = 0;
        public $db_rows = 0;
        public $db_params = array();
        private $rows = array();
        public function getrows() { return $this->db_rows; }
        public function db_open($db_link = 0, $db_name = '', $query = '') {
            if ($db_link instanceof PDO) { $this->db_link = $db_link; }
            if (!$this->db_link) { $this->db_link = db_opendb_conection(); }
            if ($db_name !== '') { $this->db_name = $db_name; }
            if (is_string($query) && $query !== '') { $this->sSQLquery = $query; }
            $this->query = $this->sSQLquery;
            $GLOBALS['migration_last_query'] = $this->query;
            legacy_pdo_select_db($this->db_name, $this->db_link);
            try {
            if (trim((string)$this->query)==='') { /* migration_empty_legacy_query */
                $this->db_res=false; $this->rows=array(); $this->db_rows=0; $this->db_pos=0; $this->db_data=false; return false;
            }
            $this->db_res = $this->db_link->prepare(unti_sql_injection($this->query));
            foreach ((array)$this->db_params as $key => $value) { db_bindParam($this->db_res, $key, $value); }
            $this->db_res->execute();
            $this->rows = $this->db_res->columnCount() ? $this->db_res->fetchAll(PDO::FETCH_BOTH) : array();
            $this->db_rows = count($this->rows);
            $this->db_pos = 0;
            $this->db_data = $this->rows[0] ?? false;
            return $this->db_res;
            } catch (PDOException $migrationSqlError) {
                // PHP 5 mysql_query returned false for optional legacy-schema gaps.
                $GLOBALS['migration_legacy_sql_failure'] = array('sqlstate'=>$migrationSqlError->getCode(),'message'=>$migrationSqlError->getMessage());
                error_log('[migration_legacy_sql_failure] SQLSTATE '.$migrationSqlError->getCode());
                $this->db_res=false; $this->rows=array(); $this->db_rows=0; $this->db_pos=0; $this->db_data=false;
                return false;
            }
        }
        public function db_close($c = 0) {
            if ($this->db_res instanceof PDOStatement) { $this->db_res->closeCursor(); }
            // Existing callers read the fetched row after closing the cursor.
            $this->db_res = false; $this->rows = array(); $this->db_rows = 0;
            if ($c) { $this->db_link = null; }
        }
        public function db_next() { if (!$this->EOF()) { ++$this->db_pos; } $this->db_data = $this->rows[$this->db_pos] ?? false; }
        public function db_prev() { --$this->db_pos; $this->db_data = $this->rows[$this->db_pos] ?? false; }
        public function EOF() { return $this->db_pos >= $this->db_rows ? 1 : 0; }
        public function BOF() { return $this->db_pos < 0 ? 1 : 0; }
        public function first() { $this->db_pos = 0; $this->db_data = $this->rows[0] ?? false; }
        public function last() { $this->db_pos = $this->db_rows - 1; $this->db_data = $this->rows[$this->db_pos] ?? false; }
        public function clear() { $this->rows = array(); $this->db_data = array(); $this->sSQLquery = ''; $this->db_rows = 0; $this->db_pos = 0; $this->db_params = array(); }
        public function bind_params($params) { $this->db_params = (array)$params; }
        public function beginTransaction() { return $this->db_link->beginTransaction(); }
        public function endTransaction() { return $this->db_link->commit(); }
        public function cancelTransaction() { return $this->db_link->rollBack(); }
    }
}
if (!function_exists('legacy_pdo_connection')) {
    function legacy_pdo_connection($link = null) {
        if ($link instanceof PDO) { return $link; }
        return db_opendb_conection();
    }
    function db_opendb_conection($server = '', $user = '', $password = '', $database = '') {
        global $DB_host, $DB_user, $DB_pass, $DB_name;
        static $connections = array();
        $runtime = $GLOBALS['migration_database'] ?? null;
        if ($runtime) {
            $server = $runtime['host']; $user = $runtime['username']; $password = $runtime['password'];
            $database = legacy_pdo_database($database ?: $runtime['database']);
        } else {
            $server = $server ?: $DB_host; $user = $user ?: $DB_user;
            $password = $password !== '' ? $password : $DB_pass; $database = $database ?: $DB_name;
        }
        $key = hash('sha256', $server . "\0" . $user . "\0" . $database . "\0" . $password);
        if (!isset($connections[$key])) {
            $charset = $runtime['charset'] ?? 'utf8';
            $dsn = 'mysql:host=' . $server . ';dbname=' . $database . ';charset=' . $charset;
            $connections[$key] = new PDO($dsn, $user, $password, array(
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_BOTH,
                PDO::ATTR_EMULATE_PREPARES => true,
                PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true,
                PDO::ATTR_STRINGIFY_FETCHES => true,
            ));
        }
        $GLOBALS['last_conection'] = $connections[$key];
        return $connections[$key];
    }
    function legacy_pdo_database($name) { return $GLOBALS['migration_schema_map'][$name] ?? $name; }
    function legacy_pdo_select_db($name, $link = null) {
        if ($name === '' || $name === null) { return true; }
        $name = legacy_pdo_database($name);
        if (!preg_match('/^[A-Za-z0-9_.-]+$/D', $name)) { throw new InvalidArgumentException('Invalid database identifier'); }
        legacy_pdo_connection($link)->exec('USE `' . str_replace('`', '``', $name) . '`');
        return true;
    }
    function unti_sql_injection($sql) {
        // Preserve the legacy filter while callers are migrated to bound values.
        $remove = $GLOBALS['migration_legacy_filter'] ?? array('1=1--', "'a'='a", '"a"="a');
        return str_replace($remove, '', (string)$sql);
    }
    function db_bindParam($stmt, $key, $value, $type = null) {
        $type = $type ?? (is_int($value) ? PDO::PARAM_INT : (is_bool($value) ? PDO::PARAM_BOOL : (is_null($value) ? PDO::PARAM_NULL : PDO::PARAM_STR)));
        return $stmt->bindValue($key, $value, $type);
    }
    function count_params($query) { preg_match_all('/\s*\w+\s*[=<>]\s*\:(\w+)/', (string)$query, $matches); return count($matches[1]); }
    function beginTransaction($link) { return $link->beginTransaction(); }
    function endTransaction($link) { return $link->commit(); }
    function cancelTransaction($link) { return $link->rollBack(); }
    function Runquery($link = 0, $database = '', $sql = '', $params = array()) {
        $link = legacy_pdo_connection($link); legacy_pdo_select_db($database, $link);
        // DROP IF EXISTS is a no-op when an optional legacy cache table is absent.
        // Checking first preserves that contract without granting application DDL rights.
        if (preg_match('/^\s*DROP\s+TABLE\s+IF\s+EXISTS\s+`?([A-Za-z0-9_]+)`?\s*;?\s*$/i', (string)$sql, $missingTable)) {
            $tableCheck = $link->prepare('SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=?');
            $tableCheck->execute(array($missingTable[1]));
            if (!$tableCheck->fetchColumn()) { return $link->query('SELECT 1'); }
        }
        $stmt = $link->prepare(unti_sql_injection($sql));
        foreach ((array)$params as $key => $value) { db_bindParam($stmt, $key, $value); }
        $stmt->execute();
        $GLOBALS['db_last_insert_id'] = $link->lastInsertId();
        $GLOBALS['db_affected_rows'] = $stmt->rowCount();
        if (!empty($GLOBALS['admin_id'])) { save_log($sql, $GLOBALS['admin_id']); }
        return $stmt;
    }
    function db_closedb_conection($link) { return true; }
    function db_error($link = null) { $e = legacy_pdo_connection($link)->errorInfo(); return ($e[0] ?? '') . ': ' . ($e[2] ?? ''); }
    function db_get_last_insert_id($link = null) { return legacy_pdo_connection($link)->lastInsertId(); }
    function db_real_escape_string($value, $link = null) { return substr(legacy_pdo_connection($link)->quote((string)$value), 1, -1); }
    function db_list_fields($database = '', $table = '', $link = null) {
        $link = legacy_pdo_connection($link); legacy_pdo_select_db($database, $link);
        if (!preg_match('/^[A-Za-z0-9_]+$/D', $table)) { throw new InvalidArgumentException('Invalid table identifier'); }
        $GLOBALS['migration_fields_statement'] = $link->query('SELECT * FROM `' . $table . '` LIMIT 0');
        return $GLOBALS['migration_fields_statement'];
    }
    function legacy_pdo_metadata($statement, $index) { return ($statement instanceof PDOStatement ? $statement : $GLOBALS['migration_fields_statement'])->getColumnMeta((int)$index); }
    function db_field_name($statement, $index) { return legacy_pdo_metadata($statement, $index)['name'] ?? ''; }
    function Field_len($statement, $index) { return legacy_pdo_metadata($statement, $index)['len'] ?? 0; }
    function Field_type($statement, $index) { return legacy_pdo_metadata($statement, $index)['native_type'] ?? ''; }
    function db_num_fields($statement) { return ($statement instanceof PDOStatement ? $statement : $GLOBALS['migration_fields_statement'])->columnCount(); }
    function save_log($sql, $user) {
        $folder = ($GLOBALS['site_shell_url'] ?? '') . 'files/bk';
        if (is_dir($folder)) { file_put_contents($folder . '/log' . date('Ymd'), $user . ';' . $sql . "\n\n", FILE_APPEND | LOCK_EX); }
    }
    function sql($params = array(), $table = '', $type = 'I', $where = array()) {
        foreach (array_merge(array($table), array_keys($params), array_keys($where)) as $name) {
            if (!preg_match('/^:?[A-Za-z0-9_]+$/D', (string)$name)) { throw new InvalidArgumentException('Invalid SQL identifier'); }
        }
        if ($type === 'I') { return 'INSERT INTO ' . $table . '(' . implode(',', array_map(function($k) { return ltrim($k, ':'); }, array_keys($params))) . ') VALUES (' . implode(',', array_keys($params)) . ')'; }
        $set = array(); foreach ($params as $key => $value) { $set[] = ltrim($key, ':') . '=' . $key; }
        $conditions = array(); foreach ($where as $key => $value) { $conditions[] = ltrim($key, ':') . '=' . $key; }
        if (!$conditions) { throw new InvalidArgumentException('Update requires a condition'); }
        return 'UPDATE ' . $table . ' SET ' . implode(', ', $set) . ' WHERE ' . implode(' AND ', $conditions);
    }
    function flatten_sql(array $array) { $out = array(); array_walk_recursive($array, function($x) use (&$out) { $out[] = $x; }); return $out; }
    function interpolateQuery($query, $params) {
        foreach ((array)$params as $key => $value) {
            $format = function($v) { return $v === null ? 'NULL' : (is_numeric($v) ? (string)$v : legacy_pdo_connection()->quote((string)$v)); };
            $literal = is_array($value) ? implode(',', array_map($format, $value)) : $format($value);
            $pattern = is_int($key) ? '/\?/' : '/:' . preg_quote(ltrim($key, ':'), '/') . '\b/';
            $query = preg_replace_callback($pattern, function() use ($literal) { return $literal; }, $query, 1);
        }
        return $query;
    }
    // Explicitly named bridges for the remaining procedural call sites.
    function legacy_pdo_query($sql, $link = null) { return legacy_pdo_connection($link)->query($sql); }
    function legacy_pdo_fetch_array($stmt, $mode = PDO::FETCH_BOTH) { return $stmt->fetch($mode); }
    function legacy_pdo_fetch_assoc($stmt) { return $stmt->fetch(PDO::FETCH_ASSOC); }
    function legacy_pdo_fetch_row($stmt) { return $stmt->fetch(PDO::FETCH_NUM); }
    function legacy_pdo_fetch_object($stmt, $class = 'stdClass', $args = array()) { return $stmt->fetchObject($class, $args); }
    function legacy_pdo_num_rows($stmt) { return $stmt->rowCount(); }
    function legacy_pdo_free_result($stmt) { return $stmt->closeCursor(); }
    function legacy_pdo_data_seek($stmt, $row) { $stmt->execute(); for ($i = 0; $i < $row; $i++) { $stmt->fetch(); } return true; }
    function legacy_pdo_set_charset($charset, $link = null) { if (!preg_match('/^[A-Za-z0-9_]+$/D', $charset)) { return false; } legacy_pdo_connection($link)->exec('SET NAMES ' . $charset); return true; }
    function legacy_pdo_affected_rows($link = null) { return $GLOBALS['db_affected_rows'] ?? 0; }
    function legacy_pdo_errno($link = null) { return legacy_pdo_connection($link)->errorInfo()[1] ?? 0; }
    function legacy_pdo_error($link = null) { return legacy_pdo_connection($link)->errorInfo()[2] ?? ''; }
    function legacy_pdo_result($stmt, $row, $field = 0) { legacy_pdo_data_seek($stmt, $row); $data = $stmt->fetch(PDO::FETCH_BOTH); return $data[$field] ?? false; }
}
