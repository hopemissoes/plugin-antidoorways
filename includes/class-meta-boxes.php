<?php
/**
 * Meta Boxes para o Custom Post Type
 *
 * @package Hapvida_Banco_Antidoorway
 */

class HBD_Meta_Boxes {

    /**
     * Construtor
     */
    public function __construct() {
        add_action('add_meta_boxes', [$this, 'add_meta_boxes']);
        add_action('save_post_banco_cidade', [$this, 'save_meta_boxes'], 10, 2);
    }

    /**
     * Adicionar Meta Boxes
     */
    public function add_meta_boxes() {
        add_meta_box(
            'hbd_dados_principais',
            'Dados da Cidade - Hapvida',
            [$this, 'render_dados_principais'],
            'banco_cidade',
            'normal',
            'high'
        );

        add_meta_box(
            'hbd_validacao_sidebar',
            'Validação Anti-Doorway',
            [$this, 'render_validacao_sidebar'],
            'banco_cidade',
            'side',
            'high'
        );
    }

    /**
     * Renderizar meta box principal com abas
     */
    public function render_dados_principais($post) {
        wp_nonce_field('hbd_save_meta', 'hbd_nonce');
        include HBD_PLUGIN_DIR . 'admin/views/meta-box-principal.php';
    }

    /**
     * Renderizar sidebar de validação
     */
    public function render_validacao_sidebar($post) {
        $validacao = new HBD_Validacao();
        $score = get_post_meta($post->ID, 'hbd_validacao_score_total', true);
        $aprovado = get_post_meta($post->ID, 'hbd_validacao_aprovado', true);
        $data_validacao = get_post_meta($post->ID, 'hbd_validacao_data', true);

        include HBD_PLUGIN_DIR . 'admin/views/meta-box-validacao.php';
    }

    /**
     * Salvar Meta Boxes
     */
    public function save_meta_boxes($post_id, $post) {
        // Verificar nonce
        if (!isset($_POST['hbd_nonce']) || !wp_verify_nonce($_POST['hbd_nonce'], 'hbd_save_meta')) {
            return;
        }

        // Verificar autosave
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        // Verificar permissões
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        // Salvar campos simples
        $this->save_simple_fields($post_id);

        // Salvar campos repeater
        $this->save_repeater_fields($post_id);

        // Executar validação
        if (isset($_POST['hbd_executar_validacao'])) {
            $validacao = new HBD_Validacao();
            $validacao->gerar_relatorio($post_id);
        }

        // Atualizar data de última modificação
        update_post_meta($post_id, 'hbd_ultima_atualizacao', current_time('Y-m-d'));
    }

    /**
     * Salvar campos simples
     */
    private function save_simple_fields($post_id) {
        $simple_fields = [
            // Informações Básicas
            'hbd_cidade' => 'text',
            'hbd_estado' => 'text',
            'hbd_slug_artigo' => 'text',
            'hbd_url_artigo' => 'url',
            'hbd_status_artigo' => 'text',
            'hbd_data_publicacao' => 'text',
            'hbd_data_pesquisa' => 'text',

            // Classificação
            'hbd_tipo_cidade' => 'text',
            'hbd_tipo_rede' => 'text',
            'hbd_hapvida_desde' => 'number',

            // Demografia
            'hbd_populacao_total' => 'number',
            'hbd_populacao_fonte' => 'text',
            'hbd_populacao_metro' => 'number',
            'hbd_idh' => 'float',
            'hbd_idh_fonte' => 'text',
            'hbd_pib_per_capita' => 'float',
            'hbd_pib_fonte' => 'text',
            'hbd_leitos_por_10k' => 'float',
            'hbd_leitos_fonte' => 'text',
            'hbd_total_estabelecimentos' => 'number',
            'hbd_beneficiarios_estimados' => 'number',
            'hbd_beneficiarios_fonte' => 'text',
            'hbd_participacao_mercado' => 'float',
            'hbd_investimento_recente_valor' => 'float',
            'hbd_investimento_recente_ano' => 'number',
            'hbd_investimento_recente_desc' => 'textarea',

            // Parágrafo de Abertura
            'hbd_paragrafo_abertura' => 'textarea',
        ];

        foreach ($simple_fields as $field => $type) {
            if (isset($_POST[$field])) {
                $value = $this->sanitize_field($_POST[$field], $type);
                update_post_meta($post_id, $field, $value);
            }
        }

        // Calcular dados do parágrafo
        if (isset($_POST['hbd_paragrafo_abertura'])) {
            $this->calcular_dados_paragrafo($post_id, $_POST['hbd_paragrafo_abertura']);
        }
    }

