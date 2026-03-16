<?php
/**
 * Application Configuration
 */

define('APP_NAME', 'Marketing Manager');
define('APP_URL', ''); // Leave empty for relative paths, or set full URL
define('APP_VERSION', '1.0.0');

// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_samesite', 'Strict');

// Timezone
date_default_timezone_set('America/Montevideo');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database config
require_once __DIR__ . '/database.php';

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Require authentication - redirect to login if not authenticated
 */
function requireAuth() {
    if (!isLoggedIn()) {
        header('Location: /login.php');
        exit;
    }
}

/**
 * Get current user info from session
 */
function getCurrentUser() {
    if (!isLoggedIn()) return null;
    return [
        'id' => $_SESSION['user_id'],
        'email' => $_SESSION['user_email'] ?? '',
        'name' => $_SESSION['user_name'] ?? 'Admin',
    ];
}

/**
 * Sanitize output for HTML
 */
function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Generate CSRF token
 */
function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCsrf($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Set flash message
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Get and clear flash message
 */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// ============================================
// DUMMY DATA (used when database is not available)
// ============================================

function getDummyClients() {
    return [
        ['id' => 1, 'company_name' => 'Café del Centro', 'category' => 'Food & Beverage', 'location' => 'Montevideo, Uruguay', 'email' => 'info@cafedelcentro.uy', 'phone' => '+598 2901 1234', 'notes' => 'Premium coffee shop chain. Interested in social media ads.', 'created_at' => '2025-12-15'],
        ['id' => 2, 'company_name' => 'TechStore UY', 'category' => 'Technology', 'location' => 'Punta del Este, Uruguay', 'email' => 'ventas@techstore.uy', 'phone' => '+598 4244 5678', 'notes' => 'Electronics retailer. Wants Google Ads campaigns.', 'created_at' => '2025-12-20'],
        ['id' => 3, 'company_name' => 'Panadería La Estrella', 'category' => 'Bakery', 'location' => 'Maldonado, Uruguay', 'email' => 'contacto@laestrella.uy', 'phone' => '+598 4222 9012', 'notes' => 'Local bakery expanding to delivery. Needs Instagram marketing.', 'created_at' => '2026-01-05'],
        ['id' => 4, 'company_name' => 'Farmacia Salud', 'category' => 'Healthcare', 'location' => 'Colonia, Uruguay', 'email' => 'admin@farmaciasalud.uy', 'phone' => '+598 4522 3456', 'notes' => 'Pharmacy chain looking for local digital advertising.', 'created_at' => '2026-01-10'],
        ['id' => 5, 'company_name' => 'Inmobiliaria Costa', 'category' => 'Real Estate', 'location' => 'Montevideo, Uruguay', 'email' => 'info@inmobiliariacosta.uy', 'phone' => '+598 2900 7890', 'notes' => 'Real estate agency. Focus on Facebook and portal ads.', 'created_at' => '2026-01-18'],
        ['id' => 6, 'company_name' => 'Gimnasio Power', 'category' => 'Fitness', 'location' => 'Montevideo, Uruguay', 'email' => 'contacto@gimpower.uy', 'phone' => '+598 2908 2345', 'notes' => 'Gym chain wanting membership promotion campaigns.', 'created_at' => '2026-02-01'],
    ];
}

function getDummyAds() {
    return [
        ['id' => 1, 'client_id' => 1, 'client_name' => 'Café del Centro', 'title' => 'Summer Coffee Campaign', 'platform' => 'Instagram', 'budget' => 1500.00, 'status' => 'active', 'start_date' => '2026-01-15', 'end_date' => '2026-03-15'],
        ['id' => 2, 'client_id' => 2, 'client_name' => 'TechStore UY', 'title' => 'Back to School Tech Deals', 'platform' => 'Google Ads', 'budget' => 3200.00, 'status' => 'active', 'start_date' => '2026-02-01', 'end_date' => '2026-03-31'],
        ['id' => 3, 'client_id' => 3, 'client_name' => 'Panadería La Estrella', 'title' => 'Delivery Launch Promo', 'platform' => 'Facebook', 'budget' => 800.00, 'status' => 'completed', 'start_date' => '2025-12-01', 'end_date' => '2026-01-31'],
        ['id' => 4, 'client_id' => 4, 'client_name' => 'Farmacia Salud', 'title' => 'Health Awareness Week', 'platform' => 'Facebook', 'budget' => 600.00, 'status' => 'draft', 'start_date' => '2026-04-01', 'end_date' => '2026-04-07'],
        ['id' => 5, 'client_id' => 5, 'client_name' => 'Inmobiliaria Costa', 'title' => 'Premium Properties Showcase', 'platform' => 'Google Ads', 'budget' => 4500.00, 'status' => 'active', 'start_date' => '2026-01-01', 'end_date' => '2026-06-30'],
        ['id' => 6, 'client_id' => 6, 'client_name' => 'Gimnasio Power', 'title' => 'New Year Fitness Goals', 'platform' => 'Instagram', 'budget' => 1200.00, 'status' => 'paused', 'start_date' => '2026-01-01', 'end_date' => '2026-02-28'],
        ['id' => 7, 'client_id' => 1, 'client_name' => 'Café del Centro', 'title' => 'Winter Warm Drinks Special', 'platform' => 'TikTok', 'budget' => 950.00, 'status' => 'draft', 'start_date' => '2026-06-01', 'end_date' => '2026-08-31'],
    ];
}

function getDummyReports() {
    return [
        ['id' => 1, 'business_name' => 'Kiosco El Sol', 'category' => 'Convenience Store', 'location' => 'Av. 18 de Julio 1234, Montevideo', 'analysis' => 'High foot traffic area. No digital presence detected. Strong potential for local social media advertising. Estimated monthly revenue: $15,000-$20,000. Competitors in area: 3 similar stores within 500m radius.', 'metrics' => '{"foot_traffic": "high", "digital_presence": "none", "competition": 3, "potential_score": 85}', 'created_at' => '2026-03-01'],
        ['id' => 2, 'business_name' => 'Carnicería Don Pedro', 'category' => 'Butcher Shop', 'location' => 'Calle Rivera 567, Maldonado', 'analysis' => 'Established local business with loyal customer base. Minimal online visibility. Could benefit from Google My Business optimization and targeted Facebook campaigns. Estimated monthly revenue: $25,000-$35,000.', 'metrics' => '{"foot_traffic": "medium", "digital_presence": "minimal", "competition": 2, "potential_score": 78}', 'created_at' => '2026-03-05'],
        ['id' => 3, 'business_name' => 'Florería Primavera', 'category' => 'Florist', 'location' => 'Plaza Independencia 89, Montevideo', 'analysis' => 'Premium location with tourist traffic. Has basic Instagram but poor engagement. Opportunity for influencer partnerships and Google Ads for delivery service. Estimated monthly revenue: $8,000-$12,000.', 'metrics' => '{"foot_traffic": "high", "digital_presence": "basic", "competition": 1, "potential_score": 92}', 'created_at' => '2026-03-10'],
        ['id' => 4, 'business_name' => 'Ferretería Central', 'category' => 'Hardware Store', 'location' => 'Av. Italia 2345, Montevideo', 'analysis' => 'Large hardware store with no online catalog. Significant opportunity for e-commerce expansion and local SEO. Estimated monthly revenue: $40,000-$55,000.', 'metrics' => '{"foot_traffic": "medium", "digital_presence": "none", "competition": 4, "potential_score": 71}', 'created_at' => '2026-03-12'],
    ];
}

function getDummyProposals() {
    return [
        ['id' => 1, 'report_id' => 1, 'business_name' => 'Kiosco El Sol', 'proposal_text' => 'We propose a comprehensive digital marketing package including: Google My Business setup and optimization, Facebook/Instagram ad campaign targeting 5km radius, monthly content calendar with 12 posts, and performance analytics dashboard. Investment: $500/month for 3 months.', 'status' => 'sent', 'created_at' => '2026-03-02', 'sent_at' => '2026-03-03'],
        ['id' => 2, 'report_id' => 2, 'business_name' => 'Carnicería Don Pedro', 'proposal_text' => 'Tailored marketing strategy for local butcher shop: Google My Business + Maps optimization, WhatsApp Business integration, weekly Facebook promotions featuring daily specials, and customer loyalty program design. Investment: $350/month for 6 months.', 'status' => 'replied', 'created_at' => '2026-03-06', 'sent_at' => '2026-03-07'],
        ['id' => 3, 'report_id' => 3, 'business_name' => 'Florería Primavera', 'proposal_text' => 'Premium digital presence package: Instagram content strategy with professional photography, influencer collaborations (3/month), Google Ads for delivery, seasonal email campaigns, and website redesign. Investment: $800/month for 3 months.', 'status' => 'draft', 'created_at' => '2026-03-11', 'sent_at' => null],
        ['id' => 4, 'report_id' => 4, 'business_name' => 'Ferretería Central', 'proposal_text' => 'E-commerce launch package: Online catalog development, Google Shopping integration, local SEO optimization, Facebook marketplace presence, and YouTube tutorial content strategy. Investment: $1,200/month for 6 months.', 'status' => 'draft', 'created_at' => '2026-03-13', 'sent_at' => null],
    ];
}

function getDummyActivities() {
    return [
        ['action' => 'Created new ad campaign', 'entity' => 'Summer Coffee Campaign', 'entity_type' => 'ad', 'time' => '2 hours ago', 'icon' => 'campaign'],
        ['action' => 'New client added', 'entity' => 'Gimnasio Power', 'entity_type' => 'client', 'time' => '5 hours ago', 'icon' => 'person_add'],
        ['action' => 'Report generated', 'entity' => 'Ferretería Central', 'entity_type' => 'report', 'time' => '1 day ago', 'icon' => 'assessment'],
        ['action' => 'Proposal sent', 'entity' => 'Carnicería Don Pedro', 'entity_type' => 'proposal', 'time' => '2 days ago', 'icon' => 'send'],
        ['action' => 'Ad status changed to active', 'entity' => 'Premium Properties Showcase', 'entity_type' => 'ad', 'time' => '3 days ago', 'icon' => 'toggle_on'],
        ['action' => 'Client profile updated', 'entity' => 'TechStore UY', 'entity_type' => 'client', 'time' => '4 days ago', 'icon' => 'edit'],
        ['action' => 'Proposal replied', 'entity' => 'Kiosco El Sol', 'entity_type' => 'proposal', 'time' => '5 days ago', 'icon' => 'reply'],
        ['action' => 'New report created', 'entity' => 'Florería Primavera', 'entity_type' => 'report', 'time' => '6 days ago', 'icon' => 'note_add'],
    ];
}
