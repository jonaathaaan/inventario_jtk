<?php
  /**
   * media.php
   * Galería / lista de imágenes en tabla (responsive) + modal para ver en grande + paginación
   *
   * Instrucciones:
   * - Reemplaza tu media.php por este archivo.
   * - Mantiene tu lógica de subida y eliminación (delete_media.php).
   * - Ajusta $per_page si deseas mostrar más/menos miniaturas por página.
   */

  $page_title = 'Lista de imagenes';
  require_once('includes/load.php');
  page_require_level(2);

  // Subida (mantengo tu lógica)
  if(isset($_POST['submit'])) {
    $photo = new Media();
    $photo->upload($_FILES['file_upload']);
    if($photo->process_media()){
        $session->msg('s','Imagen subida al servidor.');
        redirect('media.php');
    } else{
      $session->msg('d',join($photo->errors));
      redirect('media.php');
    }
  }

  // Traer todos los archivos (tu función)
  $media_files = find_all('media'); // devuelve array
  $total_items = count($media_files);

  // PAGINACION (array_slice). Si prefieres SQL con LIMIT/OFFSET lo hago también.
  $per_page = 12; // ajustar si quieres
  $page = (isset($_GET['page']) && is_numeric($_GET['page'])) ? (int)$_GET['page'] : 1;
  if($page < 1) $page = 1;
  $total_pages = max(1, ceil($total_items / $per_page));
  if($page > $total_pages) $page = $total_pages;
  $offset = ($page - 1) * $per_page;
  $paged_files = array_slice($media_files, $offset, $per_page);

  // Ruta base para thumbnails / imagenes (ajusta si usas otra carpeta)
  $upload_base = 'uploads/products/';

?>
<?php include_once('layouts/header.php'); ?>

<!-- ===== CSS específico (puedes moverlo a tu main.css) ===== -->
<style>
/* Tabla responsiva y miniaturas */
.table-responsive {
    overflow-x: auto;
}

.media-thumb-small {
    width: 84px;
    height: 64px;
    object-fit: cover;
    border-radius: 6px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

/* Botones pequeños */
.btn-xs-custom {
    padding: 6px 8px;
    font-size: 12px;
    border-radius: 6px;
}

/* Modal / lightbox */
#imgModalBackdrop {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.7);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 1600;
}

#imgModalBackdrop.active {
    display: flex;
}

#imgModalCard {
    max-width: 960px;
    width: 96%;
    max-height: 90vh;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

#imgModalCard img {
    width: 100%;
    height: auto;
    max-height: calc(90vh - 64px);
    object-fit: contain;
    background: #000;
}

#imgModalFooter {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 12px;
    gap: 8px;
    background: #fafafa;
}

/* Tabla mobile fallback: convert rows to cards */
@media (max-width: 768px) {
    .table-responsive table {
        display: none;
    }

    .mobile-gallery {
        display: block;
        gap: 12px;
    }

    .mobile-card {
        background: #fff;
        padding: 10px;
        border-radius: 8px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .mobile-card img {
        width: 80px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
    }

    .mobile-meta {
        font-size: 13px;
        color: #333;
    }
}

/* Pagination */
.pagination-custom {
    display: flex;
    gap: 8px;
    justify-content: center;
    margin-top: 14px;
    flex-wrap: wrap;
}

.pagination-custom a,
.pagination-custom span {
    padding: 6px 10px;
    border-radius: 6px;
    border: 1px solid #e0e0e0;
    background: #fff;
    color: #333;
    text-decoration: none;
}

.pagination-custom .active {
    background: #254887;
    color: #fff;
    border-color: #254887;
}

/* Mensaje de vacío */
.empty-state {
    padding: 20px;
    text-align: center;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.04);
}

/* Ajustes de iconos/colores para consistencia */
.small-muted {
    color: #666;
    font-size: 13px;
}
</style>

