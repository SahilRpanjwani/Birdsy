<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Birdsy</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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

        /* Layout container with sidebar */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 1rem;
            display: grid;
            grid-template-columns: 250px 1fr;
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
        .admin-content {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .admin-title {
            font-size: 1.75rem;
            font-weight: 700;
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .stat-card {
            background-color: var(--card-bg);
            padding: 1.5rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(29, 161, 242, 0.1);
            border-radius: 50%;
            color: var(--primary);
            font-size: 1.5rem;
        }
        
        .stat-info {
            flex: 1;
        }
        
        .stat-title {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        
        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .content-card {
            background-color: var(--card-bg);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        
        .card-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border);
        }
        
        .card-title {
            font-size: 1.25rem;
            font-weight: 700;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background-color: #f8fafc;
        }
        
        th {
            text-align: left;
            padding: 1rem;
            font-weight: 600;
            color: var(--text-secondary);
            border-bottom: 1px solid var(--border);
        }
        
        td {
            padding: 1rem;
            border-bottom: 1px solid var(--border);
        }
        
        tr:last-child td {
            border-bottom: none;
        }
        
        tr:hover {
            background-color: #f5f8fa;
        }
        
        .table-avatar {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .avatar-small {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .badge-success {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--green);
        }

        .badge-primary {
            background-color: rgba(29, 161, 242, 0.1);
            color: var(--primary);
        }

        /* Action dropdown styles */
        .action-dropdown {
            position: relative;
            display: inline-block;
        }

        .action-btn {
            background-color: #f0f2f5;
            border: none;
            color: #1e293b;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: background-color 0.2s;
        }

        .action-btn:hover {
            background-color: #e2e8f0;
        }

        .action-menu {
            position: absolute;
            right: 0;
            top: 100%;
            background-color: white;
            min-width: 160px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 8px 0;
            z-index: 100;
            display: none;
        }

        .action-menu.show {
            display: block;
        }

        .action-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            color: #1e293b;
            text-decoration: none;
            font-size: 0.85rem;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .action-item:hover {
            background-color: #f1f5f9;
        }

        .action-item.delete-btn {
            color: #ef4444;
        }

        .action-item.delete-btn:hover {
            background-color: #fee2e2;
        }

        /* Role management styles */
        .role-select-container {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        
        .role-select {
            padding: 6px 12px;
            border-radius: 4px;
            border: 1px solid var(--border);
            background-color: white;
        }
        
        .update-role-btn {
            padding: 6px 12px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.85rem;
            transition: background-color 0.2s;
        }
        
        .update-role-btn:hover {
            background: var(--primary-hover);
        }
        
        .update-role-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        /* Toast notifications */
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 12px 24px;
            border-radius: var(--radius-md);
            color: white;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: var(--shadow);
            animation: fadeIn 0.3s;
        }
        
        .toast-success {
            background-color: var(--green);
        }
        
        .toast-error {
            background-color: var(--red);
        }
        
        .toast-info {
            background-color: var(--primary);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive adjustments */
        @media (max-width: 1200px) {
            .container {
                grid-template-columns: 80px 1fr;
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
        
        @media (max-width: 768px) {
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
            
            .admin-content {
                margin-bottom: 60px;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .role-select-container {
                flex-direction: column;
                align-items: flex-start;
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
            <a href="{{ route('profile.edit') }}" class="sidebar-item">
                <i class="far fa-user"></i>
                <span>Profile</span>
            </a>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-item active">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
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
    <div class="admin-content">
        <div id="dashboard-view">
            <div class="admin-header">
                <div class="admin-title">Dashboard</div>
            </div>
            
            <!-- Stats -->
            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-title">Total Users</div>
                        <div class="stat-value">{{ $totalUsers }}</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-comment-alt"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-title">Total Tweets</div>
                        <div class="stat-value">{{ $totalTweets }}</div>
                    </div>
                </div>
            </div>
            
            <!-- Users List -->
            <div class="content-card">
                <div class="card-header">
                    <div class="card-title">Users</div>
                </div>
                
                <table>
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Joined</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr data-user-id="{{ $user->id }}">
                                <td>
                                    <div class="table-avatar">
                                        <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('images/default-avatar.png') }}" 
                                             class="avatar-small" 
                                             alt="{{ $user->name }}">
                                        <span>{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td>{{ $user->username }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <div class="role-select-container">
                                        <select class="role-select" 
                                                id="role_select_{{ $user->id }}"
                                                data-current-role="{{ $user->role }}">
                                            <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                        </select>
                                        <button class="update-role-btn" 
                                                data-user-id="{{ $user->id }}">
                                            Update
                                        </button>
                                    </div>
                                </td>
                                <td>{{ date('M d, Y', strtotime($user->created_at)) }}</td>
                                <td>
                                    <span class="badge badge-success">Active</span>
                                </td>
                                <td>
                                    <div class="action-dropdown">
                                        <button class="action-btn toggle-actions">
                                            <i class="fas fa-ellipsis-v"></i> More
                                        </button>
                                        <div class="action-menu">
                                            <a href="{{ route('profile.show', $user->username) }}" class="action-item">
                                                <i class="fas fa-eye"></i> View Profile
                                            </a>
                                            <button class="action-item delete-btn" onclick="confirmDelete({{ $user->id }}, '{{ $user->name }}')">
                                                <i class="fas fa-trash-alt"></i> Delete
                                            </button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize action dropdowns
    document.querySelectorAll('.toggle-actions').forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation();
            const menu = this.nextElementSibling;
            document.querySelectorAll('.action-menu').forEach(m => {
                if (m !== menu) m.classList.remove('show');
            });
            menu.classList.toggle('show');
        });
    });

    // Close dropdowns when clicking outside
    document.addEventListener('click', function() {
        document.querySelectorAll('.action-menu').forEach(menu => {
            menu.classList.remove('show');
        });
    });

    // Role change functionality
    document.querySelectorAll('.update-role-btn').forEach(button => {
        button.addEventListener('click', function() {
            const userId = this.dataset.userId;
            changeUserRole(userId);
        });
    });
});

async function changeUserRole(userId) {
    const roleSelect = document.querySelector(`#role_select_${userId}`);
    const updateBtn = document.querySelector(`.update-role-btn[data-user-id="${userId}"]`);
    
    if (!roleSelect || !updateBtn) {
        showToast('Error: Could not find required elements', 'error');
        return;
    }

    const newRole = roleSelect.value;
    const currentRole = roleSelect.dataset.currentRole;

    if (newRole === currentRole) {
        showToast('Role is already set to this value', 'info');
        return;
    }

    try {
        // Disable button during request
        updateBtn.disabled = true;
        updateBtn.textContent = 'Updating...';

        const response = await fetch(`/admin/users/${userId}/role`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ role: newRole })
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Failed to update role');
        }

        // Update UI on success
        roleSelect.dataset.currentRole = newRole;
        showToast('Role updated successfully!', 'success');
        
        // Update the role badge display
        const roleBadge = document.querySelector(`tr[data-user-id="${userId}"] .badge`);
        if (roleBadge) {
            roleBadge.textContent = newRole === 'admin' ? 'Admin' : 'User';
            roleBadge.className = newRole === 'admin' ? 'badge badge-primary' : 'badge';
        }
        
    } catch (error) {
        console.error('Error:', error);
        showToast(error.message, 'error');
        // Reset to original value
        roleSelect.value = currentRole;
    } finally {
        // Re-enable button
        if (updateBtn) {
            updateBtn.disabled = false;
            updateBtn.textContent = 'Update';
        }
    }
}

async function confirmDelete(userId, userName) {
    if (!confirm(`Are you sure you want to permanently delete ${userName}'s account?`)) {
        return;
    }
    
    const row = document.querySelector(`tr[data-user-id="${userId}"]`);
    try {
        // Set loading state
        row.style.opacity = '0.5';
        row.style.transition = 'opacity 0.3s';
        
        const response = await fetch(`/admin/users/${userId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        });
        
        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || `Delete failed with status ${response.status}`);
        }

        // Remove row with animation
        row.style.opacity = '0';
        setTimeout(() => row.remove(), 300);
        
        showToast('User deleted successfully', 'success');
        
    } catch (error) {
        console.error('Delete error:', error);
        showToast(error.message || 'An error occurred', 'error');
        row.style.opacity = '';
    }
}

function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    
    const icon = type === 'success' ? 'check-circle' : 
                 type === 'error' ? 'exclamation-circle' : 'info-circle';
    
    toast.innerHTML = `
        <i class="fas fa-${icon}"></i>
        <span>${message}</span>
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}
</script>
</body>
</html>