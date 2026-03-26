export type UserRole = 'admin' | 'staff' | 'teacher' | 'student' | 'parent';

export interface User {
  id: number;
  name: string;
  email: string;
  role: UserRole;
  phone?: string;
  address?: string;
  profile_image?: string;
  is_active: boolean;
  created_at: string;
  updated_at: string;
}

export interface StudentProfile {
  id: number;
  user_id: number;
  admission_no: string;
  date_of_birth?: string;
  gender?: 'male' | 'female' | 'other';
  school?: string;
  grade?: string;
  parent_id?: number;
  emergency_contact?: string;
}

export interface TeacherProfile {
  id: number;
  user_id: number;
  employee_id: string;
  qualification?: string;
  specialization?: string;
  date_of_joining?: string;
  salary?: number;
}

export interface ParentProfile {
  id: number;
  user_id: number;
  nic?: string;
  occupation?: string;
  relationship?: string;
}

// New types for Phase 2
export interface Subject {
  id: number;
  name: string;
  code: string;
  level: 'AL' | 'OL';
  description?: string;
  is_active: boolean;
  created_at: string;
  updated_at: string;
}

export interface Batch {
  id: number;
  name: string;
  subject_id: number;
  level: 'AL' | 'OL';
  teacher_id: number;
  academic_year: string;
  status: 'active' | 'inactive' | 'completed';
  max_students: number;
  description?: string;
  created_at: string;
  updated_at: string;
  subject?: Subject;
  teacher?: User;
  student_count?: number;
  enrollments?: BatchStudent[];
}

export interface BatchStudent {
  id: number;
  batch_id: number;
  student_id: number;
  admission_fee: number;
  monthly_fee: number;
  enrolled_at: string;
  status: 'active' | 'inactive' | 'completed';
  student?: User;
}

export interface Schedule {
  id: number;
  batch_id: number;
  date: string;
  start_time: string;
  end_time: string;
  topic: string;
  description?: string;
  status: 'scheduled' | 'completed' | 'cancelled';
  created_at: string;
  updated_at: string;
  batch?: Batch;
}

export interface AuthResponse {
  success: boolean;
  message?: string;
  data: {
    user: User;
    token: string;
  };
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data?: T;
}