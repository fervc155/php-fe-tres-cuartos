<?php 


	session_start();

	require 'functions.php';

	require 'DB.php';


	$conexion = conexion();


	$categorias =ObtenerUnProductoPorCategoria($conexion);

	$productos = ObtenerProductosMax($conexion,6);


	require 'index.view.php';

 ?>