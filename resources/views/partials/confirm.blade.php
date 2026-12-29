{{-- Two-step button: the first click opens it, the second click submits. No JavaScript needed. --}}
<details class="confirm">
    <summary>{{ $label }}</summary>
    <form method="POST" action="{{ $action }}">
        @csrf
        @method($method)
        <button type="submit" class="button button-danger">{{ $confirm }}</button>
    </form>
</details>
