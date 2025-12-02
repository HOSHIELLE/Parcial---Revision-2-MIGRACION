<?php
class mod_db
{
    private $db;
    private $setting_file = "setting.inc.php";
    private $perpage = 5;
    private $total;
    private $pagecut_query;
    private $debug = false;

    public function __construct()
    {
        $this->connection();
    }

    private function connection()
    {
        include_once($this->setting_file);
        global $sql_host, $sql_name, $sql_user, $sql_pass;

        $dsn = "mysql:host=$sql_host;dbname=$sql_name;charset=utf8";
        try {
            $this->db = new PDO($dsn, $sql_user, $sql_pass);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Error de conexión: " . $e->getMessage();
            exit;
        }
    }

    public function disconnect()
    {
        $this->db = null;
    }

    public function insert($tb_name, $cols, $val, $astriction = "")
    {
        $cols = $cols ? "($cols)" : "";
        $sql = "INSERT INTO $tb_name $cols VALUES ($val)";
        return $this->executeQuery($sql, $astriction) !== null;
    }

    public function update($tb_name, $string, $astriction)
    {
        $sql = "UPDATE $tb_name SET $string";
        return $this->executeQuery($sql, $astriction) !== null;
    }

    public function del($tb_name, $astriction)
    {
        $sql = "DELETE FROM $tb_name";
        if ($astriction) $sql .= " WHERE $astriction";
        return $this->executeQuery($sql) !== null;
    }

    public function query($string)
    {
        return $this->executeQuery($string);
    }

    public function nums($string = "", $stmt = null)
    {
        if ($string) $stmt = $this->query($string);
        $this->total = $stmt ? $stmt->rowCount() : 0;
        return $this->total;
    }

    public function objects($string = "", $stmt = null)
    {
        if ($string) $stmt = $this->query($string);
        return $stmt ? $stmt->fetch(PDO::FETCH_OBJ) : null;
    }

    public function insert_id()
    {
        return $this->db->lastInsertId();
    }

    public function page_cut($string, $nowpage = 0)
    {
        $start = $nowpage ? ($nowpage - 1) * $this->perpage : 0;
        return "$string LIMIT $start, $this->perpage";
    }

    public function show_page_cut($string = "", $num = "", $url = "")
    {
        $nowpage = $_REQUEST['nowpage'] ?? 1;
        $this->total = $string ? $this->nums($string) : $num;
        $pages = ceil($this->total / $this->perpage);
        $pagecut = "";

        for ($i=1; $i <= $pages; $i++) {
            $pagecut .= ($i == $nowpage) ? "$i " :
            "<a href='$url&nowpage=$i'>$i</a> ";
        }

        return $pagecut;
    }

    private function executeQuery($sql, $astriction = "")
    {
        try {
            if ($astriction) $sql .= " WHERE $astriction";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt;
        } catch (PDOException $e) {
            echo "Error en consulta: " . $e->getMessage();
            return null;
        }
    }
}
?>
