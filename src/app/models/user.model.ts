
export interface User {
  EMPID: number;
  EMPLOYID: string;
  EMPNAME: string;
  USERNAME: string;
  EMPPOSITION: string;
  COMPANY: string;
  DEPARTMENT: string;
  AVELEAVE: number;
}

export interface LoginRequest {
  user_email: string;
  user_pass: string;
}

export interface LoginResponse {
  success: boolean;
  message: string;
  user?: User;
}
