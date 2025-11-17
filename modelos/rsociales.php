<?php 
//Incluimos inicialmente la conexión a la base de datos
require"../config/conexion.php";

Class rsociales
{
	//Implementamos nuestro constructor vacío para crear instancias sin enviar parámetros
	public function __construct()
	{

	}

	//Implementamos un método para insertar registros.
	public function insertar($nombre,$rfc,$email,$id_cliente,$ncomercial)
	{
		$sql="INSERT INTO rsociales (nombre,rfc,email,id_cliente,ncomercial,condicion)
		VALUES ('$nombre','$rfc','$email','$id_cliente','$ncomercial','1')";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para editar registros
	public function editar($id_rsocial,$nombre,$rfc,$email,$id_cliente,$ncomercial)
	{
		$sql="UPDATE rsociales SET nombre='$nombre', rfc='$rfc', email='$email', id_cliente='$id_cliente', ncomercial='$ncomercial' WHERE id_rsocial='$id_rsocial'";
		return ejecutarConsulta($sql);
	}


	//Implemento un método para desactivar condicionante
	public function desactivar($id_rsocial)
	{
		$sql="UPDATE rsociales SET condicion='0' WHERE id_rsocial='$id_rsocial'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para activar condicionante
	public function activar($id_rsocial)
	{
		$sql="UPDATE rsociales SET condicion='1' WHERE id_rsocial='$id_rsocial'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para mostrar los datos de un registro consultado
	public function mostrar($id_rsocial)
	{
		$sql="SELECT * FROM rsociales WHERE id_rsocial='$id_rsocial'";
		return ejecutarConsultaSimpleFila($sql);
	}

	//Implemento método para mostrar todos los registros
	public function listar()
	{
		$sql="SELECT rsociales.id_rsocial, rsociales.nombre, rsociales.rfc, rsociales.email, rsociales.id_cliente, clientes.nombre as nombreC, promotores.nombre as nombreP, rsociales.ncomercial, rsociales.condicion FROM rsociales INNER JOIN clientes ON rsociales.id_cliente = clientes.id_cliente INNER JOIN promotores ON clientes.id_promotor = promotores.id_promotor  ORDER BY rsociales.nombre ASC" ;
		return ejecutarConsulta($sql);
	}
}

?>