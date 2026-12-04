<?php

namespace Database\Seeders;

use App\ClientStatus;
use App\InquirySource;
use App\InquiryStatus;
use App\MessageChannel;
use App\Models\Client;
use App\Models\ClientActivity;
use App\Models\ClientUser;
use App\Models\Inquiry;
use App\Models\Manual;
use App\Models\Project;
use App\Models\Proposal;
use App\Models\Service;
use App\Models\User;
use App\PaymentMethod;
use App\ProjectStatus;
use App\ProposalStatus;
use App\Rubro;
use App\ServiceType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * Datos de ejemplo del prototipo. Las fechas del prototipo (hoy = 4 dic 2026)
 * se trasladan a la fecha actual para que siempre haya casos por vencer,
 * vencidos y propuestas sin respuesta.
 */
class DemoDataSeeder extends Seeder
{
    private const string PROTOTYPE_TODAY = '2026-12-04';

    private int $dayOffset = 0;

    private ?User $admin = null;

    /**
     * @var array<string, Client>
     */
    private array $clients = [];

    public function run(): void
    {
        $this->dayOffset = (int) Carbon::parse(self::PROTOTYPE_TODAY)->diffInDays(today(), false);
        $this->admin = User::query()->where('is_owner', true)->first();

        $this->seedManuals();
        $this->seedClients();
        $this->seedServices();
        $this->seedProposalsAndProjects();
        $this->seedInquiries();
        $this->seedPortalAccess();
    }

    /**
     * Traslada una fecha del prototipo a la fecha actual.
     */
    private function at(string $prototypeDate): Carbon
    {
        return Carbon::parse($prototypeDate)->addDays($this->dayOffset);
    }

    private function seedManuals(): void
    {
        foreach (['Guía de cPanel - Trepstom.pdf', 'Uso de Webmail - Trepstom.pdf', 'Configurar correo en el celular.pdf'] as $name) {
            $path = 'manuales/'.str($name)->beforeLast('.')->slug().'.pdf';
            Storage::disk('local')->put($path, $this->placeholderPdf($name));
            Manual::query()->firstOrCreate(['name' => $name], ['file_path' => $path]);
        }
    }

    private function seedClients(): void
    {
        $rows = [
            'c1' => ['Rosa Huamán', 'Dulce Rosa Repostería', Rubro::Reposteria, 'rosa@dulcerosa.pe', '+51 987 654 321', ClientStatus::EnPropuesta, '2026-11-12', 'Toma pedidos por WhatsApp y los anota en cuaderno. Quiere catálogo de tortas y agenda de entregas.'],
            'c2' => ['Carlos Mendoza', 'Iron Box Gym', Rubro::Gimnasio, 'carlos@ironboxgym.pe', '+51 956 223 410', ClientStatus::Activo, '2026-10-03', '180 socios. Cobro de membresías y control de asistencia.'],
            'c3' => ['Lucía Paredes', 'Veterinaria Patitas', Rubro::Veterinaria, 'lucia@vetpatitas.pe', '+51 941 870 552', ClientStatus::Activo, '2026-11-28', null],
            'c4' => ['Andrés Quispe', 'Andes Market', Rubro::Ecommerce, 'andres@andesmarket.pe', '+51 972 118 039', ClientStatus::EnPropuesta, '2026-11-20', 'Vende por Instagram, necesita pasarela de pagos.'],
            'c5' => ['Milagros Torres', 'Studio Fit Mujer', Rubro::Gimnasio, 'milagros@studiofit.pe', '+51 933 401 776', ClientStatus::Activo, '2026-12-01', null],
            'c6' => ['Jorge Salas', 'Ferretería Salas', Rubro::Otro, 'jsalas@ferresalas.pe', '+51 914 552 908', ClientStatus::Inactivo, '2026-08-15', null],
        ];

        foreach ($rows as $key => [$name, $business, $rubro, $email, $phone, $status, $since, $notes]) {
            $client = Client::query()->create([
                'contact_name' => $name,
                'business_name' => $business,
                'rubro' => $rubro,
                'email' => $email,
                'phone' => $phone,
                'status' => $status,
                'notes' => $notes,
            ]);
            $client->forceFill(['created_at' => $this->at($since)->setTime(10, 0)])->save();

            $this->activity($client, 'cliente', 'Cliente registrado', $this->at($since)->setTime(10, 0));
            $this->clients[$key] = $client;
        }
    }

