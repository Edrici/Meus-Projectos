@echo off
REM Script para processar a fila de emails
REM Para ser executado periodicamente pelo Agendador de Tarefas do Windows

REM Configurações
SET PHP_PATH=C:\laragon\bin\php\php-7.4.19-Win32-vc15-x64\php.exe
SET SCRIPT_PATH=c:\laragon\www\Libea-Actualizado\acoes\processar_emails.php
SET TOKEN=78sd876f98ds7f98ds7f90ds87f
SET LIMITE=20
SET LOG_FILE=c:\laragon\www\Libea-Actualizado\logs\email_queue.log

REM Criar o diretório de logs se não existir
IF NOT EXIST c:\laragon\www\Libea-Actualizado\logs mkdir c:\laragon\www\Libea-Actualizado\logs

REM Registrar data e hora de execução
echo. >> %LOG_FILE%
echo Processando fila de emails em %date% %time% >> %LOG_FILE%

REM Executar o script PHP com o parâmetro CLI
%PHP_PATH% %SCRIPT_PATH% cli=1 token=%TOKEN% limite=%LIMITE% >> %LOG_FILE% 2>&1

REM Registrar conclusão
echo Processamento concluído em %date% %time% >> %LOG_FILE%
echo. >> %LOG_FILE%
