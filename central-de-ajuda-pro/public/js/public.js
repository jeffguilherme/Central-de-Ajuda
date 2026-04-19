/**
 * Central de Ajuda Pro - JavaScript Público
 */
(function($) {
    'use strict';

    // Variáveis globais
    let searchTimeout;
    let currentSearchRequest = null;

    // Inicialização
    $(document).ready(function() {
        initSearch();
        initCookieBanner();
        initFaqAccordion();
    });

    /**
     * Busca AJAX
     */
    function initSearch() {
        const $searchInput = $('#cdap-search-input');
        const $results = $('#cdap-search-results');
        const $suggestions = $('#cdap-search-suggestions');

        // Input de busca
        $searchInput.on('input', function() {
            const term = $(this).val().trim();
            
            clearTimeout(searchTimeout);
            
            if (term.length < 2) {
                $results.removeClass('active').empty();
                $suggestions.hide().empty();
                return;
            }

            // Debounce
            searchTimeout = setTimeout(function() {
                performSearch(term);
            }, 300);
        });

        // Fechar resultados ao clicar fora
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.cdap-search-container').length) {
                $results.removeClass('active');
                $suggestions.hide();
            }
        });

        // Filtros de categoria
        $('.cdap-filter-btn').on('click', function() {
            $('.cdap-filter-btn').removeClass('active');
            $(this).addClass('active');
            
            const term = $searchInput.val().trim();
            const category = $(this).data('category');
            
            if (term.length >= 2) {
                performSearch(term, category);
            }
        });
    }

    function performSearch(term, category = '') {
        const $results = $('#cdap-search-results');
        
        // Cancelar requisição anterior
        if (currentSearchRequest) {
            currentSearchRequest.abort();
        }

        $results.html('<div class="cdap-loading" style="margin: 20px auto; display: block;"></div>').addClass('active');

        currentSearchRequest = $.ajax({
            url: cdap_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'cdap_search',
                nonce: cdap_ajax.nonce,
                search: term,
                category: category
            },
            success: function(response) {
                if (response.success && response.data.length > 0) {
                    renderResults(response.data);
                } else {
                    $results.html('<div class="cdap-search-result-item">Nenhum resultado encontrado</div>');
                }
            },
            error: function() {
                $results.html('<div class="cdap-search-result-item">Erro na busca. Tente novamente.</div>');
            }
        });
    }

    function renderResults(results) {
        const $results = $('#cdap-search-results');
        let html = '';

        results.forEach(function(item) {
            html += `
                <a href="${item.url}" class="cdap-search-result-item">
                    <div class="cdap-search-result-title">${highlightMatch(item.title)}</div>
                    <div class="cdap-search-result-meta">
                        <span class="cdap-search-result-type">${item.type}</span>
                        ${item.category}
                    </div>
                    <div class="cdap-search-result-excerpt">${item.excerpt}</div>
                </a>
            `;
        });

        $results.html(html).addClass('active');
    }

    function highlightMatch(text) {
        const term = $('#cdap-search-input').val().trim();
        if (!term) return text;
        
        const regex = new RegExp(`(${escapeRegex(term)})`, 'gi');
        return text.replace(regex, '<strong>$1</strong>');
    }

    function escapeRegex(string) {
        return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    /**
     * Sugestões (autocomplete)
     */
    function getSuggestions(term) {
        $.ajax({
            url: cdap_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'cdap_get_suggestions',
                nonce: cdap_ajax.nonce,
                term: term
            },
            success: function(response) {
                if (response.success && response.data.length > 0) {
                    renderSuggestions(response.data);
                }
            }
        });
    }

    function renderSuggestions(suggestions) {
        const $suggestions = $('#cdap-search-suggestions');
        let html = '';

        suggestions.forEach(function(item) {
            html += `
                <div class="cdap-suggestion-item" onclick="window.location='${item.url}'">
                    <span class="dashicons dashicons-media-document"></span>
                    <span>${item.title}</span>
                </div>
            `;
        });

        $suggestions.html(html).show();
    }

    /**
     * Cookie Banner
     */
    function initCookieBanner() {
        // Verificar se já deu consentimento
        if (document.cookie.indexOf('cdap_cookie_consent') === -1) {
            $('#cdap-cookie-banner').addClass('active');
        }
    }

    // Funções globais para os botões do cookie banner
    window.cdapOpenCookieSettings = function() {
        $('#cdap-cookie-modal').addClass('active');
    };

    window.cdapCloseCookieSettings = function() {
        $('#cdap-cookie-modal').removeClass('active');
    };

    window.cdapAcceptAllCookies = function() {
        saveCookieConsent({
            necessary: true,
            analytics: true,
            marketing: true,
            preferences: true
        });
    };

    window.cdapSaveCookiePreferences = function() {
        saveCookieConsent({
            necessary: true,
            analytics: $('#cdap-cookie-analytics').is(':checked'),
            marketing: $('#cdap-cookie-marketing').is(':checked'),
            preferences: $('#cdap-cookie-preferences').is(':checked')
        });
    };

    function saveCookieConsent(consent) {
        $.ajax({
            url: cdap_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'cdap_save_cookie_consent',
                nonce: cdap_ajax.nonce,
                analytics: consent.analytics,
                marketing: consent.marketing,
                preferences: consent.preferences
            },
            success: function(response) {
                if (response.success) {
                    $('#cdap-cookie-banner').removeClass('active');
                    $('#cdap-cookie-modal').removeClass('active');
                    showNotification('Preferências salvas com sucesso!', 'success');
                }
            }
        });
    }

    /**
     * FAQ Accordion
     */
    function initFaqAccordion() {
        $('.cdap-faq-question').on('click', function() {
            const $item = $(this).parent();
            const isActive = $item.hasClass('active');
            
            // Fechar todos
            $('.cdap-faq-item').removeClass('active');
            
            // Abrir clicado se não estava ativo
            if (!isActive) {
                $item.addClass('active');
            }
        });
    }

    window.cdapToggleFaq = function(element) {
        const $item = $(element).parent();
        const isActive = $item.hasClass('active');
        
        $('.cdap-faq-item').removeClass('active');
        
        if (!isActive) {
            $item.addClass('active');
        }
    };

    /**
     * Votação
     */
    window.cdapVote = function(voteType, postId) {
        const $section = $(`.cdap-feedback-section[data-post-id="${postId}"]`);
        const $buttons = $section.find('.cdap-feedback-buttons');
        const $stats = $(`#cdap-feedback-stats-${postId}`);

        // Desabilitar botões
        $buttons.find('button').prop('disabled', true);

        $.ajax({
            url: cdap_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'cdap_vote',
                nonce: cdap_ajax.nonce,
                post_id: postId,
                vote_type: voteType
            },
            success: function(response) {
                if (response.success) {
                    $buttons.hide();
                    $stats.show();
                    
                    // Atualizar barra de progresso
                    const percentage = response.data.stats.percentage;
                    $stats.find('.cdap-feedback-bar__fill').css('width', percentage + '%');
                    $stats.find('.cdap-feedback-percentage').text(percentage + '% acharam útil');
                    
                    showNotification(response.data.message, 'success');
                } else {
                    $buttons.find('button').prop('disabled', false);
                    showNotification(response.data || 'Erro ao votar', 'error');
                }
            },
            error: function() {
                $buttons.find('button').prop('disabled', false);
                showNotification('Erro ao processar voto', 'error');
            }
        });
    };

    /**
     * Notificações
     */
    function showNotification(message, type) {
        const $notification = $(`
            <div class="cdap-notification cdap-notification--${type}">
                <span class="dashicons dashicons-${type === 'success' ? 'yes' : 'no'}"></span>
                <span>${message}</span>
            </div>
        `);

        $('body').append($notification);

        setTimeout(function() {
            $notification.fadeOut(function() {
                $(this).remove();
            });
        }, 3000);
    }

})(jQuery);