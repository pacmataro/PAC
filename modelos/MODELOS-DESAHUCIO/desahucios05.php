<?php 

		//Incluimos inicialmente la conexión a la base de datos
	
	require"../config/conexion.php"; 

Class Desahucios {

	//Implementamos nuestro constructor vacío para crear instancias sin enviar parámetros

	public function __construct() {

	}

	// Implementamos un método para insertar registros

	public function insertar($id_afiliado,$fecha,$notas,$fechaReg) {

		$sql= " INSERT INTO desahucios (id_afiliado,
						fecha,
						notas,
						fechaReg,
						des_status,
						fechaRep,
						condicion) 
				VALUES ('$id_afiliado',
						'$fecha','$notas',
						'$fechaReg',
						'programado',
						'','1')";

		return ejecutarConsulta($sql);

	}

	/* editar($id_desahucio,
		$id_afiliado, $desIdInt,
		$fecha, $desHora,
		$notas, $status,
		$fechaRep, $fechaReg); */
	
	public function editar($id_desahucio,
					$id_afiliado, $desIdInt,
					$fecha, $desHora,
					$notas,$desStatus,
					$fechaRep,$fechaReg) {

		// echo ("<br> Desahucioooooooooos= $id_afiliado $desStatus --> <br>");

		$sql= " UPDATE desahucios 
				SET id_afiliado='$id_afiliado',
					des_idInt= '$desIdInt',
					fecha='$fecha',
					des_hora= '$desHora',
					notas='$notas',
					des_status='$desStatus',
					fechaReg='$fechaReg',
					fechaRep='$fechaRep'
				WHERE id_desahucio='$id_desahucio' ";

		return ejecutarConsulta($sql);
	}

	public function editarAfiliados($id_afiliado, $desStatus) {

		// echo ("Afiliadosssssssss= $id_afiliado $desStatus --> <br>");

		$sql= " UPDATE afiliados
				SET desahucio='$desStatus'
				WHERE id_afiliado='$id_afiliado' ";

		return ejecutarConsulta($sql);
	}






	// Implemento un método para desactivar condicionante

	public function desactivar($id_desahucio) {

		$sql="	UPDATE desahucios 
				SET condicion='0' 
				WHERE id_desahucio='$id_desahucio' ";

		return ejecutarConsulta($sql);
	}

	//Implemento un método para activar condicionante

	public function activar($id_desahucio) {
		
		$sql= " UPDATE desahucios 
				SET condicion='1' 
				WHERE id_desahucio='$id_desahucio' ";

		return ejecutarConsulta($sql);

	}

	//Implemento un método para mostrar los datos de un registro consultado
	
	public function mostrar($id_desahucio) {

 		 /* $sql="SELECT desahucios.id_desahucio, 
			desahucios.id_afiliado,
			desahucios.des_idInt,
				afiliados.idInt, 
				afiliados.nombre,
			desahucios.fecha,
			desahucios.des_hora,
			desahucios.notas,
			desahucios.des_status,
			desahucios.fechaReg,
			desahucios.fechaRep,
			desahucios.condicion 
			FROM desahucios 
			INNER JOIN afiliados ON desahucios.id_afiliado = afiliados.idInt 
			WHERE desahucios.id_desahucio='$id_desahucio'";  */

			$sql="SELECT *, desahucios.id_desahucio, 
			desahucios.id_afiliado,
			desahucios.des_idInt,
				CONCAT (afiliados.nombre, ' ', afiliados.apPat, ' ', afiliados.apMat) AS nombre,
			desahucios.fecha,
			desahucios.des_hora,
			desahucios.notas,
			desahucios.des_status,
			desahucios.fechaReg,
			desahucios.fechaRep,
			desahucios.condicion 
			FROM desahucios 
			INNER JOIN afiliados ON desahucios.id_afiliado = afiliados.id_afiliado
			WHERE desahucios.id_desahucio='$id_desahucio'"; 
				   

		return ejecutarConsultaSimpleFila($sql);			// VOY A CONEXION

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
					 desahucios.des_idInt,
						afiliados.idInt, 
						CONCAT (afiliados.nombre, ' ', afiliados.apPat, ' ', afiliados.apMat) AS nombre,
					desahucios.fecha, 
					desahucios.des_hora,
					desahucios.notas, 
					desahucios.fechaReg, 
					desahucios.des_status, 
					desahucios.fechaRep, 
					desahucios.condicion

					FROM afiliados 
					INNER JOIN desahucios ON desahucios.des_idInt=afiliados.idInt 
					WHERE desahucios.condicion='1' 
					AND  desahucios.fecha > '1999-12-31' 
					ORDER BY desahucios.id_desahucio DESC";		
		
		return ejecutarConsulta($sql);
	}
	
}

?>