    /**
     * Salvar campos repeater
     */
    private function save_repeater_fields($post_id) {
        // Diferenciais
        if (isset($_POST['hbd_diferenciais'])) {
            $diferenciais = [];
            foreach ($_POST['hbd_diferenciais'] as $index => $diferencial) {
                $diferenciais[] = [
                    'titulo' => sanitize_text_field($diferencial['titulo'] ?? ''),
                    'categoria' => sanitize_text_field($diferencial['categoria'] ?? ''),
                    'descricao_curta' => sanitize_textarea_field($diferencial['descricao_curta'] ?? ''),
                    'descricao_longa' => sanitize_textarea_field($diferencial['descricao_longa'] ?? ''),
                    'dado_quantitativo' => sanitize_text_field($diferencial['dado_quantitativo'] ?? ''),
                    'comparacao_cidades' => sanitize_textarea_field($diferencial['comparacao_cidades'] ?? ''),
                    'fonte_primaria' => sanitize_text_field($diferencial['fonte_primaria'] ?? ''),
                    'fonte_secundaria' => sanitize_text_field($diferencial['fonte_secundaria'] ?? ''),
                    'data_fonte' => sanitize_text_field($diferencial['data_fonte'] ?? ''),
                    'relevancia_usuario' => sanitize_textarea_field($diferencial['relevancia_usuario'] ?? ''),
                    'impacto_score' => intval($diferencial['impacto_score'] ?? 5),
                    'hash_conteudo' => md5($diferencial['descricao_longa'] ?? '')
                ];
            }
            update_post_meta($post_id, 'hbd_diferenciais', $diferenciais);
        }

        // Unidades
        if (isset($_POST['hbd_unidades'])) {
            $unidades = [];
            foreach ($_POST['hbd_unidades'] as $index => $unidade) {
                $unidades[] = [
                    'nome_unidade' => sanitize_text_field($unidade['nome_unidade'] ?? ''),
                    'tipo_unidade' => sanitize_text_field($unidade['tipo_unidade'] ?? ''),
                    'subtipo' => sanitize_text_field($unidade['subtipo'] ?? ''),
                    'logradouro' => sanitize_text_field($unidade['logradouro'] ?? ''),
                    'numero' => sanitize_text_field($unidade['numero'] ?? ''),
                    'complemento' => sanitize_text_field($unidade['complemento'] ?? ''),
                    'bairro' => sanitize_text_field($unidade['bairro'] ?? ''),
                    'cep' => sanitize_text_field($unidade['cep'] ?? ''),
                    'telefone' => sanitize_text_field($unidade['telefone'] ?? ''),
                    'whatsapp' => sanitize_text_field($unidade['whatsapp'] ?? ''),
                    'atende_24h' => isset($unidade['atende_24h']),
                    'tem_ps' => isset($unidade['tem_ps']),
                    'tem_uti' => isset($unidade['tem_uti']),
                    'tem_maternidade' => isset($unidade['tem_maternidade']),
                    'tem_centro_cirurgico' => isset($unidade['tem_centro_cirurgico']),
                    'especialidades' => isset($unidade['especialidades']) ? $unidade['especialidades'] : [],
                    'acreditacoes' => sanitize_text_field($unidade['acreditacoes'] ?? ''),
                    'ano_inauguracao' => intval($unidade['ano_inauguracao'] ?? 0),
                    'capacidade_leitos' => intval($unidade['capacidade_leitos'] ?? 0),
                    'diferencial_exclusivo' => sanitize_textarea_field($unidade['diferencial_exclusivo'] ?? ''),
                    'latitude' => floatval($unidade['latitude'] ?? 0),
                    'longitude' => floatval($unidade['longitude'] ?? 0),
                    'regiao_cidade' => sanitize_text_field($unidade['regiao_cidade'] ?? ''),
                    'endereco_validado' => isset($unidade['endereco_validado']),
                    'data_validacao' => sanitize_text_field($unidade['data_validacao'] ?? ''),
                    'fonte_dados' => sanitize_text_field($unidade['fonte_dados'] ?? '')
                ];
            }
            update_post_meta($post_id, 'hbd_unidades', $unidades);
        }

        // FAQ
        if (isset($_POST['hbd_faq'])) {
            $faq = [];
            foreach ($_POST['hbd_faq'] as $index => $item) {
                $pergunta = $item['pergunta'] ?? '';
                $resposta = $item['resposta'] ?? '';

                $faq[] = [
                    'pergunta' => sanitize_textarea_field($pergunta),
                    'pergunta_normalizada' => $this->normalizar_pergunta($pergunta),
                    'resposta' => sanitize_textarea_field($resposta),
                    'resposta_curta' => mb_substr(sanitize_text_field($resposta), 0, 500),
                    'categoria' => sanitize_text_field($item['categoria'] ?? ''),
                    'especificidade' => sanitize_text_field($item['especificidade'] ?? ''),
                    'menciona_dados_locais' => isset($item['menciona_dados_locais']),
                    'menciona_outras_cidades' => isset($item['menciona_outras_cidades']),
                    'ordem_exibicao' => intval($item['ordem_exibicao'] ?? $index),
                    'relevancia_score' => intval($item['relevancia_score'] ?? 5),
                    'hash_pergunta' => md5($pergunta),
                    'hash_resposta' => md5($resposta)
                ];
            }
            update_post_meta($post_id, 'hbd_faq', $faq);
        }

        // Links Internos
        if (isset($_POST['hbd_links_internos'])) {
            $links = [];
            foreach ($_POST['hbd_links_internos'] as $index => $link) {
                $links[] = [
                    'cidade_destino_id' => intval($link['cidade_destino_id'] ?? 0),
                    'cidade_destino_nome' => sanitize_text_field($link['cidade_destino_nome'] ?? ''),
                    'tipo_link' => sanitize_text_field($link['tipo_link'] ?? ''),
                    'anchor_text' => sanitize_text_field($link['anchor_text'] ?? ''),
                    'contexto_paragrafo' => sanitize_textarea_field($link['contexto_paragrafo'] ?? ''),
                    'secao_h2' => sanitize_text_field($link['secao_h2'] ?? ''),
                    'secao_h3' => sanitize_text_field($link['secao_h3'] ?? ''),
                    'relevancia_score' => intval($link['relevancia_score'] ?? 5),
                    'data_criacao' => sanitize_text_field($link['data_criacao'] ?? current_time('Y-m-d'))
                ];
            }
            update_post_meta($post_id, 'hbd_links_internos', $links);
        }

        // Links Externos
        if (isset($_POST['hbd_links_externos'])) {
            $links = [];
            foreach ($_POST['hbd_links_externos'] as $index => $link) {
                $url = esc_url_raw($link['url'] ?? '');
                $links[] = [
                    'url' => $url,
                    'url_hash' => md5($url),
                    'dominio' => parse_url($url, PHP_URL_HOST),
                    'tipo_fonte' => sanitize_text_field($link['tipo_fonte'] ?? ''),
                    'confiabilidade' => sanitize_text_field($link['confiabilidade'] ?? ''),
                    'usado_para' => sanitize_textarea_field($link['usado_para'] ?? ''),
                    'citacao_no_texto' => sanitize_textarea_field($link['citacao_no_texto'] ?? ''),
                    'data_acesso' => sanitize_text_field($link['data_acesso'] ?? current_time('Y-m-d')),
                    'link_ativo' => isset($link['link_ativo']),
                    'ultima_verificacao' => sanitize_text_field($link['ultima_verificacao'] ?? '')
                ];
            }
            update_post_meta($post_id, 'hbd_links_externos', $links);
        }

        // Concorrentes
        if (isset($_POST['hbd_concorrentes'])) {
            $concorrentes = [];
            foreach ($_POST['hbd_concorrentes'] as $index => $concorrente) {
                $concorrentes[] = [
                    'nome_operadora' => sanitize_text_field($concorrente['nome_operadora'] ?? ''),
                    'tipo_operadora' => sanitize_text_field($concorrente['tipo_operadora'] ?? ''),
                    'tipo_rede' => sanitize_text_field($concorrente['tipo_rede'] ?? ''),
                    'diferencial_principal' => sanitize_textarea_field($concorrente['diferencial_principal'] ?? ''),
                    'publico_alvo' => sanitize_text_field($concorrente['publico_alvo'] ?? ''),
                    'faixa_preco' => sanitize_text_field($concorrente['faixa_preco'] ?? ''),
                    'participacao_mercado' => floatval($concorrente['participacao_mercado'] ?? 0),
                    'quando_escolher_concorrente' => sanitize_textarea_field($concorrente['quando_escolher_concorrente'] ?? ''),
                    'quando_escolher_hapvida' => sanitize_textarea_field($concorrente['quando_escolher_hapvida'] ?? '')
                ];
            }
            update_post_meta($post_id, 'hbd_concorrentes', $concorrentes);
        }

        // Preços
        if (isset($_POST['hbd_precos'])) {
            $precos = [];
            foreach ($_POST['hbd_precos'] as $index => $preco) {
                $precos[] = [
                    'data_referencia' => sanitize_text_field($preco['data_referencia'] ?? ''),
                    'data_coleta' => sanitize_text_field($preco['data_coleta'] ?? current_time('Y-m-d')),
                    'valido_ate' => sanitize_text_field($preco['valido_ate'] ?? ''),
                    'tipo_plano' => sanitize_text_field($preco['tipo_plano'] ?? ''),
                    'tipo_coparticipacao' => sanitize_text_field($preco['tipo_coparticipacao'] ?? ''),
                    'idade_min' => intval($preco['idade_min'] ?? 0),
                    'idade_max' => intval($preco['idade_max'] ?? 0),
                    'valor_mensalidade' => floatval($preco['valor_mensalidade'] ?? 0),
                    'copart_consulta_eletiva' => floatval($preco['copart_consulta_eletiva'] ?? 0),
                    'copart_consulta_urgencia' => floatval($preco['copart_consulta_urgencia'] ?? 0),
                    'copart_exame_simples' => floatval($preco['copart_exame_simples'] ?? 0),
                    'copart_exame_complexo' => floatval($preco['copart_exame_complexo'] ?? 0),
                    'copart_terapia_neuro' => floatval($preco['copart_terapia_neuro'] ?? 0),
                    'copart_terapia_outras' => floatval($preco['copart_terapia_outras'] ?? 0),
                    'fonte_preco' => sanitize_text_field($preco['fonte_preco'] ?? ''),
                    'url_fonte' => esc_url_raw($preco['url_fonte'] ?? ''),
                    'preco_regional' => isset($preco['preco_regional']),
                    'diferenca_vs_nacional' => floatval($preco['diferenca_vs_nacional'] ?? 0)
                ];
            }
            update_post_meta($post_id, 'hbd_precos', $precos);
        }
    }

