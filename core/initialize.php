<?php
    defined('DS') ? null : define('DS', DIRECTORY_SEPARATOR); //Le separatuer que mon code utilise pour passer d'un dossier à l'autre
    defined('SITE_ROOT') ? null : define('SITE_ROOT', DS."wamp64".DS."www".DS."preparephp".DS."phprest"); //chemin vers mon dossier API
    
    defined('INC_PATH') ? null : define('INC_PATH', SITE_ROOT.DS.'includes');//Je cree le chemin vers mes fichiers qui sont dans includes
    defined('CORE_PATH') ? null : define('CORE_PATH', SITE_ROOT.DS.'core');//Je cree le chemin vers mes fichiers qui sont dans core

    //maintenant nous pouvons appeler le config.php

    require_once(INC_PATH . DS . "config.php");
    
    //maintenant nous pouvons appeler les class

    require_once(CORE_PATH.DS."post.php");

?>