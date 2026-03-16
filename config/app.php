<?php
session_start();

// Application Configuration
define('APP_NAME', 'AdManager Pro');
define('APP_VERSION', '1.0.0');
define('BASE_URL', '/'); // Change if installed in subdirectory

// Check authentication
function requireAuth() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . 'login.php');
        exit;
    }
}

// Get current user info
function getCurrentUser() {
    return [
        'id' => $_SESSION['user_id'] ?? null,
        'email' => $_SESSION['user_email'] ?? null,
        'name' => $_SESSION['user_name'] ?? 'Admin',
    ];
}

// Flash messages
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// CSRF Protection
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Sanitize output
function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

// Demo mode - when true, uses dummy data instead of database
define('DEMO_MODE', true);

// Dummy data for UI rendering
function getDummyClients() {
    return [
        ['id' => 1, 'company_name' => 'Panadería El Trigal', 'category' => 'Panadería', 'location' => 'Montevideo, Uruguay', 'email' => 'contacto@eltrigal.uy', 'phone' => '+598 2345 6789', 'notes' => 'Cliente desde 2024. Interesado en publicidad digital.', 'created_at' => '2024-06-15'],
        ['id' => 2, 'company_name' => 'Carnicería Don Pedro', 'category' => 'Carnicería', 'location' => 'Punta del Este, Uruguay', 'email' => 'info@donpedro.uy', 'phone' => '+598 2456 7890', 'notes' => 'Quiere aumentar visibilidad en redes sociales.', 'created_at' => '2024-08-20'],
        ['id' => 3, 'company_name' => 'Kiosco La Esquina', 'category' => 'Kiosco', 'location' => 'Maldonado, Uruguay', 'email' => 'laesquina@mail.com', 'phone' => '+598 2567 8901', 'notes' => 'Nuevo cliente potencial.', 'created_at' => '2024-10-01'],
        ['id' => 4, 'company_name' => 'Farmacia Salud+', 'category' => 'Farmacia', 'location' => 'Montevideo, Uruguay', 'email' => 'ventas@saludplus.uy', 'phone' => '+598 2678 9012', 'notes' => 'Campaña de temporada.', 'created_at' => '2024-11-10'],
        ['id' => 5, 'company_name' => 'Restaurante Mar Azul', 'category' => 'Restaurante', 'location' => 'Colonia, Uruguay', 'email' => 'reservas@marazul.uy', 'phone' => '+598 2789 0123', 'notes' => 'Interesado en Google Ads.', 'created_at' => '2025-01-05'],
    ];
}

function getDummyAds() {
    return [
        ['id' => 1, 'client_id' => 1, 'client_name' => 'Panadería El Trigal', 'title' => 'Campaña Pan Artesanal', 'platform' => 'Instagram', 'budget' => 250.00, 'status' => 'active', 'start_date' => '2025-01-15', 'end_date' => '2025-03-15'],
        ['id' => 2, 'client_id' => 1, 'client_name' => 'Panadería El Trigal', 'title' => 'Google Ads - Panadería', 'platform' => 'Google Ads', 'budget' => 400.00, 'status' => 'active', 'start_date' => '2025-02-01', 'end_date' => '2025-04-01'],
        ['id' => 3, 'client_id' => 2, 'client_name' => 'Carnicería Don Pedro', 'title' => 'Promo Asado Fin de Semana', 'platform' => 'Facebook', 'budget' => 180.00, 'status' => 'paused', 'start_date' => '2025-01-20', 'end_date' => '2025-02-20'],
        ['id' => 4, 'client_id' => 3, 'client_name' => 'Kiosco La Esquina', 'title' => 'Kiosco Delivery App', 'platform' => 'Instagram', 'budget' => 120.00, 'status' => 'draft', 'start_date' => '2025-03-01', 'end_date' => '2025-05-01'],
        ['id' => 5, 'client_id' => 4, 'client_name' => 'Farmacia Salud+', 'title' => 'Campaña Salud Invierno', 'platform' => 'Google Ads', 'budget' => 350.00, 'status' => 'active', 'start_date' => '2025-03-01', 'end_date' => '2025-06-01'],
        ['id' => 6, 'client_id' => 5, 'client_name' => 'Restaurante Mar Azul', 'title' => 'Reservas Online', 'platform' => 'Facebook', 'budget' => 200.00, 'status' => 'completed', 'start_date' => '2024-11-01', 'end_date' => '2025-01-31'],
    ];
}

