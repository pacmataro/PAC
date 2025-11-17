<?php 
//Activamos el almacenamiento en el buffer
ob_start();
session_start();
 
if (!isset($_SESSION["nombre"]))
{
  header("Location: login.html");
}
else
{
require 'header.php';

if ($_SESSION['escritorio']==1)
{
	require_once "../modelos/Consultas.php";
  $consulta = new Consultas();
  $usuarioActivo=$_SESSION["id_usuario"];
  if ($usuarioActivo==43) {
    
  }else {
    
  }
  

  
   //Datos para mostrar el gráfico de barras de las transacciones
 
  //Quitamos la última coma

 
  
  //Datos para mostrar el gráfico de barras de las transacciones
  
  
  //Quitamos la última coma


  //Datos para mostrar el gráfico de barras de las transacciones
  $ingresos1 = $consulta->ingresosultimo_mes();
  $fechasi='';
  $totalesi='';
  while ($regfechai= $ingresos1->fetch_object()) {
    $fechasi=$fechasi.'"'.$regfechai->fecha .'",';
    $totalesi=$totalesi.$regfechai->total .','; 
  }
  //Quitamos la última coma
  $fechasi=substr($fechasi, 0, -1);
  $totalesi=substr($totalesi, 0, -1);


?>
<!--Contenido-->
      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">        
        <!-- Main content -->
        <section class="content">
            <div class="row">
              <div class="col-md-12">
                  <div class="box">
                    <div class="box-header with-border">
                          <h1 class="box-title">Escritorio </h1>
                        <div class="box-tools pull-right">
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <!-- centro -->
                    <div class="panel-body">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                          <div class="small-box bg-aqua">
                              <div class="inner">
                                <h4 style="font-size:17px;">
                                </h4>
                                <strong>S/ <?php echo number_format($totalt,2); ?></strong>
                                <p>Número</p>
                              </div>
                              <div class="icon">
                                <i class="ion ion-bag"></i>
                              </div>
                              <a href="" class="small-box-footer">Número <i class="fa fa-arrow-circle-right"></i></a>                              
                          </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                          <div class="small-box bg-green">
                              <div class="inner">
                                <h4 style="font-size:17px;">
                                </h4>
                                <strong>S/ <?php echo number_format($totale,2); ?></strong>
                                <p>Disponiblesaldo</p>
                              </div>
                              <div class="icon">
                                <i class="ion ion-bag"></i>
                              </div>
                              <a href="" class="small-box-footer">Disponiblesaldo <i class="fa fa-arrow-circle-right"></i></a>                              
                          </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6" >
                          <div class="small-box bg-red">
                              <div class="inner">
                                <h4 style="font-size:17px;">
                                </h4>
                                <strong>S/ <?php echo number_format($totals,2); ?></strong>
                                <p>Saldo</p>
                              </div>
                              <div class="icon">
                                <i class="ion ion-bag"></i>
                              </div>
                              <a href="" class="small-box-footer">Saldo2 <i class="fa fa-arrow-circle-right"></i></a>
                          </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                          <div class="small-box bg-purple">
                              <div class="inner">
                                <h4 style="font-size:17px;">
                                </h4>
                                <strong>S/ <?php echo number_format($totali,2); ?></strong>
                                <p>Número</p>
                              </div>
                              <div class="icon">
                                <i class="ion ion-bag"></i>
                              </div>
                              <a href="" class="small-box-footer">Número2 <i class="fa fa-arrow-circle-right"></i></a>
                          </div>
                        </div>  

                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                          <div class="box box-primary">
                            <div class="box-header with-border">
                                Transacciones ultimos meses
                            </div>
                            <div class="box-body">
                              <canvas id="transacciones" width="400" height="300"></canvas>
                            </div>
                          </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                          <div class="box box-primary">
                            <div class="box-header with-border">
                                Egresos ultimos meses
                            </div>
                            <div class="box-body">
                              <canvas id="egresos" width="400" height="300"></canvas>
                            </div>
                          </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                          <div class="box box-primary">
                            <div class="box-header with-border">
                                Ingresos ultimos meses
                            </div>
                            <div class="box-body">
                              <canvas id="ingresos" width="400" height="300"></canvas>
                            </div>
                          </div>
                        </div>
                    </div><!--Fin centro -->
                  </div><!-- /.box -->
              </div><!-- /.col -->
          </div><!-- /.row -->
      </section><!-- /.content -->
 
    </div><!-- /.content-wrapper -->
  <!--Fin-Contenido-->
<?php
}
else
{
  require 'noacceso.php';
}
 
require 'footer.php';
?>
<script type="text/javascript" src="scripts/transaccionesfecha.js"></script>
<script type="text/javascript" src="scripts/egresosfecha.js"></script>
<script type="text/javascript" src="scripts/ingresosfecha.js"></script>
<script src="../public/js/Chart.min.js"></script>
<script src="../public/js/Chart.bundle.min.js"></script>
<script type="text/javascript">
  
var ctx = document.getElementById("transacciones").getContext('2d');
var transacciones = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [<?php echo $fechast; ?>],
        datasets: [{
            label: 'Transacciones ultimos meses',
            data: [<?php echo $totalest; ?>],
            backgroundColor: [
                'rgba(255, 99, 132, 0.2)',
                'rgba(54, 162, 235, 0.2)',
                'rgba(255, 206, 86, 0.2)',
                'rgba(75, 192, 192, 0.2)',
                'rgba(153, 102, 255, 0.2)',
                'rgba(255, 159, 64, 0.2)',
                'rgba(255, 99, 132, 0.2)',
                'rgba(54, 162, 235, 0.2)',
                'rgba(255, 206, 86, 0.2)',
                'rgba(75, 192, 192, 0.2)',
                'rgba(153, 102, 255, 0.2)',
                'rgba(255, 159, 64, 0.2)'
            ],
            borderColor: [
                'rgba(255,99,132,1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)',
                'rgba(255,99,132,1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            yAxes: [{
                ticks: {
                    beginAtZero:true
                }
            }]
        }
    }
});
</script>

