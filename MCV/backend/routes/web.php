<?php

$router->get('/api/matieres', [MatiereController::class, 'handleRequest']);
$router->post('/api/matieres', [MatiereController::class, 'handleRequest']);
$router->get('/api/cours', [CoursController::class, 'handleRequest']);
$router->post('/api/cours', [CoursController::class, 'handleRequest']);
