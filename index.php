<?php
$file_path = "user.json";
$errors = [];
$success_message = "";

if(isset($_POST['register'])){
    $name = trim($_POST['name'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";
    $confirm = $_POST['confirm_password'] ?? "";

    if($name === ''){
        $errors['name'] = "Name is required";
    }
    if($email === ''){
        $errors['email'] = "Email is required";
    }
    if($password === ''){
        $errors['password'] = "Password is required";
    }
    if($confirm === ''){
        $errors['confirm_password'] = "Confirm the password";
    }

    if($password && strlen($password) < 8){
        $errors['password'] = "Password must be at least 8 characters long";
    }

    if($password !== $confirm){
        $errors["confirm_password"] = "Passwords do not match";
    }

    $users = [];
    if(empty($errors) && file_exists($file_path)){
        $data = file_get_contents($file_path);
        if($data === false){
            $errors["file_error"] = "Unable to read storage file";
        } else {
            $users = json_decode($data, true) ?? [];
        }

        foreach($users as $u){
            if($u['email'] === $email){
                $errors['email'] = "This email is already registered";
                break;
            }
        }
    }

    if(empty($errors)){
        $users[] = [
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];

        if(file_put_contents($file_path, json_encode($users, JSON_PRETTY_PRINT)) === false){
            $errors['file_error'] = "Failed to write to storage file";
        } else {
            $success_message = "Registration successful";
            $_POST = [];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Register Here 👇</h1>

    <?php if (!empty($errors['file_error'])): ?>
        <div class="alert alert-error"><?= $errors['file_error'] ?></div>
    <?php endif; ?>

    <?php if ($success_message): ?>
        <div class="alert alert-success"><?= $success_message ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php">

        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
            <div class="error"><?= $errors['name'] ?? '' ?></div>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            <div class="error"><?= $errors['email'] ?? '' ?></div>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password">
            <div class="error"><?= $errors['password'] ?? '' ?></div>
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password">
            <div class="error"><?= $errors['confirm_password'] ?? '' ?></div>
        </div>

        <button type="submit" name="register">Create Account</button>
    </form>
</div>

</body>
</html>
