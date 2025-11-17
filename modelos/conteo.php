<?php 
//Incluimos inicialmente la conexión a la base de datos
require"../config/conexion.php";

Class Conteo
{
	//Implementamos nuestro constructor vacío para crear instancias sin enviar parámetros
	public function __construct()
	{

	}

	//Implementamos un método para insertar registros
	public function insertar($_1000,$_500,$_200,$_100,$_50,$_20,$total)
	{
		$sql="INSERT INTO conteo (_1000,_500,_200,_100,_50,_20,total,condicion)
		VALUES ('$_1000','$_500','$_200','$_100','$_50','$_20','$total','1')";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para editar registros
	public function editar($id_conteo,$_1000,$_500,$_200,$_100,$_50,$_20,$total)
	{
		$sql="UPDATE conteo SET _1000='$_1000', _500='$_500', _200='$_200', _100='$_100', _50='$_50', _20='$_20', total='$total' WHERE id_conteo='$id_conteo'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para desactivar condicionante
	public function desactivar($id_conteo)
	{
		$sql="UPDATE conteo SET condicion='0' WHERE id_conteo='$id_conteo'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para activar condicionante
	public function activar($id_conteo)
	{
		$sql="UPDATE conteo SET condicion='1' WHERE id_conteo='$id_conteo'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para mostrar los datos de un registro consultado
	public function mostrar($id_conteo)
	{
		$sql="SELECT * FROM conteo WHERE id_conteo='$id_conteo'";
		return ejecutarConsultaSimpleFila($sql);
	}

	//Implemento método para mostrar todos los registros
	public function listar()
	{
		$sql="SELECT * FROM conteo";
		return ejecutarConsulta($sql);
	}
}

?>