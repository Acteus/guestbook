<?php require('views/partials/heading.php'); ?>

<body>
    <div class="book-container">
        <div class="book-paper paper-shadow-left">
            <div class="paper-content">
                <h1><?= $pageTitle ?></h1>
                <p>
                    <?= $pageDescription ?>
                </p>
                <p>In order to leave a message, you need to</p>
                <button class='sign-in-btn'><a href="/guestbook/signin">Sign In</a></button>
            </div>
        </div>
        <div class="book-paper paper-shadow-right">
            <div class="paper-content">
                <form class="message-form">
                    <h2>Say Hello!</h2>
                    <label for="name">Name:</label>
                    <input type="text" name="name" id="name" required>
                    <label for="message">Message:</label>
                    <p class="warning">Avoid using offensive language</p>
                    <textarea name="message" id="message" required></textarea>
                    <button type="submit">Submit Message</button>
                </form>
            </div>
        </div>
    </div>


    <?php require('views/partials/nav.php') ?>
</body>


<?php require('views/partials/footer.php'); ?>