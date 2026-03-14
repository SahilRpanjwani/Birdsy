<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Profile | Birdsy</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #1DA1F2;
            --primary-hover: #0d8bcf;
            --background: #f7f9fc;
            --card-bg: #ffffff;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --border: #e2e8f0;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --radius-lg: 16px;
            --radius-md: 12px;
            --radius-sm: 8px;
            --red: #ef4444;
            --green: #10b981;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--background);
            color: var(--text-primary);
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 1rem;
            display: grid;
            grid-template-columns: 250px 1fr 350px;
            gap: 1.5rem;
        }
        
        /* Sidebar Styles */
        .sidebar {
            position: sticky;
            top: 1rem;
            height: calc(100vh - 2rem);
            display: flex;
            flex-direction: column;
            padding-right: 1rem;
        }
        
        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0.5rem 1rem;
            margin-bottom: 1rem;
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
        }
        
        .logo-img {
            height: 40px;
            width: auto;
        }
        
        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            flex-grow: 1;
        }
        
        .sidebar-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            border-radius: var(--radius-lg);
            text-decoration: none;
            color: var(--text-primary);
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.2s;
            position: relative;
        }
        
        .sidebar-item:hover {
            background-color: #e8f5fe;
            color: var(--primary);
        }
        
        .sidebar-item.active {
            color: var(--primary);
            font-weight: 700;
        }
        
        .sidebar-item i {
            margin-right: 1rem;
            font-size: 1.25rem;
            width: 24px;
            text-align: center;
        }
        
        .unread-badge {
            background-color: var(--primary);
            color: white;
            font-size: 12px;
            padding: 2px 8px;
            border-radius: 10px;
            margin-left: auto;
        }
        
        .tweet-btn {
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: var(--radius-lg);
            padding: 0.75rem;
            font-weight: 700;
            font-size: 1rem;
            width: 90%;
            margin: 1rem 0;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .tweet-btn:hover {
            background-color: var(--primary-hover);
        }
        
        .sidebar-profile {
            display: flex;
            align-items: center;
            padding: 0.75rem;
            margin-top: auto;
            border-radius: var(--radius-lg);
            transition: background-color 0.2s;
            cursor: pointer;
        }
        
        .sidebar-profile:hover {
            background-color: #f1f5f9;
        }
        
        .sidebar-profile-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 0.75rem;
        }
        
        .sidebar-profile-info {
            flex: 1;
        }
        
        .sidebar-profile-name {
            font-weight: 700;
            font-size: 0.95rem;
        }
        
        .sidebar-profile-handle {
            color: var(--text-secondary);
            font-size: 0.85rem;
        }
        
        /* Main Content Styles */
        .main-content {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        
        .header {
            background-color: var(--card-bg);
            padding: 1rem 1.5rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
        }
        
        .back-btn {
            font-size: 1.25rem;
            margin-right: 1rem;
            color: var(--primary);
            cursor: pointer;
        }
        
        .header h2 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        /* Profile Form Styles */
        .profile-form {
            background-color: var(--card-bg);
            padding: 1.5rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
        }
        
        .avatar-container {
            display: flex;
            align-items: flex-end;
            margin-bottom: 1.5rem;
        }
        
        .avatar-preview {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 1.5rem;
            border: 2px solid var(--border);
        }
        
        .avatar-upload-btn {
            background-color: var(--card-bg);
            color: var(--primary);
            border: 1px solid var(--primary);
            border-radius: var(--radius-md);
            padding: 0.5rem 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .avatar-upload-btn:hover {
            background-color: rgba(29, 161, 242, 0.1);
        }
        
        .avatar-upload input {
            display: none;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--text-primary);
        }
        
        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            font-size: 1rem;
            transition: border-color 0.2s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
        }
        
        .error-message {
            color: var(--red);
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }
        
        .save-btn {
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: var(--radius-lg);
            padding: 0.75rem 1.5rem;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .save-btn:hover {
            background-color: var(--primary-hover);
        }
        
        /* Stats Section */
        .stats {
            display: flex;
            padding: 1rem 0;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            margin-bottom: 1.5rem;
        }
        
        .stat {
            margin-right: 2rem;
            cursor: pointer;
        }
        
        .stat-value {
            font-weight: 700;
            color: var(--text-primary);
        }
        
        .stat-label {
            color: var(--text-secondary);
            font-size: 0.875rem;
        }
        
        /* Following/Followers List */
        .connections-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        
        .connections-modal {
            background-color: var(--card-bg);
            border-radius: var(--radius-lg);
            width: 90%;
            max-width: 500px;
            max-height: 80vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow);
        }
        
        .connections-header {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border);
        }
        
        .connections-back-button {
            margin-right: 1rem;
            color: var(--text-primary);
            font-size: 1.25rem;
            cursor: pointer;
        }
        
        .connections-title {
            font-weight: 700;
            font-size: 1.25rem;
        }
        
        .connections-list {
            padding: 0;
            overflow-y: auto;
            flex-grow: 1;
        }
        
        .connection-item {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border);
        }
        
        .connection-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            margin-right: 1rem;
            overflow: hidden;
        }
        
        .connection-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .connection-info {
            flex: 1;
        }
        
        .connection-name {
            font-weight: 700;
            margin-bottom: 2px;
        }
        
        .connection-handle {
            color: var(--text-secondary);
            font-size: 0.875rem;
        }
        
        .connection-follow-button {
            background-color: var(--text-primary);
            color: white;
            border: none;
            border-radius: 9999px;
            padding: 0.4rem 1rem;
            font-weight: 700;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .connection-follow-button.following {
            background-color: transparent;
            color: var(--text-primary);
            border: 1px solid var(--border);
        }
        
        .no-connections {
            padding: 2rem;
            text-align: center;
            color: var(--text-secondary);
        }
        
        /* Responsive Styles */
        @media (max-width: 1200px) {
            .container {
                grid-template-columns: 80px 1fr 300px;
            }
            
            .sidebar-item span {
                display: none;
            }
            
            .sidebar-item i {
                margin-right: 0;
                font-size: 1.5rem;
            }
            
            .sidebar-logo span {
                display: none;
            }
            
            .sidebar-profile-info {
                display: none;
            }
            
            .tweet-btn {
                width: auto;
                padding: 0.75rem;
                border-radius: 50%;
                font-size: 0;
            }
            
            .tweet-btn::before {
                content: "+";
                font-size: 1.5rem;
            }
        }
        
        @media (max-width: 992px) {
            .container {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                height: auto;
                flex-direction: row;
                background-color: var(--card-bg);
                border-top: 1px solid var(--border);
                z-index: 100;
                padding: 0.5rem;
            }
            
            .sidebar-menu {
                flex-direction: row;
                justify-content: space-around;
                flex-grow: 1;
            }
            
            .sidebar-logo,
            .tweet-btn,
            .sidebar-profile {
                display: none;
            }
            
            .main-content {
                margin-bottom: 60px;
            }
            
            .right-sidebar {
                display: none;
            }
            
            .connections-modal {
                width: 95%;
                height: 95vh;
                max-height: 95vh;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-logo">
                <img src="{{ asset('images/birdsyLogo.jpg') }}" alt="Birdsy Logo" class="logo-img" loading="lazy">
                <span>Birdsy</span>
            </div>
            
            <nav class="sidebar-menu">
                <a href="{{ route('tweets.index') }}" class="sidebar-item">
                    <i class="fas fa-home"></i>
                    <span>Home</span>
                </a>
                <a href="{{ route('explore') }}" class="sidebar-item">
                    <i class="fas fa-search"></i>
                    <span>Explore</span>
                </a>
                <a href="{{ route('notifications.index') }}" class="sidebar-item">
                    <i class="far fa-bell"></i>
                    <span>Notifications</span>
                    @auth
                        @if(auth()->user()->unreadNotifications->count() > 0)
                            <span class="unread-badge">
                                {{ auth()->user()->unreadNotifications->count() }}
                            </span>
                        @endif
                    @endauth
                </a>
                <a href="{{ route('messages.index') }}" class="sidebar-item">
                    <i class="far fa-envelope"></i>
                    <span>Messages</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="sidebar-item active">
                    <i class="far fa-user"></i>
                    <span>Profile</span>
                </a>

                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="sidebar-item">
    <i class="fas fa-sign-out-alt"></i>
    <span>Logout</span>
</a>

<!-- Hidden logout form -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="sidebar-item">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    @endif
                @endauth
            </nav>


            
            @auth
                <div class="sidebar-profile">
                    <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('images/default-avatar.png') }}" 
                         class="sidebar-profile-img" alt="Your avatar" loading="lazy">
                    <div class="sidebar-profile-info">
                        <div class="sidebar-profile-name">{{ auth()->user()->name }}</div>
                        <div class="sidebar-profile-handle">{{ auth()->user()->username }}</div>
                    </div>
                    <i class="fas fa-ellipsis-h"></i>
                </div>
            @endauth
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="header">
                <a href="{{ url()->previous() }}" class="back-btn">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2>Edit Profile</h2>
            </header>

            <form class="profile-form" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="avatar-container">
                    <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('images/default-avatar.png') }}" 
                         id="avatar-preview" class="avatar-preview">
                    <div class="avatar-upload">
                        <label for="avatar" class="avatar-upload-btn">
                            <i class="fas fa-camera"></i> Change Photo
                        </label>
                        <input type="file" id="avatar" name="avatar" accept="image/*">
                        <div id="selected-image-name" class="text-sm text-gray-500"></div>
                    </div>
                </div>

                <div class="stats">
                    <div class="stat" onclick="showFollowers()">
                        <div class="stat-value">{{ auth()->user()->followers()->count() }}</div>
                        <div class="stat-label">Followers</div>
                    </div>
                    <div class="stat" onclick="showFollowing()">
                        <div class="stat-value">{{ auth()->user()->following()->count() }}</div>
                        <div class="stat-label">Following</div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="form-control" 
                           value="{{ old('name', auth()->user()->name) }}" required>
                    @error('name')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" class="form-control" 
                           value="{{ old('username', auth()->user()->username) }}" required>
                    @error('username')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" 
                           value="{{ old('email', auth()->user()->email) }}" required>
                    @error('email')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>


                <button type="submit" class="save-btn">Save Changes</button>
            </form>
        </main>

        <!-- Right Sidebar -->

    </div>

    <!-- Followers Modal -->
    <div id="followers-container" class="connections-container">
        <div class="connections-modal">
            <div class="connections-header">
                <div class="connections-back-button" onclick="closeConnections()">
                    <i class="fas fa-times"></i>
                </div>
                <div class="connections-title">Followers</div>
            </div>
            <div class="connections-list" id="followers-list">
                <!-- Followers will be loaded here -->
                <div class="loading-indicator" style="text-align: center; padding: 2rem;">
                    <i class="fas fa-spinner fa-spin"></i> Loading...
                </div>
            </div>
        </div>
    </div>

    <!-- Following Modal -->
    <div id="following-container" class="connections-container">
        <div class="connections-modal">
            <div class="connections-header">
                <div class="connections-back-button" onclick="closeConnections()">
                    <i class="fas fa-times"></i>
                </div>
                <div class="connections-title">Following</div>
            </div>
            <div class="connections-list" id="following-list">
                <!-- Following will be loaded here -->
                <div class="loading-indicator" style="text-align: center; padding: 2rem;">
                    <i class="fas fa-spinner fa-spin"></i> Loading...
                </div>
            </div>
        </div>
    </div>

    <script>
        // Avatar preview
        document.getElementById('avatar').addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.getElementById('avatar-preview').src = event.target.result;
                };
                reader.readAsDataURL(e.target.files[0]);
                
                // Show selected file name
                document.getElementById('selected-image-name').textContent = e.target.files[0].name;
            }
        });

        // Form submission with validation
        document.querySelector('.profile-form').addEventListener('submit', function(e) {
            const submitButton = this.querySelector('button[type="submit"]');
            submitButton.disabled = true;
            submitButton.textContent = 'Saving...';
            
            // You can add additional form validation here if needed
        });

        // Close modals when clicking outside
        document.querySelectorAll('.connections-container').forEach(container => {
            container.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeConnections();
                }
            });
        });

        // Show followers modal with data
        function showFollowers() {
            const followersContainer = document.getElementById('followers-container');
            const followersList = document.getElementById('followers-list');
            
            followersContainer.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            
            // For demonstration, loading followers data (you'd use AJAX in a real app)
            setTimeout(() => {
                fetchFollowers();
            }, 500);
        }

        // Show following modal with data
        function showFollowing() {
            const followingContainer = document.getElementById('following-container');
            const followingList = document.getElementById('following-list');
            
            followingContainer.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            
            // For demonstration, loading following data (you'd use AJAX in a real app)
            setTimeout(() => {
                fetchFollowing();
            }, 500);
        }

        // Close any open connection modals
        function closeConnections() {
            document.querySelectorAll('.connections-container').forEach(container => {
                container.style.display = 'none';
            });
            document.body.style.overflow = 'auto';
        }

        // Fetch followers data (simulated)
        function fetchFollowers() {
            const followersList = document.getElementById('followers-list');
            
            // In a real app, you would make an AJAX request to get followers
            // For demonstration, we're creating mock data
            const followers = @json(auth()->user()->followers()->get());
            
            if (followers.length === 0) {
                followersList.innerHTML = `
                    <div class="no-connections">
                        <p>You don't have any followers yet</p>
                    </div>
                `;
                return;
            }
            
            let html = '';
            followers.forEach(follower => {
                const avatarUrl = follower.avatar 
                    ? `{{ asset('storage/') }}/${follower.avatar}` 
                    : `{{ asset('images/default-avatar.png') }}`;
                
                html += `
                    <div class="connection-item">
                        <div class="connection-avatar">
                            <img src="${avatarUrl}" alt="${follower.name}'s profile picture">
                        </div>
                        <div class="connection-info">
                            <div class="connection-name">${follower.name}</div>
                            <div class="connection-handle">${follower.username}</div>
                        </div>
                        <button class="connection-follow-button" onclick="toggleFollow(this, ${follower.id})">
                            ${isFollowing(follower.id) ? 'Following' : 'Follow'}
                        </button>
                    </div>
                `;
            });
            
            followersList.innerHTML = html;
            
            // Apply following styles to buttons
            document.querySelectorAll('.connection-follow-button').forEach(button => {
                if (button.textContent.trim() === 'Following') {
                    button.classList.add('following');
                }
            });
        }

        // Fetch following data (simulated)
        function fetchFollowing() {
            const followingList = document.getElementById('following-list');
            
            // In a real app, you would make an AJAX request to get following
            // For demonstration, we're creating mock data
            const following = @json(auth()->user()->following()->get());
            
            if (following.length === 0) {
                followingList.innerHTML = `
                    <div class="no-connections">
                        <p>You're not following anyone yet</p>
                    </div>
                `;
                return;
            }
            
            let html = '';
            following.forEach(user => {
                const avatarUrl = user.avatar 
                    ? `{{ asset('storage/') }}/${user.avatar}` 
                    : `{{ asset('images/default-avatar.png') }}`;
                
                html += `
                    <div class="connection-item">
                        <div class="connection-avatar">
                            <img src="${avatarUrl}" alt="${user.name}'s profile picture">
                        </div>
                        <div class="connection-info">
                            <div class="connection-name">${user.name}</div>
                            <div class="connection-handle">${user.username}</div>
                        </div>
                        <button class="connection-follow-button following" onclick="toggleFollow(this, ${user.id})">
                            Following
                        </button>
                    </div>
                `;
            });
            
            followingList.innerHTML = html;
        }

        // Check if the current user is following a user
        function isFollowing(userId) {
            // In a real app, you would have this info from your backend
            // For demonstration, we're using the following list to check
            const following = @json(auth()->user()->following()->pluck('id'));
            return following.includes(userId);
        }

        // Toggle follow/unfollow
        function toggleFollow(button, userId) {
            const isNowFollowing = button.textContent.trim() === 'Follow';
            
            // In a real app, you would make an AJAX request to follow/unfollow
            // For demonstration, we're just updating the UI
            button.textContent = isNowFollowing ? 'Following' : 'Follow';
            
            if (isNowFollowing) {
                button.classList.add('following');
            } else {
                button.classList.remove('following');
            }
            
            // If this was real, you'd update the follow counts after successful AJAX
            // updateFollowCounts();
        }

        // Update follow counts (in a real app, this would be called after successful follow/unfollow)
        function updateFollowCounts() {
            // You'd make an AJAX request to get updated counts
            // For demonstration, we're simulating this
        }
    </script>
</body>
</html>