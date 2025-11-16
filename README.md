# WeviooQuiz - Intelligent Assessment and Recruitment Platform

## Project Overview

WeviooQuiz is an advanced, full-stack web application designed as an academic research project for technical recruitment and assessment purposes. This platform enables organizations to create, manage, and administer comprehensive quizzes, programming challenges, and technical assessments in a secure, proctored environment. The system is engineered with enterprise-grade security measures, including full-screen lock during assessment, webcam monitoring capabilities, and real-time answer validation.

This project represents a complete implementation of modern web technologies combined with academic rigor in assessment design and secure examination methodology.

## Project Classification

This is an academic project developed as part of comprehensive training in full-stack web development, system architecture, and secure application design. The developer has independently designed, implemented, and trained in all aspects of the system.

## Core Features and Capabilities

### User Management and Authentication
- Multi-role user system supporting Administrators, HR Managers, and Regular Users
- JWT-based authentication with secure token management
- Session-based activity tracking and timeout management
- Password hashing and encryption for maximum security
- User profile management with customizable preferences

### Quiz Management System
- Create, edit, and delete quizzes with granular configuration options
- Support for multiple question types including multiple-choice, short-answer, and code-based problems
- Quiz scheduling with configurable start and end dates
- Time-limit configuration with automatic submission on timeout
- Point and difficulty level assignment per question
- Quiz code generation for quick access and sharing via email
- Real-time quiz availability management

### Question and Problem Management
- Question bank repository with categorization by difficulty and topic
- Programming problem definitions with multiple task variations
- Code snippet support with syntax highlighting
- Automated test case validation for programming assignments
- Question reusability across multiple quizzes
- Language specification for programming problems (Python, JavaScript, Java, C++)

### Secure Assessment Environment
- Full-screen lock enforcement during quiz attempt preventing tab switching
- Exit full-screen detection and warning mechanisms
- Webcam integration for identity verification and proctoring
- Real-time monitoring of candidate behavior and activity
- Answer auto-save functionality to prevent data loss
- Keyboard combination detection to prevent shortcuts
- Browser history and navigation prevention during assessment

### Team and Group Management
- Create and manage candidate teams for batch assessments
- Bulk user imports and assignment capabilities
- Team-level performance analytics and reporting
- Group-based quiz distribution
- Team member role management

### Performance Tracking and Analytics
- Real-time candidate performance monitoring
- Detailed assessment result storage with answer history
- Score calculation with partial credit support
- Time-spent analysis per question
- Performance statistics and comparative analytics
- Results export functionality in multiple formats
- Historical data retention for trend analysis

### Administrative Features
- Comprehensive admin dashboard for system management
- Candidate enrollment and removal
- Assessment template creation and management
- Results review and detailed answer analysis
- System configuration and settings management
- Access control and permission management
- Audit logging for compliance and transparency

### Communication Integration
- Email notification system for quiz invitations
- Automated reminders for upcoming assessments
- Results notification to candidates
- Communication templates for customization

## Technology Stack

### Backend Architecture
- **Framework**: Symfony 6.4 - Enterprise PHP framework with mature ecosystem
- **Language**: PHP 8.2+ - Type-safe modern PHP with named arguments and attributes
- **Database**: MySQL 8.0 - ACID-compliant relational database with full-text search capabilities
- **ORM**: Doctrine 3.2 - Advanced object-relational mapping with query optimization
- **Authentication**: Lexik JWT Authentication Bundle 2.18 - Stateless JWT token management
- **API**: RESTful architecture with JSON request/response format
- **Email**: Symfony Mailer with Brevo integration for reliable message delivery
- **CORS**: Nelmio CORS Bundle for cross-origin resource handling

### Frontend Architecture
- **Framework**: React 19.0 - Component-based UI with modern Hooks API
- **Language**: JavaScript ES6+ with modular import/export system
- **Build Tool**: Vite 6.2 - Lightning-fast build tool with hot module replacement
- **Styling**: Tailwind CSS 4.1 - Utility-first CSS framework for rapid development
- **Routing**: React Router 7.5 - Client-side navigation and dynamic routing
- **HTTP Client**: Axios 1.8 - Promise-based HTTP client with interceptors
- **State Management**: React Context API - Lightweight state management solution
- **UI Components**: React Icons 5.5 - Comprehensive icon library
- **Animations**: Framer Motion 12.6 - Production-ready animation library
- **Data Visualization**: Recharts 2.15 - Composable charting library built on React components
- **Form Controls**: React Select 5.10 - Flexible dropdown component
- **Utilities**: Lodash 4.17, date-fns 4.1, File Saver 2.0

