<?php 



session_start();


	require '../functions.php';


if(isset($_SESSION['usuario']))
{
	header("Location: ".RUTA."index.php");
}






	require 'productos.php';

 ?>