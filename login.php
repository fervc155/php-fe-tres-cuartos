<?php 


	session_start();

	require 'functions.php';


	ComprobarSesionCerradaOIndex();


	if (isset($_POST['email']) and isset($_POST['clave']))
	{
		$correo= htmlspecialchars($_POST['email']);
		$clave= htmlspecialchars($_POST['clave']);	
		$clave =md5($clave);



		require 'DB.php';


		


		$conexion = conexion();



		$resultado = ObtenerCliente($correo,$clave,$conexion);


		
		if($resultado)
		{
			foreach ($resultado as $row)
		    {
		    	var_dump($row);


		       if( $correo == $row['correo'] && $clave==$row['clave'])
		       {
		       
					EstablecerSesion();
					IrAIndex();

		       }
		       
		    }
		}

	}
	
		


		require 'login.view.php';

 ?>