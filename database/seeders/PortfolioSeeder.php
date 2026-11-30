<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@bolys.dev'],
            [
                'name' => 'Bolys',
                'password' => Hash::make('password'),
            ]
        );

        $settings = [
            'developer_name' => 'Bolys',
            'role_title' => 'Full-Stack Architect & Systems Engineer',
            'availability' => 'Disponible pour missions & architecture',
            'location' => 'Paris / Remote',
            'bio_short' => 'Je conçois des systèmes web haute performance, des APIs résilientes et des interfaces chirurgicales — de la base de données jusqu\'au pixel.',
            'github_url' => 'https://github.com/bolys',
            'linkedin_url' => 'https://linkedin.com/in/bolys',
            'email_contact' => 'contact@bolys.dev',
            'years_exp' => '5+',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::setValue($key, $value);
        }

        $projects = [
            [
                'title' => 'NexusPulse — Distributed Telemetry Engine',
                'slug' => 'nexuspulse-telemetry',
                'tagline' => 'Pipeline temps réel traitant 45k événements/sec avec Laravel Octane, Redis Streams et ClickHouse.',
                'description' => "Architecture complète d'ingestion et de visualisation de logs applicatifs en temps réel.\n\n• Ingestion asynchrone via Redis Streams & workers Horizon\n• Stockage analytique colonne sur ClickHouse pour des requêtes sub-50ms\n• Dashboard temps réel via WebSockets & Alpine.js\n• Alerting automatisé avec webhooks Slack & PagerDuty",
                'category' => 'Backend / API',
                'tech_stack' => ['Laravel 13', 'Octane', 'Redis Streams', 'ClickHouse', 'Docker'],
                'metrics' => ['Latence p99' => '14ms', 'Débit' => '45k/s', 'Uptime' => '99.98%'],
                'live_url' => 'https://nexuspulse.demo.dev',
                'github_url' => 'https://github.com/bolys/nexuspulse',
                'is_featured' => true,
                'sort_order' => 1,
                'status' => 'published',
            ],
            [
                'title' => 'KryptonPay — Multi-Tenant Billing Core',
                'slug' => 'kryptonpay-billing',
                'tagline' => 'Moteur de facturation SaaS idempotent avec gestion de webhooks Stripe, quotas et grand livre comptable.',
                'description' => "Système financier conçu pour la fiabilité absolue (zéro double facturation).\n\n• Machine à états stricte pour les abonnements et factures\n• Clés d'idempotence et verrouillage pessimiste SQL\n• Réconciliation automatique des webhooks Stripe\n• Export comptable FEC & API GraphQL/REST documentée",
                'category' => 'Full-Stack',
                'tech_stack' => ['PHP 8.5', 'Laravel', 'PostgreSQL', 'Stripe API', 'Tailwind v4'],
                'metrics' => ['Volume' => '2.4M€/an', 'Erreurs' => '0.00%', 'Tests' => '340+'],
                'live_url' => 'https://kryptonpay.demo.dev',
                'github_url' => 'https://github.com/bolys/kryptonpay',
                'is_featured' => true,
                'sort_order' => 2,
                'status' => 'published',
            ],
            [
                'title' => 'AetherDeploy — Zero-Downtime PaaS CLI',
                'slug' => 'aetherdeploy-paas',
                'tagline' => 'Orchestrateur léger de déploiements containerisés avec rollback instantané et certificats TLS auto.',
                'description' => "Alternative self-hosted pour déployer des apps Laravel & Node sur des VPS nus.\n\n• Provisioning automatisé Docker + Caddy reverse proxy\n• Healthchecks blue/green avant bascule du trafic\n• CLI interactive avec streaming des logs SSH",
                'category' => 'DevOps / Cloud',
                'tech_stack' => ['Go', 'Docker', 'Caddy', 'Linux', 'GitHub Actions'],
                'metrics' => ['Deploy' => '< 28s', 'Rollback' => '2s', 'RAM' => '42MB'],
                'live_url' => null,
                'github_url' => 'https://github.com/bolys/aetherdeploy',
                'is_featured' => true,
                'sort_order' => 3,
                'status' => 'published',
            ],
            [
                'title' => 'SynthDocs — AI Codebase Explorer',
                'slug' => 'synthdocs-ai',
                'tagline' => 'Indexation sémantique de dépôts Git avec pgvector et génération de graphes de dépendances.',
                'description' => "Outil d'onboarding développeur permettant d'interroger n'importe quelle codebase en langage naturel.\n\n• Parsing AST multi-langages (PHP, TS, Python)\n• Embeddings vectoriels stockés dans PostgreSQL (pgvector)\n• Interface ultra-rapide avec raccourcis clavier Vim-like",
                'category' => 'AI / Data',
                'tech_stack' => ['Laravel', 'PostgreSQL', 'pgvector', 'Alpine.js', 'OpenAI API'],
                'metrics' => ['Indexation' => '10k LOC/s', 'Précision' => '94%', 'Stars' => '480+'],
                'live_url' => 'https://synthdocs.demo.dev',
                'github_url' => 'https://github.com/bolys/synthdocs',
                'is_featured' => false,
                'sort_order' => 4,
                'status' => 'published',
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(['slug' => $project['slug']], $project);
        }

        $skills = [
            ['name' => 'Laravel / PHP 8.5', 'category' => 'Backend', 'level' => 96, 'years_experience' => 5, 'is_primary' => true, 'sort_order' => 1],
            ['name' => 'PostgreSQL / SQLite', 'category' => 'Database & Cache', 'level' => 92, 'years_experience' => 5, 'is_primary' => true, 'sort_order' => 2],
            ['name' => 'Tailwind CSS v4 / Alpine.js', 'category' => 'Frontend', 'level' => 94, 'years_experience' => 4, 'is_primary' => true, 'sort_order' => 3],
            ['name' => 'TypeScript / React', 'category' => 'Frontend', 'level' => 88, 'years_experience' => 4, 'is_primary' => true, 'sort_order' => 4],
            ['name' => 'Redis / Queues / Octane', 'category' => 'Database & Cache', 'level' => 90, 'years_experience' => 4, 'is_primary' => false, 'sort_order' => 5],
            ['name' => 'Docker / CI-CD / Linux', 'category' => 'DevOps & Cloud', 'level' => 87, 'years_experience' => 4, 'is_primary' => true, 'sort_order' => 6],
            ['name' => 'REST / GraphQL / WebSockets', 'category' => 'Backend', 'level' => 93, 'years_experience' => 5, 'is_primary' => false, 'sort_order' => 7],
            ['name' => 'Testing (PHPUnit / Pest)', 'category' => 'Backend', 'level' => 91, 'years_experience' => 4, 'is_primary' => false, 'sort_order' => 8],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(['name' => $skill['name']], $skill);
        }

        $articles = [
            [
                'title' => 'Architecture Laravel Haute Performance : Au-delà du CRUD',
                'slug' => 'architecture-laravel-haute-performance',
                'excerpt' => 'Comment passer d\'une app Laravel classique à une architecture capable d\'encaisser 10k req/s grâce à Octane, au caching granulaire et au découplage par Actions.',
                'content' => "### Le mythe du framework lent\n\nUn framework n'est presque jamais le goulot d'étranglement : les requêtes N+1, l'absence d'indexation et les appels synchrones bloquants le sont.\n\n### 1. Découpler avec le pattern Action\nPlutôt que d'engorger les contrôleurs ou les modèles, chaque cas d'usage métier vit dans une classe `Action` testable unitairement.\n\n### 2. Laravel Octane & État mémoire\nAvec FrankenPHP ou Swoole, l'application reste chargée en mémoire. Attention toutefois aux singletons qui conservent des données entre requêtes.\n\n### 3. Verrous atomiques & Idempotence\nUtilisez `Cache::lock()` et des transactions SQL courtes pour garantir l'intégrité sous forte concurrence.",
                'tags' => ['Laravel', 'Architecture', 'Performance'],
                'reading_time' => 6,
                'is_published' => true,
                'published_at' => now()->subDays(5),
                'views_count' => 1240,
            ],
            [
                'title' => 'Pourquoi j\'utilise Tailwind v4 + Alpine.js pour 80% de mes produits',
                'slug' => 'tailwind-v4-alpinejs-productivite',
                'excerpt' => 'Retour d\'expérience sur la stack AHA/Bento : moins de complexité build, zéro hydratation lourde, et une réactivité instantanée.',
                'content' => "### La fatigue des SPA inutiles\n\nBeaucoup de dashboards et SaaS n'ont pas besoin d'un bundle React de 400KB et d'une couche GraphQL complexe.\n\n### La puissance de Tailwind v4\nAvec le moteur CSS natif (`@theme`), la compilation est quasi instantanée et le design system reste 100% cohérent.\n\n### Alpine.js : le chaînon manquant\nModales, palettes de commandes `Cmd+K`, filtres instantanés : tout tient dans quelques attributs déclaratifs propres.",
                'tags' => ['Frontend', 'Tailwind v4', 'Alpine.js'],
                'reading_time' => 4,
                'is_published' => true,
                'published_at' => now()->subDays(14),
                'views_count' => 890,
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(['slug' => $article['slug']], $article);
        }

        if (ContactMessage::count() === 0) {
            ContactMessage::create([
                'name' => 'Sarah Connor',
                'email' => 'sarah@skynet-ops.io',
                'subject' => 'Architecture API & Audit de performance',
                'budget' => '10k€ - 25k€',
                'message' => 'Bonjour Bolys, nous cherchons un architecte Laravel pour refondre notre pipeline de facturation temps réel.',
                'status' => 'unread',
            ]);
        }
    }
}
