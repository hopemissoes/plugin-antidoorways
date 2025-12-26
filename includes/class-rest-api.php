<?php
/**
 * REST API Endpoints
 *
 * @package Hapvida_Banco_Antidoorway
 */

class HBD_REST_API {

    /**
     * Namespace da API
     */
    private $namespace = 'hapvida/v1';

    /**
     * Construtor
     */
    public function __construct() {
        add_action('rest_api_init', [$this, 'register_routes']);
    }

    /**
     * Registrar rotas da API
     */
    public function register_routes() {

        // GET /wp-json/hapvida/v1/cidades
        register_rest_route($this->namespace, '/cidades', [
            'methods' => 'GET',
            'callback' => [$this, 'get_all_cidades'],
            'permission_callback' => '__return_true'
        ]);

        // GET /wp-json/hapvida/v1/cidade/{id}
        register_rest_route($this->namespace, '/cidade/(?P<id>\d+)', [
            'methods' => 'GET',
            'callback' => [$this, 'get_cidade_by_id'],
            'permission_callback' => '__return_true',
            'args' => [
                'id' => [
                    'validate_callback' => function($param) {
                        return is_numeric($param);
                    }
                ]
            ]
        ]);

        // GET /wp-json/hapvida/v1/cidade/slug/{slug}
        register_rest_route($this->namespace, '/cidade/slug/(?P<slug>[a-zA-Z0-9-]+)', [
            'methods' => 'GET',
            'callback' => [$this, 'get_cidade_by_slug'],
            'permission_callback' => '__return_true'
        ]);

        // GET /wp-json/hapvida/v1/validacao/similaridade/{id}
        register_rest_route($this->namespace, '/validacao/similaridade/(?P<id>\d+)', [
            'methods' => 'GET',
            'callback' => [$this, 'get_similaridade'],
            'permission_callback' => '__return_true',
            'args' => [
                'id' => [
                    'validate_callback' => function($param) {
                        return is_numeric($param);
                    }
                ]
            ]
        ]);

        // GET /wp-json/hapvida/v1/diferenciais/duplicados
        register_rest_route($this->namespace, '/diferenciais/duplicados', [
            'methods' => 'GET',
            'callback' => [$this, 'get_diferenciais_duplicados'],
            'permission_callback' => '__return_true'
        ]);

        // GET /wp-json/hapvida/v1/faq/genericos
        register_rest_route($this->namespace, '/faq/genericos', [
            'methods' => 'GET',
            'callback' => [$this, 'get_faq_genericos'],
            'permission_callback' => '__return_true'
        ]);

        // GET /wp-json/hapvida/v1/estatisticas
        register_rest_route($this->namespace, '/estatisticas', [
            'methods' => 'GET',
            'callback' => [$this, 'get_estatisticas'],
            'permission_callback' => '__return_true'
        ]);

        // GET /wp-json/hapvida/v1/export/cidade/{id}
        register_rest_route($this->namespace, '/export/cidade/(?P<id>\d+)', [
            'methods' => 'GET',
            'callback' => [$this, 'export_cidade_json'],
            'permission_callback' => '__return_true',
            'args' => [
                'id' => [
                    'validate_callback' => function($param) {
                        return is_numeric($param);
                    }
                ]
            ]
        ]);
    }

    /**
     * GET /cidades - Listar todas as cidades com resumo
     */
    public function get_all_cidades($request) {
        $args = [
            'post_type' => 'banco_cidade',
            'posts_per_page' => -1,
            'post_status' => 'any',
            'orderby' => 'title',
            'order' => 'ASC'
        ];

        $query = new WP_Query($args);
        $cidades = [];

        foreach ($query->posts as $post) {
            $cidades[] = [
                'id' => $post->ID,
                'cidade' => get_post_meta($post->ID, 'hbd_cidade', true),
                'estado' => get_post_meta($post->ID, 'hbd_estado', true),
                'tipo_rede' => get_post_meta($post->ID, 'hbd_tipo_rede', true),
                'status_artigo' => get_post_meta($post->ID, 'hbd_status_artigo', true),
                'url_artigo' => get_post_meta($post->ID, 'hbd_url_artigo', true),
                'score_unicidade' => intval(get_post_meta($post->ID, 'hbd_validacao_score_total', true)),
                'data_publicacao' => get_post_meta($post->ID, 'hbd_data_publicacao', true),
                'diferenciais_count' => count(get_post_meta($post->ID, 'hbd_diferenciais', true) ?: []),
                'unidades_count' => count(get_post_meta($post->ID, 'hbd_unidades', true) ?: []),
                'faq_count' => count(get_post_meta($post->ID, 'hbd_faq', true) ?: [])
            ];
        }

        wp_reset_postdata();

        return new WP_REST_Response([
            'total' => count($cidades),
            'cidades' => $cidades
        ], 200);
    }

