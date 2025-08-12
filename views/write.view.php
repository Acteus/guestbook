<?php require('views/partials/heading.php'); ?>

<body>
    <div class="book-container">
        <div class="book-paper paper-shadow-left">
            <?php require('views/partials/left-page.php'); ?>
        </div>
        <div class="book-paper paper-shadow-right">
            <div class="paper-content">
                <form class="message-form">
                    <h2>Say Hello!</h2>
                    <label for="name">Name:</label>
                    <input type="text" name="name" required>
                    <label for="message">Message:</label>
                    <textarea name="message" required></textarea>
                </form>
                <small>Avoid using offensive language</small>
            </div>
        </div>
    </div>


    <?php require('views/partials/nav.php') ?>

    <script src="scripts/index.js" type="module"></script>
</body>


<?php require('views/partials/footer.php'); ?>