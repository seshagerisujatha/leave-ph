
import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { User } from '../models/user.model';

@Injectable({
  providedIn: 'root'
})
export class EmployeeService {
  private apiUrl = '/api/employee';

  constructor(private http: HttpClient) {}

  getEmployees(): Observable<User[]> {
    return this.http.get<User[]>(`${this.apiUrl}/list.php`);
  }

  getEmployeeById(id: number): Observable<User> {
    return this.http.get<User>(`${this.apiUrl}/get.php?id=${id}`);
  }

  updateEmployee(id: number, employee: Partial<User>): Observable<any> {
    return this.http.put(`${this.apiUrl}/update.php?id=${id}`, employee);
  }
}
