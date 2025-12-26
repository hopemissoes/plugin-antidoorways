<?php
/**
 * Interface Administrativa
 *
 * @package Hapvida_Banco_Antidoorway
 */

class HBD_Admin_Interface {

    /**
     * Construtor
     */
    public function __construct() {
        // Dashboard widget
        add_action('wp_dashboard_setup', [$this, 'add_dashboard_widget']);

        // Colunas customizadas
        add_filter('manage_banco_cidade_posts_columns', [$this, 'custom_columns']);
        add_action('manage_banco_cidade_posts_custom_column', [$this, 'custom_column_content'], 10, 2);
        add_filter('manage_edit-banco_cidade_sortable_columns', [$this, 'sortable_columns']);

        // Página de configurações
        add_action('admin_menu', [$this, 'add_settings_page']);
        add_action('admin_init', [$this, 'register_settings']);

        // AJAX handlers
        add_action('wp_ajax_hbd_recalcular_scores', [$this, 'ajax_recalcular_scores']);
        add_action('wp_ajax_hbd_detectar_duplicatas', [$this, 'ajax_detectar_duplicatas']);
    }

    /**
     * Adicionar dashboard widget
     */
    public function add_dashboard_widget() {
        wp_add_dashboard_widget(
            'hbd_stats_widget',
            'Banco Anti-Doorway - Estatísticas',
            [$this, 'render_dashboard_widget']
        );
    }

