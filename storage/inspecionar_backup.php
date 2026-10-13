<?php

$jsonPath = 'C:/Users/CASA/Downloads/configuracoes-hub-apps-2026-08-14-233000.json';
$data = json_decode(file_get_contents($jsonPath), true);

echo "Chaves encontradas no backup:\n";
print_r(array_keys($data));

if (isset($data['aplicativos'])) {
    echo "\nTotal de aplicativos no backup: " . count($data['aplicativos']) . "\n";
    foreach ($data['aplicativos'] as $a) {
        echo " - ID: {$a['id']} | Nome: {$a['nome']} | Status: {$a['status']}\n";
    }
}

if (isset($data['links_download'])) {
    echo "\nTotal de links de download no backup: " . count($data['links_download']) . "\n";
}

if (isset($data['imagens_aplicativo'])) {
    echo "\nTotal de imagens de aplicativo no backup: " . count($data['imagens_aplicativo']) . "\n";
}

if (isset($data['categorias'])) {
    echo "\nTotal de categorias no backup: " . count($data['categorias']) . "\n";
}

if (isset($data['plataformas'])) {
    echo "\nTotal de plataformas no backup: " . count($data['plataformas']) . "\n";
}

if (isset($data['usuarios'])) {
    echo "\nTotal de usuários no backup: " . count($data['usuarios']) . "\n";
    foreach ($data['usuarios'] as $u) {
        echo " - ID: {$u['id']} | Nome: {$u['nome']} | Email: {$u['email']} | Perfil: {$u['perfil']}\n";
    }
}
