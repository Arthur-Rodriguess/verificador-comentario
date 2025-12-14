<?php
$comentario = htmlspecialchars(mb_strtolower(trim($_POST['comentario'])));

// Função responsável por verificar se o comentário tem alguma das palavras proibidas
function validarPalavras(string $comentario): string | bool {
    $palavrasProibidas = ["spam", "fake", "golpe"];
    // Aqui é verificado se existe alguma substring que contenha uma das palavras proibidas
    foreach($palavrasProibidas as $palavraProibida) {
        if(str_contains($comentario, $palavraProibida)){
            return $palavraProibida;
        }
    }
    return false;
}

// Função responsável por verificar se o comentário tem uma repetição consecutiva excessiva de palavras
function validarRepeticao(string $comentario): string | bool {
    // String de comentários se transforma em um array com cada palavra do comentário
    $palavrasComentario = explode(" ", $comentario);

    $contador = 1;
    $palavraAnterior = null;

    // Aqui ocorre o percorrimento do array de palavras
    foreach($palavrasComentario as $palavra) {
        // Ocorre a verificação se uma palavra se repete por mais de 3 vezes consecutivas
        if($palavra === $palavraAnterior) {
            $contador++;
            if($contador > 3) {
                return $palavra;
            }
        } else {
            $contador = 1;
            $palavraAnterior = $palavra;
        }
    }
    return false;
}

// Verifica se o comentário é vazio
if(empty($comentario)) {
    http_response_code(400);
    echo "Comentário vazio.";
    return;
}

// Verifica se o comentário tem menos de 10 caracteres
if(mb_strlen($comentario) < 10) {
    http_response_code(422);
    echo "Comentário muito curto.";
    return;
}

// Verifica se o comentário tem alguma das palavras proibidas
$comentarioValidado = validarPalavras($comentario);
if($comentarioValidado != false) {
    http_response_code(403);
    echo "Comentário possui palavra proibida: $comentarioValidado";
    return;
}

// Verifica a repetição excessiva de palavras
$comentarioValidadoRepeticao = validarRepeticao($comentario);
if($comentarioValidadoRepeticao != false) {
    http_response_code(409);
    echo "Repetição excessiva da palavra $comentarioValidadoRepeticao";
    return;
}

// Caso o comentário não possua nenhum problema
http_response_code(200);
echo "Comentário validado com sucesso e permitido.";