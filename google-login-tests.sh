#!/bin/bash

# Google OAuth Login - cURL Test Examples
# Usage: bash google-login-tests.sh

API_URL="http://localhost:8000/api"

# Colors for output
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

echo -e "${BLUE}==================================${NC}"
echo -e "${BLUE}Google OAuth Login API Tests${NC}"
echo -e "${BLUE}==================================${NC}\n"

# Test 1: New User Google Login
echo -e "${YELLOW}Test 1: New User Google Login${NC}"
curl -X POST "$API_URL/google-login" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john.doe@example.com",
    "google_id": "1234567890"
  }' | jq .
echo -e "\n"

# Test 2: Existing User Google Login (should update google_id if empty)
echo -e "${YELLOW}Test 2: Existing User Google Login${NC}"
curl -X POST "$API_URL/google-login" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john.doe@example.com",
    "google_id": "1234567890"
  }' | jq .
echo -e "\n"

# Test 3: Another New User
echo -e "${YELLOW}Test 3: Another New User${NC}"
curl -X POST "$API_URL/google-login" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Jane Smith",
    "email": "jane.smith@example.com",
    "google_id": "9876543210"
  }' | jq .
echo -e "\n"

# Test 4: Missing Required Fields (should fail)
echo -e "${YELLOW}Test 4: Missing Required Fields (Expected 422 Error)${NC}"
curl -X POST "$API_URL/google-login" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User"
  }' | jq .
echo -e "\n"

# Test 5: Invalid Email (should fail)
echo -e "${YELLOW}Test 5: Invalid Email (Expected 422 Error)${NC}"
curl -X POST "$API_URL/google-login" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "invalid-email",
    "google_id": "1111111111"
  }' | jq .
echo -e "\n"

echo -e "${GREEN}==================================${NC}"
echo -e "${GREEN}Tests Complete!${NC}"
echo -e "${GREEN}==================================${NC}"
