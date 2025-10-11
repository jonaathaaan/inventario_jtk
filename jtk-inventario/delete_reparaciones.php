<?php
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(2);
?>
<?php
  $reparaciones = find_by_idd('reparaciones',(int)$_GET['id']);
  if(!$reparaciones){
    $session->msg("d","ID vacío");
    redirect('product.php');
  }
?>
<?php
  $delete_id = delete_by_idd('reparaciones',(int)$reparaciones['id_reparacion']);
  if($delete_id){
      $session->msg("s","Producto eliminado");
      redirect('reparaciones.php');
  } else {
      $session->msg("d","Eliminación falló");
      redirect('reparaciones.php');
  }
?>
