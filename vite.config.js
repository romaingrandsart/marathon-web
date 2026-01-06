import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/normalize.css',
                    'resources/css/app.css',
                    'resources/css/auth.css',
                    'resources/css/index.css',
                    'resources/css/equipe.css',
                    'resources/css/articles/articles.css',
                    'resources/css/articles/show.css',
                    'resources/css/articles/create.css',
                    'resources/css/profil/show.css',
                    'resources/css/profil/edit.css',
                    'resources/css/user.css',
                    'resources/css/auteurs.css',
                    'resources/css/errors/404.css',
                    'resources/css/articles/edit.css',
                    'resources/js/app.js',
                'resources/css/test-vite.css', 'resources/js/test-vite.js'],
            refresh: true,
        }),
    ],
});

