<?php
namespace App\Controllers;
use App\Models\ClientModel;
use App\Models\ConfigModel;
use App\Models\AppointmentModel;
use App\Helpers\Response;


use App\Middlewares\AuthMiddleware;

class ConfiguracionController {
    public function index() {
        global $global_config;
        AuthMiddleware::checkAdmin();
        
        $configModel = new ConfigModel();

        $servicios = $configModel->getServicios();
        $colaboradores = $configModel->getColaboradores();
        $especialidades = $configModel->getEspecialidades();
        $premios = $configModel->getPremios();
        
        require_once __DIR__ . '/../../resources/views/admin/configuracion.php';
    }

    /**
     * Procesa acciones de configuración (CRUD de servicios, personal, etc.)
     */
    public function handleAction() {
        global $global_config;
        \App\Middlewares\AuthMiddleware::checkAdmin();
        $configModel = new ConfigModel();
        $method = $_SERVER['REQUEST_METHOD'];

        try {
            if ($method === 'POST') {
                $action = $_POST['action'] ?? '';
                if ($action == 'update_config') {
                    // Definir la raíz del proyecto para el guardado físico
                    $projectRoot = dirname(dirname(__DIR__)); // Sube de app/controllers a la raíz
                    $physicalPath = $projectRoot . '/public/assets/images/business_branding/';
                    $dbPath = 'assets/images/business_branding/'; // Ruta para la función url()
                    
                    // Asegurar que la carpeta existe físicamente
                    if (!is_dir($physicalPath)) {
                        mkdir($physicalPath, 0755, true);
                    }

                    // Manejar Logo
                    $logoFile = $this->handleFileUpload('logo_file', $physicalPath, 'logo');
                    if ($logoFile) {
                        // Borrar archivo viejo si existe físicamente
                        if (!empty($global_config['logo']) && strpos($global_config['logo'], 'http') !== 0) {
                            $oldFile = $projectRoot . '/public/' . $global_config['logo'];
                            if (file_exists($oldFile)) unlink($oldFile);
                        }
                        $_POST['logo'] = $dbPath . basename($logoFile);
                    } elseif (isset($_POST['remove_logo']) && $_POST['remove_logo'] == '1') {
                        // Borrar archivo viejo al eliminar
                        if (!empty($global_config['logo']) && strpos($global_config['logo'], 'http') !== 0) {
                            $oldFile = $projectRoot . '/public/' . $global_config['logo'];
                            if (file_exists($oldFile)) unlink($oldFile);
                        }
                        $_POST['logo'] = null;
                    } else {
                        $_POST['logo'] = !empty($_POST['logo_url']) ? $_POST['logo_url'] : ($global_config['logo'] ?? null);
                    }
                    
                    // Manejar Favicon
                    $faviconFile = $this->handleFileUpload('favicon_file', $physicalPath, 'favicon');
                    if ($faviconFile) {
                        if (!empty($global_config['favicon']) && strpos($global_config['favicon'], 'http') !== 0) {
                            $oldFile = $projectRoot . '/public/' . $global_config['favicon'];
                            if (file_exists($oldFile)) unlink($oldFile);
                        }
                        $_POST['favicon'] = $dbPath . basename($faviconFile);
                    } elseif (isset($_POST['remove_favicon']) && $_POST['remove_favicon'] == '1') {
                        if (!empty($global_config['favicon']) && strpos($global_config['favicon'], 'http') !== 0) {
                            $oldFile = $projectRoot . '/public/' . $global_config['favicon'];
                            if (file_exists($oldFile)) unlink($oldFile);
                        }
                        $_POST['favicon'] = null;
                    } else {
                        $_POST['favicon'] = !empty($_POST['favicon_url']) ? $_POST['favicon_url'] : ($global_config['favicon'] ?? null);
                    }
                    
                    // Manejar Icono
                    $iconFile = $this->handleFileUpload('icon_file', $physicalPath, 'icon');
                    if ($iconFile) {
                        if (!empty($global_config['icono']) && strpos($global_config['icono'], 'http') !== 0) {
                            $oldFile = $projectRoot . '/public/' . $global_config['icono'];
                            if (file_exists($oldFile)) unlink($oldFile);
                        }
                        $_POST['icono'] = $dbPath . basename($iconFile);
                    } elseif (isset($_POST['remove_icono']) && $_POST['remove_icono'] == '1') {
                        if (!empty($global_config['icono']) && strpos($global_config['icono'], 'http') !== 0) {
                            $oldFile = $projectRoot . '/public/' . $global_config['icono'];
                            if (file_exists($oldFile)) unlink($oldFile);
                        }
                        $_POST['icono'] = null;
                    } else {
                        $_POST['icono'] = !empty($_POST['icono_url']) ? $_POST['icono_url'] : ($global_config['icono'] ?? null);
                    }

                    $configModel->updateGeneralConfig($_POST);
                    Response::redirect("/configuracion", "Configuración de identidad actualizada");
                } elseif ($action == 'add_service') {
                    $configModel->addService($_POST);
                    Response::redirect("/configuracion", "Servicio añadido");
                } elseif ($action == 'edit_service') {
                    $configModel->updateService($_POST);
                    Response::redirect("/configuracion", "Servicio actualizado");
                } elseif ($action == 'add_staff') {
                    $configModel->addStaff($_POST);
                    Response::redirect("/configuracion", "Colaborador añadido");
                } elseif ($action == 'edit_staff') {
                    $configModel->updateStaff($_POST);
                    Response::redirect("/configuracion", "Colaborador actualizado");
                } elseif ($action == 'add_specialty') {
                    $configModel->addSpecialty($_POST['nombre_especialidad']);
                    Response::redirect("/configuracion", "Especialidad añadida");
                } elseif ($action == 'add_prize') {
                    $configModel->addPrize($_POST);
                    Response::redirect("/configuracion", "Premio añadido");
                }
            } else {
                // Acciones vía GET (Eliminaciones)
                if (isset($_GET['delete_prize'])) {
                    $configModel->deletePrize($_GET['delete_prize']);
                    Response::redirect("/configuracion", "Premio eliminado");
                } elseif (isset($_GET['delete_specialty'])) {
                    $configModel->deleteSpecialty($_GET['delete_specialty']);
                    Response::redirect("/configuracion", "Especialidad eliminada");
                } elseif (isset($_GET['delete_staff'])) {
                    $configModel->deleteStaff($_GET['delete_staff']);
                    Response::redirect("/configuracion", "Colaborador eliminado");
                } elseif (isset($_GET['delete_service'])) {
                    $configModel->deleteService($_GET['delete_service']);
                    Response::redirect("/configuracion", "Servicio eliminado");
                }
            }
        } catch (\Exception $e) {
            Response::redirect("/configuracion", "", "Error: " . $e->getMessage());
        }
    }

    /**
     * Helper para procesar subida de imágenes
     */
    private function handleFileUpload($field, $path, $prefix) {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }

        $file = $_FILES[$field];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'ico', 'svg'];

        if (!in_array($ext, $allowed)) {
            return null;
        }

        $fileName = $prefix . '_' . time() . '.' . $ext;
        $fullPath = rtrim($path, '/') . '/' . $fileName;

        if (move_uploaded_file($file['tmp_name'], $fullPath)) {
            // Retornamos la ruta relativa para guardar en BD
            return $fullPath;
        }

        return null;
    }
}