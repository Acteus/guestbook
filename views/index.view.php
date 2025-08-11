<?php require('views/partials/heading.php'); ?>

<body>
    <div class="book-container">
        <div class="book-paper paper-shadow-left">
            <div class="paper-content">
                <h1>Welcome to My Guestbook</h1>
                <p>
                    You can write a message or explore what others have written.
                </p>
            </div>
        </div>
        <div class="book-paper paper-shadow-right">
            <div class="paper-content">
                <h1>About</h1>
                <p class="about-description">
                    This Dynamic Guestbook is a simple web application built using PHP, HTML, and CSS. Visitors can write a message and read messages left by others. </br></br>
                    I created this project to practice my PHP basics, including working with forms, handling data, and displaying content dynamically.
                </p>
            </div>

        </div>
    </div>


    <nav>
        <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#">Write Message</a></li>
            <li><a href="#">View Messages</a></li>
        </ul>
    </nav>

    <script src="scripts/index.js" type="module"></script>
</body>


<?php require('views/partials/footer.php'); ?>