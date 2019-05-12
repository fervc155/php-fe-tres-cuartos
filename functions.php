<?php 


	define('RUTA','http://localhost/tienda/');
	$GLOBALS['carrito']   = array();


	function ComprobarSesion()
	{		
		if (isset($_SESSION['usuario']))
		{
			return true;
		}
		else
		{
			return false;
		}
	}

	function IrAIndex()
	{
		header("Location: ".RUTA."index.php");
		exit();
	}

	function IrA404()
	{
		header("Location: ".RUTA."404.php");
		exit();
	}

	function IrAPaginaAdmin($pagina)
	{
		header("Location: ".RUTA."admin/".$pagina."s.php");
		exit();
	}

	function IrACarrito()
	{
		header("Location: ".RUTA."carrito.php");
		exit();

	}

		function IrAAdmin()
	{
		header("Location: ".RUTA."admin/productos.php");
		exit();

	}


	function ComprobarSesionCerradaOIndex()
	{
		if (ComprobarSesion())
		{
			IrAIndex();
		}

	}
	function ComprobarSesionAbiertaOIndex()
	{
		if (!ComprobarSesion())
		{
			IrAIndex();
		}

	}



	function EliminarSesion()
	{

		if (isset($_SESSION['usuario']))
		{
			$_SESSION['usuario']=array();
		}
	}

	function EstablecerSesion()
	{
		$_SESSION['usuario']="usuario";


	}


 ?>