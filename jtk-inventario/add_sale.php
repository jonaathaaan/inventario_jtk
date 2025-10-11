<?php
  $page_title = 'Agregar venta';
  require_once('includes/load.php');
  page_require_level(3);
?>
<?php include_once('layouts/header.php'); ?>

<div class="row">
    <div class="col-md-6">
        <?php echo display_msg($msg); ?>
        <form method="post" action="ajax.php" autocomplete="off" id="sug-form">
            <div class="form-group">
                <div class="input-group">
                    <input type="text" id="sug_input" class="form-control" name="title"
                        placeholder="Buscar por el nombre del producto">
                    <span class="input-group-btn">
                        <button type="submit" class="btn btn-primary">Búsqueda</button>
                    </span>
                </div>
                <div id="result" class="list-group"></div>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading clearfix">
                <strong><span class="glyphicon glyphicon-th"></span> <span>Realizar venta</span></strong>
            </div>
            <div class="panel-body">
                <form id="form_venta" autocomplete="off">
                    <table class="table table-bordered">
                        <thead>
                            <th> Producto </th>
                            <th> Precio</th>
                            <th> Cantidad </th>
                            <th> Agregado </th>
                            <th> Total </th>
                            <th> Acciones</th>
                        </thead>
                        <tbody id="product_info"></tbody>
                    </table>

                    <div class="container">
                        <div class="row">
                            <div class="col-md-4"></div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary">FINALIZAR VENTA</button>
                            </div>
                            <div class="col-md-4"></div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="ventaRealizadaModal" tabindex="-1" role="dialog" aria-labelledby="ventaRealizadaModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title text-center" id="ventaRealizadaModalLabel" style="color:green">Venta Realizada
                    con Éxito</h3>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <button type="button" class="btn btn-primary">Imprimir Factura</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Salir</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once('layouts/footer.php'); ?>

<!-- SCRIPT AJAX -->
<script>
document.getElementById('form_venta').addEventListener('submit', function(e) {
    e.preventDefault();

    const filas = document.querySelectorAll('#product_info tr');
    if (filas.length === 0) {
        alert("No hay productos para vender.");
        return;
    }

    const datos = [];

    filas.forEach(fila => {
        const id = fila.querySelector('input[name="s_id[]"]').value;
        const qty = fila.querySelector('input[name="quantity[]"]').value;
        const price = fila.querySelector('input[name="price[]"]').value;
        const total = fila.querySelector('input[name="total[]"]').value;

        datos.push({
            s_id: id,
            quantity: qty,
            price: price,
            total: total
        });
    });

    fetch('ajax.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                tipo: 'venta_masiva',
                productos: datos
            })
        })
        .then(res => res.json())
        .then(respuesta => {
            if (respuesta.estado === 'ok') {
                $('#ventaRealizadaModal').modal('show');
                document.getElementById('product_info').innerHTML = ''; // limpiar productos
            } else {
                alert(respuesta.mensaje);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert("Hubo un error al procesar la venta.");
        });
});
</script>