<html>
    <?php
    $page_title = 'Agregar venta';
    require_once('includes/load.php');
    // Checkin What level user has permission to view this page
    page_require_level(3);
    ?>
    <?php include_once('layouts/header.php');?>
        <div class="row">
        <div class="col-md-12">
            <?php echo display_msg($msg); ?>
        </div>
        <div class="col-md-12">
            <div class="panel">
                <div class="jumbotron text-center">
                    <h1 style="color:green">La venta se realizó con éxito</h1>
                    <div> <img src="" alt=""></div>
                    <a href="factura.php" class="btn btn-primary">Imprimir Factura</a>
                    <a href="product.php" class="btn btn-danger">Salir</a>
                </div>
            </div>
        </div>
        </div>
    <?php include_once('layouts/footer.php'); ?>
</html>

   