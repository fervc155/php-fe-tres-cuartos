<?php require '../header.php' ?>

<link rel="stylesheet" type="text/css" href="../css/login.css">

<title>Iniciar Sesion</title>


<div class="container pagina-login">





	<div class="row">

		<div class="col">

			<center>

				

			<form class="formulario-login" method='post' action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">

				<a href="index.php"><img src="../img/logo.png" class="logo-login" alt="logo"></a>



				<div>

					

				<p>Nombre de usuario</p>

				

				<input class="form-control" type="text" name="usuario" required>

				<br>

				<p>Contraseña</p>

				<input class="form-control" type="password" name="clave" required>

				<br>



				<button type="submit" class="btn btn-block">Entrar <i class="fas fa-sign-in-alt"></i></button>



				</div>



			</form>

			</center>

		</div>

	</div>

</div>









</body>

</html>