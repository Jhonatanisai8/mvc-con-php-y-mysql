<?php

class   Model
{
    protected $bd;
    public function __construct()
    {
        $this->bd = DataBase::getInstance();
    }
}