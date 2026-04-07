<!DOCTYPE html>
<html>
<head>
    <title>Registro</title>
</head>
<body>

<h2>Registro de Usuario</h2>

<form method="post" action="http://localhost/ci4/escuela/save">

    <input type="text" name="matricula" placeholder="Matrícula" required><br><br>

    <input type="text" name="name" placeholder="Nombre" required><br><br>

    <input type="text" name="firstname" placeholder="Apellido Paterno" required><br><br>

    <input type="text" name="lastname" placeholder="Apellido Materno" required><br><br>

    <input type="password" name="password" placeholder="Contraseña" required><br><br>

    <select name="role" required>
        <option value="1">Profesor</option>
        <option value="2">Alumno</option>
    </select><br><br>

    <button type="submit">Registrar</button>

</form>


</body>
</html>
