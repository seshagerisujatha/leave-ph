import { Component, OnInit } from '@angular/core';
import { LeaveService } from '../../services/leave.service';
import { AuthService } from '../../services/auth.service';
import { Leave } from '../../models/leave.model';

@Component({
  selector: 'app-leave-management',
  templateUrl: './leave-management.component.html',
  styleUrls: ['./leave-management.component.css']
})
export class LeaveManagementComponent implements OnInit {
  leaves: Leave[] = [];
  leaveTypes: any[] = [];
  showApplyForm = false;
  newLeave: any = {
    leave_type: '',
    leave_from: '',
    leave_to: '',
    leave_reason: ''
  };

  constructor(
    private leaveService: LeaveService,
    private authService: AuthService
  ) { }

  ngOnInit(): void {
    this.loadLeaves();
    this.loadLeaveTypes();
  }

  loadLeaves(): void {
    const currentUser = this.authService.getCurrentUser();
    if (currentUser) {
      this.leaveService.getEmployeeLeaves(currentUser.empid).subscribe(
        response => {
          if (response.success) {
            this.leaves = response.data;
          }
        }
      );
    }
  }

  loadLeaveTypes(): void {
    this.leaveService.getLeaveTypes().subscribe(
      response => {
        if (response.success) {
          this.leaveTypes = response.data;
        }
      }
    );
  }

  toggleApplyForm(): void {
    this.showApplyForm = !this.showApplyForm;
  }

  applyLeave(): void {
    const currentUser = this.authService.getCurrentUser();
    if (currentUser) {
      const leaveData = {
        ...this.newLeave,
        empid: currentUser.empid
      };

      this.leaveService.applyLeave(leaveData).subscribe(
        response => {
          if (response.success) {
            alert('Leave application submitted successfully!');
            this.loadLeaves();
            this.toggleApplyForm();
            this.resetForm();
          } else {
            alert('Error: ' + response.message);
          }
        }
      );
    }
  }

  resetForm(): void {
    this.newLeave = {
      leave_type: '',
      leave_from: '',
      leave_to: '',
      leave_reason: ''
    };
  }

  approveLeave(leaveId: number): void {
    this.leaveService.approveLeave(leaveId).subscribe(
      response => {
        if (response.success) {
          alert('Leave approved successfully!');
          this.loadLeaves();
        } else {
          alert('Error: ' + response.message);
        }
      }
    );
  }

  deleteLeave(leaveId: number): void {
    if (confirm('Are you sure you want to delete this leave application?')) {
      this.leaveService.deleteLeave(leaveId).subscribe(
        response => {
          if (response.success) {
            alert('Leave deleted successfully!');
            this.loadLeaves();
          } else {
            alert('Error: ' + response.message);
          }
        }
      );
    }
  }
}