param(
    [Parameter(Mandatory)] [string] $Php,
    [Parameter(Mandatory)] [string] $Mongod,
    [string] $PhpIni
)

$ErrorActionPreference = 'Stop'
$phpPath = (Resolve-Path -LiteralPath $Php).Path
$mongoPath = (Resolve-Path -LiteralPath $Mongod).Path
$phpOptions = @()
if ($PhpIni) {
    $phpOptions = @('-c', (Resolve-Path -LiteralPath $PhpIni).Path)
}

$nonce = [guid]::NewGuid().ToString('N')
$tempRoot = (Resolve-Path -LiteralPath ([IO.Path]::GetTempPath())).Path
$run = Join-Path $tempRoot "comparamarket-test-$nonce"
$data = Join-Path $run 'data'
$log = Join-Path $run 'mongod.log'
New-Item -ItemType Directory -Path $run | Out-Null
New-Item -ItemType Directory -Path $data | Out-Null

$listener = [Net.Sockets.TcpListener]::new([Net.IPAddress]::Loopback, 0)
$listener.Start()
try {
    $port = $listener.LocalEndpoint.Port
} finally {
    $listener.Stop()
}

$variables = @{
    COMPARAMARKET_TEST_RUN = $run
    COMPARAMARKET_TEST_PORT = [string] $port
    MONGODB_URI = "mongodb://127.0.0.1:${port}/?directConnection=true&serverSelectionTimeoutMS=500"
    MONGODB_DATABASE = "cmp_test_$nonce"
}
$original = @{}
$server = $null
$exitCode = 1
$project = Split-Path -Parent $PSScriptRoot
Push-Location -LiteralPath $project
try {
    foreach ($name in $variables.Keys) {
        $original[$name] = [Environment]::GetEnvironmentVariable($name, 'Process')
        [Environment]::SetEnvironmentVariable($name, $variables[$name], 'Process')
    }

    $server = Start-Process -FilePath $mongoPath -ArgumentList @(
        '--bind_ip', '127.0.0.1', '--port', $port, '--replSet', "cm-test-$nonce",
        '--setParameter', 'enableTestCommands=1', '--dbpath', ('"' + $data + '"'), '--logpath', ('"' + $log + '"')
    ) -PassThru -WindowStyle Hidden

    for ($attempt = 0; $attempt -lt 80; $attempt++) {
        if ($server.HasExited) {
            throw "MongoDB se detuvo al iniciar. Revisa $log."
        }
        if ((Test-Path -LiteralPath $log) -and (Select-String -LiteralPath $log -SimpleMatch '"msg":"Waiting for connections"' -Quiet)) {
            break
        }
        Start-Sleep -Milliseconds 250
    }
    if ($attempt -eq 80) {
        throw "MongoDB no inició a tiempo. Revisa $log."
    }

    & $phpPath @phpOptions vendor/bin/pest --compact --do-not-cache-result
    $exitCode = $LASTEXITCODE
} finally {
    if ($server -and -not $server.HasExited) {
        Stop-Process -Id $server.Id
        $server.WaitForExit()
    }
    foreach ($name in $original.Keys) {
        [Environment]::SetEnvironmentVariable($name, $original[$name], 'Process')
    }
    Pop-Location
    $resolvedRun = (Resolve-Path -LiteralPath $run).Path
    if ($exitCode -eq 0 -and $resolvedRun -eq (Join-Path $tempRoot "comparamarket-test-$nonce")) {
        Remove-Item -LiteralPath $resolvedRun -Recurse -Force
    } elseif ($exitCode -ne 0) {
        Write-Host "Archivos temporales de diagnóstico: $resolvedRun"
    }
}
exit $exitCode
