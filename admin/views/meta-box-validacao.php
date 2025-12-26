<?php
/**
 * View para sidebar de validação
 *
 * @package Hapvida_Banco_Antidoorway
 */

$score = $score ?? 0;
$aprovado = $aprovado ?? false;
$data_validacao = $data_validacao ?? '';

// Determinar cor do score
$score_class = 'hbd-score-low';
if ($score >= 80) {
    $score_class = 'hbd-score-high';
} elseif ($score >= 60) {
    $score_class = 'hbd-score-medium';
}

// Buscar checklist
$tem_demografia = get_post_meta($post->ID, 'hbd_validacao_tem_demografia', true);
$tem_5_unidades = get_post_meta($post->ID, 'hbd_validacao_tem_5_unidades', true);
$tem_3_diferenciais = get_post_meta($post->ID, 'hbd_validacao_tem_3_diferenciais', true);
$paragrafo_5_dados = get_post_meta($post->ID, 'hbd_validacao_paragrafo_5_dados', true);
$faq_caracteristicas = get_post_meta($post->ID, 'hbd_validacao_faq_caracteristicas', true);
$identificou_rede = get_post_meta($post->ID, 'hbd_validacao_identificou_rede', true);
$sabe_desde_quando = get_post_meta($post->ID, 'hbd_validacao_sabe_desde_quando', true);
$comparou_cidade = get_post_meta($post->ID, 'hbd_validacao_comparou_cidade', true);
$teste_troca_falha = get_post_meta($post->ID, 'hbd_validacao_teste_troca_falha', true);

$max_similaridade = get_post_meta($post->ID, 'hbd_validacao_max_similaridade', true);
$cidade_similar_id = get_post_meta($post->ID, 'hbd_validacao_cidade_similar_id', true);
$cidade_similar_nome = '';
if ($cidade_similar_id) {
    $cidade_similar_nome = get_post_meta($cidade_similar_id, 'hbd_cidade', true);
}
?>

<div class="hbd-validacao-sidebar">
    <!-- Score Principal -->
    <div class="hbd-score-box <?php echo esc_attr($score_class); ?>">
        <div class="hbd-score-number"><?php echo esc_html($score); ?>/100</div>
        <div class="hbd-score-label">Score de Unicidade</div>
        <?php if ($aprovado): ?>
            <div class="hbd-score-status hbd-approved">✅ Aprovado</div>
        <?php else: ?>
            <div class="hbd-score-status hbd-not-approved">⚠️ Requer Atenção</div>
        <?php endif; ?>
    </div>

    <?php if ($data_validacao): ?>
        <p class="hbd-validation-date">
            <small>Última validação: <?php echo esc_html(date('d/m/Y', strtotime($data_validacao))); ?></small>
        </p>
    <?php endif; ?>

    <!-- Botão de Validação -->
    <div class="hbd-validation-actions">
        <button type="submit" name="hbd_executar_validacao" value="1" class="button button-primary button-large">
            🔍 Executar Validação Completa
        </button>
        <p class="description">Clique para recalcular o score e verificar similaridades</p>
    </div>

    <hr>

    <!-- Checklist de Validação -->
    <h4>Checklist Anti-Doorway</h4>
    <ul class="hbd-checklist">
        <li class="<?php echo $tem_demografia ? 'hbd-check-ok' : 'hbd-check-fail'; ?>">
            <span class="dashicons <?php echo $tem_demografia ? 'dashicons-yes' : 'dashicons-no'; ?>"></span>
            Demografia completa com fontes
        </li>
        <li class="<?php echo $tem_5_unidades ? 'hbd-check-ok' : 'hbd-check-fail'; ?>">
            <span class="dashicons <?php echo $tem_5_unidades ? 'dashicons-yes' : 'dashicons-no'; ?>"></span>
            Mínimo 5 unidades cadastradas
        </li>
        <li class="<?php echo $tem_3_diferenciais ? 'hbd-check-ok' : 'hbd-check-fail'; ?>">
            <span class="dashicons <?php echo $tem_3_diferenciais ? 'dashicons-yes' : 'dashicons-no'; ?>"></span>
            Mínimo 3 diferenciais únicos
        </li>
        <li class="<?php echo $paragrafo_5_dados ? 'hbd-check-ok' : 'hbd-check-fail'; ?>">
            <span class="dashicons <?php echo $paragrafo_5_dados ? 'dashicons-yes' : 'dashicons-no'; ?>"></span>
            Parágrafo com 5+ dados
        </li>
        <li class="<?php echo $faq_caracteristicas ? 'hbd-check-ok' : 'hbd-check-fail'; ?>">
            <span class="dashicons <?php echo $faq_caracteristicas ? 'dashicons-yes' : 'dashicons-no'; ?>"></span>
            FAQ específico (10+ perguntas)
        </li>
        <li class="<?php echo $identificou_rede ? 'hbd-check-ok' : 'hbd-check-fail'; ?>">
            <span class="dashicons <?php echo $identificou_rede ? 'dashicons-yes' : 'dashicons-no'; ?>"></span>
            Tipo de rede identificado
        </li>
        <li class="<?php echo $sabe_desde_quando ? 'hbd-check-ok' : 'hbd-check-fail'; ?>">
            <span class="dashicons <?php echo $sabe_desde_quando ? 'dashicons-yes' : 'dashicons-no'; ?>"></span>
            Ano de entrada da Hapvida
        </li>
        <li class="<?php echo $comparou_cidade ? 'hbd-check-ok' : 'hbd-check-fail'; ?>">
            <span class="dashicons <?php echo $comparou_cidade ? 'dashicons-yes' : 'dashicons-no'; ?>"></span>
            Comparações com outras cidades
        </li>
        <li class="<?php echo $teste_troca_falha ? 'hbd-check-ok' : 'hbd-check-fail'; ?>">
            <span class="dashicons <?php echo $teste_troca_falha ? 'dashicons-yes' : 'dashicons-no'; ?>"></span>
            Baixa similaridade (&lt;50%)
        </li>
    </ul>

    <?php if ($max_similaridade && $cidade_similar_nome): ?>
        <hr>
        <div class="hbd-similarity-alert <?php echo $max_similaridade > 50 ? 'hbd-alert-danger' : 'hbd-alert-info'; ?>">
            <h4>Cidade Mais Similar</h4>
            <p>
                <strong><?php echo esc_html($cidade_similar_nome); ?></strong><br>
                Similaridade: <strong><?php echo esc_html($max_similaridade); ?>%</strong>
            </p>
            <?php if ($max_similaridade > 50): ?>
                <p class="hbd-warning">⚠️ Atenção: Conteúdo muito similar! Possível doorway page.</p>
            <?php endif; ?>
            <a href="<?php echo get_edit_post_link($cidade_similar_id); ?>" class="button button-small">Ver Cidade</a>
        </div>
    <?php endif; ?>

    <hr>

    <!-- Estatísticas Rápidas -->
    <div class="hbd-quick-stats">
        <h4>Estatísticas Rápidas</h4>
        <table class="hbd-stats-table">
            <tr>
                <td>Diferenciais:</td>
                <td><strong><?php echo count(get_post_meta($post->ID, 'hbd_diferenciais', true) ?: []); ?></strong></td>
            </tr>
            <tr>
                <td>Unidades:</td>
                <td><strong><?php echo count(get_post_meta($post->ID, 'hbd_unidades', true) ?: []); ?></strong></td>
            </tr>
            <tr>
                <td>FAQ:</td>
                <td><strong><?php echo count(get_post_meta($post->ID, 'hbd_faq', true) ?: []); ?></strong></td>
            </tr>
            <tr>
                <td>Links Internos:</td>
                <td><strong><?php echo count(get_post_meta($post->ID, 'hbd_links_internos', true) ?: []); ?></strong></td>
            </tr>
            <tr>
                <td>Links Externos:</td>
                <td><strong><?php echo count(get_post_meta($post->ID, 'hbd_links_externos', true) ?: []); ?></strong></td>
            </tr>
        </table>
    </div>
