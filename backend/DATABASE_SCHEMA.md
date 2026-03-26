# Database Schema - Phase 2

## Tables Overview

### 1. users
| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint | PRIMARY KEY |
| name | varchar(255) | NOT NULL |
| email | varchar(255) | UNIQUE, NOT NULL |
| password | varchar(255) | NOT NULL |
| role | enum | NOT NULL (admin,staff,teacher,student,parent) |
| phone | varchar(20) | NULLABLE |
| address | text | NULLABLE |
| profile_image | varchar(255) | NULLABLE |
| is_active | boolean | DEFAULT true |
| timestamps | timestamps | |

### 2. student_profiles
| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint | PRIMARY KEY |
| user_id | bigint | FOREIGN KEY -> users(id) |
| admission_no | varchar | UNIQUE |
| date_of_birth | date | NULLABLE |
| gender | enum | NULLABLE (male,female,other) |
| school | varchar(255) | NULLABLE |
| grade | varchar(50) | NULLABLE |
| parent_id | bigint | NULLABLE -> parent_profiles(id) |
| emergency_contact | varchar(20) | NULLABLE |
| timestamps | timestamps | |

### 3. teacher_profiles
| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint | PRIMARY KEY |
| user_id | bigint | FOREIGN KEY -> users(id) |
| employee_id | varchar | UNIQUE |
| qualification | varchar(255) | NULLABLE |
| specialization | varchar(255) | NULLABLE |
| date_of_joining | date | NULLABLE |
| salary | decimal(12,2) | NULLABLE |
| timestamps | timestamps | |

### 4. parent_profiles
| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint | PRIMARY KEY |
| user_id | bigint | FOREIGN KEY -> users(id) |
| nic | varchar(20) | UNIQUE, NULLABLE |
| occupation | varchar(255) | NULLABLE |
| relationship | varchar(50) | NULLABLE |
| timestamps | timestamps | |

### 5. subjects ⭐ NEW
| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint | PRIMARY KEY |
| name | varchar(255) | NOT NULL |
| code | varchar(20) | UNIQUE |
| level | enum | NOT NULL (AL,OL) |
| description | text | NULLABLE |
| is_active | boolean | DEFAULT true |
| timestamps | timestamps | |

### 6. batches ⭐ NEW
| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint | PRIMARY KEY |
| name | varchar(255) | NOT NULL |
| subject_id | bigint | FOREIGN KEY -> subjects(id) |
| level | enum | NOT NULL (AL,OL) |
| teacher_id | bigint | FOREIGN KEY -> users(id) |
| academic_year | varchar(10) | NOT NULL |
| status | enum | DEFAULT active |
| max_students | integer | DEFAULT 30 |
| description | text | NULLABLE |
| timestamps | timestamps | |
| UNIQUE | (subject_id, level, academic_year, teacher_id) |

### 7. batch_student ⭐ NEW (Pivot Table)
| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint | PRIMARY KEY |
| batch_id | bigint | FOREIGN KEY -> batches(id) |
| student_id | bigint | FOREIGN KEY -> users(id) |
| admission_fee | decimal(10,2) | DEFAULT 0 |
| monthly_fee | decimal(10,2) | DEFAULT 0 |
| enrolled_at | date | NOT NULL |
| status | enum | DEFAULT active |
| timestamps | timestamps | |
| UNIQUE | (batch_id, student_id) |

### 8. schedules ⭐ NEW
| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint | PRIMARY KEY |
| batch_id | bigint | FOREIGN KEY -> batches(id) |
| date | date | NOT NULL |
| start_time | time | NOT NULL |
| end_time | time | NOT NULL |
| topic | varchar(255) | NOT NULL |
| description | text | NULLABLE |
| status | enum | DEFAULT scheduled |
| timestamps | timestamps | |
| INDEX | (batch_id, date) |

## Relationships

```
User (teacher)
  └── 1:N → Batch.teacher_id

User (student)
  └── 1:N → BatchStudent (enrollments)
       └── N:1 → Batch
            └── N:1 → Subject
            └── N:1 → User (teacher)

Subject
  └── 1:N → Batch

Batch
  └── 1:N → Schedule
```

## API Endpoints

### Subjects
- GET /api/subjects - List all (filter by level, active)
- POST /api/subjects - Create
- GET /api/subjects/{id} - Show with batches
- PUT /api/subjects/{id} - Update
- DELETE /api/subjects/{id} - Delete

### Batches
- GET /api/batches - List all (filter by subject, level, teacher, status)
- POST /api/batches - Create
- GET /api/batches/{id} - Show with subject, teacher, schedules, students
- PUT /api/batches/{id} - Update
- DELETE /api/batches/{id} - Delete (only if no enrollments)
- GET /api/batches/{id}/students - List enrolled students
- POST /api/batches/{id}/students - Add student
- DELETE /api/batches/{id}/students/{studentId} - Remove student

### Schedules
- GET /api/schedules - List all (filter by batch, date, status)
- POST /api/schedules - Create (with conflict check)
- GET /api/schedules/{id} - Show
- PUT /api/schedules/{id} - Update
- DELETE /api/schedules/{id} - Delete
- GET /api/schedules/calendar?month=1&year=2024 - Calendar view
- GET /api/schedules/today - Today's schedules