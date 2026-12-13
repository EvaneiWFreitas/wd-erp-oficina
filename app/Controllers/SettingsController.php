<?php
namespace App\Controllers;

use App\Core\AdminController;
use App\Core\Audit;
use App\Models\Gallery;

class SettingsController extends AdminController
{
    protected string $module = 'settings';

    private const TEXT_KEYS = [
        'shop_name', 'shop_cnpj', 'shop_phone', 'shop_whatsapp', 'shop_email', 'shop_address',
        'shop_city', 'shop_state', 'shop_zip', 'shop_hours', 'shop_about', 'shop_mission', 'shop_values',
        'site_banner_title', 'site_banner_subtitle', 'print_footer', 'facebook', 'instagram',
        'financial_default_due_days', 'license_warning_days', 'appointment_capacity', 'backup_retention',
    ];

    private const BOOL_KEYS = ['site_gallery_enabled', 'testimonials_enabled', 'backup_auto', 'small_stock_alert'];

    public function index(): void
    {
        $this->view('settings/index', [
            'pageTitle' => 'Configurações',
            'slots' => implode(', ', json_decode(setting('appointment_slots', '[]'), true) ?: []),
            'bannerImages' => Gallery::all('id DESC'),
        ]);
    }

    public function update(): void
    {
        $this->requirePost();
        foreach (self::TEXT_KEYS as $key) {
            set_setting($key, trim((string)$this->post($key, '')));
        }
        foreach (self::BOOL_KEYS as $key) {
            set_setting($key, $this->post($key) ? '1' : '0');
        }
        $slots = array_values(array_filter(array_map('trim', explode(',', (string)$this->post('appointment_slots', '')))));
        if (!$slots) $slots = ['08:00', '09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00', '17:00'];
        set_setting('appointment_slots', json_encode($slots));
        if ((int)setting('appointment_capacity', 4) < 1) set_setting('appointment_capacity', '1');
        if ((int)setting('financial_default_due_days', 30) < 0) set_setting('financial_default_due_days', '30');

        try {
            if (!empty($_FILES['logo']['name'])) {
                $path = upload_file($_FILES['logo'], 'logo');
                if ($path) set_setting('logo_path', $path);
            }
            if (!empty($_FILES['favicon']['name'])) {
                $path = upload_file($_FILES['favicon'], 'favicon', ['image/jpeg', 'image/png', 'image/webp', 'image/vnd.microsoft.icon', 'image/x-icon']);
                if ($path) set_setting('favicon_path', $path);
            } elseif ($this->post('favicon_remove')) {
                $current = (string)setting('favicon_path', '');
                if ($current !== '') {
                    $file = ROOT_PATH . '/uploads/' . $current;
                    if (is_file($file)) @unlink($file);
                }
                set_setting('favicon_path', '');
            }
            if (!empty($_FILES['hero']['name'])) {
                $path = upload_file($_FILES['hero'], 'site');
                if ($path) set_setting('site_hero_image', $path);
            }
            if (!empty($_FILES['banner_slides']['name'][0])) {
                $files = $_FILES['banner_slides'];
                $total = is_array($files['name']) ? count($files['name']) : 0;
                for ($i = 0; $i < $total; $i++) {
                    if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) continue;
                    $single = [
                        'name' => $files['name'][$i],
                        'type' => $files['type'][$i],
                        'tmp_name' => $files['tmp_name'][$i],
                        'error' => $files['error'][$i],
                        'size' => $files['size'][$i],
                    ];
                    $path = upload_file($single, 'site');
                    if ($path) {
                        Gallery::create([
                            'title' => trim((string)$this->post('banner_title', '')),
                            'file_path' => $path,
                            'active' => 1,
                        ]);
                    }
                }
            }
            Audit::log('editar', 'settings', null, 'Configurações atualizadas');
            flash('success', 'Configurações salvas com sucesso.');
        } catch (\Throwable $e) {
            flash('danger', 'Configurações salvas, mas o upload falhou: ' . $e->getMessage());
        }
        $this->redirect('admin/configuracoes');
    }

    public function toggleBanner(string $id): void
    {
        $this->requirePost();
        $photo = Gallery::find((int)$id);
        if ($photo) {
            Gallery::updateRow((int)$id, ['active' => (int)$photo['active'] ? 0 : 1]);
        }
        $this->redirect('admin/configuracoes');
    }

    public function deleteBanner(string $id): void
    {
        $this->requirePost();
        $photo = Gallery::find((int)$id);
        if ($photo) {
            $path = ROOT_PATH . '/uploads/' . $photo['file_path'];
            if (is_file($path)) @unlink($path);
            Gallery::deleteRow((int)$id);
            Audit::log('excluir', 'settings', (int)$id, 'Imagem do banner removida');
        }
        flash('success', 'Imagem do banner removida.');
        $this->redirect('admin/configuracoes');
    }
}
