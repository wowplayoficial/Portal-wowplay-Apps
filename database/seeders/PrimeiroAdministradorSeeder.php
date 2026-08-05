<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PrimeiroAdministradorSeeder extends Seeder
{
    /**
     * Cria o primeiro administrador da instalação com senha padrão fixa
     * e troca obrigatória no primeiro acesso. Conforme FSD seção 11.
     */
    public function run(): void
    {
        $config = config('config.primeiro_administrador');

        $senhaPadrao = $config['senha_padrao'];
        $email = $config['email'];

        if (Usuario::where('email', $email)->exists()) {
            $this->command->warn("Primeiro administrador ({$email}) já existe. Seed ignorado.");

            return;
        }

        Usuario::create([
            'nome' => $config['nome'],
            'email' => $email,
            'senha_hash' => Hash::make($senhaPadrao),
            'perfil' => Usuario::PERFIL_ADMINISTRADOR,
            'status' => 'ativo',
            'deve_trocar_senha' => true,
        ]);

        $this->command->info('Primeiro administrador criado.');
        $this->command->warn("E-mail: {$email}");
        $this->command->warn("Senha padrão (troca obrigatória no primeiro acesso): {$senhaPadrao}");
    }
}
