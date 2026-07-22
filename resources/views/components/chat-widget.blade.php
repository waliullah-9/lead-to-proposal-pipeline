<div x-data="chatWidget()" class="chat-widget">
    <div class="chat-widget-header">
    <div class="avatar">💬</div>
    <div>
        <div class="title">Web Genius Zone</div>
        <div class="subtitle">Project intake assistant</div>
    </div>
</div>
    <div class="chat-window" x-ref="chatWindow">
        <template x-for="msg in messages" :key="msg.id">
            <div :class="msg.role === 'user' ? 'chat-msg user' : 'chat-msg assistant'">
                <p x-text="msg.text"></p>
            </div>
        </template>
        <div x-show="loading" class="chat-msg assistant typing">Typing...</div>
    </div>

    <form @submit.prevent="send">
        <input type="text" x-model="input" placeholder="Tell us about your project..." :disabled="loading">
        <button type="submit" :disabled="loading">Send</button>
    </form>
</div>

<script>
function chatWidget() {
    return {
        messages: [
            { id: Date.now(), role: 'assistant', text: "Hi! I'm here to help scope your project. What are you looking to build?" }
        ],
        input: '',
        sessionId: null,
        loading: false,

        async send() {
            if (!this.input.trim()) return;

            const userText = this.input;
            this.messages.push({ id: Date.now(), role: 'user', text: userText });
            this.input = '';
            this.loading = true;

            try {
                const response = await fetch('{{ route('chat.message') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ message: userText, session_id: this.sessionId }),
                });

                const data = await response.json();
                this.sessionId = data.session_id;
                this.messages.push({ id: Date.now(), role: 'assistant', text: data.reply });

                if (data.lead_captured) {
                    this.messages.push({ id: Date.now(), role: 'assistant', text: "🎉 Your proposal is being generated and will be emailed to you shortly!" });
                }
            } catch (e) {
                this.messages.push({ id: Date.now(), role: 'assistant', text: "Sorry, something went wrong. Please try again." });
            } finally {
                this.loading = false;
                this.$nextTick(() => {
                    this.$refs.chatWindow.scrollTop = this.$refs.chatWindow.scrollHeight;
                });
            }
        }
    }
}
</script>