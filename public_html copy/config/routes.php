<?php
// config/routes.php
use App\Helpers\Router;

// ==================== ПУБЛИЧНЫЕ СТРАНИЦЫ ====================
Router::add('GET', 'index', 'PageController@index');
Router::add('GET', 'services', 'ServiceController@catalog');
Router::add('GET', 'service/{id}', 'ServiceController@show');
Router::add('GET', 'masters', 'MasterController@list');
Router::add('GET', 'master/{id}', 'MasterController@profile');
Router::add('GET', 'branches', 'BranchController@map');
Router::add('GET', 'reviews', 'ReviewController@list');
Router::add('GET', 'bonuses', 'BonusController@index');
Router::add('GET', 'ref', 'BonusController@referral');

// ==================== АВТОРИЗАЦИЯ ====================
Router::add('GET', 'login', 'AuthController@loginForm');
Router::add('POST', 'login', 'AuthController@login');
Router::add('GET', 'logout', 'AuthController@logout');
Router::add('GET', 'register', 'AuthController@registerForm');
Router::add('POST', 'register', 'AuthController@register');

// ==================== ЗАПИСЬ (4 ШАГА) ====================
Router::add('GET', 'booking/step1', 'RequestController@step1');
Router::add('POST', 'booking/step1', 'RequestController@step1Post');
Router::add('GET', 'booking/step2', 'RequestController@step2');
Router::add('POST', 'booking/step2', 'RequestController@step2Post');
Router::add('GET', 'booking/step3', 'RequestController@step3');
Router::add('POST', 'booking/step3', 'RequestController@step3Post');
Router::add('GET', 'booking/step4', 'RequestController@step4');
Router::add('POST', 'booking/submit', 'RequestController@submit');

// ==================== ЛИЧНЫЙ КАБИНЕТ КЛИЕНТА ====================
Router::add('GET', 'account', 'AccountController@dashboard');
Router::add('GET', 'account/requests', 'AccountController@requests');
Router::add('GET', 'account/request/{id}', 'AccountController@requestDetail');
Router::add('GET', 'account/garage', 'AccountController@garage');
Router::add('GET', 'account/garage/add', 'AccountController@addCarForm');
Router::add('POST', 'account/garage/add', 'AccountController@addCar');
Router::add('GET', 'account/garage/edit/{id}', 'AccountController@editCarForm');
Router::add('POST', 'account/garage/edit/{id}', 'AccountController@editCar');
Router::add('GET', 'account/bonuses', 'AccountController@bonuses');
Router::add('GET', 'account/reviews', 'AccountController@reviews');
Router::add('POST', 'account/review/add', 'AccountController@addReview');
Router::add('GET', 'account/settings', 'AccountController@settings');
Router::add('POST', 'account/settings', 'AccountController@updateSettings');
Router::add('GET', 'account/share/{order_id}', 'ShareController@show');
Router::add('POST', 'share/generate', 'ShareController@generate');

// ==================== ЧАТ (AJAX) ====================
Router::add('POST', 'chat/send', 'ChatController@send');
Router::add('GET', 'chat/poll/{order_id}', 'ChatController@poll');

// ==================== МАГАЗИН ====================
Router::add('GET', 'shop', 'ShopController@catalog');
Router::add('GET', 'product/{id}', 'ShopController@product');
Router::add('GET', 'cart', 'ShopController@cart');
Router::add('POST', 'cart/add', 'ShopController@addToCart');
Router::add('POST', 'cart/update', 'ShopController@updateCart');
Router::add('GET', 'checkout', 'ShopController@checkout');
Router::add('POST', 'checkout', 'ShopController@checkout');
Router::add('GET', 'shop/order/{id}', 'ShopController@order');

// ==================== АДМИН-ПАНЕЛЬ ФИЛИАЛА ====================
Router::add('GET', 'branch', 'BranchController@dashboard');
Router::add('GET', 'branch/requests', 'BranchController@requests');
Router::add('GET', 'branch/request/{id}', 'BranchController@requestEdit');
Router::add('POST', 'branch/request/update', 'BranchController@updateRequest');
Router::add('GET', 'branch/schedule', 'BranchController@schedule');
Router::add('GET', 'branch/masters', 'BranchController@masters');
Router::add('POST', 'branch/masters', 'BranchController@masters');        // <-- ДОБАВЛЕНО
Router::add('GET', 'branch/services', 'BranchController@services');
Router::add('POST', 'branch/service/save', 'BranchController@saveService');
Router::add('GET', 'branch/stock', 'BranchController@stock');
Router::add('POST', 'branch/stock', 'BranchController@stock');            // <-- ДОБАВЛЕНО
Router::add('GET', 'branch/reports', 'BranchController@reports');
Router::add('GET', 'branch/settings', 'BranchController@settings');
Router::add('POST', 'branch/settings', 'BranchController@updateSettings');

// ==================== ЛИЧНЫЙ КАБИНЕТ МАСТЕРА ====================
Router::add('GET', 'master', 'MasterController@dashboard');
Router::add('GET', 'master/order/{id}', 'MasterController@orderDetail');
Router::add('POST', 'master/report/upload', 'MasterController@uploadReport');
Router::add('POST', 'master/price/update', 'MasterController@updatePrice');
Router::add('GET', 'master/reviews', 'MasterController@reviews');
Router::add('GET', 'master/schedule', 'MasterController@schedule');

// ==================== ГЛОБАЛЬНАЯ АДМИН-ПАНЕЛЬ ====================
Router::add('GET', 'admin', 'AdminController@dashboard');
Router::add('GET', 'admin/branches', 'AdminController@branches');
Router::add('POST', 'admin/branches', 'AdminController@branches');        // <-- ДОБАВЛЕНО
Router::add('GET', 'admin/users', 'AdminController@users');
Router::add('GET', 'admin/staff', 'AdminController@staff');
Router::add('POST', 'admin/staff', 'AdminController@staff');              // <-- ДОБАВЛЕНО
Router::add('GET', 'admin/settings', 'AdminController@settings');
Router::add('POST', 'admin/settings', 'AdminController@updateSettings');
Router::add('GET', 'admin/analytics', 'AdminController@analytics');
Router::add('GET', 'admin/reviews', 'ReviewController@moderate');
Router::add('POST', 'admin/reviews', 'ReviewController@moderate');
Router::add('GET', 'admin/orders', 'AdminController@orders');