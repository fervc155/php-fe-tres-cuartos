<?php ?>

	<?php require 'header.php'; ?>


	<header class="header">
		

		<div class="cabecera-menu text-uppercase">
			
		
			<nav class="container">


				<div class="row justify-content-between align-items-center">

					<div class="col-auto col-carrito">
							
						<ul class=" nav col flex-column flex-sm-row">

							<li class="nav-item ">
								<a href="carrito.php" class="nav-link"><i class="fas fa-shopping-cart"></i> $0.00</a>
							</li>
						</ul>
					</div>



					
				<div class="col-auto col-menu">
						
					<ul class="nav col flex-column flex-sm-row">

							
						<li class="nav-item" ><a  class="nav-link" href="index.php">Inicio <i class="fas fa-home"></i></a></li>

						<li class="nav-item" ><a  class="nav-link" href="tienda.php">Tienda <i class="fas fa-store"></i></a></li>

						<li class="nav-item" ><a  class="nav-link" href="categorias.php">Categorias <i class="fas fa-book"></i></a></li>

						<?php if (isset($_SESSION['usuario'])): ?>
						<li class="nav-item" ><a class="nav-link"  href="cerrarsesion.php">Salir <i class="fas fa-sign-out-alt"></i></a></li>
						
						<li class="nav-item" ><a  class="nav-link" href="admin/productos.php">Admin <i class="fas fa-book"></i></a></li>

						<?php endif ?>

						<?php if (!isset($_SESSION['usuario'])): ?>
						<li class="nav-item" ><a class="nav-link"  href="login.php">Entrar <i class="fas fa-sign-in-alt"></i></a></li>
						<?php endif ?>

						<?php if (!isset($_SESSION['usuario'])): ?>
						<li class="nav-item" ><a class="nav-link"  href="registrar.php">Registrar<i class="fas fa-user-plus"></i></a></li>
						<?php endif ?>


					</ul>
				</div>
			</nav>
		</div>
		




		
		<div class="cabecera-titulo text-info">
			<div class="jumbotron jumbotron-fluid jumbo-imagen">
			  <div class="container  text-light text-center " id="cabecera-fondo">


				    <h1 class="titulo-principal display-4 mt-5 z-10">Fe Tres Cuartos</h1>
				    <p class="lead z-10">Tu tienda de playeras</p>

			  </div>
			</div>

				

		</div>

		

	</header>





	