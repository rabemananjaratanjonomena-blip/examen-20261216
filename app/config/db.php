<?php
$db = new PDO('sqlite:' . __DIR__ . '/../../sql/tracteur.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('PRAGMA foreign_keys = ON');
Flight::set('db', $db);