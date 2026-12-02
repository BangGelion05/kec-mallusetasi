@props([
    'title' => null,
    'message' => null,
])

@include('public.partials.loading-screen', [
    'title' => $title,
    'message' => $message,
])
