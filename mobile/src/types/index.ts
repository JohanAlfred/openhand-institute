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
}

export interface AuthResponse {
  success: boolean;
  data: {
    user: User;
    token: string;
  };
}