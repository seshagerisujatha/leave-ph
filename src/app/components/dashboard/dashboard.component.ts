
import { Component, OnInit } from '@angular/core';
import { AuthService } from '../../services/auth.service';
import { LeaveService } from '../../services/leave.service';
import { User } from '../../models/user.model';
import { Leave } from '../../models/leave.model';

@Component({
  selector: 'app-dashboard',
  templateUrl: './dashboard.component.html',
  styleUrls: ['./dashboard.component.css']
})
export class DashboardComponent implements OnInit {
  currentUser: User | null = null;
  recentLeaves: Leave[] = [];
  pendingLeaves: Leave[] = [];
  loading = true;

  constructor(
    private authService: AuthService,
    private leaveService: LeaveService
  ) {}

  ngOnInit(): void {
    this.currentUser = this.authService.getCurrentUser();
    this.loadDashboardData();
  }

  loadDashboardData(): void {
    this.leaveService.getLeaves().subscribe({
      next: (leaves) => {
        this.recentLeaves = leaves.slice(0, 5);
        this.pendingLeaves = leaves.filter(leave => leave.LEAVESTATUS === 'PENDING');
        this.loading = false;
      },
      error: (error) => {
        console.error('Error loading dashboard data:', error);
        this.loading = false;
      }
    });
  }
}
