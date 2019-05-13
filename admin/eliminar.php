<?php 



	require '../DB.php';
	require '../functions.php';

	$conexion =conexion();

	if (isset($_GET['id']) and isset($_GET['tipo']))
	{




		$id = filter_var ( $_GET['id'], FILTER_SANITIZE_NUMBER_INT);
		$tipo = filter_var($_GET['tipo'],FILTER_SANITIZE_FULL_SPECIAL_CHARS);


		echo $id;
		echo $tipo;



		EliminarRegistro($id,$tipo,$conexion);

		IrAPaginaAdmin($tipo);
		exit;

	}

	else
	{

	}


 ?>