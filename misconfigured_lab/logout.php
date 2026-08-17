<?php
// misconfigured_lab/logout.php

session_start();
session_destroy();
header('Location: index.php');
exit;
?>
