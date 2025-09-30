<?php
    
    namespace app;
    use \PDO;
    use PDOException;



    if(file_exists(__DIR__."/../config/server.php")){
        require_once __DIR__."/../config/server.php";
    }

    class DB{

        private $server=SERVER;
        private $db=DB;
        private $user=USER;
        private $pass=PASS;

        // public function __construct() {
        //     echo "el constructor se esta ejecutando";
        //     $this->connect();
            
        // }

        protected function connect(){

            try {
                
                $option=[
                    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_EMULATE_PREPARES=>false,
                    PDO::MYSQL_ATTR_INIT_COMMAND=>"SET NAMES utf8"
                ];
                
                $pdo=new PDO("mysql:host=".$this->server.";dbname=".$this->db, $this->user, $this->pass, $option);
                return $pdo;

            } catch (PDOException $e) {
                echo "error faild conection: ".$e->getMessage();
            }
        }

    }

?>


