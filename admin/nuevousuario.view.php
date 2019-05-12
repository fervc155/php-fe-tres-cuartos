<?php require 'header.php'; ?>


<br>
<br>
<div class="container">


	<?php if (isset($resultado)): ?>
		<?php if ($resultado==true): ?>
			<div class="row">
				<div class="col alert alert-success" role="alert">
					Agregado Correctamente
				</div>
			</div>
			
		<?php else: ?>
			<div class="row">
				<div class="col alert alert-danger" role="alert">
					Error al guardar
				</div>
			</div>



		<?php endif ?>
		
	<?php endif ?>

	
	<div class="row">
		<div class="col">
			<form method="POST" enctype="multipart/form-data" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" >
				
				<div class="form-group">
				    <label for="nombre">Nombre Usuario</label>
				    <input required type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre usuario" >
				</div>

				<div class="form-group">
				    <label for="categoria">Clave</label>
				    <input required type="text" class="form-control" id="clave" name="clave" placeholder="clave" >
				</div>

				 <button type="submit" class="btn btn-primary">Registrar</button>
			</form>
		</div>
	</div>
</div>


<?php require 'footer.php'; ?>