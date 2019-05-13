
<div class="container contenedor-productos">

	<div class="row">

		<div class="col-lg-12">

			<div class="row">
				
			
				<div class="card-columns">

					<?php foreach ($productos as $producto): ?>

						<div class="card mb-5">
								
								
							<img src="productos/<?php echo $producto['id_producto'];  ?>.jpg" class="img-fluid card-img-top">

							<div class="card-body ">
								
					

								<h3 class="card-title"><?php echo $producto['nombre']; ?></h3>

								<h4 class="card-precio"><span >Precio:</span> $<?php echo $producto['precio']; ?></h4>

								<a href="single.php?id=<?php echo $producto['id_producto'];  ?>" class="btn btn-block btn-primary">Ver producto</a>

							</div>

							
						</div>

						
						
					<?php endforeach ?>
				</div>
			</div>
		</div>
	</div>
</div>

