<?php
 class CalificarEstudiantesController
 {
    public function calificar(array $notas, string $accion)
    {
 
        $respuesta = ['errores'=>false, 'success' => false];
   
        
        $respuesta['errores'] = $this->validarNotas($notas, $accion);
 

        if(!$respuesta['errores'])
        {
             
            for ($i=0; $i < count($notas); $i++) { 
                
                $notaAcumulada = $this->calcularAcumulado($notas[$i]);
                $calificacionFinal = round($notaAcumulada);
                $id_inscripcion = $notas[$i][0]['id_inscripcion'];
                ModelNotas::actualizarNotas($id_inscripcion, $notas[$i], $notaAcumulada, $calificacionFinal);
                $respuesta['success'] = "Notas guardadas con exito";
                if($accion == "finalizar")
                {
                    $respuesta['success'] = $this->actualizarRecordAcademico($id_inscripcion, $calificacionFinal);
                }
                
            }

    
            
        }

        return $respuesta;
    }


    public function actualizarRecordAcademico(int $id_inscripcion, int $calificacion)
    {
        $id_nota = ModelNotas::obtenerNotasInscripcion($id_inscripcion);
        $id_nota = $id_nota['id'];
        ModelRecordAcademico::eliminarRecordAcademico($id_nota);

        //1 = aprobado, 2 = reprobado
        $estado = $calificacion >= 10 ? 1 : 2;
        ModelRecordAcademico::crearRecordAcademico($id_nota, $estado);
        return "Notas finalizadas con exito";
    }


    //AGRUPA TODAS LAS CALIFICACIONES DE UNA INSCRIPCION
 

    public function calcularAcumulado(array $notas)
    {
        $acumulado = 0;
        foreach($notas as $nota)
        {
            $calificacion = $nota['nota'];
            if($calificacion !== null && $calificacion !== "")
            {
                $acumulado += $calificacion;
            }
        }

        //FORMATEA EL ACUMULADO A 1 DECIMAL
        $acumulado = number_format($acumulado, 1);

        
        return $acumulado;
    }

    public function validarNotas(array $notas, string $accion)
    {
        $respuesta = false;
        $expresion = '/^\d+(\.\d{1})?$/';

        foreach($notas as $inscripcion)
        {
            foreach ($inscripcion as $calificacion) 
            {
                
                $evaluacion = $calificacion['evaluacion'];
                $valor = $calificacion['nota'];
                $id_inscripcion = $calificacion['id_inscripcion'];
                
                if($accion == "finalizar")
                {
                    if(is_numeric($valor)  && preg_match($expresion, $valor))
                    {
                           
                     
                        if($valor >= 0)
                        {
                            //SI LA EVALUACION ES UNA EVALUACION NORMAL PUEDE CALIFICARSE CON UN MAXIMO DE 3 PUNTOS
                            if($evaluacion == "e1" || $evaluacion == "e2" || $evaluacion == "e3" || $evaluacion == "e4")
                            {
                                
                                    $valor > 3 ? $respuesta[] = ['evaluacion' => $evaluacion, 'id_inscripcion' => $id_inscripcion] : null;
                            }
                
                            // SI LA EVALUACION ES UNA PRUEBA DE LAPSO DEBE CALIFICARSE CON UN MAXIMO DE 4 PUNTOS
                            else
                            {
                                $valor > 4 ? $respuesta[] = ['evaluacion' => $evaluacion, 'id_inscripcion' => $id_inscripcion]: null; 
                            }
                            
                        }
                        else
                        {
                            $respuesta[] = ['evaluacion' => $evaluacion, 'id_inscripcion' => $id_inscripcion];
                        }
                    }
    
                    else
                    {
                        $respuesta[] = ['evaluacion'=> $evaluacion, 'id_inscripcion' => $id_inscripcion];
                    }
    
                }
    
                //SI LA ACCION ES GUARDAR
                else
                {
                    
                    if($valor >= 0 && is_numeric($valor) && preg_match($expresion, $valor))
                    {
                        //SI LA EVALUACION ES UNA EVALUACION NORMAL PUEDE CALIFICARSE CON UN MAXIMO DE 3 PUNTOS
                        if($evaluacion == "e1" || $evaluacion == "e2" || $evaluacion == "e3" || $evaluacion == "e4")
                        {
                            
                                $valor > 3 ? $respuesta[] = ['evaluacion' => $evaluacion, 'id_inscripcion' => $id_inscripcion] : null;
                        }
            
                        // SI LA EVALUACION ES UNA PRUEBA DE LAPSO DEBE CALIFICARSE CON UN MAXIMO DE 4 PUNTOS
                        else
                        {
                            $valor > 4 ? $respuesta[] = ['evaluacion' => $evaluacion, 'id_inscripcion' => $id_inscripcion] : null; 
                        }
                        
                    }
                    else
                    {
                        $valor = trim($valor);
                        if($valor !== "")
                        {
                            $respuesta[] = ['evaluacion' => $evaluacion, 'id_inscripcion' => $id_inscripcion];
                        }
                    }
                }
            }

            
        }

        return $respuesta;
    }
 }