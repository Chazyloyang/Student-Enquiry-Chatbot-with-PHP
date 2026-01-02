# College Enquiry Chatbot

A modern, interactive chatbot built with PHP Laravel for handling college enquiries. This chatbot can answer questions about admissions, courses, fees, facilities, location, and more.

## Features

- 🤖 Intelligent chatbot with natural language processing
- 💬 Real-time chat interface with modern UI
- 📝 Conversation history tracking
- 📊 Database storage for enquiries and conversations
- 🎨 Beautiful, responsive design
- 🔒 Session management
- 📱 Mobile-friendly interface

## Requirements

- PHP >= 8.1
- Composer
- MySQL/MariaDB
- Node.js and NPM (optional, for assets)

## Installation

1. **Clone or download the project**

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Create environment file**
   ```bash
   cp .env.example .env
   ```

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Configure database**
   
   Edit `.env` file and set your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=college_chatbot
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

6. **Create database**
   ```sql
   CREATE DATABASE college_chatbot;
   ```

7. **Run migrations**
   ```bash
   php artisan migrate
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

9. **Access the application**
   
   Open your browser and navigate to: `http://localhost:8000`

## Usage

1. The chatbot welcomes you with a greeting message
2. Type your questions about:
   - Admissions and application process
   - Available courses and programs
   - Tuition fees and scholarships
   - Campus facilities
   - Location and contact information
3. The bot will respond based on its knowledge base
4. You can submit an enquiry by typing "submit enquiry" or similar phrases
5. All conversations are saved in the database

## Customization

### Update Knowledge Base

Edit `app/Http/Controllers/ChatbotController.php` and modify the `$knowledgeBase` array to add more topics or update responses.

### Update Contact Information

Update the responses in the knowledge base with your actual:
- College address
- Phone number
- Email address
- Office hours

### Styling

Modify the CSS in `resources/views/chatbot/index.blade.php` to customize the appearance.

## Database Structure

### Tables

- **conversations**: Stores conversation sessions
- **messages**: Stores individual messages (user and bot)
- **enquiries**: Stores submitted enquiries with reference numbers

## API Endpoints

- `GET /` - Main chatbot interface
- `POST /chatbot/message` - Send a message to the chatbot
- `GET /chatbot/history?session_id={id}` - Get conversation history

## Technologies Used

- PHP 8.1+
- Laravel 10
- MySQL
- HTML5/CSS3
- Vanilla JavaScript

## License

MIT License - feel free to use this project for your college or educational institution.

## Support

For issues or questions, please create an issue in the repository.

---

**Note**: Remember to update the placeholder information (address, phone, email) in the chatbot responses with your actual college information.
