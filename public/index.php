<?php
// public/index.php
// Application Entry Point
// Location: /var/www/WEB-SC-P/public/index.php

// Start session
session_start();

// Set timezone for PHP
date_default_timezone_set('America/Halifax'); // Atlantic Time (Nova Scotia)

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define base path
define('BASE_PATH', dirname(__DIR__));

// Load core classes
require_once BASE_PATH . '/app/core/Database.php';
require_once BASE_PATH . '/app/core/Session.php';
require_once BASE_PATH . '/app/core/Router.php';

// Load controllers
require_once BASE_PATH . '/app/controllers/AuthController.php';
require_once BASE_PATH . '/app/controllers/PostController.php';
require_once BASE_PATH . '/app/controllers/UserController.php';
require_once BASE_PATH . '/app/controllers/AdminController.php';
require_once BASE_PATH . '/app/controllers/SearchController.php';
require_once BASE_PATH . '/app/controllers/PagesController.php';

// Initialize router
$router = new Router();

// ==================== AUTH ROUTES ====================
$router->get('/login', 'AuthController', 'showLogin');
$router->post('/login', 'AuthController', 'login');
$router->get('/register', 'AuthController', 'showRegister');
$router->post('/register', 'AuthController', 'register');
$router->get('/logout', 'AuthController', 'logout');
$router->get('/forgot-password', 'AuthController', 'forgotPassword');
$router->post('/forgot-password/send', 'AuthController', 'sendResetLink');
$router->get('/reset-password', 'AuthController', 'resetPassword');
$router->post('/reset-password/update', 'AuthController', 'updatePassword');

// ==================== HOME/FEED ROUTES ====================
$router->get('/', 'UserController', 'home');
$router->get('/home', 'UserController', 'home');

// ==================== POST ROUTES ====================
$router->post('/post/create', 'PostController', 'create');
$router->post('/post/react', 'PostController', 'react');
$router->post('/post/comment', 'PostController', 'addComment');
$router->get('/post/comments', 'PostController', 'getComments');
$router->get('/post/edit/{id}', 'PostController', 'edit');
$router->post('/post/update', 'PostController', 'update');
$router->post('/post/delete', 'PostController', 'deletePost');

// ==================== PROFILE EDIT ROUTES ====================
$router->get('/profile/edit', 'UserController', 'editProfile');
$router->post('/profile/update', 'UserController', 'updateProfile');

// ==================== USER ROUTES ====================
$router->get('/profile', 'UserController', 'profile');
$router->get('/profile/{id}', 'UserController', 'profile');
$router->post('/user/follow', 'UserController', 'follow');
$router->post('/user/unfollow', 'UserController', 'unfollow');
$router->get('/user/{id}/following', 'UserController', 'following');
$router->get('/user/{id}/followers', 'UserController', 'followers');

// ==================== NOTIFICATION ROUTES ====================
$router->get('/notifications', 'UserController', 'getNotifications');
$router->post('/notifications/read', 'UserController', 'markNotificationRead');
$router->post('/notifications/read-all', 'UserController', 'markAllNotificationsRead');

// ==================== SEARCH ROUTES ====================
$router->get('/search', 'SearchController', 'index');
$router->get('/search/suggestions', 'SearchController', 'suggestions');

// ==================== ADMIN ROUTES ====================
$router->get('/admin/dashboard', 'AdminController', 'dashboard');
$router->post('/admin/approve', 'AdminController', 'approveProfessional');
$router->post('/admin/reject', 'AdminController', 'rejectProfessional');

// ==================== PAGES ROUTES ====================
$router->get('/about', 'PagesController', 'about');
$router->get('/privacy', 'PagesController', 'privacy');
$router->get('/terms', 'PagesController', 'terms');
$router->get('/contact', 'PagesController', 'contact');
$router->post('/contact/submit', 'PagesController', 'submitContact');

// Dispatch the request
$router->dispatch();