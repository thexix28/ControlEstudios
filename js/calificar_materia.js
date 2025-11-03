let form = document.getElementById("form");
let guardar = document.getElementById("guardar");
let finalizar = document.getElementById("finalizar");
let inputs = document.querySelectorAll(".nota");
let tbody = document.getElementById("tbody");

let temporizadorAlerta;

//EL PROGRAMA PUEDE ESTAR EN MODALIDAD "GUARDAR NOTAS" O "FINALIZAR NOTAS"
let finalizarNotas;

const calcularAcumulado = (columnas)=>
{
    let suma = 0;

    //EMPEZAMOS A ITERAR DESDE LA POSICION 1 DEBIDO A QUE LA COLUMNA QUE OCUPA EL INDICE 0 NO POSEE UN INPUT

    for (let i = 1; i < columnas.length; i++) {

        const input = columnas[i].firstElementChild;
        if(!input.dataset.acumulada && !input.dataset.final)
        {
            //SE VALIDA QUE EL VALOR CUMPLA CON LOS REQUISITOS PARA PODER HACER LA SUMA
            
            let validacion = validarValor(input.value);
            validacion ? suma += Number(input.value):null;
        }
    }

    //EL METODO TOFIXED ESPECIFICA EL NUMERO DE DECIMALES QUE DESEAMOS POSEER EN LA SUMA
    return suma.toFixed(1);
}

const obtenerColumnas = (input) => 
{
    const fila = input.parentElement.parentElement;
    const columnas = Array.from(fila.children);

    return columnas;
}

const validarValor = (valor, evaluacion)=>
{
    valor = valor.trim();
  
    let respuesta = false;
    let expresion = /^\d+(\.\d{1})?$/;
    if(!isNaN(valor) && valor >= 0 && expresion.test(valor))
    {
        //SI LA EVALUACION ES UNA EVALUACION NORMAL PUEDE CALIFICARSE CON UN MAXIMO DE 3 PUNTOS
        if(evaluacion == "e1" || evaluacion == "e2" || evaluacion == "e3" || evaluacion == "e4")
        {
            respuesta = valor <= 3 ? true : false;
        }

        // SI LA EVALUACION ES UNA PRUEBA DE LAPSO DEBE CALIFICARSE CON UN MAXIMO DE 4 PUNTOS
        else
        {
            respuesta = valor <= 4 ? true : false; 
        }
        
    }

    if(valor == "")
    {
        respuesta = true;
    }

    return respuesta;

}

//AGREGA LOS BORDES ROJOS A UNA NOTA
const marcarError = (input)=> input.classList.add("invalido");

const marcarErrores = (errores)=>
{
    
    const campos = Array.from(inputs);
    errores.forEach((error)=>{
        let id_inscripcion = error.id_inscripcion;
        let evaluacion = error.evaluacion;

        let camposInvalidos = campos.filter((campo)=>{
            //console.log(campo);
            return id_inscripcion == campo.dataset.inscripcion && evaluacion == campo.dataset.evaluacion;
        });
        //console.log(camposInvalidos);
        camposInvalidos.forEach((campo)=> marcarError(campo));
    })
}

//QUITA LOS BORDES ROJOS DE UNA NOTA
const quitarError = (input)=> input.classList.remove("invalido");

//QUITA LOS BORDES ROJOS DE TODAS LAS NOTAS
const quitarErrores = ()=> inputs.forEach((input)=>input.classList.remove("invalido"));


//PINTA LA NOTA ACUMULADA
const pintarAcumulado = (acumulado, columnas)=>
{
    let inputAcumulada;

    //EN ESTE CICLO SE ENCUENTRA EL INPUT QUE CORRESPONDE A LA NOTA ACUMULADA
    for (let i = 1; i < columnas.length; i++) {

        const input = columnas[i].firstElementChild;
        if(input.dataset.acumulada)
        {
            inputAcumulada = input;
        }
    }
    //LUEGO DE HABER ENCONTRADO EL INPUT LE ASIGNAMOS SU PROPIEDAD VALUE IGUAL A LA NOTA ACUMULADA CALCULADA ANTERIORMENTE

    inputAcumulada.value = acumulado;
}