    /**
     * Sanitizar campo baseado no tipo
     */
    private function sanitize_field($value, $type) {
        switch ($type) {
            case 'text':
                return sanitize_text_field($value);
            case 'textarea':
                return sanitize_textarea_field($value);
            case 'url':
                return esc_url_raw($value);
            case 'email':
                return sanitize_email($value);
            case 'number':
                return intval($value);
            case 'float':
                return floatval($value);
            case 'boolean':
                return (bool) $value;
            default:
                return sanitize_text_field($value);
        }
    }

    /**
     * Normalizar pergunta (remover nome de cidade)
     */
    private function normalizar_pergunta($pergunta) {
        $patterns = [
            '/\b(em|de|para|na|no)\s+[A-Z][a-z]+(\s+[A-Z][a-z]+)?\b/u',
            '/\b[A-Z][a-z]+\s+(CE|PE|SP|RJ|MG|BA|DF|GO|RS|SC|PR|AM|PA|RO|AC|RR|AP|TO|MA|PI|RN|PB|AL|SE|MT|MS|ES)\b/u',
        ];

        $texto = $pergunta;
        foreach ($patterns as $pattern) {
            $texto = preg_replace($pattern, '[CIDADE]', $texto);
        }

        return $texto;
    }

    /**
     * Calcular dados do parágrafo
     */
    private function calcular_dados_paragrafo($post_id, $paragrafo) {
        // Contar palavras
        $palavras = str_word_count(strip_tags($paragrafo));
        update_post_meta($post_id, 'hbd_paragrafo_palavras', $palavras);

        // Contar dados quantitativos (números)
        preg_match_all('/\d+([.,]\d+)?/', $paragrafo, $matches);
        $dados_count = count($matches[0]);
        update_post_meta($post_id, 'hbd_paragrafo_dados_count', $dados_count);

        // Contar menções a outras cidades (palavras capitalizadas seguidas de UF)
        preg_match_all('/\b[A-Z][a-z]+\s+(CE|PE|SP|RJ|MG|BA|DF|GO|RS|SC|PR|AM|PA|RO|AC|RR|AP|TO|MA|PI|RN|PB|AL|SE|MT|MS|ES)\b/', $paragrafo, $cidades);
        update_post_meta($post_id, 'hbd_paragrafo_mencoes_cidades', count($cidades[0]));

        // Hash completo
        update_post_meta($post_id, 'hbd_paragrafo_hash', md5($paragrafo));

        // Hash da estrutura (sem números)
        $estrutura = preg_replace('/\d+([.,]\d+)?/', '[NUM]', $paragrafo);
        update_post_meta($post_id, 'hbd_paragrafo_hash_estrutura', md5($estrutura));
    }
}
