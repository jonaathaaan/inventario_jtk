<?php
  $page_title = 'Lista de ventas';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(3);
?>
<?php
$repara = find_all_fixes();
?>
<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-6">
    <?php echo display_msg($msg); ?>
  </div>
</div>
  <div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading clearfix">
          <strong>
            <span class="glyphicon glyphicon-th"></span>
            <span>Todas las reparaciones</span>
          </strong>
          <div class="pull-right">
            <a href="add_reparacion.php" class="btn btn-primary">Agregar Reparación</a>
          </div>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th class="text-center" style="width: 50px;">#</th>
                <th> Descripción </th>
                <th style="width: 15%;"> Encargado</th>
                <th style="width: 15%;"> Monto </th>
                <th class="text-center" style="width: 15%;"> Fecha </th>
                <th class="text-center" style="width: 100px;"> Acciones </th>
             </tr>
            </thead>
           <tbody>
             <?php foreach ($repara as $repar):?>
             <tr>
               <td class="text-center"><?php echo count_id();?></td>
               <td><?php echo remove_junk($repar['descripcion']); ?></td>
               <td><?php echo remove_junk($repar['encargado']) ; ?></td>
               <td>Q.<?php echo remove_junk($repar['monto']); ?></td>
               <td class="text-center"><?php echo remove_junk($repar['fecha']); ?></td>
               <td class="text-center">
                  <div class="btn-group">
                     <a href="edit_reparaciones.php?id=<?php echo (int)$repar['id_reparacion'];?>" class="btn btn-warning btn-xs"  title="Edit" data-toggle="tooltip">
                       <span class="glyphicon glyphicon-edit"></span>
                     </a>
                     <a href="delete_reparaciones.php?id=<?php echo (int)$repar['id_reparacion'];?>" class="btn btn-danger btn-xs"  title="Delete" data-toggle="tooltip">
                       <span class="glyphicon glyphicon-trash"></span>
                     </a>
                  </div>
               </td>
             </tr>
             <?php endforeach;?>
           </tbody>
         </table>
        </div>
      </div>
    </div>
  </div>
<?php include_once('layouts/footer.php'); ?>