    private function seedServices(): void
    {
        $access = fn (string $domain, string $user, string $cpanelPass, string $mailUser, ?string $mailPass): array => [
            'cpanel_url' => "https://{$domain}:2083",
            'cpanel_user' => $user,
            'cpanel_password' => $cpanelPass,
            'webmail_url' => "https://{$domain}/webmail",
            'mail_user' => $mailUser,
            'mail_password' => $mailPass,
        ];

        $rows = [
            ['c2', 'ironboxgym.pe', ServiceType::DominioHosting, '2026-12-20', 300, $access('ironboxgym.pe', 'ironboxg', 'Ib#2025-cp', 'contacto@ironboxgym.pe', 'Ib#2025-mail'), ['2025-12-20'], [], [
                ['2025-12-20', 300, '2025-12-18', PaymentMethod::TransferenciaBcp, 'voucher-ironbox-2025.jpg', true],
            ]],
            ['c1', 'dulcerosa.pe', ServiceType::DominioHosting, '2026-12-28', 300, $access('dulcerosa.pe', 'dulceros', 'Dr#2025-cp', 'pedidos@dulcerosa.pe', null), [], ['2026-12-01'], [
                ['2025-12-28', 300, '2025-12-27', PaymentMethod::Yape, 'yape-dulcerosa.png', true],
            ]],
            ['c6', 'ferresalas.pe', ServiceType::SoloDominio, '2026-11-25', 300, [], [], ['2026-11-24', '2026-11-10'], [
                ['2025-11-25', 300, '2025-11-22', PaymentMethod::Plin, 'plin-salas-2025.jpg', true],
                ['2024-11-25', 280, '2024-11-20', PaymentMethod::TransferenciaBcp, 'bcp-salas-2024.pdf', true],
            ]],
            ['c4', 'andesmarket.pe', ServiceType::DominioHosting, '2027-03-15', 300, [], [], [], [
                ['2026-03-15', 300, '2026-03-12', PaymentMethod::Yape, 'yape-andes-2026.jpg', false],
                ['2025-03-15', 300, '2025-03-14', PaymentMethod::TransferenciaBcp, 'bcp-andes-2025.pdf', true],
            ]],
            ['c3', 'vetpatitas.pe', ServiceType::DominioHosting, '2027-11-28', 300, [], [], [], [
                ['2026-11-28', 300, '2026-11-28', PaymentMethod::Yape, 'yape-patitas-2026.jpg', true],
            ]],
            ['c5', 'studiofitmujer.pe', ServiceType::SoloHosting, '2026-12-10', 200, [], [], [], [
                ['2025-12-10', 200, '2025-12-09', PaymentMethod::Plin, 'plin-studiofit-2025.jpg', true],
            ]],
        ];

        foreach ($rows as [$clientKey, $domain, $type, $expires, $amount, $accessData, $deliveries, $alerts, $payments]) {
            $client = $this->clients[$clientKey];

            $service = $client->services()->create([
                'domain' => $domain,
                'type' => $type,
                'expires_on' => $this->at($expires),
                'annual_amount' => $amount,
                ...$accessData,
            ]);

            foreach ($payments as $payment) {
                $this->seedServicePayment($service, $payment);
            }

            foreach ($alerts as $sentAt) {
                $service->alerts()->create([
                    'user_id' => $this->admin?->id,
                    'channels' => [MessageChannel::Correo->value, MessageChannel::Whatsapp->value],
                    'sent_at' => $this->at($sentAt)->setTime(9, 30),
                ]);

                $this->activity($client, 'alerta', 'Alerta de renovación de '.$domain.' enviada', $this->at($sentAt)->setTime(9, 30));
            }

            foreach ($deliveries as $sentAt) {
                $service->accessDeliveries()->create([
                    'user_id' => $this->admin?->id,
                    'channels' => [MessageChannel::Correo->value, MessageChannel::Whatsapp->value],
                    'manual_ids' => Manual::query()->limit(2)->pluck('id')->all(),
                    'sent_at' => $this->at($sentAt)->setTime(11, 0),
                ]);

                $this->activity($client, 'accesos', 'Accesos de '.$domain.' enviados', $this->at($sentAt)->setTime(11, 0));
            }
        }
    }

