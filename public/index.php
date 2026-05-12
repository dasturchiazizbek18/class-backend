<?php
// MUHIM: Klasslar sessiya boshlanishidan oldin yuklanishi shart!
require_once 'Book.php';
require_once 'Library.php';

session_start();

$errors = []; // Xatolarni yig'ish uchun massiv
$debug_data = []; // Siz xohlagan massiv ko'rinishidagi ma'lumotlar

if (!isset($_SESSION['library'])) {
    $_SESSION['library'] = new Library();
}
$myLibrary = $_SESSION['library'];

// Kitob qo'shish tugmasi bosilganda
if (isset($_POST['add_book'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $year = (int)$_POST['year'];
    $page = (int)$_POST['page'];

    // Debug uchun yuborilgan ma'lumotlarni massivga olamiz
    $debug_data = $_POST;

    // Cheklovlar (Validatsiya)
    if ($year < 1900) {
        $errors[] = "Kitob eski! 1900-yildan oldingi kitoblarni qo'shib bo'lmaydi.";
    }
    
    if ($page > 1500) {
        $errors[] = "Kitob juda katta! 1500 sahifadan ortiq kitob qabul qilinmaydi.";
    }

    // Agar xatolar bo'lmasa, kitobni qo'shamiz
    if (empty($errors)) {
        $newBook = new Book($title, $author, $year, $page);
        $myLibrary->addBook($newBook);
    }
}

// O'chirish bosilganda
if (isset($_POST['remove_author'])) {
    $myLibrary->removeBook($_POST['remove_author']);
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Kutubxona Validatsiya</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: 20px auto; }
        .error-box { color: red; background: #ffeeee; padding: 10px; border: 1px solid red; margin-bottom: 10px; }
        .debug-box { background: #f0f0f0; padding: 15px; border-radius: 5px; font-family: monospace; white-space: pre; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        input { padding: 8px; width: 200px; }
        button { padding: 8px 15px; background: #007bff; color: white; border: none; cursor: pointer; }
        .btn-del { background: #dc3545; }
    </style>
</head>
<body>

    <!-- 2-rasmdagi kabi massivni ekranga chiqarish -->
    <?php if (!empty($debug_data)): ?>
        <div class="debug-box">
Array
(
<?php foreach ($debug_data as $key => $value): ?>
    [<?php echo $key; ?>] => <?php echo $value; ?>

<?php endforeach; ?>
)
        </div>
    <?php endif; ?>

    <!-- Xatoliklarni chiqarish -->
    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <?php foreach ($errors as $error): ?>
                <p>⚠️ <?php echo $error; ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <input type="text" name="title" placeholder="Kitob nomi" required>
            <input type="text" name="author" placeholder="Muallif" required>
            <input type="number" name="year" placeholder="Yil (min 1950)" required>
            <input type="number" name="page" placeholder="Sahifa (max 400)" required>
            <button type="submit" name="add_book">Qo'shish</button>
        </div>
    </form>

    <hr>

    <h3>Kutubxona ro'yxati:</h3>
    <?php foreach ($myLibrary->listAll() as $book): ?>
        <p>
            <?php echo $book->getSummary(); ?>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="remove_author" value="<?php echo $book->getAuthor(); ?>">
                <button type="submit" class="btn-del">O'chirish</button>
            </form>
        </p>
    <?php endforeach; ?>

</body>
</html>