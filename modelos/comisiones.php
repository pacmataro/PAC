<?php 
//Incluimos inicialmente la conexión a la base de datos
require"../config/conexion.php"; 

Class Comisiones
{
	//Implementamos nuestro constructor vacío para crear instancias sin enviar parámetros
	public function __construct()
	{

	}

	//Implementamos un método para abonar a Puebla
	public function cargoSamir($metodo,$monto,$fecha,$saldoNbComisiones)
	{
		//Registro de abono 
		$sqlP="INSERT INTO samir (id_transaccion,metodo,monto,cargoAbono,fecha,condicion)
		VALUES ('0','$metodo','$monto','0','$fecha','1')";

		$sqlS="INSERT INTO samirsaldo (saldo,fecha,condicion)
		VALUES ('$saldoNbComisiones','$fecha','1')";
		ejecutarConsulta($sqlS);
		return ejecutarConsulta($sqlP);
	}

	//Implemento un método para editar registros
	public function editar($id_egresos,$concepto,$id_transacciones,$metodo,$recibo,$monto)
	{
		$sql="UPDATE egresos SET concepto='$concepto', id_transacciones='$id_transacciones', metodo='$metodo', recibo='$recibo', monto='$monto' WHERE id_egresos='$id_egresos'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para desactivar condicionante
	public function desactivar($id_egresos)
	{
		$sql="UPDATE egresos SET condicion='0' WHERE id_egresos='$id_egresos'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para activar condicionante
	public function activar($id_egresos)
	{
		$sql="UPDATE egresos SET condicion='1' WHERE id_egresos='$id_egresos'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para mostrar los datos de un registro consultado
	public function mostrar($id_egresos)
	{
		$sql="SELECT * FROM egresos WHERE id_egresos='$id_egresos'";
		return ejecutarConsultaSimpleFila($sql);
	}

	public function mostrarRep($id_egresos)
	{ 
		$sql="SELECT * FROM egresos WHERE id_egresos='$id_egresos'";
		return ejecutarConsulta($sql);
	}

	//Implemento método para mostrar todos los registros
	public function listar()
	{
		$sql="SELECT id_transaccion, metodo, monto, cargoAbono, fecha, condicion FROM samir ORDER BY id_transaccion DESC";
		return ejecutarConsulta($sql);
	}


	public function listarhoy()
	{
		$sql="SELECT egresos.id_egresos, egresos.concepto, egresos.id_transaccion, rsociales.nombre AS nombreR, egresos.metodo, egresos.monto, egresos.recibo, egresos.fecha, egresos.condicion FROM egresos LEFT JOIN transacciones ON egresos.id_transaccion = transacciones.id_transaccion LEFT JOIN rsociales ON transacciones.id_rsocial = rsociales.id_rsocial WHERE fecha>= CURDATE() ORDER BY id DESC";
		return ejecutarConsulta($sql);
	}
}

?>