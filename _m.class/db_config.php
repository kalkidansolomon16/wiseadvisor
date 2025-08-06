<?php
class Database
{   
    private $host = "localhost";
    private $db_name = "wiseadvisor";
    private $username = "root";
    private $password = "";

    // private $db_name = "wisejodx_joblinksdb";
    // private $username = "wisejodx_joblinksuser";
    // private $password = "UmsDQLTIzndp";
    public $conn;
     
    public function dbConnection()
	{
     
	    $this->conn = null;    
        try
		{
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
			$this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);	
        }
		catch(PDOException $exception)
		{
            echo "Connection error: " . $exception->getMessage();
        }
         
        return $this->conn;
    }
}
?>