
<?php
class App extends Controller
{
    protected $home = 'home';
    protected $action = 'index';
    protected $params = [];

    public function bootstrap()
    {
        $request = trim($_SERVER['REQUEST_URI'], '/');

        if (!empty($request)) {
            
            $url = explode("/", $request);

            $this->home = isset($url[1]) ? $url[1] : "home";
            $this->action = isset($url[2]) ? $url[2] : "index";
            array_splice($url, 0, 3);
            $this->params = !empty($url) ? array_values($url) : [];

            $controller = new $this->home;
            if (file_exists(CONTROLLER . $this->home . ".php")) {

                if (method_exists($controller, $this->action)) {
                    call_user_func_array([$controller, $this->action], $this->params);
                } else {
                    $controller->notfound();
                }

            } else {
                $controller->notfound();
            }
        }
    }
}

