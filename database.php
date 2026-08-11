<?php
/**
 * MySQL connection (PDO) plus the schema installer.
 *
 * db() hands back a single shared connection. On the very first request it
 * creates the database, the tables and the starter rows, so a fresh checkout
 * only needs working MySQL credentials in config.php - no .sql file to import.
 */

declare(strict_types=1);

/** Shared PDO handle. */
function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', DB_HOST, DB_PORT, DB_NAME, DB_CHARSET);

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        // 1049 = unknown database. Anything else is a real connection problem.
        if (!AUTO_MIGRATE || (int) $e->getCode() !== 1049) {
            fail_hard('Database connection failed.', $e);
        }

        $serverDsn = sprintf('mysql:host=%s;port=%s;charset=%s', DB_HOST, DB_PORT, DB_CHARSET);
        try {
            $server = new PDO($serverDsn, DB_USER, DB_PASS, $options);
            $server->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $inner) {
            fail_hard('Could not create the database.', $inner);
        }
    }

    if (AUTO_MIGRATE) {
        install_schema($pdo);
    }

    return $pdo;
}

/** Stop with a readable message instead of a stack trace on a live site. */
function fail_hard(string $message, Throwable $e): void
{
    error_log($message . ' ' . $e->getMessage());
    http_response_code(500);

    $detail = DEBUG_MODE ? '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>' : '';
    exit('<h1>' . htmlspecialchars($message) . '</h1>'
        . '<p>Check the database settings in config.php.</p>' . $detail);
}

// ---------------------------------------------------------------------------
// Query shortcuts
// ---------------------------------------------------------------------------

/** Run a prepared statement and return the statement. */
function q(string $sql, array $params = []): PDOStatement
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

/** Fetch every row. */
function fetch_all(string $sql, array $params = []): array
{
    return q($sql, $params)->fetchAll();
}

/** Fetch the first row, or null. */
function fetch_one(string $sql, array $params = []): ?array
{
    $row = q($sql, $params)->fetch();
    return $row === false ? null : $row;
}

/** Fetch a single scalar value. */
function fetch_value(string $sql, array $params = [])
{
    $value = q($sql, $params)->fetchColumn();
    return $value === false ? null : $value;
}

// ---------------------------------------------------------------------------
// Schema
// ---------------------------------------------------------------------------

/** Create every table once, then seed the starter content. */
function install_schema(PDO $pdo): void
{
    // Cheap guard: if the last table of the installer exists we are done.
    static $checked = false;
    if ($checked) {
        return;
    }
    $checked = true;

    $exists = $pdo->query("SHOW TABLES LIKE 'settings'")->fetchColumn();
    if ($exists) {
        return;
    }

    $engine = 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';

    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        username     VARCHAR(60)  NOT NULL UNIQUE,
        password     VARCHAR(255) NOT NULL,
        name         VARCHAR(120) NOT NULL DEFAULT 'Administrator',
        last_login   DATETIME NULL,
        created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) $engine");

    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
        setting_key   VARCHAR(80) PRIMARY KEY,
        setting_value TEXT NULL
    ) $engine");

    $pdo->exec("CREATE TABLE IF NOT EXISTS skills (
        id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name        VARCHAR(120) NOT NULL,
        percent     TINYINT UNSIGNED NOT NULL DEFAULT 80,
        description VARCHAR(255) NOT NULL DEFAULT '',
        category    VARCHAR(60)  NOT NULL DEFAULT 'General',
        sort_order  INT NOT NULL DEFAULT 0,
        created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) $engine");

    $pdo->exec("CREATE TABLE IF NOT EXISTS projects (
        id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        title        VARCHAR(190) NOT NULL,
        category     VARCHAR(60)  NOT NULL DEFAULT 'other',
        summary      TEXT NULL,
        tags         VARCHAR(500) NOT NULL DEFAULT '',
        features     TEXT NULL,
        challenge    TEXT NULL,
        solution     TEXT NULL,
        architecture TEXT NULL,
        impact       TEXT NULL,
        image        VARCHAR(255) NOT NULL DEFAULT '',
        github_url   VARCHAR(255) NOT NULL DEFAULT '',
        live_url     VARCHAR(255) NOT NULL DEFAULT '',
        featured     TINYINT(1) NOT NULL DEFAULT 0,
        sort_order   INT NOT NULL DEFAULT 0,
        created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) $engine");

    $pdo->exec("CREATE TABLE IF NOT EXISTS experience (
        id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        role        VARCHAR(190) NOT NULL,
        company     VARCHAR(190) NOT NULL DEFAULT '',
        location    VARCHAR(190) NOT NULL DEFAULT '',
        start_date  VARCHAR(40)  NOT NULL DEFAULT '',
        end_date    VARCHAR(40)  NOT NULL DEFAULT '',
        is_current  TINYINT(1) NOT NULL DEFAULT 0,
        description TEXT NULL,
        sort_order  INT NOT NULL DEFAULT 0,
        created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) $engine");

    $pdo->exec("CREATE TABLE IF NOT EXISTS education (
        id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        degree      VARCHAR(190) NOT NULL,
        institution VARCHAR(190) NOT NULL DEFAULT '',
        field       VARCHAR(190) NOT NULL DEFAULT '',
        start_year  VARCHAR(20)  NOT NULL DEFAULT '',
        end_year    VARCHAR(20)  NOT NULL DEFAULT '',
        grade       VARCHAR(80)  NOT NULL DEFAULT '',
        description TEXT NULL,
        sort_order  INT NOT NULL DEFAULT 0,
        created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) $engine");

    $pdo->exec("CREATE TABLE IF NOT EXISTS certifications (
        id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        title          VARCHAR(190) NOT NULL,
        issuer         VARCHAR(190) NOT NULL DEFAULT '',
        issue_date     VARCHAR(40)  NOT NULL DEFAULT '',
        credential_url VARCHAR(255) NOT NULL DEFAULT '',
        image          VARCHAR(255) NOT NULL DEFAULT '',
        description    TEXT NULL,
        sort_order     INT NOT NULL DEFAULT 0,
        created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) $engine");

    $pdo->exec("CREATE TABLE IF NOT EXISTS messages (
        id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name       VARCHAR(120) NOT NULL,
        email      VARCHAR(190) NOT NULL,
        subject    VARCHAR(190) NOT NULL,
        message    TEXT NOT NULL,
        ip         VARCHAR(45) NOT NULL DEFAULT '',
        is_read    TINYINT(1) NOT NULL DEFAULT 0,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX (created_at)
    ) $engine");

    seed_database($pdo);
}

