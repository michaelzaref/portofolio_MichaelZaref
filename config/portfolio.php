<?php

return [
    'name' => 'Michael Zaref',
    'title' => 'Full Stack Developer',
    'tagline' => 'I craft elegant web experiences with clean code, thoughtful design, and scalable architecture.',
    'email' => 'michael@example.com',
    'location' => 'Available Worldwide',
    'github' => 'https://github.com/michaelzaref',
    'linkedin' => 'https://linkedin.com/in/michaelzaref',
    'resume_url' => '#',

    'about' => 'I\'m a passionate full stack developer specializing in Laravel, modern PHP, and polished frontends. I build production-ready applications — from luxury e-commerce platforms to high-performance web apps — with a focus on clean architecture, great UX, and maintainable code.',

    'stats' => [
        ['value' => '3+', 'label' => 'Years Experience'],
        ['value' => '15+', 'label' => 'Projects Built'],
        ['value' => '100%', 'label' => 'Client Focus'],
    ],

    'skills' => [
        ['name' => 'Laravel', 'level' => 95],
        ['name' => 'PHP', 'level' => 92],
        ['name' => 'MySQL', 'level' => 88],
        ['name' => 'JavaScript', 'level' => 85],
        ['name' => 'Tailwind CSS', 'level' => 90],
        ['name' => 'Vue / Alpine', 'level' => 78],
        ['name' => 'REST APIs', 'level' => 88],
        ['name' => 'Git & DevOps', 'level' => 82],
    ],

    'experience' => [
        [
            'role' => 'Full Stack Developer',
            'company' => 'Freelance & Personal Projects',
            'period' => '2023 — Present',
            'description' => 'Design and develop full-stack web applications including e-commerce platforms, admin dashboards, and custom business solutions using Laravel, Filament, and modern frontend tooling.',
        ],
        [
            'role' => 'Web Developer',
            'company' => 'Independent',
            'period' => '2021 — 2023',
            'description' => 'Built responsive websites and web applications, integrated payment systems, and optimized performance for production deployments on shared and VPS hosting.',
        ],
    ],

    'projects' => [
        [
            'title' => 'Elite Store',
            'description' => 'A luxury watch e-commerce platform with Filament admin panel, cash-on-delivery checkout, wishlist, and a premium storefront built with Laravel 13 and Tailwind.',
            'tags' => ['Laravel', 'Filament', 'MySQL', 'Tailwind'],
            'url' => 'https://elite-store.online',
            'github' => 'https://github.com/michaelzaref/online_store',
            'featured' => true,
        ],
        [
            'title' => 'Portfolio',
            'description' => 'A modern developer portfolio showcasing projects, skills, and experience with smooth animations and a refined dark aesthetic.',
            'tags' => ['Laravel', 'Tailwind', 'Vite'],
            'url' => null,
            'github' => 'https://github.com/michaelzaref/portofolio_MichaelZaref',
            'featured' => true,
        ],
        [
            'title' => 'Admin Dashboards',
            'description' => 'Custom Filament-powered admin panels with analytics, order management, and role-based access for business clients.',
            'tags' => ['Filament', 'Laravel', 'Livewire'],
            'url' => null,
            'github' => 'https://github.com/michaelzaref',
            'featured' => false,
        ],
    ],

    'services' => [
        ['icon' => 'code', 'title' => 'Web Development', 'text' => 'Custom Laravel applications tailored to your business needs.'],
        ['icon' => 'cart', 'title' => 'E-Commerce', 'text' => 'Full online stores with admin panels, payments, and inventory.'],
        ['icon' => 'server', 'title' => 'Deployment', 'text' => 'Production setup on cPanel, VPS, and cloud with CI/CD.'],
    ],
];
