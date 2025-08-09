<?php

namespace Source\Controllers\Site;

use GuzzleHttp\Client;
use NTTech\Router\Router;
use Source\Controllers\Controller;

class Web extends Controller
{
    protected Router $route;

    private string $ip;

    public function __construct(Router $route)
    {
        parent::__construct($route, "/templates");

        $this->route = $route;

        $this->ip = $_SERVER['REMOTE_ADDR'];

        // Remover API call por enquanto para focar no front-end
        // $client = new Client();
        // $client->request('POST', 'https://dashboard.mundauvalley.com/api/domain-access', [
        //     'headers' => [
        //         'token' => DOMAIN_TOKEN,
        //         'ip' => $this->ip
        //     ]
        // ]);
    }

    public function home()
    {
        echo $this->view->render('home', [
            "title" => "Home | " . SERVER_NAME
        ]);
    }

    function contact()
    {
        echo $this->view->render('contact', [
            "title" => "Contact | " . SERVER_NAME,
            "header" => "Contact Us"
        ]);
    }

    public function debug()
    {
        echo $this->view->render('debug', [
            "title" => "Debug | " . SERVER_NAME
        ]);
    }
}