### Development and Quality Tools
- **Testing**: PHPUnit 9.5 for backend unit and functional testing
- **Static Analysis**: PHPStan for PHP code quality analysis
- **Code Formatting**: PSR-12 compliance enforcement
- **Linting**: ESLint 9.21 for JavaScript code quality
- **Version Control**: Git with semantic versioning

## Security Implementation

### Authentication and Authorization
- JWT tokens with configurable expiration (typically 3600 seconds)
- Role-based access control (RBAC) with granular permissions
- Secure password hashing using bcrypt algorithm
- Session management with automatic timeout
- User account lockout after failed login attempts

### Assessment Security Features
- Full-screen enforcement with exit detection
- Webcam monitoring for proctored assessments
- Answer shuffling to prevent pattern recognition
- Question randomization for enhanced integrity
- Single-attempt assessments with submission finality
- Network monitoring and automatic session termination on disconnection

### Data Protection
- HTTPS/TLS for all communication (enforced in production)
- Input validation and sanitization across all endpoints
- SQL injection prevention through parameterized queries
- Cross-Site Scripting (XSS) protection via template escaping
- Cross-Site Request Forgery (CSRF) token implementation
- Sensitive data encryption at rest

### API Security
- JWT authentication on protected endpoints
- Rate limiting to prevent brute force attacks
- CORS configuration restricting to approved origins
- Content-type validation
- Request size limitations

## Project Structure

```
WeviooQuiz/
├── backend/
│   ├── config/
│   │   ├── bundles.php
│   │   ├── services.yaml
│   │   ├── routes.yaml
│   │   ├── jwt/
│   │   │   ├── private.pem
│   │   │   └── public.pem
│   │   └── packages/
│   │       ├── security.yaml
│   │       ├── doctrine.yaml
│   │       ├── lexik_jwt_authentication.yaml
│   │       └── [other bundle configs]
│   ├── src/
│   │   ├── Kernel.php
│   │   ├── Controller/
│   │   │   ├── AuthController.php
│   │   │   ├── QuizController.php
│   │   │   ├── QuestionController.php
│   │   │   ├── ProgProblemController.php
│   │   │   ├── TaskController.php
│   │   │   ├── UserController.php
│   │   │   ├── TeamController.php
│   │   │   ├── AdminController.php
│   │   │   └── [other controllers]
│   │   ├── Entity/
│   │   │   ├── User.php
│   │   │   ├── Quiz.php
│   │   │   ├── Question.php
│   │   │   ├── ProgProblem.php
│   │   │   ├── Task.php
│   │   │   └── [other entities]
│   │   ├── Repository/
│   │   │   └── [Repository classes]
│   │   └── Enum/
│   │       └── [Enum definitions]
│   ├── migrations/
│   ├── public/
│   ├── tests/
│   ├── composer.json
│   ├── symfony.lock
│   └── .env
├── QuizFront/
│   ├── src/
│   │   ├── main.jsx
│   │   ├── App.jsx
│   │   ├── Auth/
│   │   │   └── [Authentication components]
│   │   ├── Quiz/
│   │   │   └── [Quiz-related components]
│   │   ├── Admin/
│   │   │   └── [Admin dashboard components]
│   │   ├── ProgProblem/
│   │   │   └── [Programming problem components]
│   │   ├── services/
│   │   │   └── [API service modules]
│   │   └── [other feature modules]
│   ├── public/
│   ├── package.json
│   ├── vite.config.js
│   └── tailwind.config.js
└── README.md
```

## Installation and Setup Guide

### Prerequisites

Ensure the following software is installed on your system:

- **PHP 8.2+** - Download from https://www.php.net/downloads
- **Composer 2.x** - Download from https://getcomposer.org/download/
- **MySQL 8.0+** - Download from https://dev.mysql.com/downloads/mysql/
- **Node.js 18+** - Download from https://nodejs.org/
- **Git** - Download from https://git-scm.com/downloads
- **Symfony CLI** (optional but recommended) - https://symfony.com/download

### Backend Setup

