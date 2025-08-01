

function buscarCiudades() {
    var idPais = document.getElementById('comboPaises').selectedIndex;

    var peticion = new XMLHttpRequest();
    peticion.open('GET', 'indexa.php?idPais=' + idPais, true);
    peticion.onreadystatechange = cargoCiudades;
    peticion.send(null);

    function cargoCiudades() {
        if ((peticion.readyState == 4) && (peticion.status == 200)) {
            var miObjeto = JSON.parse(peticion.responseText);
            var listaCiudades = miObjeto.ciudades;

            for (let index = 0; index < listaCiudades.length; index++) {
                let divCiudad = document.getElementById("ciudad-" + index);
                let ciudad = listaCiudades[index];
                divCiudad.innerHTML = ciudad;
            }

        }
    }
}


document.addEventListener('DOMContentLoaded', function () {

    var comboPaises = document.getElementById('comboPaises');
    comboPaises.addEventListener('change', function () {

        buscarCiudades();

    });

})