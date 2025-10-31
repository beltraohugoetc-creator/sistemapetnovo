<?php
error_reporting(E_ALL);
ini_set ('display_errors', 1);

include 'conexao.php';
require 'usuario.php';
require 'pet.php';
require 'service.php';

//garante que o metodo é post

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

//verificar se as senhas coincidem

try{
    if($_POST['senha']!== $_POST['confirmar_senha'])

    {throw new Exception("As senhas não coincidem.");
    }

    //criação e salvamento do usuário
    $usuario = new Usuario(
        $conexao,
        ($_POST['nome_usuario']),
        ($_POST['endereco']),
        ($_POST['telefone']),
        ($_POST['email']),
        ($_POST['senha'])

    );

    $usuarioId = $usuario->salvar();
    if(!$usuario){
        throw new Exception ("Falha ao cadastrar o usuário.");
    }

    //Cadastro de pets
    if(!empty($_POST['pets']) && is_array($_POST['pets'])){
        $uploadService = new cadastroService();

        foreach ($_POST['pets'] as $i =>$pet){

            // validar os campos do pet
            $nome = ($pet['nome']?? '');
            $nome = ($pet['sexo']?? '');
            $nome = ($pet['porte']?? '');
            $nome = ($pet['raca']?? '');

            if(!$nome || !$sexo || !$porte || !$raca) continue;

            //foto do pet
            $foto = 'img/pet_padrao.jpg';
            if(!empty($FILES['pet_fotos']['name'][$i]) && $_FILES['pet_fotos']['error'][$i === UPLOAD_ERR_OK]){
                $foto = $uploadService->salvarFoto($_FILES['pet_fotos'], $i) ?: $foto;
            }

            try{
                $novoPet = new Pet (
                    $conexao, $nome, $sexo, $porte, $raca, $usuarioId, $foto);
                    if($novoPet->salvar());
                
            } catch (Exception $e) {
                //Erro ao cadastrar o pet
            }
            
            

        }
    }

    echo "Cadastrado com sucesso";
    header('Refresh: 2; URL=index.html');
    exit;

} catch (Exception $e) {
    echo "Erro ao cadastrar" . $e->getMessage();
}


?>