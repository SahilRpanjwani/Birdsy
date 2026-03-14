<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tweets')</title>

    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 60%;
            margin: 40px auto;
            background-color: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        /* Navbar Styles */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .logout-button {
            background-color: #f44336;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }

        .logout-button:hover {
            background-color: #e53935;
        }

        .auth-links a {
            margin-left: 10px;
            background-color: #4CAF50;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
        }

        .auth-links a:hover {
            background-color: #45a049;
        }

        /* Tweet Button */
        .tweet-button {
            position: fixed;
            top: 20px; /* Adjust distance from top */
            right: 20px; /* Adjust distance from right */
            padding: 10px 20px;
            background-color: #1DA1F2;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .tweet-button:hover {
            background-color: #0d8ae0; /* Darker blue */
        }

        /* Tweet Form */
        #tweet-form {
            display: none;
            margin-top: 50px; /* Space for the button */
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-group textarea:focus {
            border-color: #4CAF50;
            outline: none;
        }

        button[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }

        button[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Navbar: Login/Register or Logout -->
        <div class="navbar">
            <div>
                @auth
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-button">Logout</button>
                    </form>
                @else
                    <div class="auth-links">
                        <a href="{{ route('login') }}">Login</a>
                        <a href="{{ route('register') }}">Register</a>
                    </div>
                @endauth
            </div>
        </div>

        <!-- Tweet Button (Fixed on top right) -->
        <button id="tweetButton" class="tweet-button">Tweet</button>

        <!-- Tweet Form (Initially Hidden) -->
        <div id="tweet-form" style="display: none;">
            <form action="{{ route('tweets.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <textarea name="content" placeholder="What's on your mind?" rows="4" required></textarea>
                </div>
                <div class="form-group">
                    <label for="image">Upload Image</label>
                    <input type="file" name="image" id="image" accept="image/*">
                </div>
                <button type="submit">Post Tweet</button>
            </form>
        </div>

        <!-- Main content section -->
        @yield('content')
    </div>

    @section('scripts')
    <script>
        // Toggle the visibility of the tweet form when "Tweet" button is clicked
        document.getElementById('tweetButton').addEventListener('click', function() {
    var tweetForm = document.getElementById('tweet-form');
    tweetForm.style.display = tweetForm.style.display === 'none' ? 'block' : 'none';
});
    </script>
    @endsection
</body>
</html>
