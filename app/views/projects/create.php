<?php
$mode = 'create';
$project = $project ?? ['name'=>'', 'emoji'=>'📁', 'description'=>'', 'color'=>'#3b82f6', 'status'=>'active', 'deadline'=>''];
$action  = '/projects/create';
$title   = 'Nuevo proyecto';
require __DIR__ . '/_form.php';
