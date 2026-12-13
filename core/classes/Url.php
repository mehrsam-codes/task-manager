<?php

class Url
{
    public static function redirect($path)
    {
        if (
            !is_string($path) ||
            $path === '' ||
            $path[0] !== '/' ||
            str_starts_with($path, '//') ||
            preg_match('/[\r\n]/', $path)
        ) {
            throw new InvalidArgumentException('Invalid redirect path.');
        }

        header('Location: ' . $path, true, 302);
        exit;
    }
}
