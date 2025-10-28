<?php

class Controller
{
    protected function view($view, $data = array())
    {
        extract($data);
        require_once "../app/views/{$view}.php";
    }
}