    /**
     * GET /cidade/{id} - Detalhes completos de uma cidade
     */
    public function get_cidade_by_id($request) {
        $cidade_id = $request['id'];
        $post = get_post($cidade_id);

        if (!$post || $post->post_type !== 'banco_cidade') {
            return new WP_Error('cidade_not_found', 'Cidade não encontrada', ['status' => 404]);
        }

        $data = $this->get_cidade_completa($cidade_id);

        return new WP_REST_Response($data, 200);
    }

    /**
     * GET /cidade/slug/{slug} - Buscar por slug
     */
    public function get_cidade_by_slug($request) {
        $slug = $request['slug'];

        $args = [
            'post_type' => 'banco_cidade',
            'posts_per_page' => 1,
            'meta_query' => [
                [
                    'key' => 'hbd_slug_artigo',
                    'value' => $slug,
                    'compare' => '='
                ]
            ]
        ];

        $query = new WP_Query($args);

        if (!$query->have_posts()) {
            return new WP_Error('cidade_not_found', 'Cidade não encontrada', ['status' => 404]);
        }

        $post = $query->posts[0];
        $data = $this->get_cidade_completa($post->ID);

        wp_reset_postdata();

        return new WP_REST_Response($data, 200);
    }

    /**
     * GET /validacao/similaridade/{id} - Comparar uma cidade com todas as outras
     */
    public function get_similaridade($request) {
        $cidade_id = $request['id'];
        $post = get_post($cidade_id);

        if (!$post || $post->post_type !== 'banco_cidade') {
            return new WP_Error('cidade_not_found', 'Cidade não encontrada', ['status' => 404]);
        }

        $validacao = new HBD_Validacao();
        $comparacoes = $validacao->comparar_com_todas($cidade_id);

        return new WP_REST_Response([
            'cidade' => get_post_meta($cidade_id, 'hbd_cidade', true),
            'comparacoes' => $comparacoes
        ], 200);
    }

    /**
     * GET /diferenciais/duplicados - Listar diferenciais duplicados
     */
    public function get_diferenciais_duplicados($request) {
        $args = [
            'post_type' => 'banco_cidade',
            'posts_per_page' => -1,
            'post_status' => 'any'
        ];

        $query = new WP_Query($args);
        $duplicados_global = [];
        $validacao = new HBD_Validacao();

        foreach ($query->posts as $post) {
            $duplicados = $validacao->detectar_diferenciais_duplicados($post->ID);

            if (!empty($duplicados)) {
                $duplicados_global[] = [
                    'cidade_id' => $post->ID,
                    'cidade' => get_post_meta($post->ID, 'hbd_cidade', true),
                    'duplicados' => $duplicados
                ];
            }
        }

        wp_reset_postdata();

        return new WP_REST_Response([
            'total' => count($duplicados_global),
            'cidades_com_duplicados' => $duplicados_global
        ], 200);
    }

    /**
     * GET /faq/genericos - Listar FAQ genérico
     */
    public function get_faq_genericos($request) {
        $args = [
            'post_type' => 'banco_cidade',
            'posts_per_page' => -1,
            'post_status' => 'any'
        ];

        $query = new WP_Query($args);
        $genericos_global = [];
        $validacao = new HBD_Validacao();

        foreach ($query->posts as $post) {
            $genericos = $validacao->detectar_faq_generico($post->ID);

            if (!empty($genericos)) {
                $genericos_global[] = [
                    'cidade_id' => $post->ID,
                    'cidade' => get_post_meta($post->ID, 'hbd_cidade', true),
                    'faq_genericos' => $genericos
                ];
            }
        }

        wp_reset_postdata();

        return new WP_REST_Response([
            'total' => count($genericos_global),
            'cidades_com_genericos' => $genericos_global
        ], 200);
    }

