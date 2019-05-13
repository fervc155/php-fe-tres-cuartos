<?php 


	session_start();

	require '../functions.php';


	ComprobarSesionCerradaOIndex();

	if (isset($_POST['usuario']) and isset($_POST['clave']))
	{
		$nombre= htmlspecialchars($_POST['usuario']);
		$clave= htmlspecialchars($_POST['clave']);	
		$clave =md5($clave);


		require '../DB.php';


		


		$conexion = conexion();



		$resultado = ObtenerUsuario($nombre,$clave,$conexion);



		
		if($resultado)
		{
			foreach ($resultado as $row)
		    {


		       if( $nombre == $row['nombre'] && $clave==$row['clave'])
		       {
		       
					EstablecerSesion();
					IrAAdmin();
		       }
		       
		    }
		}

	}
	
		


		require 'login.view.php';

 ?>