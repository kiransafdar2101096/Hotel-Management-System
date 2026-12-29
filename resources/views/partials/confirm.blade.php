{{-- Two-step button: the first click opens it, the second click submits. No JavaScript needed. --}}
<details class="confirm">
    @isset($icon)
        <summary class="icon-button icon-button-danger" title="{{ $label }}" aria-label="{{ $label }}">@include('partials.icon', ['name' => $icon])</summary>
    @else
        <summary class="button button-outline-danger">{{ $label }}</summary>
    @endisset
    <form method="POST" action="{{ $action }}">
        @csrf
        @method($method)
        <button type="submit" class="button button-danger">{{ $confirm }}</button>
    </form>
</details>
