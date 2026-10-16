<?php
class Response
{
    public static function json($donnees, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($donnees, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public static function erreur(string $message, int $code = 400): void
    {
        self::json(['erreur' => $message], $code);
    }
}