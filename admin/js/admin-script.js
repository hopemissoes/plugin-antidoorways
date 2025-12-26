/**
 * Admin Scripts - Hapvida Banco Anti-Doorway
 */

(function($) {
    'use strict';

    $(document).ready(function() {

        // ====================================
        // TABS INTERFACE
        // ====================================

        if ($('#hbd-tabs').length) {
            $('#hbd-tabs').tabs({
                activate: function(event, ui) {
                    // Salvar aba ativa no localStorage
                    localStorage.setItem('hbd_active_tab', ui.newTab.index());
                }
            });

            // Restaurar aba ativa
            var activeTab = localStorage.getItem('hbd_active_tab');
            if (activeTab !== null) {
                $('#hbd-tabs').tabs('option', 'active', parseInt(activeTab));
            }
        }

        // ====================================
        // REPEATER FIELDS - DIFERENCIAIS
        // ====================================

        var diferencialIndex = $('.hbd-diferencial-item').length;

        // Adicionar diferencial
        $('.hbd-add-diferencial').on('click', function() {
            var template = $('#hbd-diferencial-template').html();
            template = template.replace(/\{\{INDEX\}\}/g, diferencialIndex);
            template = template.replace(/\{\{NUMBER\}\}/g, diferencialIndex + 1);

            $('.hbd-diferenciais-list').append(template);
            diferencialIndex++;

            updateDiferenciaisCount();
            initSortable();
        });

        // Remover diferencial
        $(document).on('click', '.hbd-remove-diferencial', function() {
            if (confirm('Tem certeza que deseja remover este diferencial?')) {
                $(this).closest('.hbd-diferencial-item').fadeOut(300, function() {
                    $(this).remove();
                    updateDiferenciaisCount();
                    renumberDiferenciais();
                });
            }
        });

        // Toggle diferencial (expandir/recolher)
        $(document).on('click', '.hbd-toggle-item', function() {
            $(this).closest('.hbd-repeater-item').find('.hbd-item-content').slideToggle(200);
        });

        // Atualizar contagem de diferenciais
        function updateDiferenciaisCount() {
            var count = $('.hbd-diferencial-item').length;
            $('.hbd-diferenciais-list').closest('#hbd-diferenciais-repeater').find('.hbd-count').text(count);
        }

        // Renumerar diferenciais
        function renumberDiferenciais() {
            $('.hbd-diferencial-item').each(function(index) {
                $(this).attr('data-index', index);
                $(this).find('.hbd-item-header h4').html(
                    '<span class="dashicons dashicons-move"></span> Diferencial #' + (index + 1) + ': ' +
                    $(this).find('input[name*="[titulo]"]').val()
                );
            });
        }

        // Atualizar título do diferencial ao digitar
        $(document).on('input', 'input[name*="[titulo]"]', function() {
            var item = $(this).closest('.hbd-diferencial-item');
            var index = item.attr('data-index');
            var titulo = $(this).val() || 'Novo Diferencial';
            item.find('.hbd-item-header h4').html(
                '<span class="dashicons dashicons-move"></span> Diferencial #' + (parseInt(index) + 1) + ': ' + titulo
            );
        });

        // ====================================
        // SORTABLE (DRAG AND DROP)
        // ====================================

        function initSortable() {
            if ($('.hbd-diferenciais-list').length) {
                $('.hbd-diferenciais-list').sortable({
                    handle: '.hbd-item-header',
                    placeholder: 'ui-sortable-placeholder',
                    update: function() {
                        renumberDiferenciais();
                    }
                });
            }
        }

        initSortable();

        // ====================================
        // CONTADOR DE PALAVRAS E DADOS (PARÁGRAFO)
        // ====================================

        if ($('#hbd_paragrafo_abertura').length) {
            $('#hbd_paragrafo_abertura').on('input', function() {
                var text = $(this).val();

                // Contar palavras
                var words = text.trim().split(/\s+/).filter(function(word) {
                    return word.length > 0;
                }).length;

                $('#hbd-word-count').text(words);

                // Contar dados quantitativos (números)
                var numbers = text.match(/\d+([.,]\d+)?/g);
                var dataCount = numbers ? numbers.length : 0;

                $('#hbd-data-count').text(dataCount);
            });

            // Disparar ao carregar
            $('#hbd_paragrafo_abertura').trigger('input');
        }

        // ====================================
        // TESTE DE SIMILARIDADE
        // ====================================

        $('#hbd-test-similarity').on('click', function() {
            var button = $(this);
            var postId = $('#post_ID').val();
            var resultsDiv = $('#hbd-similarity-results');

            button.prop('disabled', true).text('Comparando...');
            resultsDiv.html('<p>Analisando similaridade com outras cidades...</p>');

            $.ajax({
                url: hbdData.restUrl + 'validacao/similaridade/' + postId,
                type: 'GET',
                headers: {
                    'X-WP-Nonce': hbdData.restNonce
                },
                success: function(response) {
                    if (response.comparacoes && response.comparacoes.length > 0) {
                        var html = '<h4>Resultados da Comparação:</h4>';
                        html += '<table class="widefat">';
                        html += '<thead><tr><th>Cidade</th><th>Similaridade</th><th>Alerta</th></tr></thead>';
                        html += '<tbody>';

                        // Mostrar apenas as 5 mais similares
                        response.comparacoes.slice(0, 5).forEach(function(comp) {
                            var alertClass = comp.alerta ? 'hbd-score-low' : 'hbd-score-high';
                            var alertIcon = comp.alerta ? '⚠️' : '✅';

                            html += '<tr>';
                            html += '<td>' + comp.cidade_comparada + ' - ' + comp.estado + '</td>';
                            html += '<td class="' + alertClass + '">' + comp.similaridade_paragrafo.toFixed(1) + '%</td>';
                            html += '<td>' + alertIcon + '</td>';
                            html += '</tr>';
                        });

                        html += '</tbody></table>';

                        if (response.comparacoes[0].alerta) {
                            html += '<div class="notice notice-error" style="margin-top: 15px;"><p>';
                            html += '<strong>⚠️ Atenção:</strong> Alta similaridade detectada! Este conteúdo pode ser considerado doorway page.';
                            html += '</p></div>';
                        } else {
                            html += '<div class="notice notice-success" style="margin-top: 15px;"><p>';
                            html += '<strong>✅ Ótimo!</strong> Conteúdo único com baixa similaridade.';
                            html += '</p></div>';
                        }

                        resultsDiv.html(html);
                    } else {
                        resultsDiv.html('<p>Nenhuma outra cidade encontrada para comparação.</p>');
                    }

                    button.prop('disabled', false).text('Comparar com Outras Cidades');
                },
                error: function() {
                    resultsDiv.html('<div class="notice notice-error"><p>Erro ao comparar. Tente novamente.</p></div>');
                    button.prop('disabled', false).text('Comparar com Outras Cidades');
                }
            });
        });

        // ====================================
        // VALIDAÇÃO DE FORMULÁRIO
        // ====================================

        $('#post').on('submit', function() {
            // Validar campos obrigatórios
            var cidade = $('#hbd_cidade').val();
            var estado = $('#hbd_estado').val();

            if (!cidade || !estado) {
                alert('Por favor, preencha os campos obrigatórios: Cidade e Estado.');
                return false;
            }

            return true;
        });

        // ====================================
        // AUTO-SAVE WARNING
        // ====================================

        var formChanged = false;

        $('input, textarea, select').on('change', function() {
            formChanged = true;
        });

        $(window).on('beforeunload', function() {
            if (formChanged) {
                return 'Você tem alterações não salvas. Deseja realmente sair?';
            }
        });

        $('#post').on('submit', function() {
            formChanged = false;
        });

        // ====================================
        // TOOLTIPS
        // ====================================

        $('.hbd-field-help').tooltip({
            position: {
                my: 'left top+10',
                at: 'left bottom'
            }
        });

        // ====================================
        // COPY TO CLIPBOARD (API ENDPOINT)
        // ====================================

        $('.hbd-copy-endpoint').on('click', function() {
            var endpoint = $(this).data('endpoint');
            var temp = $('<input>');
            $('body').append(temp);
            temp.val(endpoint).select();
            document.execCommand('copy');
            temp.remove();

            $(this).text('Copiado!');
            setTimeout(() => {
                $(this).text('Copiar');
            }, 2000);
        });

        // ====================================
        // ACCORDION FOR REPEATERS
        // ====================================

        // Inicialmente colapsar todos os itens exceto o primeiro
        $('.hbd-repeater-item').each(function(index) {
            if (index > 0) {
                $(this).find('.hbd-item-content').hide();
            }
        });

        // ====================================
        // HELPER: FORMAT NUMBER
        // ====================================

        $('input[type="number"][step]').on('blur', function() {
            var step = $(this).attr('step');
            if (step && step.indexOf('.') !== -1) {
                var decimals = step.split('.')[1].length;
                var value = parseFloat($(this).val());
                if (!isNaN(value)) {
                    $(this).val(value.toFixed(decimals));
                }
            }
        });

        // ====================================
        // CEP AUTO-COMPLETE (ViaCEP)
        // ====================================

        $(document).on('blur', 'input[name*="[cep]"]', function() {
            var cep = $(this).val().replace(/\D/g, '');
            if (cep.length === 8) {
                var row = $(this).closest('.hbd-repeater-item');
                var button = $('<span class="hbd-loading"></span>');
                $(this).after(button);

                $.ajax({
                    url: 'https://viacep.com.br/ws/' + cep + '/json/',
                    type: 'GET',
                    success: function(data) {
                        if (!data.erro) {
                            row.find('input[name*="[logradouro]"]').val(data.logradouro);
                            row.find('input[name*="[bairro]"]').val(data.bairro);
                            row.find('input[name*="[complemento]"]').val(data.complemento);
                        }
                        button.remove();
                    },
                    error: function() {
                        button.remove();
                    }
                });
            }
        });

        // ====================================
        // CHARACTER COUNTER
        // ====================================

        $('input[maxlength], textarea[maxlength]').each(function() {
            var maxLength = $(this).attr('maxlength');
            var currentLength = $(this).val().length;
            var counter = $('<small class="hbd-char-counter">' + currentLength + '/' + maxLength + '</small>');
            $(this).after(counter);

            $(this).on('input', function() {
                var length = $(this).val().length;
                counter.text(length + '/' + maxLength);

                if (length > maxLength * 0.9) {
                    counter.css('color', '#c00');
                } else {
                    counter.css('color', '#666');
                }
            });
        });

    });

})(jQuery);
