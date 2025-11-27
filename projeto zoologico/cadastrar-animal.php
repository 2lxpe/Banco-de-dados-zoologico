<h1>Cadastrar Animal</h1>
<form action="?page=salvar-animal" method="POST">
	<input type="hidden" name="acao" value="cadastrar">
	
	<div class="mb-3">
		<label>Cuidador
			<select name="cuidador_id_cuidador" class="form-control">
				<option>-= Escolha =-</option>
				<?php
					$sql = "SELECT * FROM cuidador";
					$res = $conn->query($sql);
					$qtd = $res->num_rows;
					if($qtd > 0){
						while($row = $res->fetch_object()){
							print "<option value='{$row->id_cuidador}'>{$row->nome_cuidador}</option>";
						}
					}else{
						print "<option>Não há cuidadores cadastrados</option>";
					}
				?>
			</select>		
		</label>
	</div>

	<div class="mb-3">	
		<label>Nome do Animal
			<input type="text" name="nome_animal" class="form-control">	
		</label>
	</div>
	
	<div class="mb-3">
		<label>Espécie
			<input type="text" name="especie_animal" class="form-control">
		</label>
	</div>
	
	<div class="mb-3">
		<label>Idade
			<input type="text" name="idade_animal" class="form-control">
		</label>
	</div>
	
	<div class="mb-3">
		<label>Peso
			<input type="text" name="peso_animal" class="form-control">
		</label>	
	</div>
	
	<div>
		<button type="submit" class="btn btn-primary">Enviar</button>
	</div>			
</form>