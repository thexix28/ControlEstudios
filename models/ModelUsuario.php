<?php
    class ModelUsuario
    {

        //VERIFICA SI EXISTE UN USUARIO CON EL CORREO PROPORCIONADO
        static public function encontrarEmail(string $correo)
        {
            try {
                $db = Database::conectar();
                $query = $db->prepare("SELECT COUNT(*) FROM usuarios WHERE correo = :correo");

                $query->bindParam(":correo", $correo);
                $query->execute();

                return $query->fetch(PDO::FETCH_COLUMN);
            } catch (PDOException $e) {
                return "Ocurrió un error en el query:". " ". $e->getMessage();
            }
        }

        static public function crearUsuario(Usuario $usuario)
        {
            try {
                $db = Database::conectar();
                $query = $db->prepare(
                    "INSERT INTO usuarios (nombre, apellido, correo, clave, id_rol)
                     VALUES (:nombre, :apellido, :correo, :clave, :rol)"
                );
                $query->bindParam(":nombre", $usuario->nombre);
                $query->bindParam(":apellido", $usuario->apellido);
                $query->bindParam(":correo", $usuario->correo);
                $query->bindParam(":clave", $usuario->clave);
                $query->bindParam(":rol", $usuario->rol);
                $query->execute();

                //return "te has registrado correctamente";
            } catch (PDOException $e) {
                return "Ocurrió un error en el query:". " ". $e->getMessage();
            }
        }

        static public function encontrarUsuario(string $correo, string $clave, bool $contar)
        {
            try {
                $db = Database::conectar();

                if($contar)
                {
                    $query = $db->prepare("SELECT COUNT(*) FROM usuarios WHERE correo = :correo AND clave = :clave");
                }

                else
                {
                    $query = $db->prepare("SELECT * FROM usuarios WHERE correo = :correo AND clave = :clave");
                }
                
                $query->bindParam(":correo", $correo);
                $query->bindParam(":clave", $clave);
                $query->execute();

                $respuesta = $contar ? $query->fetch(PDO::FETCH_COLUMN) :  $query->fetch(PDO::FETCH_ASSOC);
                return $respuesta;
            } catch (PDOException $e) {
                return "Ocurrió un error en el query:". " ". $e->getMessage();
            }
        }
    }
?>