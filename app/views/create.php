<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Crear Usuario</title>
</head>
<body>
<div>
    <h1>Crear Usuario</h1>
    <form method="post">
        <div>
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" required><br>
        </div>
        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required><br>
        </div>
        <div>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required><br>
        </div>
        <div>
            <a href="?controller=user&action=index">CANCELAR</a>
            <button type="submit">Crear</button>
    </form>
</div>
</body>
</html>