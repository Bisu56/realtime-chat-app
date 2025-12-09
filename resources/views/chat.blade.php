<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Chat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="container">
                        <h1>Real-Time Chat</h1>
                        <div id="chat-messages" style="height: 400px; overflow-y: scroll; border: 1px solid #ccc; padding: 10px; margin-bottom: 10px;">
                            @foreach($messages as $msg)
                                <div><strong>{{ $msg->user->name }} ({{ $msg->created_at->format('H:i') }}):</strong> {{ $msg->message }}</div>
                            @endforeach
                        </div>
                        <form id="chat-form">
                            @csrf
                            <input type="text" id="message" placeholder="Type your message..." required style="width: 80%;">
                            <button type="submit">Send</button>
                        </form>
                        <div id="users-online"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        const chatMessages = document.getElementById('chat-messages');
        const chatForm = document.getElementById('chat-form');
        const messageInput = document.getElementById('message');
        const usersOnline = document.getElementById('users-online');

        // Join presence channel and handle users
        Echo.join('chat')
            .here((users) => {
                usersOnline.innerHTML = `Online: ${users.map(u => u.name).join(', ')}`;
            })
            .joining((user) => {
                console.log(`${user.name} joined`);
                // Update online list (fetch again or append)
            })
            .leaving((user) => {
                console.log(`${user.name} left`);
                // Update online list
            })
            .listen('message.sent', (e) => {
                const div = document.createElement('div');
                const time = new Date(e.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                div.innerHTML = `<strong>${e.user.name} (${time}):</strong> ${e.message}`;
                chatMessages.appendChild(div);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            });

        // Send message
        chatForm.addEventListener('submit', (e) => {
            e.preventDefault();

            const messageText = messageInput.value;
            if (messageText.trim() === '') return;

            // Optimistically add message to UI
            const div = document.createElement('div');
            const time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            // Note: We don't have the real user name here without a bit more work, so we'll just use "You"
            div.innerHTML = `<strong>You (${time}):</strong> ${messageText}`;
            chatMessages.appendChild(div);
            chatMessages.scrollTop = chatMessages.scrollHeight;
            
            messageInput.value = '';

            fetch('/chat/send', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ message: messageText }),
            }).catch(error => {
                console.error('Error sending message:', error);
                // Optionally, remove the optimistic message or show an error
                div.remove();
            });
        });
    </script>
    @endpush
</x-app-layout>