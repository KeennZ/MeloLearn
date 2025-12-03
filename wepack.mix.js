const mix = require('laravel-mix');

// Proses CSS dengan Tailwind CSS
mix.postCss('resources/css/input.css', 'public/css', [
    require('tailwindcss'),
]);

// Proses JavaScript
mix.js('resources/js/app.js', 'public/js');
