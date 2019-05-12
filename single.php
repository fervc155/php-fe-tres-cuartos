<?php 

	require 'DB.php';
	require 'functions.php';

		if (!isset($_GET['id']))
		{
			IrAIndex();
		}

	$id=htmlspecialchars($_GET['id']);


	$conexion = conexion();

	$producto = ObtenerProductoPorId($id,$conexion);



	if (!isset($producto['nombre']))
	{
		IrA404();
	}


	require 'single.view.php';

 ?>