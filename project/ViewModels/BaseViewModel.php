<?php
abstract class BaseViewModel {
    protected object $model;
    protected string $entity;
    protected string $title;
    protected string $template;

    public function __construct(object $model, string $entity, string $title, string $template) {
        $this->model = $model; $this->entity = $entity; $this->title = $title; $this->template = $template;
    }

    protected function e(mixed $value): string { return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8'); }
    protected function renderTemplate(string $file, array $data): string {
        $path = __DIR__ . '/../Views/' . $file;
        $html = file_get_contents($path);
        foreach ($data as $key => $value) $html = str_replace('{{' . $key . '}}', (string)$value, $html);
        return $html;
    }
    protected function layout(string $content, string $message = ''): string {
        return $this->renderTemplate('layout.html', [
            'page_title' => $this->e($this->title), 'entity' => $this->e($this->entity),
            'content' => $content, 'message' => $message !== '' ? '<div class="alert">' . $this->e($message) . '</div>' : '',
            'dashboard_active' => '', 'categories_active' => $this->entity === 'categories' ? 'active' : '',
            'products_active' => $this->entity === 'products' ? 'active' : '', 'customers_active' => $this->entity === 'customers' ? 'active' : '',
            'orders_active' => $this->entity === 'orders' ? 'active' : ''
        ]);
    }
    abstract public function handle(string $action, array $input, int $id = 0): string;
}
