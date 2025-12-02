<?php
header('Content-Type: application/json');
session_start();

// Setup PDO connection
$dsn = 'mysql:host=localhost;dbname=sbj_pos_db;charset=utf8mb4';
$username = 'root';
$password = '';
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$action = $_POST['action'] ?? $_GET['action'] ?? ($input['action'] ?? ''); // request action to check POST, GET, and JSON input

// getting a user currently logged in
function getUser() {
    return $_SESSION['user'] ?? '';
}

switch ($action) {

    // case for logging a user in the system
    case 'loginUser':
        $username = trim($input['username'] ?? '');
        $password = trim($input['password'] ?? '');

        $stmt = $pdo->prepare('SELECT * FROM sbj_user_accounts WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        // if not yet registered or not an admin
        if (!$admin) {
            echo json_encode(['success' => false, 'message' => 'Invalid username or password.']);
            exit;
        }

        // checks if the account is suspended
        if ($admin['account_status'] === 'Suspended') {
            echo json_encode(['success' => false, 'message' => 'Your account is currently suspended.']);
            exit;
        }

        // verifies is the password is correct
        if (!password_verify($password, $admin['password'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid username or password.']);
            exit;
        }

        // stores data in session
        $_SESSION['admin'] = [
            'user_id' => $admin['user_id'],
            'username' => $admin['username'],
            'first_name' => $admin['first_name'],
            'last_name' => $admin['last_name'],
            'is_superadmin' => (bool)$admin['is_superadmin']
        ];

        // identifies if the user is an superadmin/admin
        $role = $admin['is_superadmin'] ? 'Super Admin' : 'Admin';
        echo json_encode(['success' => true, 'message' => "Welcome, $role {$admin['first_name']}!"]);
        break;


    // case for registering a user in the system
    case 'registerUser':

        $first_name = trim($input['first_name'] ?? '');
        $last_name = trim($input['last_name'] ?? '');
        $username = trim($input['username'] ?? '');
        $password = trim($input['password'] ?? '');

        // checks if there is an empty field
        if (!$first_name || !$last_name || !$username || !$password) {
            echo json_encode(['success' => false, 'message' => 'All fields are required.']);
            break;
        }

        // check if the username already exists
        $stmt = $pdo->prepare('SELECT user_id FROM sbj_user_accounts WHERE username = ?');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Username already exists.']);
            break;
        }

        // sets is_superadmin to zero when registering a new user
        $is_superadmin = 0;
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare('INSERT INTO sbj_user_accounts (first_name, last_name, username, password, is_superadmin, account_status, date_added) VALUES (?, ?, ?, ?, ?, "active", NOW())');
        $success = $stmt->execute([$first_name, $last_name, $username, $hashed_password, $is_superadmin]);

        echo json_encode(['success' => $success, 'message' => $success ? 'New admin successfully added.' : 'Failed to insert new admin to the database.'
        ]);
        break;


    // case for getting all the users in the database
    case 'getAllUsers':

        // get search from JSON input
        $search = trim($input['search'] ?? '');


        // if search has input, filter user display 
        if ($search) {
            $stmt = $pdo->prepare('SELECT * FROM sbj_user_accounts WHERE first_name LIKE ? OR last_name LIKE ? OR username LIKE ? ORDER BY date_added ASC');
            $stmt->execute(["%$search%", "%$search%", "%$search%"]);
        } else {
            $stmt = $pdo->prepare('SELECT * FROM sbj_user_accounts ORDER BY date_added ASC');
            $stmt->execute();
        }

        // fetch all system users
        $system_users = $stmt->fetchAll();
        echo json_encode(['success' => true, 'users' => $system_users]);
        break;


    // case for updating user account status
    case 'updateUserStatus':

        // get user id ad set status
        $user_id = intval($input['user_id'] ?? 0);
        $new_status = $input['status'] === 'Suspended' ? 'Suspended' : 'Active';

        // updates the user account status inside the database
        $stmt = $pdo->prepare('UPDATE sbj_user_accounts SET account_status = ? WHERE user_id = ?');
        $success = $stmt->execute([$new_status, $user_id]);
        echo json_encode(['success' => $success]);
        break;


    // case for adding a new menu
    case 'addNewMenu':

        // get inputs from the user
        $product_name = $_POST['product_name'] ?? '';
        $product_price = $_POST['product_price'] ?? '';
        $product_category = $_POST['product_category'] ?? '';
        $added_by = $_SESSION['admin']['user_id'] ?? null;

        // checks if there is an empty field
        if (!$product_name || !$product_price || !$product_category) {
            echo json_encode(['success' => false, 'message' => 'All fields are required.']);
            exit;
        }

        // checks if the image is uploaded correctly
        if (!isset($_FILES['product_image']) || $_FILES['product_image']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'message' => 'Please upload a valid image.']);
            exit;
        }

        // sets the image directory
        $target_dir = 'img/';
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        // sets the filename
        $filename = time() . '_' . basename($_FILES['product_image']['name']);
        $target_file = $target_dir . $filename;

        // move the image to the target directory
        if (!move_uploaded_file($_FILES['product_image']['tmp_name'], $target_file)) {
            echo json_encode(['success' => false, 'message' => 'Error uploading image.']);
            exit;
        }

        // inserts the product to the database
        $stmt = $pdo->prepare("INSERT INTO sbj_products 
            (product_name, product_price, product_category, product_image_path, added_by) 
            VALUES (?, ?, ?, ?, ?)");
        $success = $stmt->execute([$product_name, $product_price, $product_category, $filename, $added_by]);
        echo json_encode(['success' => $success, 'message' => $success ? 'Product added successfully!' : 'Database insert failed.']);
        break;


    // case for getting all the menu in the database
    case 'getAllMenu':
        $stmt = $pdo->prepare("SELECT sbj_products.*, sbj_user_accounts.username AS added_by_name FROM sbj_products INNER JOIN sbj_user_accounts ON sbj_products.added_by = sbj_user_accounts.user_id ORDER BY sbj_products.product_id ASC");
        $stmt->execute();
        $products = $stmt->fetchAll();
        echo json_encode(['success' => true, 'products' => $products]);
        break;


    // case for saving the order from the customer
    case 'saveOrder':

        $orders = $input['orders'] ?? [];
        $total = $input['total'] ?? 0;
        $paid = $input['paid'] ?? 0;
        $change = $input['change'] ?? 0;
        $cashier_id = $_SESSION['admin']['user_id'] ?? '';
        $date_created = date('Y-m-d H:i:s');

        $stmt = $pdo->prepare("INSERT INTO sbj_orders (order_items, total_amount, paid_amount, change_amount, cashier_id, date_created) 
            VALUES (?, ?, ?, ?, ?, ?)");
        $success = $stmt->execute([json_encode($orders), $total, $paid, $change, $cashier_id, $date_created]);
        echo json_encode(['success' => $success, 'date' => $date_created]);
        break;


    // case for retrieving all transactions made
    case 'getAllTransactions':

        // date filters
        $start = $_POST['start'] ?? '';
        $end = $_POST['end'] ?? '';


        $query = "SELECT sbj_orders.*, sbj_user_accounts.username AS cashier_name FROM sbj_orders INNER JOIN sbj_user_accounts ON sbj_orders.cashier_id = sbj_user_accounts.user_id WHERE 1";
        $params = [];

        // handles date filtering
        if ($start && $end) {
            $query .= " AND DATE(sbj_orders.date_created) BETWEEN ? AND ?";
            $params = [$start, $end];
        }

        $query .= " ORDER BY sbj_orders.order_id ASC";
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $transactions = $stmt->fetchAll();
        echo json_encode(['success' => true, 'transactions' => $transactions]);
        break;


    // case for logging the user out of the system
    case 'logoutUser':
        session_unset();
        session_destroy();
        echo json_encode(['success' => true]);
        break;


    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action.']);
        break;
}
