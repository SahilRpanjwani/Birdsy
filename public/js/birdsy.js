document.addEventListener('DOMContentLoaded', function() {
    initializeTweetForm();
    initializeLikeButtons();
    initializeRetweetButtons();
    initializeCommentToggle();
});

// Tweet submission handling
async function initializeTweetForm() {
    const tweetForm = document.getElementById('tweet-form');
    if (!tweetForm) return;

    tweetForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        
        const formData = new FormData(this);

        try {
            const response = await fetch(tweetStoreUrl, {  // ✅ Use global Blade variable
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
            });

            let data;
            try {
                data = await response.json();
            } catch (jsonError) {
                console.error('Invalid JSON response:', jsonError);
                alert('Unexpected server error. Try again.');
                return;
            }

            if (response.ok) {
                this.reset();
                document.getElementById('selected-image-name').textContent = '';

                // Add tweet dynamically instead of reloading
                addTweetToFeed(data.tweet);
            } else {
                alert(data.message || 'Error posting tweet');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error posting tweet');
        }
    });

    // Show selected image name
    const tweetImage = document.getElementById('tweet-image');
    if (tweetImage) {
        tweetImage.addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name || '';
            document.getElementById('selected-image-name').textContent = fileName;
        });
    }
}

// Modified initializeLikeButtons function to work with Font Awesome icons
function initializeLikeButtons() {
    document.querySelectorAll('.like-btn').forEach(button => {
        // Clone button to prevent duplicate listeners
        const newButton = button.cloneNode(true);
        button.parentNode.replaceChild(newButton, button);
        
        newButton.addEventListener('click', async function(e) {
            e.stopPropagation();
            
            const tweetId = this.dataset.tweetId;
            const likeIcon = this.querySelector('i');
            const likeCount = this.querySelector('.likes-count');
            
            // Store current state for rollback
            const wasLiked = this.classList.contains('liked');
            const previousCount = parseInt(likeCount.textContent);
            
            try {
                // Optimistic UI update
                this.classList.toggle('liked', !wasLiked);
                likeIcon.classList.toggle('far', wasLiked);
                likeIcon.classList.toggle('fas', !wasLiked);
                likeCount.textContent = wasLiked ? previousCount - 1 : previousCount + 1;
                
                const response = await fetch(`/tweets/${tweetId}/like`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }

                const data = await response.json();
                
                if (!data.success) {
                    throw new Error(data.message || 'Like action failed');
                }

                // Final UI update with server data
                this.classList.toggle('liked', data.isLiked);
                likeIcon.classList.toggle('far', !data.isLiked);
                likeIcon.classList.toggle('fas', data.isLiked);
                likeCount.textContent = data.likesCount;
                
            } catch (error) {
                console.error('Like Error:', error);
                
                // Revert optimistic update
                this.classList.toggle('liked', wasLiked);
                likeIcon.classList.toggle('far', !wasLiked);
                likeIcon.classList.toggle('fas', wasLiked);
                likeCount.textContent = previousCount;
                
                // User-friendly error message
                alert('Failed to update like. Please try again.');
            }
        });
    });
}


// Retweet functionality
// Updated initializeRetweetButtons function
async function initializeRetweetButtons() {
    document.querySelectorAll('.retweet-btn').forEach(button => {
        const newButton = button.cloneNode(true);
        button.parentNode.replaceChild(newButton, button);
        
        newButton.addEventListener('click', async function(e) {
            e.stopPropagation();
            const tweetId = this.dataset.tweetId;
            const retweetCount = this.querySelector('.retweets-count');
            const previousCount = parseInt(retweetCount.textContent);
            const wasRetweeted = this.classList.contains('retweeted');

            try {
                // Optimistic UI update
                this.classList.toggle('retweeted', !wasRetweeted);
                retweetCount.textContent = wasRetweeted ? previousCount - 1 : previousCount + 1;

                const response = await fetch(`/tweets/${tweetId}/retweet`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                });

                if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);
                
                const data = await response.json();
                
                if (!data.success) {
                    throw new Error(data.message || 'Retweet failed');
                }

                // Final UI update
                this.classList.toggle('retweeted', data.isRetweeted);
                retweetCount.textContent = data.retweetsCount;

            } catch (error) {
                console.error('Retweet Error:', error);
                // Revert optimistic update
                this.classList.toggle('retweeted', wasRetweeted);
                retweetCount.textContent = previousCount;
                alert('Failed to process retweet. Please try again.');
            }
        });
    });
}

