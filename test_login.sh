#!/bin/bash

# Test Maddela Login Fix
# This script tests the login functionality for both Cabarroguis and Maddela

echo "============================================"
echo "Testing QSU Virtual Tour Login System"
echo "============================================"

# Test credentials
CAB_EMAIL="superadmin2025@gmail.com"
CAB_PASSWORD="SuperAdmin@2025"
MAD_EMAIL="superadminmaddela2025@gmail.com"
MAD_PASSWORD="SuperAdminMaddela@2025"

BASE_URL="http://localhost/QSU_VIRTUAL_TOUR_2025"

echo ""
echo "1. Testing Cabarroguis Login..."
curl -s -c /tmp/cookies_cab.txt -X POST "$BASE_URL/login" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "email=$CAB_EMAIL&password=$CAB_PASSWORD" \
  -w "\nStatus: %{http_code}\n" | head -20

echo ""
echo "2. Testing Maddela Login..."
curl -s -c /tmp/cookies_mad.txt -X POST "$BASE_URL/login" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "email=$MAD_EMAIL&password=$MAD_PASSWORD" \
  -w "\nStatus: %{http_code}\n" | head -20

echo ""
echo "3. Testing Cabarroguis Dashboard Access..."
curl -s -b /tmp/cookies_cab.txt "$BASE_URL/superadmin/dashboard" \
  -w "\nStatus: %{http_code}\n" | head -20

echo ""
echo "4. Testing Maddela Dashboard Access..."
curl -s -b /tmp/cookies_mad.txt "$BASE_URL/superadmin/maddela/dashboard" \
  -w "\nStatus: %{http_code}\n" | head -20

echo ""
echo "============================================"
echo "Login Test Complete"
echo "============================================"
