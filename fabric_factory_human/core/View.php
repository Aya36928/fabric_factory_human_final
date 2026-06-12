<?php

class View
{
    public static function render($viewName, $data = [])
    {
        global $conn;

        // add sidebar counters if not already set
        if (!isset($data['globalLowStockCount']) && $conn) {
            try {
                $layout = new LayoutService($conn);
                $data = array_merge($layout->getHeaderData(), $data);
            } catch (Exception $e) {
                $data['globalLowStockCount'] = 0;
                $data['globalUnreadNotifications'] = 0;
            }
        }

        $path = VIEWS_PATH . '/' . ltrim($viewName, '/') . '.php';

        if (!file_exists($path)) {
            throw new RuntimeException('ملف العرض غير موجود: ' . $viewName);
        }

        extract($data, EXTR_SKIP);
        require $path;
    }
}
