<?php
class RequestValidator {
    public static function getValidIdFromQuery($param = 'id', $redirect = null) {
        if (!isset($_GET[$param]) || !is_numeric($_GET[$param])) {
            if ($redirect) {
                header("Location: $redirect");
            }
            exit();
        }
        return (int)$_GET[$param];
    }
}