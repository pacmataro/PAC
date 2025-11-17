 <?php  
//Incluímos inicialmente la conexión a la base de datos
require "../config/Conexion.php";
 
Class Consultas
{
    //Implementamos nuestro constructor
    public function __construct()
    { 

    }
 
    public function transaccionesfecha($fecha_inicio,$fecha_fin)
    {
        $sql="SELECT transacciones.fecha,rsociales.nombre,transacciones.monto,transacciones.numfactura,transacciones.efectivo,transacciones.transferencia FROM transacciones INNER JOIN rsociales ON transacciones.id_rsocial=rsociales.id_rsocial WHERE fecha>='$fecha_inicio' AND fecha<='$fecha_fin'"; 
        return ejecutarConsulta($sql);
    }

    public function egresosfecha($fecha_inicio,$fecha_fin)
    {
    	$sql="SELECT egresos.fecha,rsociales.nombre,egresos.concepto,egresos.metodo,egresos.recibo,egresos.monto FROM egresos INNER JOIN transacciones ON egresos.id_transaccion=transacciones.id_transaccion INNER JOIN rsociales ON transacciones.id_rsocial=rsociales.id_rsocial WHERE egresos.fecha>='$fecha_inicio' AND egresos.fecha<='$fecha_fin'";
    	return ejecutarConsulta($sql); 
    }

    public function ingresosfecha($fecha_inicio,$fecha_fin)
    {
    	$sql="SELECT ingresos.fecha,rsociales.nombre,ingresos.concepto,ingresos.metodo,ingresos.comprobante,ingresos.monto FROM ingresos INNER JOIN transacciones ON ingresos.id_transaccion=transacciones.id_transaccion INNER JOIN rsociales ON transacciones.id_rsocial=rsociales.id_rsocial WHERE ingresos.fecha>='$fecha_inicio' AND ingresos.fecha<='$fecha_fin'";
    	return ejecutarConsulta($sql);
    }

    public function totalcomisionpsaldohoy()
    {
        $sql="SELECT saldo as total_comisionpsaldo FROM comisionpsaldo WHERE id_comisionpSaldo = (SELECT MAX(id_comisionpSaldo) FROM comisionpsaldo)";
        return ejecutarConsulta($sql);
    }

    public function totaldisponiblesaldohoy()
    {
        $sql="SELECT saldo as total_disponiblesaldo FROM disponiblesaldo WHERE id_disponibleSaldo = (SELECT MAX(id_disponibleSaldo) FROM disponiblesaldo)";
        return ejecutarConsulta($sql);
    }

    public function totalpueblasaldohoy()
    {
        $sql="SELECT saldo as total_pueblasaldo FROM pueblasaldo WHERE id_saldoPuebla = (SELECT MAX(id_saldoPuebla) FROM pueblasaldo)";
        return ejecutarConsulta($sql);
    }

    public function totalsamirsaldohoy()
    {
        $sql="SELECT saldo as total_samirsaldo FROM samirsaldo WHERE id_samirSaldo = (SELECT MAX(id_samirSaldo) FROM samirsaldo)";
        return ejecutarConsulta($sql);
    }

    public function transaccionesultimo_mes()
    {
        $sql="SELECT id_tipo_transaccion as tTrans,SUM(monto) as total FROM transacciones GROUP by tTrans DESC";
        return ejecutarConsulta($sql);
    }

     public function egresosultimo_mes()
    {
        $sql="SELECT date_format(fecha,'%M') as fecha, SUM(monto) as total FROM egresos GROUP by MONTH(fecha) ORDER by fecha DESC limit 0,6";
        return ejecutarConsulta($sql);
    }

     public function ingresosultimo_mes()
    {
        $sql="SELECT date_format(fecha,'%M') as fecha, SUM(monto) as total FROM ingresos GROUP by MONTH(fecha) ORDER by fecha DESC limit 0,6";
        return ejecutarConsulta($sql);
    }        
 
}

?>