function getDummyReports() {
    return [
        ['id' => 1, 'business_name' => 'Almacén Don José', 'category' => 'Almacén', 'location' => 'Pocitos, Montevideo', 'analysis' => 'Negocio con alto tráfico peatonal. Oportunidad para publicidad en redes sociales y delivery apps. Competencia moderada en la zona.', 'metrics' => ['foot_traffic' => 'high', 'competition' => 'medium', 'digital_presence' => 'low', 'potential_score' => 85], 'created_at' => '2025-01-10'],
        ['id' => 2, 'business_name' => 'Ferretería Central', 'category' => 'Ferretería', 'location' => 'Centro, Montevideo', 'analysis' => 'Ubicación estratégica en zona comercial. Sin presencia digital. Gran oportunidad de captación de clientes online.', 'metrics' => ['foot_traffic' => 'medium', 'competition' => 'low', 'digital_presence' => 'none', 'potential_score' => 92], 'created_at' => '2025-01-15'],
        ['id' => 3, 'business_name' => 'Cafetería Aroma', 'category' => 'Cafetería', 'location' => 'Carrasco, Montevideo', 'analysis' => 'Negocio premium con clientela fija. Oportunidad para fidelización y delivery.', 'metrics' => ['foot_traffic' => 'medium', 'competition' => 'high', 'digital_presence' => 'medium', 'potential_score' => 70], 'created_at' => '2025-02-01'],
    ];
}

function getDummyProposals() {
    return [
        ['id' => 1, 'report_id' => 1, 'business_name' => 'Almacén Don José', 'proposal_text' => 'Propuesta de Marketing Digital para Almacén Don José: Campaña integral en Instagram y Facebook con enfoque en delivery y promociones semanales. Presupuesto estimado: $300/mes.', 'status' => 'draft', 'created_at' => '2025-01-12'],
        ['id' => 2, 'report_id' => 2, 'business_name' => 'Ferretería Central', 'proposal_text' => 'Propuesta para Ferretería Central: Creación de presencia digital completa - Google My Business, Instagram, y campaña de Google Ads local. Presupuesto estimado: $500/mes.', 'status' => 'sent', 'created_at' => '2025-01-18'],
        ['id' => 3, 'report_id' => 3, 'business_name' => 'Cafetería Aroma', 'proposal_text' => 'Propuesta para Cafetería Aroma: Programa de fidelización digital + campaña de Instagram con influencers locales. Presupuesto estimado: $400/mes.', 'status' => 'replied', 'created_at' => '2025-02-05'],
    ];
}

function getDummyActivity() {
    return [
        ['action' => 'New client added', 'details' => 'Restaurante Mar Azul', 'time' => '2 hours ago', 'icon' => 'user-plus', 'color' => 'blue'],
        ['action' => 'Ad campaign activated', 'details' => 'Campaña Salud Invierno - Google Ads', 'time' => '5 hours ago', 'icon' => 'play', 'color' => 'green'],
        ['action' => 'Proposal sent', 'details' => 'Ferretería Central - Marketing Digital', 'time' => '1 day ago', 'icon' => 'send', 'color' => 'purple'],
        ['action' => 'Report generated', 'details' => 'Cafetería Aroma - AI Analysis', 'time' => '2 days ago', 'icon' => 'file-text', 'color' => 'orange'],
        ['action' => 'Ad paused', 'details' => 'Promo Asado Fin de Semana - Facebook', 'time' => '3 days ago', 'icon' => 'pause', 'color' => 'yellow'],
        ['action' => 'Client updated', 'details' => 'Farmacia Salud+ - notes updated', 'time' => '4 days ago', 'icon' => 'edit', 'color' => 'indigo'],
    ];
}