    /**
     * @param  array{0: string, 1: int, 2: string, 3: PaymentMethod, 4: string, 5: bool}  $payment
     */
    private function seedServicePayment(Service $service, array $payment): void
    {
        [$periodStart, $amount, $paidAt, $method, $voucherName, $verified] = $payment;

        $service->payments()->create([
            'period_start' => $this->at($periodStart),
            'period_end' => $this->at($periodStart)->addYear(),
            'amount' => $amount,
            'paid_at' => $this->at($paidAt),
            'method' => $method,
            'voucher_name' => $voucherName,
            'verified_at' => $verified ? $this->at($paidAt)->setTime(12, 0) : null,
            'verified_by' => $verified ? $this->admin?->id : null,
        ]);

        $this->activity($service->client, 'pago', 'Pago de renovación de '.$service->domain.($verified ? ' verificado' : ' registrado (por verificar)'), $this->at($paidAt)->setTime(12, 0));
    }

    /**
     * Propuestas del prototipo: cliente, número, plan, ítems, hosting, descuento, notas, estado y fecha.
     *
     * @return list<array{0: string, 1: string, 2: string, 3: list<array{0: string, 1: int}>, 4: int|null, 5: int, 6: string|null, 7: ProposalStatus, 8: string}>
     */
    private function proposalRows(): array
    {
        return [
            ['c1', 'P-2026-011', 'gestion', [['Catálogo de tortas con fotos', 250]], 300, 0, '50% de adelanto para iniciar y 50% a la entrega.', ProposalStatus::Enviada, '2026-11-28'],
            ['c2', 'P-2026-007', 'gestion', [], null, 10, null, ProposalStatus::Aceptada, '2026-10-08'],
            ['c4', 'P-2026-012', 'tienda', [], null, 0, null, ProposalStatus::Borrador, '2026-12-02'],
            ['c6', 'P-2026-003', 'web', [], null, 0, null, ProposalStatus::Rechazada, '2026-08-18'],
            ['c3', 'P-2026-010', 'web', [], null, 0, null, ProposalStatus::Aceptada, '2026-11-17'],
        ];
    }

