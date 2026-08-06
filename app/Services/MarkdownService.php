<?php

namespace App\Services;

use League\CommonMark\CommonMarkConverter;

/**
 * Serviço de renderização da descrição dos aplicativos em Markdown leve
 * (FSD seções 7 e 12).
 *
 * O HTML de entrada é escapado e links inseguros são bloqueados pelo
 * conversor, evitando injeção de conteúdo não confiável (XSS) mesmo que
 * o texto contenha marcação HTML.
 */
class MarkdownService
{
    private CommonMarkConverter $conversor;

    public function __construct()
    {
        $this->conversor = new CommonMarkConverter([
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
        ]);
    }

    /**
     * Converte o texto em Markdown leve para HTML seguro de exibição.
     */
    public function paraHtml(string $markdown): string
    {
        return $this->conversor->convert($markdown)->getContent();
    }
}
