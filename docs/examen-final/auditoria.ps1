# EXF-0068. Ejecutar desde la raiz de PREVERIX.
$ErrorActionPreference = 'Stop'
Set-Location (Resolve-Path "$PSScriptRoot\..\..")
$php = 'C:\xampp\php\php.exe'
$phpunit = "$env:USERPROFILE\Downloads\phpunit-11.5.57.phar"
Write-Output 'EXF-0068 | 1. PHPUnit y busqueda de llamadas al modelo en tests/'
& $php $phpunit --no-configuration --do-not-cache-result tests
if ($LASTEXITCODE -ne 0) { throw 'Revisar el resultado de PHPUnit.' }
$patron = 'gemini\s*\(|generateContent|generativelanguage|GEMINI_API_KEY|curl_exec|https?://|procesar\s*\('
$archivos = Get-ChildItem tests -Recurse -File -Filter '*.php'
$hallazgos = @($archivos | Select-String -Pattern $patron)
Write-Output "Patron: $patron"
Write-Output "Archivos PHP: $($archivos.Count). Coincidencias: $($hallazgos.Count)"
$hallazgos | Select-Object Path,LineNumber | Format-Table
Write-Output '2. Historial Git. Solo se muestran identificadores de commit.'
$prefijo = 'AI' + 'za'
Write-Output "git log --all -p -S $prefijo"
$commits = @(git log --all -p -S $prefijo --format='REVISION %H' | Where-Object { $_ -match '^REVISION [a-f0-9]{40}$' })
if ($LASTEXITCODE -ne 0) { throw 'Error al revisar el historial.' }
Write-Output "Commits con cambios del prefijo: $($commits.Count)"
$commits
Write-Output '3. SHOW GRANTS de PHP y MCP. Se omiten datos de autenticacion.'
@"
<?php
require 'app/base.php';
foreach (rows('SHOW GRANTS') as `$fila) {
    echo preg_replace('/ IDENTIFIED .*/i', '', current(`$fila)), PHP_EOL;
}
"@ | & $php -d "session.save_path=$env:TEMP"
if ($LASTEXITCODE -ne 0) { throw 'Fallo al consultar la cuenta PHP.' }
@"
import sys
sys.path.insert(0, 'mcp')
from servidor import consultar
for row in consultar('SHOW GRANTS', ()):
    print(next(iter(row.values())).split(' IDENTIFIED')[0])
"@ | & .\.venv\Scripts\python.exe -
if ($LASTEXITCODE -ne 0) { throw 'Fallo al consultar la cuenta MCP.' }
Write-Output '4. Abrir en incognito y comprobar el codigo DEMO-F-EXF-0068'
Write-Output 'https://pout-rhyme-safari.ngrok-free.dev/extraer.php?id=16'
