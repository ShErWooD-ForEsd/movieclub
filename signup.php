<?php
$name = '';
$movie = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $movie = $_POST['movie'] ?? '';

    if (trim($name) === '') {
        $errors['user'] = "Name is required";
    }
    if (trim($movie) === '') {
        $errors['email'] = "Movie is required";
    }
    if (empty($errors)) {
        $query_string = '?ok=1&name=' . urlencode($name) . '&movie=' . urlencode($movie);
        header('Location: signup.php' . $query_string);
        exit;
    }
    echo $movie;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <?php require __DIR__ . '/includes/bootstrapcdnlinks.php'; ?>
</head>

<body class="m-1 p-1 text-bg-dark">
    <?php require __DIR__ . '/includes/navigation.php'; ?>
    <div class="text-bg-light m-3 p-3">

        <?php if ($errors): ?>
            <div class="alert alert-danger">
                Please fix:
                <ul class="mb-0">
                    <?php foreach ($errors as $msg): ?>
                        <li> <?= $msg; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <label>Name:</label>
            <input type="text" name="name" id="name" value=<?= $name ?>></br></br>
            <label>Favorite</br>Movie:</label>
            <input type="movie" name="movie" id="movie" value=<?= $movie ?>></br></br>
            <input type="submit" name="submit" id="submit">
        </form>

    </div>
    <div>
        <p><?php if ($_POST) var_dump($_POST) ?></p>

        <?php if (isset($_GET['ok']) && $_GET['ok'] === '1'): ?>
            <div class="alert alert-success">
                Thanks <?= $_GET['name'] ?>, we've added your favorite movie <?= $_GET['movie'] ?> to our club list.
            </div>
        <?php endif; ?>
</body>

</html>