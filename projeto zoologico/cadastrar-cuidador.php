<h1>Cadastrar Cuidador</h1>
<form action="?page=salvar-cuidador" method="POST">
	<input type="hidden" name="acao" value="cadastrar">
	
	<div class="mb-3">	
		<label>Nome
			<input type="text" name="nome_cuidador" class="form-control">	
		</label>
	</div>
	
	<div class="mb-3">
		<label>CPF
			<input type="text" name="cpf_cuidador" class="form-control">
		</label>
	</div>
	
	<div class="mb-3">
		<label>E-mail
			<input type="email" name="email_cuidador" class="form-control">
		</label>
	</div>
	
	<div class="mb-3">
		<label>Especialidade
			<input type="text" name="especialidade_cuidador" class="form-control">
		</label>	
	</div>
	
	<div>
		<button type="submit" class="btn btn-primary">Enviar</button>
	</div>			
</form>