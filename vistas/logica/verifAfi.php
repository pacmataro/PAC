<?php
require_once "../../config/global.php";
$cod = $_GET['_idAfi'];
	
	if (!empty($cod)) {
      veriAfi($cod);
    }

function veriAfi($cod){
      

      $con = new mysqli(DB_HOST, DB_USERNAME,DB_PASSWORD,DB_NAME);

      mysqli_query($con, 'SET_NAMES"' .DB_ENCODE. '"');
      $sql="SELECT nombre, apPat FROM afiliados WHERE idInt='$cod'";
      $result = $con->query($sql);
      
      $rsoc=array();
      
      if ($result->num_rows == 0) {
        $rsoc[] = array('nomAfi'=>'nulo');
      }else{
         while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
          $nombre=$row['nombre'];
          $apPat=$row['apPat'];
   

          $rsoc[] = array('nombre' => $nombre, 'apPat' => $apPat);
          $json_string = json_encode($rsoc);
          echo $json_string;
        }
      }
    }


?>