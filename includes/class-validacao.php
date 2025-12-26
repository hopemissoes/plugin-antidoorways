<?php
/**
 * Sistema de Validação Anti-Doorway
 *
 * @package Hapvida_Banco_Antidoorway
 */

class HBD_Validacao {

    /**
     * Calcular score de unicidade de uma cidade
     *
     * @param int $cidade_id ID do post
     * @return int Score de 0-100
     */
    public function calcular_score_unicidade($cidade_id) {
        $score = 0;

        // Demografia com fonte (20 pontos)
        if ($this->tem_demografia_completa($cidade_id)) {
            $score += 20;
        }

        // Mínimo 5 unidades com endereço (15 pontos)
        if ($this->tem_minimo_unidades($cidade_id, 5)) {
            $score += 15;
        }

        // Mínimo 3 diferenciais únicos (25 pontos)
        if ($this->tem_minimo_diferenciais($cidade_id, 3)) {
            $score += 25;
        }

        // Parágrafo com 5+ dados (15 pontos)
        if ($this->paragrafo_tem_dados($cidade_id, 5)) {
            $score += 15;
        }

        // FAQ específico (15 pontos)
        if ($this->tem_faq_especifico($cidade_id, 10)) {
            $score += 15;
        }

        // Baixa similaridade com outras (10 pontos)
        if ($this->similaridade_aceitavel($cidade_id, 50)) {
            $score += 10;
        }

        // Salvar score
        update_post_meta($cidade_id, 'hbd_validacao_score_total', $score);
        update_post_meta($cidade_id, 'hbd_validacao_aprovado', $score >= 80);

        return $score;
    }

    /**
     * Verificar se tem demografia completa
     *
     * @param int $cidade_id
     * @return bool
     */
    private function tem_demografia_completa($cidade_id) {
        $populacao = get_post_meta($cidade_id, 'hbd_populacao_total', true);
        $populacao_fonte = get_post_meta($cidade_id, 'hbd_populacao_fonte', true);
        $idh = get_post_meta($cidade_id, 'hbd_idh', true);

        return !empty($populacao) && !empty($populacao_fonte) && !empty($idh);
    }

    /**
     * Verificar se tem número mínimo de unidades
     *
     * @param int $cidade_id
     * @param int $minimo
     * @return bool
     */
    private function tem_minimo_unidades($cidade_id, $minimo) {
        $unidades = get_post_meta($cidade_id, 'hbd_unidades', true);

        if (!is_array($unidades)) {
            return false;
        }

        // Contar unidades com endereço completo
        $count = 0;
        foreach ($unidades as $unidade) {
            if (!empty($unidade['logradouro']) && !empty($unidade['bairro'])) {
                $count++;
            }
        }

        return $count >= $minimo;
    }

    /**
     * Verificar se tem número mínimo de diferenciais únicos
     *
     * @param int $cidade_id
     * @param int $minimo
     * @return bool
     */
    private function tem_minimo_diferenciais($cidade_id, $minimo) {
        $diferenciais = get_post_meta($cidade_id, 'hbd_diferenciais', true);

        if (!is_array($diferenciais)) {
            return false;
        }

        return count($diferenciais) >= $minimo;
    }

    /**
     * Verificar se parágrafo tem dados quantitativos
     *
     * @param int $cidade_id
     * @param int $minimo
     * @return bool
     */
    private function paragrafo_tem_dados($cidade_id, $minimo) {
        $paragrafo = get_post_meta($cidade_id, 'hbd_paragrafo_abertura', true);

        if (empty($paragrafo)) {
            return false;
        }

        // Contar números no parágrafo (dados quantitativos)
        preg_match_all('/\d+([.,]\d+)?/', $paragrafo, $matches);
        $count = count($matches[0]);

        // Salvar contagem
        update_post_meta($cidade_id, 'hbd_paragrafo_dados_count', $count);

        return $count >= $minimo;
    }

    /**
     * Verificar se tem FAQ específico
     *
     * @param int $cidade_id
     * @param int $minimo
     * @return bool
     */
    private function tem_faq_especifico($cidade_id, $minimo) {
        $faq = get_post_meta($cidade_id, 'hbd_faq', true);

        if (!is_array($faq)) {
            return false;
        }

        return count($faq) >= $minimo;
    }

