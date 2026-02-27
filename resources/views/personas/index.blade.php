<!DOCTYPE html>
<html>
<head>
    <title>Registro de Personas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 400px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }

        h2 {
            text-align: center;
            color: #2c5364;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #2c5364;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background-color: #203a43;
        }

        .success {
            background: #d4edda;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 8px;
        }

        .error {
            background: #f8d7da;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 8px;
        }

        ul {
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Registro de Personas</h2>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="/">
        @csrf
        <input type="text" name="nombre" placeholder="Nombre completo">
        <input type="text" name="cedula" placeholder="Cédula">
        <button type="submit">Registrar</button>
    </form>

    <ul>
        @foreach($personas as $persona)
            <li>{{ $persona->nombre }} - {{ $persona->cedula }}</li>
        @endforeach
    </ul>
</div>

</body>
</html>