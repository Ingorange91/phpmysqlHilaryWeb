<?php
    namespace app;
    use app\DB;

    class mainModel extends DB{
        

        protected function executeQuery($query){
            $sql=$this->connect()->prepare($query);
            $sql->execute();
            return $sql;
        }


        public function limpiarCadena($chain){
            $words=["<script>","</script>","<script src","<script type=","SELECT * FROM","SELECT "," SELECT ","DELETE FROM","INSERT INTO","DROP TABLE","DROP DATABASE","TRUNCATE TABLE","SHOW TABLES","SHOW DATABASES","<?php","?>","--","^","<",">","==","=",";","::"];


            $cadena=trim($chain);
            $cadena=stripslashes($chain);
            
            
            foreach($words as $word){
                $chain=str_ireplace($word,"",$chain);
            }

            $chain=trim($cadena);
            $chain=stripslashes($chain);

            return $chain;
        }
    }


?>