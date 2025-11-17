<?php
require_once "../../config/global.php";
$cod = $_GET['_idOrd'];
	
	if (!empty($cod)) {
      salOrd($cod);
    }

function salOrd($cod){
      

      $con = new mysqli(DB_HOST, DB_USERNAME,DB_PASSWORD,DB_NAME);

      mysqli_query($con, 'SET_NAMES"' .DB_ENCODE. '"');
      $sql="SELECT saldo as saldo FROM ordenes WHERE id_orden='$cod'";
      $result = $con->query($sql);
      
      $rsoc=array();
      
      if ($result->num_rows == 0) {
        $rsoc[] = array('saldo'=>'nulo');
      }else{
         while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
          $saldo=$row['saldo'];
   

          $rsoc[] = array('saldo' => $saldo);
          $json_string = json_encode($rsoc);
          echo $json_string;
        }
      }
    }


?>