    /**
     * GET /estatisticas - Dashboard de estatísticas gerais
     */
    public function get_estatisticas($request) {
        $args = [
            'post_type' => 'banco_cidade',
            'posts_per_page' => -1,
            'post_status' => 'any'
        ];

        $query = new WP_Query($args);

        $total_cidades = $query->post_count;
        $status = ['publicado' => 0, 'revisao' => 0, 'rascunho' => 0, 'pesquisa' => 0];
        $tipo_rede = ['propria' => 0, 'credenciada' => 0, 'mista' => 0];
        $scores = [];
        $cidades_com_alerta = 0;
        $total_diferenciais = 0;
        $total_faq = 0;

        foreach ($query->posts as $post) {
            // Status
            $status_artigo = get_post_meta($post->ID, 'hbd_status_artigo', true);
            if (isset($status[$status_artigo])) {
                $status[$status_artigo]++;
            }

            // Tipo de rede
            $rede = get_post_meta($post->ID, 'hbd_tipo_rede', true);
            if (isset($tipo_rede[$rede])) {
                $tipo_rede[$rede]++;
            }

            // Scores
            $score = intval(get_post_meta($post->ID, 'hbd_validacao_score_total', true));
            if ($score > 0) {
                $scores[] = $score;
            }

            // Alertas
            if ($score < 80) {
                $cidades_com_alerta++;
            }

            // Diferenciais
            $diferenciais = get_post_meta($post->ID, 'hbd_diferenciais', true);
            if (is_array($diferenciais)) {
                $total_diferenciais += count($diferenciais);
            }

            // FAQ
            $faq = get_post_meta($post->ID, 'hbd_faq', true);
            if (is_array($faq)) {
                $total_faq += count($faq);
            }
        }

        wp_reset_postdata();

        $score_medio = !empty($scores) ? round(array_sum($scores) / count($scores), 1) : 0;

        return new WP_REST_Response([
            'total_cidades' => $total_cidades,
            'status' => $status,
            'tipo_rede' => $tipo_rede,
            'score_medio_unicidade' => $score_medio,
            'cidades_com_alerta' => $cidades_com_alerta,
            'total_diferenciais' => $total_diferenciais,
            'total_faq' => $total_faq
        ], 200);
    }

    /**
     * GET /export/cidade/{id} - Exportar JSON de uma cidade
     */
    public function export_cidade_json($request) {
        $cidade_id = $request['id'];
        $data = $this->get_cidade_completa($cidade_id);

        if (is_wp_error($data)) {
            return $data;
        }

        return new WP_REST_Response($data, 200);
    }

