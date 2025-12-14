<?php
require_once __DIR__ . '/../dao/UserDao.php';
require_once __DIR__ . '/../../middleware/AuthMiddleware.php';

class AuthService {
    private $userDao;
    
    public function __construct() {
        $this->userDao = new UserDao();
    }
    
    /**
     * Register a new user
     * @param array $userData - User registration data (name, email, password)
     * @return array - User data without password
     */
    public function register($userData) {
        // Validation
        if (empty($userData['email'])) {
            throw new Exception("Email is required");
        }
        if (!filter_var($userData['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format");
        }
        if (empty($userData['password'])) {
            throw new Exception("Password is required");
        }
        if (strlen($userData['password']) < 6) {
            throw new Exception("Password must be at least 6 characters");
        }
        if (empty($userData['name'])) {
            throw new Exception("Name is required");
        }
        
        // Check if email already exists
        $existingUser = $this->userDao->getByEmail($userData['email']);
        if ($existingUser) {
            throw new Exception("Email already registered");
        }
        
        // Hash password
        $userData['password'] = password_hash($userData['password'], PASSWORD_DEFAULT);
        
        // Set default role (prevent role escalation)
        $userData['role'] = 'user';
        
        // Create user
        $user = $this->userDao->add($userData);
        unset($user['password']);
        
        // Create session
        AuthMiddleware::login($user);
        
        // Generate API token
        $token = AuthMiddleware::generateToken($user);
        
        return [
            'user' => $user,
            'token' => $token
        ];
    }
    
    /**
     * Authenticate user login
     * @param string $email - User email
     * @param string $password - User password
     * @return array - User data and token
     */
    public function login($email, $password) {
        if (empty($email) || empty($password)) {
            throw new Exception("Email and password are required");
        }
        
        $user = $this->userDao->getByEmail($email);
        if (!$user) {
            throw new Exception("Invalid credentials");
        }
        
        if (!password_verify($password, $user['password'])) {
            throw new Exception("Invalid credentials");
        }
        
        // Prepare user data with role
        $userData = [
            'user_id' => $user['user_id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'address' => $user['address'] ?? '',
            'role' => $user['role'] ?? 'user'
        ];
        
        // Create session
        AuthMiddleware::login($userData);
        
        // Generate API token
        $token = AuthMiddleware::generateToken($userData);
        
        return [
            'user' => $userData,
            'token' => $token
        ];
    }
    
    /**
     * Logout current user
     */
    public function logout() {
        AuthMiddleware::logout();
        return true;
    }
    
    /**
     * Get current authenticated user
     * @return array|null - User data or null if not authenticated
     */
    public function getCurrentUser() {
        return AuthMiddleware::authenticate();
    }
}

