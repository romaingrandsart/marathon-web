@props(['user'])

@if ($user)
    <a href="{{ route('users.show', $user) }}">{{ $user->name }}</a>
@else
    <a>Anonyme</a>
@endif