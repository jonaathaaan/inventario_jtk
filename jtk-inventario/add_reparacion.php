<?php
  $page_title = 'Agregar reparación';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(2);
?>
<?php
    if(isset($_POST['addreparacion'])){
    $req_fields = array('inpdescripcion','inpencargado','inpmonto','inpfecha');
    validate_fields($req_fields);
        if(empty($errors)){
        
        $r_des     = $db->escape($_POST['inpdescripcion']);
        $r_enc     = $db->escape($_POST['inpencargado']);
        $r_total   = $db->escape($_POST['inpmonto']);
        $r_date    = $db->escape($_POST['inpfecha']);
        

        $sql  = "INSERT INTO reparaciones ";
        $sql .= "(descripcion,encargado,monto,fecha)";
        $sql .= " VALUES ('{$r_des}','{$r_enc}','{$r_total}','{$r_date}')";

                if($db->query($sql)){
                $session->msg('s',"Reparación agregada");
                redirect('reparaciones.php', false);
                } else {
                $session->msg('d','Lo siento, el registro falló.');
                redirect('reparaciones.php', false);
                }
        } else {
            $session->msg("d", $errors);
            redirect('reparaciones.php',false);
        }
    }

?>
<?php include_once('layouts/header.php'); ?>

<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading clearfix">
        <strong>
          <span class="glyphicon glyphicon-th"></span>
          <span>Agregar reparación</span>
       </strong>
      </div>
      <div class="panel-body">
        <form method="post" action="add_reparacion.php">
            <table class="table table-bordered">
                <thead>
                    <th> Descripción </th>
                    <th> Encargado </th>
                    <th> Monto</th>
                    <th> Fecha </th>
                    <th> Acciones</th>
                </thead>
                <tbody  id="product_info">
                    <td>
                        <input type="text" name="inpdescripcion" class="form-control" placeholder="Ingrese una descripción">
                    </td>
                    <td>
                        <select name="inpencargado" class="form-control">
                            <option value="Predeterminado">Predeterminado</option>
                            <option value="Checha">Checha</option>
                            <option value="Gil">Gil</option>
                        </select>
                    </td>
                    
                    <td>
                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-addon"><i><b>Q</b></i></span>
                                <input type="price" class="form-control" name="inpmonto">
                                <span class="input-group-addon"><b>.00</b></span>
                            </div>
                        </div>
                    </td>

                    <td>
                        <input type="datetime-local" class="form-control" name="inpfecha" value="<?php 
                            date_default_timezone_set('America/Guatemala');
                            echo date('Y-m-d\TH:i'); 
                        ?>">
                    </td>
                    <td><button type="submit" name="addreparacion" class="btn btn-primary">AGREGAR</button>
                </td>
                    
                </tbody>
            </table>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
