<?php
session_start();
session_destroy();
header("Location: /lab9_php_modular/project/index.php?page=auth/login");
exit;
