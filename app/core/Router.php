<?php
class Router {

    public function route($url) {

        $controllerName = ucfirst($url[0]) . "Controller";
        $method = isset($url[1]) ? $url[1] : "index";
        $params = array_slice($url, 2);

        require_once "../app/controllers/$controllerName.php";

        $controller = new $controllerName();

        call_user_func_array([$controller, $method], $params);
    }
}