<?php 


		require 'DB.php';
		$conexion = conexion();


		if(isset($_POST['buscar']))
		{
			$buscar = htmlspecialchars($_POST['buscar']);

			$productos = ObtenerProductosPorBusqueda($buscar,$conexion);



		}
		elseif (isset($_GET['categoria']))
		{
			$categoria = htmlspecialchars($_GET['categoria']);


			$productos = ObtenerProductosPorCategoria($categoria,$conexion);



		}
		else
		{

			$productos = ObtenerProductos($conexion);
		}
		



		require 'tienda.view.php';

 ?>