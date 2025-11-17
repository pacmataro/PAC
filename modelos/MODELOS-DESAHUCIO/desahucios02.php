<?php 
//Incluimos inicialmente la conexión a la base de datos
require"../config/conexion.php"; 

Class Desahucios
{
	//Implementamos nuestro constructor vacío para crear instancias sin enviar parámetros
	public function __construct()
	{

	}

	//Implementamos un método para insertar registros
	public function insertar($id_afiliado,$fecha,$notas,$fechaReg) {
		$sql="INSERT INTO desahucios (id_afiliado,
						fecha,
						notas,
						fechaReg,
						des_status,
						fechaRep,
						condicion) 
		VALUES ('$id_afiliado','$fecha','$notas','$fechaReg','programado','','1')";
		return ejecutarConsulta($sql);

	}
	
	
	public function editar($id_desahucio,$id_afiliado,$notas,$status,$fechaRep,$fechaReg,$fecha) {

		$sql="UPDATE desahucios 
		SET id_afiliado='$id_afiliado',
		fecha='$fecha',notas='$notas',
		fechaReg='$fechaReg',
		
		des_status='$status',
		
		fechaRep='$fechaRep' 
		WHERE id_desahucio='$id_desahucio'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para desactivar condicionante
	public function desactivar($id_desahucio)
	{
		$sql="UPDATE desahucios 
			SET condicion='0' 
			WHERE id_desahucio='$id_desahucio'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para activar condicionante
	public function activar($id_desahucio)
	{
		$sql="UPDATE desahucios 
			SET condicion='1' 
			WHERE id_desahucio='$id_desahucio'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para mostrar los datos de un registro consultado
	
	public function mostrar($id_desahucio) {

		/* $sql="SELECT desahucios.id_desahucio, 
			desahucios.id_afiliado,
			afiliados.idInt, 
			afiliados.nombre,
			desahucios.fecha,
			desahucios.notas,
			desahucios.fechaReg,
			desahucios.status,
			desahucios.fechaRep,
			desahucios.condicion 
			FROM desahucios 
			INNER JOIN afiliados ON desahucios.id_afiliado=afiliados.idInt 
			WHERE desahucios.id_desahucio='$id_desahucio'"; */

		$sql="SELECT desahucios.id_desahucio, 
					 desahucios.id_afiliado,
						afiliados.idInt, 
						afiliados.nombre,
					desahucios.fecha,
					desahucios.notas,
					desahucios.fechaReg,
					desahucios.des_status,
					desahucios.fechaRep,
					desahucios.condicion 
			FROM desahucios 
			INNER JOIN afiliados ON desahucios.id_afiliado=afiliados.idInt 
			WHERE desahucios.id_desahucio='$id_desahucio'";

	}

		//Implemento método para mostrar todos los registros
	public function listar() {
		
		/* $sql="SELECT desahucios.id_desahucio, 
					desahucios.id_afiliado,
						afiliados.idInt, 
						afiliados.nombre, 
					desahucios.fecha, 
					desahucios.des_hora,
					desahucios.notas, 
					desahucios.fechaReg, 
					desahucios.des_status, 
					desahucios.fechaRep, 
					desahucios.condicion

					FROM afiliados 
					INNER JOIN desahucios ON desahucios.id_afiliado=afiliados.idInt 
					WHERE desahucios.condicion='1' 
					ORDER BY fecha ASC"; */
		
		$sql="SELECT desahucios.id_desahucio, 
					 desahucios.id_afiliado,
						afiliados.idInt, 
						afiliados.nombre, 
					desahucios.fecha, 
					desahucios.des_hora,
					desahucios.notas, 
					desahucios.fechaReg, 
					desahucios.des_status, 
					desahucios.fechaRep, 
					desahucios.condicion

					FROM afiliados 
					INNER JOIN desahucios ON desahucios.id_afiliado=afiliados.idInt 
					WHERE desahucios.condicion='1' 
					ORDER BY desahucios.id_desahucio DESC";		
		
		return ejecutarConsulta($sql);
	}


	
}

?>