<?php

require_once 'config.php';
require_once 'usuario.php';

$usuarioObj = new Usuario($conn);

$method = $_SERVER['REQUEST_METHOD'];

$endpoint = $_SERVER['PATH_INFO'];

header('Content-Type: application/json');

switch ($method) {
	case 'GET':
		if($endpoint === '/usuarios'){
			$usuarios = $usuarioObj->getAllUsuarios();
			echo json_encode($usuarios);
		} elseif (preg_match('/^\/usuarios\/(\d+)$/', $endpoint, $matches)) {
			$usuarioId = $matches[1];
			$usuario = $usuarioObj->getUsuarioById($usuarioId);
			echo json_encode($usuario);
		}
	break;
	case 'POST':
		if($endpoint === '/usuarios'){
			$data = json_decode(file_get_contents('php://input'), true);
			$result = $usuarioObj->addUsuario($data);
			echo $result;
		} elseif ($endpoint === '/login') {
			$data = json_decode(file_get_contents('php://input'), true);
			$result = $usuarioObj->loginUsuario($data);
			echo $result;
		}
	break;
	case 'DELETE':
		if($endpoint === '/usuarios'){
			$data = json_decode(file_get_contents('php://input'), true);
			$result = $usuarioObj->deleteUsuario($data);
			echo $result;
		} else {
			http_response_code(404);
			echo json_encode([
				"error" => "Endpoint no encontrado"
			]);
		}
	break;
	default:
		header('Allow: GET, POST, DELETE');
		http_response_code(405);
		echo json_encode([
			'error' => 'Método no permitido'
		]);
	break;
}
?>