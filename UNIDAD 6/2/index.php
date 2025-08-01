<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EJERCICIO 2</title>
    <script src="index.js"></script>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <h1>EJERCICIO 2</h1>
    </header>
    <section>
        <div id="divGrid">
            <div id="columna-1">
                <article id="buscarCliente">
                    <h2>Buscar cliente</h2>
                    <form action="" id="formulario">
                        <label for="dni">Ingrese dni </label>
                        <div>
                            <input type="number" id="dniCliente" min="8" require placeholder="DNI">
                            <button type="submit"><span>Buscar cliente</span></button>
                        </div>
                    </form>
                </article>
                <article id="informacio-Clientes">
                    <header>
                        <h2>Informacion del cliente</h2>
                    </header>
                    <div id="informacion">
                        <p>Nombre <span id="nombre"></span></p>
                        <p>Apellido <span id="apellido"></span></p>
                        <p>DNI <span id="dni"></span></p>
                        <p>Domicilio <span id="domicilio"></span></p>
                        <p>Fecha de nacimiento <span id="fechaNacimiento"></span></p>
                    </div>
                </article>
            </div>

            <div id="columna-2">
                <article id="productosComprados">
                    <header class="headerProductos">
                        <h2>PRODUCTOS COMPRADOS</h2>
                    </header>
                    <div id="divProductos">
                        <article class="producto">
                            <div class="divImagen">
                                <img src="img/auriculares.jpeg" alt="">
                            </div>
                            <p>Producto <span id="nombreProducto"></span></p>
                            <p>Precio <span id="precioProducto"></span></p>
                            <p>Fecha de compra <span id="fechaCompra"></span></p>
                        </article>
                        <article class="producto">
                            <p>Producto <span id="nombreProducto"></span></p>
                            <p>Precio <span id="precioProducto"></span></p>
                            <p>Fecha de compra <span id="fechaCompra"></span></p>
                        </article>
                        <article class="producto">
                            <p>Producto <span id="nombreProducto"></span></p>
                            <p>Precio <span id="precioProducto"></span></p>
                            <p>Fecha de compra <span id="fechaCompra"></span></p>
                        </article>
                        <article class="producto">
                            <p>Producto <span id="nombreProducto"></span></p>
                            <p>Precio <span id="precioProducto"></span></p>
                            <p>Fecha de compra <span id="fechaCompra"></span></p>
                        </article>
                        <article class="producto">
                            <p>Producto <span id="nombreProducto"></span></p>
                            <p>Precio <span id="precioProducto"></span></p>
                            <p>Fecha de compra <span id="fechaCompra"></span></p>
                        </article>
                        <article class="producto">
                            <p>Producto <span id="nombreProducto"></span></p>
                            <p>Precio <span id="precioProducto"></span></p>
                            <p>Fecha de compra <span id="fechaCompra"></span></p>
                        </article>
                        <article class="producto">
                            <p>Producto <span id="nombreProducto"></span></p>
                            <p>Precio <span id="precioProducto"></span></p>
                            <p>Fecha de compra <span id="fechaCompra"></span></p>
                        </article>
                        <article class="producto">
                            <p>Producto <span id="nombreProducto"></span></p>
                            <p>Precio <span id="precioProducto"></span></p>
                            <p>Fecha de compra <span id="fechaCompra"></span></p>
                        </article>
                        <article class="producto">
                            <p>Producto <span id="nombreProducto"></span></p>
                            <p>Precio <span id="precioProducto"></span></p>
                            <p>Fecha de compra <span id="fechaCompra"></span></p>
                        </article>
                        <article class="producto">
                            <p>Producto <span id="nombreProducto"></span></p>
                            <p>Precio <span id="precioProducto"></span></p>
                            <p>Fecha de compra <span id="fechaCompra"></span></p>
                        </article>
                    </div>

                </article>
            </div>

        </div>
    </section>

</body>

</html>