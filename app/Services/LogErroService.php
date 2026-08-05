<?php

namespace App\Services;

use App\Models\LogErro;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Serviço de log de erros do HUB (FSD seção 19).
 *
 * Grava erros na tabela `logs_erros`. Quando o banco de dados estiver
 * indisponível (ou a gravação falhar), a contingência grava o erro em
 * arquivo (log nativo do Laravel/Monolog em `storage/logs/`), que fica
 * fora da pasta pública. Nunca lança exceção: o log nunca interrompe o
 * fluxo da aplicação.
 */
class LogErroService
{
    public function __construct(protected LogErro $logErro)
    {
    }

    /**
     * Registra uma exceção capturada pelo tratamento de erros, extraindo
     * arquivo, linha e URL da requisição atual quando disponíveis.
     */
    public function registrarExcecao(Throwable $erro, string $nivel = 'error'): void
    {
        $this->registrar(
            $nivel,
            $erro->getMessage(),
            $erro->getFile(),
            $erro->getLine(),
            request()?->fullUrl(),
            Auth::check() ? Auth::id() : null
        );
    }

    /**
     * Registra um erro. A gravação em banco é tentada primeiro; em caso de
     * falha (banco indisponível), o erro é gravado em arquivo.
     */
    public function registrar(
        string $nivel,
        string $mensagem,
        ?string $arquivo = null,
        ?int $linha = null,
        ?string $url = null,
        ?int $usuarioId = null
    ): void {
        if (! config('config.logs.registrar_erros_em_banco', true)) {
            return;
        }

        try {
            $this->logErro->create([
                'nivel' => Str::lower($nivel),
                'mensagem' => Str::limit($mensagem, 4000),
                'arquivo' => $arquivo ? Str::limit($arquivo, 250) : null,
                'linha' => $linha,
                'url' => $url ? Str::limit($url, 250) : null,
                'usuario_id' => $usuarioId,
            ]);
        } catch (Throwable $erro) {
            $this->gravarEmArquivo($nivel, $mensagem, $arquivo, $linha, $url, $usuarioId, $erro);
        }
    }

    /**
     * Contingência: grava o erro no log nativo do Laravel (storage/logs/).
     */
    protected function gravarEmArquivo(
        string $nivel,
        string $mensagem,
        ?string $arquivo,
        ?int $linha,
        ?string $url,
        ?int $usuarioId,
        Throwable $erro
    ): void {
        if (! config('config.logs.registrar_erros_em_arquivo', true)) {
            return;
        }

        $metodo = match (Str::lower($nivel)) {
            'warning' => 'warning',
            'critical' => 'critical',
            'info' => 'info',
            default => 'error',
        };

        try {
            Log::channel('daily')->{$metodo}(
                $mensagem,
                [
                    'arquivo' => $arquivo,
                    'linha' => $linha,
                    'url' => $url,
                    'usuario_id' => $usuarioId,
                    'erro_banco' => $erro->getMessage(),
                ]
            );
        } catch (Throwable) {
            // O log nunca pode interromper a aplicação.
        }
    }
}
