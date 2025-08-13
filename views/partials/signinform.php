<form class='sign-in-form' method="POST" action="controllers/signin.php">
    <h2>Sign In</h2>
    <label for="username">Username: </label>
    <input type="text" name="username" id="username" required>
    <label for="password">Password:</label>
    <input type="password" name="password" id="password" required>
    <button type="submit">Sign In</button>
</form>

<div class="sign-in-below-text">
    <p>Please sign in to leave a message</p>
    <p>Don't have an account? <a href="/guestbook/signup">Sign up</a></p>
</div>