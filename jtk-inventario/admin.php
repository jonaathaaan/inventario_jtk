<?php
  $page_title = 'Admin página de inicio';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(1);

  /* === Datos principales (ya los tenías) === */
  $c_categorie     = count_by_id('categories');
  $c_product       = count_by_id('products');
  $c_sale          = count_by_id('sales');
  $c_user          = count_by_id('users');
  $recent_products = find_recent_product_added('5');
  $recent_sales    = find_recent_sale_added('7'); // Tomamos hasta 7 para una gráfica
  $recent_repara   = find_recent_fix_added('5');

  /* Preparar datos para las gráficas (usar lo que ya viene de la BD) */
  // Gráfica de ventas: etiquetas y montos
  $sales_labels = [];
  $sales_values = [];
  // Si recent_sales vienen con 'date' y 'price'
  foreach ($recent_sales as $rs) {
    $sales_labels[] = isset($rs['date']) ? $rs['date'] : '';
    // Aseguramos valor numérico
    $sales_values[] = (float) (isset($rs['price']) ? $rs['price'] : 0);
  }

  // Gráfica de productos: top por sale_price desde recent_products (fallback)
  $prod_labels = [];
  $prod_values = [];
  foreach ($recent_products as $rp) {
    $prod_labels[] = $rp['name'];
    $prod_values[] = (int) ($rp['sale_price'] ?? 0);
  }

?>
<?php include_once('layouts/header.php'); ?>

<!-- ====== Dashboard adjustments (estilos locales rápidos) ====== -->
<style>
/* Small helpers specifically for dashboard look */
.kpi-card {
    border-radius: 6px;
    padding: 12px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
    background: #fff;
    margin-bottom: 16px;
}

.kpi-icon {
    font-size: 28px;
    width: 64px;
    height: 64px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    color: #fff;
}

.kpi-value {
    font-size: 26px;
    font-weight: 600;
    margin: 0;
}

.kpi-label {
    color: #888;
    margin: 0;
    font-size: 13px;
}

.card-chart {
    padding: 12px;
    border-radius: 6px;
    background: #fff;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
    margin-bottom: 18px;
}

/* Dark mode quick overrides for dashboard cards */
body.dark-mode .kpi-card,
body.dark-mode .card-chart,
body.dark-mode .panel {
    background: #1f1f2a;
    color: #e6e6e6;
    box-shadow: none;
}

body.dark-mode .kpi-label {
    color: #bfbfbf;
}

body.dark-mode .kpi-value {
    color: #fff;
}

/* Make tables responsive and nicer on mobile */
.table-responsive {
    overflow-x: auto;
}

/* Small screens: stack KPIs */
@media (max-width: 767px) {
    .kpi-icon {
        width: 56px;
        height: 56px;
        font-size: 24px;
    }

    .kpi-value {
        font-size: 20px;
    }

    .page {
        padding-top: 1rem;
    }

    /* if needed */
}
</style>

<div class="row">
    <div class="col-md-12">
        <?php echo display_msg($msg); ?>
    </div>
</div>

<!-- KPI ROW -->
<div class="row" id="kpi-row">
    <div class="col-xs-12 col-sm-6 col-md-3">
        <div class="kpi-card clearfix">
            <div class="pull-left">
                <div class="kpi-icon bg-green"><i class="glyphicon glyphicon-user"></i></div>
            </div>
            <div class="pull-right text-right" style="width: calc(100% - 80px);">
                <p class="kpi-value"><?php echo (int)$c_user['total']; ?></p>
                <p class="kpi-label">Usuarios</p>
            </div>
        </div>
    </div>

    <div class="col-xs-12 col-sm-6 col-md-3">
        <div class="kpi-card clearfix">
            <div class="pull-left">
                <div class="kpi-icon bg-red"><i class="glyphicon glyphicon-list"></i></div>
            </div>
            <div class="pull-right text-right" style="width: calc(100% - 80px);">
                <p class="kpi-value"><?php echo (int)$c_categorie['total']; ?></p>
                <p class="kpi-label">Categorías</p>
            </div>
        </div>
    </div>

    <div class="col-xs-12 col-sm-6 col-md-3">
        <div class="kpi-card clearfix">
            <div class="pull-left">
                <div class="kpi-icon bg-blue"><i class="glyphicon glyphicon-shopping-cart"></i></div>
            </div>
            <div class="pull-right text-right" style="width: calc(100% - 80px);">
                <p class="kpi-value"><?php echo (int)$c_product['total']; ?></p>
                <p class="kpi-label">Productos</p>
            </div>
        </div>
    </div>

    <div class="col-xs-12 col-sm-6 col-md-3">
        <div class="kpi-card clearfix">
            <div class="pull-left">
                <div class="kpi-icon bg-yellow"><b>Q</b></div>
            </div>
            <div class="pull-right text-right" style="width: calc(100% - 80px);">
                <p class="kpi-value"><?php echo (int)$c_sale['total']; ?></p>
                <p class="kpi-label">Ventas</p>
            </div>
        </div>
    </div>
</div>

