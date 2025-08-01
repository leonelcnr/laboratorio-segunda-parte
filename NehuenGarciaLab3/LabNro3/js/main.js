const filtroBusqueda = document.getElementById('filtroBusqueda');
function agregarInputs() {
    let contenedorInput = document.getElementById('contenedorInput');
    let contendorBusquedas = document.getElementById('contendorBusquedas');
    contendorBusquedas.innerHTML = "";
    contenedorInput.innerHTML = "";
    let valorSeleccionado = filtroBusqueda.children[filtroBusqueda.selectedIndex].value;
    if (valorSeleccionado == "Producto") {
        let label = document.createElement('label');
        let input = document.createElement('input');
        let botonBusqueda = document.createElement('button');
        input.type = "text";
        input.id = "productoInput";
        input.name = "productoInput";
        label.for = "productoInput";
        label.textContent = "Ingrese el Nombre del Producto";
        botonBusqueda.textContent = "Buscar";
        botonBusqueda.onclick = buscarPeticion;
        contenedorInput.appendChild(label);
        contenedorInput.appendChild(input);
        contenedorInput.appendChild(botonBusqueda);
    }
    else if (valorSeleccionado == "Ubicacion") {
        let label = document.createElement('label');
        let input = document.createElement('input');
        let botonBusqueda = document.createElement('button');
        input.type = "text";
        input.id = "ubicacionInput";
        input.name = "ubicacionInput";
        label.for = "ubicacionInput";
        label.textContent = "Ingrese el Nombre de la Ubicacion";
        botonBusqueda.textContent = "Buscar";
        botonBusqueda.onclick = buscarPeticion;
        contenedorInput.appendChild(label);
        contenedorInput.appendChild(input);
        contenedorInput.appendChild(botonBusqueda);
    }
    else if (valorSeleccionado == "ProductoUbicacion") {
        let labelProducto = document.createElement('label');
        let labelUbicacion = document.createElement('label');
        let inputProducto = document.createElement('input');
        let inputUbicacion = document.createElement('input');
        let botonBusqueda = document.createElement('button');
        inputProducto.type = "text";
        inputProducto.id = "productoInput";
        inputProducto.name = "productoInput";
        labelProducto.for = "productoInput";
        labelProducto.textContent = "Ingrese el Nombre del Producto";
        inputUbicacion.type = "text";
        inputUbicacion.id = "ubicacionInput";
        inputUbicacion.name = "ubicacionInput";
        labelUbicacion.for = "ubicacionInput";
        labelUbicacion.textContent = "Ingrese el Nombre de la Ubicacion";
        botonBusqueda.textContent = "Buscar";
        botonBusqueda.onclick = buscarPeticion;
        contenedorInput.appendChild(labelProducto);
        contenedorInput.appendChild(inputProducto);
        contenedorInput.appendChild(labelUbicacion);
        contenedorInput.appendChild(inputUbicacion);
        contenedorInput.appendChild(botonBusqueda);
    }
}


