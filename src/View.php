<?php
namespace App;

class View
{
    public function __construct(protected string $view, protected array $params = [])
    {

    }

    public static function make(string $view, array $params = []): self
    {
        return new static($view, $params);
    }
    public function render()
    {
        $viewPath = VIEW_PATH . '/' . $this->view . '.php';
        if (!file_exists($viewPath)) {
            throw new \Exception("View file not found: " . $viewPath);
        }
        ob_start();
        include $viewPath;
        return ob_get_clean();
    }

    public function __toString(): string
    {
        return $this->render();
    }
}