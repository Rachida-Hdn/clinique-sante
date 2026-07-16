<?php
require_once __DIR__ . '/../../config/config.php';
logoutUser();
setFlash('success', 'Vous avez été déconnecté avec succès.');
redirect('index.php');
