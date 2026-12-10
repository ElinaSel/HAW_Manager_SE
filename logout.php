<?php
// Session beenden und zurück zum Login
session_start();
session_destroy();
header('Location: login.php');
