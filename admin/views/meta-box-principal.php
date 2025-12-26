<?php
/**
 * View principal do meta box com abas
 *
 * @package Hapvida_Banco_Antidoorway
 */

// Buscar dados existentes
$cidade = get_post_meta($post->ID, 'hbd_cidade', true);
$estado = get_post_meta($post->ID, 'hbd_estado', true);
$slug_artigo = get_post_meta($post->ID, 'hbd_slug_artigo', true);
$url_artigo = get_post_meta($post->ID, 'hbd_url_artigo', true);
$status_artigo = get_post_meta($post->ID, 'hbd_status_artigo', true);
$data_publicacao = get_post_meta($post->ID, 'hbd_data_publicacao', true);
$data_pesquisa = get_post_meta($post->ID, 'hbd_data_pesquisa', true);

$tipo_cidade = get_post_meta($post->ID, 'hbd_tipo_cidade', true);
$tipo_rede = get_post_meta($post->ID, 'hbd_tipo_rede', true);
$hapvida_desde = get_post_meta($post->ID, 'hbd_hapvida_desde', true);

$populacao_total = get_post_meta($post->ID, 'hbd_populacao_total', true);
$populacao_fonte = get_post_meta($post->ID, 'hbd_populacao_fonte', true);
$populacao_metro = get_post_meta($post->ID, 'hbd_populacao_metro', true);
$idh = get_post_meta($post->ID, 'hbd_idh', true);
$idh_fonte = get_post_meta($post->ID, 'hbd_idh_fonte', true);
$pib_per_capita = get_post_meta($post->ID, 'hbd_pib_per_capita', true);
$pib_fonte = get_post_meta($post->ID, 'hbd_pib_fonte', true);
$leitos_por_10k = get_post_meta($post->ID, 'hbd_leitos_por_10k', true);
$leitos_fonte = get_post_meta($post->ID, 'hbd_leitos_fonte', true);
$total_estabelecimentos = get_post_meta($post->ID, 'hbd_total_estabelecimentos', true);
$beneficiarios_estimados = get_post_meta($post->ID, 'hbd_beneficiarios_estimados', true);
$beneficiarios_fonte = get_post_meta($post->ID, 'hbd_beneficiarios_fonte', true);
$participacao_mercado = get_post_meta($post->ID, 'hbd_participacao_mercado', true);
$investimento_valor = get_post_meta($post->ID, 'hbd_investimento_recente_valor', true);
$investimento_ano = get_post_meta($post->ID, 'hbd_investimento_recente_ano', true);
$investimento_desc = get_post_meta($post->ID, 'hbd_investimento_recente_desc', true);

$paragrafo_abertura = get_post_meta($post->ID, 'hbd_paragrafo_abertura', true);
$paragrafo_palavras = get_post_meta($post->ID, 'hbd_paragrafo_palavras', true);
$paragrafo_dados_count = get_post_meta($post->ID, 'hbd_paragrafo_dados_count', true);

$diferenciais = get_post_meta($post->ID, 'hbd_diferenciais', true) ?: [];
$unidades = get_post_meta($post->ID, 'hbd_unidades', true) ?: [];
$faq = get_post_meta($post->ID, 'hbd_faq', true) ?: [];
$links_internos = get_post_meta($post->ID, 'hbd_links_internos', true) ?: [];
$links_externos = get_post_meta($post->ID, 'hbd_links_externos', true) ?: [];
$concorrentes = get_post_meta($post->ID, 'hbd_concorrentes', true) ?: [];
$precos = get_post_meta($post->ID, 'hbd_precos', true) ?: [];
?>

