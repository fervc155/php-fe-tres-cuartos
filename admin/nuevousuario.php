<?php 


	require '../DB.php';



	if (isset($_POST['nombre']))
	{



		$nombre = htmlspecialchars($_POST['nombre']);
		$clave =  md5(htmlspecialchars($_POST['clave']));
	



		$conexion = conexion();
		$resultado = AgregarUsuario($nombre,$clave,$conexion);

}
		
		



	require 'nuevousuario.view.php';

 ?>