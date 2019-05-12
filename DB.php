<?php 

function conexion()
{
	$conectar =  new PDO('mysql:host=localhost;dbname=tienda',"root" , ""); 

	return $conectar;
}

function ObtenerUsuario($nombre,$clave,$conexion)
{
	$sql       = "SELECT * FROM usuario WHERE nombre = '$nombre' and clave='$clave'";


	$resultado = $conexion->query($sql);

	return $resultado;


}


function ObtenerProductos($conexion)
{
	$sql       = "SELECT * FROM producto";
	
	$resultado = $conexion->query($sql);


	
	return $resultado;

}


function AgregarUsuario($nombre,$clave,$conexion)
{

	
	$resultado = $conexion->prepare("INSERT INTO usuario  values (NULL,:nombre,:clave)");


	try {

		$resultado->execute(array(
		':nombre'=>$nombre,
		':clave'=>$clave
	));


	} catch (Exception $e) 
	{
		return false;
	}
	
		

	return true;


}
function AgregarProducto($nombre,$categoria,$talla,$precio,$conexion)
{

	$resultado = $conexion->prepare("INSERT INTO producto  values (NULL,:nombre,:categoria,:talla,:precio)");

	$resultado->execute(array(
		':nombre'=>$nombre,
		':categoria'=>$categoria,
		':talla'=>$talla,
		':precio'=>$precio
	));

	return true;

}


function ObtenerIdDeNuevoProducto($nombre,$categoria,$talla,$precio,$conexion)
{

	$sql       = "SELECT id_producto FROM producto where nombre='$nombre' and categoria='$categoria' and talla='$talla' and precio='$precio'";
	
	$resultado = $conexion->query($sql);

	foreach ($resultado as $producto) {
		return $producto['id_producto'];
	}
	
}

function ObtenerProductoPorId($id,$conexion)
{

	$sql       = "SELECT * FROM producto where id_producto='$id'";
	
	$resultado = $conexion->query($sql);

	foreach ($resultado as $producto) {
		return $producto;
	}
}

function ObtenerProductosPorCategoria($categoria,$conexion)
{

	$sql       = "SELECT id_producto,nombre,precio FROM producto where categoria='$categoria'";
	
	$resultado = $conexion->query($sql);

	return $resultado;
	
}

function ObtenerProductosPorBusqueda($buscar,$conexion)
{

	$sql       = "SELECT id_producto,nombre,precio FROM producto where nombre like '%$buscar%'";


	
	$resultado = $conexion->query($sql);

	return $resultado;
	
}

function ObtenerUsuarios($conexion)
{

	$sql       = "SELECT id_usuario,nombre FROM usuario";
	
	$resultado = $conexion->query($sql);
	
	return $resultado;
	
}


function ObtenerClientes($conexion)
{

	$sql       = "SELECT id_cliente,nombre,correo,telefono FROM cliente";
	
	$resultado = $conexion->query($sql);
	
	return $resultado;
	
}

function ObtenerCategorias($conexion)
{

	$sql       = "SELECT * FROM categoria";
	
	$resultado = $conexion->query($sql);
	
	return $resultado;
	
}


function AgregarCategoria($nombre,$conexion)
{

	
	$resultado = $conexion->prepare("INSERT INTO categoria  values (NULL,:nombre)");


	try {

		$resultado->execute(array(
		':nombre'=>$nombre
		
	));


	} catch (Exception $e) 
	{
		return false;
	}
	
		

	return true;


}

function EliminarRegistro($id,$tipo,$conexion)
{

	$sql       = "delete from $tipo where id=$id";
	
	$resultado = $conexion->query($sql);
	
	return $true;
	
}


 ?>