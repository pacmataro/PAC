<?php 
//Incluimos inicialmente la conexión a la base de datos
require"../config/conexion.php";
 
Class Transacciones
{
	//Implementamos nuestro constructor vacío para crear instancias sin enviar parámetros
	public function __construct()
	{

	}

	//Implementamos un método para insertar registros
	public function insertar($id_tipo_transaccion,$id_rsocial,$id_promotor,$rfc,$concepto,$subtotal,$monto,$numFactura,$id_usuario,$id_cliente,$efectivo,$transferencia,$acumuladoIngresos,$saldoIngresos,$saldoPuebla,$acumuladoEgresos,$saldoEgresos,$saldoComision,$comisionInterna,$saldoUtilidad,$saldoFondeo)
	{
		$sql="INSERT INTO transacciones (id_tipo_transaccion,id_rsocial,id_promotor,rfc,concepto,subtotal,monto,numFactura,id_usuario,id_cliente,efectivo,transferencia,acumuladoIngresos,saldoIngresos,saldoPuebla,acumuladoEgresos,saldoEgresos,saldoComision,comisionInterna,saldoUtilidad,saldoFondeo,condicion)
		VALUES ('$id_tipo_transaccion','$id_rsocial','$id_promotor','$rfc','$concepto','$subtotal','$monto','$numFactura','$id_usuario','$id_cliente','$efectivo','$transferencia','$acumuladoIngresos','$saldoIngresos','$saldoPuebla','$acumuladoEgresos','$saldoEgresos','$saldoComision','$comisionInterna','$saldoUtilidad','$saldoFondeo','1')";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para editar registros
	public function editar($id_egresos,$concepto,$id_transacciones,$metodo,$recibo,$monto)
	{
		$sql="UPDATE transacciones SET concepto='$concepto', id_transacciones='$id_transacciones', metodo='$metodo', recibo='$recibo', monto='$monto' WHERE id_egresos='$id_egresos'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para desactivar condicionante
	public function desactivar($id_transaccion)
	{
		$sql="UPDATE transacciones SET condicion='0' WHERE id_transaccion='$id_transaccion'";
		return ejecutarConsulta($sql);
	}
 
	//Implemento un método para activar condicionante
	public function activar($id_transaccion)
	{
		$sql="UPDATE transacciones SET condicion='1' WHERE id_transaccion='$id_transaccion'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para mostrar los datos de un registro consultado
	public function mostrar($id_transaccion)
	{
		$sql="SELECT * FROM transacciones WHERE id_transaccion='$id_transaccion'";
		return ejecutarConsultaSimpleFila($sql);
	}

	//Implemento método para mostrar todos los registros
	public function listar() 
	{
		$sql="SELECT transacciones.id_transaccion, transacciones.id_tipo_transaccion, rsociales.nombre as nomRS, transacciones.id_promotor,promotores.nombre as nombreP, transacciones.rfc, transacciones.concepto, FORMAT(transacciones.subtotal,2) AS subtotal, FORMAT(transacciones.monto,2) AS monto,transacciones.numFactura, transacciones.fecha, FORMAT(transacciones.efectivo,2) AS efectivo, FORMAT(transacciones.transferencia,2) AS transferencia, FORMAT(transacciones.acumuladoIngresos,2) AS acumuladoIngresos, FORMAT(transacciones.acumuladoEgresos,2) AS acumuladoEgresos, FORMAT(transacciones.saldoIngresos,2) AS saldoIngresos, FORMAT(transacciones.saldoPuebla,2) AS saldoPuebla, FORMAT(transacciones.saldoEgresos,2) AS saldoEgresos, FORMAT(transacciones.saldoComision,2) AS saldoComision, FORMAT(transacciones.comisionInterna,2) AS comisionInterna, FORMAT(transacciones.saldoUtilidad,2) AS saldoUtilidad, FORMAT(transacciones.saldoFondeo,2) AS saldoFondeo, transacciones.condicion FROM transacciones INNER JOIN rsociales ON transacciones.id_rsocial=rsociales.id_rsocial INNER JOIN promotores ON transacciones.id_promotor = promotores.id_promotor ORDER BY transacciones.id_transaccion DESC";
		return ejecutarConsulta($sql);
	}

	public function listarHoy() 
	{
		$sql="SELECT transacciones.id_transaccion, transacciones.id_tipo_transaccion, rsociales.nombre as nomRS, transacciones.id_promotor, transacciones.rfc, FORMAT(transacciones.subtotal,2) AS subtotal, transacciones.monto, transacciones.numFactura, transacciones.fecha, FORMAT(transacciones.efectivo,2) AS efectivo, FORMAT(transacciones.transferencia,2) AS transferencia, transacciones.acumuladoIngresos, transacciones.acumuladoEgresos, transacciones.saldoIngresos, FORMAT(transacciones.acumuladoEgresos,2) AS acumuladoEgresos, transacciones.saldoEgresos, FORMAT(transacciones.saldoComision,2) AS saldoComision, transacciones.comisionInterna,transacciones.saldoUtilidad,transacciones.saldoFondeo,transacciones.condicion FROM transacciones INNER JOIN rsociales ON transacciones.id_rsocial=rsociales.id_rsocial  WHERE transacciones.fecha>= CURDATE() ORDER BY transacciones.id_transaccion DESC";
		return ejecutarConsulta($sql);
	}

} 
?>