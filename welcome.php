    <?php
    if ($_GET['member'] === 'false') {
        header('Location: signup.php');
    }

    ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Welcome</title>
        <?php require __DIR__ . '/includes/bootstrapcdnlinks.php'; ?>
    </head>

    <body class="m-1 p-1 text-bg-dark">
        <?php require __DIR__ . '/includes/navigation.php'; ?>
        <div class="text-bg-light m-3 p-3">
            <h1>Welcome, Movie Club member!</h1>
        </div>
    </body>

    </html>