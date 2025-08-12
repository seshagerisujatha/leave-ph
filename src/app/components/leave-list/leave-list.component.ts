
import { Component, OnInit } from '@angular/core';
import { LeaveService } from '../../services/leave.service';
import { AuthService } from '../../services/auth.service';
import { Leave } from '../../models/leave.model';

@Component({
  selector: 'app-leave-list',
  templateUrl: './leave-list.component.html',
  styleUrls: ['./leave-list.component.css']
})
export class LeaveListComponent implements OnInit {
  leaves: Leave[] = [];
  filteredLeaves: Leave[] = [];
  loading = true;
  searchTerm = '';
  statusFilter = '';

  constructor(
    private leaveService: LeaveService,
    public authService: AuthService
  ) {}

  ngOnInit(): void {
    this.loadLeaves();
  }

  loadLeaves(): void {
    this.loading = true;
    this.leaveService.getLeaves().subscribe({
      next: (leaves) => {
        this.leaves = leaves;
        this.filteredLeaves = leaves;
        this.loading = false;
      },
      error: (error) => {
        console.error('Error loading leaves:', error);
        this.loading = false;
      }
    });
  }

  filterLeaves(): void {
    this.filteredLeaves = this.leaves.filter(leave => {
      const matchesSearch = !this.searchTerm || 
        leave.EMPNAME?.toLowerCase().includes(this.searchTerm.toLowerCase()) ||
        leave.EMPLOYID.toLowerCase().includes(this.searchTerm.toLowerCase()) ||
        leave.TYPEOFLEAVE.toLowerCase().includes(this.searchTerm.toLowerCase());
      
      const matchesStatus = !this.statusFilter || leave.LEAVESTATUS === this.statusFilter;
      
      return matchesSearch && matchesStatus;
    });
  }

  approveLeave(leave: Leave): void {
    const remarks = prompt('Enter approval remarks:');
    if (remarks !== null) {
      this.leaveService.approveLeave(leave.LEAVEID!, remarks).subscribe({
        next: () => {
          this.loadLeaves();
          alert('Leave approved successfully');
        },
        error: (error) => {
          console.error('Error approving leave:', error);
          alert('Error approving leave');
        }
      });
    }
  }

  rejectLeave(leave: Leave): void {
    const remarks = prompt('Enter rejection remarks:');
    if (remarks !== null) {
      this.leaveService.rejectLeave(leave.LEAVEID!, remarks).subscribe({
        next: () => {
          this.loadLeaves();
          alert('Leave rejected successfully');
        },
        error: (error) => {
          console.error('Error rejecting leave:', error);
          alert('Error rejecting leave');
        }
      });
    }
  }

  getStatusBadgeClass(status: string): string {
    switch (status) {
      case 'PENDING': return 'bg-warning';
      case 'APPROVED': return 'bg-success';
      case 'REJECTED': return 'bg-danger';
      default: return 'bg-secondary';
    }
  }
}
