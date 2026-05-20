<?php
session_start();

$correct_username = 'admin';
$correct_password = 'admin123';
$error_message = '';
$success = '';

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header('Location: admin.php');
    exit;
}

if (isset($_POST['login'])) {
    if (isset($_POST['username']) && $_POST['username'] === $correct_username && isset($_POST['password']) && $_POST['password'] === $correct_password) {
        $_SESSION['loggedin'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $error_message = 'Incorrect password. Please try again.';
    }
}

$content = [
    'hero_title' => '',
    'hero_subtitle' => '',
    'hero_description' => ''
];

if (file_exists('content.json')) {
    $stored = json_decode(file_get_contents('content.json'), true);
    if (is_array($stored)) {
        $content = array_merge($content, $stored);
    }
}

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin']) {
    if (isset($_POST['save'])) {
        $new_content = [
            'hero_title' => trim($_POST['hero_title']),
            'hero_subtitle' => trim($_POST['hero_subtitle']),
            'hero_description' => trim($_POST['hero_description'])
        ];

        file_put_contents('content.json', json_encode($new_content, JSON_PRETTY_PRINT));
        $content = $new_content;
        $success = 'Content updated!';
    }
} else {
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Login</title>
        <link rel="stylesheet" href="style.css">
        <style>
            body{
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .login-box {
                width: 300px;
                padding: 20px;
                border: 1px solid #ccc;
                border-radius: 5px;
                background: #f9f9f9;
            }
            
            input[type="text"], input[type="password"] {
                width: 100%;
                padding: 10px;
                margin: 8px 0;
                border: 1px solid #ccc;
                border-radius: 4px;
            }
            
            button {
                width: 100%;
                padding: 10px;
                background: #222;
                color: white;
                border: none;
                border-radius: 4px;
                cursor: pointer;
                margin-top: 10px;
            }
        
        </style>
    </head>
    <body>
        <div class="login-box">
            <h2 style="text-align: center; margin-bottom: 20px;">Admin Login</h2>';

    if ($error_message) {
        echo '<p style="color: red;">' . htmlspecialchars($error_message) . '</p>';
    }

    echo '<form method="POST">
                <label for="username">Username:</label>
                <input type="text" name="username" placeholder="Enter username" required>
                <br>
                <label for="password">Password:</label>
                <input type="password" name="password" placeholder="Enter password" required>
                <br>
                <button type="submit" name="login">Login</button>
            </form>
        </div>
    </body>
    </html>';
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Portfolio</title>
    <link rel="stylesheet" href="style.css">
    <style>

        body { 
            padding: 20px;
            background: #f4f4f4; 
        }
        .admin-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 20px; 
        }
        .logout-link { 
            text-decoration: none; 
            padding: 8px 14px; 
            background: #222; 
            color: white; 
            border-radius: 5px; }
        .success { 
            margin-bottom: 16px; 
            color: #0a7; 
        }
        .container label { 
            display: block; 
            margin: 12px 0 6px; 
        }
        .container input, .container textarea { 
            width: 100%; 
            padding: 10px; 
            margin-bottom: 10px; 
            border: 1px solid #ccc; 
            border-radius: 4px; 
        }
        .container button { 
            padding: 10px 18px; 
            background: #222; 
            color: white; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <div class="admin-header">
            <h1>Edit Hero Section</h1>
            <a class="logout-link" href="admin.php?logout=1">Logout</a>
        </div>

        <?php if ($success) echo '<div class="success">' . htmlspecialchars($success) . '</div>'; ?>

        <form method="POST">
            <label>Your Name:</label>
            <input type="text" name="hero_title" value="<?php echo htmlspecialchars($content['hero_title']); ?>" required>

            <label>Your Role (Subtitle):</label>
            <input type="text" name="hero_subtitle" value="<?php echo htmlspecialchars($content['hero_subtitle']); ?>" required>

            <label>Description:</label>
            <textarea name="hero_description" required><?php echo htmlspecialchars($content['hero_description']); ?></textarea>

            <button type="submit" name="save">Save Changes</button>
        </form>
    </div>
</body>
</html>
