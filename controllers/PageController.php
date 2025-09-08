<?php

require_once 'GalleryController.php';

class PageController
{

    public function render($page)
    {
        
        global $viewPath;

        echo "RENDER WORKS";
     

        $allowed = ['home', 'auth_home', 'form'];
        if (in_array($page, $allowed)) {
            $viewPath = __DIR__ . "/../views/{$page}.php";
        } else {
            $viewPath = __DIR__ . '/../views/404.php';
        }

        include __DIR__ . '/../views/layout.php';
    }
}
