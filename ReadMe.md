# 🗨️ PHP AJAX Chat App

A **very basic** real-time style chat application built with **PHP**, **MySQL**, and **AJAX**.  
This project allows users to **register**, **log in**, and **send messages** with live updates using AJAX — without refreshing the page.

---

## 🚀 Features

- **User Registration & Login** — Simple authentication using PHP & MySQL.
- **Live Chat** — Messages are sent and fetched via AJAX for a smooth experience.
- **Usernames** — Every message is tagged with the sender’s name.
- **Real-Time Feel** — AJAX polling fetches new messages automatically.
- **Clean UI** — Styled with Tailwind CSS.
- **Lightweight** — No frameworks, just plain PHP, MySQL, and JavaScript.

---

## 📂 Project Structure

- `login.php` — Login page.
- `register.php` — registration page.
- `chat.php` — Main chat interface.
- `send.php` — AJAX endpoint for sending messages.
- `fetch.php` — AJAX endpoint for fetching messages.
- `connection/` — Includes:
  - **`connect_to_db.php`** — Database Connection.
  - **`database_structure`** — Table structure reference.

---

## 🛠️ Installation & Setup

1. **Install XAMPP** (or any PHP + MySQL server environment).

   - Download from [https://www.apachefriends.org](https://www.apachefriends.org).

2. **Clone or Download** this project.

   - Place the folder inside `htdocs` (for XAMPP).

3. **Import the Database**:

   - Open **phpMyAdmin**.
   - Create a new database named `chat_app`.
   - Create table from `connection` folder's table structure.
    
4. **Configure Database Connection**:

   - Set your database credentials:
     ```php
     $host = "localhost";
     $user = "root"; // default for XAMPP
     $pass = "";
     $dbname = "chat_app";
     ```

5. **Start the Server**:

   - Open XAMPP Control Panel.
   - Start **Apache** and **MySQL**.

6. **Open the App**:
   - Visit: [http://localhost/chat_app](http://localhost/chat_app)

---

## 💡 How It Works

1. **User Registration & Login**

   - New users register with a username & password.
   - Session is created after successful login.

2. **Sending Messages**

   - When a message is sent, an AJAX request posts it to the server (`send.php`).
   - The server saves it to the database.

3. **Fetching Messages**

   - Every few seconds, an AJAX request hits `fetch.php` to fetch new messages.
   - The chat updates **without reloading** the page.

4. **Live Experience**
   - This is not WebSockets — but mimics real-time chat using AJAX polling.

---

## 📌 Notes

- This project is **not fully completed**.
- It is intentionally kept **simple** with **easy-to-follow code** — avoiding overcomplicated logic so beginners can **learn PHP & AJAX**.
- You can extend it with:
  - WebSockets (e.g., Ratchet, Pusher)
  - Private chats
  - Message timestamps with formatting
  - Typing indicators
  - User online status

---
