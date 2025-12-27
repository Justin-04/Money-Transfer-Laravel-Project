<!-- The only way to do great work is to love what you do. - Steve Jobs -->
<div>
    {{-- Update the route name `transfer.submit` to the route you want to handle this form --}}
    <form method="POST" action="{{ route('transfer.submit') }}">
        @csrf

        <div>
            <label for="sender_iban">Sender IBAN</label>
            <input id="sender_iban" name="sender_iban" type="text" value="{{ old('sender_iban') }}" required>
            @error('sender_iban')
            <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="receiver_iban">Receiver IBAN</label>
            <input id="receiver_iban" name="receiver_iban" type="text" value="{{ old('receiver_iban') }}" required>
            @error('receiver_iban')
            <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="amount">Amount</label>
            <input id="amount" name="amount" type="number" step="0.01" value="{{ old('amount') }}" required>
            @error('amount')
            <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit">Submit Transfer</button>
    </form>
    <script src="https://js.pusher.com/8.2/pusher.min.js"></script>
    <script>
        Pusher.logToConsole = true;

        const pusher = new Pusher("{{ env('PUSHER_APP_KEY') }}", {
            cluster: "{{ env('PUSHER_APP_CLUSTER') }}",
            authEndpoint: "/broadcasting/auth",
            auth: {
                headers: {
                    'X-CSRF-Token': '{{ csrf_token() }}'
                }
            }
        });

        // Example: each user listens only to their accounts
        const accountIds = @json(auth()->user()->getAccounts->pluck('id'));

        accountIds.forEach(id => {
            const channel = pusher.subscribe(`private-transfer-channel.${id}`);
            channel.bind('transfer.broadcast', function(data) {
                alert(`📩 ${data.message}`);
                console.log('Received:', data);
            });
        });

        // const channel = pusher.subscribe('transfer-channel');
        // channel.bind('transfer.broadcast', function(data) {
        //     alert('📩 ' + data.message);
        //     console.log('Received:', data);
        // });
    </script>
</div>
