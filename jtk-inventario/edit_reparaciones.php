<?php
  $page_title = 'Editar reparaciones';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(3);
?>
<?php
$reparaciones = find_by_idd('reparaciones',(int)$_GET['id']);
?>
<?php
 if(isset($_POST['reparacioness'])){
    $req_fields = array('inpdescripcion','inpencargado','inpmonto','inpfecha');
    validate_fields($req_fields);

   if(empty($errors)){
       $r_desc  = remove_junk($db->escape($_POST['inpdescripcion']));
       $r_enc   = remove_junk($db->escape($_POST['inpencargado']));
       $r_monto   = remove_junk($db->escape($_POST['inpmonto']));
       $r_fecha  = remove_junk($db->escape($_POST['inpfecha']));

       $query   = "UPDATE reparaciones SET";
       $query  .=" descripcion ='{$r_desc}', encargado ='{$r_enc}',";
       $query  .=" monto ='{$r_monto}', fecha ='{$r_fecha}'";
       $query  .=" WHERE id_reparacion ='{$reparaciones['id_reparacion']}'";
       $result = $db->query($query);
               if($result && $db->affected_rows() === 1){
                 $session->msg('s',"La reparación ha sido actualizada. ");
                 redirect('reparaciones.php', false);
               } else {
                 $session->msg('d',' Lo siento, la actualización falló o los datos son idénticos');
                 redirect('edit_reparaciones.php?id='.$reparaciones['id_reparacion'], false);
               }

   } else{
       $session->msg("d", $errors);
       redirect('edit_reparaciones.php?id='.$reparaciones['id'], false);
   }

 }

?>
<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>
  <div class="row">
      <div class="panel panel-default">
        <div class="panel-heading">
          <strong>
            <span class="glyphicon glyphicon-th"></span>
            <span>Editar reparación</span>
         </strong>
        </div>
        <div class="panel-body">
         <div class="col-md-7">
           <form method="post" action="edit_reparaciones.php?id=<?php echo (int)$reparaciones['id_reparacion']?>">
              <div class="form-group">
                <label>Descripción</label>
                <div class="input-group">
                  <span class="input-group-addon">
                   <i class="glyphicon glyphicon-th-large"></i>
                  </span>
                  <input type="text" class="form-control" name="inpdescripcion" value="<?php echo remove_junk($reparaciones['descripcion']);?>">
               </div>
              </div>

              <div class="form-group">
               <div class="row">
                 <div class="col-md-3">
                  <div class="form-group">
                    <label>Encargado</label>
                    <div class="input-group">
                      <span class="input-group-addon">
                       <i class="glyphicon glyphicon-wrench"></i>
                      </span>
                      <input type="text" class="form-control" name="inpencargado" value="<?php echo remove_junk($reparaciones['encargado']); ?>">
                   </div>
                  </div>
                 </div>
                 <div class="col-md-4">
                  <div class="form-group">
                    <label>Monto</label>
                    <div class="input-group">
                      <span class="input-group-addon">
                        <i><b>Q</b></i>
                      </span>
                      <input type="price" class="form-control" name="inpmonto" value="<?php echo remove_junk($reparaciones['monto']);?>">
                   </div>
                  </div>
                 </div>
                  <div class="col-md-5" >
                   <div class="form-group">
                     <label>Fecha de edición</label>
                    <div class="input-group">
                        <span class="input-group-addon">
                            <i class="glyphicon glyphicon-calendar"></i>
                        </span>
                        <input type="datetime" class="form-control" name="inpfecha" value="<?php echo remove_junk($reparaciones['fecha']);?>">
                    </div>
                   </div>
                  </div>
               </div>
              </div>
              <button type="submit" name="reparacioness" class="btn btn-primary">EDITAR</button>
          </form>
         </div>
        </div>
      </div>
  </div>

<?php include_once('layouts/footer.php'); ?>
