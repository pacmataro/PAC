<?php 
//Incluimos inicialmente la conexión a la base de datos
require"../config/conexion.php";

Class SaldosBolsas
{
	//Implementamos nuestro constructor vacío para crear instancias sin enviar parámetros
	public function __construct()
	{

	}

	//Implementamos un método para insertar registros
	public function saldoPueblaSuma($saldo,$fecha)
	{
		$saldoAnterior = ejecutarConsulta("SELECT saldo FROM (SELECT MAX(id_saldoPuebla) id_saldoPuebla, saldo FROM saldoPuebla WHERE condicion = 1) AS tNueva");
		$saldoNuevo = $saldoAnterior + $saldo;
		ejecutarConsulta("INSERT INTO pueblaSaldo (saldo,fecha,condicion)
		VALUES ('$saldoNuevo','$fecha','1')");
	}
}
 ?>