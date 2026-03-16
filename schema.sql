-- Marketing Management App - PostgreSQL Schema
-- Run this SQL to set up the database

CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(255) DEFAULT 'Admin',
    role VARCHAR(50) DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS clients (
    id SERIAL PRIMARY KEY,
    company_name VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    location VARCHAR(255),
    email VARCHAR(255),
    phone VARCHAR(50),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS ads (
    id SERIAL PRIMARY KEY,
    client_id INTEGER REFERENCES clients(id) ON DELETE SET NULL,
    title VARCHAR(255) NOT NULL,
    platform VARCHAR(100),
    budget DECIMAL(12, 2) DEFAULT 0,
    status VARCHAR(50) DEFAULT 'draft',
    start_date DATE,
    end_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS reports (
    id SERIAL PRIMARY KEY,
    business_name VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    location VARCHAR(255),
    analysis TEXT,
    metrics JSONB,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS proposals (
    id SERIAL PRIMARY KEY,
    report_id INTEGER REFERENCES reports(id) ON DELETE SET NULL,
    client_id INTEGER REFERENCES clients(id) ON DELETE SET NULL,
    proposal_text TEXT,
    status VARCHAR(50) DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS activity_log (
    id SERIAL PRIMARY KEY,
    action VARCHAR(255) NOT NULL,
    entity_type VARCHAR(50),
    entity_id INTEGER,
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin user (password: admin123)
-- You should change this password after first login
INSERT INTO users (email, password, name, role) VALUES
('admin@chicoslaspelotas.uy', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin');

-- Sample clients
INSERT INTO clients (company_name, category, location, email, phone, notes) VALUES
('Panadería El Trigal', 'Panadería', 'Montevideo, Uruguay', 'contacto@eltrigal.uy', '+598 2345 6789', 'Cliente desde 2024. Interesado en publicidad digital.'),
('Carnicería Don Pedro', 'Carnicería', 'Punta del Este, Uruguay', 'info@donpedro.uy', '+598 2456 7890', 'Quiere aumentar visibilidad en redes sociales.'),
('Kiosco La Esquina', 'Kiosco', 'Maldonado, Uruguay', 'laesquina@mail.com', '+598 2567 8901', 'Nuevo cliente potencial.'),
('Farmacia Salud+', 'Farmacia', 'Montevideo, Uruguay', 'ventas@saludplus.uy', '+598 2678 9012', 'Campaña de temporada.'),
('Restaurante Mar Azul', 'Restaurante', 'Colonia, Uruguay', 'reservas@marazul.uy', '+598 2789 0123', 'Interesado en Google Ads.');

-- Sample ads
INSERT INTO ads (client_id, title, platform, budget, status, start_date, end_date) VALUES
(1, 'Campaña Pan Artesanal', 'Instagram', 250.00, 'active', '2025-01-15', '2025-03-15'),
(1, 'Google Ads - Panadería', 'Google Ads', 400.00, 'active', '2025-02-01', '2025-04-01'),
(2, 'Promo Asado Fin de Semana', 'Facebook', 180.00, 'paused', '2025-01-20', '2025-02-20'),
(3, 'Kiosco Delivery App', 'Instagram', 120.00, 'draft', '2025-03-01', '2025-05-01'),
(4, 'Campaña Salud Invierno', 'Google Ads', 350.00, 'active', '2025-03-01', '2025-06-01'),
(5, 'Reservas Online', 'Facebook', 200.00, 'completed', '2024-11-01', '2025-01-31');

-- Sample reports
INSERT INTO reports (business_name, category, location, analysis, metrics) VALUES
('Almacén Don José', 'Almacén', 'Pocitos, Montevideo', 'Negocio con alto tráfico peatonal. Oportunidad para publicidad en redes sociales y delivery apps. Competencia moderada en la zona.', '{"foot_traffic": "high", "competition": "medium", "digital_presence": "low", "potential_score": 85}'),
('Ferretería Central', 'Ferretería', 'Centro, Montevideo', 'Ubicación estratégica en zona comercial. Sin presencia digital. Gran oportunidad de captación de clientes online.', '{"foot_traffic": "medium", "competition": "low", "digital_presence": "none", "potential_score": 92}'),
('Cafetería Aroma', 'Cafetería', 'Carrasco, Montevideo', 'Negocio premium con clientela fija. Oportunidad para fidelización y delivery.', '{"foot_traffic": "medium", "competition": "high", "digital_presence": "medium", "potential_score": 70}');

-- Sample proposals
INSERT INTO proposals (report_id, client_id, proposal_text, status) VALUES
(1, NULL, 'Propuesta de Marketing Digital para Almacén Don José: Campaña integral en Instagram y Facebook con enfoque en delivery y promociones semanales. Presupuesto estimado: $300/mes.', 'draft'),
(2, NULL, 'Propuesta para Ferretería Central: Creación de presencia digital completa - Google My Business, Instagram, y campaña de Google Ads local. Presupuesto estimado: $500/mes.', 'sent'),
(3, NULL, 'Propuesta para Cafetería Aroma: Programa de fidelización digital + campaña de Instagram con influencers locales. Presupuesto estimado: $400/mes.', 'replied');