async function buscarPeticion() {
    let contendorBusquedas = document.getElementById('contendorBusquedas');
    let valorSeleccionado = filtroBusqueda.children[filtroBusqueda.selectedIndex].value;
    let mensajeError = document.getElementById('mensajeError');
    mensajeError.innerHTML = "";
    if (valorSeleccionado == "Producto") {
        let nombreProducto = document.getElementById('productoInput');
        if (nombreProducto.value !== "") {
            let resultadoBusqueda = await peticionAjax("Productos", nombreProducto.value);
            if (resultadoBusqueda !== null) {
                let resultadoNombreProducto = await peticionAjax("ProductoNombre", resultadoBusqueda[0].id_producto);
                let tabla = crearTabla(["Producto", "Precio", "Supermercado", "Ubicacion", "Detalles"])
                let tbody = document.createElement('tbody');
                resultadoBusqueda.forEach(resultado => {
                    console.log(resultado);
                    let tr = document.createElement('tr');
                    let tdProdcuto = document.createElement('td');
                    let tdPrecio = document.createElement('td');
                    let tdSupermercado = document.createElement('td');
                    let tdUbicacion = document.createElement('td');
                    let tdDetalles = document.createElement('td');
                    tdProdcuto.innerHTML = resultadoNombreProducto[0].nombre;
                    tdPrecio.innerHTML = resultado.precio;
                    tdSupermercado.innerHTML = resultado.nombre;
                    tdUbicacion.innerHTML = resultado.ubicacion;
                    tdDetalles.innerHTML = "<button onclick='verDetalles(" + resultadoBusqueda[0].id_producto + ");'>Ver Detalles<button>";
                    tr.appendChild(tdProdcuto);
                    tr.appendChild(tdPrecio);
                    tr.appendChild(tdSupermercado);
                    tr.appendChild(tdUbicacion);
                    tr.appendChild(tdDetalles);
                    tbody.appendChild(tr);
                })
                tabla.appendChild(tbody);
                contendorBusquedas.appendChild(tabla);
            }
        }
        else {
            mensajeError.innerHTML = "<p style='color:red;' >Debe completar el campo para su busqueda</p>";
        }
    }
    else if (valorSeleccionado == "Ubicacion") {
        let nombreUbicacion = document.getElementById('ubicacionInput');
        if (nombreUbicacion.value !== "") {
            let resultadoBusqueda = await peticionAjax("Ubicacion", nombreUbicacion.value);
            if (resultadoBusqueda !== null) {
                let tabla = crearTabla(["Producto", "Precio", "Supermercado", "Ubicacion"])
                let tbody = document.createElement('tbody');
                resultadoBusqueda.forEach(resultado => {
                    let tr = document.createElement('tr');
                    let tdProdcuto = document.createElement('td');
                    let tdPrecio = document.createElement('td');
                    let tdSupermercado = document.createElement('td');
                    let tdUbicacion = document.createElement('td');
                    tdProdcuto.innerHTML = resultado.id_producto;
                    tdPrecio.innerHTML = resultado.precio;
                    tdSupermercado.innerHTMl = resultado.nombre;
                    tdUbicacion.innerHTML = resultado.ubicacion;
                    tr.appendChild(tdProdcuto);
                    tr.appendChild(tdPrecio);
                    tr.appendChild(tdSupermercado);
                    tr.appendChild(tdUbicacion);
                    tbody.appendChild(tr);
                })
                tabla.appendChild(tbody);
                contendorBusquedas.appendChild(tabla);
            }
        }
        else {
            mensajeError.innerHTML = "<p style='color:red;' >Debe completar el campo para su busqueda</p>";
        }
    }
    else if (valorSeleccionado == "ProductoUbicacion") {
        let nombreUbicacion = document.getElementById('ubicacionInput');
        let nombreProducto = document.getElementById('productoInput');
        if (nombreUbicacion.value !== "" && nombreProducto.value !== "") {
            let resultadoBusqueda = await peticionAjax("ProductoUbicacion", nombreProducto.value, nombreUbicacion.value);
            if (resultadoBusqueda !== null) {
                let resultadoNombreProducto = await peticionAjax("ProductoNombre", resultadoBusqueda[0].id_producto)
                let tabla = crearTabla(["Producto", "Precio", "Supermercado", "Ubicacion"])
                let tbody = document.createElement('tbody');
                resultadoBusqueda.forEach(resultado => {
                    let tr = document.createElement('tr');
                    let tdProdcuto = document.createElement('td');
                    let tdPrecio = document.createElement('td');
                    let tdSupermercado = document.createElement('td');
                    let tdUbicacion = document.createElement('td');
                    tdProdcuto.innerHTML = resultadoNombreProducto[0].nombre;
                    tdPrecio.innerHTML = resultado.precio;
                    tdSupermercado.innerHTMl = resultado.nombre;
                    tdUbicacion.innerHTML = resultado.ubicacion;
                    tr.appendChild(tdProdcuto);
                    tr.appendChild(tdPrecio);
                    tr.appendChild(tdSupermercado);
                    tr.appendChild(tdUbicacion);
                    tbody.appendChild(tr);
                })
                tabla.appendChild(tbody);
                contendorBusquedas.appendChild(tabla);
            }
        }
        else {
            mensajeError.innerHTML = "<p style='color:red;' >Debe completar el campo para su busqueda</p>";
        }
    }
}


function crearTabla(titulos) {
    let tabla = document.createElement('table');
    let thead = document.createElement('thead');
    let tr = document.createElement('tr');
    titulos.forEach(titulo => {
        let th = document.createElement('th');
        th.innerHTML = titulo;
        tr.appendChild(th);
        thead.appendChild(tr);
    });
    tabla.appendChild(thead);
    return tabla;
}


async function verDetalles($id) {
    let contenedorDetalles = document.getElementById("contenedorDetalles");
    contenedorDetalles.innerHTML = "";
    let resultado = await peticionAjax("listaProductosEnSupermercados", $id);
    if (resultado !== null) {
        let tabla = crearTabla(["Supermercado", "Precio", "Ubicacion"]);
    }



}

function peticionAjax(nombrePeticion, parametro = "", parametro2 = "") {
    return new Promise(function (resolve, reject) {
        let peticion = new XMLHttpRequest();
        peticion.open("GET", "php/procesoPeticion.php?consultar=" + nombrePeticion + "&parametro=" + parametro + "&parametro2=" + parametro2, true);
        peticion.onreadystatechange = function () {
            if (peticion.readyState === 4) {
                if (peticion.status === 200) {
                    try {
                        let resultado = JSON.parse(peticion.responseText);
                        resolve(resultado);
                    } catch (e) {
                        reject("Error al parsear JSON");
                    }
                } else {
                    reject("Error en la petición: " + peticion.status);
                }
            }
        };
        peticion.send(null);
    });
}