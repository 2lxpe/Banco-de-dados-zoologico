<?php
	switch ($_REQUEST['acao']) {
		case 'cadastrar':
			$nome = $_POST['nome_cuidador'];
			$cpf = $_POST['cpf_cuidador'];
			$email = $_POST['email_cuidador'];
			$especialidade = $_POST['especialidade_cuidador'];
			
			$sql = "INSERT INTO cuidador (nome_cuidador, cpf_cuidador, email_cuidador, especialidade_cuidador)
				VALUES ('{$nome}','{$cpf}', '{$email}','{$especialidade}')";

			$res = $conn->query($sql);

			if($res == true){
				print "<script>alert('Cadastrou com sucesso!');</script>";
				print "<script>location.href='?page=listar-cuidador';</script>";
			}else{	
				print "<script>alert('Não cadastrou');</script>";
				print "<script>location.href='?page=listar-cuidador';</script>";
			}
			break;

		case 'editar':
			$nome = $_POST['nome_cuidador'];
			$cpf = $_POST['cpf_cuidador'];
			$email = $_POST['email_cuidador'];
			$especialidade = $_POST['especialidade_cuidador'];

			$sql = "UPDATE cuidador SET nome_cuidador='{$nome}', cpf_cuidador='{$cpf}', email_cuidador='{$email}', especialidade_cuidador='{$especialidade}' WHERE id_cuidador=".$_REQUEST['id_cuidador'];

			$res = $conn->query($sql);

			if($res == true){
				print "<script>alert('Editou com sucesso!');</script>";
				print "<script>location.href='?page=listar-cuidador';</script>";
			}else{
				print "<script>alert('Não editou');</script>";
				print "<script>location.href='?page=listar-cuidador';</script>";	
			}
			break;

		case 'excluir':		
			$sql = "DELETE FROM cuidador WHERE id_cuidador=".$_REQUEST['id_cuidador'];

			$res = $conn->query($sql);

			if($res == true){
				print "<script>alert('Excluiu com sucesso!');</script>";
				print "<script>location.href='?page=listar-cuidador';</script>";
			}else{
				print "<script>alert('Não Excluiu');</script>";
				print "<script>location.href='?page=listar-cuidador';</script>";		
			}
			break;
	}
?>