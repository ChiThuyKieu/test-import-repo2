<?php
session_start();
session_unset();
session_destroy();

// Quay về login hoặc index
header("Location: ../../index.php"); // hoặc ../../index.html tùy cấu trúc
exit();
