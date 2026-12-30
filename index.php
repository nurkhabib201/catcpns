<?php

/*
 * Front controller untuk dibuka langsung dari folder proyek
 * (mis. http://localhost/simulasicpns di XAMPP) tanpa php artisan serve.
 *
 * Production: arahkan document root ke folder public/ bila bisa.
 * File ini hanya meneruskan ke public/index.php; logika tetap di Laravel.
 */

require __DIR__.'/public/index.php';
