/**
 * email-processor.js
 * Script para processamento assíncrono de emails em segundo plano
 */
(function() {
    // Configurações
    const config = {
        processingInterval: 60000, // Intervalo entre processamentos em milissegundos (60 segundos)
        processUrl: './acoes/processar_emails.php', // URL do processador de emails
        lote: 5, // Tamanho do lote de emails a processar por vez
        token: '78sd876f98ds7f98ds7f90ds87f', // Token de segurança
        debug: false // Modo de depuração
    };
    
    // Contador de tentativas
    let attemptCount = 0;
    let isProcessing = false;
    
    /**
     * Processa a fila de emails em segundo plano
     */
    function processEmailQueue() {
        if (isProcessing) return; // Prevenir processamento paralelo
        
        isProcessing = true;
        attemptCount++;
        
        // Parâmetros para a requisição
        const params = new URLSearchParams({
            limite: config.lote,
            token: config.token,
            t: new Date().getTime() // Cache buster
        });
        
        // Fazer a requisição AJAX para processar emails
        fetch(config.processUrl + '?' + params.toString())
            .then(response => response.json())
            .then(data => {
                isProcessing = false;
                
                if (config.debug) {
                    console.log('Processamento de emails:', data);
                }
                
                // Se houver emails pendentes, agendar próximo processamento mais rapidamente
                if (data.estatisticas && data.estatisticas.pendentes > 0) {
                    setTimeout(processEmailQueue, Math.min(config.processingInterval, 10000));
                }
            })
            .catch(error => {
                isProcessing = false;
                if (config.debug) {
                    console.error('Erro ao processar emails:', error);
                }
            });
    }
    
    /**
     * Inicia o processador de emails após um atraso inicial
     */
    function iniciarProcessador() {
        // Aguardar alguns segundos para não sobrecarregar o carregamento inicial da página
        setTimeout(() => {
            // Primeira execução
            processEmailQueue();
            
            // Agendar execuções periódicas
            setInterval(processEmailQueue, config.processingInterval);
        }, 5000); // Atraso inicial de 5 segundos
    }
    
    // Iniciar quando o DOM estiver pronto ou quando a janela carregar
    if (document.readyState === "complete" || document.readyState === "interactive") {
        iniciarProcessador();
    } else {
        window.addEventListener("DOMContentLoaded", iniciarProcessador);
    }
})();
