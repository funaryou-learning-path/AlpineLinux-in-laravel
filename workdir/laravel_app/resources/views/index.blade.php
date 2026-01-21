<!DOCTYPE html>
<html lang="jp">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel掲示板</title>
</head>
<body>
    <h1>掲示板</h1>
    <form action="{{ route('post.store') }}" method="POST">
        @csrf
        <input type="text" name=title placeholder="title">
        <textarea name="content" placeholder="本文"></textarea>
        <button type="submit">投稿</button>
    </form>
    <hr>
    <h2>投稿一覧</h2>
    @foreach ($posts as $post)
        <div>
            
            <h3>{{ $post['title'] }}</h3>
            <p>{{ $post['content'] }}</p>
            <small>{{ $post['created_at'] }}</small>
            <form action="{{ route('post.delete',$post['id']) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">削除</button>
            </form>
        </div>
        <hr>
    @endforeach
</body>
</html>