
<?php
session_start();

$controller = $_GET['controller'] ?? 'auth';
$action = $_GET['action'] ?? 'loginForm';

// Sécurité basique sur le nom du contrôleur
$controllerName = ucfirst(strtolower($controller)) . 'Controller';
$controllerFile = __DIR__ . '/../controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
	require_once $controllerFile;
	if (class_exists($controllerName)) {
		$ctrl = new $controllerName();
		if (method_exists($ctrl, $action)) {
			// Récupérer les données POST ou GET pour les actions store/update/login
			$data = $_POST ?: $_GET;
			if (in_array($action, ['store', 'update', 'login', 'signup'])) {
				if ($action === 'update') {
					$id = $_GET['id'] ?? null;
					if ($id !== null) {
						$ctrl->$action($id, $data);
					} else {
						echo "ID manquant pour la mise à jour.";
					}
				} else {
					$ctrl->$action($data);
				}
			} elseif ($controllerName === 'NotificationController' && $action === 'markAllRead') {
				$ctrl->markAllRead();
			} else {
				// Pour les autres actions, passer l'id si présent
				$id = $_GET['id'] ?? null;
				if ($id !== null) {
					$ctrl->$action($id);
				} else {
					$ctrl->$action();
				}
			}
		} else {
			echo "Action non trouvée.";
		}
	} else {
		echo "Contrôleur non trouvé.";
	}
} else {
	echo "Page non trouvée.";
}
?>
