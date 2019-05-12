

<?php require 'header.php'; ?>

<section class="container">
	<div class="row">
		<div class="col">
			<h1>Ventas</h1>
		</div>
	</div>
</section>
	

<ul class="nav nav-tabs">
  <li class="nav-item active "><a class="nav-link" data-toggle="tab" href="#home">Nuevos</a></li>
  <li class="nav-item "><a class="nav-link" data-toggle="tab" href="#menu1">Aceptados</a></li>
  <li class="nav-item "><a class="nav-link" data-toggle="tab" href="#menu2">Comletados</a></li>
</ul>

<div class="tab-content tab-contenido">
  <div id="home" class="tab-pane fade in active">
    <?php require 'pedidosnuevos.php'; ?>
  </div>
  <div id="menu1" class="tab-pane fade">
   <h2>Pedidos Aceptados</h2>
    <p>Some content in menu 1.</p>
  </div>
  <div id="menu2" class="tab-pane fade">
    <h2>Pedidos Pagados</h2>
    <p>Some content in menu 2.</p>
  </div>
</div>
<?php require 'footer.php'; ?>