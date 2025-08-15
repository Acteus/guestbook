# ✒️ Guestbook 

A simple PHP guestbook web application with user authentication, and message posting

---

> **Note:** This project was created as practice for my PHP basics 📖

Developed locally using [Laragon](https://laragon.org/) for an easy PHP/MySQL environment.

## Features

- User registration and login (with password hashing)
- View messages
- Post messages (only for logged-in users)
- Error handling and form validation
- Modern CSS styling with custom font and paper effect

## Usage

- Register a new account to post messages.
- View all messages on the view page.
- Only logged-in users can post.

## Security Notes

- Passwords are hashed using PHP's `password_hash`.
- All database queries use prepared statements (PDO).
- Session management is used for authentication.

## License

MIT
