<div>
    <form method="POST" action="{{ route('test_broadcast') }}">
        @csrf

        <input type="text" name="message" placeholder="Enter your message" required>
        <button type="submit">Submit Transfer</button>
    </form>
</div>
