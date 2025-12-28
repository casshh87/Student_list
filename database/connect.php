<?php

class Database {

    public static function Connect() {
        try{
            $db = new PDO('sqlite:' . __DIR__ . '/mydatabase.db');
            return $db;
        } catch (PDOException $e) {
            throw $e;
        }

    }
}