/** Insert the starter admin account and the original portfolio content. */
function seed_database(PDO $pdo): void
{
    $pdo->prepare('INSERT INTO users (username, password, name) VALUES (?, ?, ?)')
        ->execute([
            DEFAULT_ADMIN_USER,
            password_hash(DEFAULT_ADMIN_PASS, PASSWORD_DEFAULT),
            'Administrator',
        ]);

    $insertSetting = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)');
    foreach (default_settings() as $key => $value) {
        $insertSetting->execute([$key, $value]);
    }

    $skill = $pdo->prepare('INSERT INTO skills (name, percent, description, category, sort_order) VALUES (?, ?, ?, ?, ?)');
    $skills = [
        ['Languages',       92, 'JavaScript, Python, SQL',                          'Core'],
        ['Frontend',        90, 'HTML5, CSS3, UI Animation, Accessibility',         'Core'],
        ['Backend',         88, 'PHP, FastAPI, Node.js, REST API, JWT Auth',        'Core'],
        ['Cloud & DevOps',  87, 'AWS Lambda, S3, API Gateway, CloudWatch, IAM',     'Cloud'],
        ['Databases',       86, 'MySQL, PostgreSQL, MongoDB, Query Optimization',   'Data'],
        ['Frameworks',      84, 'FastAPI, Express, Flask, Service Layer Patterns',  'Core'],
        ['Tools',           91, 'Git, GitHub Actions, VS Code, Postman',            'Tooling'],
        ['Version Control', 94, 'Git Flow, PR Reviews, Release Tagging',            'Tooling'],
    ];
    foreach ($skills as $i => $row) {
        $skill->execute([$row[0], $row[1], $row[2], $row[3], $i]);
    }

    $project = $pdo->prepare(
        'INSERT INTO projects
            (title, category, summary, tags, features, challenge, solution, architecture, impact, github_url, live_url, featured, sort_order)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $project->execute([
        'Cloud-Based Recruitment & Placement Platform',
        'cloud',
        'Designed as a serverless-ready placement workflow platform supporting candidate lifecycle tracking, recruiter workflows, and secure admin controls.',
        'AWS Lambda, Amazon S3, API Gateway, CloudWatch, IAM, Cloudflare, PostgreSQL, FastAPI, JWT, REST API, RBAC',
        'Role-based dashboards, secure authentication, candidate pipeline states, recruiter-event logging.',
        'Enforcing strict access boundaries while preserving a responsive user workflow.',
        'JWT tokens with role claims, API gateway routing policies, and IAM-scoped service integration.',
        'Cloudflare edge -> S3 static frontend -> API Gateway -> Lambda/FastAPI services -> PostgreSQL.',
        'Reduced manual workflow delays and improved traceability with CloudWatch metrics.',
        'https://github.com/ABIMADHAN/cloud-recruitment-platform',
        'https://madhan-g-portfolio.pages.dev/',
        1,
        0,
    ]);
    $project->execute([
        'Portfolio UI System',
        'frontend',
        'A handcrafted design system using semantic HTML, modern CSS, and progressive JavaScript with animation primitives and accessibility-first components.',
        'HTML5, CSS3, Vanilla JS, PHP',
        'Reusable style tokens, interaction modules, theme switching, reduced-motion support.',
        'Keeping a rich animated interface fast and accessible on low-end devices.',
        'Built reusable style tokens, interaction modules, and progressive enhancement patterns.',
        'Plain PHP pages rendered server-side, MySQL content store, admin panel for every section.',
        'Consistent look across every page with no framework payload to download.',
        'https://github.com/ABIMADHAN',
        'index.php',
        1,
        1,
    ]);

    $experience = $pdo->prepare(
        'INSERT INTO experience (role, company, location, start_date, end_date, is_current, description, sort_order)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $experiences = [
        ['Frontend Foundation', 'Independent Projects', 'Karur, India', '2023', '2023', 0,
            'Built responsive interfaces with semantic HTML, modern CSS architecture, and component-level JavaScript interactions.'],
        ['Backend API Engineering', 'Independent Projects', 'Karur, India', '2024', '2024', 0,
            'Designed REST services with authentication, role-based access, and persistent data workflows.'],
        ['Cloud-Centered Platform Design', 'Academic & Personal Work', 'Karur, India', '2025', '2025', 0,
            'Integrated AWS Lambda, API Gateway, and S3 with FastAPI services and production monitoring through CloudWatch.'],
        ['Product-Grade Portfolio and Delivery', 'Personal Work', 'Karur, India', '2026', '', 1,
            'Focused on premium UI/UX, performance optimization, and professional presentation to support career opportunities.'],
    ];
    foreach ($experiences as $i => $row) {
        $experience->execute([$row[0], $row[1], $row[2], $row[3], $row[4], $row[5], $row[6], $i]);
    }

    $education = $pdo->prepare(
        'INSERT INTO education (degree, institution, field, start_year, end_year, grade, description, sort_order)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $education->execute([
        'B.E. in Computer Science and Engineering',
        'Anna University',
        'Computer Science and Engineering',
        '2023',
        '2027',
        '',
        'Focused on software engineering, data systems, and cloud-enabled application development.',
        0,
    ]);
    $education->execute([
        'Higher Secondary Certificate',
        'Government Higher Secondary School',
        'Computer Science, Mathematics, Physics',
        '2022',
        '2023',
        '',
        'Foundation in mathematics, physics, and introductory computer science.',
        1,
    ]);

    $cert = $pdo->prepare(
        'INSERT INTO certifications (title, issuer, issue_date, credential_url, description, sort_order)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $certs = [
        ['AWS Cloud Foundations', 'Amazon Web Services', '2025', '',
            'Core cloud services, architecture principles, and IAM fundamentals.'],
        ['Backend API Engineering', 'Online Certification', '2024', '',
            'RESTful architecture, authentication, and production API best practices.'],
        ['Frontend Performance and UX', 'Online Certification', '2024', '',
            'Accessible UI systems, motion design, and rendering optimization.'],
        ['JavaScript Application Architecture', 'Online Certification', '2023', '',
            'Module patterns, state handling, and maintainable browser application design.'],
    ];
    foreach ($certs as $i => $row) {
        $cert->execute([$row[0], $row[1], $row[2], $row[3], $row[4], $i]);
    }
}

