<?php
class BusinessMetrics {
    private static $data_file = 'logs/business_metrics.json';
    
    public static function trackUserRegistration($user_id, $email) {
        $metric = [
            'timestamp' => date('Y-m-d H:i:s'),
            'event' => 'user_registration',
            'user_id' => $user_id,
            'email' => $email,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
        ];
        
        self::saveMetric($metric);
    }
    
    public static function trackOrderCreation($order_id, $user_id, $amount) {
        $metric = [
            'timestamp' => date('Y-m-d H:i:s'),
            'event' => 'order_created',
            'order_id' => $order_id,
            'user_id' => $user_id,
            'amount' => $amount,
            'items_count' => count($_POST['items'] ?? [])
        ];
        
        self::saveMetric($metric);
    }
    
    public static function trackPageView($page) {
        $metric = [
            'timestamp' => date('Y-m-d H:i:s'),
            'event' => 'page_view',
            'page' => $page,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
        ];
        
        self::saveMetric($metric);
    }
    
    private static function saveMetric($metric) {
        $metrics = [];
        if (file_exists(self::$data_file)) {
            $metrics = json_decode(file_get_contents(self::$data_file), true) ?? [];
        }
        
        $metrics[] = $metric;
        file_put_contents(self::$data_file, json_encode($metrics, JSON_PRETTY_PRINT));
    }
    
    public static function getDailyStats() {
        if (!file_exists(self::$data_file)) return [];
        
        $metrics = json_decode(file_get_contents(self::$data_file), true) ?? [];
        $today = date('Y-m-d');
        $today_metrics = array_filter($metrics, function($metric) use ($today) {
            return strpos($metric['timestamp'], $today) === 0;
        });
        
        return [
            'registrations' => count(array_filter($today_metrics, function($m) { return $m['event'] === 'user_registration'; })),
            'orders' => count(array_filter($today_metrics, function($m) { return $m['event'] === 'order_created'; })),
            'page_views' => count(array_filter($today_metrics, function($m) { return $m['event'] === 'page_view'; })),
            'total_revenue' => array_sum(array_column(
                array_filter($today_metrics, function($m) { return $m['event'] === 'order_created'; }), 
                'amount'
            ))
        ];
    }
}
?>