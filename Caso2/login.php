<?php
session_start();

if(isset($_SESSION['user'])) {
	header("Location: inicio.php");
}

//Variables vacias
$usuario_guardado = '';
$contrasena_guardada =  '';


//Recuerda al usuario y contraseña
if (isset($_COOKIE['usuario'])) { 
	$usuario_guardado = $_COOKIE['usuario'];
}

if (isset($_COOKIE['contrasena'])) {
	$contrasena_guardada = $_COOKIE['contrasena'];
}

//Verificar las credenciales
	if (isset($_POST['enviar'])) {
		$usuario = $_POST['usuario'];
		$contrasena = $_POST['contrasena'];

		if ($usuario == 'macarena' AND $contrasena == '1234') {
			$_SESSION['user'] = $usuario;

			//CHECKBOX ACTIVADO
			if (isset($_POST['cajita'])) {
				setcookie('usuario',$usuario, time()+300);
				setcookie('contrasena',$contrasena, time()+300);
			} else {

			//CHECKBOX DESACTIVADO
				setcookie('usuario', '', time()-300);
				setcookie('contrasena', '', time()-300);
			}

			header("Location: inicio.php");
		}else {
			header("Location: error.php");
		}

	}
 ?> 

<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8">
		<title>Login</title>


	<style>
		body {
			font-family: Century Gothic, Arial;
			font-size: 20px;
		}

		input[type="submit"] {
			background-color: #C1E2E3;
			color: black;
			margin-top: 50px;
			margin-left: 600px;
			border-radius: 8px;
			font-family: Century Gothic, Arial;
			font-size: 20px;
			border:none;
			height: 30px;
			width: 100px;
			font-weight: bold;
		}

		input[type="submit"]:hover {
			background-color: #76B0AB;
			color: black;
		}
		h1{
			font-family: Century Gothic, Arial;
			color: #1F8BB8;
			font-size: 34px;
			font-weight: bold;
			text-align: center;
			margin-top: 100px;
		}
		div {
			border-radius: 10px;
			background-color: #D5EEF7;
			margin-top: 100px;
			margin-left: 500px;
			height: 150px;
			width: 300px;
		}


	</style>

	</head>


<body>

<h1>
	Inicia Sesión
</h1>

	<div>
	<form action="" method="POST">
		<label>Usuario:</label>

		<!-- Si detecta cookie de usuario se escribe en el formulario -->

		<input type="text" name="usuario"
		<?php

		if ($usuario_guardado != '') {
			echo 'value="'. $usuario_guardado . '"';
		}
		?>>
		<br>
		<br>
		<label>Contraseña:</label>

		<!-- Si detecta cookie de contraseña se escribe en el formulario -->

		<input type="password" name="contrasena"
		<?php 
		if ($usuario_guardado != '') {
			echo 'value="'. $contrasena_guardada . '"';
		}
		?>>
		<br>
		<br>
		<label>
			<!-- Marca automaticamente el checkbox si es que se dejo activado -->
			<input type="checkbox" name="cajita"
			<?php if ($usuario_guardado != '') {
				echo 'checked'; 
			}
		?>> Recordarme
		</label>
		<br>
		</div>
		<input type="submit" name="enviar" value="Ingresar">
	</form>


</body>
</html>