    /**
     * Renderizar dashboard widget
     */
    public function render_dashboard_widget() {
        $stats = $this->get_statistics();

        ?>
        <div class="hbd-dashboard-stats">
            <div class="hbd-stat-row">
                <div class="hbd-stat-box">
                    <div class="hbd-stat-number"><?php echo $stats['total']; ?></div>
                    <div class="hbd-stat-label">Total de Cidades</div>
                </div>
                <div class="hbd-stat-box">
                    <div class="hbd-stat-number"><?php echo $stats['score_medio']; ?>/100</div>
                    <div class="hbd-stat-label">Score Médio</div>
                </div>
                <div class="hbd-stat-box <?php echo $stats['alertas'] > 0 ? 'hbd-stat-alert' : ''; ?>">
                    <div class="hbd-stat-number"><?php echo $stats['alertas']; ?></div>
                    <div class="hbd-stat-label">Com Alertas</div>
                </div>
            </div>

            <hr>

            <h4>Status dos Artigos</h4>
            <ul class="hbd-status-list">
                <li>✅ Publicados: <strong><?php echo $stats['status']['publicado']; ?></strong></li>
                <li>🔄 Em Revisão: <strong><?php echo $stats['status']['revisao']; ?></strong></li>
                <li>📝 Rascunhos: <strong><?php echo $stats['status']['rascunho']; ?></strong></li>
                <li>🔍 Pesquisa: <strong><?php echo $stats['status']['pesquisa']; ?></strong></li>
            </ul>

            <hr>

            <h4>Últimas Cidades Atualizadas</h4>
            <ul class="hbd-recent-list">
                <?php foreach ($stats['recentes'] as $cidade): ?>
                    <li>
                        <a href="<?php echo get_edit_post_link($cidade['id']); ?>">
                            <?php echo esc_html($cidade['cidade']); ?>
                        </a>
                        <span class="hbd-score hbd-score-<?php echo $this->get_score_class($cidade['score']); ?>">
                            <?php echo $cidade['score']; ?>/100
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>

            <p style="text-align: center; margin-top: 15px;">
                <a href="edit.php?post_type=banco_cidade" class="button button-primary">Ver Todas as Cidades</a>
            </p>
        </div>

        <style>
        .hbd-stat-row {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .hbd-stat-box {
            flex: 1;
            text-align: center;
            padding: 15px;
            background: #f0f0f1;
            border-radius: 5px;
        }
        .hbd-stat-box.hbd-stat-alert {
            background: #f8d7da;
        }
        .hbd-stat-number {
            font-size: 32px;
            font-weight: bold;
            line-height: 1;
        }
        .hbd-stat-label {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        .hbd-status-list, .hbd-recent-list {
            margin: 10px 0;
            padding-left: 20px;
        }
        .hbd-status-list li, .hbd-recent-list li {
            margin: 5px 0;
        }
        .hbd-score {
            float: right;
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
        }
        .hbd-score-high {
            background: #d4edda;
            color: #155724;
        }
        .hbd-score-medium {
            background: #fff3cd;
            color: #856404;
        }
        .hbd-score-low {
            background: #f8d7da;
            color: #721c24;
        }
        </style>
        <?php
    }

    /**
     * Obter estatísticas
     */
    private function get_statistics() {
        $args = [
            'post_type' => 'banco_cidade',
            'posts_per_page' => -1,
            'post_status' => 'any'
        ];

        $query = new WP_Query($args);

        $total = $query->post_count;
        $status = ['publicado' => 0, 'revisao' => 0, 'rascunho' => 0, 'pesquisa' => 0];
        $scores = [];
        $alertas = 0;
        $recentes = [];

        foreach ($query->posts as $post) {
            $status_artigo = get_post_meta($post->ID, 'hbd_status_artigo', true);
            if (isset($status[$status_artigo])) {
                $status[$status_artigo]++;
            }

            $score = intval(get_post_meta($post->ID, 'hbd_validacao_score_total', true));
            if ($score > 0) {
                $scores[] = $score;
            }

            if ($score < 80) {
                $alertas++;
            }
        }

        // Buscar 5 mais recentes
        $recent_args = [
            'post_type' => 'banco_cidade',
            'posts_per_page' => 5,
            'orderby' => 'modified',
            'order' => 'DESC'
        ];

        $recent_query = new WP_Query($recent_args);

        foreach ($recent_query->posts as $post) {
            $recentes[] = [
                'id' => $post->ID,
                'cidade' => get_post_meta($post->ID, 'hbd_cidade', true) . ' - ' . get_post_meta($post->ID, 'hbd_estado', true),
                'score' => intval(get_post_meta($post->ID, 'hbd_validacao_score_total', true))
            ];
        }

        wp_reset_postdata();

        $score_medio = !empty($scores) ? round(array_sum($scores) / count($scores)) : 0;

        return [
            'total' => $total,
            'score_medio' => $score_medio,
            'alertas' => $alertas,
            'status' => $status,
            'recentes' => $recentes
        ];
    }

    /**
     * Obter classe CSS baseada no score
     */
    private function get_score_class($score) {
        if ($score >= 80) {
            return 'high';
        } elseif ($score >= 60) {
            return 'medium';
        } else {
            return 'low';
        }
    }

    /**
     * Definir colunas customizadas
     */
    public function custom_columns($columns) {
        $new_columns = [
            'cb' => $columns['cb'],
            'title' => 'Cidade',
            'hbd_estado' => 'UF',
            'hbd_tipo_rede' => 'Tipo Rede',
            'hbd_status' => 'Status',
            'hbd_score' => 'Score',
            'hbd_validacao' => 'Validação',
            'hbd_stats' => 'Stats',
            'date' => 'Data'
        ];
        return $new_columns;
    }

    /**
     * Conteúdo das colunas customizadas
     */
    public function custom_column_content($column, $post_id) {
        switch ($column) {
            case 'hbd_estado':
                echo esc_html(get_post_meta($post_id, 'hbd_estado', true));
                break;

            case 'hbd_tipo_rede':
                $tipo = get_post_meta($post_id, 'hbd_tipo_rede', true);
                $badges = [
                    'propria' => '<span class="hbd-badge hbd-badge-green">Própria</span>',
                    'credenciada' => '<span class="hbd-badge hbd-badge-blue">Credenciada</span>',
                    'mista' => '<span class="hbd-badge hbd-badge-orange">Mista</span>'
                ];
                echo $badges[$tipo] ?? '-';
                break;

            case 'hbd_status':
                $status = get_post_meta($post_id, 'hbd_status_artigo', true);
                $badges = [
                    'publicado' => '<span class="hbd-badge hbd-badge-success">✅ Publicado</span>',
                    'revisao' => '<span class="hbd-badge hbd-badge-warning">🔄 Revisão</span>',
                    'rascunho' => '<span class="hbd-badge hbd-badge-draft">📝 Rascunho</span>',
                    'pesquisa' => '<span class="hbd-badge hbd-badge-info">🔍 Pesquisa</span>'
                ];
                echo $badges[$status] ?? '-';
                break;

            case 'hbd_score':
                $score = intval(get_post_meta($post_id, 'hbd_validacao_score_total', true));
                $class = $this->get_score_class($score);
                echo "<strong class='hbd-score-{$class}'>{$score}/100</strong>";
                break;

            case 'hbd_validacao':
                $aprovado = get_post_meta($post_id, 'hbd_validacao_aprovado', true);
                if ($aprovado) {
                    echo '<span class="dashicons dashicons-yes-alt" style="color: green; font-size: 20px;"></span>';
                } else {
                    echo '<span class="dashicons dashicons-warning" style="color: red; font-size: 20px;"></span>';
                }
                break;

            case 'hbd_stats':
                $diferenciais = count(get_post_meta($post_id, 'hbd_diferenciais', true) ?: []);
                $unidades = count(get_post_meta($post_id, 'hbd_unidades', true) ?: []);
                $faq = count(get_post_meta($post_id, 'hbd_faq', true) ?: []);
                echo "<small style='line-height: 1.6;'>";
                echo "📊 Dif: {$diferenciais}<br>";
                echo "🏥 Uni: {$unidades}<br>";
                echo "❓ FAQ: {$faq}";
                echo "</small>";
                break;
        }
    }

    /**
     * Colunas ordenáveis
     */
    public function sortable_columns($columns) {
        $columns['hbd_estado'] = 'hbd_estado';
        $columns['hbd_score'] = 'hbd_validacao_score_total';
        return $columns;
    }

    /**
     * Adicionar página de configurações
     */
    public function add_settings_page() {
        add_submenu_page(
            'edit.php?post_type=banco_cidade',
            'Configurações - Banco Anti-Doorway',
            'Configurações',
            'manage_options',
            'hbd-settings',
            [$this, 'render_settings_page']
        );
    }

    /**
     * Registrar configurações
     */
    public function register_settings() {
        register_setting('hbd_settings_group', 'hbd_score_minimo');
        register_setting('hbd_settings_group', 'hbd_max_similaridade');
    }

    /**
     * Renderizar página de configurações
     */
    public function render_settings_page() {
        ?>
        <div class="wrap">
            <h1>Banco Anti-Doorway - Configurações</h1>

            <form method="post" action="options.php">
                <?php settings_fields('hbd_settings_group'); ?>

                <h2>Validação Automática</h2>
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="hbd_score_minimo">Score Mínimo para Aprovação</label>
                        </th>
                        <td>
                            <input type="number" id="hbd_score_minimo" name="hbd_score_minimo" value="<?php echo esc_attr(get_option('hbd_score_minimo', 80)); ?>" min="0" max="100" class="small-text">
                            <p class="description">Cidades com score abaixo deste valor receberão alerta (padrão: 80).</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="hbd_max_similaridade">Máxima Similaridade Permitida (%)</label>
                        </th>
                        <td>
                            <input type="number" id="hbd_max_similaridade" name="hbd_max_similaridade" value="<?php echo esc_attr(get_option('hbd_max_similaridade', 50)); ?>" min="0" max="100" class="small-text">
                            <p class="description">% de similaridade com outra cidade antes de alertar doorway (padrão: 50).</p>
                        </td>
                    </tr>
                </table>

                <h2>API REST</h2>
                <table class="form-table">
                    <tr>
                        <th scope="row">Endpoint Base</th>
                        <td>
                            <code><?php echo rest_url('hapvida/v1/'); ?></code>
                            <p class="description">Use este endpoint para consultas via IA (Claude).</p>
                        </td>
                    </tr>
                </table>

                <?php submit_button(); ?>
            </form>

            <hr>

            <h2>Ferramentas</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Recalcular Scores</th>
                    <td>
                        <button type="button" class="button button-secondary" id="hbd-recalcular-scores">
                            🔄 Recalcular Todos os Scores
                        </button>
                        <p class="description">Executar validação em todas as cidades cadastradas.</p>
                        <div id="hbd-recalcular-result"></div>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Detectar Duplicatas</th>
                    <td>
                        <button type="button" class="button button-secondary" id="hbd-detectar-duplicatas">
                            🔍 Detectar Duplicatas
                        </button>
                        <p class="description">Buscar diferenciais e FAQ duplicados entre cidades.</p>
                        <div id="hbd-duplicatas-result"></div>
                    </td>
                </tr>
            </table>

            <hr>

            <h2>Informações do Sistema</h2>
            <table class="widefat">
                <tbody>
                    <tr>
                        <td><strong>Versão do Plugin:</strong></td>
                        <td><?php echo HBD_VERSION; ?></td>
                    </tr>
                    <tr>
                        <td><strong>WordPress Version:</strong></td>
                        <td><?php echo get_bloginfo('version'); ?></td>
                    </tr>
                    <tr>
                        <td><strong>PHP Version:</strong></td>
                        <td><?php echo PHP_VERSION; ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <script>
        jQuery(document).ready(function($) {
            $('#hbd-recalcular-scores').on('click', function() {
                const button = $(this);
                const resultDiv = $('#hbd-recalcular-result');

                button.prop('disabled', true).text('Processando...');
                resultDiv.html('<p>Recalculando scores...</p>');

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'hbd_recalcular_scores',
                        nonce: '<?php echo wp_create_nonce('hbd_admin_nonce'); ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            resultDiv.html('<div class="notice notice-success"><p>✅ ' + response.data.message + '</p></div>');
                        } else {
                            resultDiv.html('<div class="notice notice-error"><p>❌ ' + response.data.message + '</p></div>');
                        }
                        button.prop('disabled', false).text('🔄 Recalcular Todos os Scores');
                    }
                });
            });

            $('#hbd-detectar-duplicatas').on('click', function() {
                const button = $(this);
                const resultDiv = $('#hbd-duplicatas-result');

                button.prop('disabled', true).text('Processando...');
                resultDiv.html('<p>Detectando duplicatas...</p>');

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'hbd_detectar_duplicatas',
                        nonce: '<?php echo wp_create_nonce('hbd_admin_nonce'); ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            resultDiv.html('<div class="notice notice-success"><p>✅ ' + response.data.message + '</p></div>');
                        } else {
                            resultDiv.html('<div class="notice notice-error"><p>❌ ' + response.data.message + '</p></div>');
                        }
                        button.prop('disabled', false).text('🔍 Detectar Duplicatas');
                    }
                });
            });
        });
        </script>
        <?php
    }

    /**
     * AJAX: Recalcular scores
     */
    public function ajax_recalcular_scores() {
        check_ajax_referer('hbd_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Sem permissão']);
        }

        $args = [
            'post_type' => 'banco_cidade',
            'posts_per_page' => -1,
            'post_status' => 'any'
        ];

        $query = new WP_Query($args);
        $validacao = new HBD_Validacao();
        $count = 0;

        foreach ($query->posts as $post) {
            $validacao->gerar_relatorio($post->ID);
            $count++;
        }

        wp_reset_postdata();

        wp_send_json_success([
            'message' => "Scores recalculados para {$count} cidade(s)."
        ]);
    }

    /**
     * AJAX: Detectar duplicatas
     */
    public function ajax_detectar_duplicatas() {
        check_ajax_referer('hbd_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Sem permissão']);
        }

        $rest_api = new HBD_REST_API();

        // Usar reflexão para acessar métodos privados
        $duplicados_request = new WP_REST_Request('GET', '/hapvida/v1/diferenciais/duplicados');
        $duplicados = $rest_api->get_diferenciais_duplicados($duplicados_request);

        $genericos_request = new WP_REST_Request('GET', '/hapvida/v1/faq/genericos');
        $genericos = $rest_api->get_faq_genericos($genericos_request);

        $total_duplicados = $duplicados->data['total'] ?? 0;
        $total_genericos = $genericos->data['total'] ?? 0;

        wp_send_json_success([
            'message' => "Encontrados {$total_duplicados} diferencial(is) duplicado(s) e {$total_genericos} FAQ genérico(s)."
        ]);
    }
}
