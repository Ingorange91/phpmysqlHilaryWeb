<?php
    namespace app\users;
    use app\users\userModel;

    class userController extends userModel{

        public function listUsers(){
            $users=$this->executeQuery("SELECT * FROM usuarios");
            $users=$users->fetchAll();


            echo 
                '<table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                    </tr>
                </thead>
            
                <tbody>';
                   foreach($users as $user){
                    echo"
                    <tr>
                        <td>$user[id]</td>
                        <td>$user[nombre]</td>
                        <td>$user[apellido]</td>

                        
                    </tr>";
                    }//end foreach
                    
            echo '
                </tbody>
                </table>';
            
        }
        //notacion de la tabala con { por si llega haber errores}
        // <td>{$user['id']}</td>
        // <td>{$user['nombre']}</td>
        // <td>{$user['apellido']}</td>
    }


?>