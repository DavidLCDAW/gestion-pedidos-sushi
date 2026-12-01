<?php

require_once __DIR__ . '/config.php';

$controller->render('home', ['title' => 'Inicio', 'loginErrores' => $loginErrores]);
