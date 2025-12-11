# PowerShell script to login and perform authenticated API requests

# Define variables
$loginUrl = "http://127.0.0.1:8000/login"
$profileUpdateUrl = "http://127.0.0.1:8000/update-profile"

# Login credentials
$formData = @{
    email = "officialtestuser@example.com"
    password = "TestPassword123!"
}

# Create a session variable to store cookies
$session = New-Object Microsoft.PowerShell.Commands.WebRequestSession

# Perform login POST request
$loginResponse = Invoke-WebRequest -Uri $loginUrl -Method POST -Body $formData -WebSession $session -UseBasicParsing

if ($loginResponse.StatusCode -eq 200 -or $loginResponse.StatusCode -eq 302) {
    Write-Host "Login successful."

    # Data for profile update
    $updateData = @{
        name = "Updated Official User"
        email = "officialtestuser@example.com"
    }

    # Update profile with authenticated session
    $updateResponse = Invoke-WebRequest -Uri $profileUpdateUrl -Method POST -Body $updateData -WebSession $session -UseBasicParsing

    if ($updateResponse.StatusCode -eq 200 -or $updateResponse.StatusCode -eq 302) {
        Write-Host "Profile update successful."
    } else {
        Write-Host "Profile update failed with status code: $($updateResponse.StatusCode)"
        Write-Host "Response content: $($updateResponse.Content)"
    }
} else {
    Write-Host "Login failed with status code: $($loginResponse.StatusCode)"
    Write-Host "Response content: $($loginResponse.Content)"
}
