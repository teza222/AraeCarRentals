<?php

class AboutController
{
    public function index(): void
    {
        $pageTitle = 'About Us - AREA Car Rentals';

        ob_start();

        require __DIR__ . '/../Views/pages/about.php';

        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }
}