let form = document.getElementById("form");






const autenticar = async ()=>{

    const data = new FormData(form);
    data.append('iniciar_sesion', true);

    try 
    {
        const respuesta = await fetch("./ajax/ajaxLogin.php",{method: 'POST', body:data});

        const datos = await respuesta.json();

        console.log(datos);

        return datos;
    }

    catch (error) 
    {
        console.error(`Error en la autenticacion de usuario: ${error}`);
    }

}

const eliminarAlerta = ()=>
{
    const alerta = document.getElementById("alerta-error");
    alerta ? alerta.remove() : null;
}


const mostrarMensaje = (error)=>{
    const alerta = document.createElement("div");
    alerta.classList.add("alert", "alert-danger");
    alerta.innerText = error;
    alerta.id = "alerta-error";
    form.insertBefore(alerta, form.firstElementChild.nextElementSibling);
}


document.addEventListener("DOMContentLoaded",()=>{
    form.addEventListener('submit', async (e)=>{
        e.preventDefault();
        const resultado = await autenticar();
        eliminarAlerta();
        resultado.success ? location.href = "./redireccionar.php" : mostrarMensaje(resultado.errores);  
    })
})