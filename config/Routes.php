<?php

$routes = [
    'learners' => ['controller' => 'LearnerController', 'action' => 'index'],
    'learner' => ['controller' => 'LearnerController', 'action' => 'view'],
    'learner/add' => ['controller' => 'LearnerController', 'action' => 'add'],
    'learner/modify' => ['controller' => 'LearnerController', 'action' => 'modify'],
    'learner/delete' => ['controller' => 'LearnerController', 'action' => 'delete'],
];