// Comment form toggle
function initializeCommentToggle() {
    const tweetFeed = document.getElementById('tweet-feed');
    if (!tweetFeed) return;

    tweetFeed.addEventListener('click', function(e) {
        if (e.target.closest('.action-btn')) {
            e.stopPropagation();
        }

        const commentBtn = e.target.closest('.comment-btn');
        if (commentBtn) {
            const commentFormId = commentBtn.getAttribute('data-toggle');
            const commentForm = document.getElementById(commentFormId);
            commentForm.style.display = commentForm.style.display === 'none' ? 'block' : 'none';
        }
    });
}

// Modified addTweetToFeed to use Font Awesome icons for consistency
function addTweetToFeed(tweet) {
    const tweetFeed = document.getElementById('tweet-feed');
    if (!tweetFeed) return;

    // Determine avatar source, similar to Blade template logic
    const avatarSrc = tweet.user.avatar 
        ? `/storage/${tweet.user.avatar}` 
        : '/images/default-avatar.png';

    const newTweetElement = document.createElement('article');
    newTweetElement.classList.add('tweet');
    newTweetElement.innerHTML = `
        <div class="tweet-content-wrapper" onclick="window.location='/tweets/${tweet.id}'">
            <div class="tweet-header">
                <div class="tweet-avatar">
                    <img src="${avatarSrc}" 
                         alt="${tweet.user.name}'s Avatar" 
                         class="tweet-avatar-img" 
                         loading="lazy">
                </div>
                <div class="tweet-user-info">
                    <span class="tweet-name">${tweet.user.name}</span>
                    <span class="tweet-username">@${tweet.user.username}</span>
                    <span class="tweet-time">· Just now</span>
                </div>
            </div>
            <div class="tweet-content">
                ${tweet.content}
            </div>
            ${tweet.image ? `
                <div class="tweet-image-container">
                    <img src="/storage/${tweet.image}" alt="Tweet image" class="tweet-image" loading="lazy">
                </div>
            ` : ''}
        </div>
        <div class="tweet-actions">
            <button class="action-btn comment-btn" 
                    onclick="window.location='/tweets/${tweet.id}'"
                    aria-label="Comment on tweet">
                <i class="far fa-comment"></i>
                <span class="comments-count">0</span>
            </button>

            <button class="action-btn retweet-btn" 
                    data-tweet-id="${tweet.id}"
                    aria-label="Retweet">
                <i class="fas fa-retweet"></i>
                <span class="retweets-count">0</span>
            </button>

            <button class="action-btn like-btn" 
                    data-tweet-id="${tweet.id}" 
                    aria-label="Like tweet">
                <i class="far fa-heart"></i>
                <span class="likes-count">0</span>
            </button>

           


        </div>
    `;

    tweetFeed.prepend(newTweetElement);

    // Re-initialize buttons for the new tweet
    initializeLikeButtons();
    initializeRetweetButtons();
    initializeCommentToggle();
}

function toggleFollow(userId, event) {
    // Stop event propagation
    event.preventDefault();
    event.stopPropagation();
    
    // Get the button element
    const followBtn = document.getElementById(`follow-btn-${userId}`);
    
    // Determine if we're following or unfollowing based on button text
    const isCurrentlyFollowing = followBtn.textContent.trim() === 'Following';
    
    // Determine which endpoint to call
    const endpoint = isCurrentlyFollowing 
        ? `/users/${userId}/unfollow` 
        : `/users/${userId}/follow`;
    
    console.log('Sending request to:', endpoint);
    
    // Get CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    // Send AJAX request
    fetch(endpoint, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        credentials: 'same-origin'
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! Status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        
        // Update button text
        followBtn.textContent = isCurrentlyFollowing ? 'Follow' : 'Following';
        
        // Update aria-label
        const userName = followBtn.closest('.tweet-user-info').querySelector('.tweet-name').textContent;
        followBtn.setAttribute('aria-label', `${isCurrentlyFollowing ? 'Follow' : 'Unfollow'} ${userName}`);
    })
    .catch(error => {
        console.error('Error:', error);
    });
}