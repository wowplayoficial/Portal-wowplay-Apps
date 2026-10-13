<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$jsonPath = 'C:/Users/CASA/Downloads/configuracoes-hub-apps-2026-08-14-233000.json';
if (!file_exists($jsonPath)) {
    die("Arquivo de backup não encontrado em: {$jsonPath}\n");
}

$data = json_decode(file_get_contents($jsonPath), true);
echo "Iniciando restauração integral do backup: {$jsonPath}\n";

DB::statement('SET FOREIGN_KEY_CHECKS=0');

// 1. Limpar tabelas que serão restauradas (mantendo utilidades e logs intactos)
$tabelas = [
    'usuarios',
    'categorias',
    'plataformas',
    'metodos_download',
    'aplicativos',
    'aplicativo_categoria',
    'aplicativo_plataforma',
    'links_download',
    'imagens_aplicativo',
    'downloads',
    'configuracoes',
];

foreach ($tabelas as $tab) {
    DB::table($tab)->truncate();
}

// 2. Restaurar Usuários
if (!empty($data['usuarios'])) {
    foreach ($data['usuarios'] as $u) {
        // Se a senha_hash estiver ausente no json por segurança, garantir hash padrão
        if (empty($u['senha_hash'])) {
            $u['senha_hash'] = bcrypt('Admin@2026');
        }
        DB::table('usuarios')->insert($u);
    }
    echo " -> " . count($data['usuarios']) . " usuários restaurados.\n";
}

// 3. Restaurar Categorias
if (!empty($data['categorias'])) {
    foreach ($data['categorias'] as $c) {
        DB::table('categorias')->insert($c);
    }
    echo " -> " . count($data['categorias']) . " categorias restauradas.\n";
}

// 4. Restaurar Plataformas
if (!empty($data['plataformas'])) {
    foreach ($data['plataformas'] as $p) {
        DB::table('plataformas')->insert($p);
    }
    echo " -> " . count($data['plataformas']) . " plataformas restauradas.\n";
}

// 5. Restaurar Métodos de Download
if (!empty($data['metodos_download'])) {
    foreach ($data['metodos_download'] as $m) {
        DB::table('metodos_download')->insert($m);
    }
    echo " -> " . count($data['metodos_download']) . " métodos de download restaurados.\n";
}

// 6. Restaurar Aplicativos
if (!empty($data['aplicativos'])) {
    foreach ($data['aplicativos'] as $a) {
        DB::table('aplicativos')->insert($a);
    }
    echo " -> " . count($data['aplicativos']) . " aplicativos restaurados.\n";
}

// 7. Restaurar aplicativo_categoria
if (!empty($data['aplicativo_categoria'])) {
    foreach ($data['aplicativo_categoria'] as $ac) {
        DB::table('aplicativo_categoria')->insert($ac);
    }
    echo " -> " . count($data['aplicativo_categoria']) . " vínculos app-categoria restaurados.\n";
}

// 8. Restaurar aplicativo_plataforma
if (!empty($data['aplicativo_plataforma'])) {
    foreach ($data['aplicativo_plataforma'] as $ap) {
        DB::table('aplicativo_plataforma')->insert($ap);
    }
    echo " -> " . count($data['aplicativo_plataforma']) . " vínculos app-plataforma restaurados.\n";
}

// 9. Restaurar Links de Download
if (!empty($data['links_download'])) {
    foreach ($data['links_download'] as $l) {
        DB::table('links_download')->insert($l);
    }
    echo " -> " . count($data['links_download']) . " links de download restaurados.\n";
}

// 10. Restaurar Imagens de Aplicativo
if (!empty($data['imagens_aplicativo'])) {
    foreach ($data['imagens_aplicativo'] as $img) {
        // Remover campo base64 se existir no array antes de inserir no banco
        unset($img['base64']);
        DB::table('imagens_aplicativo')->insert($img);
    }
    echo " -> " . count($data['imagens_aplicativo']) . " imagens de aplicativo restauradas.\n";
}

// 11. Restaurar Downloads (Histórico)
if (!empty($data['downloads'])) {
    foreach ($data['downloads'] as $d) {
        DB::table('downloads')->insert($d);
    }
    echo " -> " . count($data['downloads']) . " registros de histórico de download restaurados.\n";
}

// 12. Restaurar Configurações
if (!empty($data['configuracoes'])) {
    foreach ($data['configuracoes'] as $cfg) {
        DB::table('configuracoes')->insert($cfg);
    }
    echo " -> " . count($data['configuracoes']) . " configurações restauradas.\n";
}

DB::statement('SET FOREIGN_KEY_CHECKS=1');

echo "\nRESTAURAÇÃO CONCLUÍDA COM SUCESSO TOTAL!\n";
