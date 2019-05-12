<?php 


	require '../DB.php';



	if (isset($_POST['nombre']))
	{



		$nombre = htmlspecialchars($_POST['nombre']);
	
		$conexion = conexion();
		$resultado = AgregarCategoria($nombre,$conexion);

}
		
		



	require 'nuevacategoria.view.php';

 ?>