    /**
     * Montar dados completos de uma cidade
     *
     * @param int $cidade_id
     * @return array|WP_Error
     */
    private function get_cidade_completa($cidade_id) {
        $post = get_post($cidade_id);

        if (!$post || $post->post_type !== 'banco_cidade') {
            return new WP_Error('cidade_not_found', 'Cidade não encontrada', ['status' => 404]);
        }

        // Buscar todos os meta fields
        $cidade = get_post_meta($cidade_id, 'hbd_cidade', true);
        $estado = get_post_meta($cidade_id, 'hbd_estado', true);
        $slug_artigo = get_post_meta($cidade_id, 'hbd_slug_artigo', true);
        $url_artigo = get_post_meta($cidade_id, 'hbd_url_artigo', true);
        $status_artigo = get_post_meta($cidade_id, 'hbd_status_artigo', true);
        $data_publicacao = get_post_meta($cidade_id, 'hbd_data_publicacao', true);
        $data_pesquisa = get_post_meta($cidade_id, 'hbd_data_pesquisa', true);

        return [
            'id' => $cidade_id,
            'cidade' => $cidade,
            'estado' => $estado,
            'slug_artigo' => $slug_artigo,
            'url_artigo' => $url_artigo,
            'status_artigo' => $status_artigo,
            'data_publicacao' => $data_publicacao,
            'data_pesquisa' => $data_pesquisa,

            'classificacao' => [
                'tipo_cidade' => get_post_meta($cidade_id, 'hbd_tipo_cidade', true),
                'tipo_rede' => get_post_meta($cidade_id, 'hbd_tipo_rede', true),
                'hapvida_desde' => intval(get_post_meta($cidade_id, 'hbd_hapvida_desde', true))
            ],

            'demografia' => [
                'populacao_total' => intval(get_post_meta($cidade_id, 'hbd_populacao_total', true)),
                'populacao_fonte' => get_post_meta($cidade_id, 'hbd_populacao_fonte', true),
                'populacao_metro' => intval(get_post_meta($cidade_id, 'hbd_populacao_metro', true)),
                'idh' => floatval(get_post_meta($cidade_id, 'hbd_idh', true)),
                'idh_fonte' => get_post_meta($cidade_id, 'hbd_idh_fonte', true),
                'pib_per_capita' => floatval(get_post_meta($cidade_id, 'hbd_pib_per_capita', true)),
                'pib_fonte' => get_post_meta($cidade_id, 'hbd_pib_fonte', true),
                'leitos_por_10k' => floatval(get_post_meta($cidade_id, 'hbd_leitos_por_10k', true)),
                'leitos_fonte' => get_post_meta($cidade_id, 'hbd_leitos_fonte', true),
                'total_estabelecimentos' => intval(get_post_meta($cidade_id, 'hbd_total_estabelecimentos', true)),
                'beneficiarios_estimados' => intval(get_post_meta($cidade_id, 'hbd_beneficiarios_estimados', true)),
                'beneficiarios_fonte' => get_post_meta($cidade_id, 'hbd_beneficiarios_fonte', true),
                'participacao_mercado' => floatval(get_post_meta($cidade_id, 'hbd_participacao_mercado', true)),
                'investimento_recente_valor' => floatval(get_post_meta($cidade_id, 'hbd_investimento_recente_valor', true)),
                'investimento_recente_ano' => intval(get_post_meta($cidade_id, 'hbd_investimento_recente_ano', true)),
                'investimento_recente_desc' => get_post_meta($cidade_id, 'hbd_investimento_recente_desc', true)
            ],

            'diferenciais' => get_post_meta($cidade_id, 'hbd_diferenciais', true) ?: [],
            'unidades' => get_post_meta($cidade_id, 'hbd_unidades', true) ?: [],
            'faq' => get_post_meta($cidade_id, 'hbd_faq', true) ?: [],
            'links_internos' => get_post_meta($cidade_id, 'hbd_links_internos', true) ?: [],
            'links_externos' => get_post_meta($cidade_id, 'hbd_links_externos', true) ?: [],
            'concorrentes' => get_post_meta($cidade_id, 'hbd_concorrentes', true) ?: [],
            'precos' => get_post_meta($cidade_id, 'hbd_precos', true) ?: [],

            'paragrafo_abertura' => [
                'texto' => get_post_meta($cidade_id, 'hbd_paragrafo_abertura', true),
                'palavras' => intval(get_post_meta($cidade_id, 'hbd_paragrafo_palavras', true)),
                'dados_quantitativos' => intval(get_post_meta($cidade_id, 'hbd_paragrafo_dados_count', true)),
                'score_unicidade' => intval(get_post_meta($cidade_id, 'hbd_validacao_score_total', true))
            ],

            'validacao_anti_doorway' => [
                'score_total' => intval(get_post_meta($cidade_id, 'hbd_validacao_score_total', true)),
                'aprovado' => (bool) get_post_meta($cidade_id, 'hbd_validacao_aprovado', true),
                'checklist' => [
                    'tem_demografia' => (bool) get_post_meta($cidade_id, 'hbd_validacao_tem_demografia', true),
                    'tem_5_unidades' => (bool) get_post_meta($cidade_id, 'hbd_validacao_tem_5_unidades', true),
                    'tem_3_diferenciais' => (bool) get_post_meta($cidade_id, 'hbd_validacao_tem_3_diferenciais', true),
                    'paragrafo_5_dados' => (bool) get_post_meta($cidade_id, 'hbd_validacao_paragrafo_5_dados', true),
                    'faq_caracteristicas' => (bool) get_post_meta($cidade_id, 'hbd_validacao_faq_caracteristicas', true),
                    'identificou_rede' => (bool) get_post_meta($cidade_id, 'hbd_validacao_identificou_rede', true),
                    'sabe_desde_quando' => (bool) get_post_meta($cidade_id, 'hbd_validacao_sabe_desde_quando', true),
                    'comparou_cidade' => (bool) get_post_meta($cidade_id, 'hbd_validacao_comparou_cidade', true),
                    'teste_troca_falha' => (bool) get_post_meta($cidade_id, 'hbd_validacao_teste_troca_falha', true)
                ],
                'max_similaridade' => floatval(get_post_meta($cidade_id, 'hbd_validacao_max_similaridade', true)),
                'cidade_mais_similar' => $this->get_cidade_similar_nome($cidade_id),
                'data_validacao' => get_post_meta($cidade_id, 'hbd_validacao_data', true)
            ]
        ];
    }

    /**
     * Obter nome da cidade mais similar
     */
    private function get_cidade_similar_nome($cidade_id) {
        $similar_id = get_post_meta($cidade_id, 'hbd_validacao_cidade_similar_id', true);

        if ($similar_id) {
            $cidade = get_post_meta($similar_id, 'hbd_cidade', true);
            $estado = get_post_meta($similar_id, 'hbd_estado', true);
            return $cidade . ' - ' . $estado;
        }

        return '';
    }
}
