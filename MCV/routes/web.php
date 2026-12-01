
<?php

// Routes Cours
$router->get('/api/cours', [CoursController::class, 'index']);
$router->get('/api/cours/show', [CoursController::class, 'show']);
$router->post('/api/cours/store', [CoursController::class, 'store']);
$router->put('/api/cours/update', [CoursController::class, 'update']);
$router->delete('/api/cours/delete', [CoursController::class, 'delete']);

// Routes Matiere
$router->get('/api/matieres', [MatiereController::class, 'index']);
$router->get('/api/matieres/show', [MatiereController::class, 'show']);
$router->post('/api/matieres/store', [MatiereController::class, 'store']);
$router->put('/api/matieres/update', [MatiereController::class, 'update']);
$router->delete('/api/matieres/delete', [MatiereController::class, 'delete']);
