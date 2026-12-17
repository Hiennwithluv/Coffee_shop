
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once './configs/env.php';
require_once './configs/helper.php';

// Models
require_once PATH_MODEL . 'BaseModel.php';
require_once PATH_MODEL . 'User.php';
require_once PATH_MODEL . 'Product.php';
require_once PATH_MODEL . 'Category.php';
require_once PATH_MODEL . 'Cart.php';
require_once PATH_MODEL . 'Comment.php';

// Controllers
require_once PATH_CONTROLLER . 'HomeController.php';
require_once PATH_CONTROLLER . 'AuthController.php';
require_once PATH_CONTROLLER . 'ProductController.php';
require_once PATH_CONTROLLER . 'CategoryController.php';
require_once PATH_CONTROLLER . 'CartController.php';

// Routes
require_once PATH_ROOT . 'routes/web.php';
