/**
 * JavaScript do Admin
 */
(function($) {
    'use strict';

    $(document).ready(function() {
        // Confirmação antes de resetar estatísticas
        $('.cdap-reset-stats').on('click', function(e) {
            if (!confirm('Tem certeza que deseja resetar todas as estatísticas?')) {
                e.preventDefault();
            }
        });
    });

})(jQuery);