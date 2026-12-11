<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Blog - Welcome</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f8fafc;
            color: #1e293b;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .logo {
            font-size: 24px;
            font-weight: 800;
            color: #4f46e5;
        }

        .logo span {
            color: #f43f5e;
        }

        .topbar a {
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            margin-left: 12px;
            padding: 9px 18px;
            border-radius: 8px;
        }

        .btn-login {
            color: #4f46e5;
            background: #eef2ff;
        }

        .btn-register {
            color: white;
            background: #4f46e5;
        }

        .hero {
            max-width: 900px;
            margin: 60px auto;
            text-align: center;
            padding: 0 20px;
        }

        .hero h1 {
            font-size: 48px;
            line-height: 1.1;
            margin-bottom: 16px;
        }

        .hero h1 span {
            color: #4f46e5;
        }

        .hero p {
            font-size: 18px;
            color: #64748b;
            line-height: 1.6;
            max-width: 600px;
            margin: 0 auto 30px auto;
        }

        .hero-btns a {
            display: inline-block;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 10px;
            font-weight: 700;
            margin: 0 6px;
        }

        .btn-primary {
            background: #4f46e5;
            color: white;
        }

        .btn-secondary {
            background: white;
            color: #1e293b;
            border: 1px solid #e2e8f0;
        }

        .cards {
            display: flex;
            gap: 20px;
            max-width: 900px;
            margin: 50px auto;
            padding: 0 20px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .card {
            background: white;
            flex: 1;
            min-width: 240px;
            padding: 24px;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            text-align: left;
        }

        .card .icon {
            font-size: 28px;
            margin-bottom: 12px;
        }

        .card h3 {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .card p {
            font-size: 14px;
            color: #64748b;
            line-height: 1.5;
        }

        .footer {
            text-align: center;
            padding: 30px;
            color: #94a3b8;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .hero h1 {
                font-size: 32px;
            }

            .topbar {
                padding: 16px 20px;
            }
        }
    </style>
</head>

<body>

    <div class="topbar">
        <div class="logo">My<span>Blog</span></div>
        <div>
            <a href="{{ route('login') }}" class="btn-login">Log in</a>
            <a href="{{ route('register') }}" class="btn-register">Register</a>
        </div>
    </div>

    <div class="hero">
        <h1>Share Your Story,<br><span>Inspire Everyone.</span></h1>
        <p>Write your thoughts, share your experiences, and read amazing stories from other people. Your blog starts here.</p>
        <div class="hero-btns">
            <a href="{{ route('register') }}" class="btn-primary">Get Started — It's Free</a>
            <a href="{{ route('login') }}" class="btn-secondary">Log in</a>
        </div>
    </div>

    <div class="cards">
        <div class="card">
            <div class="icon">✍️</div>
            <h3>Write Easily</h3>
            <p>Create a post in seconds. Just write your title and content, then publish.</p>
        </div>
        <div class="card">
            <div class="icon">📚</div>
            <h3>My Posts</h3>
            <p>All your posts are saved in one place. View, edit, or delete anytime.</p>
        </div>
        <div class="card">
            <div class="icon">👥</div>
            <h3>Community</h3>
            <p>Discover posts from other users and get inspired by their stories.</p>
        </div>
    </div>

    <div class="footer">© 2026 MyBlog - CC106 Alberto</div>

</body>

</html>