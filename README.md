# SIH Judge Portal

<p align="center">
  <img src="sih_logo.png" alt="SIH Judge Portal Logo" width="180" />
</p>

A simple web-based judging and administration portal built for Smart India Hackathon style evaluation rounds.  
The project helps admins manage teams, rooms, phases, and results while allowing judges to submit scores in a clean dashboard.

---

## About the Project

During hackathon evaluation, managing teams, judges, rooms, shortlisting, and score calculation manually can become messy. This portal keeps the process structured by separating the workflow into two roles:

- **Super Admin**: manages teams, rooms, phases, and shortlisted teams.
- **Judge**: views assigned/available teams and submits scores for the active phase.

The system supports two evaluation phases. Phase 1 focuses on idea-level evaluation, and Phase 2 focuses more on prototype and implementation readiness.

---

## Key Features

### Admin Panel

- Secure role-based access for the super admin
- Add new teams with team ID, team name, problem statement ID, theme, and room assignment
- Add and manage evaluation rooms
- Assign rooms to teams
- View Phase 1 scored teams with average score
- Move selected teams from Phase 1 to Phase 2
- View Phase 2 teams and their average scores
- Switch active competition phase between Phase 1 and Phase 2

### Judge Dashboard

- Judge login with session-based access
- Shows teams according to the active phase
- Search teams from the dashboard
- Submit scores using a modal form
- Prevents duplicate scoring by the same judge for the same team
- Shows team status as `Pending` or `Scored`

### Evaluation Flow

**Phase 1 Criteria**

- Presentation of Solution
- Innovation
- Solution Approach
- Technical Feasibility
- Usability / Impact / Readiness

**Phase 2 Criteria**

- Prototype Development
- Team Work
- Improvement
- Product Readiness
- Implementation Scope

Each criterion is scored out of 20.

---

## Tech Stack

| Layer | Technology |
|---|---|
| Frontend | HTML, Tailwind CSS, JavaScript |
| Backend | PHP |
| Database | MySQL |
| Database Access | PDO |
| Authentication | PHP Sessions |
| UI Styling | Tailwind CSS CDN |

---

## Project Structure

```text
SIH-Judge-Portal/
├── admin.php              # Super admin dashboard
├── assign_room.php        # Assign or update team room
├── db.php                 # Database connection
├── index.php              # Landing page
├── insert_rooms.php       # Add new rooms
├── insert_teams.php       # Add new teams
├── judge_dashboard.php    # Judge scoring dashboard
├── login.php              # Login page and authentication logic
├── logout.php             # Logout and session destroy
├── send_to_phase2.php     # Move team to Phase 2
├── submit_phase1.php      # Submit Phase 1 scores
├── submit_phase2.php      # Submit Phase 2 scores
├── update_phase.php       # Change active phase
├── sih_logo.png           # Project logo
└── README.md
```

---

## How It Works

1. Admin logs in using the super admin account.
2. Admin adds rooms and teams.
3. Teams start in Phase 1 by default.
4. Judges log in and submit Phase 1 scores.
5. Admin reviews average Phase 1 scores.
6. Admin sends selected teams to Phase 2.
7. Judges submit Phase 2 scores.
8. Admin views final Phase 2 results.

---

## Database Tables Used

The project expects the following main tables:

- `users`
- `teams`
- `rooms`
- `phase1_scores`
- `phase2_scores`
- `phases_control`

A basic structure can be created based on these fields used in the PHP files:

### users

```sql
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('super_admin', 'judge') NOT NULL
);
```

### rooms

```sql
CREATE TABLE rooms (
  room_id INT AUTO_INCREMENT PRIMARY KEY,
  room_number VARCHAR(100) NOT NULL UNIQUE
);
```

### teams

```sql
CREATE TABLE teams (
  team_auto_id INT AUTO_INCREMENT PRIMARY KEY,
  team_id VARCHAR(100) NOT NULL UNIQUE,
  team_name VARCHAR(255) NOT NULL,
  problem_statement_id INT NOT NULL,
  theme VARCHAR(255) NOT NULL,
  current_phase INT DEFAULT 1,
  room_id INT NULL,
  FOREIGN KEY (room_id) REFERENCES rooms(room_id)
);
```

### phases_control

```sql
CREATE TABLE phases_control (
  id INT PRIMARY KEY,
  active_phase INT NOT NULL DEFAULT 1
);

INSERT INTO phases_control (id, active_phase)
VALUES (1, 1);
```

### phase1_scores

```sql
CREATE TABLE phase1_scores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  team_id INT NOT NULL,
  judge_id INT NOT NULL,
  presentation_of_solution INT NOT NULL,
  innovation INT NOT NULL,
  solution_approach INT NOT NULL,
  technical_feasibility INT NOT NULL,
  usability_impact_readiness INT NOT NULL,
  total_score INT GENERATED ALWAYS AS (
    presentation_of_solution + innovation + solution_approach + technical_feasibility + usability_impact_readiness
  ) STORED,
  submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_phase1_score (team_id, judge_id)
);
```

### phase2_scores

```sql
CREATE TABLE phase2_scores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  team_id INT NOT NULL,
  judge_id INT NOT NULL,
  prototype INT NOT NULL,
  teamwork INT NOT NULL,
  improvement INT NOT NULL,
  readiness INT NOT NULL,
  scope INT NOT NULL,
  total_score INT NOT NULL,
  submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_phase2_score (team_id, judge_id)
);
```

---

## Setup Instructions

### 1. Clone the repository

```bash
git clone https://github.com/your-username/sih-judge-portal.git
cd sih-judge-portal
```

### 2. Move the project to your PHP server folder

For XAMPP:

```text
C:/xampp/htdocs/sih-judge-portal
```

For Linux Apache:

```text
/var/www/html/sih-judge-portal
```

### 3. Create the database

Create a MySQL database and import/create the required tables.

### 4. Configure database connection

Update the database configuration inside `db.php`:

```php
$host = 'localhost';
$db   = 'your_database_name';
$user = 'your_database_user';
$pass = 'your_database_password';
```

For production, do not keep real database passwords directly inside the code. Move them to environment variables or a protected config file.

### 5. Start the local server

For XAMPP, start **Apache** and **MySQL**, then open:

```text
http://localhost/sih-judge-portal/
```

---

## Default User Roles

The system depends on the `role` value from the `users` table.

| Role | Access |
|---|---|
| `super_admin` | Admin panel, phase control, team management, room management, results |
| `judge` | Judge dashboard and score submission |

---

## Screens / Pages

- Landing Page
- Login Page
- Admin Panel
- Judge Dashboard
- Team Score Modal
- Phase 1 Results
- Phase 2 Results

---

## Security Notes

This project already uses session checks and prepared statements in important database operations. Before using it in a real event, improve the following areas:

- Move database credentials out of `db.php`
- Use hashed passwords only
- Add CSRF protection for all POST forms
- Validate score ranges in both frontend and backend
- Disable detailed error reporting in production
- Add HTTPS on deployment
- Add audit logs for admin actions and score submissions

---

## Future Improvements

- Judge-wise room assignment
- Export results to Excel or PDF
- Final leaderboard page
- Admin analytics dashboard
- Score editing with audit history
- Separate coordinator role
- Email login invitation for judges
- Bulk team import using CSV
- Better mobile layout for live judging rooms

---

## Project Status

The project is functional as a lightweight SIH judging portal. It is suitable for college-level hackathon evaluation workflows and can be extended further for larger events.

---

## Author

Developed by **Jignesh Sonewane**  
For Smart India Hackathon style judging and evaluation management.