</div>

<style>
.hbd-score-box {
    text-align: center;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 15px;
}
.hbd-score-box.hbd-score-high {
    background: #d4edda;
    border: 2px solid #28a745;
}
.hbd-score-box.hbd-score-medium {
    background: #fff3cd;
    border: 2px solid #ffc107;
}
.hbd-score-box.hbd-score-low {
    background: #f8d7da;
    border: 2px solid #dc3545;
}
.hbd-score-number {
    font-size: 48px;
    font-weight: bold;
    line-height: 1;
}
.hbd-score-label {
    font-size: 14px;
    margin-top: 5px;
    color: #666;
}
.hbd-score-status {
    margin-top: 10px;
    font-weight: bold;
}
.hbd-approved {
    color: #28a745;
}
.hbd-not-approved {
    color: #dc3545;
}
.hbd-validation-date {
    text-align: center;
    margin: 0 0 15px 0;
    color: #666;
}
.hbd-validation-actions {
    text-align: center;
    margin-bottom: 20px;
}
.hbd-validation-actions .button {
    width: 100%;
}
.hbd-checklist {
    list-style: none;
    margin: 0;
    padding: 0;
}
.hbd-checklist li {
    padding: 8px 0;
    border-bottom: 1px solid #eee;
}
.hbd-checklist li:last-child {
    border-bottom: none;
}
.hbd-check-ok {
    color: #28a745;
}
.hbd-check-fail {
    color: #dc3545;
}
.hbd-similarity-alert {
    padding: 15px;
    border-radius: 5px;
}
.hbd-alert-danger {
    background: #f8d7da;
    border: 1px solid #f5c6cb;
}
.hbd-alert-info {
    background: #d1ecf1;
    border: 1px solid #bee5eb;
}
.hbd-warning {
    color: #dc3545;
    font-weight: bold;
}
.hbd-quick-stats h4 {
    margin-top: 0;
}
.hbd-stats-table {
    width: 100%;
    border-collapse: collapse;
}
.hbd-stats-table td {
    padding: 5px 0;
}
.hbd-stats-table td:last-child {
    text-align: right;
}
</style>
