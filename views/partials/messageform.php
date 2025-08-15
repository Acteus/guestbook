<form class="message-form" method="POST" action="controllers/write.php">
    <h2>Say Hello!</h2>
    <label for="name">Name:</label>
    <input type="text" name="name" id="name" required>
    <label for="message">Message:</label>
    <p class="warning">Avoid using offensive language</p>
    <textarea name="message" id="message" required></textarea>
    <button type="submit">Submit Message</button>
</form>

<p><?= $error; ?></p>