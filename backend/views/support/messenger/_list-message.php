<?php foreach ($messages as $message) { ?>
    <?= $this->render('_message', [
        'message' => $message,
        'right' => $message['admin_id'] === $message['author_id']
    ]) ?>
<?php } ?>