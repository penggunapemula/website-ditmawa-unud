@foreach ($messages as $message)
    <x-chat-bubble :message="$message" />
@endforeach
