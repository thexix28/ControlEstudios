<?php 

class SesionController 
{
    public function iniciarSesion(string $correo, string $clave)
    {
        $respuesta = ['errores'=>false, 'success'=>false];

        $correo = $this->depurarCadena($correo);
        $clave = $this->depurarCadena($clave);
        $clave = hash('MD5', $clave);
        
        $respuesta['success'] = Usuario::iniciarSesion($correo, $clave);

        if(!$respuesta['success']){
            $respuesta['errores'] = "Credenciales incorrectas";
        }

        return $respuesta;
    }

    public function depurarCadena(string $cadena)
    {
        $cadena = filter_var($cadena, FILTER_SANITIZE_STRING);
        $cadena = htmlspecialchars($cadena);
        return $cadena;
        
    }
}


?>