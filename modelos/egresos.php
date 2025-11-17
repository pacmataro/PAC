<?php 
//Incluimos inicialmente la conexión a la base de datos
require"../config/conexion.php"; 

Class Egresos
{
	//Implementamos nuestro constructor vacío para crear instancias sin enviar parámetros
	public function __construct()
	{

	}

	//Implementamos un método para insertar registros
	public function insertar($id_orden,$monto,$tipo,$fecha,$notas)
	{
		$sql="INSERT INTO egresos (id_orden,monto,tipo,fecha,notas,condicion) VALUES ('$id_orden','$monto','$tipo','$fecha','$notas','1')";
		return ejecutarConsulta($sql);

	}
	public function salA()
	{
		$salAi="SELECT MAX(id_saldo) as id_saldo FROM saldo WHERE condicion=1";
		$salIds=ejecutarConsulta($salAi);
		$salId=$salIds->fetch_object();
		$salIdF=$salId->id_saldo;
		$salA="SELECT monto FROM saldo WHERE id_saldo=$salIdF";
		return ejecutarConsulta($salA);

	}

	public function carSal($monto)
	{
		$fecha= date('Y/m/d h:i:sa');
		$sql="INSERT INTO saldo (dMov,fecha,monto,condicion) VALUES ('car','$fecha','$monto','1')";
		return ejecutarConsulta($sql);

	}

	public function pagOrd ($id_orden,$saldoN)
	{
		if ($saldoN>0) {
			$sql="UPDATE ordenes SET saldo='$saldoN' WHERE id_orden='$id_orden'";
			return ejecutarConsulta($sql);
		}else{
			$sql="UPDATE ordenes SET pagada='1', saldo='0' WHERE id_orden='$id_orden'";
			return ejecutarConsulta($sql);
		}
		
	}

	
	//Implemento un método para editar registros---PORACTUALIZAR, NO SE USARÁ HASTA AHORITA
	/*public function editar($id_egreso,$idAfi,$fec,$mon,$tip)
	{
		$sql="UPDATE egresos SET monto='$monto' WHERE id_egreso='$id_egreso'";
		return ejecutarConsulta($sql);
	}*/

	//Implemento un método para desactivar condicionante
	public function desactivar($id_egreso)
	{
		$sql="UPDATE egresos SET condicion='0' WHERE id_egreso='$id_egreso'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para activar condicionante
	public function activar($id_egreso)
	{
		$sql="UPDATE egresos SET condicion='1' WHERE id_egreso='$id_egreso'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para mostrar los datos de un registro consultado
	public function mostrar($id_egreso)
	{
		$sql="SELECT * FROM egresos WHERE id_egreso='$id_egreso'";
		return ejecutarConsultaSimpleFila($sql);
	}

	/*public function mostrarRep($id_egresos)
	{ 
		$sql="SELECT * FROM egresos WHERE id_egresos='$id_egresos'";
		return ejecutarConsulta($sql);
	}*/

	//Implemento método para mostrar todos los registros
	public function listar()
	{
		$sql="SELECT * FROM egresos";
		return ejecutarConsulta($sql);
	}


	
}

?>