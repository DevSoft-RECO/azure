import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css', 
                'resources/js/app.js',
                'resources/js/scripts-micope/mpcredito.js',
                'resources/js/scripts-micope/lista-mp.js',
                'resources/js/scripts-micope/tabla-lista-mp.js', 
                'resources/js/scripts-micope/solicitudes-autorizadas.js',
                'resources/js/scripts-micope/solicitudes-entrantes.js',
                'resources/js/scripts-micope/solicitudes-rechazadas.js',
                'resources/js/scripts-micope/solicitudes-sin-procesar.js',
                'resources/js/scripts-micope/tabla-lista-credito.js'
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],

});