/**
 * Starter values for the settings table. These are also the fallback used by
 * setting() when a key was deleted by hand.
 */
function default_settings(): array
{
    return [
        // Site identity
        'brand_mark'       => 'MG',
        'brand_name'       => 'Madhan G',
        'full_name'        => 'Madhan G',
        'role_title'       => 'Software Engineer',
        'site_title'       => 'Madhan G | Software Engineer Portfolio',
        'meta_description' => 'Portfolio of Madhan G, a software engineer focused on cloud-first products, full stack engineering, and scalable platform design.',
        'profile_image'    => 'uploads/profile/profile.jpg',
        'profile_alt'      => 'Portrait of Madhan G',
        'resume_file'      => 'uploads/profile/Madhan_G_Resume.pdf',
        'footer_text'      => '&copy; 2026 Madhan G. All rights reserved.',
        'github_url'       => 'https://github.com/ABIMADHAN',
        'linkedin_url'     => 'https://www.linkedin.com/in/madhang2006/',
        'email'            => 'abimadhan2006@gmail.com',
        'phone'            => '+91 6380839505',
        'location'         => 'Karur, Tamil Nadu, India',

        // Hero
        'hero_kicker'            => 'Software Engineer',
        'hero_heading_before'    => 'Designing reliable products with',
        'hero_heading_highlight' => 'premium user experience',
        'hero_heading_after'     => 'and cloud-first engineering.',
        'hero_typing_words'      => "Full Stack Engineer\nAWS Cloud Practitioner\nAPI-First Product Builder\nPerformance-Focused Frontend Developer",
        'hero_intro'             => 'I am Madhan G, a software engineer focused on building maintainable web systems that balance elegant interface design with robust backend architecture. I enjoy solving product problems through clean engineering, thoughtful UX, and measurable outcomes.',
        'hero_metrics'           => "12|+|Projects Delivered\n3|+|Years Building\n8|+|Cloud Integrations",

        // Section headers
        'skills_title'           => 'Technical Skill Matrix',
        'skills_subtitle'        => 'A practical stack centered around scalable product development and cloud-native deployment workflows.',
        'projects_home_title'    => 'Featured Projects',
        'projects_home_subtitle' => 'Selected engineering work focused on product outcomes, architecture discipline, and deployment reliability.',
        'projects_page_title'    => 'Featured Engineering Work',
        'projects_page_subtitle' => 'Project case studies with architecture decisions, delivery constraints, and measurable impact.',
        'experience_title'       => 'Professional Experience',
        'experience_subtitle'    => 'Engineering roles and project work across frontend systems, backend APIs, and cloud delivery.',
        'education_title'        => 'Education',
        'education_subtitle'     => 'Academic foundation in computer science, software engineering, and data systems.',
        'certifications_title'   => 'Certifications',
        'certifications_subtitle' => 'Credentials validating cloud, API, and software engineering fundamentals.',

        // Cloud architecture block
        'cloud_title'           => 'AWS Cloud Project Architecture',
        'cloud_subtitle'        => 'Cloud-native recruitment platform designed for reliability, observability, and secure role-based access.',
        'cloud_project_title'   => 'Cloud-Based Recruitment & Placement Platform',
        'cloud_project_summary' => 'Serverless architecture connecting frontend workflows with authenticated API endpoints, asynchronous processing, and centralized observability.',
        'cloud_items'           => "AWS Lambda: Stateless business workflows\nAmazon S3: Static assets and document storage\nAPI Gateway: Controlled public entry layer\nCloudWatch: Logging, metrics, and alerting\nIAM: Fine-grained permission model\nCloudflare: Edge security, DNS, and caching\nPostgreSQL: Persistent relational data\nFastAPI: Typed service endpoints\nJWT + RBAC: Secure multi-role sessions",

        // Resume block
        'resume_title'   => 'Resume Snapshot',
        'resume_heading' => 'Madhan G | Software Engineer',
        'resume_summary' => 'Focus areas: Full stack engineering, cloud-native backend systems, API design, and production-quality frontend architecture.',
        'resume_bullets' => "Built and deployed cloud-integrated web applications using AWS and FastAPI.\nImplemented JWT-based authentication and role-based access for scalable systems.\nEngineered responsive interfaces with performance and accessibility at the core.",

        // About page
        'about_title'                => 'About Madhan G',
        'about_subtitle'             => 'Engineer focused on building meaningful products with strong architecture, usability, and delivery discipline.',
        'about_summary_heading'      => 'Professional Summary',
        'about_professional_summary' => 'I build scalable, secure, and maintainable software solutions by combining frontend quality with backend resilience. My approach blends user-centered thinking, clean API contracts, and cloud-native delivery workflows.',
        'about_objective_heading'    => 'Career Objective',
        'about_career_objective'     => 'To contribute as a software engineer in high-impact teams where product quality, technical depth, and measurable business outcomes are equally valued.',
        'about_timeline_title'       => 'Career Timeline',
        'about_achievements_title'   => 'Achievements',
        'about_achievements'         => "Developed a cloud-enabled recruitment platform with secure role management and monitoring.\nDelivered multiple end-to-end web applications using API-driven architecture.\nMaintained clean code quality standards with reusable modules and accessibility-first UI patterns.\nImproved application responsiveness through performance optimization and lightweight scripting.",

        // Contact page
        'contact_title'          => 'Let us build something meaningful',
        'contact_subtitle'       => 'Open to software engineering roles, internships, cloud projects, and product-focused collaborations.',
        'contact_linkedin_label' => 'www.linkedin.com/in/madhang2006',
        'contact_github_label'   => 'github.com/ABIMADHAN',
        'contact_resume_title'   => 'Interactive Resume Preview',
        'contact_resume_summary' => 'Software Engineer with hands-on experience in modern frontend systems, API engineering, and cloud deployment workflows.',
        'contact_resume_bullets' => "Core stack: HTML5, CSS3, JavaScript, PHP, Python, SQL\nCloud stack: AWS Lambda, S3, API Gateway, CloudWatch, IAM, Cloudflare\nBackend stack: PHP, FastAPI, REST API, JWT authentication, RBAC, MySQL",
    ];
}
