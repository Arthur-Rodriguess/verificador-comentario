<?php
$comentario = htmlspecialchars(mb_strtolower(trim($_POST['comentario'])));

function validarPalavras(string $comentario): string | bool {
    $palavrasProibidas = ["spam", "fake", "golpe"];
    foreach($palavrasProibidas as $palavraProibida) {
        if(str_contains($comentario, $palavraProibida)){
            return $palavraProibida;
        }
    }
    return false;
}

function validarRepeticao(string $comentario): string | bool {
    $palavrasComentario = explode(" ", $comentario);

    $contador = 1;
    $palavraAnterior = null;

    foreach($palavrasComentario as $palavra) {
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


if(empty($comentario)) {
    http_response_code(400);
    echo "Comentário vazio.";
    return;
}

if(mb_strlen($comentario) <= 10) {
    http_response_code(422);
    echo "Comentário muito curto.";
    return;
}

$comentarioValidado = validarPalavras($comentario);
if($comentarioValidado != false) {
    http_response_code(403);
    echo "Comentário possui palavra proibida: $comentarioValidado";
    return;
}

$comentarioValidadoRepeticao = validarRepeticao($comentario);
if($comentarioValidadoRepeticao != false) {
    http_response_code(409);
    echo "Repetição excessiva da palavra $comentarioValidadoRepeticao";
    return;
}

http_response_code(200);
echo "Comentário validado com sucesso e permitido.";