<?php
require_once('includes/load.php');
if (!$session->isUserLoggedIn(true)) {
  redirect('index.php', false);
}

$html = '';

// Auto-suggestion de productos
if (isset($_POST['product_name']) && strlen($_POST['product_name']) > 0) {
  $products = find_product_by_title($_POST['product_name']);

  if ($products) {
    foreach ($products as $product) {
      $html .= "<li class=\"list-group-item\">" . remove_junk($product['name']) . "</li>";
    }
  } else {
    $html .= '<li class="list-group-item">No encontrado</li>';
  }

  echo json_encode($html);
  exit;
}

// Búsqueda completa del producto
if (isset($_POST['p_name']) && strlen($_POST['p_name']) > 0) {
  $product_title = remove_junk($db->escape($_POST['p_name']));
  $results = find_all_product_info_by_title($product_title);

  if ($results) {
    foreach ($results as $result) {
      $sale_price = remove_junk($result['sale_price']);
      $name = remove_junk($result['name']);
      $id = (int)$result['id'];

      $html .= "<tr>";
      $html .= "<td id=\"s_name\">$name</td>";
      $html .= "<input type=\"hidden\" name=\"s_id\" value=\"$id\">";
      $html .= "<td><input type=\"text\" class=\"form-control\" name=\"price\" value=\"$sale_price\"></td>";
      $html .= "<td id=\"s_qty\"><input type=\"text\" class=\"form-control\" name=\"quantity\" value=\"1\"></td>";
      $html .= "<td><input type=\"text\" class=\"form-control\" name=\"total\" value=\"$sale_price\"></td>";
      $html .= "<td><input type=\"date\" class=\"form-control datePicker\" name=\"date\" data-date data-date-format=\"yyyy-mm-dd\"></td>";
      $html .= "<td><button type=\"submit\" name=\"add_sale\" class=\"btn btn-primary\">Agregar</button></td>";
      $html .= "</tr>";
    }
  } else {
    $html = '<tr><td colspan="6">El producto no se encuentra registrado en la base de datos</td></tr>';
  }

  echo json_encode($html);
  exit;
}
?>