<?php 


	session_start();

	require 'functions.php';


	ComprobarSesionCerradaOIndex();


	if (isset($_POST['nombre']) and isset($_POST['clave']) and isset($_POST['email']) and isset($_POST['telefono']))
	{
		$correo= htmlspecialchars($_POST['email']);
		$clave= htmlspecialchars($_POST['clave']);	
		$clave =md5($clave);
		$nombre= htmlspecialchars($_POST['nombre']);
		$telefono= htmlspecialchars($_POST['telefono']);



		require 'DB.php';


		


		$conexion = conexion();



		$resultado = AgregarCliente($nombre,$telefono,$correo,$clave,$conexion);


		
		if($resultado)
		{


			EstablecerSesion();
			IrAIndex();
		}
	}
	
		


		require 'registrar.view.php';

 ?>