<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, PUT");
header("Access-Control-Allow-Headers: Content-Type");

require_once "db.php";

$method = $_SERVER["REQUEST_METHOD"];
if ($method == "POST") {
    $data = json_decode(file_get_contents("php://input"), true);
    if (isset(
        $data["nome"],
        $data["email"],
        $data["senha"],
        $data["telefone"],
        $data["endereco"],
        $data["estado"],
        $data["data_nascimento"]
    )) {
        $nome = $data["nome"];
        $email = $data["email"];
        $senha = password_hash($data["senha"], PASSWORD_DEFAULT);
        $telefone = $data["telefone"];
        $endereco = $data["endereco"];
        $estado = $data["estado"];
        $data_nascimento = $data["data_nascimento"];  

        
        if($conn->query("SELECT 1 FROM api_usuarios WHERE email = '$email'")->num_rows > 0){ 
            http_response_code(400);
            echo json_encode(["mensagem" => "Este e-mail já está em uso.", "email" => $email], JSON_UNESCAPED_UNICODE);
            exit;
        }

        
        if(!ctype_digit($telefone)){
            echo json_encode(["mensagem" => "O telefone deve conter apenas números."], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $tamanho = strlen($telefone);

        if($tamanho < 9){
            echo json_encode(["mensagem" => "O telefone deve ter pelo menos 9 dígitos."], JSON_UNESCAPED_UNICODE);
            exit;
        } elseif ($tamanho > 11){
            echo json_encode(["mensagem" => "O telefone deve ter no máximo 11 dígitos."], JSON_UNESCAPED_UNICODE);
            exit;
        }

        
        $sql = "INSERT INTO api_usuarios(nome, email, senha, telefone, endereco, estado, data_nascimento) VALUES (
            '$nome', '$email', '$senha', '$telefone', '$endereco', '$estado', '$data_nascimento'
        )";

        if ($conn->query($sql)) {
            echo json_encode(["mensagem" => "Usuario cadastrado com sucesso!"], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(400);
            echo json_encode(["erro" => "Não foi possível concluir o cadastro."], JSON_UNESCAPED_UNICODE);
        }
    } else {
        http_response_code(400);
        echo json_encode(["erro" => "Preencha todos os campos obrigatórios."], JSON_UNESCAPED_UNICODE);
        exit();
    }
}
?>
