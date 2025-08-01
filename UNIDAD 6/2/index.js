

function buscarCliente() {
    let idCliente = document.getElementById('dniCliente').value;
    var peticion = new XMLHttpRequest();
    peticion.open('GET', 'buscarCliente.php?dniCliente=' + idCliente, true);
    peticion.onreadystatechange = cargoCliente;
    peticion.send(null);

    function cargoCliente() {
        if ((peticion.readyState == 4) && (peticion.status == 200)) {
            console.log(peticion.responseText);
            var Objeto = JSON.parse(peticion.responseText);
            // console.log(Objeto);
            // let respuesta = 
            // let divCliente = document.getElementById('cliente');
        }
    }

}

document.addEventListener('DOMContentLoaded', function () {

    let formulario = document.getElementById('formulario');

    formulario.addEventListener('submit', function (e) {
        e.preventDefault();
        buscarCliente();
    })


})