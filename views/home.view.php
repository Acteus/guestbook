<?php require('views/partials/heading.php'); ?>

<body>
    <div class="book-container">
        <div class="book-paper paper-shadow-left">
            <?php require('views/partials/left-page.php'); ?>
        </div>
        <div class="book-paper paper-shadow-right">
            <div class="paper-content">
                <h1>About</h1>
                <p class="about-description">
                    This Dynamic Guestbook is a simple web application built using PHP, HTML, and CSS. Visitors can write a message and read messages left by others. </br></br>
                    I created this project to practice my PHP basics, including working with forms, handling data, and displaying content dynamically.
                </p>
                <p  class="my-name">made by <a href="https://github.com/maryannintech" target="_blank">maryannintech</a></p>
            </div>

        </div>
    </div>


    <?php require('views/partials/nav.php') ?>

    <script src="scripts/index.js" type="module"></script>
</body>


<?php require('views/partials/footer.php'); ?>