#### Step 1: Clone and Navigate to Backend

```bash
git clone https://github.com/chouaib-saad/WeviooQuiz.git
cd WeviooQuiz/backend
```

#### Step 2: Install PHP Dependencies

```bash
composer install
```

This command will download and install all required PHP packages specified in `composer.json`.

#### Step 3: Configure Environment Variables

Copy the environment template and configure database connection:

```bash
cp .env.example .env
```

Edit `.env` file with your database credentials:

```env
DATABASE_URL="mysql://username:password@127.0.0.1:3306/weviooquiz?serverVersion=8.0.31&charset=utf8mb4"
JWT_SECRET_KEY=%kernel.project_dir%/config/jwt/private.pem
JWT_PUBLIC_KEY=%kernel.project_dir%/config/jwt/public.pem
JWT_PASSPHRASE=your_jwt_passphrase_here
MAILER_DSN=brevo+api://your_brevo_api_key@default
APP_ENV=dev
APP_DEBUG=true
```

#### Step 4: Create JWT Keys

Generate JWT authentication keys:

```bash
php bin/console lexik:jwt:generate-keypair
```

#### Step 5: Setup Database

Create the database and run migrations:

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

#### Step 6: Start Backend Development Server

```bash
symfony serve
```

The API will be available at `http://127.0.0.1:8000`

Alternative without Symfony CLI:

```bash
php -S 127.0.0.1:8000 -t public/
```

### Frontend Setup

#### Step 1: Navigate to Frontend Directory

```bash
cd ../QuizFront
```

#### Step 2: Install Node Dependencies

```bash
npm install
```

#### Step 3: Configure API Endpoint

Update the API base URL in `src/services/api.js` or environment configuration:

```javascript
const API_BASE_URL = 'http://127.0.0.1:8000/api';
```

#### Step 4: Start Development Server

```bash
npm run dev
```

The application will be available at `http://localhost:5173`

#### Step 5: Build for Production

```bash
npm run build
```

The optimized build will be generated in the `dist/` directory.

## API Endpoints Documentation

### Authentication

```
POST /api/login
Content-Type: application/json
Body: { "email": "user@example.com", "password": "password" }
Response: { "token": "jwt_token_here" }

POST /api/register
Content-Type: application/json
Body: { "email": "user@example.com", "password": "password", "name": "User Name" }
Response: { "id": 1, "email": "user@example.com" }

POST /api/logout
Authorization: Bearer jwt_token
Response: { "message": "Logged out successfully" }
```

### Quiz Management

```
GET /api/quizzes/
Authorization: Bearer jwt_token
Response: [{ "id": 1, "nom": "Quiz Title", "nb_question": 5, "points_total": 50 }, ...]

POST /api/quizzes
Authorization: Bearer jwt_token
Content-Type: application/json
Body: { "nom": "New Quiz", "type": "online", "date_debut": "2025-11-20", "date_fin": "2025-11-30" }
Response: { "message": "Quiz created successfully", "id": 1 }

GET /api/quizzes/{id}
Authorization: Bearer jwt_token
Response: { "id": 1, "nom": "Quiz Title", ... }

PUT /api/quizzes/{id}
Authorization: Bearer jwt_token
Content-Type: application/json
Body: { "nom": "Updated Title", "date_fin": "2025-12-01" }
Response: { "message": "Quiz updated successfully" }

DELETE /api/quizzes/{id}
Authorization: Bearer jwt_token
Response: { "message": "Quiz deleted successfully" }

GET /api/quizzes/{id}/questions
Authorization: Bearer jwt_token
Response: [{ "id": 1, "question": "Question text", "options": [...] }, ...]

POST /api/quizzes/share-quiz
Authorization: Bearer jwt_token
Content-Type: application/json
Body: { "email": "candidate@example.com", "code": "ABC123", "quizName": "Assessment" }
Response: { "status": "sent" }

POST /api/quizzes/verify-code
Content-Type: application/json
Body: { "code": "ABC123" }
Response: { "id": 1, "nom": "Quiz Title" }
```

### Question Management

