<?php

$jsonPath = 'C:/Users/CASA/Downloads/configuracoes-hub-apps-2026-08-14-233000.json';
$data = json_decode(file_get_contents($jsonPath), true);

echo "Exemplo de plataforma no backup:\n";
print_r(array_keys($data['plataformas'][0]));

if (isset($data['plataformas'][0]['_arquivo'])) {
    echo "Plataforma tem _arquivo: " . gettype($data['plataformas'][0]['_arquivo']) . "\n";
    if (is_array($data['plataformas'][0]['_arquivo'])) {
        print_r(array_keys($data['plataformas'][0]['_arquivo']));
    }
}

echo "\nExemplo de metodo_download no backup:\n";
print_r(array_keys($data['metodos_download'][0]));

echo "\nExemplo de imagem_aplicativo no backup:\n";
print_r(array_keys($data['imagens_aplicativo'][0]));
