<?php
namespace Core;

class Cache {
    private static $redis = null;

    private static function init() {
        if (self::$redis === null) {
            try {
                if (class_exists('Redis')) {
                    self::$redis = new \Redis();
                    // Attempt to connect to local redis. If it fails, fallback to dummy
                    if (!@self::$redis->connect('127.0.0.1', 6379)) {
                         self::$redis = false;
                    }
                } else {
                    self::$redis = false;
                }
            } catch (\Exception $e) {
                self::$redis = false;
            }
        }
    }

    public static function get($key) {
        self::init();
        if (self::$redis) {
            $data = self::$redis->get($key);
            return $data ? json_decode($data, true) : null;
        }
        return null;
    }

    public static function set($key, $value, $ttl = 3600) {
        self::init();
        if (self::$redis) {
            self::$redis->setex($key, $ttl, json_encode($value));
        }
    }

    public static function delete($key) {
        self::init();
        if (self::$redis) {
            self::$redis->del($key);
        }
    }
}
