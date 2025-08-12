import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { Leave, LeaveRequest, LeaveResponse } from '../models/leave.model';

@Injectable({
  providedIn: 'root'
})
export class LeaveService {
  private apiUrl = '/api/leave';

  constructor(private http: HttpClient) {}

  getLeaves(): Observable<Leave[]> {
    return this.http.get<Leave[]>(`${this.apiUrl}/list.php`);
  }

  getLeaveById(id: number): Observable<Leave> {
    return this.http.get<Leave>(`${this.apiUrl}/get.php?id=${id}`);
  }

  createLeave(leave: LeaveRequest): Observable<LeaveResponse> {
    return this.http.post<LeaveResponse>(`${this.apiUrl}/create.php`, leave);
  }

  updateLeave(id: number, leave: Partial<Leave>): Observable<LeaveResponse> {
    return this.http.put<LeaveResponse>(`${this.apiUrl}/update.php?id=${id}`, leave);
  }

  deleteLeave(leaveId: number): Observable<any> {
    return this.http.delete(`${this.apiUrl}/leave/delete.php?id=${leaveId}`);
  }

  getLeaveTypes(): Observable<any> {
    return this.http.get(`${this.apiUrl}/leave/types.php`);
  }

  approveLeave(id: number, remarks: string): Observable<LeaveResponse> {
    return this.http.post<LeaveResponse>(`${this.apiUrl}/approve.php`, {
      LEAVEID: id,
      ADMINREMARKS: remarks,
      LEAVESTATUS: 'APPROVED'
    });
  }

  rejectLeave(id: number, remarks: string): Observable<LeaveResponse> {
    return this.http.post<LeaveResponse>(`${this.apiUrl}/reject.php`, {
      LEAVEID: id,
      ADMINREMARKS: remarks,
      LEAVESTATUS: 'REJECTED'
    });
  }
}