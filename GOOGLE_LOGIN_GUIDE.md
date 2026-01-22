# Google OAuth Login Implementation Guide

## 📋 Overview

This implementation provides a complete Google OAuth login endpoint for your Laravel backend that works seamlessly with your Next.js frontend.

## ✅ What Was Implemented

### 1. Database Migration
**File**: `database/migrations/2025_12_22_000000_add_google_id_to_users_table.php`

Added `google_id` column to the users table to store Google ID for future logins.

```bash
php artisan migrate
```

### 2. User Model Update
**File**: `app/Models/User.php`

Updated the fillable array to include:
- `google_id` - Store Google user ID
- `email_verified_at` - Mark email as verified when user signs up via Google

### 3. AuthController Enhancement
**File**: `app/Http/Controllers/AuthController.php`

Added the `googleLogin()` method that:
- Validates incoming request (name, email, google_id)
- Checks if user exists by email
- Creates new user if doesn't exist
- Updates google_id if user exists but doesn't have one set
- Sets `email_verified_at` to current time (email is verified via Google)
- Generates Laravel Sanctum token
- Returns properly formatted JSON response

### 4. Routes Configuration
**File**: `routes/api.php`

The route is already configured:
```php
Route::post('/google-login', [AuthController::class, 'googleLogin']);
```

### 5. CORS Configuration
**Files**: 
- `bootstrap/app.php` - Added HandleCors middleware
- `config/cors.php` - Configured allowed origins for localhost:3000

Allows requests from:
- `localhost:3000`
- `localhost:3001`
- `127.0.0.1:3000`
- `127.0.0.1:3001`

## 🚀 API Endpoint

### POST `/api/google-login`

#### Request Body
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "google_id": "1234567890"
}
```

#### Success Response (200)
```json
{
  "token": "1|abc123def456ghi789jkl...",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "user"
  },
  "message": "success"
}
```

#### Error Response (422 or 500)
```json
{
  "message": "Login gagal",
  "error": "Error description"
}
```

## 🔧 Frontend Integration (Next.js)

### Example Using Fetch API

```javascript
// pages/auth/google-callback.js (or similar)

async function handleGoogleLogin(googleAuthResult) {
  try {
    const response = await fetch('http://localhost:8000/api/google-login', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
      credentials: 'include', // Important for CORS with credentials
      body: JSON.stringify({
        name: googleAuthResult.profileObj.name,
        email: googleAuthResult.profileObj.email,
        google_id: googleAuthResult.profileObj.googleId,
      }),
    });

    if (!response.ok) {
      throw new Error('Login failed');
    }

    const data = await response.json();
    
    // Store token in localStorage or cookie
    localStorage.setItem('auth_token', data.token);
    
    // Store user data
    localStorage.setItem('user', JSON.stringify(data.user));
    
    // Redirect to dashboard
    router.push('/dashboard');
    
  } catch (error) {
    console.error('Google login error:', error);
  }
}
```

### Using Axios

```javascript
import axios from 'axios';

const API = axios.create({
  baseURL: 'http://localhost:8000/api',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
});

async function loginWithGoogle(googleAuthResult) {
  try {
    const { data } = await API.post('/google-login', {
      name: googleAuthResult.profileObj.name,
      email: googleAuthResult.profileObj.email,
      google_id: googleAuthResult.profileObj.googleId,
    });

    localStorage.setItem('auth_token', data.token);
    localStorage.setItem('user', JSON.stringify(data.user));
    
    return data;
  } catch (error) {
    console.error('Google login error:', error.response?.data);
    throw error;
  }
}
```

## 🔑 Using the Token in Protected Requests

Add the token to Authorization header:

```javascript
// Using fetch
const response = await fetch('http://localhost:8000/api/profile', {
  headers: {
    'Authorization': `Bearer ${token}`,
    'Accept': 'application/json',
  },
});

// Using axios interceptor
API.interceptors.request.use((config) => {
  const token = localStorage.getItem('auth_token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});
```

## 📊 User Flow

1. User clicks "Login with Google" button in Next.js
2. Google OAuth dialog appears
3. User authorizes and Google returns auth result
4. Frontend sends POST request to `/api/google-login` with user data
5. Backend checks if user exists:
   - **If new user**: Creates account with role='user' and marks email as verified
   - **If existing user**: Updates google_id if not already set
6. Backend generates Sanctum token
7. Frontend receives token and user data
8. Frontend stores token and redirects to dashboard
9. Frontend uses token for all subsequent requests

## 🛡️ Security Notes

1. **Password Handling**: New users get a random 16-character hashed password (never used for login)
2. **Email Verification**: Email is automatically marked as verified for Google OAuth users
3. **Token Expiration**: Sanctum tokens are typically long-lived, configure in `.env` if needed
4. **HTTPS**: In production, ensure HTTPS is used for all API calls
5. **CORS**: Only allow trusted origins in production

## 🔧 Configuration in Production

### Update CORS Origins

Edit `config/cors.php` for production:

```php
'allowedOrigins' => [
    'https://yourdomain.com',
    'https://www.yourdomain.com',
],
```

### Environment Variables

In `.env`, ensure:
```
API_URL=https://api.yourdomain.com
FRONTEND_URL=https://yourdomain.com
```

## ⚙️ Optional Configurations

### Customize Token Name

In `AuthController.php`, change token name:
```php
$token = $user->createToken('your-custom-name')->plainTextToken;
```

### Add Role-Based Permissions

Extend the response with user permissions:
```php
'user' => [
    'id' => $user->id,
    'name' => $user->name,
    'email' => $user->email,
    'role' => $user->role,
    'permissions' => $user->getPermissions() // If using permissions
],
```

### Multiple Login Methods

The endpoint works alongside your existing login/register:
- `/api/login` - Traditional email/password
- `/api/register` - Create new account
- `/api/google-login` - Google OAuth

## 🐛 Troubleshooting

### CORS Error
- Check `config/cors.php` includes your frontend origin
- Ensure `bootstrap/app.php` has HandleCors middleware
- Verify frontend sends correct headers

### Token Not Working
- Ensure token is sent as: `Authorization: Bearer {token}`
- Check token hasn't expired
- Verify user route has `auth:sanctum` middleware

### User Not Being Created
- Check validation errors in response
- Ensure all required fields are sent (name, email, google_id)
- Verify migration was run: `php artisan migrate`

## 📚 Related Documentation

- [Laravel Sanctum](https://laravel.com/docs/sanctum)
- [CORS in Laravel](https://laravel.com/docs/cors)
- [Google OAuth Documentation](https://developers.google.com/identity/protocols/oauth2)

---

**Last Updated**: December 22, 2024
