<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class BolysSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            'prosperius' => ['Prosperius', 'Gestion', 'Toute la boutique de pièces moto dans un seul outil.', 'Prosperius réunit la gestion des livraisons, des factures, des réapprovisionnements et des dettes. Le responsable de la boutique peut aussi suivre les retards des employés et leurs paiements.'],
            'hardware-shop' => ['Hardware Shop', 'E-commerce', 'Ma boutique de quincaillerie en ligne.', 'J’ai créé Hardware Shop pour vendre des articles de quincaillerie en ligne. Mon travail porte à la fois sur la présentation des produits et sur l’expérience d’achat.'],
            'student-request-manager' => ['Student Request Manager', 'Éducation', 'Mettre de l’ordre dans les requêtes étudiantes.', 'J’ai conçu un système pour centraliser les demandes des étudiants et faciliter leur traitement par l’administration.'],
            'scrabbleo-max' => ['Scrabbleo Max', 'CLI', 'Extraire des données web depuis le terminal.', 'Scrabbleo Max est une application de scraping en ligne de commande. Elle automatise la collecte de données sur des pages web.'],
        ];

        foreach ($projects as $slug => [$title, $category, $tagline, $description]) {
            Project::firstOrCreate(['slug' => $slug], [
                ...compact('title', 'category', 'tagline', 'description'),
                'is_featured' => $slug === 'prosperius',
                'sort_order' => array_search($slug, array_keys($projects)) + 1,
                'status' => 'published',
            ]);
        }

        foreach ([
            'nexuspulse-telemetry' => 'NexusPulse — Distributed Telemetry Engine',
            'kryptonpay-billing' => 'KryptonPay — Multi-Tenant Billing Core',
            'aetherdeploy-paas' => 'AetherDeploy — Zero-Downtime PaaS CLI',
            'synthdocs-ai' => 'SynthDocs — AI Codebase Explorer',
        ] as $slug => $title) {
            Project::where(compact('slug', 'title'))->whereColumn('created_at', 'updated_at')->update(['status' => 'draft']);
        }

        foreach ([
            'role_title' => ['Full-Stack Architect & Systems Engineer', 'Développeur mobile Flutter & full stack Laravel'],
            'location' => ['Paris / Remote', 'Douala'],
            'years_exp' => ['5+', ''],
            'availability' => ['Disponible pour missions & architecture', 'Projets freelance'],
            'bio_short' => ['Je conçois des systèmes web haute performance, des APIs résilientes et des interfaces chirurgicales — de la base de données jusqu\'au pixel.', 'Je développe des applications mobiles avec Flutter, des sites et des API avec Laravel. Mon point de départ, c’est un problème que je vois autour de moi.'],
        ] as $key => [$example, $value]) {
            $setting = SiteSetting::firstOrCreate(['key' => $key], ['value' => $value]);
            if ($setting->value === $example) {
                SiteSetting::setValue($key, $value);
            }
        }
    }
}