<script type="text/javascript">
var ctx = document.getElementById("egresos").getContext('2d');
var egresos = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [<?php echo $fechase; ?>],
        datasets: [{
            label: 'Egresos ultimos meses',
            data: [<?php echo $totalese; ?>],
            backgroundColor: [
                'rgba(255, 99, 132, 0.2)',
                'rgba(54, 162, 235, 0.2)',
                'rgba(255, 206, 86, 0.2)',
                'rgba(75, 192, 192, 0.2)',
                'rgba(153, 102, 255, 0.2)',
                'rgba(255, 159, 64, 0.2)',
                'rgba(255, 99, 132, 0.2)',
                'rgba(54, 162, 235, 0.2)',
                'rgba(255, 206, 86, 0.2)',
                'rgba(75, 192, 192, 0.2)',
                'rgba(153, 102, 255, 0.2)',
                'rgba(255, 159, 64, 0.2)'
            ],
            borderColor: [
                'rgba(255,99,132,1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)',
                'rgba(255,99,132,1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            yAxes: [{
                ticks: {
                    beginAtZero:true
                }
            }]
        }
    }
});
</script>

<script type="text/javascript">
var ctx = document.getElementById("ingresos").getContext('2d');
var ingresos = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [<?php echo $fechasi; ?>],
        datasets: [{
            label: 'Ingresos ultimos meses',
            data: [<?php echo $totalesi; ?>],
            backgroundColor: [
                'rgba(255, 99, 132, 0.2)',
                'rgba(54, 162, 235, 0.2)',
                'rgba(255, 206, 86, 0.2)',
                'rgba(75, 192, 192, 0.2)',
                'rgba(153, 102, 255, 0.2)',
                'rgba(255, 159, 64, 0.2)',
                'rgba(255, 99, 132, 0.2)',
                'rgba(54, 162, 235, 0.2)',
                'rgba(255, 206, 86, 0.2)',
                'rgba(75, 192, 192, 0.2)',
                'rgba(153, 102, 255, 0.2)',
                'rgba(255, 159, 64, 0.2)'
            ],
            borderColor: [
                'rgba(255,99,132,1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)',
                'rgba(255,99,132,1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            yAxes: [{
                ticks: {
                    beginAtZero:true
                }
            }]
        }
    }
});
</script>
<script type="text/javascript" >
  $(document).ready(function(){
    if ($usuarioActivo==43) {
      document.getElementById("indicadorSamir").style.display.(true);
    }
  })
</script>
<?php 
}
ob_end_flush();
?>