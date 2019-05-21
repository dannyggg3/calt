<?php
require "header.php";
?>

			<div class="site-content">
				<!-- Content -->
				<div class="content-area p-y-1">
					<div class="container-fluid">

							<div class="box box-block bg-white">
									<h5>Inline forms</h5>
									<form id="formulario">
									<div class="form-inline m-b-3">
										<div class="form-group">
											<label class="m-a-1" for="idtabla">NOMBRE DE LA TABLA</label>
											<input type="text" class="form-control m-a-1" id="idtabla" name="idtabla">
										</div>
										<div class="form-group">
											<label class="m-a-1" for="idtabla">ID DE LA TABLA</label>
											<input type="text" class="form-control m-a-1" id="idprincipal" name="idprincipal">
										</div>
										<button type="button" class="btn btn-primary" onclick="agrgarAtributo()">Agregar Atributos</button>
									</div>

									
										<div class="table-responsive">
												<table class="table table-bordered table-striped focus-on m-b-2" id="detalles">
														<tr>
															<td><label class="form-control btn btn-info ">X</label></td>
															<td><label class="form-control btn btn-info ">Atributo</label></td>
															<td><label class="form-control btn btn-info ">Tipo</label></td>
														</tr>
													</table>
										</div>
									<button type="submit" class="btn btn-primary btn-block">ENVIAR</button>
									</form>
								</div>

					</div>	
				<!-- Footer -->
				<footer class="footer">
					<div class="container-fluid">
						2019 © Neptune
					</div>
				</footer>
			</div>
		</div>
		<?php
		require "footer.php";
		?>
		<script src="scripts/index.js"></script>
