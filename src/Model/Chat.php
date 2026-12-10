<?php

namespace ByJG\LlmApiObjects\Model;

use ByJG\LlmApiObjects\Enum\Role;
use ByJG\LlmApiObjects\Model\Model;

class Chat extends Model
{
    #[\Override]
    public function toApi(): array
    {
        $apiAr = parent::toApi();
        if (isset($apiAr['parameters'])) {
            $apiAr['options'] = $apiAr['parameters'];
            unset($apiAr['parameters']);
        }

        // The system prompt is sent whole, as one message: it is never split by maxTokens like a Message is.
        if (!empty($this->system)) {
            array_unshift($apiAr['messages'], ['role' => Role::System->value, 'content' => $this->system]);
        }

        return $apiAr;
    }
}