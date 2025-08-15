@echo off
setlocal
cd /d %~dp0

echo === Criando pastas dev ===
if not exist dev mkdir dev
if not exist dev\diagnostico mkdir dev\diagnostico
if not exist dev\correcoes mkdir dev\correcoes

echo.
echo === Movendo diagnosticos/testes para dev\diagnostico ===
for %%f in (diagnostico-*.php DIAGNOSTICO-*.php debug-*.php teste-*.php) do (
  if exist "%%f" (
    echo movendo: %%f
    move /Y "%%f" "dev\diagnostico" >nul
  )
)

echo.
echo === Movendo correcoes para dev\correcoes ===
for %%f in (CORRECAO-*.php CORREÇÃO-*.php CORRECAO-*.md CORREÇÃO-*.md APLICAR-*.php EXECUTAR-*.php ERROS-CORRIGIDOS*.md) do (
  if exist "%%f" (
    echo movendo: %%f
    move /Y "%%f" "dev\correcoes" >nul
  )
)

echo.
echo === Limpando backups (mantendo apenas .sql mais recente e a pasta mais recente) ===
powershell -NoProfile -ExecutionPolicy Bypass -Command ^
  "$base='backups'; if (Test-Path $base) { " ^
  "  $items = Get-ChildItem $base -Force; " ^
  "  $sql = $items | Where-Object { $_.Extension -eq '.sql' } | Sort-Object LastWriteTime -Descending; " ^
  "  if ($sql.Count -gt 1) { $keep = $sql[0]; $remove = $sql | Select-Object -Skip 1; foreach ($f in $remove) { Remove-Item -LiteralPath $f.FullName -Force } ; Write-Output ('Removed .sql: ' + ($remove | ForEach-Object {$_.Name} -join ', ')); Write-Output ('Kept .sql: ' + $keep.Name) } else { Write-Output 'No extra .sql'; } ; " ^
  "  $dirs = $items | Where-Object { $_.PSIsContainer } | Sort-Object LastWriteTime -Descending; " ^
  "  if ($dirs.Count -gt 1) { $keepDir = $dirs[0]; $removeDirs = $dirs | Select-Object -Skip 1; foreach ($d in $removeDirs) { Remove-Item -LiteralPath $d.FullName -Recurse -Force } ; Write-Output ('Removed dirs: ' + ($removeDirs | ForEach-Object {$_.Name} -join ', ')); Write-Output ('Kept dir: ' + $keepDir.Name) } else { Write-Output 'No extra dirs'; } " ^
  "} else { Write-Output 'backups folder not found'; }"

echo.
echo ✅ Limpeza concluida.
pause