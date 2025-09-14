<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Text-to-Speech</title>
</head>
<body>
    <h1>Text-to-Speech com Laravel</h1>
    <form action="{{ route('tts.generate') }}" method="POST">
        @csrf
        <textarea name="text" placeholder="Digite seu texto aqui" rows="5" cols="50"></textarea><br>
        <button type="submit">Gerar Áudio</button>
    </form>

    @if(session('audio'))
        <h2>Resultado:</h2>
        <audio controls>
            <source src="{{ session('audio') }}" type="audio/mpeg">
        </audio>
    @endif
</body>
</html>