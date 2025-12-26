<?php
/**
 * View para a aba de Diferenciais
 *
 * @package Hapvida_Banco_Antidoorway
 */

$diferenciais = get_post_meta($post->ID, 'hbd_diferenciais', true) ?: [];
?>

<h3>Diferenciais Únicos da Cidade</h3>
<p class="description">
    Liste os diferenciais que tornam esta cidade única. Evite duplicar informações que já aparecem em outras cidades.
</p>

<div id="hbd-diferenciais-repeater">
    <p><strong>Total de diferenciais:</strong> <span class="hbd-count"><?php echo count($diferenciais); ?></span></p>
    <button type="button" class="button button-primary hbd-add-diferencial">+ Adicionar Diferencial</button>

    <div class="hbd-diferenciais-list">
        <?php foreach ($diferenciais as $index => $diferencial): ?>
            <div class="hbd-repeater-item hbd-diferencial-item" data-index="<?php echo $index; ?>">
                <div class="hbd-item-header">
                    <h4>
                        <span class="dashicons dashicons-move"></span>
                        Diferencial #<?php echo $index + 1; ?>:
                        <?php echo esc_html($diferencial['titulo'] ?? 'Novo Diferencial'); ?>
                    </h4>
                    <button type="button" class="button hbd-toggle-item">Expandir/Recolher</button>
                    <button type="button" class="button button-link-delete hbd-remove-diferencial">Remover</button>
                </div>

                <div class="hbd-item-content">
                    <table class="form-table">
                        <tr>
                            <th><label>Título do Diferencial *</label></th>
                            <td>
                                <input type="text" name="hbd_diferenciais[<?php echo $index; ?>][titulo]" value="<?php echo esc_attr($diferencial['titulo'] ?? ''); ?>" class="regular-text" required>
                                <p class="description">Ex: "Berço da Hapvida", "Único com Hospital Advance"</p>
                            </td>
                        </tr>
                        <tr>
                            <th><label>Categoria</label></th>
                            <td>
                                <select name="hbd_diferenciais[<?php echo $index; ?>][categoria]">
                                    <option value="">Selecione...</option>
                                    <option value="infraestrutura" <?php selected($diferencial['categoria'] ?? '', 'infraestrutura'); ?>>Infraestrutura</option>
                                    <option value="pioneirismo" <?php selected($diferencial['categoria'] ?? '', 'pioneirismo'); ?>>Pioneirismo</option>
                                    <option value="servico_exclusivo" <?php selected($diferencial['categoria'] ?? '', 'servico_exclusivo'); ?>>Serviço Exclusivo</option>
                                    <option value="historico" <?php selected($diferencial['categoria'] ?? '', 'historico'); ?>>Histórico</option>
                                    <option value="especializacao" <?php selected($diferencial['categoria'] ?? '', 'especializacao'); ?>>Especialização</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th><label>Descrição Curta</label></th>
                            <td>
                                <input type="text" name="hbd_diferenciais[<?php echo $index; ?>][descricao_curta]" value="<?php echo esc_attr($diferencial['descricao_curta'] ?? ''); ?>" class="large-text" maxlength="150">
                                <p class="description">100-150 caracteres</p>
                            </td>
                        </tr>
                        <tr>
                            <th><label>Descrição Longa</label></th>
                            <td>
                                <textarea name="hbd_diferenciais[<?php echo $index; ?>][descricao_longa]" rows="5" class="large-text"><?php echo esc_textarea($diferencial['descricao_longa'] ?? ''); ?></textarea>
                                <p class="description">300-500 palavras explicando o diferencial em detalhes</p>
                            </td>
                        </tr>
                        <tr>
                            <th><label>Dado Quantitativo</label></th>
                            <td>
                                <input type="text" name="hbd_diferenciais[<?php echo $index; ?>][dado_quantitativo]" value="<?php echo esc_attr($diferencial['dado_quantitativo'] ?? ''); ?>" class="regular-text">
                                <p class="description">Ex: "6 hospitais próprios", "Primeira cidade da rede"</p>
                            </td>
                        </tr>
                        <tr>
                            <th><label>Comparação com Outras Cidades</label></th>
                            <td>
                                <textarea name="hbd_diferenciais[<?php echo $index; ?>][comparacao_cidades]" rows="3" class="large-text"><?php echo esc_textarea($diferencial['comparacao_cidades'] ?? ''); ?></textarea>
                                <p class="description">Como este diferencial se compara com outras cidades?</p>
                            </td>
                        </tr>
                        <tr>
                            <th><label>Fonte Primária</label></th>
                            <td>
                                <input type="text" name="hbd_diferenciais[<?php echo $index; ?>][fonte_primaria]" value="<?php echo esc_attr($diferencial['fonte_primaria'] ?? ''); ?>" class="regular-text">
                            </td>
                        </tr>
                        <tr>
                            <th><label>Fonte Secundária</label></th>
                            <td>
                                <input type="text" name="hbd_diferenciais[<?php echo $index; ?>][fonte_secundaria]" value="<?php echo esc_attr($diferencial['fonte_secundaria'] ?? ''); ?>" class="regular-text">
                            </td>
                        </tr>
                        <tr>
                            <th><label>Data da Fonte</label></th>
                            <td>
                                <input type="date" name="hbd_diferenciais[<?php echo $index; ?>][data_fonte]" value="<?php echo esc_attr($diferencial['data_fonte'] ?? ''); ?>">
                            </td>
                        </tr>
                        <tr>
                            <th><label>Relevância para o Usuário</label></th>
                            <td>
                                <textarea name="hbd_diferenciais[<?php echo $index; ?>][relevancia_usuario]" rows="3" class="large-text"><?php echo esc_textarea($diferencial['relevancia_usuario'] ?? ''); ?></textarea>
                                <p class="description">Como isso impacta positivamente o usuário final?</p>
                            </td>
                        </tr>
                        <tr>
                            <th><label>Score de Impacto</label></th>
                            <td>
                                <input type="number" name="hbd_diferenciais[<?php echo $index; ?>][impacto_score]" value="<?php echo esc_attr($diferencial['impacto_score'] ?? 5); ?>" min="1" max="10">
                                <p class="description">De 1 (baixo) a 10 (muito alto)</p>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script type="text/html" id="hbd-diferencial-template">
    <div class="hbd-repeater-item hbd-diferencial-item" data-index="{{INDEX}}">
        <div class="hbd-item-header">
            <h4>
                <span class="dashicons dashicons-move"></span>
                Diferencial #{{NUMBER}}: Novo Diferencial
            </h4>
            <button type="button" class="button hbd-toggle-item">Expandir/Recolher</button>
            <button type="button" class="button button-link-delete hbd-remove-diferencial">Remover</button>
        </div>
        <div class="hbd-item-content">
            <table class="form-table">
                <tr>
                    <th><label>Título do Diferencial *</label></th>
                    <td>
                        <input type="text" name="hbd_diferenciais[{{INDEX}}][titulo]" value="" class="regular-text" required>
                    </td>
                </tr>
                <tr>
                    <th><label>Categoria</label></th>
                    <td>
                        <select name="hbd_diferenciais[{{INDEX}}][categoria]">
                            <option value="">Selecione...</option>
                            <option value="infraestrutura">Infraestrutura</option>
                            <option value="pioneirismo">Pioneirismo</option>
                            <option value="servico_exclusivo">Serviço Exclusivo</option>
                            <option value="historico">Histórico</option>
                            <option value="especializacao">Especialização</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th><label>Descrição Curta</label></th>
                    <td>
                        <input type="text" name="hbd_diferenciais[{{INDEX}}][descricao_curta]" value="" class="large-text" maxlength="150">
                    </td>
                </tr>
                <tr>
                    <th><label>Descrição Longa</label></th>
                    <td>
                        <textarea name="hbd_diferenciais[{{INDEX}}][descricao_longa]" rows="5" class="large-text"></textarea>
                    </td>
                </tr>
                <tr>
                    <th><label>Dado Quantitativo</label></th>
                    <td>
                        <input type="text" name="hbd_diferenciais[{{INDEX}}][dado_quantitativo]" value="" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th><label>Comparação com Outras Cidades</label></th>
                    <td>
                        <textarea name="hbd_diferenciais[{{INDEX}}][comparacao_cidades]" rows="3" class="large-text"></textarea>
                    </td>
                </tr>
                <tr>
                    <th><label>Fonte Primária</label></th>
                    <td>
                        <input type="text" name="hbd_diferenciais[{{INDEX}}][fonte_primaria]" value="" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th><label>Fonte Secundária</label></th>
                    <td>
                        <input type="text" name="hbd_diferenciais[{{INDEX}}][fonte_secundaria]" value="" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th><label>Data da Fonte</label></th>
                    <td>
                        <input type="date" name="hbd_diferenciais[{{INDEX}}][data_fonte]" value="">
                    </td>
                </tr>
                <tr>
                    <th><label>Relevância para o Usuário</label></th>
                    <td>
                        <textarea name="hbd_diferenciais[{{INDEX}}][relevancia_usuario]" rows="3" class="large-text"></textarea>
                    </td>
                </tr>
                <tr>
                    <th><label>Score de Impacto</label></th>
                    <td>
                        <input type="number" name="hbd_diferenciais[{{INDEX}}][impacto_score]" value="5" min="1" max="10">
                    </td>
                </tr>
            </table>
        </div>
    </div>
</script>
