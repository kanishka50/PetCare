{{-- AI Chat Widget Component --}}
<div x-data="chatWidget()" x-cloak class="fixed bottom-6 right-6 z-50">
    {{-- Chat Toggle Button --}}
    <button
        @click="toggleChat"
        class="w-14 h-14 bg-primary-500 hover:bg-primary-600 text-white rounded-full shadow-lg flex items-center justify-center transition-all duration-300 hover:scale-105"
        :class="{ 'rotate-90': isOpen }"
        aria-label="Toggle chat"
    >
        <template x-if="!isOpen">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
        </template>
        <template x-if="isOpen">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </template>
    </button>

    {{-- Chat Window --}}
    <div
        x-show="isOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
        class="absolute bottom-20 right-0 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-200"
    >
        {{-- Chat Header --}}
        <div class="bg-gradient-to-r from-primary-500 to-primary-600 text-white p-4">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-lg">PetCare AI Assistant</h3>
                    <p class="text-xs text-white/80">Ask me about pet health</p>
                </div>
            </div>
        </div>

        {{-- Chat Messages --}}
        <div
            x-ref="messagesContainer"
            class="h-80 overflow-y-auto p-4 space-y-4 bg-gray-50"
        >
            {{-- Welcome Message --}}
            <template x-if="messages.length === 0">
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-2">Hello! I'm here to help</h4>
                    <p class="text-sm text-gray-600 mb-4">Ask me anything about pet health, nutrition, or care tips.</p>
                    <div class="space-y-2">
                        <button @click="sendQuickMessage('What vaccines does my puppy need?')" class="block w-full text-left px-3 py-2 text-sm bg-white rounded-lg border border-gray-200 hover:border-primary-300 hover:bg-primary-50 transition-colors">
                            What vaccines does my puppy need?
                        </button>
                        <button @click="sendQuickMessage('My cat is not eating, what should I do?')" class="block w-full text-left px-3 py-2 text-sm bg-white rounded-lg border border-gray-200 hover:border-primary-300 hover:bg-primary-50 transition-colors">
                            My cat is not eating, what should I do?
                        </button>
                        <button @click="sendQuickMessage('Tips for grooming my dog at home')" class="block w-full text-left px-3 py-2 text-sm bg-white rounded-lg border border-gray-200 hover:border-primary-300 hover:bg-primary-50 transition-colors">
                            Tips for grooming my dog at home
                        </button>
                    </div>
                </div>
            </template>

            {{-- Messages List --}}
            <template x-for="(message, index) in messages" :key="index">
                <div :class="message.role === 'user' ? 'flex justify-end' : 'flex justify-start'">
                    <div
                        :class="message.role === 'user'
                            ? 'bg-primary-500 text-white rounded-2xl rounded-br-md'
                            : 'bg-white text-gray-800 rounded-2xl rounded-bl-md shadow-sm border border-gray-100'"
                        class="max-w-[85%] px-4 py-3"
                    >
                        <div x-html="formatMessage(message.content)" class="text-sm leading-relaxed prose prose-sm max-w-none" :class="message.role === 'user' ? 'prose-invert' : ''"></div>
                    </div>
                </div>
            </template>

            {{-- Typing Indicator --}}
            <div x-show="isTyping" class="flex justify-start">
                <div class="bg-white rounded-2xl rounded-bl-md shadow-sm border border-gray-100 px-4 py-3">
                    <div class="flex space-x-1.5">
                        <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0ms"></div>
                        <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 150ms"></div>
                        <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 300ms"></div>
                    </div>
                </div>
            </div>

            {{-- Error Message --}}
            <div x-show="errorMessage" x-cloak class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                <span x-text="errorMessage"></span>
            </div>
        </div>

        {{-- Disclaimer --}}
        <div class="px-4 py-2 bg-amber-50 border-t border-amber-100">
            <p class="text-xs text-amber-700 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 inline-block mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                For emergencies, please visit our clinic or call immediately.
            </p>
        </div>

        {{-- Chat Input --}}
        <div class="p-4 bg-white border-t border-gray-100">
            <form @submit.prevent="sendMessage" class="flex space-x-2">
                <input
                    x-model="userMessage"
                    type="text"
                    placeholder="Type your question..."
                    maxlength="1000"
                    :disabled="isTyping"
                    class="flex-1 px-4 py-2.5 border border-gray-200 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent disabled:bg-gray-100 disabled:cursor-not-allowed"
                    @keydown.enter.prevent="sendMessage"
                >
                <button
                    type="submit"
                    :disabled="isTyping || !userMessage.trim()"
                    class="w-10 h-10 bg-primary-500 hover:bg-primary-600 disabled:bg-gray-300 disabled:cursor-not-allowed text-white rounded-full flex items-center justify-center transition-colors"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                </button>
            </form>
            <p class="text-xs text-gray-400 mt-2 text-center" x-show="userMessage.length > 800">
                <span x-text="1000 - userMessage.length"></span> characters remaining
            </p>
        </div>
    </div>
</div>

{{-- Alpine.js Chat Widget Logic --}}
<script>
function chatWidget() {
    return {
        isOpen: false,
        isTyping: false,
        userMessage: '',
        messages: [],
        errorMessage: '',

        toggleChat() {
            this.isOpen = !this.isOpen;
            if (this.isOpen) {
                this.$nextTick(() => {
                    this.scrollToBottom();
                });
            }
        },

        async sendMessage() {
            if (!this.userMessage.trim() || this.isTyping) return;

            const message = this.userMessage.trim();
            this.userMessage = '';
            this.errorMessage = '';

            // Add user message to chat
            this.messages.push({
                role: 'user',
                content: message
            });

            this.scrollToBottom();
            this.isTyping = true;

            try {
                // Build history from previous messages (excluding current)
                const history = this.messages.slice(0, -1).map(m => ({
                    role: m.role,
                    content: m.content
                }));

                const response = await fetch('/api/chatbot/chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify({
                        message: message,
                        history: history
                    })
                });

                const data = await response.json();

                if (data.success) {
                    this.messages.push({
                        role: 'assistant',
                        content: data.response
                    });
                } else {
                    this.errorMessage = data.error || data.message || 'Something went wrong. Please try again.';
                    console.error('Chat API error:', data);
                }
            } catch (error) {
                console.error('Chat error:', error);
                this.errorMessage = 'Unable to connect. Please check your internet connection.';
            } finally {
                this.isTyping = false;
                this.$nextTick(() => {
                    this.scrollToBottom();
                });
            }
        },

        sendQuickMessage(message) {
            this.userMessage = message;
            this.sendMessage();
        },

        scrollToBottom() {
            const container = this.$refs.messagesContainer;
            if (container) {
                container.scrollTop = container.scrollHeight;
            }
        },

        formatMessage(text) {
            // Convert markdown-like formatting to HTML
            let formatted = text
                // Escape HTML
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                // Bold text
                .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                // Bullet points
                .replace(/^[\-\*]\s+(.+)$/gm, '<li>$1</li>')
                // Numbered lists
                .replace(/^\d+\.\s+(.+)$/gm, '<li>$1</li>')
                // Line breaks
                .replace(/\n/g, '<br>');

            // Wrap consecutive list items
            formatted = formatted.replace(/(<li>.*?<\/li>)(<br>)?(<li>)/g, '$1$3');
            formatted = formatted.replace(/(<li>.*?<\/li>)+/g, '<ul class="list-disc list-inside space-y-1 my-2">$&</ul>');

            return formatted;
        }
    }
}
</script>

<style>
[x-cloak] { display: none !important; }
</style>
