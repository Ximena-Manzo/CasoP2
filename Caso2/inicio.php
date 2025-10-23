<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8">
		<title>Inicio</title>
		<head>

		<style>
			body {
			font-family: Century Gothic, Arial;
			font-size: 20px;
			color: #6F91BF;
		}

			button[type="submit"] {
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

		button[type="submit"]:hover {
			background-color: #76B0AB;
			color: black;
		}

		#regresar {
			background-color: #9AC4DB;
			color: black;
			border-radius: 8px;
			font-family: Century Gothic, Arial;
			font-size: 20px;
			border:none;
			text-decoration: none;
			font-weight: bold;
			margin-left: 550px;
		}
		#regresar:hover {
			background-color: #7AA3C2;

		}
		</style>

	</head>
<body>

<!-- Bienvenida al usuario -->

<?php 
session_start();

if(isset($_SESSION['user'])) {
	echo "<h1>Bienvenida: " .$_SESSION['user']."</h1>";

//Cerrar sesión

if (isset($_POST['logout'])) {
	unset($_SESSION['user']);
	setcookie('user', '', time() -3600);
	header("Location: login.php");
}

//Muestra boton de cerrar sesión
echo '
		<form method="POST">
		<button type="submit" name="logout">Cerrar</button>
		</form>';

//Muestra boton de regreso al login
} else {
	echo "<h1>No tienes acceso a esta página, tienes que iniciar sesión</h1>";
	echo '	<div>
	<a id="regresar"href="login.php">Dirígete al login </a>
			</div>';
}

?>

</body>
</html>