let form = document.getElementById("form");



const registrarUsuario = async ()=>
{
    const datos = new FormData(form);
    datos.append("crear_usuario", true);

    try 
    {
        const peticion = await fetch("./ajax/ajaxRegistro.php", {method: 'POST', body: datos});
        const data = await peticion.json();
        console.log(data);
        return data;
    } 
    catch (error) 
    {
        console.log(`Ocurrió un error al intentar registrar al usuario ${error}`);
    }
}


const mostrarErrores = (errores)=>
{
    Object.entries(errores).forEach(([atributo, valor]) => {
        let campo = document.getElementById(atributo)
        campo.classList.add("is-invalid");
        campo.nextElementSibling.innerText = valor;
       
    });
}


const resetearCampos = () =>
{
    let campos = document.querySelectorAll(".is-invalid");
    campos.forEach((campo)=>campo.classList.remove("is-invalid"));
}



document.addEventListener('DOMContentLoaded',()=>{
    form.addEventListener("submit", async (e)=>{
        e.preventDefault();
        resetearCampos();
        let respuesta = await registrarUsuario();
        
        respuesta.success ? location.href = "./redireccionar.php" : mostrarErrores(respuesta.errores);
    })
})