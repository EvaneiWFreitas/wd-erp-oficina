<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Appointment;
use App\Models\Gallery;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Vehicle;

class PublicController extends Controller
{
    protected string $layout = 'public';

    public function home(): void
    {
        $this->view('public/home', $this->homeData([
            'pageTitle' => setting('shop_name', 'Oficina Mecânica'),
        ]), 'public');
    }

    /** Página pública dedicada (sobre, servicos, motos, estrutura, contato, agendamento). */
    public function pages(string $slug = ''): void
    {
        $slug = trim($slug, '/');
        $titles = [
            'sobre' => 'Sobre nós',
            'servicos' => 'Serviços',
            'motos' => 'Motocicletas',
            'carros' => 'Carros',
            'estrutura' => 'Estrutura',
            'contato' => 'Contato',
            'agendamento' => 'Agendamento',
        ];
        if (!isset($titles[$slug])) {
            http_response_code(404);
            \App\Core\View::render('errors/404', [], 'public');
            return;
        }
        $category = match ($slug) {
            'carros' => 'automovel',
            'motos' => 'motocicleta',
            default => '',
        };
        $this->view('public/page', $this->homeData([
            'pageTitle' => $titles[$slug] . ' · ' . setting('shop_name', 'Oficina Mecânica'),
            'section' => $slug,
            'only' => match ($slug) { 'carros' => 'carros', 'motos' => 'motos', default => '' },
        ], $category), 'public');
    }

    private function homeData(array $extra = [], string $vehicleCategory = ''): array
    {
        return array_merge([
            'services' => Database::all("SELECT * FROM services WHERE active = 1 ORDER BY category, name"),
            'mechanics' => Database::all("SELECT * FROM employees WHERE is_mechanic = 1 AND status = 'ativo' ORDER BY name"),
            'testimonials' => Testimonial::all("id DESC") ? Database::all('SELECT * FROM testimonials WHERE active = 1 ORDER BY id DESC LIMIT 6') : [],
            'gallery' => Database::all('SELECT * FROM gallery WHERE active = 1 ORDER BY id DESC LIMIT 8'),
            'vehicles' => Vehicle::showcase($vehicleCategory, 24),
            'slots' => json_decode(setting('appointment_slots', '[]'), true) ?: ['08:00', '09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00', '17:00'],
            'stats' => [
                'clients' => (int)Database::value('SELECT COUNT(*) FROM clients'),
                'orders' => (int)Database::value('SELECT COUNT(*) FROM work_orders'),
                'services' => (int)Database::value('SELECT COUNT(*) FROM services WHERE active = 1'),
            ],
        ], $extra);
    }

    public function book(): void
    {
        $this->requirePost();
        $data = [
            'name' => trim((string)$this->post('name', '')),
            'phone' => trim((string)$this->post('phone', '')),
            'whatsapp' => trim((string)$this->post('whatsapp', '')),
            'email' => trim((string)$this->post('email', '')),
            'vehicle_type' => (string)$this->post('vehicle_type', 'automovel'),
            'brand' => trim((string)$this->post('brand', '')),
            'model' => trim((string)$this->post('model', '')),
            'service' => trim((string)$this->post('service', '')),
            'desired_date' => (string)$this->post('desired_date', ''),
            'desired_time' => (string)$this->post('desired_time', ''),
            'description' => trim((string)$this->post('description', '')),
            'status' => 'pendente',
        ];
        $errors = [];
        if ($data['name'] === '') $errors[] = 'Informe seu nome.';
        if ($data['phone'] === '' && $data['whatsapp'] === '') $errors[] = 'Informe um telefone ou WhatsApp para contato.';
        if (!in_array($data['vehicle_type'], ['automovel', 'motocicleta'], true)) $errors[] = 'Tipo de veículo inválido.';
        if (!strtotime($data['desired_date']) || strtotime($data['desired_date']) < strtotime(date('Y-m-d'))) $errors[] = 'Selecione uma data válida (a partir de hoje).';
        $slots = json_decode(setting('appointment_slots', '[]'), true) ?: [];
        if (!in_array($data['desired_time'], $slots, true)) $errors[] = 'Selecione um horário disponível.';
        if ($data['service'] === '') $errors[] = 'Informe o serviço desejado.';
        if ($errors) {
            keep_old($data);
            flash('danger', implode('<br>', $errors));
            redirect('#agendamento');
        }
        $capacity = max(1, (int)setting('appointment_capacity', 4));
        $countDay = (int)Database::value("SELECT COUNT(*) FROM appointments WHERE desired_date = ? AND status NOT IN ('cancelado','rejeitado')", [$data['desired_date']]);
        if ($countDay >= $capacity) {
            keep_old($data);
            flash('danger', 'A agenda está lotada para esta data. Escolha outra data ou entre em contato pelo WhatsApp.');
            redirect('#agendamento');
        }
        $phone = $data['whatsapp'] ?: $data['phone'];
        $dup = (int)Database::value(
            "SELECT COUNT(*) FROM appointments WHERE desired_date = ? AND desired_time = ? AND status NOT IN ('cancelado','rejeitado') AND (phone = ? OR whatsapp = ?)",
            [$data['desired_date'], $data['desired_time'], $phone, $phone]
        );
        if ($dup > 0) {
            keep_old($data);
            flash('danger', 'Já existe uma solicitação para este horário. Aguarde a confirmação ou escolha outro horário.');
            redirect('#agendamento');
        }
        clear_old();
        Appointment::create($data);
        flash('success', 'Solicitação enviada com sucesso! Nossa equipe entrará em contato para confirmar o agendamento.');
        redirect('#agendamento');
    }
}
