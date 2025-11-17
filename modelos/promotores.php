<?php 
//Incluimos inicialmente la conexión a la base de datos
require"../config/conexion.php";

Class Promotores
{
	//Implementamos nuestro constructor vacío para crear instancias sin enviar parámetros
	public function __construct()
	{

	}

	//Implementamos un método para insertar registros
	public function insertar($nombre,$comision,$ccutilidad,$comisionint,$telefono,$antesiva)
	{
		$sql="INSERT INTO promotores (nombre,comision,cutilidad,comisionint,telefono,antesiva,condicion)
		VALUES ('$nombre','$comision','$ccutilidad','$comisionint','$telefono','antesiva','1')";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para editar registros
	public function editar($id_promotor,$nombre,$comision,$cutilidad,$comisionint,$telefono,$antesiva)
	{
		$sql="UPDATE promotores SET nombre='$nombre', comision='$comision', cutilidad='$cutilidad',comisionint='$comisionint', telefono='$telefono', antesiva='$antesiva' WHERE id_promotor='$id_promotor'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para desactivar condicionante
	public function desactivar($id_promotor)
	{
		$sql="UPDATE promotores SET condicion='0' WHERE id_promotor='$id_promotor'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para activar condicionante
	public function activar($id_promotor)
	{
		$sql="UPDATE promotores SET condicion='1' WHERE id_promotor='$id_promotor'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para mostrar los datos de un registro consultado
	public function mostrar($id_promotor)
	{
		$sql="SELECT * FROM promotores WHERE id_promotor='$id_promotor'";
		return ejecutarConsultaSimpleFila($sql);
	}

	//Implemento método para mostrar todos los registros
	public function listar()
	{
		$sql="SELECT * FROM promotores";
		return ejecutarConsulta($sql);
	}
}

?>