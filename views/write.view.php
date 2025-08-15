<?php require('partials/heading.php'); ?>

<body>
    <div class="book-container">
        <div class="book-paper paper-shadow-left">
            <?php require('partials/left-page.php'); ?>
        </div>
        <div class="book-paper paper-shadow-right">
            <div class="paper-content">
                <?php require('partials/checkIfSignIn.php'); ?>
                <?php if (isset($error) && !empty($error)): ?>
                    <div class="error-message">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>

    </div>


    <?php require('partials/nav.php') ?>
</body>


<?php require('partials/footer.php'); ?>