<div class="hbd-meta-box-wrapper">
    <div id="hbd-tabs" class="hbd-tabs">
        <ul class="hbd-tabs-nav">
            <li><a href="#tab-basicas">📋 Básicas</a></li>
            <li><a href="#tab-classificacao">🏷️ Classificação</a></li>
            <li><a href="#tab-demografia">📊 Demografia</a></li>
            <li><a href="#tab-diferenciais">⭐ Diferenciais</a></li>
            <li><a href="#tab-unidades">🏥 Unidades</a></li>
            <li><a href="#tab-faq">❓ FAQ</a></li>
            <li><a href="#tab-links">🔗 Links</a></li>
            <li><a href="#tab-concorrentes">🎯 Concorrentes</a></li>
            <li><a href="#tab-precos">💰 Preços</a></li>
            <li><a href="#tab-paragrafo">📝 Parágrafo</a></li>
        </ul>

        <!-- ABA 1: INFORMAÇÕES BÁSICAS -->
        <div id="tab-basicas" class="hbd-tab-content">
            <h3>Informações Básicas da Cidade</h3>

            <table class="form-table">
                <tr>
                    <th><label for="hbd_cidade">Nome da Cidade *</label></th>
                    <td>
                        <input type="text" id="hbd_cidade" name="hbd_cidade" value="<?php echo esc_attr($cidade); ?>" class="regular-text" required>
                        <p class="description">Ex: Fortaleza</p>
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_estado">Estado (UF) *</label></th>
                    <td>
                        <select id="hbd_estado" name="hbd_estado" required>
                            <option value="">Selecione...</option>
                            <?php
                            $estados = ['AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MT', 'MS', 'MG', 'PA', 'PB', 'PR', 'PE', 'PI', 'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO'];
                            foreach ($estados as $uf) {
                                $selected = ($estado === $uf) ? 'selected' : '';
                                echo "<option value=\"{$uf}\" {$selected}>{$uf}</option>";
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_slug_artigo">Slug do Artigo</label></th>
                    <td>
                        <input type="text" id="hbd_slug_artigo" name="hbd_slug_artigo" value="<?php echo esc_attr($slug_artigo); ?>" class="regular-text">
                        <p class="description">Ex: hapvida-fortaleza</p>
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_url_artigo">URL do Artigo</label></th>
                    <td>
                        <input type="url" id="hbd_url_artigo" name="hbd_url_artigo" value="<?php echo esc_url($url_artigo); ?>" class="regular-text">
                        <?php if ($url_artigo): ?>
                            <a href="<?php echo esc_url($url_artigo); ?>" target="_blank" class="button">Ver Artigo</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_status_artigo">Status do Artigo</label></th>
                    <td>
                        <select id="hbd_status_artigo" name="hbd_status_artigo">
                            <option value="pesquisa" <?php selected($status_artigo, 'pesquisa'); ?>>🔍 Pesquisa</option>
                            <option value="rascunho" <?php selected($status_artigo, 'rascunho'); ?>>📝 Rascunho</option>
                            <option value="revisao" <?php selected($status_artigo, 'revisao'); ?>>🔄 Revisão</option>
                            <option value="publicado" <?php selected($status_artigo, 'publicado'); ?>>✅ Publicado</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_data_pesquisa">Data da Pesquisa</label></th>
                    <td>
                        <input type="date" id="hbd_data_pesquisa" name="hbd_data_pesquisa" value="<?php echo esc_attr($data_pesquisa); ?>">
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_data_publicacao">Data de Publicação</label></th>
                    <td>
                        <input type="date" id="hbd_data_publicacao" name="hbd_data_publicacao" value="<?php echo esc_attr($data_publicacao); ?>">
                    </td>
                </tr>
            </table>
        </div>

        <!-- ABA 2: CLASSIFICAÇÃO -->
        <div id="tab-classificacao" class="hbd-tab-content">
            <h3>Classificação e Contexto</h3>

            <table class="form-table">
                <tr>
                    <th><label for="hbd_tipo_cidade">Tipo de Cidade</label></th>
                    <td>
                        <select id="hbd_tipo_cidade" name="hbd_tipo_cidade">
                            <option value="">Selecione...</option>
                            <option value="1-capital-rede-propria" <?php selected($tipo_cidade, '1-capital-rede-propria'); ?>>Capital - Rede Própria</option>
                            <option value="2-capital-credenciada" <?php selected($tipo_cidade, '2-capital-credenciada'); ?>>Capital - Credenciada</option>
                            <option value="3-interior" <?php selected($tipo_cidade, '3-interior'); ?>>Interior</option>
                            <option value="4-regiao-metropolitana" <?php selected($tipo_cidade, '4-regiao-metropolitana'); ?>>Região Metropolitana</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_tipo_rede">Tipo de Rede *</label></th>
                    <td>
                        <select id="hbd_tipo_rede" name="hbd_tipo_rede" required>
                            <option value="">Selecione...</option>
                            <option value="propria" <?php selected($tipo_rede, 'propria'); ?>>Rede Própria</option>
                            <option value="credenciada" <?php selected($tipo_rede, 'credenciada'); ?>>Rede Credenciada</option>
                            <option value="mista" <?php selected($tipo_rede, 'mista'); ?>>Rede Mista</option>
                        </select>
                        <p class="description">Tipo principal de rede nesta cidade</p>
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_hapvida_desde">Hapvida Desde</label></th>
                    <td>
                        <input type="number" id="hbd_hapvida_desde" name="hbd_hapvida_desde" value="<?php echo esc_attr($hapvida_desde); ?>" min="1979" max="<?php echo date('Y'); ?>">
                        <p class="description">Ano de entrada da Hapvida na cidade</p>
                    </td>
                </tr>
            </table>
        </div>

        <!-- ABA 3: DEMOGRAFIA -->
        <div id="tab-demografia" class="hbd-tab-content">
            <h3>Demografia e Dados da Cidade</h3>

            <table class="form-table">
                <tr>
                    <th><label for="hbd_populacao_total">População Total</label></th>
                    <td>
                        <input type="number" id="hbd_populacao_total" name="hbd_populacao_total" value="<?php echo esc_attr($populacao_total); ?>" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_populacao_fonte">Fonte da População</label></th>
                    <td>
                        <input type="text" id="hbd_populacao_fonte" name="hbd_populacao_fonte" value="<?php echo esc_attr($populacao_fonte); ?>" class="regular-text" placeholder="Ex: IBGE 2024">
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_populacao_metro">População Metropolitana</label></th>
                    <td>
                        <input type="number" id="hbd_populacao_metro" name="hbd_populacao_metro" value="<?php echo esc_attr($populacao_metro); ?>" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_idh">IDH</label></th>
                    <td>
                        <input type="number" id="hbd_idh" name="hbd_idh" value="<?php echo esc_attr($idh); ?>" step="0.001" min="0" max="1" placeholder="0.754">
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_idh_fonte">Fonte do IDH</label></th>
                    <td>
                        <input type="text" id="hbd_idh_fonte" name="hbd_idh_fonte" value="<?php echo esc_attr($idh_fonte); ?>" class="regular-text" placeholder="Ex: PNUD 2023">
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_pib_per_capita">PIB per Capita</label></th>
                    <td>
                        <input type="number" id="hbd_pib_per_capita" name="hbd_pib_per_capita" value="<?php echo esc_attr($pib_per_capita); ?>" step="0.01" placeholder="35000.00">
                        <p class="description">Em reais (R$)</p>
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_pib_fonte">Fonte do PIB</label></th>
                    <td>
                        <input type="text" id="hbd_pib_fonte" name="hbd_pib_fonte" value="<?php echo esc_attr($pib_fonte); ?>" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_leitos_por_10k">Leitos por 10 mil habitantes</label></th>
                    <td>
                        <input type="number" id="hbd_leitos_por_10k" name="hbd_leitos_por_10k" value="<?php echo esc_attr($leitos_por_10k); ?>" step="0.1" placeholder="25.5">
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_leitos_fonte">Fonte dos Leitos</label></th>
                    <td>
                        <input type="text" id="hbd_leitos_fonte" name="hbd_leitos_fonte" value="<?php echo esc_attr($leitos_fonte); ?>" class="regular-text" placeholder="Ex: CNES 2024">
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_total_estabelecimentos">Total de Estabelecimentos de Saúde</label></th>
                    <td>
                        <input type="number" id="hbd_total_estabelecimentos" name="hbd_total_estabelecimentos" value="<?php echo esc_attr($total_estabelecimentos); ?>">
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_beneficiarios_estimados">Beneficiários Hapvida Estimados</label></th>
                    <td>
                        <input type="number" id="hbd_beneficiarios_estimados" name="hbd_beneficiarios_estimados" value="<?php echo esc_attr($beneficiarios_estimados); ?>">
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_beneficiarios_fonte">Fonte Beneficiários</label></th>
                    <td>
                        <input type="text" id="hbd_beneficiarios_fonte" name="hbd_beneficiarios_fonte" value="<?php echo esc_attr($beneficiarios_fonte); ?>" class="regular-text" placeholder="Ex: ANS 2024">
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_participacao_mercado">Participação de Mercado (%)</label></th>
                    <td>
                        <input type="number" id="hbd_participacao_mercado" name="hbd_participacao_mercado" value="<?php echo esc_attr($participacao_mercado); ?>" step="0.1" min="0" max="100" placeholder="25.5">
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_investimento_recente_valor">Investimento Recente (valor)</label></th>
                    <td>
                        <input type="number" id="hbd_investimento_recente_valor" name="hbd_investimento_recente_valor" value="<?php echo esc_attr($investimento_valor); ?>" step="0.01" placeholder="50000000.00">
                        <p class="description">Em reais (R$)</p>
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_investimento_recente_ano">Ano do Investimento</label></th>
                    <td>
                        <input type="number" id="hbd_investimento_recente_ano" name="hbd_investimento_recente_ano" value="<?php echo esc_attr($investimento_ano); ?>" min="1979" max="<?php echo date('Y') + 5; ?>">
                    </td>
                </tr>
                <tr>
                    <th><label for="hbd_investimento_recente_desc">Descrição do Investimento</label></th>
                    <td>
                        <textarea id="hbd_investimento_recente_desc" name="hbd_investimento_recente_desc" rows="3" class="large-text"><?php echo esc_textarea($investimento_desc); ?></textarea>
                    </td>
                </tr>
            </table>
        </div>

        <!-- ABA 4: DIFERENCIAIS (será criada separadamente devido ao tamanho) -->
        <div id="tab-diferenciais" class="hbd-tab-content">
            <?php include HBD_PLUGIN_DIR . 'admin/views/meta-box-diferenciais.php'; ?>
        </div>

        <!-- ABA 5: UNIDADES (placeholder - será implementada similar aos diferenciais) -->
        <div id="tab-unidades" class="hbd-tab-content">
            <h3>Unidades Credenciadas / Próprias</h3>
            <div id="hbd-unidades-repeater">
                <p><em>Total de unidades: <?php echo count($unidades); ?></em></p>
                <button type="button" class="button button-primary hbd-add-unidade">+ Adicionar Unidade</button>
                <div class="hbd-unidades-list">
                    <?php foreach ($unidades as $index => $unidade): ?>
                        <div class="hbd-repeater-item hbd-unidade-item" data-index="<?php echo $index; ?>">
                            <h4><?php echo esc_html($unidade['nome_unidade'] ?? 'Nova Unidade'); ?></h4>
                            <button type="button" class="button hbd-remove-item">Remover</button>
                            <!-- Campos da unidade aqui -->
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- ABA 6: FAQ -->
        <div id="tab-faq" class="hbd-tab-content">
            <h3>Perguntas Frequentes (FAQ)</h3>
            <div id="hbd-faq-repeater">
                <p><em>Total de perguntas: <?php echo count($faq); ?></em></p>
                <button type="button" class="button button-primary hbd-add-faq">+ Adicionar Pergunta</button>
                <div class="hbd-faq-list">
                    <!-- FAQ items aqui -->
                </div>
            </div>
        </div>

        <!-- ABA 7: LINKS -->
        <div id="tab-links" class="hbd-tab-content">
            <h3>Links Internos e Externos</h3>
            <h4>Links Internos (para outras cidades)</h4>
            <p><em>Total: <?php echo count($links_internos); ?></em></p>

            <h4 style="margin-top: 30px;">Links Externos (fontes)</h4>
            <p><em>Total: <?php echo count($links_externos); ?></em></p>
        </div>

        <!-- ABA 8: CONCORRENTES -->
        <div id="tab-concorrentes" class="hbd-tab-content">
            <h3>Concorrentes Locais</h3>
            <p><em>Total de concorrentes: <?php echo count($concorrentes); ?></em></p>
        </div>

        <!-- ABA 9: PREÇOS -->
        <div id="tab-precos" class="hbd-tab-content">
            <h3>Tabela de Preços</h3>
            <p><em>Total de registros: <?php echo count($precos); ?></em></p>
        </div>

        <!-- ABA 10: PARÁGRAFO DE ABERTURA -->
        <div id="tab-paragrafo" class="hbd-tab-content">
            <h3>Parágrafo de Abertura</h3>

            <table class="form-table">
                <tr>
                    <th><label for="hbd_paragrafo_abertura">Texto do Parágrafo</label></th>
                    <td>
                        <textarea id="hbd_paragrafo_abertura" name="hbd_paragrafo_abertura" rows="10" class="large-text code"><?php echo esc_textarea($paragrafo_abertura); ?></textarea>
                        <p class="description">
                            Palavras: <strong id="hbd-word-count"><?php echo $paragrafo_palavras ?: 0; ?></strong> |
                            Dados quantitativos: <strong id="hbd-data-count"><?php echo $paragrafo_dados_count ?: 0; ?></strong>
                        </p>
                    </td>
                </tr>
            </table>

            <?php if ($paragrafo_abertura && $post->ID): ?>
                <div class="hbd-similarity-test">
                    <h4>Teste de Similaridade</h4>
                    <button type="button" class="button" id="hbd-test-similarity">Comparar com Outras Cidades</button>
                    <div id="hbd-similarity-results"></div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
