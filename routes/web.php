<?php
declare(strict_types=1);

$r = new Router();

// ---------- Front office ----------
$r->add('GET',  '',               'ProductController', 'index');
$r->add('GET',  'product',        'ProductController', 'show');
$r->add('GET',  'login',          'UserController',    'loginForm');
$r->add('POST', 'login',          'UserController',    'login');
$r->add('GET',  'register',       'UserController',    'registerForm');
$r->add('POST', 'register',       'UserController',    'register');
$r->add('POST', 'logout',         'UserController',    'logout');
$r->add('GET',  'cart',           'CartController',    'index');
$r->add('POST', 'order/checkout', 'OrderController',   'checkout', 'client');
$r->add('GET',  'order',          'OrderController',   'show',     'client');
$r->add('GET',  'orders',         'OrderController',   'mine',     'client');

// ---------- API REST (JSON, appelée en AJAX) ----------
$r->add('GET',    'api/product',     'ProductController', 'apiShow');
$r->add('GET',    'api/products',    'ProductController', 'apiList');
$r->add('GET',    'api/check-email', 'UserController',    'apiCheckEmail');
$r->add('GET',    'api/cart',        'CartController',    'apiShow');
$r->add('POST',   'api/cart',        'CartController',    'apiAdd');
$r->add('PUT',    'api/cart',        'CartController',    'apiUpdate');
$r->add('DELETE', 'api/cart',        'CartController',    'apiRemove');

// ---------- Back office ----------
$r->add('GET',  'admin',                 'AdminOrderController',    'dashboard', 'admin');
$r->add('GET',  'admin/products',        'AdminProductController',  'index',     'admin');
$r->add('GET',  'admin/products/form',   'AdminProductController',  'form',      'admin');
$r->add('POST', 'admin/products/save',   'AdminProductController',  'save',      'admin');
$r->add('POST', 'admin/products/delete', 'AdminProductController',  'delete',    'admin');
$r->add('GET',  'admin/categories',        'AdminCategoryController', 'index',   'admin');
$r->add('POST', 'admin/categories/save',   'AdminCategoryController', 'save',    'admin');
$r->add('POST', 'admin/categories/delete', 'AdminCategoryController', 'delete',  'admin');
$r->add('GET',  'admin/orders',          'AdminOrderController',    'index',     'admin');
$r->add('GET',  'admin/order',           'AdminOrderController',    'show',      'admin');
$r->add('POST', 'admin/order/status',    'AdminOrderController',    'status',    'admin');

return $r;