    private function seedProposalsAndProjects(): void
    {
        $rows = $this->proposalRows();

        $plans = [
            'web' => ['Presencia web', 500, ['Web o landing page a medida', 'Formulario y botón de WhatsApp', 'Diseño adaptado a celulares', 'Configuración de dominio y hosting']],
            'gestion' => ['Sistema de gestión', 1200, ['Clientes, citas o membresías', 'Cobros y recordatorios automáticos', 'Inventario y reportes', 'Capacitación a tu equipo']],
            'tienda' => ['Tienda en línea', 2300, ['Catálogo y carrito de compras', 'Pasarela de pagos', 'Inventario sincronizado', 'Notificaciones de pedido y envío']],
        ];

        $proposals = [];

        foreach ($rows as [$clientKey, $number, $planKey, $items, $hostingAmount, $discount, $notes, $status, $date]) {
            $client = $this->clients[$clientKey];
            [$planName, $planPrice, $planItems] = $plans[$planKey];
            $isSent = $status !== ProposalStatus::Borrador;

            $proposal = $client->proposals()->create([
                'number' => $number,
                'plan_key' => $planKey,
                'plan_name' => $planName,
                'plan_price' => $planPrice,
                'plan_items' => $planItems,
                'discount_percent' => $discount,
                'validity_days' => 15,
                'include_hosting' => $status !== ProposalStatus::Rechazada,
                'hosting_amount' => $hostingAmount,
                'notes' => $notes,
                'status' => $status,
                'sent_at' => $isSent ? $this->at($date)->setTime(16, 0) : null,
                'accepted_at' => $status === ProposalStatus::Aceptada ? $this->at($date)->addDay()->setTime(10, 0) : null,
            ]);
            $proposal->forceFill(['created_at' => $this->at($date)->setTime(15, 0)])->save();

            foreach ($items as $sort => [$description, $amount]) {
                $proposal->items()->create(['description' => $description, 'amount' => $amount, 'sort' => $sort]);
            }

            $this->activity($client, 'propuesta', 'Propuesta '.$number.($isSent ? ' enviada' : ' guardada como borrador'), $this->at($date)->setTime(16, 0));

            if ($status === ProposalStatus::Aceptada) {
                $this->activity($client, 'propuesta', 'Propuesta '.$number.' aceptada', $this->at($date)->addDay()->setTime(10, 0));
            } elseif ($status === ProposalStatus::Rechazada) {
                $this->activity($client, 'propuesta', 'Propuesta '.$number.' rechazada', $this->at($date)->addDays(3)->setTime(10, 0));
            }

            $proposals[$number] = $proposal;
        }

        $this->seedProject($proposals['P-2026-007'], ProjectStatus::EnCurso, '2026-10-09', [
            ['Adelanto 50%', 540, '2026-10-10', PaymentMethod::TransferenciaBcp, 'bcp-ironbox-adelanto.pdf', true, false],
        ]);

        $this->seedProject($proposals['P-2026-010'], ProjectStatus::Entregado, '2026-11-18', [
            ['Adelanto 50%', 250, '2026-11-19', PaymentMethod::Yape, 'yape-patitas-adelanto.jpg', true, false],
            ['Saldo final', 250, '2026-12-03', PaymentMethod::Yape, 'yape-patitas-saldo.jpg', false, true],
        ]);
    }

    /**
     * @param  list<array{0: string, 1: int, 2: string, 3: PaymentMethod, 4: string, 5: bool, 6: bool}>  $payments
     */
    private function seedProject(Proposal $proposal, ProjectStatus $status, string $startedAt, array $payments): void
    {
        $proposal->load('items');

        $project = Project::query()->create([
            'client_id' => $proposal->client_id,
            'proposal_id' => $proposal->id,
            'name' => $proposal->plan_name,
            'total' => $proposal->total(),
            'status' => $status,
            'started_at' => $this->at($startedAt),
        ]);

        $client = $proposal->client;
        $this->activity($client, 'proyecto', 'Proyecto '.$project->name.' creado', $this->at($startedAt)->setTime(10, 5));

        foreach ($payments as [$concept, $amount, $paidAt, $method, $voucherName, $verified, $byClient]) {
            $project->payments()->create([
                'concept' => $concept,
                'amount' => $amount,
                'paid_at' => $this->at($paidAt),
                'method' => $method,
                'voucher_name' => $voucherName,
                'verified_at' => $verified ? $this->at($paidAt)->setTime(13, 0) : null,
                'verified_by' => $verified ? $this->admin?->id : null,
                'uploaded_by_client' => $byClient,
            ]);

            $this->activity($client, 'pago', 'Cobro "'.$concept.'" de '.$project->name.($verified ? ' verificado' : ' registrado (por verificar)'), $this->at($paidAt)->setTime(13, 0));
        }
    }

