<?php
/**
 * Export/Import JSON
 *
 * @package Hapvida_Banco_Antidoorway
 */

class HBD_JSON_Export {

    /**
     * Construtor
     */
    public function __construct() {
        add_action('add_meta_boxes', [$this, 'add_export_meta_box']);
        add_action('wp_ajax_hbd_export_cidade', [$this, 'ajax_export_cidade']);
        add_action('wp_ajax_hbd_export_all', [$this, 'ajax_export_all']);
        add_action('wp_ajax_hbd_import_json', [$this, 'ajax_import_json']);
    }

    /**
     * Adicionar meta box de export/import
     */
    public function add_export_meta_box() {
        add_meta_box(
            'hbd_export_import',
            'Export / Import JSON',
            [$this, 'render_export_box'],
            'banco_cidade',
            'side',
            'default'
        );
    }

    /**
     * Renderizar meta box de export/import
     */
    public function render_export_box($post) {
        ?>
        <div class="hbd-export-section">
            <p>
                <button type="button" class="button button-primary button-large" id="hbd-export-json" style="width: 100%;">
                    📥 Exportar Esta Cidade
                </button>
            </p>

            <p>
                <button type="button" class="button button-large" id="hbd-export-all-json" style="width: 100%;">
                    📥 Exportar Todas as Cidades
                </button>
            </p>

            <hr>

            <h4>Importar JSON</h4>
            <p>
                <textarea id="hbd-import-json" rows="10" style="width: 100%; font-family: monospace; font-size: 11px;" placeholder='{"cidade": "Fortaleza", ...}'></textarea>
            </p>
            <p>
                <button type="button" class="button button-secondary button-large" id="hbd-import-json-btn" style="width: 100%;">
                    📤 Importar JSON
                </button>
            </p>
            <div id="hbd-import-result"></div>
        </div>

        <script>
        jQuery(document).ready(function($) {
            // Export cidade atual
            $('#hbd-export-json').on('click', function() {
                const postId = $('#post_ID').val();
                window.location.href = '<?php echo rest_url('hapvida/v1/export/cidade/'); ?>' + postId;
            });

            // Export todas as cidades
            $('#hbd-export-all-json').on('click', function() {
                const button = $(this);
                button.prop('disabled', true).text('Exportando...');

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'hbd_export_all',
                        nonce: '<?php echo wp_create_nonce('hbd_ajax_nonce'); ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            // Download JSON
                            const blob = new Blob([JSON.stringify(response.data, null, 2)], { type: 'application/json' });
                            const url = URL.createObjectURL(blob);
                            const a = document.createElement('a');
                            a.href = url;
                            a.download = 'hapvida-todas-cidades-' + new Date().toISOString().split('T')[0] + '.json';
                            a.click();
                            URL.revokeObjectURL(url);
                        } else {
                            alert('Erro ao exportar: ' + response.data.message);
                        }
                        button.prop('disabled', false).text('📥 Exportar Todas as Cidades');
                    },
                    error: function() {
                        alert('Erro na requisição');
                        button.prop('disabled', false).text('📥 Exportar Todas as Cidades');
                    }
                });
            });

            // Import JSON
            $('#hbd-import-json-btn').on('click', function() {
                const jsonText = $('#hbd-import-json').val();
                const resultDiv = $('#hbd-import-result');

                if (!jsonText) {
                    alert('Cole o JSON no campo acima');
                    return;
                }

                const button = $(this);
                button.prop('disabled', true).text('Importando...');
                resultDiv.html('<p>Processando...</p>');

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'hbd_import_json',
                        nonce: '<?php echo wp_create_nonce('hbd_ajax_nonce'); ?>',
                        json_data: jsonText
                    },
                    success: function(response) {
                        if (response.success) {
                            resultDiv.html('<div style="color: green;">✅ ' + response.data.message + '</div>');
                            if (response.data.url) {
                                setTimeout(function() {
                                    window.location.href = response.data.url;
                                }, 1500);
                            }
                        } else {
                            resultDiv.html('<div style="color: red;">❌ ' + response.data.message + '</div>');
                        }
                        button.prop('disabled', false).text('📤 Importar JSON');
                    },
                    error: function() {
                        resultDiv.html('<div style="color: red;">❌ Erro na requisição</div>');
                        button.prop('disabled', false).text('📤 Importar JSON');
                    }
                });
            });
        });
        </script>
        <?php
    }

    /**
     * AJAX: Exportar cidade específica
     */
    public function ajax_export_cidade() {
        check_ajax_referer('hbd_ajax_nonce', 'nonce');

        if (!isset($_POST['post_id'])) {
            wp_send_json_error(['message' => 'ID do post não fornecido']);
        }

        $post_id = intval($_POST['post_id']);
        $json = $this->export_cidade($post_id);

        if (is_wp_error($json)) {
            wp_send_json_error(['message' => $json->get_error_message()]);
        }

        wp_send_json_success($json);
    }

    /**
     * AJAX: Exportar todas as cidades
     */
    public function ajax_export_all() {
        check_ajax_referer('hbd_ajax_nonce', 'nonce');

        $json = $this->export_all();

        wp_send_json_success($json);
    }

    /**
     * AJAX: Importar JSON
     */
    public function ajax_import_json() {
        check_ajax_referer('hbd_ajax_nonce', 'nonce');

        if (!isset($_POST['json_data'])) {
            wp_send_json_error(['message' => 'Dados JSON não fornecidos']);
        }

        $json_data = stripslashes($_POST['json_data']);
        $result = $this->import_cidade($json_data);

        if (is_wp_error($result)) {
            wp_send_json_error(['message' => $result->get_error_message()]);
        }

        wp_send_json_success([
            'message' => 'Cidade importada com sucesso! Redirecionando...',
            'post_id' => $result,
            'url' => get_edit_post_link($result, 'raw')
        ]);
    }

    /**
     * Exportar uma cidade específica
     *
     * @param int $cidade_id
     * @return array|WP_Error
     */
    public function export_cidade($cidade_id) {
        $post = get_post($cidade_id);

        if (!$post || $post->post_type !== 'banco_cidade') {
            return new WP_Error('invalid_post', 'Cidade não encontrada');
        }

        // Usar a classe REST API para buscar dados completos
        $rest_api = new HBD_REST_API();
        $reflection = new ReflectionClass($rest_api);
        $method = $reflection->getMethod('get_cidade_completa');
        $method->setAccessible(true);
        $data = $method->invoke($rest_api, $cidade_id);

        if (is_wp_error($data)) {
            return $data;
        }

        return $data;
    }

    /**
     * Exportar todas as cidades
     *
     * @return array
     */
    public function export_all() {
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
            $cidade_data = $this->export_cidade($post->ID);
            if (!is_wp_error($cidade_data)) {
                $cidades[] = $cidade_data;
            }
        }

        wp_reset_postdata();

        return [
            'versao' => HBD_VERSION,
            'data_export' => current_time('Y-m-d H:i:s'),
            'total_cidades' => count($cidades),
            'cidades' => $cidades
        ];
    }

    /**
     * Importar cidade de JSON
     *
     * @param string $json_string
     * @return int|WP_Error ID do post criado/atualizado ou erro
     */
    public function import_cidade($json_string) {
        // Decodificar JSON
        $data = json_decode($json_string, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return new WP_Error('invalid_json', 'JSON inválido: ' . json_last_error_msg());
        }

        // Validar dados mínimos
        if (empty($data['cidade']) || empty($data['estado'])) {
            return new WP_Error('invalid_data', 'Dados incompletos: cidade e estado são obrigatórios');
        }

        // Verificar se já existe
        $existing = $this->find_cidade_by_name($data['cidade'], $data['estado']);

        if ($existing) {
            // Atualizar existente
            $post_id = $existing;
        } else {
            // Criar novo post
            $post_data = [
                'post_type' => 'banco_cidade',
                'post_title' => $data['cidade'] . ' - ' . $data['estado'],
                'post_status' => 'publish'
            ];

            $post_id = wp_insert_post($post_data);

            if (is_wp_error($post_id)) {
                return $post_id;
            }
        }

        // Salvar meta fields
        $this->save_imported_data($post_id, $data);

        // Executar validação
        $validacao = new HBD_Validacao();
        $validacao->gerar_relatorio($post_id);

        return $post_id;
    }

    /**
     * Buscar cidade por nome e estado
     *
     * @param string $cidade
     * @param string $estado
     * @return int|false ID do post ou false
     */
    private function find_cidade_by_name($cidade, $estado) {
        $args = [
            'post_type' => 'banco_cidade',
            'posts_per_page' => 1,
            'meta_query' => [
                'relation' => 'AND',
                [
                    'key' => 'hbd_cidade',
                    'value' => $cidade,
                    'compare' => '='
                ],
                [
                    'key' => 'hbd_estado',
                    'value' => $estado,
                    'compare' => '='
                ]
            ]
        ];

        $query = new WP_Query($args);

        if ($query->have_posts()) {
            $post_id = $query->posts[0]->ID;
            wp_reset_postdata();
            return $post_id;
        }

        return false;
    }

    /**
     * Salvar dados importados
     *
     * @param int $post_id
     * @param array $data
     */
    private function save_imported_data($post_id, $data) {
        // Campos simples
        $simple_fields = [
            'hbd_cidade' => 'cidade',
            'hbd_estado' => 'estado',
            'hbd_slug_artigo' => 'slug_artigo',
            'hbd_url_artigo' => 'url_artigo',
            'hbd_status_artigo' => 'status_artigo',
            'hbd_data_publicacao' => 'data_publicacao',
            'hbd_data_pesquisa' => 'data_pesquisa'
        ];

        foreach ($simple_fields as $meta_key => $data_key) {
            if (isset($data[$data_key])) {
                update_post_meta($post_id, $meta_key, sanitize_text_field($data[$data_key]));
            }
        }

        // Classificação
        if (isset($data['classificacao'])) {
            foreach ($data['classificacao'] as $key => $value) {
                update_post_meta($post_id, 'hbd_' . $key, sanitize_text_field($value));
            }
        }

        // Demografia
        if (isset($data['demografia'])) {
            foreach ($data['demografia'] as $key => $value) {
                update_post_meta($post_id, 'hbd_' . $key, $value);
            }
        }

        // Arrays complexos
        $array_fields = ['diferenciais', 'unidades', 'faq', 'links_internos', 'links_externos', 'concorrentes', 'precos'];

        foreach ($array_fields as $field) {
            if (isset($data[$field]) && is_array($data[$field])) {
                update_post_meta($post_id, 'hbd_' . $field, $data[$field]);
            }
        }

        // Parágrafo de abertura
        if (isset($data['paragrafo_abertura']['texto'])) {
            update_post_meta($post_id, 'hbd_paragrafo_abertura', $data['paragrafo_abertura']['texto']);
        }

        // Atualizar título do post
        wp_update_post([
            'ID' => $post_id,
            'post_title' => $data['cidade'] . ' - ' . $data['estado']
        ]);
    }
}
