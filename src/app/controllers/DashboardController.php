<?php
namespace app\controllers;
use app\models\NoteModel;

class DashboardController
{
    private $model;

    public function __construct()
    {
        
    }

    public function index()
    {
        require_once __DIR__ . "/../views/dashboard.php";
    }
}