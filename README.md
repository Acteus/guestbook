# ✒️ Guestbook

A simple digital PHP guestbook web application with user authentication, and message posting

---

> **Note:** This is my first project in PHP! Created as practice for learning PHP basics 
>
> **Personal Challenge:** Built entirely without JavaScript - pure PHP/HTML/CSS only!  
> _(The UI isn't perfect, but that's part of the learning journey)_

Developed locally using [Laragon](https://laragon.org/) for an easy PHP/MySQL environment.

## 🎥 Demo

[Watch the demo video here!](https://drive.google.com/file/d/1FNYyTmZ8nr_f8XvzaisZP3w_BQEzeVsP/view?usp=sharing)

## 🛠️ Tech Stack

- **Backend:** PHP 8.x
- **Database:** MySQL with PDO
- **Frontend:** HTML5, CSS3
- **Typography:** KyivTypeSerif custom font
- **Development:** Laragon (Apache + MySQL)
- **Architecture:** MVC pattern with custom routing

## Features

- **Secure Authentication** - Password hashing and session management
- **Personal Messages** - Only logged-in users can leave their mark
- **Edit & Delete** - Users can manage their own messages
- **Book Theme** - Styled like real paper pages with elegant shadows
- **Custom Typography** - Beautiful KyivTypeSerif font
- **Secure Backend** - PDO prepared statements and proper error handling

## Perfect For

- Learning PHP fundamentals
- Understanding MVC architecture
- Practicing database interactions
- Building authentication systems
- Creating beautiful, themed interfaces

## Security Notes

- Passwords are hashed using PHP's `password_hash`.
- All database queries use prepared statements (PDO).
- Session management is used for authentication.

## License

MIT
