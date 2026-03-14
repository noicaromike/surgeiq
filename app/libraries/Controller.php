<?php
/*
 * Base Controller
 * Loads models and views
 */

class Controller
{
    // Load model
    public function model($model)
    {
        require_once '../app/models/' . $model . '.php';
        return new $model();
    }

    // Load view
    public function view($view, $data = [])
    {
        // Auto-inject appearance settings for logged-in users
        if (!isset($data['settings']) && isset($_SESSION['user_id'])) {
            require_once '../app/models/SettingsModel.php';
            $sModel = new SettingsModel();
            $data['settings'] = $sModel->getAll($_SESSION['user_id']);
        }

        if (file_exists('../app/views/' . $view . '.php')) {
            require_once '../app/views/' . $view . '.php';
        } else {
            die('View does not exist');
        }
    }
}
