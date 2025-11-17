<?php 
//Incluimos inicialmente la conexión a la base de datos
require"../config/conexion.php"; 

Class Abogados
{
	//Implementamos nuestro constructor vacío para crear instancias sin enviar parámetros
	public function __construct()
	{

	}

	//Implementamos un método para insertar registros
	public function insertar($id_afiliado,$nombre,$telefono,$notas)
	{
		$sql="INSERT INTO abogados (id_afiliado,nombre,tel	efono,notas,condicion) VALUES ('$id_afiliado','$nombre','$telefono','$notas','1')";
		return ejecutarConsulta($sql);

	}
	
	
	//Implemento un método para editar registros---PORACTUALIZAR, NO SE USARÁ HASTA AHORITA
	/*public function editar($id_abogado,$idAfi,$fec,$mon,$tip)
	{
		$sql="UPDATE abogados SET monto='$fecha' WHERE id_abogado='$id_abogado'";
		return ejecutarConsulta($sql);
	}*/

	//Implemento un método para desactivar condicionante
	public function desactivar($id_abogado)
	{
		$sql="UPDATE abogados SET condicion='0' WHERE id_abogado='$id_abogado'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para activar condicionante
	public function activar($id_abogado)
	{
		$sql="UPDATE abogados SET condicion='1' WHERE id_abogado='$id_abogado'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para mostrar los datos de un registro consultado
	public function mostrar($id_abogado)
	{
		$sql="SELECT * FROM abogados WHERE id_abogado='$id_abogado'";
		return ejecutarConsultaSimpleFila($sql);
	}

	/*public function mostrarRep($id_abogados)
	{ 
		$sql="SELECT * FROM abogados WHERE id_abogados='$id_abogados'";
		return ejecutarConsulta($sql);
	}*/

	//Implemento método para mostrar todos los registros
	public function listar()
	{
		$sql="SELECT abogados.id_abogado, abogados.id_afiliado, afiliados.nombre, abogados.telefono, abogados.notas, abogados.condicion FROM abogados INNER JOIN afiliados ON abogados.id_afiliado=afiliados.id_afiliado";
		return ejecutarConsulta($sql);
	}


	
}

?>