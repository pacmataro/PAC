<?php 
//Incluimos inicialmente la conexión a la base de datos
require"../config/conexion.php"; 

Class Ingresos
{
	//Implementamos nuestro constructor vacío para crear instancias sin enviar parámetros
	public function __construct()
	{

	}

	//Implementamos un método para insertar registros
	public function insertar($monto,$tipo,$fecha,$notas)
	{
		$sql="INSERT INTO ingresos (id_cuota,monto,tipo,fecha,notas,condicion) VALUES (null,'$monto','$tipo','$fecha','$notas','1')";
		return ejecutarConsulta($sql);

	}
	public function salA()
	{
		$salAi="SELECT MAX(id_saldo) as id_saldo FROM saldo WHERE condicion=1;";
		$salIds=ejecutarConsulta($salAi);
		$salId=$salIds->fetch_object();
		$salIdF=$salId->id_saldo;
		$salA="SELECT monto FROM saldo WHERE id_saldo=$salIdF";
		return ejecutarConsulta($salA);

	}

	public function aboSal($monto)
	{
		$fecha= date('Y/m/d h:i:sa');
		$sql="INSERT INTO saldo (dMov,fecha,monto,condicion) VALUES ('abo','$fecha','$monto','1')";
		return ejecutarConsulta($sql);

	}

	
	//Implemento un método para editar registros---PORACTUALIZAR, NO SE USARÁ HASTA AHORITA
	/*public function editar($id_ingreso,$idAfi,$fec,$mon,$tip)
	{
		$sql="UPDATE ingresos SET monto='$monto' WHERE id_ingreso='$id_ingreso'";
		return ejecutarConsulta($sql);
	}*/

	//Implemento un método para desactivar condicionante
	public function desactivar($id_ingreso)
	{
		$sql="UPDATE ingresos SET condicion='0' WHERE id_ingreso='$id_ingreso'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para activar condicionante
	public function activar($id_ingreso)
	{
		$sql="UPDATE ingresos SET condicion='1' WHERE id_ingreso='$id_ingreso'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para mostrar los datos de un registro consultado
	public function mostrar($id_ingreso)
	{
		$sql="SELECT * FROM ingresos WHERE id_ingreso='$id_ingreso'";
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
		$sql="SELECT * FROM ingresos";
		return ejecutarConsulta($sql);
	}


	
}

?>