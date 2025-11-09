<?php
session_start();
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<?php if (isset($_GET['timeout']) && $_GET['timeout'] == 1): ?>
    <div class="timeout-message">⏰ Votre session a expiré. Veuillez vous reconnecter.</div>
<?php endif; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El-Hamhama</title>
    <link rel="shortcut icon" type="image/x-icon" href="img/logo.png">
    <link rel="stylesheet" href="inscription.css">
</head>

<body>
    <div class="container" id="container">
        <div class="form-container sign-up">
            <form action="register.php" method="post" >
                <h1>Create Account</h1>
                <input type="text" id="name" placeholder="Nom" name="name">
                <input type="text" id="prenom" placeholder="prenom" name="pn">
                <textarea id="adresse" name="adresse" rows="3" cols="42" placeholder="Adresse"></textarea>
                <input type="tel" id="telephone" name="telephone" placeholder="Téléphone">
                <input type="email" id="email" placeholder="Email" name="email">
                <input type="password" id="password" placeholder="Password" name="password">
                <input type="submit" value="Sign Up">
            </form>
        </div>
        <div id="error-toast" class="<?= $error ? 'show' : '' ?>">
        <img src="error_icon.png" alt="error icon" class="toast-icon">
        <span><?= htmlspecialchars($error) ?></span>
        </div>

        

        <div class="form-container sign-in">
            <form action="login.php" method="post" >
                <h1>Sign In</h1>
                <input type="email" placeholder="Email" name="name" required>
                <input type="password" placeholder="Password" id="password2" name="password">
                <input type="submit" value="log In">
            </form>
        </div>
        <script src="script.js"></script>
        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Welcome Back!</h1>
                    <p>Enter your personal details to use all of site features</p>
                    <button class="hidden" id="login">log In</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Hello, Friend!</h1>
                    <p name="affich">Register with your personal details to use all of site features</p>
                    <button class="hidden" id="register">Sign Up</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        //inscription 
        const container = document.getElementById('container');
        const registerBtn = document.getElementById('register');
        const loginBtn = document.getElementById('login');

        registerBtn.addEventListener('click', () => {
            container.classList.add("active");
        });

        loginBtn.addEventListener('click', () => {
            container.classList.remove("active");
        });
    </script>
    <script>
    // hide the toast as soon as user starts typing anywhere
    document.querySelectorAll('input, textarea').forEach(el => {
        el.addEventListener('input', () => {
        const toast = document.getElementById('error-toast');
        if (toast) toast.classList.remove('show');
        });
    });
    </script>


</body>

</html>