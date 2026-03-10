<?php

namespace app\controller;

use app\BaseController;

class Index extends BaseController
{
    public function index()
    {
        return json_encode([
            'code' => 200,
            'msg' => "Hello World"
        ]);
    }

    public function hello($name = 'Think')
    {
        return "Hello {$name}";
    }
}
