<?php

$jsonPath = 'C:/Users/CASA/Downloads/configuracoes-hub-apps-2026-08-14-233000.json';
$data = json_decode(file_get_contents($jsonPath), true);

echo "Estrutura de imagens_aplicativo:\n";
foreach ($data['imagens_aplicativo'] as $i => $img) {
    echo "Imagem #{$i}: ID={$img['id']}, app_id={$img['aplicativo_id']}, caminho={$img['caminho']}, tem_base64=" . (isset($img['base64']) ? 'SIM (' . strlen($img['base64']) . ' chars)' : 'NÃO') . "\n";
}

echo "\nEstrutura de links_download (primeiros 5):\n";
print_r(array_slice($data['links_download'], 0, 5));
