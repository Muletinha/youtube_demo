<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>coisa boa</title>
</head>
<body>
    @auth
    <p>Parabens ce ta logado fi</p>
    <form action="/logout" method="POST">
        @csrf
        <button>Logout</button>
    </form>
    <div style="border: 3px solid black;">
        <h2>Faça um novo post</h2>
        <form action="/create-post" method="POST">
            @csrf
            <input type="text" name="title" placeholder="title">
            <textarea name="body" placeholder="body content..."></textarea>
            <button>Salvar post</button>
        </form>
    </div>
    <div style="border: 3px solid black;">
        <h2>Todos os posts</h2>
        @foreach ($posts as $post)
        <div style="background-color: gray; padding: 10px; margin: 10px;">
            <h3>{{ $post['title'] }} by {{ $post->user->name }}</h3>
            {{ $post['body'] }}
            <p><a href="/edit-post/{{ $post->id }}">Editar</a></p>
            <form action="/delete-post/{{ $post->id }}" method="POST">
                @csrf
                @method('DELETE')
                <button>Deletar</button>
            </form>
        </div>
        @endforeach
    </div>
    @else
    <div style="border: 3px solid black;">
        <h2>registro</h2>
        <form action="/register" method="POST">
            @csrf
            <input name="name" type="text" placeholder="nome">
            <input name="email" type="text" placeholder="email">
            <input name="password" type="password" placeholder="senha">
            <button>Registrar</button>
        </form>
    </div>
    <div style="border: 3px solid black;">
        <h2>Login</h2>
        <form action="/login" method="POST">
            @csrf
            <input name="loginname" type="text" placeholder="nome">
            <input name="loginpassword" type="password" placeholder="senha">
            <button>Login</button>
        </form>
    </div>
    @endauth



</body>
</html>