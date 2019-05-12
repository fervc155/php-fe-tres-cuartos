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
				    <label for="nombre">Nombre Producto</label>
				    <input required type="text" class="form-control" id="nombre" name="nombre" placeholder="Producto" >
				</div>

				<div class="form-group">
				  <label for="sel1">Selecciona la categoria</label>
				  <select class="form-control" id="categoria" name="categoria">
				    <?php foreach ($categorias as $categoria): ?>
				    	<option><?php echo $categoria['nombre']; ?></option>
				    <?php endforeach ?>
				  </select>
				</div>
				<div class="form-group">
				    <label for="talla">Talla</label>
				    <input required type="text" class="form-control" id="talla" name="talla" placeholder="Talla" >
				</div>
				
				<div class="form-group">
				    <label for="precio">Precio</label>
				    <input required type="number" class="form-control" id="precio" name="precio" placeholder="Precio" >
				</div>
				<div class="form-group">
				    <label for="precio">Imagen</label>
					<input required type="file" class="form-control-file" name="imagen"  accept="image/jpeg">
				</div>
				 <button type="submit" class="btn btn-primary">Registrar</button>
			</form>
		</div>
	</div>
</div>


<?php require 'footer.php'; ?>