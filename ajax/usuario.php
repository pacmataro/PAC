<?php 
session_start(); 
require_once "../modelos/Usuario.php";
 
$usuario=new Usuario();
 
$id_usuario=isset($_POST["id_usuario"])? limpiarCadena($_POST["id_usuario"]):"";
$nombre=isset($_POST["nombre"])? limpiarCadena($_POST["nombre"]):"";
$direccion=isset($_POST["direccion"])? limpiarCadena($_POST["direccion"]):"";
$telefono=isset($_POST["telefono"])? limpiarCadena($_POST["telefono"]):"";
$email=isset($_POST["email"])? limpiarCadena($_POST["email"]):"";
$cargo=isset($_POST["cargo"])? limpiarCadena($_POST["cargo"]):"";
$login=isset($_POST["login"])? limpiarCadena($_POST["login"]):"";
$clave=isset($_POST["clave"])? limpiarCadena($_POST["clave"]):"";

switch ($_GET["op"]){
    case 'guardaryeditar':
 
        
        //Hash SHA256 en la contraseña
        $clavehash=hash("SHA256",$clave);
 
        if (empty($id_usuario)){
            $rspta=$usuario->insertar($nombre,$direccion,$telefono,$email,$cargo,$login,$clavehash,$_POST['permiso']);
            echo $rspta ? "Usuario registrado" : "No se pudieron registrar todos los datos del usuario";
        }
        else {
            $rspta=$usuario->editar($id_usuario,$nombre,$direccion,$telefono,$email,$cargo,$login,$clavehash,$_POST['permiso']);
            echo $rspta ? "Usuario actualizado" : "Usuario no se pudo actualizar";
        }
    break;
 
    case 'desactivar':
        $rspta=$usuario->desactivar($id_usuario);
        echo $rspta ? "Usuario Desactivado" : "Usuario no se puede desactivar";
    break;
 
    case 'activar':
        $rspta=$usuario->activar($id_usuario);
        echo $rspta ? "Usuario activado" : "Usuario no se puede activar";
    break;
 
    case 'mostrar':
        $rspta=$usuario->mostrar($id_usuario);
        //Codificar el resultado utilizando json
        echo json_encode($rspta);
    break;
 
    case 'listar':
        $rspta=$usuario->listar();
        //Vamos a declarar un array
        $data= Array();
 
        while ($reg=$rspta->fetch_object()){
            $data[]=array(
                "0"=>($reg->condicion)?'<button class="btn btn-warning" onclick="mostrar('.$reg->id_usuario.')"><i class="fa fa-pencil"></i></button>'.
                    ' <button class="btn btn-danger" onclick="desactivar('.$reg->id_usuario.')"><i class="fa fa-close"></i></button>':
                    '<button class="btn btn-warning" onclick="mostrar('.$reg->id_usuario.')"><i class="fa fa-pencil"></i></button>'.
                    ' <button class="btn btn-primary" onclick="activar('.$reg->id_usuario.')"><i class="fa fa-check"></i></button>',
                "1"=>$reg->nombre,
                "2"=>$reg->telefono,
                "3"=>$reg->email,
                "4"=>$reg->login,
                "5"=>($reg->condicion)?'<span class="label bg-green">Activado</span>':
                '<span class="label bg-red">Desactivado</span>'
                );
        }
        $results = array(
            "sEcho"=>1, //Información para el datatables
            "iTotalRecords"=>count($data), //enviamos el total registros al datatable
            "iTotalDisplayRecords"=>count($data), //enviamos el total registros a visualizar
            "aaData"=>$data);
        echo json_encode($results);
 
    break;
 
    case 'permisos':
        //Obtenemos todos los permisos de la tabla permisos
        require_once "../modelos/Permiso.php";
        $permiso = new Permiso();
        $rspta = $permiso->listar();
 
        //Obtener los permisos asignados al usuario
        $id=$_GET['id'];
        $marcados = $usuario->listarmarcados($id);
        //Declaramos el array para almacenar todos los permisos marcados
        $valores=array();
 
        //Almacenar los permisos asignados al usuario en el array
        while ($per = $marcados->fetch_object())
            {
                array_push($valores, $per->id_permiso);
            }
 
        //Mostramos la lista de permisos en la vista y si están o no marcados
        while ($reg = $rspta->fetch_object())
                {
                    $sw=in_array($reg->id_permiso,$valores)?'checked':'';
                    echo '<li> <input type="checkbox" '.$sw.'  name="permiso[]" value="'.$reg->id_permiso.'">'.$reg->nombre.'</li>';
                }
    break;
 
    case 'verificar':
        $logina=$_POST['logina'];
        $clavea=$_POST['clavea'];
 
        //Hash SHA256 en la contraseña
        $clavehash=hash("SHA256",$clavea);
 
        $rspta=$usuario->verificar($logina, $clavehash);
 
        $fetch=$rspta->fetch_object();
 
        if (isset($fetch))
        {
            //Declaramos las variables de sesión
            $_SESSION['id_usuario']=$fetch->id_usuario;
            $_SESSION['nombre']=$fetch->nombre;
            $_SESSION['login']=$fetch->login;
 
            //Obtenemos los permisos del usuario
            $marcados = $usuario->listarmarcados($fetch->id_usuario);
 
            //Declaramos el array para almacenar todos los permisos marcados
            $valores=array();
 
            //Almacenamos los permisos marcados en el array
            while ($per = $marcados->fetch_object())
                {
                    array_push($valores, $per->id_permiso);
                }
 
            //Determinamos los accesos del usuario
            in_array(1,$valores)?$_SESSION['afiliados']=1:$_SESSION['afiliados']=0;
            in_array(2,$valores)?$_SESSION['egresos']=1:$_SESSION['egresos']=0;
            in_array(3,$valores)?$_SESSION['ingresos']=1:$_SESSION['ingresos']=0;
            in_array(4,$valores)?$_SESSION['cuotas']=1:$_SESSION['cuotas']=0;
            in_array(5,$valores)?$_SESSION['promotores']=1:$_SESSION['promotores']=0;
            in_array(6,$valores)?$_SESSION['clientes']=1:$_SESSION['clientes']=0;
            in_array(7,$valores)?$_SESSION['rsociales']=1:$_SESSION['rsociales']=0;
            in_array(8,$valores)?$_SESSION['usuario']=1:$_SESSION['usuario']=0;
            in_array(9,$valores)?$_SESSION['permiso']=1:$_SESSION['permiso']=0;
            in_array(10,$valores)?$_SESSION['escritorio']=1:$_SESSION['escritorio']=0;
            in_array(11,$valores)?$_SESSION['consultat']=1:$_SESSION['consultat']=0;
            in_array(12,$valores)?$_SESSION['consultae']=1:$_SESSION['consultae']=0;
            in_array(13,$valores)?$_SESSION['consultai']=1:$_SESSION['consultai']=0;
            in_array(14,$valores)?$_SESSION['ordenes']=1:$_SESSION['ordenes']=0;
            in_array(15,$valores)?$_SESSION['desahucios']=1:$_SESSION['desahucios']=0;
 
        }
        echo json_encode($fetch);
    break;
 
    case 'salir':
        //Limpiamos las variables de sesión   
        session_unset();
        //Destruìmos la sesión
        session_destroy();
        //Redireccionamos al login
        header("Location: ../index.php");
 
    break;
}
?>