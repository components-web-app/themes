<?php

declare(strict_types=1);

namespace App\DataFixtures\Theme\Parts;

use App\DataFixtures\Theme\Content;
use App\Entity\Question;
use Silverback\ApiComponentsBundle\Fixture\CwaFixtureBuilder;

// The Question sample: three questions on the Components page.
class QuestionScaffoldPart implements ScaffoldPartInterface
{
    public function __construct(private readonly Content $content) {}

    public static function getPriority(): int
    {
        return 62;
    }

    public function build(CwaFixtureBuilder $cwa, ScaffoldState $state): void
    {
        $state->componentSections[] = $this->content->section('Questions', [
            $this->question($cwa, 'Can I reorder these?', 'Yes. Sign in, press Edit, and move a question up or down.'),
            $this->question($cwa, 'Can I add another?', 'Yes, above or below any question.'),
            $this->question($cwa, 'Can I use this on other pages?', 'Yes, wherever the developer allows it.'),
        ]);
    }

    private function question(CwaFixtureBuilder $cwa, string $text, string $answer): Question
    {
        $question = new Question();
        $question->question = $text;
        $question->html = "<p>$answer</p>";

        return $cwa->publish($question);
    }
}
