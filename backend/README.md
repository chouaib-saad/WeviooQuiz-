# WeviooQuiz

A comprehensive quiz and programming challenge platform built with modern web technologies.

## Project Overview

WeviooQuiz is a full-stack application designed for creating, managing, and taking quizzes and programming challenges. The platform supports user authentication, team management, and detailed performance tracking.

## Architecture

### Backend (Symfony 6.4)
- **Framework**: Symfony 6.4
- **Database**: MySQL 8.0
- **Authentication**: JWT (JSON Web Tokens)
- **API**: RESTful API with comprehensive endpoints

### Frontend (React/Vue.js)
- **Framework**: Modern JavaScript framework
- **State Management**: Context API / Vuex
- **HTTP Client**: Axios
- **Styling**: CSS3 / SCSS

## Features

### Core Features
- User authentication and authorization
- Quiz creation and management
- Programming problem assignments
- Real-time quiz taking
- Team management system
- Performance analytics and statistics
- User role management (Admin, RH Manager, User)

### API Endpoints
- Authentication: `/api/login`, `/api/register`
- Quiz Management: `/api/quizzes/` (CRUD operations)
- Questions: `/api/questions/` (CRUD operations)
- Programming Problems: `/api/prog-problems/` (CRUD operations)
- Tasks: `/api/tasks/` (CRUD operations)
- Teams: `/api/rhm/teams/` (team management)
- User Management: `/api/users/` (CRUD operations)
- Admin Functions: `/api/admin/` (RH manager creation)

## Technology Stack

### Backend Technologies
- **PHP 8.2+**
- **Symfony 6.4** - Web framework
- **Doctrine ORM** - Database abstraction layer
- **LexikJWTAuthenticationBundle** - JWT authentication
- **NelmioCorsBundle** - CORS support
- **Symfony Mailer** - Email functionality
- **MySQL** - Primary database

### Development Tools
- **Composer** - PHP dependency management
- **Symfony CLI** - Development server and tools
- **PHPUnit** - Testing framework

## Installation and Setup

### Prerequisites
- PHP 8.2 or higher
- Composer
- MySQL 8.0 or higher
- Node.js (for frontend)
- Git

### Backend Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/chouaib-saad/WeviooQuiz.git
   cd WeviooQuiz/backend
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Environment Configuration**
   ```bash
   cp .env.example .env
   ```
   Configure your database credentials in `.env`:
   ```
   DATABASE_URL="mysql://username:password@127.0.0.1:3306/quizapp?serverVersion=8.0.31&charset=utf8mb4"
   ```

4. **Database Setup**
   ```bash
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
   ```

5. **Start the development server**
   ```bash
   symfony serve
   ```
   The API will be available at `http://127.0.0.1:8000`

### Frontend Setup

1. **Navigate to frontend directory**
   ```bash
   cd ../frontend
   ```

2. **Install dependencies**
   ```bash
   npm install
   ```

3. **Start development server**
   ```bash
   npm start
   ```

## Database Schema

### Main Entities
- **User** - User accounts and authentication
- **Quiz** - Quiz definitions and metadata
- **Question** - Individual quiz questions
- **ProgProblem** - Programming challenges
- **Task** - Programming tasks within problems
- **Team** - User team management
- **UserQuiz** - User quiz attempts and results
- **UserProgProblem** - User programming challenge submissions

## API Documentation

### Authentication
- `POST /api/login` - User login
- `POST /api/register` - User registration

### Quiz Management
- `GET /api/quizzes/` - List all quizzes
- `POST /api/quizzes` - Create new quiz
- `GET /api/quizzes/{id}` - Get quiz details
- `PUT /api/quizzes/{id}` - Update quiz
- `DELETE /api/quizzes/{id}` - Delete quiz

### Question Management
- `GET /api/questions/` - List all questions
- `POST /api/questions/create` - Create new question
- `GET /api/questions/{id}` - Get question details
- `PUT /api/questions/{id}` - Update question
- `DELETE /api/questions/{id}` - Delete question

### Programming Problems
- `GET /api/prog-problems/` - List programming problems
- `POST /api/prog-problems` - Create new problem
- `GET /api/prog-problems/{id}` - Get problem details
- `PUT /api/prog-problems/{id}` - Update problem
- `DELETE /api/prog-problems/{id}` - Delete problem

## Project Structure

```
WeviooQuiz/
├── backend/
│   ├── config/
│   ├── src/
│   │   ├── Controller/
│   │   ├── Entity/
│   │   ├── Repository/
│   │   └── Enum/
│   ├── migrations/
│   ├── public/
│   └── vendor/
├── frontend/
│   ├── src/
│   ├── public/
│   └── node_modules/
└── README.md
```

## Development Guidelines

### Code Standards
- Follow PSR-12 coding standards for PHP
- Use meaningful variable and function names
- Write comprehensive tests for new features
- Document API endpoints thoroughly

### Git Workflow
1. Create feature branches from main
2. Make atomic commits with clear messages
3. Test thoroughly before merging
4. Use pull requests for code review

## Security Features

- JWT-based authentication
- Password hashing with Symfony's built-in hashers
- CORS protection
- Input validation and sanitization
- Role-based access control

## Performance Considerations

- Database query optimization with Doctrine ORM
- Proper indexing on frequently queried fields
- Caching strategies for static content
- API response optimization

## Testing

### Backend Testing
```bash
php bin/phpunit
```

### Code Quality
- PHPStan for static analysis
- PHP CS Fixer for code formatting

## Deployment

### Production Environment
1. Set `APP_ENV=prod` in `.env`
2. Run `composer install --no-dev --optimize-autoloader`
3. Clear and warm up cache: `php bin/console cache:clear --env=prod`
4. Configure web server (Apache/Nginx) to point to `public/` directory

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests for new functionality
5. Ensure all tests pass
6. Submit a pull request

## License

This project is proprietary software developed for Wevioo.

## Contact

For questions or support, please contact the development team.

---

**Version**: 1.0.0  
**Last Updated**: November 2024