    private function seedInquiries(): void
    {
        $rows = [
            ['Natalia Ríos', 'Nati Cupcakes', 'natalia.rios@gmail.com', '+51 945 112 908', Rubro::Reposteria, InquirySource::Formulario, '2026-12-04 09:42', InquiryStatus::Nueva, 'Hola, tengo una repostería pequeña y recibo muchos pedidos por WhatsApp. Me gustaría tener una página donde mis clientes vean el catálogo y hagan su pedido con fecha de entrega. ¿Cuánto costaría?', null],
            ['Kevin Huerta', 'KH Crossfit', 'kevin.huerta@outlook.com', '+51 962 330 145', Rubro::Gimnasio, InquirySource::Calculadora, '2026-12-04 08:15', InquiryStatus::Nueva, 'Resultado de la calculadora: 14 horas por semana dedicadas a cobros, asistencia y recordatorios. Solicita recibir el detalle por correo.', null],
            ['Patricia León', 'Clínica Veterinaria San Roque', 'pleon@sanroquevet.pe', '+51 998 410 273', Rubro::Veterinaria, InquirySource::Agenda, '2026-12-03 18:30', InquiryStatus::Nueva, "Diagnóstico gratuito agendado para el lunes 7 de diciembre, 10:00.\nComentario: queremos dejar de usar Excel para las historias clínicas y los recordatorios de vacunas.", null],
            ['Luis Cárdenas', 'Urbano Store', 'luis@urbanostore.pe', '+51 917 665 204', Rubro::Ecommerce, InquirySource::Formulario, '2026-12-02 16:05', InquiryStatus::Leida, 'Buenas tardes. Tenemos tienda de ropa en Shopify y queremos migrar a algo propio con inventario conectado a la tienda física.', null],
            ['Sofía Vargas', 'Spa Lumière', 'sofia@spalumiere.pe', '+51 940 228 617', Rubro::Otro, InquirySource::Formulario, '2026-12-01 11:20', InquiryStatus::Respondida, 'Necesito un sistema de reservas para mi spa con recordatorios automáticos.', ['Hola Sofía, gracias por escribirnos. ¿Te parece si coordinamos una llamada de 20 minutos esta semana para entender tu proceso de reservas?', '2026-12-01 15:02']],
            ['Diego Romero', null, 'dromero@gmail.com', '+51 925 774 310', Rubro::Gimnasio, InquirySource::Formulario, '2026-11-28 20:47', InquiryStatus::Archivada, 'Info de precios.', null],
        ];

        foreach ($rows as [$name, $business, $email, $phone, $rubro, $source, $receivedAt, $status, $message, $reply]) {
            $inquiry = Inquiry::query()->create([
                'name' => $name,
                'business_name' => $business,
                'email' => $email,
                'phone' => $phone,
                'rubro' => $rubro,
                'source' => $source,
                'message' => $message,
                'status' => $status,
                'received_at' => $this->at($receivedAt),
            ]);

            if ($reply !== null) {
                $inquiry->replies()->create([
                    'user_id' => $this->admin?->id,
                    'body' => $reply[0],
                    'channels' => [MessageChannel::Correo->value],
                    'sent_at' => $this->at($reply[1]),
                ]);
            }
        }
    }

    /**
     * Iron Box Gym ya tiene acceso al portal (contraseña "password").
     */
    private function seedPortalAccess(): void
    {
        $client = $this->clients['c2'];

        ClientUser::query()->create([
            'client_id' => $client->id,
            'email' => (string) $client->email,
            'password' => 'password',
        ]);

        $client->update(['portal_invited_at' => $this->at('2026-10-12')->setTime(9, 0)]);
        $this->activity($client, 'portal', 'Invitación al portal enviada', $this->at('2026-10-12')->setTime(9, 0));
    }

    private function activity(Client $client, string $type, string $description, Carbon $occurredAt): void
    {
        ClientActivity::query()->create([
            'client_id' => $client->id,
            'user_id' => $this->admin?->id,
            'type' => $type,
            'description' => $description,
            'occurred_at' => $occurredAt,
        ]);
    }

    /**
     * PDF mínimo válido para que los manuales de ejemplo se puedan descargar.
     */
    private function placeholderPdf(string $title): string
    {
        $text = str($title)->ascii()->replace(['(', ')'], '')->toString();
        $stream = "BT /F1 18 Tf 72 720 Td ({$text}) Tj ET";
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
            '<< /Length '.strlen($stream)." >>\nstream\n{$stream}\nendstream",
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];

        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1)." 0 obj\n{$object}\nendobj\n";
        }

        $xref = strlen($pdf);
        $pdf .= 'xref
0 '.(count($objects) + 1)."\n0000000000 65535 f \n";

        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        return $pdf.'trailer << /Size '.(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF\n";
    }
}
