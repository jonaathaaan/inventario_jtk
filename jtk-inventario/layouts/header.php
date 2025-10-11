<?php $user = current_user(); ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <!-- ✅ Corrige el zoom en móvil -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?php 
        if (!empty($page_title)) {
            echo remove_junk($page_title);
        } elseif (!empty($user)) {
            echo ucfirst($user['name']);
        } else {
            echo "Motorepuestos JTK";
        }
        ?>
    </title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/css/datepicker3.min.css" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="libs/css/main.css" />
</head>

<body>
    <?php if ($session->isUserLoggedIn(true)): ?>

    <!-- 🔹 HEADER -->

    <header id="header" class="navbar navbar-inverse navbar-fixed-top">
        <div class="container-fluid">
            <div class="navbar-header">

                <!-- 🔹 Botón hamburguesa -->
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                    data-target="#sidebar-menu">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <!-- 🔹 Brand -->
                <a class="navbar-brand" href="admin.php" id="jtktitulo">
                    <b style="color: white;">MOTOREPUESTOS</b> <span style="color:yellow"><b>JTK</b></span>
                </a>
            </div>

            <!-- 🔹 Menú derecho -->
            <ul class="nav navbar-nav navbar-right info-menu">
                <li class="header-date">
                    <strong
                        class="horayfecha"><?php date_default_timezone_set('America/Guatemala'); echo date('Y-m-d H:i'); ?></strong>
                </li>
                <li class="dropdown profile">
                    <a style="background:transparent;" href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <img src="uploads/users/qt967kf10.jpg" class="img-circle img-inline" alt="user-image">
                        <span class="dropdown-lab"> Sistema <i class="caret"></i></span>

                        <i id="sistemacel" class="glyphicon glyphicon-cog"></i>
                    </a>
                    <!-- Icono fijo -->

                    <ul class="dropdown-menu">
                        <li id="alturamenu"><a id="menuicono" href=" profile.php?id=10"><i
                                    class="glyphicon glyphicon-user"></i>
                                Perfil</a></li>
                        <li id="alturamenu"><a id="menuicono" href="edit_account.php"><i
                                    class="glyphicon glyphicon-cog"></i>
                                Configuración</a></li>
                        <li id="alturamenu"><a id="toggle-darkmode" style="color: white; background-color: transparent;"
                                href="#"><i class="glyphicon glyphicon-adjust"></i>
                                Modo oscuro</a>
                        </li>
                        <li id="alturamenu"><a id="menuicono" class="last" href="logout.php"><i
                                    class="glyphicon glyphicon-off"></i>
                                Salir</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </header>



    <!-- 🔹 SIDEBAR -->
    <div class="sidebar collapse navbar-collapse" id="sidebar-menu">
        <?php if($user['user_level'] === '1'): ?>
        <?php include_once('admin_menu.php'); ?>
        <?php elseif($user['user_level'] === '2'): ?>
        <?php include_once('special_menu.php'); ?>
        <?php elseif($user['user_level'] === '3'): ?>
        <?php include_once('user_menu.php'); ?>
        <?php endif; ?>
    </div>

    <!-- 🔹 PAGE -->
    <div class="page">
        <div class="container">
            <?php else: ?>
            <!-- Si no está logueado -->
            <?php endif; ?>

            <!-- JS -->
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
            <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

            </script>
</body>

</html>