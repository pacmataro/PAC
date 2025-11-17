<?php
if (strlen(session_id()) < 1)
 session_start();
$ipserver="192.168.1.2";
//$ipserver="127.0.0.1";
?>

<!DOCTYPE html>

<html>

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>PACC</title>

    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    
    <!-- Bootstrap 3.3.5 -->
    <link rel="stylesheet" href="../public/css/bootstrap.min.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="../public/css/font-awesome.css">
    
    <!-- Theme style -->
    <link rel="stylesheet" href="../public/css/AdminLTE.min.css">
    
    <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="../public/css/_all-skins.min.css">
    <link rel="apple-touch-icon" href="../public/img/apple-touch-icon.png">
    <link rel="shortcut icon" href="../public/img/favicon.ico">


    <!-- DATATABLES -->
    <link rel="stylesheet" type="text/css" href="../public/datatables/jquery.dataTables.min.css">
    <link href="../public/datatables/buttons.dataTables.min.css" rel="stylesheet">
    <link href="../public/datatables/responsive.dataTables.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/ccs" href="../public/ccs/bootstrap-select.min.css">


      <!-- DataTables 2.0-->
    <link rel="stylesheet" href="../public/datatables.net-bs/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="../public/datatables.net-bs/css/responsive.bootstrap.min.css">
      <!-- new responsive -->
    <link rel="stylesheet" type="text/ccs" href="../public/css/responsive.bootstrap.min.css">



  </head>


  <body class="hold-transition skin-blue sidebar-collapse sidebar-mini">

    <div class="wrapper">

      <header class="main-header">

        <!-- Logo -->
        <a href="afiliados.php" class="logo">

          <!-- mini logo for sidebar mini 50x50 pixels -->
          <span class="logo-mini"><h4>PACC</h4></span>

          <!-- logo for regular state and mobile devices -->
          <span class="logo-lg"><b>PACC</b> Plataforma</span>
        </a>

        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top" role="navigation">

          <!-- Sidebar toggle button-->
          <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Navegación</span>
          </a>
          <!-- Navbar Right Menu -->
          <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">

              <!-- Messages: style can be found in dropdown.less-->
              
              <!-- User Account: style can be found in dropdown.less -->
              <li class="dropdown user user-menu">

                <a href="#" class="dropdown-toggle" data-toggle="dropdown">

                  <!-- <img src="../public/dist/img/user2-160x160.jpg" class="user-image" alt="User Image"> -->
                  <img src="../public/dist/img/260.png" class="user-image" alt="User Image">
                  <span class="hidden-xs"><?php echo $_SESSION['nombre']; ?></span>
                </a>
                <ul class="dropdown-menu">
                  <!-- User image -->
                  <li class="user-header">
                    <img src="../public/dist/img/260.png" class="img-circle" alt="User Image">
                    <p> Usuario PACC
                      <small>@PACC</small>
                    </p>
                  </li>
                  
                  <!-- Menu Footer-->
                  <li class="user-footer">
                    
                    <div class="pull-right">
                      <a href="../ajax/usuario.php?op=salir" class="btn btn-default btn-flat">Cerrar</a>
                    </div>
                  </li>
                </ul>
              </li>
              
            </ul>
          </div>

        </nav>
      </header>

      <!-- Left side column. contains the logo and sidebar -->
      <aside class="main-sidebar">

        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">       

          <!-- sidebar menu: : style can be found in sidebar.less -->
          <ul class="sidebar-menu">
            <li class="header"></li>
              <?php
                if ($_SESSION['escritorio']==1) {
                  echo'<li>
                          <a href="http://'.$ipserver.'/PAC/vistas/escritorio.php">
                            <i class="fa fa-bar-chart"></i> <span>Escritorio</span>
                          </a>
                        </li>';
                }
              ?>

              <?php
                if ($_SESSION['afiliados']==1) {
                  echo'<li>
                          <a href="http://'.$ipserver.'/PAC/vistas/afiliados.php">
                            <i class="fa fa-address-book-o"></i> <span>Afiliados</span>
                          </a>
                        </li>';
                }
              ?> 
            
            <?php
              if ($_SESSION['desahucios']==1) {
                echo'<li>
                        <a href="http://'.$ipserver.'/PAC/vistas/desahucios.php">
                          <i class="fa fa-hand-paper-o"></i> <span>Desahucios</span>
                        </a>
                      </li>';
              }
            ?>

            <?php
              if ($_SESSION['cuotas']==1) {
                echo'<li>
                        <a href="http://'.$ipserver.'/PAC/vistas/cuotas.php">
                          <i class="fa fa-pie-chart"></i> <span>Cuotas</span>
                        </a>
                      </li>';
              }
            ?>

            <?php
              if ($_SESSION['ingresos']==1) {
                echo' <li>
                        <a href="http://'.$ipserver.'/PAC/vistas/ingresos.php">
                          <i class="fa fa-money"></i> <span>Ingresos</span>
                        </a>
                      </li>';
              }
            ?>

            <?php
              if ($_SESSION['egresos']==1) {
                echo' <li>
                        <a href="http://'.$ipserver.'/PAC/vistas/egresos.php">
                          <i class="fa fa-handshake-o"></i> <span>Egresos</span>
                        </a>
                      </li>';
              }
            ?>

            <?php
              if ($_SESSION['ordenes']==1) {
                echo' <li>
                        <a href="http://'.$ipserver.'/PAC/vistas/ordenes.php">
                          <i class="fa fa-shopping-cart"></i> <span>Or.Compra</span>
                        </a>
                      </li>';
              }
            ?>

            <?php
              if ($_SESSION['usuario']==1) {
                echo' <li>
                        <a href="http://'.$ipserver.'/PAC/vistas/usuario.php">
                          <i class="fa fa-user-o"></i> <span>Usuario</span>
                        </a>
                      </li>';
              }
            ?> 

            <?php
              if ($_SESSION['permiso']==1) {
                echo' <li>
                        <a href="http://'.$ipserver.'/PAC/vistas/permiso.php">
                          <i class="fa fa-exclamation"></i> <span>Permiso</span>
                        </a>
                      </li>';
               }
            ?>   
            

          </ul>
        </section>
        <!-- sidebar -->
      
      </aside> <!-- FIN ASIDE -->