function buscarAviones(modelo) {
    var peticion = new XMLHttpRequest();
    peticion.open('GET', 'buscarAeronaves.php?nombre=' + modelo, true);
    peticion.onreadystatechange = cargarAviones;
    peticion.send(null);
    console.log("hola")
    function cargarAviones() {
        if ((peticion.readyState == 4) && (peticion.status == 200)) {
            console.log(peticion.responseText);

            var miObjeto = JSON.parse(peticion.responseText);
            labelValidez = document.getElementById('validez');

            if (miObjeto.modeloValido) {
                let divModelo = document.getElementById("divModelo");
                // document.createElement(t);
                labelValidez.innerHTML = miObjeto.aeronaves[0][0];



            } else {
                labelValidez.innerHTML = 'Modelo Invalido'
            }


        }
    }
}


document.addEventListener('DOMContentLoaded', function () {

    let inputModelo = document.getElementById("modelo");

    inputModelo.addEventListener('keyup', function () {
        buscarAviones(inputModelo.value);
    })

})