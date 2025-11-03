<?php 

class Usuario
{
    public $nombre;
    public $apellido;
    public $correo;
    public $clave;
    public $rol;
    public $id;


    public function __construct(string $nombre, string $apellido, string $correo, string $clave, int $rol, int $id = null)
    {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->correo = $correo;
        $this->clave = $clave;
        $this->rol = $rol;
        $this->id = $id;
    }


    public function chequearAtributos()
    {
        $errores = [];


        foreach ($this as $clave => $valor) {
            
            $this->$clave = trim($valor);

            if(!empty($this->$clave))
            {
                switch ($clave) {
                    case 'nombre':
                        $expresion = "/^[A-Z][a-zA-ZáéíóúÁÉÍÓÚñÑ]{2,}$/"; 
                        !preg_match($expresion, $this->$clave) ? $errores['nombre'] = 'Mínimo 3 carácteres, debe empezar con una mayúscula y no puede contener espacios':null;
                    break; 
                    
                    
                    case 'apellido':
                       $expresion = "/^[A-Z][a-zA-ZáéíóúÁÉÍÓÚñÑ]{2,}$/";
                       !preg_match($expresion, $this->$clave ) ? $errores['apellido'] = 'Mínimo 3 carácteres, debe empezar con una mayúscula y no puede contener espacios':null;
                    break;

                    case 'correo':
                        $expresion = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/"; 
                        !preg_match($expresion, $this->$clave) ? $errores['correo'] = 'Introduce un email real':null;
                    break; 

                    case 'clave':
                        
                        $expresion = "/^.{6,8}$/"; 
                        !preg_match($expresion, $this->$clave) ? $errores['clave'] = 'mínimo 6 caracteres, máximo 8':null;
                    
                    break;

                    case 'rol':
                        $roles = ModelRol::obtenerIDsRoles();
                        !in_array($this->rol, $roles) ? $errores['rol'] = 'Elige un rol válido':null;
                    break;
    
                } 
            }

            else
            {
                if($clave !== "id")
                {
                    $errores[$clave] = "Este campo no puede estar vacío";
                    
                }
            }

        }

        count($errores) === 0 ? $errores = false : null;

        return $errores;

    }


    public function encriptarClave()
    {
        $this->clave = hash('MD5', $this->clave);
    }


    static public function iniciarSesion(string $correo, string $clave)
    {
        session_start();
        $existe = ModelUsuario::encontrarUsuario($correo, $clave, true);

        if($existe > 0)
        {
            $usuario = ModelUsuario::encontrarUsuario($correo, $clave, false);
            $_SESSION['usuario'] = $usuario;
            return true;
                
        }

        else{
            return false;
        }
    }


}

?>