<!-- Charts + lists -->
<div class="row">
    <!-- Left: Ventas (línea) -->
    <div class="col-xs-12 col-md-6">
        <div class="card-chart">
            <h4 style="margin-top:0;"><i class="glyphicon glyphicon-stats"></i> Ventas recientes</h4>
            <div class="chart-container">
                <canvas id="ventasChart"></canvas>
            </div>

        </div>

        <!-- Últimas ventas tabla -->
        <div class="panel panel-default">
            <div class="panel-heading">
                <strong><span class="glyphicon glyphicon-th"></span> ÚLTIMAS VENTAS</strong>
            </div>
            <div class="panel-body table-responsive">
                <table class="table table-striped table-bordered table-condensed">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 25px;">#</th>
                            <th class="text-center">Producto</th>
                            <th class="text-center">Fecha</th>
                            <th class="text-center">Venta total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_sales as $recent_sale): ?>
                        <tr>
                            <td class="text-center"><?php echo count_id(); ?></td>
                            <td><?php echo remove_junk(first_character($recent_sale['name'])); ?></td>
                            <td style="width:85px;"><?php echo remove_junk(ucfirst($recent_sale['date'])); ?></td>
                            <td>Q<?php echo remove_junk(first_character($recent_sale['price'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2"></td>
                            <td class="text-center"><b>Total</b></td>
                            <td>
                                Q<?php echo number_format(@total_prices($recent_sales)[0], 2); ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Right: Productos (barra) + recientes añadidos -->
    <div class="col-xs-12 col-md-6">
        <div class="card-chart">
            <h4 style="margin-top:0;"><i class="glyphicon glyphicon-th-list"></i> Productos recientes</h4>
            <div class="chart-container">
                <canvas id="productosChart"></canvas>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-heading">
                <strong><span class="glyphicon glyphicon-th"></span> Productos recientemente añadidos</strong>
            </div>
            <div class="panel-body">
                <div class="list-group">
                    <?php foreach ($recent_products as $recent_product): ?>
                    <a class="list-group-item clearfix"
                        href="edit_product.php?id=<?php echo (int)$recent_product['id']; ?>">
                        <h4 class="list-group-item-heading">
                            <?php if ($recent_product['media_id'] === '0'): ?>
                            <img class="img-avatar img-circle" src="uploads/products/no_image.jpg" alt="">
                            <?php else: ?>
                            <img class="img-avatar img-circle"
                                src="uploads/products/<?php echo $recent_product['image']; ?>" alt="">
                            <?php endif; ?>
                            <span
                                style="margin-left:8px;"><?php echo remove_junk(first_character($recent_product['name'])); ?></span>
                            <span
                                class="label label-warning pull-right">Q<?php echo (int)$recent_product['sale_price']; ?></span>
                        </h4>
                        <span
                            class="list-group-item-text"><?php echo remove_junk(first_character($recent_product['categorie'])); ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reparaciones resumen -->
<div class="row">
    <div class="col-xs-12 col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading"><strong><span class="glyphicon glyphicon-wrench"></span> ÚLTIMAS
                    REPARACIONES</strong></div>
            <div class="panel-body table-responsive">
                <table class="table table-striped table-bordered table-condensed">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 20px;">#</th>
                            <th>Descripcion</th>
                            <th>Encargado</th>
                            <th>Monto</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_repara as $recent_repa): ?>
                        <tr>
                            <td class="text-center"><?php echo count_id(); ?></td>
                            <td><?php echo remove_junk(first_character($recent_repa['descripcion'])); ?></td>
                            <td><?php echo remove_junk(ucfirst($recent_repa['encargado'])); ?></td>
                            <td>Q<?php echo number_format($recent_repa['monto'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="text-center">
                            <td colspan="2"></td>
                            <td><b>Total</b></td>
                            <td>Q<?php echo number_format(@total_fixprice($recent_repara)[0], 2); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include_once('layouts/footer.php'); ?>

<!-- ====== Scripts para gráficas y comportamiento ====== -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function() {
    // Datos pasados desde PHP
    const ventasLabels = <?php echo json_encode($sales_labels); ?>;
    const ventasData = <?php echo json_encode($sales_values); ?>;

    const prodLabels = <?php echo json_encode($prod_labels); ?>;
    const prodData = <?php echo json_encode($prod_values); ?>;

    // Opciones base que se adaptan a dark-mode
    function getColorsForTheme() {
        const dark = document.body.classList.contains('dark-mode');
        return {
            grid: dark ? '#444' : '#e9e9e9',
            text: dark ? '#e6e6e6' : '#333',
            accent: dark ? 'rgba(54,162,235,0.9)' : 'rgba(54,162,235,0.8)',
            barColors: dark ? ['#36a2eb', '#ff6384', '#ffce56', '#4bc0c0', '#9966ff'] : ['#36a2eb', '#ff6384',
                '#ffce56', '#4bc0c0', '#9966ff'
            ]
        };
    }

    // Crear chart Ventas (línea)
    const ctxV = document.getElementById('ventasChart').getContext('2d');
    const ventasChart = new Chart(ctxV, {
        type: 'line',
        data: {
            labels: ventasLabels,
            datasets: [{
                label: 'Ventas (Q)',
                data: ventasData,
                borderColor: getColorsForTheme().accent,
                backgroundColor: 'transparent',
                tension: 0.25,
                pointRadius: 4,
                pointBackgroundColor: getColorsForTheme().accent
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    ticks: {
                        color: getColorsForTheme().text
                    },
                    grid: {
                        color: getColorsForTheme().grid
                    }
                },
                y: {
                    ticks: {
                        color: getColorsForTheme().text
                    },
                    grid: {
                        color: getColorsForTheme().grid
                    }
                }
            },
            plugins: {
                legend: {
                    labels: {
                        color: getColorsForTheme().text
                    }
                }
            }
        }
    });

    // Crear chart Productos (barras)
    const ctxP = document.getElementById('productosChart').getContext('2d');
    const productosChart = new Chart(ctxP, {
        type: 'bar',
        data: {
            labels: prodLabels,
            datasets: [{
                label: 'Precio de venta (Q)',
                data: prodData,
                backgroundColor: getColorsForTheme().barColors,
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    ticks: {
                        color: getColorsForTheme().text
                    },
                    grid: {
                        color: getColorsForTheme().grid
                    }
                },
                y: {
                    ticks: {
                        color: getColorsForTheme().text
                    },
                    grid: {
                        color: getColorsForTheme().grid
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // Función para actualizar colores cuando cambia el modo oscuro
    function refreshChartsTheme() {
        const colors = getColorsForTheme();
        // Ventas
        ventasChart.data.datasets[0].borderColor = colors.accent;
        ventasChart.data.datasets[0].pointBackgroundColor = colors.accent;
        ventasChart.options.scales.x.ticks.color = colors.text;
        ventasChart.options.scales.x.grid.color = colors.grid;
        ventasChart.options.scales.y.ticks.color = colors.text;
        ventasChart.options.scales.y.grid.color = colors.grid;
        ventasChart.options.plugins.legend.labels.color = colors.text;
        ventasChart.update();

        // Productos
        productosChart.options.scales.x.ticks.color = colors.text;
        productosChart.options.scales.x.grid.color = colors.grid;
        productosChart.options.scales.y.ticks.color = colors.text;
        productosChart.options.scales.y.grid.color = colors.grid;
        productosChart.data.datasets[0].backgroundColor = colors.barColors;
        productosChart.update();
    }

    // Observador para detectar cambios en body.classList (modo oscuro)
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(m) {
            if (m.attributeName === 'class') {
                refreshChartsTheme();
            }
        });
    });
    observer.observe(document.body, {
        attributes: true
    });

    // Si quieres guardar preferencias de dark-mode, ya está manejado por header/footer scripts.
    // Llamar refresh por si la página ya se abrió en dark-mode:
    refreshChartsTheme();

})();
document.addEventListener('DOMContentLoaded', function() {
    // Selector de alertas (Bootstrap por defecto)
    const alertEl = document.querySelector('.alert');
    const page = document.querySelector('.page');

    if (!alertEl || !page) return; // nada que hacer

    // 1) Si la alerta está fuera de .page, la movemos al principio de .page
    if (!page.contains(alertEl)) {
        page.insertBefore(alertEl, page.firstChild);
    }

    // 2) Preparar animación de entrada
    alertEl.classList.add('slide-in');
    // Forzamos reflow para que la animación se aplique correctamente
    void alertEl.offsetWidth;
    // Removemos la clase que ocultaba para animar entrada hacia la posición normal
    alertEl.classList.remove('slide-in');

    // 3) Asegurar que el contenido sea visible en pantalla (si está fuera, hacemos scroll)
    setTimeout(function() {
        const rect = alertEl.getBoundingClientRect();
        if (rect.top < 0 || rect.top > window.innerHeight - 80) {
            alertEl.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    }, 250);

    // 4) Auto-hide opcional: cuando quieras que desaparezca sólo, aquí lo controlas
    //    Si prefieres que el usuario la cierre, comenta el setTimeout siguiente.
    const AUTO_HIDE_MS = 6000; // tiempo en ms antes de ocultar. Pon 0 para desactivar.
    if (AUTO_HIDE_MS > 0) {
        setTimeout(() => {
            // agregar clase que hace fade-out y colapso
            alertEl.classList.add('fade-out');
            // al terminar la animación la eliminamos del DOM (300ms = duración css)
            setTimeout(() => {
                if (alertEl && alertEl.parentNode) alertEl.parentNode.removeChild(alertEl);
            }, 320);
        }, AUTO_HIDE_MS);
    }

    // 5) Si usas un botón de cerrar (x), nos aseguramos que al cerrarlo se elimine sin dejar hueco
    const closeButtons = alertEl.querySelectorAll('[data-dismiss="alert"], .close');
    closeButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            alertEl.classList.add('fade-out');
            setTimeout(() => {
                if (alertEl && alertEl.parentNode) alertEl.parentNode.removeChild(
                    alertEl);
            }, 320);
        });
    });

});
</script>