<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Chat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-100 dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div id="messages" class="mb-4 p-4 rounded overflow-y-auto max-h-96 space-y-4">
                    <!-- messages will appear here -->
                </div>

                <div class="flex">
                    <input id="messageText"
                           type="text"
                           placeholder="Type a message…"
                           class="flex-1 border p-2 mr-2 rounded"/>
                    <button id="sendBtn" class="bg-blue-500 text-gray-100 p-2 px-4 rounded">
                        Send
                    </button>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // subscribe to the broadcast channel with already initialized Laravel Echo
            window.Echo.private('channel_for_everyone')
                .listen('.GotMessage', (e) => { // Note the dot
                    console.log('Received!', e);
                    addMessage(e?.message);
                });

            // helper to add messages to the UI
            function addMessage(message) {
                let messages = document.getElementById('messages');

                // Determine if it's the current user's message
                let isOwn = message?.user_id == '{{ auth()->id() }}';

                messages.innerHTML += `
                    <div class="${isOwn ? 'text-right' : ''}">
                        <div class="mb-1 text-gray-500 dark:text-gray-400 font-semibold">
                            ${message?.user?.name ? message?.user?.name : 'Unknown'}
                        </div>
                        <div class="inline-block p-2 rounded max-w-md ${
                                isOwn ? 'bg-blue-500 text-gray-100 ml-auto' : 'bg-gray-200 dark:bg-gray-900 text-gray-800 dark:text-gray-100'
                            }">
                            ${message?.text}
                        </div>
                    </div>`;

                messages.scrollTop = messages.scrollHeight;
            }

            // send messages to backend
            document.getElementById('sendBtn').addEventListener('click', () => {
                let text = document.getElementById('messageText').value;
                if (text.trim()) {
                    fetch('/messages/message', {
                        method: 'POST',
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({text, user_id: '{{ auth()->id() }}'})
                    }).then(r => r.json()).then(data => {
                        document.getElementById('messageText').value = '';
                    })
                }
            });

            // Initially fetch messages
            fetch('/messages')
                .then(r => r.json())
                .then(data => {
                    data.forEach(addMessage);
                })
        });
    </script>
</x-app-layout>