<div class="row">
    <div class="col-md-12">
        <?php echo display_msg($msg); ?>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading clearfix">
                <span class="glyphicon glyphicon-camera"></span>
                <span style="margin-left:8px; font-weight:600;">Lista de imágenes</span>

                <div class="pull-right">
                    <form class="form-inline" action="media.php" method="POST" enctype="multipart/form-data"
                        style="display:flex; gap:8px; align-items:center;">
                        <label class="btn btn-default btn-file" style="width:23rem;margin:0; padding:6px 10px;">
                            <input type="file" name="file_upload" multiple="multiple" style="display:inline-block;">
                        </label>
                        <button type="submit" name="submit" class="btn btn-default btn-xs-custom">Subir</button>
                    </form>
                </div>
            </div>

            <div class="panel-body">
                <?php if($total_items == 0): ?>
                <div class="empty-state">No hay imágenes cargadas. Usa el formulario para subir archivos.</div>
                <?php else: ?>

                <!-- TABLE view (desktop & tablet) -->
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th class="text-center" style="width:50px;">#</th>
                                <th class="text-center">Imagen</th>
                                <th class="text-center">Descripción</th>
                                <th class="text-center" style="width:20%;">Tipo</th>
                                <th class="text-center" style="width:120px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($paged_files as $i => $media_file): 
                $index = $offset + $i + 1;
                $id = (int)$media_file['id'];
                $file = $media_file['file_name'];
                $type = $media_file['file_type'];
                $path = $upload_base . $file;
                ?>
                            <tr>
                                <td class="text-center"><?php echo $index; ?></td>
                                <td class="text-center">
                                    <img style="height: 100px; width:100px;" src="<?php echo $path; ?>"
                                        alt="<?php echo htmlentities($file); ?>" class="media-thumb-small"
                                        data-full="<?php echo $path; ?>" style="cursor:pointer;"
                                        onclick="openImageModal('<?php echo addslashes($path); ?>','<?php echo addslashes($file); ?>')">
                                </td>
                                <td class="text-center" style="vertical-align:middle;">
                                    <?php echo htmlentities($file); ?></td>
                                <td class="text-center" style="vertical-align:middle;">
                                    <?php echo htmlentities($type); ?></td>
                                <td class="text-center" style="vertical-align:middle;">
                                    <a href="<?php echo $path; ?>" class="btn btn-default btn-xs-custom"
                                        target="_blank">Abrir</a>
                                    <a href="delete_media.php?id=<?php echo $id; ?>"
                                        class="btn btn-danger btn-xs-custom"
                                        onclick="return confirm('¿Eliminar esta imagen?');" title="Eliminar"><span
                                            class="glyphicon glyphicon-trash"></span></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Mobile fallback: cards -->
                <div class="mobile-gallery" style="display:none;">
                    <?php foreach($paged_files as $i => $media_file):
            $id = (int)$media_file['id'];
            $file = $media_file['file_name'];
            $type = $media_file['file_type'];
            $path = $upload_base . $file;
          ?>
                    <div class="mobile-card">
                        <img src="<?php echo $path;?>" alt="<?php echo htmlentities($file);?>"
                            onclick="openImageModal('<?php echo addslashes($path); ?>','<?php echo addslashes($file); ?>')"
                            style="cursor:pointer;">
                        <div style="flex:1;">
                            <div class="mobile-meta"><?php echo htmlentities($file);?></div>
                            <div class="small-muted"><?php echo htmlentities($type);?></div>
                        </div>
                        <div style="display:flex; flex-direction:column; gap:6px;">
                            <a href="<?php echo $path;?>" class="btn btn-default btn-xs-custom"
                                target="_blank">Abrir</a>
                            <a href="delete_media.php?id=<?php echo $id;?>" class="btn btn-danger btn-xs-custom"
                                onclick="return confirm('¿Eliminar esta imagen?');"><span
                                    class="glyphicon glyphicon-trash"></span></a>
                        </div>
                    </div>
                    <?php endforeach;?>
                </div>

                <!-- PAGINATION -->
                <div class="pagination-custom" role="navigation" aria-label="Paginación">
                    <?php if($page > 1): ?>
                    <a href="media.php?page=<?php echo $page-1; ?>">&laquo; Anterior</a>
                    <?php else: ?>
                    <span style="opacity:0.5;">&laquo; Anterior</span>
                    <?php endif; ?>

                    <?php
            // Rango de páginas: mostrar ±2 alrededor
            $start = max(1, $page - 2);
            $end = min($total_pages, $page + 2);
            if($start > 1) echo '<a href="media.php?page=1">1</a>' . ($start>2 ? '<span>...</span>' : '');
            for($p = $start; $p <= $end; $p++):
          ?>
                    <?php if($p == $page): ?>
                    <span class="active"><?php echo $p; ?></span>
                    <?php else: ?>
                    <a href="media.php?page=<?php echo $p; ?>"><?php echo $p; ?></a>
                    <?php endif; ?>
                    <?php endfor;
            if($end < $total_pages) echo ($end < $total_pages-1 ? '<span>...</span>' : '') . '<a href="media.php?page='.$total_pages.'">'.$total_pages.'</a>';
          ?>

                    <?php if($page < $total_pages): ?>
                    <a href="media.php?page=<?php echo $page+1; ?>">Siguiente &raquo;</a>
                    <?php else: ?>
                    <span style="opacity:0.5;">Siguiente &raquo;</span>
                    <?php endif; ?>
                </div>

                <?php endif; // end if total_items ?>
            </div>
        </div>
    </div>