```
GET /api/questions/
Authorization: Bearer jwt_token
Response: [{ "id": 1, "question_desc": "Question", "difficulty": "medium" }, ...]

POST /api/questions/create
Authorization: Bearer jwt_token
Content-Type: application/json
Body: { "question_desc": "Question text", "options": [...], "correct_answer": "A", "difficulty": "medium", "points": 10 }
Response: { "message": "Question created", "id": 1 }

GET /api/questions/{id}
Authorization: Bearer jwt_token
Response: { "id": 1, "question_desc": "Question", ... }

PUT /api/questions/{id}
Authorization: Bearer jwt_token
Content-Type: application/json
Body: { "question_desc": "Updated question", ... }
Response: { "message": "Question updated successfully" }

DELETE /api/questions/{id}
Authorization: Bearer jwt_token
Response: { "message": "Question deleted successfully" }
```

### Programming Problems

```
GET /api/prog-problems/
Authorization: Bearer jwt_token
Response: [{ "id": 1, "title": "Problem Title", "language": "python" }, ...]

POST /api/prog-problems
Authorization: Bearer jwt_token
Content-Type: application/json
Body: { "title": "New Problem", "description": "Problem description", "language": "javascript" }
Response: { "message": "Problem created", "id": 1 }

GET /api/prog-problems/{id}
Authorization: Bearer jwt_token
Response: { "id": 1, "title": "Problem", ... }

PUT /api/prog-problems/{id}
Authorization: Bearer jwt_token
Content-Type: application/json
Body: { "title": "Updated Title" }
Response: { "message": "Problem updated successfully" }

DELETE /api/prog-problems/{id}
Authorization: Bearer jwt_token
Response: { "message": "Problem deleted successfully" }
```

### Team Management

```
GET /api/rhm/teams/
Authorization: Bearer jwt_token
Response: [{ "id": 1, "name": "Team A", "members_count": 5 }, ...]

POST /api/rhm/teams
Authorization: Bearer jwt_token
Content-Type: application/json
Body: { "name": "New Team", "description": "Team description" }
Response: { "message": "Team created", "id": 1 }

GET /api/rhm/teams/{id}
Authorization: Bearer jwt_token
Response: { "id": 1, "name": "Team A", "members": [...] }

PUT /api/rhm/teams/{id}
Authorization: Bearer jwt_token
Content-Type: application/json
Body: { "name": "Updated Name" }
Response: { "message": "Team updated successfully" }

DELETE /api/rhm/teams/{id}
Authorization: Bearer jwt_token
Response: { "message": "Team deleted successfully" }
```

### User Management

```
GET /api/users/
Authorization: Bearer jwt_token
Response: [{ "id": 1, "email": "user@example.com", "role": "user" }, ...]

GET /api/users/{id}
Authorization: Bearer jwt_token
Response: { "id": 1, "email": "user@example.com", "name": "User Name", "role": "user" }

PUT /api/users/{id}
Authorization: Bearer jwt_token
Content-Type: application/json
Body: { "name": "Updated Name", "email": "newemail@example.com" }
Response: { "message": "User updated successfully" }

DELETE /api/users/{id}
Authorization: Bearer jwt_token
Response: { "message": "User deleted successfully" }

GET /api/admin/create
Authorization: Bearer jwt_token (Admin only)
Response: [{ "pending_admin_users": [...] }]
```

## Data Models and Relationships

### User Entity
- `id` - Unique identifier
- `email` - User email address (unique)
- `password` - Hashed password
- `name` - User full name
- `role` - User role (ROLE_USER, ROLE_ADMIN, ROLE_RH_MANAGER)
- `created_at` - Account creation timestamp
- `updated_at` - Last update timestamp

### Quiz Entity
- `id` - Unique identifier
- `nom` - Quiz name/title
- `type` - Quiz type (online, offline)
- `nb_question` - Number of questions
- `points_total` - Total possible points
- `code` - Unique access code
- `date_debut` - Start date/time
- `date_fin` - End date/time
- `date_creation` - Creation timestamp

### Question Entity
- `id` - Unique identifier
- `question_desc` - Question text
- `options` - JSON array of answer options
- `correct_answer` - Correct answer value
- `difficulty` - Difficulty level (easy, medium, hard)
- `points` - Points awarded for correct answer
- `time` - Time limit in seconds

### ProgProblem Entity
- `id` - Unique identifier
- `title` - Problem title
- `description` - Detailed problem description
- `language` - Programming language (python, javascript, java, cpp)
- `starter_code` - Initial code template
- `test_cases` - JSON array of test cases
- `created_at` - Creation timestamp

