<?php 
//Incluimos inicialmente la conexión a la base de datos
require"../config/conexion.php"; 

Class Ordenes
{
	//Implementamos nuestro constructor vacío para crear instancias sin enviar parámetros
	public function __construct()
	{

	}

	//Implementamos un método para insertar registros
	public function insertar($fec,$des,$mon,$not)
	{
		$sql="INSERT INTO ordenes (fecha,descripcion,monto,notas,saldo,pagada,condicion) VALUES ('$fec','$des','$mon','$not','$mon','0','1')";
		return ejecutarConsulta($sql);

	}

	
	//Implemento un método para editar registros---PORACTUALIZAR, NO SE USARÁ HASTA AHORITA
	/*public function editar($id_orden,$idAfi,$fec,$mon,$tip)
	{
		$sql="UPDATE ordenes SET monto='$monto' WHERE id_orden='$id_orden'";
		return ejecutarConsulta($sql);
	}*/

	//Implemento un método para desactivar condicionante
	public function desactivar($id_orden)
	{
		$sql="UPDATE ordenes SET condicion='0' WHERE id_orden='$id_orden'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para activar condicionante
	public function activar($id_orden)
	{
		$sql="UPDATE ordenes SET condicion='1' WHERE id_orden='$id_orden'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para mostrar los datos de un registro consultado
	public function mostrar($id_orden)
	{
		$sql="SELECT * FROM ordenes WHERE id_orden='$id_orden'";
		return ejecutarConsultaSimpleFila($sql);
	}

	/*public function mostrarRep($id_ordenes)
	{ 
		$sql="SELECT * FROM ordenes WHERE id_ordenes='$id_ordenes'";
		return ejecutarConsulta($sql);
	}*/

	//Implemento método para mostrar todos los registros
	public function listar()
	{
		$sql="SELECT * FROM ordenes";
		return ejecutarConsulta($sql);
	}


	
}

?>