pintarNotaFinal = (acumulado, columnas) =>
{
    let inputNotaFinal;
    for (let i = 1; i < columnas.length; i++) {

        const input = columnas[i].firstElementChild;
        if(input.dataset.final)
        {
            inputNotaFinal = input;
        }
    }

    inputNotaFinal.value = Math.round(acumulado);
}
const crearJson = (accion)=>
{
    let json = 
    {
        accion:accion,
        notas : []
    };
    let filas = Array.from(tbody.children);
    
    for(let i = 0; i < filas.length; i++)
    {
        const calificaciones = [];
        const columnas = filas[i].children;

        for (let j = 1; j < columnas.length; j++) {
            const input = columnas[j].firstElementChild;
            
            if(!input.dataset.acumulada && !input.dataset.final)
            {
                const calificacion = 
                {
                    id_inscripcion: filas[i].dataset.inscripcion,
                    evaluacion: input.dataset.evaluacion,
                    nota: input.value
                }

                calificaciones.push(calificacion);
            }
            
        }
        json.notas.push(calificaciones);
    }

    console.log(json);
    json = JSON.stringify(json);
    console.log(json);
    
    return json;
}

const enviarNotas = async (notas)=>
{
    try {
        const peticion = await fetch('./ajax/ajaxCalificarEstudiantes.php', {method: 'PUT', body:notas});
        const data = await peticion.json();
        console.log(data);
        return data;
    } catch (error) {
        console.log(`Ha ocurrido un error al intentar enviar las notas: ${error}`)
    }
}


const cerrarAlerta = ()=>
{
    
    const alerta = document.getElementById("alerta");
    alerta ? alerta.remove() : null;
}


const crearAlerta = (respuesta)=>
{
    const alerta = document.createElement("div");
    alerta.id = "alerta";
    let clase = respuesta.success ? "alerta-success":"alerta-danger";
    alerta.classList.add("alerta", clase, "text-center");
    let mensaje;
    if(!respuesta.success)
    {
        mensaje = finalizarNotas ? "Para Finalizar debes Rellenar todos los campos correctamente" : "Existen Campos inválidos, no se pueden guardar las notas";
    }
    else
    {
        mensaje = respuesta.success;
    }
    alerta.innerText = mensaje
    form.insertBefore(alerta, form.firstElementChild);
}

document.addEventListener("DOMContentLoaded", ()=>{

    guardar.addEventListener("click",()=>{

        //SI EL USUARIO DECIDE SOLO GUARDAR LAS NOTAS ENTONCES DECLARAMOS LA ACCION DE FINALIZAR NOTAS COMO FALSE
        finalizarNotas = false;
    });

    finalizar.addEventListener("click",()=>{

        //SI EL USUARIO DECIDE FINALIZAR LAS NOTAS ENTONCES DECLARAMOS LA ACCION FINALIZAR NOTAS COMO TRUE
        finalizarNotas = true;
    })
    form.addEventListener('submit', async(e)=>{
        e.preventDefault();
        cerrarAlerta();
        clearTimeout(temporizadorAlerta);
        quitarErrores();
        
        let notas = finalizarNotas ? crearJson("finalizar") : crearJson("guardar");
        const respuesta = await enviarNotas(notas);
        crearAlerta(respuesta);
        temporizadorAlerta = setTimeout(cerrarAlerta, 5000);
        
        respuesta.errores ? marcarErrores(respuesta.errores):null; 

    });

    inputs.forEach((input)=>{
        input.addEventListener("input", ()=>{
            let validacion = validarValor(input.value, input.dataset.evaluacion);

            if(validacion)
            {
                quitarError(input);
                let columnas = obtenerColumnas(input);
                let notaAcumulada = calcularAcumulado(columnas);
                pintarAcumulado(notaAcumulada, columnas);
                pintarNotaFinal(notaAcumulada, columnas);
            }

            else{
                marcarError(input);
            }
           
        });
    })
})