</div>

<!-- IMAGE MODAL -->
<div id="imgModalBackdrop" aria-hidden="true" role="dialog" aria-label="Visualizador de imagen">
    <div id="imgModalCard" role="document">
        <img id="imgModalFull" src="" alt="Imagen ampliada">
        <div id="imgModalFooter">
            <div id="imgModalCaption" class="small-muted"></div>
            <div style="display:flex; gap:8px;">
                <button type="button" id="imgModalClose" class="btn btn-default btn-xs-custom">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<?php include_once('layouts/footer.php'); ?>

<!-- ===== JavaScript para modal + responsive fallback ===== -->
<script>
(function() {
    // Obtener todos los elementos mostrados en la página actual (orden de paged_files)
    const rows = Array.from(document.querySelectorAll('.table tbody tr'));
    const mobileCards = Array.from(document.querySelectorAll('.mobile-card'));
    // Para navegación del modal usamos una lista reunida desde DOM (thumbnails)
    const thumbs = Array.from(document.querySelectorAll('.media-thumb-small, .mobile-card img'));
    const images = thumbs.map(t => t.getAttribute('data-full') || t.src || t.getAttribute('src'));
    const titles = thumbs.map(t => {
        // buscamos nombre en la fila correspondiente (tercera celda) o alt
        const tr = t.closest('tr');
        if (tr) {
            const td = tr.querySelectorAll('td')[2];
            if (td) return td.textContent.trim();
        }
        return t.getAttribute('alt') || '';
    });

    const modalBackdrop = document.getElementById('imgModalBackdrop');
    const modalImg = document.getElementById('imgModalFull');
    const modalCaption = document.getElementById('imgModalCaption');
    const modalClose = document.getElementById('imgModalClose');

    let current = 0;

    function openImageModal(src, title) {
        // determine index
        let idx = images.indexOf(src);
        if (idx === -1) idx = 0;
        current = idx;
        modalImg.src = src;
        modalCaption.textContent = title || titles[current] || '';
        modalBackdrop.classList.add('active');
        modalBackdrop.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        modalClose.focus();
    }
    // expose to global, used by onclick attributes in the table
    window.openImageModal = openImageModal;

    function closeModal() {
        modalBackdrop.classList.remove('active');
        modalBackdrop.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    function nextModalImage() {
        if (images.length === 0) return;
        current = (current + 1) % images.length;
        modalImg.src = images[current];
        modalCaption.textContent = titles[current] || '';
    }

    function prevModalImage() {
        if (images.length === 0) return;
        current = (current - 1 + images.length) % images.length;
        modalImg.src = images[current];
        modalCaption.textContent = titles[current] || '';
    }

    // Event listeners
    modalClose.addEventListener('click', closeModal);
    modalBackdrop.addEventListener('click', function(e) {
        if (e.target === modalBackdrop) closeModal();
    });
    document.addEventListener('keydown', function(e) {
        if (modalBackdrop.classList.contains('active')) {
            if (e.key === 'Escape') closeModal();
            if (e.key === 'ArrowRight') nextModalImage();
            if (e.key === 'ArrowLeft') prevModalImage();
        }
    });

    // Click on thumbnails for mobile cards too
    const thumbElems = document.querySelectorAll('.media-thumb-small, .mobile-card img');
    thumbElems.forEach(function(el) {
        el.addEventListener('click', function() {
            const src = el.getAttribute('data-full') || el.getAttribute('src');
            let title = '';
            // try to find title in same row/card
            const tr = el.closest('tr');
            if (tr) {
                const td = tr.querySelectorAll('td')[2];
                if (td) title = td.textContent.trim();
            } else {
                const card = el.closest('.mobile-card');
                if (card) title = card.querySelector('.mobile-meta') ? card.querySelector(
                    '.mobile-meta').textContent.trim() : '';
            }
            openImageModal(src, title);
        });
    });

    // Responsive: show table on desktop, mobile cards on small screens
    function handleResponsive() {
        const mobileView = window.matchMedia('(max-width: 768px)').matches;
        const mobileGallery = document.querySelector('.mobile-gallery');
        const tableWrapper = document.querySelector('.table-responsive');
        if (mobileView) {
            if (mobileGallery) mobileGallery.style.display = 'block';
            if (tableWrapper) tableWrapper.style.display = 'none';
        } else {
            if (mobileGallery) mobileGallery.style.display = 'none';
            if (tableWrapper) tableWrapper.style.display = 'block';
        }
    }
    window.addEventListener('resize', handleResponsive);
    handleResponsive();

})();
</script>