    /**
     * Verificar se similaridade com outras cidades é aceitável
     *
     * @param int $cidade_id
     * @param float $max_similaridade Percentual máximo
     * @return bool
     */
    private function similaridade_aceitavel($cidade_id, $max_similaridade) {
        $max_similar = $this->encontrar_cidade_mais_similar($cidade_id);

        if ($max_similar === false) {
            return true;
        }

        return $max_similar['similaridade'] < $max_similaridade;
    }

    /**
     * Calcular similaridade entre dois textos
     *
     * @param string $texto1
     * @param string $texto2
     * @return float Percentual de similaridade (0-100)
     */
    public function calcular_similaridade($texto1, $texto2) {
        // Normalizar textos
        $texto1 = $this->normalizar_texto($texto1);
        $texto2 = $this->normalizar_texto($texto2);

        // Usar similar_text para calcular similaridade
        similar_text($texto1, $texto2, $percent);

        return round($percent, 2);
    }

    /**
     * Normalizar texto para comparação
     *
     * @param string $texto
     * @return string
     */
    private function normalizar_texto($texto) {
        // Converter para minúsculas
        $texto = mb_strtolower($texto, 'UTF-8');

        // Remover acentos
        $texto = remove_accents($texto);

        // Remover pontuação
        $texto = preg_replace('/[^\w\s]/', '', $texto);

        // Remover espaços extras
        $texto = preg_replace('/\s+/', ' ', $texto);

        return trim($texto);
    }

    /**
     * Encontrar cidade mais similar
     *
     * @param int $cidade_id
     * @return array|false Array com cidade_id e similaridade, ou false
     */
    public function encontrar_cidade_mais_similar($cidade_id) {
        $paragrafo_atual = get_post_meta($cidade_id, 'hbd_paragrafo_abertura', true);

        if (empty($paragrafo_atual)) {
            return false;
        }

        $args = [
            'post_type' => 'banco_cidade',
            'posts_per_page' => -1,
            'post__not_in' => [$cidade_id],
            'post_status' => 'any'
        ];

        $cidades = get_posts($args);
        $max_similaridade = 0;
        $cidade_similar = null;

        foreach ($cidades as $cidade) {
            $paragrafo_comparar = get_post_meta($cidade->ID, 'hbd_paragrafo_abertura', true);

            if (empty($paragrafo_comparar)) {
                continue;
            }

            $similaridade = $this->calcular_similaridade($paragrafo_atual, $paragrafo_comparar);

            if ($similaridade > $max_similaridade) {
                $max_similaridade = $similaridade;
                $cidade_similar = $cidade->ID;
            }
        }

        if ($cidade_similar) {
            // Salvar dados da validação
            update_post_meta($cidade_id, 'hbd_validacao_max_similaridade', $max_similaridade);
            update_post_meta($cidade_id, 'hbd_validacao_cidade_similar_id', $cidade_similar);

            return [
                'cidade_id' => $cidade_similar,
                'cidade_nome' => get_post_meta($cidade_similar, 'hbd_cidade', true),
                'similaridade' => $max_similaridade
            ];
        }

        return false;
    }

    /**
     * Detectar diferenciais duplicados
     *
     * @param int $cidade_id
     * @return array Lista de duplicatas encontradas
     */
    public function detectar_diferenciais_duplicados($cidade_id) {
        $diferenciais_atuais = get_post_meta($cidade_id, 'hbd_diferenciais', true);

        if (!is_array($diferenciais_atuais)) {
            return [];
        }

        $duplicatas = [];

        // Buscar outras cidades
        $args = [
            'post_type' => 'banco_cidade',
            'posts_per_page' => -1,
            'post__not_in' => [$cidade_id],
            'post_status' => 'any'
        ];

        $cidades = get_posts($args);

        foreach ($diferenciais_atuais as $index => $diferencial) {
            $hash_atual = md5($this->normalizar_texto($diferencial['descricao_longa'] ?? ''));

            foreach ($cidades as $cidade) {
                $diferenciais_comparar = get_post_meta($cidade->ID, 'hbd_diferenciais', true);

                if (!is_array($diferenciais_comparar)) {
                    continue;
                }

                foreach ($diferenciais_comparar as $dif_comparar) {
                    $hash_comparar = md5($this->normalizar_texto($dif_comparar['descricao_longa'] ?? ''));

                    if ($hash_atual === $hash_comparar) {
                        $duplicatas[] = [
                            'diferencial_index' => $index,
                            'diferencial_titulo' => $diferencial['titulo'] ?? '',
                            'cidade_duplicada_id' => $cidade->ID,
                            'cidade_duplicada_nome' => get_post_meta($cidade->ID, 'hbd_cidade', true)
                        ];
                    }
                }
            }
        }

        return $duplicatas;
    }

