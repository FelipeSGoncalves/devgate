<?php

/**
 * Funções auxiliares de saída (escape) usadas pelas Views.
 *
 * Regra geral: todo dado que veio do usuário ou do banco deve passar por e()
 * antes de ser impresso. Campos de texto rico (editor Trumbowyg) passam por
 * sanitize_html(), que mantém só as tags de formatação permitidas.
 */

// Redireciona ou para o processamento quando o usuário não acessa o arquivo index.php
if (!defined('D3V3G4T3')) {
    die("Erro: Página não encontrada!");
}

if (!function_exists('e')) {
    /**
     * Escapa um valor para ser impresso em HTML (conteúdo ou atributo).
     *
     * @param mixed $value Valor a ser escapado
     * @return string
     */
    function e(mixed $value): string
    {
        if ($value === null || is_array($value) || is_object($value)) {
            return '';
        }
        if (is_bool($value)) {
            return $value ? '1' : '';
        }

        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    }
}

if (!function_exists('sanitize_html')) {
    /**
     * Limpa HTML vindo do editor de texto rico, mantendo apenas tags e
     * atributos de formatação seguros. Scripts, eventos (onclick etc.),
     * iframes e links "javascript:" são removidos.
     *
     * @param string|null $html HTML a ser limpo
     * @return string
     */
    function sanitize_html(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        // Tags permitidas => atributos permitidos
        $allowed = [
            'p' => [], 'br' => [], 'div' => [], 'span' => ['style'],
            'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [], 's' => [], 'del' => [],
            'ul' => [], 'ol' => [], 'li' => [], 'blockquote' => [],
            'h1' => [], 'h2' => [], 'h3' => [], 'h4' => [],
            'font' => ['color'],
            'a' => ['href', 'title', 'target'],
        ];
        // Tags removidas junto com todo o conteúdo
        $dropWithContent = ['script', 'style', 'iframe', 'object', 'embed', 'noscript', 'template', 'svg', 'math'];

        $doc = new \DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $doc->loadHTML(
            '<?xml encoding="UTF-8"><div id="__root">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $doc->getElementById('__root');
        if ($root === null) {
            return e(strip_tags($html));
        }

        $clean = function (\DOMNode $node) use (&$clean, $allowed, $dropWithContent): void {
            // Copia a lista porque ela é alterada durante o laço
            foreach (iterator_to_array($node->childNodes) as $child) {
                if ($child instanceof \DOMComment || $child instanceof \DOMProcessingInstruction) {
                    $node->removeChild($child);
                    continue;
                }
                if (!$child instanceof \DOMElement) {
                    continue;
                }

                $tag = strtolower($child->nodeName);

                if (in_array($tag, $dropWithContent, true)) {
                    $node->removeChild($child);
                    continue;
                }

                $clean($child);

                if (!array_key_exists($tag, $allowed)) {
                    // Tag não permitida: mantém só o conteúdo
                    while ($child->firstChild) {
                        $node->insertBefore($child->firstChild, $child);
                    }
                    $node->removeChild($child);
                    continue;
                }

                foreach (iterator_to_array($child->attributes) as $attr) {
                    $name = strtolower($attr->nodeName);
                    $value = trim($attr->nodeValue);
                    $keep = in_array($name, $allowed[$tag], true);

                    if ($keep && $name === 'href') {
                        $keep = (bool) preg_match('#^(https?://|mailto:|/|\#)#i', $value);
                    } elseif ($keep && $name === 'style') {
                        $keep = (bool) preg_match('/^(\s*(color|background-color)\s*:\s*[#a-z0-9(),.%\s]+;?)+\s*$/i', $value);
                    } elseif ($keep && $name === 'color') {
                        $keep = (bool) preg_match('/^[#a-z0-9]+$/i', $value);
                    } elseif ($keep && $name === 'target') {
                        $keep = $value === '_blank';
                    }

                    if (!$keep) {
                        $child->removeAttribute($attr->nodeName);
                    }
                }

                if ($tag === 'a' && $child->getAttribute('target') === '_blank') {
                    $child->setAttribute('rel', 'noopener noreferrer');
                }
            }
        };
        $clean($root);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }

        return $out;
    }
}

if (!function_exists('sanitize_rows')) {
    /**
     * Aplica sanitize_html() aos campos de texto rico de registros do banco,
     * para respostas JSON que o JavaScript coloca na página com innerHTML.
     *
     * @param array|null $rows Registros do banco
     * @param array $fields Campos de texto rico
     * @return array
     */
    function sanitize_rows(?array $rows, array $fields): array
    {
        foreach ($rows ?? [] as $i => $row) {
            foreach ($fields as $field) {
                $rows[$i][$field] = sanitize_html($row[$field] ?? null);
            }
        }

        return $rows ?? [];
    }
}

if (!function_exists('safe_url')) {
    /**
     * Escapa uma URL para uso em href/src, bloqueando esquemas perigosos
     * como "javascript:" e "data:". URLs inválidas viram "#".
     *
     * @param string|null $url URL a ser verificada
     * @return string URL já escapada para HTML
     */
    function safe_url(?string $url): string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return '';
        }
        // Aceita http(s), mailto ou caminhos relativos (sem esquema)
        if (preg_match('#^(https?://|mailto:)#i', $url) || !preg_match('#^[a-z][a-z0-9+.\-]*:#i', $url)) {
            return e($url);
        }

        return '#';
    }
}
