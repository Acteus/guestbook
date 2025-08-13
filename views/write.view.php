<?php require('views/partials/heading.php'); ?>

<body>
    <div class="book-container">
        <div class="book-paper paper-shadow-left">
            <?php require('views/partials/left-page.php'); ?>
        </div>
        <div class="book-paper paper-shadow-right">
            <div class="paper-content">
                <?php require('views/partials/checkIfSignIn.php'); ?>
                <p><?= $error ?></p>
            </div>

        </div>

    </div>


    <?php require('views/partials/nav.php') ?>
</body>


<?php require('views/partials/footer.php'); ?>