    /**
     * Detectar FAQ genérico
     *
     * @param int $cidade_id
     * @return array Lista de perguntas genéricas
     */
    public function detectar_faq_generico($cidade_id) {
        $faq_atuais = get_post_meta($cidade_id, 'hbd_faq', true);

        if (!is_array($faq_atuais)) {
            return [];
        }

        $genericos = [];

        // Buscar outras cidades
        $args = [
            'post_type' => 'banco_cidade',
            'posts_per_page' => -1,
            'post_status' => 'any'
        ];

        $todas_cidades = get_posts($args);

        foreach ($faq_atuais as $index => $pergunta) {
            $pergunta_normalizada = $this->normalizar_pergunta($pergunta['pergunta'] ?? '');
            $hash_pergunta = md5($pergunta_normalizada);
            $count_duplicatas = 0;
            $cidades_com_duplicata = [];

            foreach ($todas_cidades as $cidade) {
                if ($cidade->ID === $cidade_id) {
                    continue;
                }

                $faq_comparar = get_post_meta($cidade->ID, 'hbd_faq', true);

                if (!is_array($faq_comparar)) {
                    continue;
                }

                foreach ($faq_comparar as $pergunta_comparar) {
                    $normalizada_comparar = $this->normalizar_pergunta($pergunta_comparar['pergunta'] ?? '');
                    $hash_comparar = md5($normalizada_comparar);

                    if ($hash_pergunta === $hash_comparar) {
                        $count_duplicatas++;
                        $cidades_com_duplicata[] = get_post_meta($cidade->ID, 'hbd_cidade', true);
                        break;
                    }
                }
            }

            // Se aparece em 3+ cidades, é genérico
            if ($count_duplicatas >= 2) {
                $genericos[] = [
                    'pergunta_index' => $index,
                    'pergunta' => $pergunta['pergunta'] ?? '',
                    'count_duplicatas' => $count_duplicatas + 1,
                    'cidades' => $cidades_com_duplicata
                ];
            }
        }

        return $genericos;
    }

    /**
     * Normalizar pergunta (remover nome de cidade)
     *
     * @param string $pergunta
     * @return string
     */
    private function normalizar_pergunta($pergunta) {
        // Remover padrões comuns de nomes de cidades
        $patterns = [
            '/\b(em|de|para|na|no)\s+[A-Z][a-z]+(\s+[A-Z][a-z]+)?\b/u',
            '/\b[A-Z][a-z]+\s+(CE|PE|SP|RJ|MG|BA|DF|GO|RS|SC|PR|AM|PA|RO|AC|RR|AP|TO|MA|PI|RN|PB|AL|SE|MT|MS|ES)\b/u',
        ];

        $texto = $pergunta;
        foreach ($patterns as $pattern) {
            $texto = preg_replace($pattern, '', $texto);
        }

        return $this->normalizar_texto($texto);
    }

    /**
     * Executar checklist de validação
     *
     * @param int $cidade_id
     * @return array Checklist com resultados
     */
    public function executar_checklist($cidade_id) {
        $checklist = [
            'tem_demografia' => $this->tem_demografia_completa($cidade_id),
            'tem_5_unidades' => $this->tem_minimo_unidades($cidade_id, 5),
            'tem_3_diferenciais' => $this->tem_minimo_diferenciais($cidade_id, 3),
            'paragrafo_5_dados' => $this->paragrafo_tem_dados($cidade_id, 5),
            'faq_caracteristicas' => $this->tem_faq_especifico($cidade_id, 10),
            'identificou_rede' => !empty(get_post_meta($cidade_id, 'hbd_tipo_rede', true)),
            'sabe_desde_quando' => !empty(get_post_meta($cidade_id, 'hbd_hapvida_desde', true)),
            'comparou_cidade' => $this->tem_comparacoes($cidade_id),
            'teste_troca_falha' => $this->similaridade_aceitavel($cidade_id, 50)
        ];

        // Salvar checklist individual
        foreach ($checklist as $key => $value) {
            update_post_meta($cidade_id, 'hbd_validacao_' . $key, $value);
        }

        // Contar aprovados
        $aprovados = count(array_filter($checklist));
        update_post_meta($cidade_id, 'hbd_validacao_itens_aprovados', $aprovados);
        update_post_meta($cidade_id, 'hbd_validacao_itens_totais', count($checklist));

        return $checklist;
    }

