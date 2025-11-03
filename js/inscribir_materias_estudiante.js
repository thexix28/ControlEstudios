


//VARIABLES

let formulario = document.getElementById("formulario");

let contenedorMaterias = document.getElementById("contenedorMaterias");

let temporizadorAlerta;
//FUNCIONES



const inscribirMaterias = async ()=>
{
    const datos = new FormData(formulario);
    datos.append('inscribir', true);
    console.log(datos);
    const respuesta = await fetch("./ajax/ajaxInscribirMateriasEstudiante.php", {body: datos, method:'POST'});
    const data = await respuesta.json();
    console.log(data);

    data.success ? mostrarAlerta("success", data.success) : mostrarAlerta("error", data.error);

}

const mostrarAlerta = (caso, mensaje)=>
{
    const alerta = document.createElement("div");
    let clase = caso === "success" ? "alerta-success" : "alerta-danger";
    alerta.classList.add("alerta", clase);
    alerta.innerText = mensaje;
    alerta.id = "alerta";
    contenedorMaterias.insertBefore(alerta, contenedorMaterias.firstChild);

    
}

const eliminarSeleccion = ()=>
{
    const checkboxes = document.querySelectorAll(".inputCheck");
    checkboxes.forEach((checkbox)=> {
        checkbox.checked = false
        checkbox.parentElement.classList.remove("escogida");
    } ); 
}
const cerrarAlerta = ()=>
{
    
    const alerta = document.getElementById("alerta");
    alerta ? alerta.remove() : null;
}



const obtenerMaterias = async ()=>
{
    try {

        const respuesta = await fetch("./ajax/ajaxInscribirMateriasEstudiante.php?todas=true");
        const materias = await respuesta.json();
        console.log(materias);
        return materias;

    } catch (error) {
        console.log(`Ocurrio error en ajax: ${error}`);
    }
}


const pintarMaterias = (materias)=>
{
    materias.forEach((materia)=>{
        const {idMateria, nombreMateria, nombreProfesor, apellidoProfesor} = materia;

        const label = document.createElement("label");
        label.classList.add("text-center", "materia");
        label.for = idMateria;
        label.innerHTML = 
        ` <p class = "fw-bold titulo-materia">${nombreMateria}</p>
        <p>Docente: ${nombreProfesor} ${apellidoProfesor}</p>
        <input type="checkbox" class = "inputCheck" id = "${idMateria}"  name = "materias[]" value = "${idMateria}">`
        contenedorMaterias.append(label);
    });

    const div = document.createElement('div');
    div.classList.add("text-center", "boton");
    div.innerHTML = `<input type="submit" class = "btn btn-primary fw-bold " value="Inscribir Materias">`;
    contenedorMaterias.append(div);
}
//EVENTOS

document.addEventListener("DOMContentLoaded",  async ()=>{

    const materias =  await obtenerMaterias();
    pintarMaterias(materias);

    const checkboxes = document.querySelectorAll(".inputCheck");
    console.log(checkboxes);
    checkboxes.forEach((checkbox)=>{
        checkbox.addEventListener("change", ()=>{
            if(checkbox.checked)
            {
                console.log("checkbox marcado");
                checkbox.parentElement.classList.add("escogida");
            }
            else
            {
                console.log("checkbox desmarcado");
                checkbox.parentElement.classList.remove("escogida");
            }
            console.log(checkbox.parentElement);
        })

    })

    formulario.addEventListener('submit',async (e)=>{
        e.preventDefault();
        //CADA VEZ QUE SE ENVIA EL FORMULARIO SE CIERRA ALERTA QUE EXISTIA Y SE ELIMINA EL TEMPORIZADOR DE ESA ALERTA
        cerrarAlerta();
        clearTimeout(temporizadorAlerta);
        await inscribirMaterias(); 
        eliminarSeleccion();
        temporizadorAlerta = setTimeout(cerrarAlerta, 5000);   
        
       
    });


})

