<?php
require_once 'database.php';

// Create database and tables
class DatabaseSetup {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function createDatabase() {
        try {
            // Connect without database name first
            $pdo = new PDO(
                "mysql:host=" . Config::get('db_host'),
                Config::get('db_user'),
                Config::get('db_pass')
            );
            
            // Create database
            $pdo->exec("CREATE DATABASE IF NOT EXISTS " . Config::get('db_name'));
            $pdo->exec("USE " . Config::get('db_name'));
            
            echo "Database created successfully!<br>";
            
        } catch(PDOException $e) {
            die("Database creation failed: " . $e->getMessage());
        }
    }

    public function createTables() {
        try {
            // Services table
            $this->db->query("CREATE TABLE IF NOT EXISTS services (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                description TEXT NOT NULL,
                icon VARCHAR(100) NOT NULL,
                image_url VARCHAR(255),
                status ENUM('active', 'inactive') DEFAULT 'active',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )");

            // Team members table
            $this->db->query("CREATE TABLE IF NOT EXISTS team_members (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                specialty VARCHAR(255) NOT NULL,
                bio TEXT NOT NULL,
                image_url VARCHAR(255),
                order_index INT DEFAULT 0,
                status ENUM('active', 'inactive') DEFAULT 'active',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )");

            // Testimonials table
            $this->db->query("CREATE TABLE IF NOT EXISTS testimonials (
                id INT AUTO_INCREMENT PRIMARY KEY,
                client_name VARCHAR(255) NOT NULL,
                testimonial_text TEXT NOT NULL,
                rating INT DEFAULT 5,
                status ENUM('active', 'inactive') DEFAULT 'active',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )");

            // Gallery items table
            $this->db->query("CREATE TABLE IF NOT EXISTS gallery_items (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                description TEXT,
                image_url VARCHAR(255),
                category VARCHAR(100) NOT NULL,
                order_index INT DEFAULT 0,
                status ENUM('active', 'inactive') DEFAULT 'active',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )");

            // Contact messages table
            $this->db->query("CREATE TABLE IF NOT EXISTS contact_messages (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                email VARCHAR(255) NOT NULL,
                phone VARCHAR(50) NOT NULL,
                message TEXT NOT NULL,
                status ENUM('new', 'read', 'replied') DEFAULT 'new',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");

            // Site settings table
            $this->db->query("CREATE TABLE IF NOT EXISTS site_settings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                setting_key VARCHAR(100) UNIQUE NOT NULL,
                setting_value TEXT,
                setting_type ENUM('text', 'textarea', 'number', 'email', 'phone') DEFAULT 'text',
                description TEXT,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )");

            // Admin users table
            $this->db->query("CREATE TABLE IF NOT EXISTS admin_users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(100) UNIQUE NOT NULL,
                password VARCHAR(255) NOT NULL,
                email VARCHAR(255),
                role ENUM('super_admin', 'admin') DEFAULT 'admin',
                last_login TIMESTAMP NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");

            echo "Tables created successfully!<br>";
            
            // Insert default data
            $this->insertDefaultData();
            
        } catch(PDOException $e) {
            die("Table creation failed: " . $e->getMessage());
        }
    }

    private function insertDefaultData() {
        try {
            // Insert default admin user
            $hashedPassword = password_hash(Config::get('admin_password'), PASSWORD_DEFAULT);
            $this->db->query("INSERT IGNORE INTO admin_users (username, password, email, role) VALUES (?, ?, ?, ?)", [
                Config::get('admin_username'),
                $hashedPassword,
                Config::get('site_email'),
                'super_admin'
            ]);

            // Insert default services
            $services = [
                ['Odontología General', 'Revisiones, limpiezas, empastes y tratamientos preventivos para mantener tu boca sana.', 'fa-teeth'],
                ['Implantes Dentales', 'Recupera tu sonrisa con implantes de última generación y resultados naturales.', 'fa-tooth'],
                ['Ortodoncia', 'Brackets metálicos, estéticos e invisibles. Soluciones para todas las edades.', 'fa-smile'],
                ['Estética Dental', 'Blanqueamiento, carillas y diseño de sonrisa para lucir una dentadura perfecta.', 'fa-star'],
                ['Endodoncia', 'Tratamiento de conductos radiculares con técnicas mínimamente invasivas.', 'fa-user-injured'],
                ['Odontopediatría', 'Cuidado dental especializado para los más pequeños de la casa.', 'fa-child']
            ];

            foreach ($services as $service) {
                $this->db->query("INSERT IGNORE INTO services (title, description, icon) VALUES (?, ?, ?)", $service);
            }

            // Insert default team members
            $team = [
                ['Dr. Carlos Martínez', 'Director y Odontólogo', 'Especializado en implantología y cirugía oral con más de 20 años de experiencia.'],
                ['Dra. Ana García', 'Ortodoncista', 'Experta en ortodoncia invisible y tratamientos de alineación dental.'],
                ['Dr. Miguel López', 'Endodoncista', 'Especialista en tratamientos de conductos con microscopio operatorio.'],
                ['Dra. Laura Fernández', 'Odontopediatra', 'Dedicada al cuidado dental infantil con un enfoque amable y cercano.']
            ];

            foreach ($team as $index => $member) {
                $this->db->query("INSERT IGNORE INTO team_members (name, specialty, bio, order_index) VALUES (?, ?, ?, ?)", 
                    [$member[0], $member[1], $member[2], $index]);
            }

            // Insert default testimonials
            $testimonials = [
                ['María Rodríguez', 'Excelente atención desde el primer momento. El equipo es muy profesional y el trato es cercano y humano. Me hicieron un implante dental y el resultado ha sido perfecto. Totalmente recomendable.'],
                ['Juan Pérez', 'Llevo años viniendo a esta clínica y siempre he recibido un servicio excepcional. Los doctores son muy profesionales y las instalaciones están impecables. Mi familia y yo estamos encantados.'],
                ['Carmen Sánchez', 'Me hicieron un blanqueamiento dental y el resultado superó mis expectativas. El personal es muy amable y te explican todo con mucha claridad. Sin duda, la mejor clínica dental de la zona.']
            ];

            foreach ($testimonials as $testimonial) {
                $this->db->query("INSERT IGNORE INTO testimonials (client_name, testimonial_text) VALUES (?, ?)", $testimonial);
            }

            // Insert default gallery items
            $gallery = [
                ['Recepción Principal', 'Área de recepción moderna y acogedora', 'reception'],
                ['Consultorio 1', 'Consultorio equipado con tecnología dental avanzada', 'consulting'],
                ['Radiología Digital', 'Sistema de radiografía digital de alta definición', 'technology'],
                ['Sala de Espera', 'Zona de espera confortable para pacientes', 'waiting'],
                ['Consultorio 2', 'Segundo consultorio para tratamientos especializados', 'consulting'],
                ['Laboratorio Digital', 'Laboratorio con diseño CAD/CAM', 'technology']
            ];

            foreach ($gallery as $index => $item) {
                $this->db->query("INSERT IGNORE INTO gallery_items (title, description, category, order_index) VALUES (?, ?, ?, ?)", 
                    [$item[0], $item[1], $item[2], $index]);
            }

            // Insert default site settings
            $settings = [
                ['site_name', Config::get('site_name'), 'text', 'Nombre del sitio web'],
                ['site_email', Config::get('site_email'), 'email', 'Email de contacto principal'],
                ['site_phone', Config::get('site_phone'), 'phone', 'Teléfono de contacto principal'],
                ['site_address', 'Calle Principal, 123, 28001 Madrid, España', 'text', 'Dirección de la clínica'],
                ['site_hours', 'Lunes - Viernes: 9:00 - 20:00<br>Sábados: 10:00 - 14:00', 'textarea', 'Horario de atención'],
                ['about_title', 'Sobre Nuestra Clínica', 'text', 'Título de la sección sobre nosotros'],
                ['about_description', 'Con más de 15 años de experiencia en el sector de la odontología, nuestra clínica dental se ha consolidado como un referente en cuidado bucodental integral.', 'textarea', 'Descripción principal de la clínica'],
                ['hero_title', 'Tu Sonrisa es Nuestra Prioridad', 'text', 'Título principal del hero'],
                ['hero_subtitle', 'Cuidamos de tu salud dental con profesionalidad, tecnología de vanguardia y un trato cercano y personalizado.', 'textarea', 'Subtítulo del hero']
            ];

            foreach ($settings as $setting) {
                $this->db->query("INSERT IGNORE INTO site_settings (setting_key, setting_value, setting_type, description) VALUES (?, ?, ?, ?)", $setting);
            }

            echo "Default data inserted successfully!<br>";

        } catch(PDOException $e) {
            echo "Error inserting default data: " . $e->getMessage() . "<br>";
        }
    }
}

// Run setup
if (isset($_GET['setup'])) {
    $setup = new DatabaseSetup();
    $setup->createDatabase();
    $setup->createTables();
    echo "<br><strong>Database setup completed!</strong><br>";
    echo "<a href='admin/login.php'>Go to Admin Login</a>";
}
?>
