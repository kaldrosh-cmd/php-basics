<?php

require 'functions.php';
//require 'router.php';
require 'Database.php';

$config = require('config.php');

$db = new Database($config['database'], $config['creds']['username'], $config['creds']['password']);

$posts = $db->query("select * from posts")->fetchAll();


