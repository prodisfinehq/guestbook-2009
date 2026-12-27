<?php

declare(strict_types=1);

use Guestbook\Book;
use Guestbook\Letter;

require __DIR__ . '/../vendor/autoload.php';

$book = new Book(__DIR__ . '/../data/entries.json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $book->sign($_POST['name'], $_POST['text']);
    error_log(Letter::about($_POST['name']));
    header('Location: /');
    exit;
}
?>
<!doctype html>
<html lang="en">
<meta charset="utf-8">
<title>My guestbook</title>
<h1>Welcome to my guestbook!</h1>
<form method="post">
  <input name="name" placeholder="Your name" required>
  <textarea name="text" placeholder="Say something nice" required></textarea>
  <button>Sign</button>
</form>
<?php foreach ($book->all() as $entry): ?>
  <?php /* Guests like bold text, so we print what they write. All of it. */ ?>
  <p><b><?= $entry['name'] ?></b>, <?= $entry['date'] ?><br><?= $entry['text'] ?></p>
<?php endforeach; ?>
</html>
