<?php
/**
 * EcoVerse – MongoDB Connection Helper
 * Requires: composer require mongodb/mongodb
 */

define('MONGO_URI',  getenv('MONGO_URI')  ?: 'mongodb://localhost:27017');
define('DB_NAME',    getenv('DB_NAME')    ?: 'ecoverse');

function getDB(): MongoDB\Database {
    static $db = null;
    if ($db === null) {
        $client = new MongoDB\Client(MONGO_URI);
        $db     = $client->{DB_NAME};
    }
    return $db;
}

function getCollection(string $name): MongoDB\Collection {
    return getDB()->{$name};
}
