<?php 


	require '../DB.php';


	$conexion = conexion();


	$categorias = ObtenerCategorias($conexion);


	if (isset($_POST['nombre']))
	{



		$nombre = htmlspecialchars($_POST['nombre']);
		$categoria = htmlspecialchars($_POST['categoria']);
		$talla = htmlspecialchars($_POST['talla']);
		$precio =htmlspecialchars($_POST['precio']);



		$conexion = conexion();
		$resultado = AgregarProducto($nombre,$categoria,$talla,$precio,$conexion);

		$id = ObtenerIdDeNuevoProducto($nombre,$categoria,$talla,$precio,$conexion);

		$archivo_subido = "../productos/". $id.".jpg";


		move_uploaded_file($_FILES['imagen']['tmp_name'],$archivo_subido);
	}
		
		



	require 'nuevoproducto.view.php';

 ?>