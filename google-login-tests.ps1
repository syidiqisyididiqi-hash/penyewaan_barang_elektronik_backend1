# Google OAuth Login - PowerShell Test Examples
# Usage: .\google-login-tests.ps1

$API_URL = "http://localhost:8000/api"
$ContentType = "application/json"

Write-Host "=================================" -ForegroundColor Blue
Write-Host "Google OAuth Login API Tests" -ForegroundColor Blue
Write-Host "=================================" -ForegroundColor Blue
Write-Host ""

# Test 1: New User Google Login
Write-Host "Test 1: New User Google Login" -ForegroundColor Yellow
$body1 = @{
    name = "John Doe"
    email = "john.doe@example.com"
    google_id = "1234567890"
} | ConvertTo-Json

$response1 = Invoke-WebRequest -Uri "$API_URL/google-login" `
    -Method POST `
    -ContentType $ContentType `
    -Body $body1 `
    -UseBasicParsing

Write-Host $response1.Content | ConvertFrom-Json | ConvertTo-Json -Depth 10
Write-Host ""

# Test 2: Existing User Google Login
Write-Host "Test 2: Existing User Google Login (Same email)" -ForegroundColor Yellow
$body2 = @{
    name = "John Doe"
    email = "john.doe@example.com"
    google_id = "1234567890"
} | ConvertTo-Json

$response2 = Invoke-WebRequest -Uri "$API_URL/google-login" `
    -Method POST `
    -ContentType $ContentType `
    -Body $body2 `
    -UseBasicParsing

Write-Host $response2.Content | ConvertFrom-Json | ConvertTo-Json -Depth 10
Write-Host ""

# Test 3: Another New User
Write-Host "Test 3: Another New User" -ForegroundColor Yellow
$body3 = @{
    name = "Jane Smith"
    email = "jane.smith@example.com"
    google_id = "9876543210"
} | ConvertTo-Json

$response3 = Invoke-WebRequest -Uri "$API_URL/google-login" `
    -Method POST `
    -ContentType $ContentType `
    -Body $body3 `
    -UseBasicParsing

Write-Host $response3.Content | ConvertFrom-Json | ConvertTo-Json -Depth 10
Write-Host ""

# Test 4: Missing Required Fields (should fail)
Write-Host "Test 4: Missing Required Fields (Expected 422 Error)" -ForegroundColor Yellow
$body4 = @{
    name = "Test User"
} | ConvertTo-Json

try {
    $response4 = Invoke-WebRequest -Uri "$API_URL/google-login" `
        -Method POST `
        -ContentType $ContentType `
        -Body $body4 `
        -UseBasicParsing
    Write-Host $response4.Content | ConvertFrom-Json | ConvertTo-Json -Depth 10
} catch {
    Write-Host "Error (Expected):" -ForegroundColor Red
    Write-Host $_.Exception.Response.StatusCode
    Write-Host $_.ErrorDetails.Message
}
Write-Host ""

# Test 5: Invalid Email (should fail)
Write-Host "Test 5: Invalid Email (Expected 422 Error)" -ForegroundColor Yellow
$body5 = @{
    name = "Test User"
    email = "invalid-email"
    google_id = "1111111111"
} | ConvertTo-Json

try {
    $response5 = Invoke-WebRequest -Uri "$API_URL/google-login" `
        -Method POST `
        -ContentType $ContentType `
        -Body $body5 `
        -UseBasicParsing
    Write-Host $response5.Content | ConvertFrom-Json | ConvertTo-Json -Depth 10
} catch {
    Write-Host "Error (Expected):" -ForegroundColor Red
    Write-Host $_.Exception.Response.StatusCode
    Write-Host $_.ErrorDetails.Message
}
Write-Host ""

Write-Host "=================================" -ForegroundColor Green
Write-Host "Tests Complete!" -ForegroundColor Green
Write-Host "=================================" -ForegroundColor Green
