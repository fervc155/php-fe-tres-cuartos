



<?php require 'navegacion.php' ?>


<title>Inicio</title>



<section class="container text-center">

	<div class="row">

		<div class="col">

			<h2>-- Categorias <i class="fas fa-book"></i> --</h2>

		</div>

	</div>

</section>



<div class="container contenedor-categorias my-5">

	<div class="row">

		

		<?php foreach ($categorias as $categoria): ?>


			
			<div class="col">

				<a href="categorias.php">
					
				<img src="productos/<?php echo $categoria['id_producto']; ?>.jpg" class="img-fluid">
				</a>
				<h3 class="h3 color-azul pt-3  text-center"> <?php echo  $categoria['nombre'];?></h3>
			</div>

		<?php endforeach ?>




	</div>

</div>


<div class="container-fluid nosotros">
	<div class="row">
		<div class="col-12 col-md-6 p-0 nosotros-imagen">
		</div>
		<div class="col-12 col-md-6 bg-azul text-light p-3">

			<h2 class="display-4 text-left p-3 ">Nosotros</h2>
			<p class="lead">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Labore doloribus id fuga nobis sed fugiat ex tempore soluta neque facere.</p>
			<p class="lead">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Modi molestias quidem Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aspernatur, officia.</p>
			
		</div>
	</div>
</div>



<section class="container text-center">

	<div class="row">

		<div class="col">

			<h2>-- Productos <i class="fas fa-store-alt"></i> --</h2>

		</div>

	</div>

</section>


<?php require 'container-productos.php'; ?>




<?php require 'footer.php'; ?>