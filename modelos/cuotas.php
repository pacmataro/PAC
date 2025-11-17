<?php 
//Incluimos inicialmente la conexión a la base de datos
require"../config/conexion.php"; 

Class Cuotas
{
	//Implementamos nuestro constructor vacío para crear instancias sin enviar parámetros
	public function __construct()
	{

	}

	//Implementamos un método para insertar registros
	public function insertar($idAfi,$fec,$ano,$mon,$tip)
	{
		$salN="UPDATE afiliados SET saldo=saldo +'$mon' WHERE idInt='$idAfi'";
		ejecutarConsulta($salN);
		$sql="INSERT INTO cuotas (id_afiliado,fecha,ano,monto,tipo,fecPag,condicion) VALUES ('$idAfi','$fec','$ano','$mon','$tip',null,'1')";
		return ejecutarConsulta($sql);

	}

	public function acuSal($idAfi,$mon)
	{
		$salN="UPDATE afiliados SET saldo=saldo +'$mon' WHERE id_afiliado='$idAfi'";
		return ejecutarConsulta($salN);
	}

	
	//Implemento un método para editar registros
	public function editar($id_cuota,$idAfi,$fec,$ano,$tip)
	{
		$sql="UPDATE cuotas SET id_afiliado='$idAfi', fecha='$fec', ano='$ano', tipo='$tip' WHERE id_cuota='$id_cuota'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para desactivar condicionante
	public function desactivar($id_cuota)
	{
		$sql="UPDATE cuotas SET condicion='0' WHERE id_cuota='$id_cuota'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para activar condicionante
	public function activar($id_cuota)
	{
		$sql="UPDATE cuotas SET condicion='1' WHERE id_cuota='$id_cuota'";
		return ejecutarConsulta($sql);
	}

	//Implemento un método para mostrar los datos de un registro consultado
	public function mostrar($id_cuota)
	{
		$sql="SELECT cuotas.id_cuota, cuotas.id_afiliado, cuotas.fecha, cuotas.ano, cuotas.fecha, cuotas.monto, cuotas.tipo, cuotas.fecPag, cuotas.condicion, afiliados.nombre AS nombre, afiliados.apPat AS apPat FROM cuotas LEFT JOIN afiliados ON cuotas.id_afiliado = afiliados.idInt WHERE id_cuota='$id_cuota'";
		return ejecutarConsultaSimpleFila($sql);
	}

	//Función para pagar cuota
	public function pagar($id_cuota,$id_afiliado,$monto)
	{
		$salN="UPDATE afiliados SET saldo=saldo -'$monto' WHERE idInt='$id_afiliado'";
		ejecutarConsulta($salN);
		$fec= date('Y/m/d h:i:sa');
		$sql="UPDATE cuotas SET fecPag='$fec', condicion=0 WHERE id_cuota=$id_cuota";
		return ejecutarConsulta($sql);
	}

	//Obtener Afiliado y el monto a abonar
	public function afi($id_cuota){
		$sql="SELECT id_afiliado,monto FROM cuotas WHERE id_cuota=$id_cuota";
		return ejecutarConsulta($sql);

	}

	//Implementamos un método para abonar al saldo del afiliado
	public function ingreso($id_cuota,$monto)
	{
		$fecha= date('Y/m/d h:i:sa');
		$sql="INSERT INTO ingresos (id_cuota,monto,tipo,fecha,notas,condicion) VALUES ('$id_cuota','$monto','cuota','$fecha',null,'1')";
		return ejecutarConsulta($sql);

	}

	public function salA()
	{
		$salAi="SELECT MAX(id_saldo) as id_saldo FROM saldo WHERE condicion=1;";
		$salIds=ejecutarConsulta($salAi);
		$salId=$salIds->fetch_object();
		$salIdF=$salId->id_saldo;
		$salA="SELECT monto FROM saldo WHERE id_saldo=$salIdF";
		return ejecutarConsulta($salA);

	}

	public function aboSal($monto)
	{
		$fecha= date('Y/m/d h:i:sa');
		$sql="INSERT INTO saldo (dMov,fecha,monto,condicion) VALUES ('abo','$fecha','$monto','1')";
		return ejecutarConsulta($sql);

	}

	public function mostrarRep($id_egresos)
	{ 
		$sql="SELECT * FROM egresos WHERE id_egresos='$id_egresos'";
		return ejecutarConsulta($sql);
	}

	//Implemento método para mostrar todos los registros
	public function listar()
	{
		$sql="SELECT cuotas.id_cuota, cuotas.id_afiliado, cuotas.fecha, cuotas.ano, cuotas.monto, cuotas.tipo, cuotas.fecPag, cuotas.condicion, afiliados.nombre AS nombre, afiliados.apPat AS apPat FROM cuotas LEFT JOIN afiliados ON cuotas.id_afiliado = afiliados.idInt";
		return ejecutarConsulta($sql);
	}


	
}

?>