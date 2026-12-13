<?php
namespace App\Controllers;

use App\Core\AdminController;
use App\Core\Audit;
use App\Models\Gallery;
use App\Models\Testimonial;

class SiteAdminController extends AdminController
{
    protected string $module = 'settings';

    public function index(): void
    {
        $this->view('site/index', [
            'pageTitle' => 'Site Público',
            'gallery' => Gallery::all('id DESC'),
            'testimonials' => Testimonial::all('id DESC'),
        ]);
    }

    public function storeGallery(): void
    {
        $this->requirePost();
        try {
            $path = upload_file($_FILES['image'] ?? [], 'site');
            if (!$path) {
                flash('danger', 'Selecione uma imagem para enviar.');
                $this->redirect('admin/site');
            }
            $id = Gallery::create([
                'title' => trim((string)$this->post('title', '')),
                'file_path' => $path,
                'active' => $this->post('active') ? 1 : 0,
            ]);
            Audit::log('criar', 'site', $id, 'Foto adicionada à galeria');
            flash('success', 'Foto adicionada à galeria.');
        } catch (\Throwable $e) {
            flash('danger', 'Falha no upload: ' . $e->getMessage());
        }
        $this->redirect('admin/site');
    }

    public function toggleGallery(string $id): void
    {
        $this->requirePost();
        $photo = Gallery::find((int)$id);
        if ($photo) {
            Gallery::updateRow((int)$id, ['active' => (int)$photo['active'] ? 0 : 1]);
        }
        $this->redirect('admin/site');
    }

    public function deleteGallery(string $id): void
    {
        $this->requirePost();
        $photo = Gallery::find((int)$id);
        if ($photo) {
            $path = ROOT_PATH . '/uploads/' . $photo['file_path'];
            if (is_file($path)) @unlink($path);
            Gallery::deleteRow((int)$id);
            Audit::log('excluir', 'site', (int)$id, 'Foto removida da galeria');
        }
        flash('success', 'Foto removida.');
        $this->redirect('admin/site');
    }

    public function storeTestimonial(): void
    {
        $this->requirePost();
        $name = trim((string)$this->post('name', ''));
        $message = trim((string)$this->post('message', ''));
        if ($name === '' || $message === '') {
            flash('danger', 'Informe o nome e o depoimento.');
            $this->redirect('admin/site');
        }
        $id = Testimonial::create([
            'name' => mb_substr($name, 0, 120),
            'vehicle' => mb_substr(trim((string)$this->post('vehicle', '')), 0, 120),
            'message' => mb_substr($message, 0, 1000),
            'rating' => min(5, max(1, (int)$this->post('rating', 5))),
            'active' => $this->post('active') ? 1 : 0,
        ]);
        Audit::log('criar', 'site', $id, 'Depoimento adicionado');
        flash('success', 'Depoimento adicionado.');
        $this->redirect('admin/site');
    }

    public function toggleTestimonial(string $id): void
    {
        $this->requirePost();
        $item = Testimonial::find((int)$id);
        if ($item) {
            Testimonial::updateRow((int)$id, ['active' => (int)$item['active'] ? 0 : 1]);
        }
        $this->redirect('admin/site');
    }

    public function deleteTestimonial(string $id): void
    {
        $this->requirePost();
        Testimonial::deleteRow((int)$id);
        Audit::log('excluir', 'site', (int)$id, 'Depoimento removido');
        flash('success', 'Depoimento removido.');
        $this->redirect('admin/site');
    }
}
