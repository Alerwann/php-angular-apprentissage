import { ChangeDetectorRef, Component, EventEmitter, inject, Output } from '@angular/core';
import { AlimentService } from '../../../services/aliment.service';
import { Aliment } from '../../../models/aliment.model';
import { FormsModule } from '@angular/forms';
import { CommonModule } from '@angular/common';

@Component({
  selector: 'app-form-add',
  imports: [CommonModule, FormsModule],
  templateUrl: './form-add.html',
  styleUrl: './form-add.css',
})
export class FormAdd {
  private alimentService = inject(AlimentService);
  private cdr = inject(ChangeDetectorRef);
  public listAliments: Aliment[] = [];
  public newAlimentName: string = '';

  @Output() alimentAdded = new EventEmitter<void>();

  public alimentForm: Aliment = {
    nameAliment: '',
    quantity: 1,
    price: 0,
  };

  private resetForm(): void {
    this.alimentForm = { nameAliment: '', quantity: 1, price: 0 };
    this.cdr.detectChanges();
  }

  public onSubmit(): void {
    this.alimentService.addAliment(this.alimentForm).subscribe({
      next: (response) => {
        if (response.success) {
          this.alimentAdded.emit();
          this.resetForm();
        } else {
          console.log(response.error?.message);
        }
      },
      error: (httpError) => console.log(httpError),
    });
  }
}
