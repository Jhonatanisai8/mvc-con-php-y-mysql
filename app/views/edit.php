<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Editar Usuario</title>
</head>
<body>
<div>
    <h1>Editar Usuario</h1>
    <form method="post">
        <label for="nombre">Nombre:</label>
        <div>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($user['nombre']); ?>"
                   required><br>
        </div>

        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>"
                   required><br>
        </div>

        <div>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password"
                   value="<?php echo htmlspecialchars($user['password']); ?>"
                   required><br>
        </div>

        <div>
            <a href="?controller=user&action=index">CANCELAR</a>
            <button type="submit">Actualizar</button>
        </div>
    </form>
</div>
</body>
</html>