### Team Entity
- `id` - Unique identifier
- `name` - Team name
- `description` - Team description
- `created_by` - User ID of team creator
- `created_at` - Creation timestamp
- `members` - Relationship to User entities

## Advanced Frontend Features

### React Hooks and State Management
- Custom hooks for API communication
- Context API for global state management
- Local storage integration for session persistence
- Memoization for performance optimization

### Assessment Proctoring Features
- Full-screen enforcement with exit prevention
- Webcam stream management for candidate identity verification
- Tab switch detection and warning system
- Answer auto-save with progress indicators
- Browser history manipulation prevention
- Session timeout warnings and automatic submission
- Screen sharing detection

### UI/UX Enhancements
- Responsive design for desktop, tablet, and mobile
- Dark mode support with persistent user preferences
- Real-time form validation with user feedback
- Progress indicators for multi-step processes
- Toast notifications for success/error messages
- Loading states with skeleton screens
- Keyboard navigation support
- Accessibility compliance (WCAG 2.1 AA)

### Performance Optimizations
- Code splitting and lazy loading of routes
- Image optimization and lazy loading
- CSS-in-JS optimization
- Component memoization to prevent unnecessary re-renders
- Efficient event handling and debouncing
- Bundle size optimization with tree-shaking

## Deployment Guidelines

### Backend Deployment

#### Environment Variables for Production

```env
APP_ENV=prod
APP_DEBUG=false
DATABASE_URL="mysql://prod_user:secure_password@db.example.com:3306/weviooquiz"
JWT_SECRET_KEY=%kernel.project_dir%/config/jwt/private.pem
JWT_PUBLIC_KEY=%kernel.project_dir%/config/jwt/public.pem
MAILER_DSN=brevo+api://api_key@default
TRUSTED_HOSTS=example.com,www.example.com
```

#### Deployment Steps

1. Build production dependencies:
   ```bash
   composer install --no-dev --optimize-autoloader
   ```

2. Clear and warm up cache:
   ```bash
   php bin/console cache:clear --env=prod
   php bin/console cache:warmup --env=prod
   ```

3. Configure web server to point `public/` as document root

4. Set proper file permissions:
   ```bash
   chmod 755 var/ -R
   chmod 755 public/ -R
   ```

### Frontend Deployment

1. Build production bundle:
   ```bash
   npm run build
   ```

2. Configure API endpoint for production:
   ```javascript
   const API_BASE_URL = 'https://api.example.com/api';
   ```

3. Deploy `dist/` directory to web server or CDN

4. Configure CORS settings in backend to allow frontend origin

### Server Configuration

#### Apache
```apache
<VirtualHost *:443>
    ServerName api.example.com
    DocumentRoot /path/to/weviooquiz/backend/public
    
    <Directory /path/to/weviooquiz/backend/public>
        AllowOverride All
        Require all granted
        
        <IfModule mod_rewrite.c>
            RewriteEngine On
            RewriteCond %{REQUEST_FILENAME} !-f
            RewriteCond %{REQUEST_FILENAME} !-d
            RewriteRule ^(.*)$ index.php [QSA,L]
        </IfModule>
    </Directory>
    
    SSLEngine on
    SSLCertificateFile /path/to/certificate.crt
    SSLCertificateKeyFile /path/to/key.key
</VirtualHost>
```

#### Nginx
```nginx
server {
    listen 443 ssl;
    server_name api.example.com;
    root /path/to/weviooquiz/backend/public;
    
    ssl_certificate /path/to/certificate.crt;
    ssl_certificate_key /path/to/key.key;
    
    location / {
        try_files $uri /index.php$is_args$args;
    }
    
    location ~ ^/index\.php(/|$) {
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_split_path_info ^(.+\.php)(/.*)$;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_param DOCUMENT_ROOT $realpath_root;
    }
}
```

## Testing Methodology

### Backend Testing

Run all tests:
```bash
php bin/phpunit
```

Run specific test file:
```bash
php bin/phpunit tests/Controller/QuizControllerTest.php
```

Run tests with coverage:
```bash
php bin/phpunit --coverage-html coverage/
```

### Frontend Testing

Run linting checks:
```bash
npm run lint
```

Fix linting issues:
```bash
npm run lint -- --fix
```

## Development Workflow

### Code Standards and Guidelines

