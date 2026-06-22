<x-mail::message>
# Hi {{ $user->name }},

You have been invited to take a quiz on **Linux Lab**.

## {{ $quiz->title }}

@if($quiz->description)
{{ $quiz->description }}
@endif

**Details:**
- Questions: {{ $quiz->question_count }}
- Duration: {{ $quiz->duration_minutes }} minutes
@if($quiz->scheduled_at)
- Scheduled: {{ $quiz->scheduled_at->format('D, M j Y g:ia') }}
@endif
@if($quiz->expires_at)
- Expires: {{ $quiz->expires_at->format('D, M j Y g:ia') }}
@endif

> You can only attempt this quiz **once**, so make sure you're ready before you start.

<x-mail::button :url="$quizUrl" color="success">
Take the Quiz
</x-mail::button>

If the button doesn't work, copy this link into your browser:
{{ $quizUrl }}

Thanks,<br>
**Linux Lab Team**
</x-mail::message>
