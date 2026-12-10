<?php

namespace Tests\Importer;

use ByJG\LlmApiObjects\Importer\JiraRSSCommentsImporter;
use ByJG\LlmApiObjects\Model\Message;
use PHPUnit\Framework\TestCase;

class JiraRSSCommentsImporterTest extends TestCase
{
    public function testToMessagesWritesEachCommentWithItsDate(): void
    {
        $messages = [];
        (new JiraRSSCommentsImporter(__DIR__ . '/jira-comments.xml'))->toMessages($messages);

        // Intro pair + one user/assistant pair per comment
        $this->assertCount(4, $messages);
        $this->assertInstanceOf(Message::class, $messages[2]);
        $this->assertSame(
            "Nome do ticket: PROJ-1: Login fails\n" .
            "comentário: Reproduced on staging.\n" .
            "autor do comentário: Jane Doe\n" .
            "data do comentário: Mon, 7 Dec 2026 10:15:00 +0000\n" .
            "\n",
            $messages[2]->message
        );
    }
}
