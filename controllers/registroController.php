<?php 

class RegistroController
{
    public function registrarUsuario(Usuario $usuario)
    {
        $respuesta = ['errores' => false, 'success'=>false];

        $respuesta['errores'] = $usuario->chequearAtributos();

        if(!$respuesta['errores'])
        {
            $repetido = ModelUsuario::encontrarEmail($usuario->correo);

            if($repetido == 0)
            {
                $usuario->encriptarClave();
                ModelUsuario::crearUsuario($usuario);

                //NOTA: SE DEBE INICIAR LA SESION DEL USUARIO AUTOMATICAMENTE UNA VEZ REGISTRADO

                $respuesta['success'] = Usuario::iniciarSesion($usuario->correo, $usuario->clave);

               
            }
            else
            {
                $respuesta['errores']['correo'] = "Este correo ya está siendo utilizado";
            }
        }
        return $respuesta;
    }
}


?>