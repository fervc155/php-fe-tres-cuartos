<?php 


require 'functions.php';
require 'DB.php';
		


	if(isset($_GET['id']))
	{

		$id=htmlspecialchars($_GET['id']);

		if (!isset($conexion))
		{
		$conexion =  conexion();
			
		}


		$producto = ObtenerProductoPorId($id,$conexion);


	//	array_push( $GLOBALS['carrito'],$producto);

		var_dump($GLOBALS['carrito']);
	}


foreach ($GLOBALS['carrito'] as $carrito) {
	var_dump($carrito);
}


		require 'carrito.view.php';




 ?>