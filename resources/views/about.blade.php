<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div>
        <a href="/">Home</a>
        <a href="/about">About</a>
       <a href="/blog">Blog</a>
        <a href="/contact">Contact</a>
        <a href="/project">Project</a>

        <h1>Halaman About</h1>
        <div>
            <h3>Nama : {{ $user->name }}</h3>
            <h3>email : {{ $email->email }}</h3>
        </div>
    </div>
</body>
</html>