# Inventário de insumos do projeto

**Sistema:** HUB de Aplicativos
**Data do inventário:** 05/08/2026

| Arquivo | O que é | Usado pelo sistema em execução? | Onde será usado | Observações |
|---|---|---|---|---|
| `FSD.md` | Especificação funcional e técnica consolidada do HUB (versão 1.0) | Não | Documentação | Fonte da verdade para a IA codificadora. É o único documento funcional/técnico necessário para implementação (junto com `DESIGN.md`). Prevalece sobre `PRD.md` e `DECISOES_TECNICAS.md` em caso de conflito. |
| `DESIGN.md` | Design system "Cinematic Noir": tema escuro, paleta, tipografia (Archivo Narrow + Inter), elevação, componentes e layout | Não | Documentação / referência visual para todas as telas | Fonte da verdade de cores e estilo. Fundo base definido em `#141414` (seção de texto). Token `background` foi ajustado nesta validação para ficar coerente. |
| `PRD.md` | Requisitos de produto (histórico, usado como insumo na criação do FSD) | Não | Documentação / contexto | Superado pelo FSD. Não usar como fonte de implementação: alguns itens foram alterados no FSD (ex.: importação apenas de aplicativos, fora de escopo). |
| `DECISOES_TECNICAS.md` | Decisões técnicas históricas (stack, ambientes, arquitetura) | Não | Documentação / contexto | Superado pelo FSD onde houver conflito (ex.: log de segurança, armazenamento público de imagens). Versões fixadas no FSD: Laravel 11.x + PHP 8.2+. |
| `logo.png` | Logo do HUB (512x320, PNG com transparência) | Sim | Cabeçalho de todas as telas autenticadas; valor padrão da configuração global `logo` | Deverá ser copiado para a pasta pública/assets do projeto durante a construção (ex.: `public/img/logo.png`) e usado como logo padrão da instalação. Confirmado pelo usuário. |

## Observações

- A pasta `docs/` é de documentação e apoio e **não** deve ser tratada como pasta pública do sistema.
- O único arquivo de `docs/` usado pelo sistema em execução é o `logo.png`, que deverá ser copiado para a área de assets definida pela stack/arquitetura do FSD durante a construção (não foi escolhida pasta de assets nesta etapa).
- `FSD.md` prevalece sobre `PRD.md` e `DECISOES_TECNICAS.md` sempre que houver divergência; esses dois últimos são mantidos apenas como histórico/contexto.
- Ajustes aplicados na validação da especificação: versões Laravel 11.x + PHP 8.2+; escopo do `.env` (só valores não sensíveis); descrição em Markdown leve; bloqueio de login de 15 minutos; senha mínima de 8 caracteres; ranking sem limite de top 10; complemento de relato pelo usuário enquanto "Aberto"; fundo base `#141414` no DESIGN; dados do primeiro administrador (`admin@hub.local`); logo padrão do cabeçalho.
