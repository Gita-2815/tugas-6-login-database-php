<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Page</title>

<style>
body {
    font-family: Arial;
    background-color: #f5f5f5;
}

.container {
    width: 500px;
    margin: 100px auto;
}

label {
    font-weight: bold;
}

input {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
}

button {
    width: 100%;
    padding: 10px;
    background-color: red; /* ungu */
    color: white;
    border: none;
    font-weight: bold;
}

button:hover {
    background-color: #3c096c;
}
</style>
</head>

<body>
<div class="container">
    <form action="checklogin.php" method="POST">

        <label>Username</label>
        <input type="text" name="username" placeholder="username" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="password" required>

        <button type="submit">LOGIN</button>
    </form>
</div>
</body>
</html>