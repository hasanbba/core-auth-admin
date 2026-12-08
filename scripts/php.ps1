[CmdletBinding()]
param(
    [Parameter(ValueFromRemainingArguments = $true)]
    [string[]]$PhpArguments
)

Set-StrictMode -Version Latest
$ErrorActionPreference = 'Stop'
$targetPhp = 'C:\newserver\xampp2\php\php.exe'

if (-not (Test-Path -LiteralPath $targetPhp -PathType Leaf)) {
    Write-Error "Target PHP executable was not found: $targetPhp"
    exit 2
}

& $targetPhp @PhpArguments
$phpExitCode = $LASTEXITCODE
exit $phpExitCode
