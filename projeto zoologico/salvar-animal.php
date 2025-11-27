<?php
	switch ($_REQUEST['acao']) {
		case 'cadastrar':
			$nome = $_POST['nome_animal'];
			$especie = $_POST['especie_animal'];
			$idade = $_POST['idade_animal'];
			$peso = $_POST['peso_animal'];
			$cuidador = $_POST['cuidador_id_cuidador'];
			
			$sql = "INSERT INTO animal (nome_animal, especie_animal, idade_animal, peso_animal, cuidador_id_cuidador)
				VALUES ('{$nome}','{$especie}', '{$idade}','{$peso}', '{$cuidador}')";

			$res = $conn->query($sql);

			if($res == true){
				print "<script>alert('Cadastrou com sucesso!');</script>";
				print "<script>location.href='?page=listar-animal';</script>";
			}else{	
				print "<script>alert('Não cadastrou');</script>";
				print "<script>location.href='?page=listar-animal';</script>";
			}
			break;

		case 'editar':
			$nome = $_POST['nome_animal'];
			$especie = $_POST['especie_animal'];
			$idade = $_POST['idade_animal'];
			$peso = $_POST['peso_animal'];
			$cuidador = $_POST['cuidador_id_cuidador'];

			$sql = "UPDATE animal SET nome_animal='{$nome}', especie_animal='{$especie}', idade_animal='{$idade}', peso_animal='{$peso}', cuidador_id_cuidador='{$cuidador}' WHERE id_animal=".$_REQUEST['id_animal'];

			$res = $conn->query($sql);

			if($res == true){
				print "<script>alert('Editou com sucesso!');</script>";
				print "<script>location.href='?page=listar-animal';</script>";
			}else{
				print "<script>alert('Não editou');</script>";
				print "<script>location.href='?page=listar-animal';</script>";	
			}
			break;

		case 'excluir':		
			$sql = "DELETE FROM animal WHERE id_animal=".$_REQUEST['id_animal'];

			$res = $conn->query($sql);

			if($res == true){
				print "<script>alert('Excluiu com sucesso!');</script>";
				print "<script>location.href='?page=listar-animal';</script>";
			}else{
				print "<script>alert('Não Excluiu');</script>";
				print "<script>location.href='?page=listar-animal';</script>";		
			}
			break;
	}
?>