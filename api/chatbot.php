<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';
require_once dirname(__DIR__) . '/includes/Env.php';
require_once dirname(__DIR__) . '/includes/ChatbotService.php';

Env::load();

$input = api_input();
$action = api_action($input);

if (!Env::bool('CHATBOT_ENABLED', true)) {
    respond(['ok' => false, 'error' => 'Chatbot désactivé'], 503);
}

switch ($action) {
    case 'config':
        $lang = trim((string) ($_GET['lang'] ?? $input['lang'] ?? 'fr'));
        respond(['ok' => true, 'chatbot' => ChatbotService::config($lang)]);

    case 'message':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            respond(['ok' => false, 'error' => 'POST requis'], 405);
        }
        $message = trim((string) ($input['message'] ?? ''));
        $intent = trim((string) ($input['intent'] ?? ''));
        $lang = trim((string) ($input['lang'] ?? 'fr'));
        $reply = ChatbotService::reply($message, $intent !== '' ? $intent : null, $lang);
        respond(['ok' => true, 'reply' => $reply]);

    default:
        respond(['ok' => false, 'error' => 'Action inconnue'], 400);
}
