



<?php require 'navegacion.php' ?>

<title>Iniciar Sesion</title>


<section class="container text-center">

	<div class="row">

		<div class="col">

			<h2>-- Iniciar Sesion <i class="fas fa-sign-in-alt"></i> --</h2>

		</div>

	</div>

</section>



<div class="container">

	<div class="row">
		<div class="col">
			<?php if (isset($resultado)): ?>
				<p>
					Agregado Correctamente
				</p>
				
			<?php endif ?>
		</div>
	</div>
	<div class="row justify-content-center">
		<div class="col-12 col-md-8">
			<form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" >
				
			
				<div class="form-group">
				    <label for="categoria">Correo</label>
				    <input required type="text" class="form-control" id="email" name="email" placeholder="Correo" >
				</div>


				<div class="form-group">
				    <label for="categoria">Clave</label>
				    <input required type="text" class="form-control" id="clave" name="clave" placeholder="clave" >
				</div>



				<div class="row justify-content-end mt-5">
					<div class="col-12 col-md-4">
				 		<button type="submit" class="btn btn-block btn-primary">Entrar <i class="fas fa-sign-in-alt"></i></button>
						
					</div>
				</div>

			</form>
		</div>
	</div>
</div>




<?php require 'footer.php'; ?>