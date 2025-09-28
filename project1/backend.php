<?php
 
class Backend {
    private $servername = "localhost:3307";
    private $username = "root";
    private $password ="";
    private $db_name = "db_students";

    private $conn = "";
    private $conn_check = false;
    private $result = array();

    public function __construct()
    {
        if(!$this->conn_check){
            $this->conn = new mysqli($this->servername,$this->username,$this->password,$this->db_name);
            $this->conn_check = true;

            if($this->conn->connect_error)
            {
                echo "Connection error : ". $this->conn->connect_error;
            }
        }
    }

    public function insert($table, $values = array())
    {
        if ($this->tableExit($table)) {
            
            $keys = implode(', ', array_keys($values));
            $vals = implode("', '", array_values($values));

            $sql = "INSERT INTO $table ($keys) VALUES ('$vals')";

            if ($this->conn->query($sql)) {
                return true;
            } else {
                echo "Error: " . $this->conn->error;
            }
        }
    }


    public function tableExit($table)
    {
        $sql = "show tables from $this->db_name like '$table'";
        $tableIndb = $this->conn->query($sql);

        if($tableIndb && $tableIndb->num_rows == 1)
        {
            return true;
        }
        else 
        {
            echo "Table does not Exit in DB";
            return false;
        }
    }

    
    public function __distruct()
    {
        if($this->check_conn)
        {
            if($this->conn->close())
            {
                $this->check_conn = false;
                return true;
            }
        }
        else 
        {
            return false;
        }
    }
}

?>