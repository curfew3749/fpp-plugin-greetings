<?php
/*
 * Show Greetings - API routes on FPP's own web server.
 *
 *   /api/plugin/fpp-plugin-greetings/sg/...   used by the plugin's settings page
 *   /api/plugin/fpp-plugin-greetings/q/:id/:token/:action   Approve/Deny links in alerts
 *
 * Each route is passed to the plugin's background service, which listens on
 * 127.0.0.1 only (admin_port, default 8900).
 */

function fppplugingreetingsAdminPort()
{
    global $settings;
    $port = 8900;
    $media = isset($settings['mediaDirectory']) ? $settings['mediaDirectory'] : '/home/fpp/media';
    $file = $media . '/config/plugin.fpp-plugin-greetings';
    if (is_readable($file)) {
        foreach (file($file) as $line) {
            if (preg_match('/^\s*admin_port\s*=\s*"(\d+)"/', $line, $m)) {
                $port = intval($m[1]);
            }
        }
    }
    return ($port > 0 && $port < 65536) ? $port : 8900;
}

function fppplugingreetingsForward($path, $method)
{
    if (!preg_match('#^[A-Za-z0-9_/-]+$#', $path)) {
        http_response_code(400);
        header('Content-Type: application/json');
        return json_encode(array('ok' => false, 'error' => 'Bad request'));
    }
    $query = isset($_SERVER['QUERY_STRING']) ? $_SERVER['QUERY_STRING'] : '';
    $url = 'http://127.0.0.1:' . fppplugingreetingsAdminPort() . '/' . $path;
    if ($method == 'GET' && $query !== '') {
        $url .= '?' . $query;
    }
    $opts = array('http' => array(
        'method' => $method,
        'ignore_errors' => true,
        'timeout' => 15,
        'header' => "Content-Type: application/json\r\n",
    ));
    if ($method == 'POST') {
        $body = file_get_contents('php://input');
        $opts['http']['content'] = ($body === false || $body === '') ? '{}' : $body;
    }
    $result = @file_get_contents($url, false, stream_context_create($opts));
    if ($result === false) {
        http_response_code(503);
        header('Content-Type: application/json');
        return json_encode(array('ok' => false, 'offline' => true,
            'error' => 'The Show Greetings service is not running.'));
    }
    $code = 200;
    $type = 'application/json';
    if (isset($http_response_header)) {
        foreach ($http_response_header as $h) {
            if (preg_match('#^HTTP/\S+\s+(\d+)#', $h, $m)) {
                $code = intval($m[1]);
            } elseif (stripos($h, 'Content-Type:') === 0) {
                $type = trim(substr($h, 13));
            }
        }
    }
    http_response_code($code);
    header('Content-Type: ' . $type);
    header('Cache-Control: no-store');
    return $result;
}

function fppplugingreetingsPath($prefix)
{
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $pos = strpos($uri, '/plugin/fpp-plugin-greetings/' . $prefix);
    if ($pos === false) {
        return '';
    }
    return substr($uri, $pos + strlen('/plugin/fpp-plugin-greetings/'));
}

// /sg/<name>  ->  service /api/<name>
function fppplugingreetingsGet()
{
    return fppplugingreetingsForward('api/' . substr(fppplugingreetingsPath('sg/'), 3), 'GET');
}

function fppplugingreetingsPost()
{
    return fppplugingreetingsForward('api/' . substr(fppplugingreetingsPath('sg/'), 3), 'POST');
}

// Approve / Deny link from an alert (opens in the phone's browser)
function fppplugingreetingsQuick()
{
    return fppplugingreetingsForward(fppplugingreetingsPath('q/'), 'GET');
}

// Start the background service now (it also starts each time FPP starts).
function fppplugingreetingsStart()
{
    $ctl = dirname(__FILE__) . '/scripts/greetings-ctl.sh';
    exec('/bin/bash ' . escapeshellarg($ctl) . ' start > /dev/null 2>&1', $out, $rc);
    header('Content-Type: application/json');
    return json_encode(array('ok' => ($rc == 0)));
}

function getEndpointsfppplugingreetings()
{
    $result = array();
    foreach (array('status', 'settings', 'bookings', 'slots', 'models', 'fonts') as $e) {
        $result[] = array('method' => 'GET', 'endpoint' => 'sg/' . $e, 'callback' => 'fppplugingreetingsGet');
    }
    foreach (array('settings', 'test', 'book', 'notify_test', 'delete_past', 'delete_all') as $e) {
        $result[] = array('method' => 'POST', 'endpoint' => 'sg/' . $e, 'callback' => 'fppplugingreetingsPost');
    }
    $result[] = array('method' => 'POST', 'endpoint' => 'sg/bookings/:id/:action', 'callback' => 'fppplugingreetingsPost');
    $result[] = array('method' => 'POST', 'endpoint' => 'sg/start', 'callback' => 'fppplugingreetingsStart');
    $result[] = array('method' => 'GET', 'endpoint' => 'q/:id/:token/:action', 'callback' => 'fppplugingreetingsQuick');
    return $result;
}
?>
