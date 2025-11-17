<?php 
//Incluimos inicialmente la conexión a la base de datos
require"../config/conexion.php";

Class Clientes
{
	//Implementamos nuestro constructor vacío para crear instancias sin enviar parámetros
	public function __construct()
	{

	}

	//Implementamos un método para insertar registros
	public function insertar($nombre,$email,$telefono,$id_promotor)
	{
		$sql="INSERT INTO clientes (nombre,email,telefono,id_promotor,condicion)
		VALUES ('$nombre','$email','$telefono','$id_promotor','1')";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para editar registros
	public function editar($id_cliente,$nombre,$email,$telefono,$id_promotor)
	{
		$sql="UPDATE clientes SET nombre='$nombre', email='$email', telefono='$telefono', id_promotor='$id_promotor' WHERE id_cliente='$id_cliente'";
		return ejecutarConsulta($sql);
	}


	//Implemento un método para desactivar condicionante
	public function desactivar($id_cliente)
	{
		$sql="UPDATE clientes SET condicion='0' WHERE id_cliente='$id_cliente'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para activar condicionante
	public function activar($id_cliente)
	{
		$sql="UPDATE clientes SET condicion='1' WHERE id_cliente='$id_cliente'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para mostrar los datos de un registro consultado
	public function mostrar($id_cliente)
	{
		$sql="SELECT * FROM clientes WHERE id_cliente='$id_cliente'";
		return ejecutarConsultaSimpleFila($sql);
	}

	//Implemento método para mostrar todos los registros
	public function listar()
	{
		$sql="SELECT * FROM clientes";
		return ejecutarConsulta($sql);
	}

}

?>