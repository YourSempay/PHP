<?php
namespace MyCMS\Core;

class Router {
    protected $route;

    public function __construct($route) {
        $this->route = $route;
    }

    public function dispatch() {
        switch ($this->route) {
            case '/':
                // вывод главной страницы
                break;
            case '/about':
                // вывод страницы 'about'
                break;
            case '/admin/login':
                // форма входа
                break;
            // и т.д.
            default:
                header("HTTP/1.1 404 Not Found");
                echo "404 Not Found";
        }
    }
}