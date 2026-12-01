<?php

declare(strict_types=1);

namespace App\Controller;

abstract class AppController
{
    private const VIEWS_PATH = '/public/views/';

    protected function isGet(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET';
    }

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
    }

    /**
     * Redirects after a successful POST (POST → redirect → GET).
     * 303 See Other makes the browser follow up with GET, so a refresh does not resend the form.
     */
    protected function redirect(string $path): never
    {
        header('Location: ' . $path, true, 303);
        exit;
    }

    /**
     * Responds with the 404 page. Used by the front controller for unknown routes
     * and by controllers when a requested resource (e.g. a character id) does not exist.
     */
    public function notFound(): void
    {
        http_response_code(404);

        $this->render('errors/not-found', [
            'pageTitle' => 'Page not found',
        ], 'blank');
    }

    /**
     * Renders a view inside a layout from public/views/layouts/.
     * The view output is available in the layout as $content.
     */
    protected function render(string $template, array $variables = [], string $layout = 'app'): void
    {
        $templatePath = $this->viewPath($template);

        extract($variables, EXTR_SKIP);

        $layoutPath = $this->viewPath('layouts/' . $layout);

        ob_start();

        try {
            require $templatePath;
        } catch (\Throwable $exception) {
            ob_end_clean();
            throw $exception;
        }

        $content = ob_get_clean();

        require $layoutPath;
    }

    private function viewPath(string $template): string
    {
        $path = dirname(__DIR__, 2) . self::VIEWS_PATH . $template . '.html.php';

        if (!is_file($path)) {
            throw new \RuntimeException('View not found: ' . $template);
        }

        return $path;
    }
}
