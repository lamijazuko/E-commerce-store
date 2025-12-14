<?php
/**
 * Authentication Routes
 * Handles login, register, logout, and session management
 */

// POST /api/auth/register - Register new user
Flight::route('POST /api/auth/register', function() {
    try {
        require_once __DIR__ . '/../../middleware/ValidationMiddleware.php';
        
        $data = ValidationMiddleware::validateJson(
            ['name', 'email', 'password'],
            [
                'email' => ['email' => true],
                'password' => ['min' => 6]
            ]
        );
        
        if ($data === null) {
            return; // ValidationMiddleware already sent response
        }
        
        $service = new AuthService();
        $result = $service->register($data);
        
        Flight::json([
            'data' => $result['user'],
            'token' => $result['token'],
            'message' => 'User registered and logged in successfully'
        ], 201);
    } catch (Exception $e) {
        Flight::json(['error' => true, 'message' => $e->getMessage()], 400);
    }
});

// POST /api/auth/login - Login user
Flight::route('POST /api/auth/login', function() {
    try {
        require_once __DIR__ . '/../../middleware/ValidationMiddleware.php';
        
        $data = ValidationMiddleware::validateJson(
            ['email', 'password'],
            ['email' => ['email' => true]]
        );
        
        if ($data === null) {
            return; // ValidationMiddleware already sent response
        }
        
        $service = new AuthService();
        $result = $service->login($data['email'], $data['password']);
        
        Flight::json([
            'data' => $result['user'],
            'token' => $result['token'],
            'message' => 'Login successful'
        ], 200);
    } catch (Exception $e) {
        Flight::json(['error' => true, 'message' => $e->getMessage()], 401);
    }
});

// POST /api/auth/logout - Logout user
Flight::route('POST /api/auth/logout', function() {
    try {
        $service = new AuthService();
        $service->logout();
        
        Flight::json(['message' => 'Logout successful'], 200);
    } catch (Exception $e) {
        Flight::json(['error' => true, 'message' => $e->getMessage()], 400);
    }
});

// GET /api/auth/me - Get current authenticated user
Flight::route('GET /api/auth/me', function() {
    try {
        $service = new AuthService();
        $user = $service->getCurrentUser();
        
        if (!$user) {
            Flight::json([
                'error' => true,
                'message' => 'Not authenticated'
            ], 401);
            return;
        }
        
        Flight::json(['data' => $user], 200);
    } catch (Exception $e) {
        Flight::json(['error' => true, 'message' => $e->getMessage()], 401);
    }
});