    /**
     * Verificar se tem comparações com outras cidades
     *
     * @param int $cidade_id
     * @return bool
     */
    private function tem_comparacoes($cidade_id) {
        $links_internos = get_post_meta($cidade_id, 'hbd_links_internos', true);

        if (!is_array($links_internos)) {
            return false;
        }

        foreach ($links_internos as $link) {
            if (isset($link['tipo_link']) && $link['tipo_link'] === 'comparacao') {
                return true;
            }
        }

        return false;
    }

    /**
     * Gerar relatório completo de validação
     *
     * @param int $cidade_id
     * @return array Relatório completo
     */
    public function gerar_relatorio($cidade_id) {
        $score = $this->calcular_score_unicidade($cidade_id);
        $checklist = $this->executar_checklist($cidade_id);
        $cidade_similar = $this->encontrar_cidade_mais_similar($cidade_id);
        $diferenciais_dup = $this->detectar_diferenciais_duplicados($cidade_id);
        $faq_genericos = $this->detectar_faq_generico($cidade_id);

        $alertas = [];

        // Gerar alertas
        if ($score < 80) {
            $alertas[] = [
                'tipo' => 'warning',
                'mensagem' => "Score baixo ({$score}/100). Adicione mais dados únicos."
            ];
        }

        if ($cidade_similar && $cidade_similar['similaridade'] > 50) {
            $alertas[] = [
                'tipo' => 'error',
                'mensagem' => "Alta similaridade ({$cidade_similar['similaridade']}%) com {$cidade_similar['cidade_nome']}. Possível doorway page!"
            ];
        }

        if (!empty($diferenciais_dup)) {
            $alertas[] = [
                'tipo' => 'warning',
                'mensagem' => count($diferenciais_dup) . " diferencial(is) duplicado(s) encontrado(s)."
            ];
        }

        if (!empty($faq_genericos)) {
            $alertas[] = [
                'tipo' => 'info',
                'mensagem' => count($faq_genericos) . " FAQ genérico(s) encontrado(s)."
            ];
        }

        $relatorio = [
            'score_total' => $score,
            'checklist' => $checklist,
            'cidade_similar' => $cidade_similar,
            'diferenciais_duplicados' => $diferenciais_dup,
            'faq_genericos' => $faq_genericos,
            'aprovado' => $score >= 80,
            'alertas' => $alertas,
            'data_validacao' => current_time('Y-m-d')
        ];

        // Salvar data de validação
        update_post_meta($cidade_id, 'hbd_validacao_data', current_time('Y-m-d'));

        return $relatorio;
    }

    /**
     * Comparar cidade com todas as outras
     *
     * @param int $cidade_id
     * @return array Lista de comparações
     */
    public function comparar_com_todas($cidade_id) {
        $paragrafo_atual = get_post_meta($cidade_id, 'hbd_paragrafo_abertura', true);

        if (empty($paragrafo_atual)) {
            return [];
        }

        $args = [
            'post_type' => 'banco_cidade',
            'posts_per_page' => -1,
            'post__not_in' => [$cidade_id],
            'post_status' => 'any'
        ];

        $cidades = get_posts($args);
        $comparacoes = [];

        foreach ($cidades as $cidade) {
            $paragrafo_comparar = get_post_meta($cidade->ID, 'hbd_paragrafo_abertura', true);

            if (empty($paragrafo_comparar)) {
                continue;
            }

            $similaridade = $this->calcular_similaridade($paragrafo_atual, $paragrafo_comparar);

            $comparacoes[] = [
                'cidade_id' => $cidade->ID,
                'cidade_comparada' => get_post_meta($cidade->ID, 'hbd_cidade', true),
                'estado' => get_post_meta($cidade->ID, 'hbd_estado', true),
                'similaridade_paragrafo' => $similaridade,
                'score_medio' => $similaridade,
                'alerta' => $similaridade > 50
            ];
        }

        // Ordenar por similaridade (maior primeiro)
        usort($comparacoes, function($a, $b) {
            return $b['similaridade_paragrafo'] <=> $a['similaridade_paragrafo'];
        });

        return $comparacoes;
    }
}
