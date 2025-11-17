<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <div>
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/blog">Blog</a>
        <a href="/contact">Contact</a>
        <a href="/project">Project</a>

        <h1>Halaman Blog</h1>
        @foreach ($posts as $post)
        <article class="space-y-2 text-[2em] text-black">
            <h2><a href="/blog/{{ $post->slug }}">{{ $post->title }}</a></h2>
            <p>{{ $post->body }}</p>
            <p>{{ $post->created_at->diffForHumans() }}</p>
        </article>
        @endforeach
    </div>
</body>
</html>