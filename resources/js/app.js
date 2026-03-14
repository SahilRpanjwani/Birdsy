// resources/js/app.js
import './bootstrap';
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

// Add Tweet interactions
document.addEventListener('DOMContentLoaded', function() {
    // Like functionality
    document.querySelectorAll('.like-btn').forEach(button => {
        button.addEventListener('click', async function() {
            const tweetId = this.dataset.tweetId;
            try {
                const response = await axios.post(`/tweets/${tweetId}/like`);
                // Update like count and button state
                this.querySelector('.like-count').textContent = response.data.likesCount;
                this.classList.toggle('liked');
            } catch (error) {
                console.error('Error:', error);
            }
        });
    });

       // Retweet functionality
       document.querySelectorAll('.retweet-btn').forEach(button => {
        button.addEventListener('click', async function() {
            const tweetId = this.dataset.tweetId;
            try {
                const response = await axios.post(`/tweets/${tweetId}/retweet`);
                // Update retweet count and button state
                this.querySelector('.retweet-count').textContent = response.data.retweetsCount;
                this.classList.toggle('retweeted');
            } catch (error) {
                console.error('Error:', error);
            }
        });
    });
});
