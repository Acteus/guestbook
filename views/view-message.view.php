<?php require('partials/heading.php'); ?>

<body>
    <div class="book-container">
        <div class="book-paper paper-shadow-left">
            <?php require('partials/left-page.php'); ?>
        </div>
        <div class="book-paper paper-shadow-right">
            <div class="paper-content">
                <h2>Guest Messages</h2>

                <?php if (empty($userMessages)): ?>
                    <p>No messages yet. Be the first to write something!</p>
                <?php else: ?>
                    <div class="messages-container">
                        <?php foreach ($userMessages as $message): ?>
                            <div class="message-card">
                                <h4><?= htmlspecialchars($message['name']) ?></h4>
                                <p class="message-text"><?= htmlspecialchars($message['message']) ?></p>

                                <div class="message-action">
                                    <?php if ((int)$userId === $message['user_id']): ?>
                                        <form action="controllers/delete.php" method="POST">
                                            <input type="hidden" name="message_id" value="<?= $message['id'] ?>">
                                            <button type="submit" class="delete-button">Delete</button>
                                        </form>
                                        <div>
                                            <form action="controllers/edit.php" method="POST" class="edit-form">
                                                <div>
                                                    <input type="text" placeholder="Edit your message" name="updated-message" value="<?= htmlspecialchars($message['message']) ?>"></input>
                                                </div>
                                                <input type="hidden" name="message_id" value="<?= $message['id'] ?>">
                                                <div><button type="submit" class="edit-button">Edit</button></div>
                                            </form>
                                        </div>

                                    <?php endif; ?>
                                </div>
                                <small class="message-date">
                                    <?= isset($message['created_at']) ? date('M j, Y g:i A', strtotime($message['created_at'])) : 'Recently' ?>
                                </small>
                            </div>

                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <?php require('partials/nav.php') ?>
</body>

<?php require('partials/footer.php'); ?>