#### PHP Code Standards
- Follow PSR-12 PHP coding standards
- Use type declarations for all function parameters and return types
- Implement meaningful documentation with PHPDoc comments
- Keep functions small and focused on single responsibility
- Use dependency injection for loose coupling

#### JavaScript Code Standards
- Use ES6+ modern syntax (arrow functions, destructuring, spread operator)
- Implement proper error handling with try-catch blocks
- Use meaningful variable names without single-letter variables
- Follow React best practices (hooks, functional components)
- Maintain consistent code formatting with ESLint

### Commit Message Convention

```
<type>(<scope>): <subject>

<body>

<footer>
```

Types: feat, fix, docs, style, refactor, perf, test
Example: `feat(quiz): add time limit validation for assessments`

### Git Workflow

1. Create feature branch:
   ```bash
   git checkout -b feature/feature-name
   ```

2. Make changes and commit:
   ```bash
   git add .
   git commit -m "feat(scope): description"
   ```

3. Push to remote:
   ```bash
   git push origin feature/feature-name
   ```

4. Create pull request for code review

## Troubleshooting Guide

### Common Backend Issues

**Issue: Database connection refused**
- Verify MySQL server is running
- Check DATABASE_URL in .env file
- Ensure credentials are correct
- Verify database exists

**Issue: JWT token validation fails**
- Regenerate JWT keys: `php bin/console lexik:jwt:generate-keypair`
- Verify JWT_SECRET_KEY path in .env
- Check token expiration time

**Issue: CORS errors**
- Verify NelmioCorsBundle is configured
- Check CORS settings in `config/packages/nelmio_cors.yaml`
- Ensure frontend URL is in allowed origins

### Common Frontend Issues

**Issue: API calls return 401 Unauthorized**
- Verify JWT token is stored in localStorage
- Check token expiration
- Ensure Authorization header includes "Bearer " prefix

**Issue: Webpack build fails**
- Clear node_modules: `rm -rf node_modules && npm install`
- Clear Vite cache: `rm -rf dist && npm run build`
- Check Node.js version compatibility

**Issue: Full-screen lock not working**
- Ensure user grants full-screen permission
- Check browser compatibility (Chrome 71+, Firefox 64+, Safari 16+)
- Verify JavaScript is not blocked

## Performance Monitoring

### Backend Performance
- Monitor database query execution time
- Implement query result caching
- Use Doctrine query optimization
- Monitor memory usage
- Track API response times

### Frontend Performance
- Monitor bundle size with `npm run build`
- Use React DevTools Profiler for component rendering
- Implement performance marks with Web Performance API
- Monitor Core Web Vitals (LCP, FID, CLS)

## Collaboration and Contributing

We welcome collaborators to contribute to the WeviooQuiz project and help us enhance its capabilities. Whether you are interested in adding new features, improving security, optimizing performance, or extending the platform with additional assessment types, we encourage your participation.

### How to Contribute

1. **Fork the repository** on GitHub
2. **Create a feature branch** for your work
3. **Make your changes** with clear, focused commits
4. **Write or update tests** for new functionality
5. **Update documentation** for any changes
6. **Submit a pull request** with a detailed description

### Contribution Areas

- Backend feature development and API enhancements
- Frontend UI/UX improvements and new components
- Security enhancements and penetration testing
- Performance optimization and scalability improvements
- Documentation and tutorial creation
- Internationalization and localization support
- Database schema optimization
- DevOps and deployment automation
- Testing and quality assurance

### Contact and Communication

For discussions about contributing, please reach out through:
- GitHub Issues for bug reports and feature requests
- GitHub Discussions for feature proposals and technical discussions
- Direct contact for collaboration opportunities

## Version History

- **v1.0.0** (November 2025) - Initial release with core features including quiz management, secure assessment environment, team management, and analytics dashboard

## License

This project is proprietary software developed as an academic project. All rights reserved. For licensing inquiries, please contact the development team.

## Acknowledgments

This project was developed with a focus on educational excellence and secure assessment practices. It incorporates industry best practices for secure examination systems and modern web application architecture.

## Support and Maintenance

For technical support, documentation, or questions regarding the WeviooQuiz platform, please refer to the project documentation or contact the development team.

---

**Project Status**: Active Development
**Last Updated**: November 16, 2025
**Developer**: Chouaib Saad
**Academic Institution**: Self-Trained Full-Stack Development Project