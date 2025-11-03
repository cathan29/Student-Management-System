<?php
class MessageHandler {
    private $messages;
    public function __construct($filePath = __DIR__ . '/../../messages/messages.json') {
        if (file_exists($filePath)) {
            $this->messages = json_decode(file_get_contents($filePath), true);
        } else {
            $this->messages = [];
        }
    }
    public function get($context, $rule) {
        return $this->messages[$context][$rule] ?? $this->messages['common'][$rule] ?? null;
    }
}
?>
