document.addEventListener('DOMContentLoaded', function () {
    const chatIcon = document.getElementById('chat-icon');
    const chatModal = document.getElementById('chat-modal');
    const chatMessages = document.getElementById('chat-messages');
    const userMessageInput = document.getElementById('user-message');
    const sendButton = document.getElementById('send-btn');
    const closeButton = document.getElementById('close-btn');

    chatIcon.addEventListener('click', function () {
        chatModal.style.display = 'block';
    });

    closeButton.addEventListener('click', function () {
        chatModal.style.display = 'none';
    });

    sendButton.addEventListener('click', function () {
        const userMessage = userMessageInput.value.trim();
        
        if (userMessage !== '') {
            appendMessage('user', userMessage);
            simulateBotResponse(userMessage);
            userMessageInput.value = '';
        }
    });

    function appendMessage(sender, message) {
        const messageDiv = document.createElement('div');
        messageDiv.classList.add('message', sender);
        messageDiv.textContent = message;
        chatMessages.appendChild(messageDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function simulateBotResponse(userMessage) {
        // Simple fake API response
        const fakeApiResponse = getFakeApiResponse(userMessage);
        setTimeout(function () {
            appendMessage('bot', fakeApiResponse);
        }, 500);
    }

    function getFakeApiResponse(userMessage) {
        // Replace this with a more sophisticated logic or an actual API call
        const responses = {
            'hello': 'Hi there! How can I help you?',
            'how are you': 'I\'m just a bot, but thanks for asking!',
            'default': 'I didn\'t understand that. Can you please rephrase?'
        };
        return responses[userMessage.toLowerCase()] || responses['default'];
    }
});