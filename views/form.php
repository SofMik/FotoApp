<div class="auth-form">
<h2 class="h3-form">
    Register to create an account and enable gallery uploads and commenting.</h2>
<div class="auth-form-box"> 
<form method="POST" action="route.php?action=register" class="in-form">
     <label for="username">Login:</label>
     <input type="text" name="username" required>
     <label for="password">Password:</label>
     <input type="password" name="password" required>
     <label for="email">Email:</label>
     <input type="email" name="email" required>
    <button type="submit" class="btn photo-btn">Register</button>
</form>
</div>
<h2 class="h3-form">
    Log in to your account</h2>
<div class="auth-form-box"> 
<form method="POST" action="route.php?action=login" class="in-form">
    <label for="username">Login:</label>
    <input type="text" name="username" required>
    <label for="password">Password: </label>
        <input type="password" name="password" required>
    <button type="submit" class="btn photo-btn">Log In</button>
</form>
</div>
</div>

