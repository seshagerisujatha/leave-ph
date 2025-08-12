
export interface Leave {
  LEAVEID?: number;
  EMPLOYID: string;
  DATESTART: string;
  DATEEND: string;
  NODAYS: number;
  SHIFTTIME: string;
  TYPEOFLEAVE: string;
  REASON: string;
  LEAVESTATUS: string;
  ADMINREMARKS: string;
  DATEPOSTED: string;
  EMPNAME?: string;
}

export interface LeaveRequest {
  EMPLOYID: string;
  DATESTART: string;
  DATEEND: string;
  SHIFTTIME: string;
  TYPEOFLEAVE: string;
  REASON: string;
}

export interface LeaveResponse {
  success: boolean;
  message: string;
  leave?: Leave;
}
